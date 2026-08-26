<?php

namespace App\Models;

use App\Enums\Environment;
use App\Enums\IncidentSeverity;
use App\Enums\IncidentStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Incident extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'project_id', 'deployment_id', 'environment', 'severity',
        'source', 'title', 'description', 'status', 'detected_at', 'acknowledged_at',
        'resolved_at', 'root_cause', 'resolution', 'github_issue_id', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'environment' => Environment::class,
            'severity' => IncidentSeverity::class,
            'status' => IncidentStatus::class,
            'detected_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'resolved_at' => 'datetime',
            'metadata' => 'array',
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

    public function deployment(): BelongsTo
    {
        return $this->belongsTo(Deployment::class);
    }

    public function githubIssue(): BelongsTo
    {
        return $this->belongsTo(GithubIssue::class, 'github_issue_id');
    }

    public function allowsAutoRepair(): bool
    {
        return in_array($this->severity, [IncidentSeverity::LOW, IncidentSeverity::MEDIUM], true);
    }
}
