<?php

namespace App\Services\AI\Providers;

use App\Contracts\AIProviderInterface;
use App\Data\AIExecutionRequest;
use App\Data\AIExecutionResult;
use App\Data\ProviderHealth;
use App\Enums\ExecutionStatus;
use App\Enums\ResourceStatus;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

abstract class AbstractCliProvider implements AIProviderInterface
{
    public function __construct(
        protected string $code,
        protected array $capabilities,
        protected string $binary,
    ) {}

    public function getCode(): string
    {
        return $this->code;
    }

    public function getCapabilities(): array
    {
        return $this->capabilities;
    }

    public function isAvailable(): bool
    {
        if (config('factory.demo_mode')) {
            return true;
        }

        return $this->binaryExists();
    }

    public function healthCheck(): ProviderHealth
    {
        $installed = $this->binaryExists();

        if (config('factory.demo_mode')) {
            return new ProviderHealth(
                status: ResourceStatus::READY,
                cliInstalled: $installed,
                authenticated: true,
                binaryExecutable: $installed,
                basicTestSucceeded: true,
                quotaStatus: 'subscription',
                message: $installed ? 'CLI ready (demo overlay enabled)' : 'Demo mode — CLI not installed, mock execution active',
            );
        }

        return new ProviderHealth(
            status: $installed ? ResourceStatus::READY : ResourceStatus::OFFLINE,
            cliInstalled: $installed,
            authenticated: $installed,
            binaryExecutable: $installed,
            basicTestSucceeded: $installed,
            quotaStatus: $installed ? 'unknown' : 'n/a',
            message: $installed ? 'CLI detected' : 'Binary not found: '.$this->binary,
        );
    }

    public function execute(AIExecutionRequest $request): AIExecutionResult
    {
        if (config('factory.demo_mode') || ! $this->binaryExists()) {
            return $this->demoResult($request);
        }

        $process = new Process(
            [$this->binary, 'chat', '--print', $request->prompt],
            $request->workspacePath,
            null,
            null,
            $request->timeoutSeconds,
        );
        $process->run();

        $stdout = $process->getOutput();
        $json = $this->extractJson($stdout);

        return new AIExecutionResult(
            status: $process->isSuccessful() ? ExecutionStatus::SUCCESS : ExecutionStatus::FAILED,
            output: $json,
            stdout: $stdout,
            stderr: $process->getErrorOutput(),
            providerRunId: (string) Str::ulid(),
            model: $request->model,
            usage: ['duration_ms' => (int) ($process->getDuration() * 1000)],
            schemaValid: is_array($json),
            confidence: is_array($json) ? (float) ($json['confidence'] ?? 0.75) : 0,
            errorCode: $process->isSuccessful() ? null : 'PROVIDER_ERROR',
            errorMessage: $process->isSuccessful() ? null : $process->getErrorOutput(),
        );
    }

    protected function demoResult(AIExecutionRequest $request): AIExecutionResult
    {
        $output = DemoOutputFactory::forJob($request->job);

        return new AIExecutionResult(
            status: ExecutionStatus::SUCCESS,
            output: $output,
            stdout: json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            stderr: '',
            providerRunId: 'demo-'.$request->execution->id,
            model: $this->code.'-demo',
            usage: ['tokens' => 1240, 'duration_ms' => 2400],
            schemaValid: true,
            confidence: (float) ($output['confidence'] ?? 0.86),
        );
    }

    protected function binaryExists(): bool
    {
        $process = Process::fromShellCommandline('command -v '.escapeshellarg($this->binary));
        $process->run();

        return $process->isSuccessful();
    }

    protected function extractJson(string $stdout): mixed
    {
        $stdout = trim($stdout);
        if ($stdout === '') {
            return null;
        }

        $decoded = json_decode($stdout, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        if (preg_match('/\{.*\}/s', $stdout, $m)) {
            $decoded = json_decode($m[0], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return ['raw' => $stdout];
    }
}
