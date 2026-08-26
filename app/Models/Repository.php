<?php

namespace App\Models;

use App\Enums\RepositoryStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Repository extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'project_id', 'provider', 'owner', 'name', 'url',
        'external_id', 'default_branch', 'status', 'settings',
    ];

    protected function casts(): array
    {
        return [
            'status' => RepositoryStatus::class,
            'settings' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(GithubIssue::class);
    }

    public function pullRequests(): HasMany
    {
        return $this->hasMany(PullRequest::class);
    }

    public function fullName(): string
    {
        return $this->owner.'/'.$this->name;
    }
}
