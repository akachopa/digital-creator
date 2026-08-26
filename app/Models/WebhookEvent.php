<?php

namespace App\Models;

use App\Support\UlidModel;

class WebhookEvent extends UlidModel
{
    protected $fillable = [
        'provider', 'event_type', 'external_id', 'idempotency_key',
        'headers', 'payload', 'status', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'headers' => 'array',
            'payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }
}
