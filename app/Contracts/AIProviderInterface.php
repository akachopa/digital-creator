<?php

namespace App\Contracts;

use App\Data\AIExecutionRequest;
use App\Data\AIExecutionResult;
use App\Data\ProviderHealth;

interface AIProviderInterface
{
    public function getCode(): string;

    public function getCapabilities(): array;

    public function isAvailable(): bool;

    public function healthCheck(): ProviderHealth;

    public function execute(AIExecutionRequest $request): AIExecutionResult;
}
