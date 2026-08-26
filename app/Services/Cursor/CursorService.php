<?php

namespace App\Services\Cursor;

use App\Models\GithubIssue;
use App\Models\WorkJob;
use App\Services\GitHub\GitHubService;
use Illuminate\Support\Str;

class CursorService
{
    public function __construct(protected GitHubService $github) {}

    public function startDevelopment(WorkJob $job, GithubIssue $issue): array
    {
        $branch = 'cursor/'.Str::slug(Str::limit($issue->title, 40, '')).'-'.Str::lower(Str::random(4));
        $issue->forceFill(['status' => 'IN_PROGRESS', 'branch' => $branch])->save();

        $repo = $issue->repository;
        $pr = $this->github->createPullRequest($repo, [
            'github_issue_id' => $issue->id,
            'title' => $issue->title,
            'source_branch' => $branch,
            'target_branch' => $repo->default_branch,
            'metadata' => [
                'cursor_agent_id' => (string) Str::ulid(),
                'cursor_run_id' => 'run_'.Str::lower(Str::random(8)),
                'commit' => substr(sha1($job->id.$issue->id), 0, 12),
            ],
        ]);

        $issue->forceFill(['status' => 'PR_OPEN'])->save();

        return $pr;
    }
}
