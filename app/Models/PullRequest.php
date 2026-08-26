<?php

namespace App\Models;

use App\Enums\CiStatus;
use App\Enums\PullRequestStatus;
use App\Enums\ReviewStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PullRequest extends UlidModel
{
    protected $fillable = [
        'project_id', 'repository_id', 'github_issue_id', 'external_id', 'number',
        'title', 'source_branch', 'target_branch', 'url', 'status', 'review_status',
        'ci_status', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'status' => PullRequestStatus::class,
            'review_status' => ReviewStatus::class,
            'ci_status' => CiStatus::class,
            'metadata' => 'array',
            'number' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function repository(): BelongsTo
    {
        return $this->belongsTo(Repository::class);
    }

    public function issue(): BelongsTo
    {
        return $this->belongsTo(GithubIssue::class, 'github_issue_id');
    }

    public function qualityGatePassed(): bool
    {
        return $this->ci_status === CiStatus::PASS
            && in_array($this->review_status, [ReviewStatus::PASS, ReviewStatus::PASS_WITH_NOTE], true);
    }
}
