<?php

namespace App\Models;

use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptVersion extends UlidModel
{
    protected $fillable = [
        'prompt_id', 'version', 'system_prompt', 'template', 'output_schema', 'configuration', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'output_schema' => 'array',
            'configuration' => 'array',
        ];
    }

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
