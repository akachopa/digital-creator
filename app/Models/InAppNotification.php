<?php

namespace App\Models;

use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InAppNotification extends UlidModel
{
    protected $fillable = [
        'company_id', 'user_id', 'type', 'title', 'body', 'url', 'level', 'read_at', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markRead(): void
    {
        $this->forceFill(['read_at' => now()])->save();
    }
}
