<?php

namespace App\Models;

use App\Enums\DependencyType;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobDependency extends UlidModel
{
    protected $fillable = ['job_id', 'depends_on_job_id', 'dependency_type'];

    protected function casts(): array
    {
        return [
            'dependency_type' => DependencyType::class,
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'job_id');
    }

    public function dependsOn(): BelongsTo
    {
        return $this->belongsTo(WorkJob::class, 'depends_on_job_id');
    }
}
