<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status', 32)->default('ACTIVE');
            $table->string('timezone')->default('Asia/Jakarta');
            $table->jsonb('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
        });

        Schema::create('workflows', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->nullable()->index();
            $table->string('name');
            $table->string('code');
            $table->unsignedInteger('version')->default(1);
            $table->text('description')->nullable();
            $table->string('status', 32)->default('DRAFT');
            $table->jsonb('configuration')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['code', 'version']);
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
        });

        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('workflow_id')->index();
            $table->string('name');
            $table->string('code');
            $table->unsignedInteger('sequence');
            $table->string('job_type', 64);
            $table->string('risk_level', 32)->default('LOW');
            $table->string('executor_strategy')->default('auto');
            $table->jsonb('retry_policy')->nullable();
            $table->jsonb('approval_policy')->nullable();
            $table->jsonb('input_schema')->nullable();
            $table->jsonb('output_schema')->nullable();
            $table->jsonb('configuration')->nullable();
            $table->timestamps();
            $table->unique(['workflow_id', 'code']);
            $table->index(['workflow_id', 'sequence']);
            $table->foreign('workflow_id')->references('id')->on('workflows')->cascadeOnDelete();
        });

        Schema::create('objectives', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('workflow_id')->nullable()->index();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->text('goal')->nullable();
            $table->jsonb('success_criteria')->nullable();
            $table->jsonb('constraints')->nullable();
            $table->string('priority', 32)->default('NORMAL');
            $table->string('risk_level', 32)->default('MEDIUM');
            $table->string('status', 32)->default('DRAFT');
            $table->date('target_date')->nullable();
            $table->unsignedInteger('progress')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->ulid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'slug']);
            $table->index(['company_id', 'status']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('workflow_id')->references('id')->on('workflows')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('objective_id')->nullable()->index();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('PLANNING');
            $table->jsonb('stack')->nullable();
            $table->ulid('repository_id')->nullable();
            $table->string('staging_url')->nullable();
            $table->string('production_url')->nullable();
            $table->jsonb('settings')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'slug']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('objective_id')->references('id')->on('objectives')->nullOnDelete();
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->nullable()->index();
            $table->string('name');
            $table->string('code');
            $table->string('type', 32);
            $table->string('provider', 64);
            $table->string('status', 32)->default('READY');
            $table->jsonb('capabilities')->nullable();
            $table->jsonb('configuration')->nullable();
            $table->unsignedInteger('priority')->default(100);
            $table->unsignedInteger('max_concurrency')->default(1);
            $table->unsignedInteger('current_jobs')->default(0);
            $table->decimal('success_rate', 5, 2)->default(0);
            $table->decimal('failure_rate', 5, 2)->default(0);
            $table->unsignedBigInteger('average_duration_ms')->default(0);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('last_health_check_at')->nullable();
            $table->text('last_error')->nullable();
            $table->boolean('enabled')->default(true);
            $table->string('auth_status', 32)->default('UNKNOWN');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
            $table->index('status');
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
        });

        Schema::create('prompts', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->nullable()->index();
            $table->string('name');
            $table->string('code');
            $table->string('type', 64);
            $table->unsignedInteger('current_version')->default(1);
            $table->string('status', 32)->default('DRAFT');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['code']);
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
        });

        Schema::create('prompt_versions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('prompt_id')->index();
            $table->unsignedInteger('version');
            $table->longText('system_prompt');
            $table->longText('template');
            $table->jsonb('output_schema')->nullable();
            $table->jsonb('configuration')->nullable();
            $table->ulid('created_by')->nullable();
            $table->timestamps();
            $table->unique(['prompt_id', 'version']);
            $table->foreign('prompt_id')->references('id')->on('prompts')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('objective_id')->index();
            $table->ulid('project_id')->nullable()->index();
            $table->ulid('workflow_id')->nullable()->index();
            $table->ulid('workflow_step_id')->nullable()->index();
            $table->ulid('parent_job_id')->nullable()->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type', 64);
            $table->string('priority', 32)->default('NORMAL');
            $table->string('risk_level', 32)->default('LOW');
            $table->string('status', 32)->default('DRAFT');
            $table->ulid('assigned_resource_id')->nullable()->index();
            $table->jsonb('input')->nullable();
            $table->jsonb('expected_output')->nullable();
            $table->jsonb('result')->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->unsignedInteger('retry_count')->default(0);
            $table->unsignedInteger('max_retry')->default(2);
            $table->string('failure_class', 64)->nullable();
            $table->string('idempotency_key')->nullable()->unique();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'priority']);
            $table->index(['project_id', 'status']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('objective_id')->references('id')->on('objectives')->cascadeOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            $table->foreign('workflow_id')->references('id')->on('workflows')->nullOnDelete();
            $table->foreign('workflow_step_id')->references('id')->on('workflow_steps')->nullOnDelete();
            $table->foreign('assigned_resource_id')->references('id')->on('resources')->nullOnDelete();
        });

        Schema::table('jobs', function (Blueprint $table) {
            $table->foreign('parent_job_id')->references('id')->on('jobs')->nullOnDelete();
        });

        Schema::create('job_dependencies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('job_id')->index();
            $table->ulid('depends_on_job_id')->index();
            $table->string('dependency_type', 32)->default('REQUIRES_SUCCESS');
            $table->timestamps();
            $table->unique(['job_id', 'depends_on_job_id']);
            $table->foreign('job_id')->references('id')->on('jobs')->cascadeOnDelete();
            $table->foreign('depends_on_job_id')->references('id')->on('jobs')->cascadeOnDelete();
        });

        Schema::create('executions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('job_id')->index();
            $table->ulid('resource_id')->nullable()->index();
            $table->string('provider', 64);
            $table->string('model')->nullable();
            $table->string('provider_run_id')->nullable();
            $table->unsignedInteger('run_number')->default(1);
            $table->string('status', 32)->default('STARTING');
            $table->ulid('prompt_id')->nullable();
            $table->unsignedInteger('prompt_version')->nullable();
            $table->text('command')->nullable();
            $table->jsonb('input')->nullable();
            $table->jsonb('output')->nullable();
            $table->longText('stdout')->nullable();
            $table->longText('stderr')->nullable();
            $table->jsonb('usage')->nullable();
            $table->jsonb('metrics')->nullable();
            $table->timestamp('heartbeat_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedBigInteger('duration_ms')->nullable();
            $table->string('error_code', 64)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->index(['job_id', 'status']);
            $table->foreign('job_id')->references('id')->on('jobs')->cascadeOnDelete();
            $table->foreign('resource_id')->references('id')->on('resources')->nullOnDelete();
            $table->foreign('prompt_id')->references('id')->on('prompts')->nullOnDelete();
        });

        Schema::create('artifacts', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('objective_id')->nullable()->index();
            $table->ulid('project_id')->nullable()->index();
            $table->ulid('job_id')->nullable()->index();
            $table->ulid('execution_id')->nullable()->index();
            $table->string('type', 64);
            $table->string('name');
            $table->unsignedInteger('version')->default(1);
            $table->longText('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('mime_type')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('objective_id')->references('id')->on('objectives')->nullOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            $table->foreign('job_id')->references('id')->on('jobs')->nullOnDelete();
            $table->foreign('execution_id')->references('id')->on('executions')->nullOnDelete();
        });

        Schema::create('repositories', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('project_id')->index();
            $table->string('provider')->default('github');
            $table->string('owner');
            $table->string('name');
            $table->string('url');
            $table->string('external_id')->nullable();
            $table->string('default_branch')->default('main');
            $table->string('status', 32)->default('PENDING');
            $table->jsonb('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['provider', 'owner', 'name']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('repository_id')->references('id')->on('repositories')->nullOnDelete();
        });

        Schema::create('github_issues', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('project_id')->index();
            $table->ulid('job_id')->nullable()->index();
            $table->ulid('repository_id')->index();
            $table->string('external_id')->nullable();
            $table->unsignedInteger('number');
            $table->string('title');
            $table->string('status', 32)->default('OPEN');
            $table->string('url')->nullable();
            $table->string('branch')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->unique(['repository_id', 'number']);
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
            $table->foreign('job_id')->references('id')->on('jobs')->nullOnDelete();
            $table->foreign('repository_id')->references('id')->on('repositories')->cascadeOnDelete();
        });

        Schema::create('pull_requests', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('project_id')->index();
            $table->ulid('repository_id')->index();
            $table->ulid('github_issue_id')->nullable()->index();
            $table->string('external_id')->nullable();
            $table->unsignedInteger('number');
            $table->string('title');
            $table->string('source_branch');
            $table->string('target_branch')->default('main');
            $table->string('url')->nullable();
            $table->string('status', 32)->default('OPEN');
            $table->string('review_status', 32)->default('PENDING');
            $table->string('ci_status', 32)->default('PENDING');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->unique(['repository_id', 'number']);
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
            $table->foreign('repository_id')->references('id')->on('repositories')->cascadeOnDelete();
            $table->foreign('github_issue_id')->references('id')->on('github_issues')->nullOnDelete();
        });

        Schema::create('deployments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('project_id')->index();
            $table->string('environment', 32);
            $table->string('version')->nullable();
            $table->string('commit_sha', 64)->nullable();
            $table->string('branch')->nullable();
            $table->string('status', 32)->default('QUEUED');
            $table->string('trigger')->default('workflow');
            $table->string('risk_level', 32)->default('MEDIUM');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->string('rollback_version')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->index(['project_id', 'environment']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
        });

        Schema::create('approvals', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('objective_id')->nullable()->index();
            $table->ulid('project_id')->nullable()->index();
            $table->ulid('job_id')->nullable()->index();
            $table->ulid('deployment_id')->nullable()->index();
            $table->string('type', 64);
            $table->string('risk_level', 32)->default('HIGH');
            $table->string('status', 32)->default('PENDING');
            $table->string('requested_by_type', 32)->default('SYSTEM');
            $table->ulid('requested_by_id')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->ulid('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('objective_id')->references('id')->on('objectives')->nullOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            $table->foreign('job_id')->references('id')->on('jobs')->nullOnDelete();
            $table->foreign('deployment_id')->references('id')->on('deployments')->nullOnDelete();
            $table->foreign('reviewed_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('incidents', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('project_id')->nullable()->index();
            $table->ulid('deployment_id')->nullable()->index();
            $table->string('environment', 32)->nullable();
            $table->string('severity', 32)->default('MEDIUM');
            $table->string('source')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('OPEN');
            $table->timestamp('detected_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('root_cause')->nullable();
            $table->text('resolution')->nullable();
            $table->ulid('github_issue_id')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['project_id', 'status']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            $table->foreign('deployment_id')->references('id')->on('deployments')->nullOnDelete();
            $table->foreign('github_issue_id')->references('id')->on('github_issues')->nullOnDelete();
        });

        Schema::create('policies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->nullable()->index();
            $table->string('name');
            $table->string('code');
            $table->text('description')->nullable();
            $table->string('effect', 32);
            $table->unsignedInteger('priority')->default(100);
            $table->jsonb('conditions')->nullable();
            $table->jsonb('actions')->nullable();
            $table->boolean('enabled')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->nullable()->index();
            $table->string('actor_type', 32)->default('SYSTEM');
            $table->ulid('actor_id')->nullable();
            $table->string('action');
            $table->string('resource_type')->nullable();
            $table->ulid('resource_id')->nullable();
            $table->jsonb('before')->nullable();
            $table->jsonb('after')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['company_id', 'created_at']);
            $table->index(['resource_type', 'resource_id']);
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('objective_id')->nullable()->index();
            $table->ulid('project_id')->nullable()->index();
            $table->string('actor_type', 32)->default('SYSTEM');
            $table->ulid('actor_id')->nullable();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('icon')->nullable();
            $table->string('level', 32)->default('info');
            $table->string('subject_type')->nullable();
            $table->ulid('subject_id')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
            $table->index(['company_id', 'occurred_at']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('objective_id')->references('id')->on('objectives')->nullOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
        });

        Schema::create('resource_usage', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('resource_id')->index();
            $table->ulid('execution_id')->nullable()->index();
            $table->string('usage_type');
            $table->decimal('quantity', 12, 4)->default(0);
            $table->string('unit')->default('minutes');
            $table->decimal('estimated_cost', 12, 4)->default(0);
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->foreign('resource_id')->references('id')->on('resources')->cascadeOnDelete();
            $table->foreign('execution_id')->references('id')->on('executions')->nullOnDelete();
        });

        Schema::create('credentials', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->string('name');
            $table->string('kind', 32);
            $table->string('environment', 32)->nullable();
            $table->text('payload');
            $table->string('status', 32)->default('ACTIVE');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('provider', 32);
            $table->string('event_type')->nullable();
            $table->string('external_id')->nullable();
            $table->string('idempotency_key')->nullable()->unique();
            $table->jsonb('headers')->nullable();
            $table->jsonb('payload')->nullable();
            $table->string('status', 32)->default('RECEIVED');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->index(['provider', 'external_id']);
        });

        Schema::create('human_interventions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('job_id')->nullable()->index();
            $table->ulid('objective_id')->nullable()->index();
            $table->ulid('user_id')->nullable();
            $table->string('reason');
            $table->string('action');
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->string('outcome')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('job_id')->references('id')->on('jobs')->nullOnDelete();
            $table->foreign('objective_id')->references('id')->on('objectives')->nullOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('research_conflicts', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('objective_id')->index();
            $table->ulid('job_id')->nullable();
            $table->string('type', 64);
            $table->text('summary');
            $table->jsonb('sides')->nullable();
            $table->string('status', 32)->default('OPEN');
            $table->text('resolution')->nullable();
            $table->ulid('judge_job_id')->nullable();
            $table->timestamps();
            $table->foreign('objective_id')->references('id')->on('objectives')->cascadeOnDelete();
        });

        Schema::create('in_app_notifications', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->ulid('user_id')->nullable()->index();
            $table->string('type', 64);
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('url')->nullable();
            $table->string('level', 32)->default('info');
            $table->timestamp('read_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('metric_snapshots', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->index();
            $table->string('scope', 64)->default('company');
            $table->ulid('scope_id')->nullable();
            $table->jsonb('metrics');
            $table->timestamp('captured_at');
            $table->timestamps();
            $table->index(['company_id', 'captured_at']);
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
        });

        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE jobs ADD CONSTRAINT jobs_progress_status_check CHECK (status <> '');");
        }
    }

    public function down(): void
    {
        $tables = [
            'metric_snapshots', 'in_app_notifications', 'research_conflicts', 'human_interventions',
            'webhook_events', 'credentials', 'resource_usage', 'activities', 'audit_logs', 'policies',
            'incidents', 'approvals', 'deployments', 'pull_requests', 'github_issues',
            'artifacts', 'executions', 'job_dependencies', 'jobs', 'prompt_versions', 'prompts',
            'resources', 'workflow_steps', 'projects', 'objectives', 'workflows', 'companies',
        ];

        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['repository_id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
        });

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::dropIfExists('repositories');
    }
};
