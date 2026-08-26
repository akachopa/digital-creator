<?php

namespace App\Models;

use App\Enums\JobType;
use App\Enums\RiskLevel;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowStep extends UlidModel
{
    protected $fillable = [
        'workflow_id', 'name', 'code', 'sequence', 'job_type', 'risk_level',
        'executor_strategy', 'retry_policy', 'approval_policy', 'input_schema',
        'output_schema', 'configuration',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'job_type' => JobType::class,
            'risk_level' => RiskLevel::class,
            'retry_policy' => 'array',
            'approval_policy' => 'array',
            'input_schema' => 'array',
            'output_schema' => 'array',
            'configuration' => 'array',
        ];
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class);
    }
}
