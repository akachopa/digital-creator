<?php

namespace App\Data;

use App\Enums\ResourceStatus;

class ProviderHealth
{
    public function __construct(
        public ResourceStatus $status,
        public bool $cliInstalled = false,
        public bool $authenticated = false,
        public bool $binaryExecutable = false,
        public bool $basicTestSucceeded = false,
        public ?string $quotaStatus = null,
        public ?string $lastSuccessfulExecution = null,
        public ?string $message = null,
        public array $details = [],
    ) {}

    public function toArray(): array
    {
        return [
            'status' => $this->status->value,
            'cli_installed' => $this->cliInstalled,
            'authenticated' => $this->authenticated,
            'binary_executable' => $this->binaryExecutable,
            'basic_test_succeeded' => $this->basicTestSucceeded,
            'quota_status' => $this->quotaStatus,
            'last_successful_execution' => $this->lastSuccessfulExecution,
            'message' => $this->message,
            'details' => $this->details,
        ];
    }
}
