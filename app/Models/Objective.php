<?php

namespace App\Models;

use App\Enums\ObjectiveStatus;
use App\Enums\Priority;
use App\Enums\RiskLevel;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Objective extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'workflow_id', 'title', 'slug', 'description', 'goal',
        'success_criteria', 'constraints', 'priority', 'risk_level', 'status',
        'target_date', 'progress', 'started_at', 'completed_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'success_criteria' => 'array',
            'constraints' => 'array',
            'priority' => Priority::class,
            'risk_level' => RiskLevel::class,
            'status' => ObjectiveStatus::class,
            'target_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'progress' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function project(): HasOne
    {
        return $this->hasOne(Project::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(WorkJob::class);
    }

    public function artifacts(): HasMany
    {
        return $this->hasMany(Artifact::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }
}
