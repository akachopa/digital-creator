<?php

namespace App\Data;

use App\Models\Execution;
use App\Models\WorkJob;

class AIExecutionRequest
{
    public function __construct(
        public WorkJob $job,
        public Execution $execution,
        public string $prompt,
        public ?array $outputSchema = null,
        public array $tools = [],
        public array $context = [],
        public ?string $workspacePath = null,
        public int $timeoutSeconds = 1800,
        public ?string $model = null,
    ) {}
}
