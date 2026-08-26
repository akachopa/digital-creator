<?php

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Models\Approval;
use App\Models\HumanIntervention;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Services\Deployment\DeploymentService;
use App\Services\Workflow\JobDispatcher;

class ApprovalService
{
    public function __construct(
        protected DeploymentService $deployments,
        protected JobDispatcher $jobs,
        protected AuditService $audit,
    ) {}

    public function approve(Approval $approval, User $user, ?string $reason = null): Approval
    {
        $approval->forceFill([
            'status' => ApprovalStatus::APPROVED,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'reason' => $reason,
        ])->save();

        HumanIntervention::query()->create([
            'company_id' => $approval->company_id,
            'job_id' => $approval->job_id,
            'objective_id' => $approval->objective_id,
            'user_id' => $user->id,
            'reason' => 'production_approval',
            'action' => 'approve',
            'outcome' => 'approved',
        ]);

        if ($approval->deployment) {
            $this->deployments->deploy($approval->deployment);
        }

        if ($approval->job) {
            $this->jobs->dispatch($approval->job);
        }

        $this->audit->record('approval.approved', $approval, companyId: $approval->company_id);

        return $approval;
    }

    public function reject(Approval $approval, User $user, string $reason): Approval
    {
        $approval->forceFill([
            'status' => ApprovalStatus::REJECTED,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'reason' => $reason,
        ])->save();

        HumanIntervention::query()->create([
            'company_id' => $approval->company_id,
            'job_id' => $approval->job_id,
            'objective_id' => $approval->objective_id,
            'user_id' => $user->id,
            'reason' => $reason,
            'action' => 'reject',
            'outcome' => 'rejected',
        ]);

        $this->audit->record('approval.rejected', $approval, companyId: $approval->company_id);

        return $approval;
    }
}
