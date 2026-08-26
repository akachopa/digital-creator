<?php

namespace App\Enums;

enum AuthStatus: string
{
    case AUTHENTICATED = 'AUTHENTICATED';
    case AUTH_REQUIRED = 'AUTH_REQUIRED';
    case UNKNOWN = 'UNKNOWN';

    public function label(): string
    {
        return match ($this) {
            self::AUTHENTICATED => 'Authenticated',
            self::AUTH_REQUIRED => 'Auth Required',
            self::UNKNOWN => 'Unknown',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AUTHENTICATED => 'success',
            self::AUTH_REQUIRED => 'danger',
            self::UNKNOWN => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
