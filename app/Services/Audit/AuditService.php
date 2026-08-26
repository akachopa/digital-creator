<?php

namespace App\Services\Audit;

use App\Enums\ActorType;
use App\Models\Activity;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public function record(
        string $action,
        ?Model $resource = null,
        ?array $before = null,
        ?array $after = null,
        array $metadata = [],
        ?ActorType $actorType = null,
        ?string $actorId = null,
        ?string $companyId = null,
    ): AuditLog {
        $user = Auth::user();

        return AuditLog::query()->create([
            'company_id' => $companyId ?? $user?->company_id ?? ($resource->company_id ?? null),
            'actor_type' => $actorType ?? ($user ? ActorType::HUMAN : ActorType::SYSTEM),
            'actor_id' => $actorId ?? $user?->id,
            'action' => $action,
            'resource_type' => $resource ? $resource::class : null,
            'resource_id' => $resource?->getKey(),
            'before' => $before,
            'after' => $after,
            'metadata' => $this->mask($metadata),
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }

    public function activity(
        string $title,
        array $attrs = [],
        ?string $companyId = null,
    ): Activity {
        $user = Auth::user();

        return Activity::query()->create(array_merge([
            'company_id' => $companyId ?? $user?->company_id,
            'actor_type' => $user ? ActorType::HUMAN : ActorType::SYSTEM,
            'actor_id' => $user?->id,
            'title' => $title,
            'level' => 'info',
            'occurred_at' => now(),
        ], $attrs));
    }

    public function mask(array $data): array
    {
        $sensitive = ['password', 'token', 'secret', 'api_key', 'private_key', 'authorization', 'cookie'];

        array_walk_recursive($data, function (&$value, $key) use ($sensitive) {
            foreach ($sensitive as $needle) {
                if (is_string($key) && str_contains(strtolower($key), $needle)) {
                    $value = '***';
                }
            }
            if (is_string($value) && preg_match('/(API_KEY|TOKEN|PASSWORD|SECRET)\s*=\s*\S+/i', $value)) {
                $value = preg_replace('/(API_KEY|TOKEN|PASSWORD|SECRET)\s*=\s*\S+/i', '$1=***', $value);
            }
        });

        return $data;
    }
}
