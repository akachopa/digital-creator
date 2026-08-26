<?php

namespace App\Models;

use App\Enums\CompanyStatus;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends UlidModel
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'status', 'timezone', 'settings'];

    protected function casts(): array
    {
        return [
            'status' => CompanyStatus::class,
            'settings' => 'array',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function objectives(): HasMany
    {
        return $this->hasMany(Objective::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(AiResource::class, 'company_id');
    }
}
