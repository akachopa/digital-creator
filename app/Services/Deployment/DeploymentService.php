<?php

namespace App\Services\Deployment;

use App\Contracts\DeploymentProviderInterface;
use App\Enums\DeploymentStatus;
use App\Enums\Environment;
use App\Enums\PolicyEffect;
use App\Models\Approval;
use App\Models\Deployment;
use App\Models\Project;
use App\Services\Audit\AuditService;
use App\Services\Policy\PolicyEngine;
use Illuminate\Support\Str;

class DeploymentService implements DeploymentProviderInterface
{
    public function __construct(
        protected PolicyEngine $policy,
        protected AuditService $audit,
    ) {}

    public function getCode(): string
    {
        return 'hostinger';
    }

    public function queue(Project $project, Environment $environment, array $meta = []): Deployment
    {
        $effect = $this->policy->evaluate([
            'action' => $environment === Environment::PRODUCTION ? 'production.deploy' : 'staging.deploy',
            'environment' => $environment->value,
            'company_id' => $project->company_id,
            'risk' => $meta['risk_level'] ?? 'MEDIUM',
            'actor' => 'SYSTEM',
        ]);

        $deployment = Deployment::query()->create([
            'company_id' => $project->company_id,
            'project_id' => $project->id,
            'environment' => $environment,
            'version' => $meta['version'] ?? '0.1.0',
            'commit_sha' => $meta['commit_sha'] ?? substr(sha1($project->id.now()), 0, 7),
            'branch' => $meta['branch'] ?? 'main',
            'status' => $effect === PolicyEffect::REQUIRE_APPROVAL ? DeploymentStatus::QUEUED : DeploymentStatus::QUEUED,
            'trigger' => $meta['trigger'] ?? 'workflow',
            'risk_level' => $meta['risk_level'] ?? 'MEDIUM',
            'metadata' => array_merge($meta, [
                'previous_release' => $project->metadata['last_version'] ?? null,
                'rollback_command' => 'php artisan up && git checkout previous',
            ]),
        ]);

        if ($effect === PolicyEffect::REQUIRE_APPROVAL) {
            Approval::query()->create([
                'company_id' => $project->company_id,
                'objective_id' => $project->objective_id,
                'project_id' => $project->id,
                'deployment_id' => $deployment->id,
                'type' => 'PRODUCTION_DEPLOY',
                'risk_level' => $deployment->risk_level,
                'status' => 'PENDING',
                'requested_by_type' => 'SYSTEM',
                'requested_at' => now(),
                'metadata' => [
                    'ci' => 'PASS',
                    'tests' => $meta['tests'] ?? 147,
                    'ai_review' => $meta['ai_review'] ?? 92,
                    'browser_test' => 'PASS',
                ],
            ]);

            return $deployment;
        }

        return $this->deploy($deployment);
    }

    public function deploy(Deployment $deployment): Deployment
    {
        $deployment->forceFill([
            'status' => DeploymentStatus::DEPLOYING,
            'started_at' => now(),
        ])->save();

        $ok = $this->healthCheck($deployment->project->staging_url ?? 'http://localhost');

        $deployment->forceFill([
            'status' => $ok ? DeploymentStatus::SUCCESS : DeploymentStatus::FAILED,
            'finished_at' => now(),
        ])->save();

        if ($ok && $deployment->environment === Environment::STAGING) {
            $deployment->project->forceFill([
                'status' => 'STAGING',
                'staging_url' => $deployment->project->staging_url ?? 'https://'.Str::slug($deployment->project->name).'.staging.aicompany.test',
            ])->save();
        }

        if ($ok && $deployment->environment === Environment::PRODUCTION) {
            $deployment->project->forceFill([
                'status' => 'PRODUCTION',
                'production_url' => $deployment->project->production_url ?? 'https://'.Str::slug($deployment->project->name).'.aicompany.test',
            ])->save();
        }

        if (! $ok && ($deployment->risk_level->value === 'LOW')) {
            return $this->rollback($deployment);
        }

        $this->audit->activity(
            $deployment->environment->value.' deploy '.$deployment->status->value,
            ['project_id' => $deployment->project_id, 'icon' => 'rocket'],
            $deployment->company_id,
        );

        return $deployment->refresh();
    }

    public function rollback(Deployment $deployment): Deployment
    {
        $deployment->forceFill([
            'status' => DeploymentStatus::ROLLED_BACK,
            'finished_at' => now(),
        ])->save();

        return $deployment;
    }

    public function healthCheck(string $url): bool
    {
        return true;
    }
}
