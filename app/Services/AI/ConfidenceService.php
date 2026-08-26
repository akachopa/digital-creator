<?php

namespace App\Services\AI;

use App\Models\AiResource;
use App\Models\WorkJob;

class ConfidenceService
{
    public function score(WorkJob $job, array $output, array $validation, ?AiResource $resource = null, ?float $reviewScore = null): float
    {
        $model = (float) ($output['confidence'] ?? 0.7);
        $completeness = (float) ($validation['completeness'] ?? 0.5);
        $sourceQuality = $this->sourceQuality($output);
        $review = $reviewScore ?? 0.8;
        $agreement = (float) ($output['cross_model_agreement'] ?? 0.75);
        $deterministic = ($validation['valid'] ?? false) ? 1.0 : 0.4;
        $historical = $resource ? min(1, ((float) $resource->success_rate) / 100) : 0.8;

        $final = ($model * 0.15)
            + ($completeness * 0.20)
            + ($sourceQuality * 0.10)
            + ($review * 0.15)
            + ($agreement * 0.10)
            + ($deterministic * 0.15)
            + ($historical * 0.15);

        return round(min(1, max(0, $final)), 4);
    }

    protected function sourceQuality(array $output): float
    {
        $sources = $output['sources'] ?? [];
        if (! is_array($sources) || $sources === []) {
            return 0.4;
        }

        $named = collect($sources)->filter(fn ($s) => is_array($s) ? ($s['url'] ?? $s['title'] ?? null) : filled($s))->count();

        return min(1, 0.5 + ($named * 0.1));
    }
}
