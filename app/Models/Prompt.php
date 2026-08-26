<?php

namespace App\Models;

use App\Enums\PromptStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prompt extends UlidModel
{
    use SoftDeletes;

    protected $fillable = ['company_id', 'name', 'code', 'type', 'current_version', 'status'];

    protected function casts(): array
    {
        return [
            'status' => PromptStatus::class,
            'current_version' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PromptVersion::class);
    }

    public function current(): ?PromptVersion
    {
        return $this->versions()->where('version', $this->current_version)->first();
    }
}
