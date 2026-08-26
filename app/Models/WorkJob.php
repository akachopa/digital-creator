<?php

namespace App\Models;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\Priority;
use App\Enums\RiskLevel;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkJob extends UlidModel
{
    use SoftDeletes;

    protected $table = 'jobs';

    protected $fillable = [
        'company_id', 'objective_id', 'project_id', 'workflow_id', 'workflow_step_id',
        'parent_job_id', 'title', 'description', 'type', 'priority', 'risk_level',
        'status', 'assigned_resource_id', 'input', 'expected_output', 'result',
        'confidence', 'retry_count', 'max_retry', 'failure_class', 'idempotency_key',
        'scheduled_at', 'started_at', 'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => JobType::class,
            'priority' => Priority::class,
            'risk_level' => RiskLevel::class,
            'status' => JobStatus::class,
            'input' => 'array',
            'expected_output' => 'array',
            'result' => 'array',
            'confidence' => 'float',
            'retry_count' => 'integer',
            'max_retry' => 'integer',
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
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

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class);
    }

    public function step(): BelongsTo
    {
        return $this->belongsTo(WorkflowStep::class, 'workflow_step_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_job_id');
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(AiResource::class, 'assigned_resource_id');
    }

    public function executions(): HasMany
    {
        return $this->hasMany(Execution::class, 'job_id');
    }

    public function artifacts(): HasMany
    {
        return $this->hasMany(Artifact::class, 'job_id');
    }

    public function dependencies(): HasMany
    {
        return $this->hasMany(JobDependency::class, 'job_id');
    }

    public function dependents(): HasMany
    {
        return $this->hasMany(JobDependency::class, 'depends_on_job_id');
    }

    public function durationSeconds(): ?int
    {
        if (! $this->started_at) {
            return null;
        }

        return $this->started_at->diffInSeconds($this->finished_at ?? now());
    }
}
