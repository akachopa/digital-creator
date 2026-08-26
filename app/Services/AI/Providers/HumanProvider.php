<?php

namespace App\Services\AI\Providers;

use App\Contracts\AIProviderInterface;
use App\Data\AIExecutionRequest;
use App\Data\AIExecutionResult;
use App\Data\ProviderHealth;
use App\Enums\ExecutionStatus;
use App\Enums\ResourceStatus;

class HumanProvider implements AIProviderInterface
{
    public function getCode(): string
    {
        return 'HUMAN';
    }

    public function getCapabilities(): array
    {
        return ['approval', 'review', 'decision', 'escalation'];
    }

    public function isAvailable(): bool
    {
        return true;
    }

    public function healthCheck(): ProviderHealth
    {
        return new ProviderHealth(
            status: ResourceStatus::READY,
            cliInstalled: true,
            authenticated: true,
            binaryExecutable: true,
            basicTestSucceeded: true,
            message: 'Human operators available via dashboard',
        );
    }

    public function execute(AIExecutionRequest $request): AIExecutionResult
    {
        return new AIExecutionResult(
            status: ExecutionStatus::SUCCESS,
            output: ['waiting' => true, 'message' => 'Escalated to human'],
            stdout: 'Human escalation recorded',
            confidence: 1,
        );
    }
}
