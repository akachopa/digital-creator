<?php

namespace App\Models;

use App\Enums\CredentialKind;
use App\Enums\Environment;
use App\Support\UlidModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class Credential extends UlidModel
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'name', 'kind', 'environment', 'payload', 'status', 'last_used_at',
    ];

    protected $hidden = ['payload'];

    protected function casts(): array
    {
        return [
            'kind' => CredentialKind::class,
            'environment' => Environment::class,
            'last_used_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    protected function secret(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->payload ? Crypt::decryptString($this->payload) : null,
            set: fn (?string $value) => ['payload' => $value ? Crypt::encryptString($value) : null],
        );
    }
}
