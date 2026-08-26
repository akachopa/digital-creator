<?php

namespace App\Models;

use App\Enums\IssueStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GithubIssue extends UlidModel
{
    protected $fillable = [
        'project_id', 'job_id', 'repository_id', 'external_id', 'number',
        'title', 'status', 'url', 'branch', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'status' => IssueStatus::class,
            'metadata' => 'array',
            'number' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }

    public function repository(): BelongsTo
    {
        return $this->belongsTo(Repository::class);
    }

    public function pullRequests(): HasMany
    {
        return $this->hasMany(PullRequest::class);
    }
}
