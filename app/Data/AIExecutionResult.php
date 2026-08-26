<?php

namespace App\Data;

use App\Enums\ExecutionStatus;

class AIExecutionResult
{
    public function __construct(
        public ExecutionStatus $status,
        public mixed $output = null,
        public string $stdout = '',
        public string $stderr = '',
        public ?string $providerRunId = null,
        public ?string $model = null,
        public array $usage = [],
        public array $metrics = [],
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
        public float $confidence = 0,
        public bool $schemaValid = false,
    ) {}

    public function succeeded(): bool
    {
        return $this->status === ExecutionStatus::SUCCESS;
    }
}
