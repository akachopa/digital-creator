<?php

namespace App\Services\Workflow;

use App\Enums\JobStatus;
use App\Enums\PolicyEffect;
use App\Jobs\AI\ExecuteWorkJob;
use App\Models\Approval;
use App\Models\WorkJob;
use App\Services\AI\Router\ResourceRouter;
use App\Services\Audit\AuditService;
use App\Services\Policy\PolicyEngine;

class JobDispatcher
{
    public function __construct(
        protected ResourceRouter $router,
        protected PolicyEngine $policy,
        protected AuditService $audit,
    ) {}

    public function dispatch(WorkJob $job): WorkJob
    {
        $effect = $this->policy->evaluate([
            'action' => 'job.execute.'.$job->type->value,
            'company_id' => $job->company_id,
            'risk' => $job->risk_level->value,
            'environment' => $job->type->value === 'PRODUCTION_DEPLOY' ? 'PRODUCTION' : 'STAGING',
            'actor' => 'SYSTEM',
        ]);

        if ($effect === PolicyEffect::DENY) {
            $job->forceFill(['status' => JobStatus::BLOCKED, 'failure_class' => 'POLICY_DENIED'])->save();

            return $job;
        }

        if ($effect === PolicyEffect::REQUIRE_APPROVAL) {
            $job->forceFill(['status' => JobStatus::WAITING_APPROVAL])->save();
            Approval::query()->create([
                'company_id' => $job->company_id,
                'objective_id' => $job->objective_id,
                'project_id' => $job->project_id,
                'job_id' => $job->id,
                'type' => 'PRODUCTION_DEPLOY',
                'risk_level' => $job->risk_level,
                'status' => 'PENDING',
                'requested_by_type' => 'SYSTEM',
                'requested_at' => now(),
                'metadata' => ['reason' => 'Production action requires approval'],
            ]);
            $this->audit->activity('Approval requested for '.$job->title, [
                'objective_id' => $job->objective_id,
                'project_id' => $job->project_id,
                'icon' => 'shield',
                'level' => 'warning',
            ], $job->company_id);

            return $job;
        }

        $resource = $this->router->route($job);
        $job->forceFill([
            'status' => JobStatus::QUEUED,
            'assigned_resource_id' => $resource?->id,
            'scheduled_at' => now(),
        ])->save();

        ExecuteWorkJob::dispatch($job->id)->onQueue($this->queueFor($job));

        $this->audit->record('job.dispatched', $job, companyId: $job->company_id);

        return $job->refresh();
    }

    public function retry(WorkJob $job): WorkJob
    {
        $job->forceFill([
            'status' => JobStatus::RETRYING,
            'retry_count' => $job->retry_count + 1,
        ])->save();

        if ($job->assigned_resource_id && $job->retry_count >= 1) {
            $fallback = $this->router->fallback($job, $job->resource?->provider?->value ?? 'CLAUDE');
            if ($fallback) {
                $job->forceFill(['assigned_resource_id' => $fallback->id])->save();
            }
        }

        return $this->dispatch($job->refresh());
    }

    public function cancel(WorkJob $job): WorkJob
    {
        $job->forceFill([
            'status' => JobStatus::CANCELLED,
            'finished_at' => now(),
        ])->save();

        $this->audit->record('job.cancelled', $job, companyId: $job->company_id);

        return $job;
    }

    protected function queueFor(WorkJob $job): string
    {
        return match ($job->type->value) {
            'RESEARCH', 'RESEARCH_REVIEW' => 'research',
            'DEVELOPMENT', 'REPAIR', 'GITHUB_SETUP', 'ISSUE_GENERATION' => 'engineering',
            'CODE_REVIEW' => 'review',
            'QA', 'BROWSER_QA' => 'qa',
            'STAGING_DEPLOY', 'PRODUCTION_DEPLOY' => 'deployment',
            'MONITORING', 'INCIDENT_DIAGNOSIS' => 'monitoring',
            default => 'ai',
        };
    }
}
