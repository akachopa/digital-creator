<?php

namespace App\Models;

use App\Enums\ArtifactType;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artifact extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'objective_id', 'project_id', 'job_id', 'execution_id',
        'type', 'name', 'version', 'content', 'file_path', 'mime_type', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'type' => ArtifactType::class,
            'metadata' => 'array',
            'version' => 'integer',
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

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }

    public function execution(): BelongsTo
    {
        return $this->belongsTo(Execution::class);
    }

    public function isMarkdown(): bool
    {
        return in_array($this->type, [
            ArtifactType::PRD,
            ArtifactType::TECH_SPEC,
            ArtifactType::DEVELOPMENT_PLAN,
            ArtifactType::DOCUMENTATION,
        ], true) || str_contains((string) $this->mime_type, 'markdown');
    }
}
