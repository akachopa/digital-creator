<?php

namespace App\Models;

use App\Enums\ExecutionStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Execution extends UlidModel
{
    protected $fillable = [
        'job_id', 'resource_id', 'provider', 'model', 'provider_run_id', 'run_number',
        'status', 'prompt_id', 'prompt_version', 'command', 'input', 'output',
        'stdout', 'stderr', 'usage', 'metrics', 'heartbeat_at', 'started_at',
        'finished_at', 'duration_ms', 'error_code', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'status' => ExecutionStatus::class,
            'input' => 'array',
            'output' => 'array',
            'usage' => 'array',
            'metrics' => 'array',
            'heartbeat_at' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'run_number' => 'integer',
            'duration_ms' => 'integer',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(AiResource::class, 'resource_id');
    }

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class);
    }

    public function artifacts(): HasMany
    {
        return $this->hasMany(Artifact::class);
    }
}
