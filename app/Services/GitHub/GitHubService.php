<?php

namespace App\Services\GitHub;

use App\Contracts\RepositoryProviderInterface;
use App\Enums\IssueStatus;
use App\Enums\RepositoryStatus;
use App\Models\GithubIssue;
use App\Models\Project;
use App\Models\PullRequest;
use App\Models\Repository;
use App\Models\WebhookEvent;
use App\Services\Audit\AuditService;
use Illuminate\Support\Str;

class GitHubService implements RepositoryProviderInterface
{
    public function __construct(protected AuditService $audit) {}

    public function getCode(): string
    {
        return 'github';
    }

    public function createRepository(Project $project, array $payload = []): Repository
    {
        $name = $payload['name'] ?? Str::slug($project->name);
        $owner = $payload['owner'] ?? config('ai.github.organization', 'aicompany');

        $repo = Repository::query()->updateOrCreate(
            ['provider' => 'github', 'owner' => $owner, 'name' => $name],
            [
                'company_id' => $project->company_id,
                'project_id' => $project->id,
                'url' => "https://github.com/{$owner}/{$name}",
                'external_id' => $payload['external_id'] ?? (string) random_int(100000, 999999),
                'default_branch' => 'main',
                'status' => RepositoryStatus::ACTIVE,
                'settings' => ['idempotency_key' => 'repo-'.$project->id],
            ]
        );

        $project->forceFill(['repository_id' => $repo->id])->save();
        $this->audit->activity('Created GitHub repository '.$repo->fullName(), [
            'project_id' => $project->id,
            'objective_id' => $project->objective_id,
            'icon' => 'github',
        ], $project->company_id);

        return $repo;
    }

    public function createIssue(Repository $repository, array $payload): array
    {
        $number = (int) (GithubIssue::query()->where('repository_id', $repository->id)->max('number') + 1);

        $issue = GithubIssue::query()->create([
            'project_id' => $repository->project_id,
            'job_id' => $payload['job_id'] ?? null,
            'repository_id' => $repository->id,
            'external_id' => (string) ($payload['external_id'] ?? $number),
            'number' => $number,
            'title' => $payload['title'],
            'status' => IssueStatus::OPEN,
            'url' => $repository->url.'/issues/'.$number,
            'branch' => $payload['branch'] ?? null,
            'metadata' => [
                'body' => $this->issueTemplate($payload),
            ],
        ]);

        return $issue->toArray();
    }

    public function createPullRequest(Repository $repository, array $payload): array
    {
        $number = (int) (PullRequest::query()->where('repository_id', $repository->id)->max('number') + 1);

        $pr = PullRequest::query()->create([
            'project_id' => $repository->project_id,
            'repository_id' => $repository->id,
            'github_issue_id' => $payload['github_issue_id'] ?? null,
            'external_id' => (string) $number,
            'number' => $number,
            'title' => $payload['title'],
            'source_branch' => $payload['source_branch'],
            'target_branch' => $payload['target_branch'] ?? 'main',
            'url' => $repository->url.'/pull/'.$number,
            'status' => 'OPEN',
            'review_status' => 'PENDING',
            'ci_status' => 'PENDING',
            'metadata' => $payload['metadata'] ?? [],
        ]);

        return $pr->toArray();
    }

    public function ingestWebhook(string $eventType, array $payload, array $headers = []): WebhookEvent
    {
        $externalId = (string) ($payload['delivery'] ?? $payload['id'] ?? Str::ulid());

        return WebhookEvent::query()->firstOrCreate(
            ['idempotency_key' => 'github:'.$externalId],
            [
                'provider' => 'github',
                'event_type' => $eventType,
                'external_id' => $externalId,
                'headers' => $headers,
                'payload' => $payload,
                'status' => 'RECEIVED',
            ]
        );
    }

    public function issueTemplate(array $payload): string
    {
        return implode("\n\n", [
            '# Context', $payload['context'] ?? '-',
            '# Objective', $payload['objective'] ?? '-',
            '# Scope', $payload['scope'] ?? '-',
            '# Required Changes', $payload['changes'] ?? '-',
            '# Business Rules', $payload['rules'] ?? '-',
            '# Acceptance Criteria', $payload['acceptance'] ?? '-',
            '# Edge Cases', $payload['edges'] ?? '-',
            '# Testing Requirements', $payload['testing'] ?? '-',
            '# Definition of Done', $payload['dod'] ?? '-',
            '# Dependencies', $payload['dependencies'] ?? '-',
        ]);
    }
}
