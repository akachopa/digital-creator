<?php

namespace App\Services\Workflow;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\ObjectiveStatus;
use App\Enums\Priority;
use App\Models\JobDependency;
use App\Models\Objective;
use App\Models\Workflow;
use App\Models\WorkflowStep;
use App\Models\WorkJob;
use App\Services\Audit\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkflowRunner
{
    public function __construct(
        protected WorkflowService $workflows,
        protected JobDispatcher $dispatcher,
        protected AuditService $audit,
    ) {}

    public function start(Objective $objective): Objective
    {
        return DB::transaction(function () use ($objective) {
            $objective = $this->workflows->attachDefault($objective);
            $workflow = $objective->workflow()->with('steps')->firstOrFail();

            $objective->forceFill([
                'status' => ObjectiveStatus::RUNNING,
                'started_at' => $objective->started_at ?? now(),
            ])->save();

            $created = [];
            foreach ($workflow->steps as $step) {
                $created[$step->id] = $this->makeJob($objective, $workflow, $step);
            }

            $steps = $workflow->steps->values();
            for ($i = 1; $i < $steps->count(); $i++) {
                JobDependency::query()->create([
                    'job_id' => $created[$steps[$i]->id]->id,
                    'depends_on_job_id' => $created[$steps[$i - 1]->id]->id,
                    'dependency_type' => 'REQUIRES_SUCCESS',
                ]);
            }

            $this->audit->record('objective.started', $objective, companyId: $objective->company_id);
            $this->audit->activity('Objective started: '.$objective->title, [
                'objective_id' => $objective->id,
                'icon' => 'play',
            ], $objective->company_id);

            $first = $created[$steps->first()->id];
            $this->dispatcher->dispatch($first);

            return $objective->refresh();
        });
    }

    public function onJobFinished(WorkJob $job): void
    {
        $this->recalculateProgress($job->objective);

        if ($job->status !== JobStatus::SUCCESS) {
            if ($job->status === JobStatus::FAILED && $job->retry_count >= $job->max_retry) {
                $job->objective->forceFill(['status' => ObjectiveStatus::BLOCKED])->save();
            }

            return;
        }

        $ready = WorkJob::query()
            ->where('objective_id', $job->objective_id)
            ->where('status', JobStatus::DRAFT)
            ->whereDoesntHave('dependencies', function ($q) {
                $q->whereHas('dependsOn', fn ($d) => $d->whereNotIn('status', [JobStatus::SUCCESS->value, JobStatus::CANCELLED->value]));
            })
            ->get();

        foreach ($ready as $next) {
            $this->dispatcher->dispatch($next);
        }

        $remaining = WorkJob::query()
            ->where('objective_id', $job->objective_id)
            ->whereNotIn('status', [JobStatus::SUCCESS->value, JobStatus::CANCELLED->value])
            ->exists();

        if (! $remaining) {
            $job->objective->forceFill([
                'status' => ObjectiveStatus::COMPLETED,
                'progress' => 100,
                'completed_at' => now(),
            ])->save();
        }
    }

    public function recalculateProgress(Objective $objective): void
    {
        $weights = config('factory.progress_weights');
        $jobs = $objective->jobs()->get();
        $score = 0;

        $map = [
            'research' => [JobType::RESEARCH, JobType::RESEARCH_REVIEW],
            'product' => [JobType::PRODUCT_SPEC],
            'technical' => [JobType::TECHNICAL_SPEC, JobType::DEVELOPMENT_PLAN],
            'development' => [JobType::PROJECT_SETUP, JobType::GITHUB_SETUP, JobType::ISSUE_GENERATION, JobType::DEVELOPMENT, JobType::CODE_REVIEW, JobType::CI_VALIDATION],
            'qa' => [JobType::QA, JobType::BROWSER_QA],
            'staging' => [JobType::STAGING_DEPLOY],
            'production' => [JobType::DEPLOYMENT_APPROVAL, JobType::PRODUCTION_DEPLOY, JobType::PRODUCTION_SMOKE_TEST, JobType::MONITORING],
        ];

        foreach ($map as $bucket => $types) {
            $bucketJobs = $jobs->filter(fn (WorkJob $j) => in_array($j->type, $types, true));
            if ($bucketJobs->isEmpty()) {
                continue;
            }
            $done = $bucketJobs->filter(fn (WorkJob $j) => $j->status === JobStatus::SUCCESS)->count();
            $score += ($done / $bucketJobs->count()) * ($weights[$bucket] ?? 0);
        }

        $objective->forceFill(['progress' => (int) round($score)])->save();
    }

    protected function makeJob(Objective $objective, Workflow $workflow, WorkflowStep $step): WorkJob
    {
        return WorkJob::query()->create([
            'company_id' => $objective->company_id,
            'objective_id' => $objective->id,
            'project_id' => $objective->project?->id,
            'workflow_id' => $workflow->id,
            'workflow_step_id' => $step->id,
            'title' => $step->name,
            'description' => $step->configuration['description'] ?? $step->name,
            'type' => $step->job_type,
            'priority' => $objective->priority ?? Priority::NORMAL,
            'risk_level' => $step->risk_level,
            'status' => JobStatus::DRAFT,
            'input' => [
                'objective' => $objective->title,
                'goal' => $objective->goal,
                'success_criteria' => $objective->success_criteria,
            ],
            'expected_output' => $step->output_schema,
            'max_retry' => $step->retry_policy['max_retry'] ?? 2,
            'idempotency_key' => (string) Str::ulid(),
        ]);
    }
}
