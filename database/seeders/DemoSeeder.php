<?php

namespace Database\Seeders;

use App\Enums\ActorType;
use App\Models\Activity;
use App\Models\AiResource;
use App\Models\Approval;
use App\Models\Artifact;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Deployment;
use App\Models\Execution;
use App\Models\GithubIssue;
use App\Models\HumanIntervention;
use App\Models\InAppNotification;
use App\Models\Incident;
use App\Models\JobDependency;
use App\Models\MetricSnapshot;
use App\Models\Objective;
use App\Models\Project;
use App\Models\PullRequest;
use App\Models\Repository;
use App\Models\ResearchConflict;
use App\Models\ResourceUsage;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkJob;
use App\Services\AI\Providers\DemoOutputFactory;
use App\Services\Metrics\MetricsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->where('slug', 'ai-company')->firstOrFail();
        $owner = User::query()->where('email', 'robbi@aicompany.test')->firstOrFail();
        $workflow = Workflow::query()->where('code', 'digital_product_factory_v1')->with('steps')->firstOrFail();
        $resources = AiResource::query()->where('company_id', $company->id)->get()->keyBy('code');

        $this->receipt($company, $owner, $workflow, $resources);
        $this->grosir($company, $owner, $workflow, $resources);
        $this->restaurant($company, $owner, $workflow);

        MetricSnapshot::query()->create([
            'company_id' => $company->id,
            'scope' => 'company',
            'scope_id' => $company->id,
            'metrics' => app(MetricsService::class)->forCompany($company),
            'captured_at' => now(),
        ]);
    }

    protected function receipt(Company $company, User $owner, Workflow $workflow, $resources): void
    {
        $objective = Objective::query()->create([
            'company_id' => $company->id,
            'workflow_id' => $workflow->id,
            'title' => 'Build AI Receipt Extractor MVP',
            'slug' => 'ai-receipt-extractor',
            'description' => 'SaaS scan nota, ekstraksi AI, review, approval, dan export Excel.',
            'goal' => 'Launch MVP SaaS Scan Nota',
            'success_criteria' => [
                'repository created',
                'app generated',
                'tests >= 80% critical flows',
                'staging works',
                'Playwright main flow passes',
                'production deploy available',
                'monitoring works',
                'repair workflow works',
            ],
            'constraints' => ['Laravel stack', 'No autonomous production deploy', 'Indonesia-first UX'],
            'priority' => 'HIGH',
            'risk_level' => 'MEDIUM',
            'status' => 'RUNNING',
            'target_date' => '2026-09-30',
            'progress' => 68,
            'started_at' => now()->subHours(9),
            'created_by' => $owner->id,
        ]);

        $project = Project::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'name' => 'Receipt AI',
            'slug' => 'receipt-ai',
            'description' => 'Workspace, upload nota, extraction async, review, export Excel.',
            'status' => 'STAGING',
            'stack' => ['Laravel', 'PostgreSQL', 'Redis', 'Livewire', 'Playwright'],
            'staging_url' => 'https://receipt.staging.aicompany.test',
            'production_url' => null,
            'settings' => ['health' => '/health'],
            'metadata' => ['last_version' => '0.1.0'],
        ]);

        $repo = Repository::query()->create([
            'company_id' => $company->id,
            'project_id' => $project->id,
            'provider' => 'github',
            'owner' => 'aicompany',
            'name' => 'receipt-ai',
            'url' => 'https://github.com/aicompany/receipt-ai',
            'external_id' => '88421',
            'default_branch' => 'main',
            'status' => 'ACTIVE',
        ]);
        $project->update(['repository_id' => $repo->id]);

        $jobsByCode = [];
        $base = now()->subHours(8);
        $statuses = [
            'objective_analysis' => 'SUCCESS',
            'research' => 'SUCCESS',
            'research_review' => 'SUCCESS',
            'product_spec' => 'SUCCESS',
            'technical_spec' => 'SUCCESS',
            'development_plan' => 'SUCCESS',
            'project_setup' => 'SUCCESS',
            'github_setup' => 'SUCCESS',
            'issue_generation' => 'SUCCESS',
            'development' => 'RUNNING',
            'code_review' => 'SUCCESS',
            'ci_validation' => 'SUCCESS',
            'qa' => 'SUCCESS',
            'staging_deploy' => 'SUCCESS',
            'browser_qa' => 'SUCCESS',
            'deployment_approval' => 'WAITING_APPROVAL',
            'production_deploy' => 'DRAFT',
            'production_smoke_test' => 'DRAFT',
            'monitoring' => 'DRAFT',
        ];

        $resourceMap = [
            'research' => 'claude',
            'research_review' => 'antigravity',
            'product_spec' => 'claude',
            'technical_spec' => 'claude',
            'development_plan' => 'claude',
            'development' => 'cursor',
            'code_review' => 'claude',
            'ci_validation' => 'github-actions',
            'qa' => 'claude',
            'browser_qa' => 'playwright',
            'staging_deploy' => 'hostinger',
            'deployment_approval' => 'human',
            'production_deploy' => 'github-actions',
        ];

        $prev = null;
        foreach ($workflow->steps as $i => $step) {
            $status = $statuses[$step->code] ?? 'DRAFT';
            $started = $base->copy()->addMinutes($i * 12);
            $job = WorkJob::query()->create([
                'company_id' => $company->id,
                'objective_id' => $objective->id,
                'project_id' => $project->id,
                'workflow_id' => $workflow->id,
                'workflow_step_id' => $step->id,
                'title' => $step->name,
                'description' => $step->name.' for Receipt AI',
                'type' => $step->job_type,
                'priority' => 'HIGH',
                'risk_level' => $step->risk_level,
                'status' => $status,
                'assigned_resource_id' => $resources[$resourceMap[$step->code] ?? 'claude']->id ?? null,
                'input' => ['objective' => $objective->title, 'goal' => $objective->goal],
                'result' => $status === 'SUCCESS' ? DemoOutputFactory::forJob(new WorkJob(['type' => $step->job_type, 'title' => $step->name])) : null,
                'confidence' => $status === 'SUCCESS' ? 0.86 : null,
                'retry_count' => $step->code === 'development' ? 1 : 0,
                'max_retry' => 2,
                'started_at' => in_array($status, ['SUCCESS', 'RUNNING', 'WAITING_APPROVAL']) ? $started : null,
                'finished_at' => $status === 'SUCCESS' ? $started->copy()->addMinutes(8) : null,
            ]);
            $jobsByCode[$step->code] = $job;
            if ($prev) {
                JobDependency::query()->create([
                    'job_id' => $job->id,
                    'depends_on_job_id' => $prev->id,
                    'dependency_type' => 'REQUIRES_SUCCESS',
                ]);
            }
            $prev = $job;

            if (in_array($status, ['SUCCESS', 'RUNNING'])) {
                $ex = Execution::query()->create([
                    'job_id' => $job->id,
                    'resource_id' => $job->assigned_resource_id,
                    'provider' => $job->resource?->provider?->value ?? 'CLAUDE',
                    'model' => 'demo',
                    'provider_run_id' => 'demo-'.$job->id,
                    'run_number' => 1,
                    'status' => $status === 'RUNNING' ? 'RUNNING' : 'SUCCESS',
                    'input' => $job->input,
                    'output' => $job->result,
                    'stdout' => json_encode($job->result, JSON_PRETTY_PRINT),
                    'usage' => ['tokens' => 1800],
                    'started_at' => $job->started_at,
                    'finished_at' => $job->finished_at,
                    'duration_ms' => 240000,
                    'heartbeat_at' => now(),
                ]);
                ResourceUsage::query()->create([
                    'resource_id' => $job->assigned_resource_id,
                    'execution_id' => $ex->id,
                    'usage_type' => 'subscription_allocation',
                    'quantity' => 4,
                    'unit' => 'minutes',
                    'estimated_cost' => 0,
                ]);
            }
        }

        Artifact::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'job_id' => $jobsByCode['research']->id,
            'type' => 'RESEARCH',
            'name' => 'Receipt AI Market Research',
            'version' => 1,
            'content' => json_encode(DemoOutputFactory::research($jobsByCode['research']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'mime_type' => 'application/json',
        ]);

        Artifact::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'job_id' => $jobsByCode['product_spec']->id,
            'type' => 'PRD',
            'name' => 'Receipt AI PRD',
            'version' => 1,
            'mime_type' => 'text/markdown',
            'content' => $this->prdMarkdown(),
        ]);

        Artifact::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'job_id' => $jobsByCode['technical_spec']->id,
            'type' => 'TECH_SPEC',
            'name' => 'Receipt AI Technical Spec',
            'version' => 1,
            'mime_type' => 'text/markdown',
            'content' => $this->techMarkdown(),
        ]);

        Artifact::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'job_id' => $jobsByCode['development_plan']->id,
            'type' => 'DEVELOPMENT_PLAN',
            'name' => 'Development Plan',
            'version' => 1,
            'mime_type' => 'text/markdown',
            'content' => "# Development Plan\n\n## EPIC Auth\n- FEATURE Login\n- TASK session\n\n## EPIC Receipt\n- FEATURE Upload\n- FEATURE Extraction queue\n- FEATURE Review\n- FEATURE Export Excel\n",
        ]);

        $issueTitles = [
            'Authentication & session',
            'Workspace CRUD',
            'Members & roles',
            'Upload receipt',
            'Background extraction job',
            'Extracted fields schema',
            'Duplicate detection',
            'Review extraction UI',
            'Approval workflow',
            'Export Excel',
            'Activity timeline',
            'Health endpoint',
            'Playwright main flow',
            'Rate limit upload',
            'Image validation',
            'Notification on extraction done',
            'Staging deploy workflow',
            'Monitoring hooks',
        ];

        foreach ($issueTitles as $n => $title) {
            $status = $n < 12 ? 'DONE' : ($n < 15 ? 'PR_OPEN' : 'IN_PROGRESS');
            $issue = GithubIssue::query()->create([
                'project_id' => $project->id,
                'job_id' => $jobsByCode['issue_generation']->id,
                'repository_id' => $repo->id,
                'external_id' => (string) ($n + 1),
                'number' => $n + 1,
                'title' => $title,
                'status' => $status,
                'url' => $repo->url.'/issues/'.($n + 1),
                'branch' => 'cursor/'.Str::slug($title),
                'metadata' => ['body' => "# Context\nReceipt AI MVP\n\n# Acceptance Criteria\n- covered by tests"],
            ]);

            if ($n < 15) {
                PullRequest::query()->create([
                    'project_id' => $project->id,
                    'repository_id' => $repo->id,
                    'github_issue_id' => $issue->id,
                    'external_id' => (string) ($n + 1),
                    'number' => $n + 1,
                    'title' => $title,
                    'source_branch' => $issue->branch,
                    'target_branch' => 'main',
                    'url' => $repo->url.'/pull/'.($n + 1),
                    'status' => $n < 12 ? 'MERGED' : 'OPEN',
                    'review_status' => $n === 12 ? 'CHANGES_REQUIRED' : 'PASS',
                    'ci_status' => $n === 12 ? 'FAIL' : 'PASS',
                    'metadata' => [
                        'cursor_agent_id' => (string) Str::ulid(),
                        'cursor_run_id' => 'run_'.$n,
                        'commit' => substr(sha1($title), 0, 12),
                        'ai_review_score' => $n === 12 ? 61 : 92,
                    ],
                ]);
            }
        }

        $repairParent = WorkJob::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'parent_job_id' => $jobsByCode['development']->id,
            'title' => 'Development: Playwright main flow',
            'type' => 'DEVELOPMENT',
            'priority' => 'HIGH',
            'risk_level' => 'MEDIUM',
            'status' => 'FAILED',
            'assigned_resource_id' => $resources['cursor']->id,
            'failure_class' => 'TEST_FAILURE',
            'retry_count' => 1,
            'max_retry' => 3,
            'finished_at' => now()->subHours(2),
        ]);

        WorkJob::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'parent_job_id' => $repairParent->id,
            'title' => 'Repair: Playwright main flow',
            'type' => 'REPAIR',
            'priority' => 'HIGH',
            'risk_level' => 'MEDIUM',
            'status' => 'SUCCESS',
            'assigned_resource_id' => $resources['cursor']->id,
            'result' => ['fixed' => true],
            'confidence' => 0.9,
            'finished_at' => now()->subHour(),
        ]);

        $staging = Deployment::query()->create([
            'company_id' => $company->id,
            'project_id' => $project->id,
            'environment' => 'STAGING',
            'version' => '0.1.0',
            'commit_sha' => 'ab32c92',
            'branch' => 'main',
            'status' => 'SUCCESS',
            'trigger' => 'workflow',
            'risk_level' => 'LOW',
            'started_at' => now()->subHours(2),
            'finished_at' => now()->subHours(2)->addMinutes(6),
            'metadata' => ['health' => 'ok', 'previous_release' => null],
        ]);

        $prod = Deployment::query()->create([
            'company_id' => $company->id,
            'project_id' => $project->id,
            'environment' => 'PRODUCTION',
            'version' => '0.1.0',
            'commit_sha' => 'ab32c92',
            'branch' => 'main',
            'status' => 'QUEUED',
            'trigger' => 'approval',
            'risk_level' => 'LOW',
            'metadata' => ['tests' => 147, 'ai_review' => 92, 'browser_test' => 'PASS'],
        ]);

        Approval::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'job_id' => $jobsByCode['deployment_approval']->id,
            'deployment_id' => $prod->id,
            'type' => 'PRODUCTION_DEPLOY',
            'risk_level' => 'LOW',
            'status' => 'PENDING',
            'requested_by_type' => 'SYSTEM',
            'requested_at' => now()->subMinutes(40),
            'metadata' => [
                'version' => '0.1.0',
                'commit' => 'ab32c92',
                'ci' => 'PASS',
                'tests' => 147,
                'ai_review' => 92,
                'browser_test' => 'PASS',
            ],
        ]);

        Incident::query()->create([
            'company_id' => $company->id,
            'project_id' => $project->id,
            'deployment_id' => $staging->id,
            'environment' => 'STAGING',
            'severity' => 'MEDIUM',
            'source' => 'monitor',
            'title' => 'Queue lag on extraction worker',
            'description' => 'Redis queue depth spiked to 42 during load test.',
            'status' => 'RESOLVED',
            'detected_at' => now()->subHours(5),
            'acknowledged_at' => now()->subHours(5)->addMinutes(4),
            'resolved_at' => now()->subHours(4),
            'root_cause' => 'Horizon supervisor maxProcesses too low',
            'resolution' => 'Increased engineering queue workers to 3',
        ]);

        Incident::query()->create([
            'company_id' => $company->id,
            'project_id' => $project->id,
            'environment' => 'STAGING',
            'severity' => 'LOW',
            'source' => 'playwright',
            'title' => 'Flaky screenshot timeout on export',
            'description' => 'Export Excel took >10s once.',
            'status' => 'OPEN',
            'detected_at' => now()->subMinutes(50),
        ]);

        ResearchConflict::query()->create([
            'objective_id' => $objective->id,
            'job_id' => $jobsByCode['research_review']->id,
            'type' => 'pricing conflict',
            'summary' => 'Research A mensarankan 149rb, review menyebut 99rb lebih masuk untuk UMKM.',
            'sides' => ['research' => '149000', 'review' => '99000'],
            'status' => 'RESOLVED',
            'resolution' => 'Pakai dual: Free + Pro 149rb, uji 99rb sebagai promo.',
        ]);

        $timeline = [
            [now()->subHours(8)->addMinutes(12), 'Claude started research', 'SYSTEM'],
            [now()->subHours(8)->addMinutes(17), 'Research completed', 'AI'],
            [now()->subHours(8)->addMinutes(18), 'Antigravity started review', 'AI'],
            [now()->subHours(8)->addMinutes(23), 'Product specification generated', 'AI'],
            [now()->subHours(6), 'Created GitHub Issue #12', 'GITHUB'],
            [now()->subHours(5), 'Cursor started development', 'CURSOR'],
            [now()->subHours(3), 'Pull Request #8 created', 'CURSOR'],
            [now()->subHours(2)->addMinutes(4), 'Claude started code review', 'AI'],
            [now()->subHours(2), 'Staging deployed', 'SYSTEM'],
            [now()->subMinutes(40), 'Production approval requested', 'SYSTEM'],
        ];
        foreach ($timeline as [$at, $title, $actor]) {
            Activity::query()->create([
                'company_id' => $company->id,
                'objective_id' => $objective->id,
                'project_id' => $project->id,
                'actor_type' => $actor,
                'title' => $title,
                'level' => 'info',
                'occurred_at' => $at,
            ]);
            AuditLog::query()->create([
                'company_id' => $company->id,
                'actor_type' => $actor,
                'action' => Str::slug($title, '.'),
                'resource_type' => Objective::class,
                'resource_id' => $objective->id,
                'created_at' => $at,
            ]);
        }

        HumanIntervention::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'reason' => 'production_approval',
            'action' => 'requested',
            'outcome' => 'pending',
        ]);

        InAppNotification::query()->create([
            'company_id' => $company->id,
            'user_id' => $owner->id,
            'type' => 'approval_requested',
            'title' => 'Production approval needed',
            'body' => 'Receipt AI 0.1.0 siap production.',
            'url' => '/approvals',
            'level' => 'warning',
        ]);
    }

    protected function grosir(Company $company, User $owner, Workflow $workflow, $resources): void
    {
        $objective = Objective::query()->create([
            'company_id' => $company->id,
            'workflow_id' => $workflow->id,
            'title' => 'Grosir Inventory SaaS',
            'slug' => 'grosir-inventory-saas',
            'description' => 'Stok, pembelian, penjualan, dan rekonsiliasi gudang untuk grosir.',
            'goal' => 'MVP inventory multi-gudang',
            'success_criteria' => ['SKU master', 'stok realtime', 'PO', 'laporan stok'],
            'constraints' => ['Offline-first later', 'V1 online only'],
            'priority' => 'NORMAL',
            'risk_level' => 'MEDIUM',
            'status' => 'PLANNING',
            'target_date' => '2026-11-15',
            'progress' => 12,
            'started_at' => now()->subHours(2),
            'created_by' => $owner->id,
        ]);

        $project = Project::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'name' => 'Grosir OS',
            'slug' => 'grosir-os',
            'status' => 'PLANNING',
            'stack' => ['Laravel', 'PostgreSQL'],
        ]);

        foreach ($workflow->steps->take(3) as $i => $step) {
            $status = $i < 2 ? 'SUCCESS' : 'RUNNING';
            WorkJob::query()->create([
                'company_id' => $company->id,
                'objective_id' => $objective->id,
                'project_id' => $project->id,
                'workflow_id' => $workflow->id,
                'workflow_step_id' => $step->id,
                'title' => $step->name,
                'type' => $step->job_type,
                'priority' => 'NORMAL',
                'risk_level' => 'LOW',
                'status' => $status,
                'assigned_resource_id' => $resources[$i === 2 ? 'antigravity' : 'claude']->id,
                'confidence' => $status === 'SUCCESS' ? 0.82 : null,
                'started_at' => now()->subMinutes(80 - $i * 20),
                'finished_at' => $status === 'SUCCESS' ? now()->subMinutes(50) : null,
            ]);
        }

        Artifact::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'type' => 'RESEARCH',
            'name' => 'Grosir market notes',
            'content' => json_encode(['executive_summary' => 'Grosir butuh stok akurat antar gudang.', 'confidence' => 0.8], JSON_UNESCAPED_UNICODE),
            'mime_type' => 'application/json',
        ]);

        Activity::query()->create([
            'company_id' => $company->id,
            'objective_id' => $objective->id,
            'project_id' => $project->id,
            'actor_type' => ActorType::AI,
            'title' => 'Claude researching grosir inventory',
            'occurred_at' => now()->subHour(),
        ]);
    }

    protected function restaurant(Company $company, User $owner, Workflow $workflow): void
    {
        Objective::query()->create([
            'company_id' => $company->id,
            'workflow_id' => $workflow->id,
            'title' => 'Restaurant Management SaaS',
            'slug' => 'restaurant-management-saas',
            'description' => 'Meja, pesanan, dapur, dan pembayaran untuk restoran.',
            'goal' => 'MVP floor + kitchen display',
            'success_criteria' => ['table map', 'order flow', 'KDS', 'bill print'],
            'constraints' => ['Thermal printer later'],
            'priority' => 'LOW',
            'risk_level' => 'LOW',
            'status' => 'DRAFT',
            'target_date' => '2026-12-20',
            'progress' => 0,
            'created_by' => $owner->id,
        ]);
    }

    protected function prdMarkdown(): string
    {
        return <<<'MD'
# Product Overview
SaaS untuk scan nota, ekstraksi AI, review manusia, approval, dan export Excel.

# Problem Statement
UMKM dan finance ops masih merekap nota secara manual.

# Product Objective
Launch MVP Receipt AI yang berjalan di staging dengan flow utama lulus Playwright.

# Success Metrics
- Extraction accuracy > 90% field wajib
- Time-to-export < 3 menit per 10 nota
- Staging uptime selama uji

# Target User
Finance staff dan owner UMKM.

# Personas
- Rina, finance staff 28 th
- Budi, owner warung grosir

# Roles
Owner, Admin, Member, Reviewer

# Use Cases
Upload nota, review hasil, approve, export.

# User Stories
Sebagai finance, saya ingin mengunggah foto nota agar field terisi otomatis.

# Features
Auth, workspace, members, upload, async extract, duplicate detection, review, approval, export, activity.

# MVP Scope
Flow utama sampai Excel.

# Non-MVP Scope
Accounting integration, mobile native.

# Business Rules
Nota duplikat ditandai, bukan ditolak.

# Permissions
Owner mengelola workspace, member upload, reviewer approve.

# Main User Flow
Login → workspace → upload → wait extraction → review → approve → export.

# Edge Cases
Foto buram, PPN kosong, mata uang campuran.

# Acceptance Criteria
Seluruh success criteria objective terpenuhi.

# Future Improvements
Auto-ledger, WhatsApp inbox.
MD;
    }

    protected function techMarkdown(): string
    {
        return <<<'MD'
# Architecture
Modular Laravel monolith, queue worker terpisah untuk extraction.

# Stack
Laravel, PostgreSQL, Redis, Horizon, Livewire, Playwright.

# Application Modules
Auth, Workspace, Receipt, Extraction, Review, Export, Activity.

# Database Design
workspaces, receipts, extracted_fields, reviews, exports.

# Relationships
Workspace has many receipts; receipt has one extraction.

# Authentication
Session + verified email.

# Authorization
Policies per workspace role.

# API
Internal JSON for extraction callbacks.

# Queue
extraction, notifications.

# Cache
Redis for dashboard counters.

# Storage
S3-compatible for images.

# Notifications
In-app when extraction completes.

# Logging
Masked PII.

# Monitoring
GET /health

# Security
Signed uploads, virus-size limit, no public bucket listing.

# Testing
PHPUnit + Playwright main flow.

# CI/CD
GitHub Actions: test, pint, phpstan, build.

# Deployment
Staging auto, production approval.

# Backup
Daily PostgreSQL.

# Scaling
Horizontal workers first.

## Decision
Queue extraction, bukan sync.
Reason: timeout foto besar.
Alternative: inline AI.
Tradeoff: complexity vs UX.
MD;
    }
}
