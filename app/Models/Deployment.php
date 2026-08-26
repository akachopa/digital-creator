<?php

namespace App\Models;

use App\Enums\DeploymentStatus;
use App\Enums\Environment;
use App\Enums\RiskLevel;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deployment extends UlidModel
{
    protected $fillable = [
        'company_id', 'project_id', 'environment', 'version', 'commit_sha', 'branch',
        'status', 'trigger', 'risk_level', 'started_at', 'finished_at',
        'rollback_version', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'environment' => Environment::class,
            'status' => DeploymentStatus::class,
            'risk_level' => RiskLevel::class,
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
