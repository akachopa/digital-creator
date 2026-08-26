<?php

namespace App\Models;

use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MetricSnapshot extends UlidModel
{
    protected $fillable = ['company_id', 'scope', 'scope_id', 'metrics', 'captured_at'];

    protected function casts(): array
    {
        return [
            'metrics' => 'array',
            'captured_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
