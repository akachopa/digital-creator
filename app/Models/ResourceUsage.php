<?php

namespace App\Models;

use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceUsage extends UlidModel
{
    protected $table = 'resource_usage';

    protected $fillable = [
        'resource_id', 'execution_id', 'usage_type', 'quantity', 'unit',
        'estimated_cost', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'float',
            'estimated_cost' => 'float',
            'metadata' => 'array',
        ];
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(AiResource::class, 'resource_id');
    }

    public function execution(): BelongsTo
    {
        return $this->belongsTo(Execution::class);
    }
}
