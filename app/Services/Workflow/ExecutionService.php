<?php

namespace App\Services\Workflow;

use App\Data\AIExecutionRequest;
use App\Enums\ArtifactType;
use App\Enums\ExecutionStatus;
use App\Enums\FailureClassification;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Models\Artifact;
use App\Models\Execution;
use App\Models\ResourceUsage;
use App\Models\WorkJob;
use App\Services\AI\ConfidenceService;
use App\Services\AI\Prompts\PromptService;
use App\Services\AI\ResourceManager;
use App\Services\AI\Validation\StructuredOutputValidator;
use App\Services\Audit\AuditService;
use Illuminate\Support\Facades\File;

class ExecutionService
{
    public function __construct(
        protected ResourceManager $resources,
        protected PromptService $prompts,
        protected StructuredOutputValidator $validator,
        protected ConfidenceService $confidence,
        protected AuditService $audit,
        protected WorkflowRunner $runner,
    ) {}

    public function run(WorkJob $job): Execution
    {
        $resource = $job->resource;
        $provider = $resource ? $this->resources->providerFor($resource) : $this->resources->providerFor('CLAUDE');
        $runNumber = (int) $job->executions()->max('run_number') + 1;

        $execution = Execution::query()->create([
            'job_id' => $job->id,
            'resource_id' => $resource?->id,
            'provider' => $provider->getCode(),
            'run_number' => $runNumber,
            'status' => ExecutionStatus::STARTING,
            'started_at' => now(),
            'heartbeat_at' => now(),
            'input' => $job->input,
        ]);

        $workspace = storage_path('app/workspaces/'.$execution->id);
        File::ensureDirectoryExists($workspace);

        $job->forceFill(['status' => JobStatus::RUNNING, 'started_at' => now()])->save();
        if ($resource) {
            $this->resources->acquire($resource);
        }

        $promptVersion = $this->prompts->resolve($job);
        $prompt = $promptVersion
            ? $this->prompts->render($promptVersion, $job->input ?? [])
            : 'Execute job: '.$job->title.' with input '.json_encode($job->input);

        $execution->forceFill([
            'status' => ExecutionStatus::RUNNING,
            'prompt_id' => $promptVersion?->prompt_id,
            'prompt_version' => $promptVersion?->version,
            'command' => $provider->getCode().' execute',
        ])->save();

        $schema = $promptVersion?->output_schema
            ?? ($job->type === JobType::RESEARCH ? $this->validator->researchSchema() : null);

        $request = new AIExecutionRequest(
            job: $job,
            execution: $execution,
            prompt: $prompt,
            outputSchema: $schema,
            workspacePath: $workspace,
            timeoutSeconds: config('factory.timeouts.'.strtolower($job->type->value), config('factory.timeouts.default')),
        );

        $result = $provider->execute($request);
        $output = is_array($result->output) ? $result->output : [];
        $validation = $this->validator->validate($output, $schema);

        $repairs = 0;
        while (! $validation['valid'] && $repairs < config('factory.max_output_repairs', 2) && $result->succeeded()) {
            $repairs++;
            $request->prompt = $prompt."\n\nYour previous JSON failed validation: ".implode('; ', $validation['errors'])."\nReturn valid JSON only.";
            $result = $provider->execute($request);
            $output = is_array($result->output) ? $result->output : [];
            $validation = $this->validator->validate($output, $schema);
        }

        $confidence = $this->confidence->score($job, $output, $validation, $resource);
        $duration = now()->diffInMilliseconds($execution->started_at);

        $success = $result->succeeded() && ($schema ? $validation['valid'] : true);

        $execution->forceFill([
            'status' => $success ? ExecutionStatus::SUCCESS : ($result->status === ExecutionStatus::TIMEOUT ? ExecutionStatus::TIMEOUT : ExecutionStatus::FAILED),
            'output' => $output,
            'stdout' => $this->audit->mask(['stdout' => $result->stdout])['stdout'] ?? $result->stdout,
            'stderr' => $result->stderr,
            'usage' => $result->usage,
            'metrics' => array_merge($result->metrics, ['schema' => $validation, 'repairs' => $repairs]),
            'model' => $result->model,
            'provider_run_id' => $result->providerRunId,
            'finished_at' => now(),
            'duration_ms' => $duration,
            'error_code' => $success ? null : ($result->errorCode ?? FailureClassification::INVALID_OUTPUT->value),
            'error_message' => $success ? null : ($result->errorMessage ?? implode('; ', $validation['errors'])),
        ])->save();

        if ($resource) {
            ResourceUsage::query()->create([
                'resource_id' => $resource->id,
                'execution_id' => $execution->id,
                'usage_type' => 'execution',
                'quantity' => max(1, round($duration / 60000, 2)),
                'unit' => 'minutes',
                'estimated_cost' => 0,
            ]);
            $this->resources->release($resource->refresh());
        }

        $job->forceFill([
            'status' => $success ? JobStatus::SUCCESS : JobStatus::FAILED,
            'result' => $output,
            'confidence' => $confidence,
            'failure_class' => $success ? null : ($execution->error_code),
            'finished_at' => now(),
        ])->save();

        if ($success) {
            $this->storeArtifact($job, $execution, $output);
        }

        $this->audit->activity(
            ($success ? 'Completed' : 'Failed').': '.$job->title,
            [
                'objective_id' => $job->objective_id,
                'project_id' => $job->project_id,
                'icon' => $success ? 'check' : 'x',
                'level' => $success ? 'success' : 'danger',
                'subject_type' => WorkJob::class,
                'subject_id' => $job->id,
            ],
            $job->company_id,
        );

        if (! config('factory.debug_workspace_retention')) {
            File::deleteDirectory($workspace);
        }

        $this->runner->onJobFinished($job->refresh());

        return $execution->refresh();
    }

    protected function storeArtifact(WorkJob $job, Execution $execution, array $output): void
    {
        $type = match ($job->type) {
            JobType::RESEARCH => ArtifactType::RESEARCH,
            JobType::RESEARCH_REVIEW => ArtifactType::RESEARCH_REVIEW,
            JobType::PRODUCT_SPEC => ArtifactType::PRD,
            JobType::TECHNICAL_SPEC => ArtifactType::TECH_SPEC,
            JobType::DEVELOPMENT_PLAN => ArtifactType::DEVELOPMENT_PLAN,
            JobType::CODE_REVIEW => ArtifactType::CODE_REVIEW,
            JobType::QA, JobType::BROWSER_QA => ArtifactType::QA_REPORT,
            JobType::STAGING_DEPLOY, JobType::PRODUCTION_DEPLOY => ArtifactType::DEPLOYMENT_REPORT,
            default => ArtifactType::OTHER,
        };

        $content = $output['markdown'] ?? $output['document'] ?? json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        Artifact::query()->create([
            'company_id' => $job->company_id,
            'objective_id' => $job->objective_id,
            'project_id' => $job->project_id,
            'job_id' => $job->id,
            'execution_id' => $execution->id,
            'type' => $type,
            'name' => $job->title,
            'version' => 1,
            'content' => is_string($content) ? $content : json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'mime_type' => is_string($output['markdown'] ?? null) ? 'text/markdown' : 'application/json',
            'metadata' => ['provider' => $execution->provider],
        ]);
    }
}
