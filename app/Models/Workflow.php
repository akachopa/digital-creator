<?php

namespace App\Models;

use App\Enums\WorkflowStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workflow extends UlidModel
{
    use SoftDeletes;

    protected $fillable = ['company_id', 'name', 'code', 'version', 'description', 'status', 'configuration'];

    protected function casts(): array
    {
        return [
            'status' => WorkflowStatus::class,
            'configuration' => 'array',
            'version' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(WorkflowStep::class)->orderBy('sequence');
    }
}
