<?php

namespace App\Models;

use App\Enums\ActorType;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends UlidModel
{
    protected $fillable = [
        'company_id', 'objective_id', 'project_id', 'actor_type', 'actor_id',
        'title', 'body', 'icon', 'level', 'subject_type', 'subject_id',
        'metadata', 'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'actor_type' => ActorType::class,
            'metadata' => 'array',
            'occurred_at' => 'datetime',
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

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
