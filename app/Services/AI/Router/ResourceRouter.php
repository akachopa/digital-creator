<?php

namespace App\Services\AI\Router;

use App\Enums\JobType;
use App\Enums\ProviderCode;
use App\Enums\ResourceStatus;
use App\Models\AiResource;
use App\Models\WorkJob;

class ResourceRouter
{
    public function route(WorkJob $job, array $options = []): ?AiResource
    {
        $preferred = $options['preferred_provider'] ?? null;
        $excluded = $options['excluded_provider'] ?? [];
        $required = $options['required_capabilities'] ?? $this->capabilitiesFor($job->type);

        $candidates = AiResource::query()
            ->where('enabled', true)
            ->where('company_id', $job->company_id)
            ->whereNotIn('status', [ResourceStatus::DISABLED->value, ResourceStatus::OFFLINE->value, ResourceStatus::FAILED->value])
            ->get()
            ->filter(function (AiResource $resource) use ($excluded, $required) {
                if (in_array($resource->provider->value, $excluded, true)) {
                    return false;
                }

                $caps = $resource->capabilities ?? [];

                foreach ($required as $cap) {
                    if (! in_array($cap, $caps, true)) {
                        return false;
                    }
                }

                return true;
            });

        if ($preferred) {
            $match = $candidates->first(fn (AiResource $r) => $r->provider->value === $preferred && $r->isAvailable());
            if ($match) {
                return $match;
            }
        }

        $matrix = $this->matrixFor($job->type);

        foreach ($matrix as $code) {
            $match = $candidates
                ->filter(fn (AiResource $r) => $r->provider->value === $code)
                ->sortBy([
                    fn (AiResource $r) => $r->isAvailable() ? 0 : 1,
                    fn (AiResource $r) => $r->current_jobs / max(1, $r->max_concurrency),
                    fn (AiResource $r) => -$r->success_rate,
                    fn (AiResource $r) => $r->priority,
                ])
                ->first();

            if ($match) {
                return $match;
            }
        }

        return $candidates->sortBy([
            fn (AiResource $r) => $r->isAvailable() ? 0 : 1,
            fn (AiResource $r) => $r->priority,
        ])->first();
    }

    public function fallback(WorkJob $job, ProviderCode|string $failed): ?AiResource
    {
        $code = $failed instanceof ProviderCode ? $failed->value : $failed;

        return $this->route($job, ['excluded_provider' => [$code]]);
    }

    public function matrixFor(JobType|string $type): array
    {
        $key = $type instanceof JobType ? strtolower($type->value) : strtolower((string) $type);

        $map = [
            'research' => 'research',
            'research_review' => 'research_review',
            'product_spec' => 'product_spec',
            'technical_spec' => 'technical_spec',
            'development' => 'development',
            'repair' => 'debugging',
            'code_review' => 'code_review',
            'browser_qa' => 'browser_qa',
            'staging_deploy' => 'staging_deploy',
            'production_deploy' => 'production_deploy',
        ];

        $configKey = $map[$key] ?? $key;

        return config('factory.routing.'.$configKey, config('factory.routing.research'));
    }

    public function capabilitiesFor(JobType|string $type): array
    {
        $key = $type instanceof JobType ? $type->value : $type;

        return match ($key) {
            'RESEARCH', JobType::RESEARCH => ['research'],
            'RESEARCH_REVIEW', JobType::RESEARCH_REVIEW => ['review'],
            'PRODUCT_SPEC', JobType::PRODUCT_SPEC => ['product_analysis'],
            'TECHNICAL_SPEC', JobType::TECHNICAL_SPEC => ['technical_analysis'],
            'DEVELOPMENT', JobType::DEVELOPMENT, 'REPAIR', JobType::REPAIR => ['coding'],
            'CODE_REVIEW', JobType::CODE_REVIEW => ['code_review'],
            'BROWSER_QA', JobType::BROWSER_QA => ['browser_test'],
            'OBJECTIVE_ANALYSIS', JobType::OBJECTIVE_ANALYSIS => ['reasoning'],
            default => [],
        };
    }
}
