<?php

namespace Database\Seeders;

use App\Enums\JobType;
use App\Enums\WorkflowStatus;
use App\Models\AiResource;
use App\Models\Company;
use App\Models\Credential;
use App\Models\Policy;
use App\Models\Prompt;
use App\Models\PromptVersion;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowStep;
use App\Services\AI\Validation\StructuredOutputValidator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->create([
            'name' => 'AI Company',
            'slug' => 'ai-company',
            'status' => 'ACTIVE',
            'timezone' => 'Asia/Jakarta',
            'settings' => ['locale' => 'id', 'currency' => 'IDR'],
        ]);

        $users = [
            ['name' => 'Robbi Owner', 'email' => 'robbi@aicompany.test', 'role' => 'OWNER'],
            ['name' => 'Alya Admin', 'email' => 'admin@aicompany.test', 'role' => 'ADMIN'],
            ['name' => 'Dimas Operator', 'email' => 'operator@aicompany.test', 'role' => 'OPERATOR'],
            ['name' => 'Sinta Viewer', 'email' => 'viewer@aicompany.test', 'role' => 'VIEWER'],
        ];

        foreach ($users as $user) {
            User::query()->create([
                'company_id' => $company->id,
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'status' => 'ACTIVE',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        $workflow = Workflow::query()->create([
            'company_id' => $company->id,
            'name' => 'Digital Product Factory V1',
            'code' => 'digital_product_factory_v1',
            'version' => 1,
            'description' => 'Objective to production factory',
            'status' => WorkflowStatus::ACTIVE,
            'configuration' => ['progress_weights' => config('factory.progress_weights')],
        ]);

        $steps = [
            [1, 'Objective Analysis', 'objective_analysis', JobType::OBJECTIVE_ANALYSIS, 'LOW'],
            [2, 'Research', 'research', JobType::RESEARCH, 'LOW'],
            [3, 'Research Review', 'research_review', JobType::RESEARCH_REVIEW, 'LOW'],
            [4, 'Product Specification', 'product_spec', JobType::PRODUCT_SPEC, 'LOW'],
            [5, 'Technical Specification', 'technical_spec', JobType::TECHNICAL_SPEC, 'LOW'],
            [6, 'Development Plan', 'development_plan', JobType::DEVELOPMENT_PLAN, 'LOW'],
            [7, 'Project Setup', 'project_setup', JobType::PROJECT_SETUP, 'LOW'],
            [8, 'GitHub Setup', 'github_setup', JobType::GITHUB_SETUP, 'MEDIUM'],
            [9, 'Issue Generation', 'issue_generation', JobType::ISSUE_GENERATION, 'LOW'],
            [10, 'Development', 'development', JobType::DEVELOPMENT, 'MEDIUM'],
            [11, 'Code Review', 'code_review', JobType::CODE_REVIEW, 'MEDIUM'],
            [12, 'CI Validation', 'ci_validation', JobType::CI_VALIDATION, 'LOW'],
            [13, 'QA', 'qa', JobType::QA, 'MEDIUM'],
            [14, 'Staging Deploy', 'staging_deploy', JobType::STAGING_DEPLOY, 'MEDIUM'],
            [15, 'Browser QA', 'browser_qa', JobType::BROWSER_QA, 'MEDIUM'],
            [16, 'Deployment Approval', 'deployment_approval', JobType::DEPLOYMENT_APPROVAL, 'HIGH'],
            [17, 'Production Deploy', 'production_deploy', JobType::PRODUCTION_DEPLOY, 'HIGH'],
            [18, 'Production Smoke Test', 'production_smoke_test', JobType::PRODUCTION_SMOKE_TEST, 'HIGH'],
            [19, 'Monitoring', 'monitoring', JobType::MONITORING, 'MEDIUM'],
        ];

        foreach ($steps as [$seq, $name, $code, $type, $risk]) {
            WorkflowStep::query()->create([
                'workflow_id' => $workflow->id,
                'name' => $name,
                'code' => $code,
                'sequence' => $seq,
                'job_type' => $type,
                'risk_level' => $risk,
                'executor_strategy' => $code === 'deployment_approval' ? 'approval' : 'auto',
                'retry_policy' => ['max_retry' => $type === JobType::DEVELOPMENT ? 3 : 2],
                'approval_policy' => $type === JobType::PRODUCTION_DEPLOY ? ['required' => true] : ['required' => false],
                'output_schema' => $type === JobType::RESEARCH ? app(StructuredOutputValidator::class)->researchSchema() : null,
                'configuration' => ['timeout' => config('factory.timeouts.'.strtolower($type->value), 1800)],
            ]);
        }

        $resources = [
            ['Claude Pro', 'claude', 'AI_CLI', 'CLAUDE', ['research', 'reasoning', 'product_analysis', 'technical_analysis', 'code_review', 'coding', 'documentation', 'debugging'], 10, 2, 91, 4, 261000],
            ['Codex', 'codex', 'AI_CLI', 'CODEX', ['coding', 'repository_analysis', 'refactor', 'debugging', 'code_review', 'test_generation'], 20, 2, 88, 6, 190000],
            ['Antigravity', 'antigravity', 'AI_CLI', 'ANTIGRAVITY', ['research', 'web_research', 'reasoning', 'review', 'coding', 'browser_task'], 30, 1, 86, 7, 240000],
            ['Cursor Cloud', 'cursor', 'CODING_AGENT', 'CURSOR', ['feature_development', 'bug_fix', 'repository_analysis', 'coding', 'testing', 'pull_request'], 15, 3, 93, 5, 420000],
            ['Playwright', 'playwright', 'AUTOMATION', 'PLAYWRIGHT', ['browser_test', 'smoke_test', 'regression_test', 'screenshot'], 40, 2, 95, 3, 90000],
            ['GitHub Actions', 'github-actions', 'SYSTEM', 'GITHUB_ACTIONS', ['ci', 'deploy'], 50, 4, 97, 2, 180000],
            ['Hostinger', 'hostinger', 'SYSTEM', 'HOSTINGER', ['staging.deploy', 'production.deploy'], 60, 1, 96, 2, 120000],
            ['Human Operator', 'human', 'HUMAN', 'HUMAN', ['approval', 'review', 'decision', 'escalation'], 90, 5, 100, 0, 0],
        ];

        foreach ($resources as [$name, $code, $type, $provider, $caps, $priority, $conc, $success, $fail, $avg]) {
            AiResource::query()->create([
                'company_id' => $company->id,
                'name' => $name,
                'code' => $code,
                'type' => $type,
                'provider' => $provider,
                'status' => 'READY',
                'capabilities' => $caps,
                'configuration' => ['demo' => true],
                'priority' => $priority,
                'max_concurrency' => $conc,
                'current_jobs' => $code === 'cursor' ? 1 : 0,
                'success_rate' => $success,
                'failure_rate' => $fail,
                'average_duration_ms' => $avg,
                'last_used_at' => now()->subMinutes(12),
                'last_health_check_at' => now()->subMinutes(5),
                'enabled' => true,
                'auth_status' => 'AUTHENTICATED',
            ]);
        }

        $policies = [
            ['Cursor repository read', 'cursor.repo.read', 'ALLOW', 100, ['actor' => 'CURSOR'], ['repository.read']],
            ['Cursor branch create', 'cursor.branch.create', 'ALLOW', 100, ['actor' => 'CURSOR'], ['repository.branch.create', 'repository.branch.write', 'pull_request.create']],
            ['Deny production server', 'deny.production.server', 'DENY', 200, ['environment' => 'PRODUCTION'], ['production.server', 'production.database', 'dns.change']],
            ['Staging deploy allow', 'staging.deploy.allow', 'ALLOW', 80, ['environment' => 'STAGING'], ['staging.deploy']],
            ['Production deploy approval', 'production.deploy.approval', 'REQUIRE_APPROVAL', 180, ['environment' => 'PRODUCTION'], ['production.deploy']],
            ['AI CLI docs', 'ai.cli.docs', 'ALLOW', 90, ['actor' => 'AI'], ['repository.read', 'project.docs', 'staging.logs']],
            ['Deny credential read', 'deny.credential.read', 'DENY', 250, [], ['credential.read', 'production.write']],
        ];

        foreach ($policies as [$name, $code, $effect, $priority, $conditions, $actions]) {
            Policy::query()->create([
                'company_id' => $company->id,
                'name' => $name,
                'code' => $code,
                'description' => $name,
                'effect' => $effect,
                'priority' => $priority,
                'conditions' => $conditions,
                'actions' => $actions,
                'enabled' => true,
            ]);
        }

        $this->prompts($company->id, User::query()->where('email', 'robbi@aicompany.test')->first()->id);

        Credential::query()->create([
            'company_id' => $company->id,
            'name' => 'GitHub App (encrypted)',
            'kind' => 'GITHUB',
            'environment' => 'PRODUCTION',
            'status' => 'ACTIVE',
            'payload' => encrypt('demo-github-secret'),
        ]);
    }

    protected function prompts(string $companyId, string $userId): void
    {
        $items = [
            ['Research Prompt', 'research', 'research', 'You are a product research analyst.', 'Research the objective:\n{{objective}}\nReturn JSON matching schema.', ['version' => 2, 'success' => 91]],
            ['Research Review', 'research_review', 'review', 'You are an independent reviewer.', 'Review research JSON:\n{{research}}', ['version' => 1]],
            ['PRD Prompt', 'product_spec', 'prd', 'You are a product manager.', 'Write a PRD for {{objective}}', ['version' => 1]],
            ['Tech Spec Prompt', 'technical_spec', 'tech', 'You are a staff engineer.', 'Write a technical specification for {{objective}}', ['version' => 1]],
            ['Code Review Prompt', 'code_review', 'review', 'You are a principal engineer.', 'Review the diff against acceptance criteria.', ['version' => 1]],
        ];

        foreach ($items as [$name, $code, $type, $system, $template, $config]) {
            $prompt = Prompt::query()->create([
                'company_id' => $companyId,
                'name' => $name,
                'code' => $code,
                'type' => $type,
                'current_version' => $config['version'] ?? 1,
                'status' => 'ACTIVE',
            ]);
            for ($v = 1; $v <= $prompt->current_version; $v++) {
                PromptVersion::query()->create([
                    'prompt_id' => $prompt->id,
                    'version' => $v,
                    'system_prompt' => $system,
                    'template' => $template,
                    'output_schema' => $code === 'research' ? app(StructuredOutputValidator::class)->researchSchema() : null,
                    'configuration' => ['historical_success' => $v === 2 ? 91 : 84],
                    'created_by' => $userId,
                ]);
            }
        }
    }
}
