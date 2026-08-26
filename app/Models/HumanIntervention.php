<?php

namespace App\Models;

use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HumanIntervention extends UlidModel
{
    protected $fillable = [
        'company_id', 'job_id', 'objective_id', 'user_id', 'reason',
        'action', 'duration_seconds', 'outcome', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
