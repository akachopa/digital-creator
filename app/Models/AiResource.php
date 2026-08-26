<?php

namespace App\Models;

use App\Enums\AuthStatus;
use App\Enums\ProviderCode;
use App\Enums\ResourceStatus;
use App\Enums\ResourceType;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiResource extends UlidModel
{
    use SoftDeletes;

    protected $table = 'resources';

    protected $fillable = [
        'company_id', 'name', 'code', 'type', 'provider', 'status', 'capabilities',
        'configuration', 'priority', 'max_concurrency', 'current_jobs', 'success_rate',
        'failure_rate', 'average_duration_ms', 'last_used_at', 'last_health_check_at',
        'last_error', 'enabled', 'auth_status',
    ];

    protected function casts(): array
    {
        return [
            'type' => ResourceType::class,
            'provider' => ProviderCode::class,
            'status' => ResourceStatus::class,
            'auth_status' => AuthStatus::class,
            'capabilities' => 'array',
            'configuration' => 'array',
            'enabled' => 'boolean',
            'last_used_at' => 'datetime',
            'last_health_check_at' => 'datetime',
            'success_rate' => 'float',
            'failure_rate' => 'float',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(WorkJob::class, 'assigned_resource_id');
    }

    public function usage(): HasMany
    {
        return $this->hasMany(ResourceUsage::class, 'resource_id');
    }

    public function isAvailable(): bool
    {
        return $this->enabled
            && $this->status === ResourceStatus::READY
            && $this->current_jobs < $this->max_concurrency;
    }
}
