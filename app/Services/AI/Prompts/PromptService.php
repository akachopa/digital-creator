<?php

namespace App\Services\AI\Prompts;

use App\Models\Prompt;
use App\Models\PromptVersion;
use App\Models\WorkJob;

class PromptService
{
    public function resolve(WorkJob $job): ?PromptVersion
    {
        $code = strtolower($job->type->value);

        $prompt = Prompt::query()
            ->where('code', $code)
            ->where('status', 'ACTIVE')
            ->first();

        return $prompt?->current();
    }

    public function render(PromptVersion $version, array $context): string
    {
        $template = $version->template;

        foreach ($context as $key => $value) {
            $replace = is_array($value) ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : (string) $value;
            $template = str_replace('{{'.$key.'}}', $replace, $template);
        }

        return $template;
    }
}
