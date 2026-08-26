<?php

namespace App\Models;

use App\Enums\ActorType;
use App\Enums\ApprovalStatus;
use App\Enums\ApprovalType;
use App\Enums\RiskLevel;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends UlidModel
{
    protected $fillable = [
        'company_id', 'objective_id', 'project_id', 'job_id', 'deployment_id',
        'type', 'risk_level', 'status', 'requested_by_type', 'requested_by_id',
        'requested_at', 'reviewed_by', 'reviewed_at', 'reason', 'expires_at', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'type' => ApprovalType::class,
            'risk_level' => RiskLevel::class,
            'status' => ApprovalStatus::class,
            'requested_by_type' => ActorType::class,
            'requested_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'expires_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }

    public function deployment(): BelongsTo
    {
        return $this->belongsTo(Deployment::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === ApprovalStatus::PENDING;
    }
}
