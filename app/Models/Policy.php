<?php

namespace App\Models;

use App\Enums\PolicyEffect;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Policy extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'name', 'code', 'description', 'effect', 'priority',
        'conditions', 'actions', 'enabled',
    ];

    protected function casts(): array
    {
        return [
            'effect' => PolicyEffect::class,
            'conditions' => 'array',
            'actions' => 'array',
            'enabled' => 'boolean',
            'priority' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
