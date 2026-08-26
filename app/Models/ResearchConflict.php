<?php

namespace App\Models;

use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchConflict extends UlidModel
{
    protected $fillable = [
        'objective_id', 'job_id', 'type', 'summary', 'sides',
        'status', 'resolution', 'judge_job_id',
    ];

    protected function casts(): array
    {
        return [
            'sides' => 'array',
        ];
    }

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }
}
