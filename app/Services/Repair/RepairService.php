<?php

namespace App\Services\Repair;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\Priority;
use App\Models\Incident;
use App\Models\WorkJob;
use App\Services\Audit\AuditService;
use App\Services\Workflow\JobDispatcher;

class RepairService
{
    public function __construct(
        protected JobDispatcher $dispatcher,
        protected AuditService $audit,
    ) {}

    public function fromFailedJob(WorkJob $job): ?WorkJob
    {
        $loops = WorkJob::query()
            ->where('parent_job_id', $job->id)
            ->where('type', JobType::REPAIR)
            ->count();

        if ($loops >= config('factory.max_repair_loops', 3)) {
            $job->forceFill(['status' => JobStatus::BLOCKED])->save();
            $this->audit->activity('Repair loop exhausted for '.$job->title, [
                'objective_id' => $job->objective_id,
                'level' => 'danger',
                'icon' => 'alert',
            ], $job->company_id);

            return null;
        }

        $repair = WorkJob::query()->create([
            'company_id' => $job->company_id,
            'objective_id' => $job->objective_id,
            'project_id' => $job->project_id,
            'parent_job_id' => $job->id,
            'title' => 'Repair: '.$job->title,
            'description' => 'Follow-up repair after failure',
            'type' => JobType::REPAIR,
            'priority' => Priority::HIGH,
            'risk_level' => $job->risk_level,
            'status' => JobStatus::DRAFT,
            'input' => [
                'failed_job_id' => $job->id,
                'failure_class' => $job->failure_class,
                'result' => $job->result,
            ],
            'max_retry' => 2,
        ]);

        return $this->dispatcher->dispatch($repair);
    }

    public function fromIncident(Incident $incident): WorkJob
    {
        $repair = WorkJob::query()->create([
            'company_id' => $incident->company_id,
            'objective_id' => $incident->project?->objective_id,
            'project_id' => $incident->project_id,
            'title' => 'Auto-repair: '.$incident->title,
            'description' => $incident->description,
            'type' => JobType::REPAIR,
            'priority' => Priority::HIGH,
            'risk_level' => 'MEDIUM',
            'status' => JobStatus::DRAFT,
            'input' => ['incident_id' => $incident->id],
            'max_retry' => 2,
        ]);

        $incident->forceFill(['status' => 'REPAIRING'])->save();

        return $this->dispatcher->dispatch($repair);
    }
}
