<?php

namespace App\Models;

use App\Enums\ActorType;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends UlidModel
{
    public $timestamps = false;

    protected $fillable = [
        'company_id', 'actor_type', 'actor_id', 'action', 'resource_type',
        'resource_id', 'before', 'after', 'metadata', 'ip_address', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'actor_type' => ActorType::class,
            'before' => 'array',
            'after' => 'array',
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
