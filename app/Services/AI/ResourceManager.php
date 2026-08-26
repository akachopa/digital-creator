<?php

namespace App\Services\AI;

use App\Contracts\AIProviderInterface;
use App\Enums\ProviderCode;
use App\Enums\ResourceStatus;
use App\Models\AiResource;
use App\Services\AI\Providers\AntigravityCliProvider;
use App\Services\AI\Providers\ClaudeCliProvider;
use App\Services\AI\Providers\CodexCliProvider;
use App\Services\AI\Providers\CursorCloudProvider;
use App\Services\AI\Providers\HumanProvider;
use App\Services\AI\Providers\PlaywrightProvider;
use App\Services\Audit\AuditService;

class ResourceManager
{
    public function __construct(protected AuditService $audit) {}

    public function providerFor(AiResource|string $resource): AIProviderInterface
    {
        $code = $resource instanceof AiResource ? $resource->provider->value : $resource;

        return match ($code) {
            ProviderCode::CLAUDE->value, 'CLAUDE' => app(ClaudeCliProvider::class),
            ProviderCode::CODEX->value, 'CODEX' => app(CodexCliProvider::class),
            ProviderCode::ANTIGRAVITY->value, 'ANTIGRAVITY' => app(AntigravityCliProvider::class),
            ProviderCode::CURSOR->value, 'CURSOR' => app(CursorCloudProvider::class),
            ProviderCode::HUMAN->value, 'HUMAN' => app(HumanProvider::class),
            ProviderCode::PLAYWRIGHT->value, 'PLAYWRIGHT' => app(PlaywrightProvider::class),
            default => app(HumanProvider::class),
        };
    }

    public function healthCheck(AiResource $resource): AiResource
    {
        $health = $this->providerFor($resource)->healthCheck();

        $resource->forceFill([
            'status' => $health->status,
            'auth_status' => $health->authenticated ? 'AUTHENTICATED' : 'AUTH_REQUIRED',
            'last_health_check_at' => now(),
            'last_error' => $health->status === ResourceStatus::READY ? null : $health->message,
        ])->save();

        $this->audit->record('resource.health_check', $resource, after: $health->toArray(), companyId: $resource->company_id);

        return $resource->refresh();
    }

    public function acquire(AiResource $resource): bool
    {
        return $resource->newQuery()->whereKey($resource->id)
            ->whereColumn('current_jobs', '<', 'max_concurrency')
            ->update(['current_jobs' => $resource->current_jobs + 1, 'last_used_at' => now()]) > 0;
    }

    public function release(AiResource $resource): void
    {
        $resource->newQuery()->whereKey($resource->id)->where('current_jobs', '>', 0)
            ->decrement('current_jobs');
    }
}
