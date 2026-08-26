<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'objective_id', 'name', 'slug', 'description', 'status',
        'stack', 'repository_id', 'staging_url', 'production_url', 'settings', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'stack' => 'array',
            'settings' => 'array',
            'metadata' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function repository(): BelongsTo
    {
        return $this->belongsTo(Repository::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(WorkJob::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(GithubIssue::class);
    }

    public function pullRequests(): HasMany
    {
        return $this->hasMany(PullRequest::class);
    }

    public function deployments(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
