<?php

namespace App\Enums;

enum Environment: string
{
    case LOCAL = 'LOCAL';
    case DEVELOPMENT = 'DEVELOPMENT';
    case STAGING = 'STAGING';
    case PRODUCTION = 'PRODUCTION';

    public function label(): string
    {
        return match ($this) {
            self::LOCAL => 'Local',
            self::DEVELOPMENT => 'Development',
            self::STAGING => 'Staging',
            self::PRODUCTION => 'Production',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::LOCAL => 'neutral',
            self::DEVELOPMENT => 'info',
            self::STAGING => 'warning',
            self::PRODUCTION => 'danger',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
