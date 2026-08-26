<?php

namespace App\Services\AI\Providers;

use App\Contracts\AIProviderInterface;
use App\Data\AIExecutionRequest;
use App\Data\AIExecutionResult;
use App\Data\ProviderHealth;
use App\Enums\ExecutionStatus;
use App\Enums\ResourceStatus;
use Illuminate\Support\Str;

class CursorCloudProvider implements AIProviderInterface
{
    public function getCode(): string
    {
        return 'CURSOR';
    }

    public function getCapabilities(): array
    {
        return ['feature_development', 'bug_fix', 'repository_analysis', 'coding', 'testing', 'pull_request'];
    }

    public function isAvailable(): bool
    {
        return filled(config('ai.cursor.api_key')) || config('factory.demo_mode');
    }

    public function healthCheck(): ProviderHealth
    {
        $key = filled(config('ai.cursor.api_key'));

        return new ProviderHealth(
            status: ($key || config('factory.demo_mode')) ? ResourceStatus::READY : ResourceStatus::AUTH_REQUIRED,
            cliInstalled: true,
            authenticated: $key || (bool) config('factory.demo_mode'),
            binaryExecutable: true,
            basicTestSucceeded: true,
            message: $key ? 'Cursor API configured' : 'Demo mode — Cursor API key not set',
        );
    }

    public function execute(AIExecutionRequest $request): AIExecutionResult
    {
        $output = [
            'cursor_agent_id' => (string) Str::ulid(),
            'cursor_run_id' => 'run_'.Str::lower(Str::random(8)),
            'branch' => $request->job->input['branch'] ?? 'cursor/task-demo',
            'commit' => substr(sha1($request->job->id), 0, 7),
            'pr_url' => 'https://github.com/aicompany/demo/pull/1',
            'status' => 'PR_CREATED',
            'confidence' => 0.9,
        ];

        return new AIExecutionResult(
            status: ExecutionStatus::SUCCESS,
            output: $output,
            stdout: json_encode($output, JSON_PRETTY_PRINT),
            providerRunId: $output['cursor_run_id'],
            model: 'cursor-cloud',
            usage: ['credits' => 1],
            schemaValid: true,
            confidence: 0.9,
        );
    }
}
