<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case PLANNING = 'PLANNING';
    case DEVELOPMENT = 'DEVELOPMENT';
    case STAGING = 'STAGING';
    case PRODUCTION = 'PRODUCTION';
    case MAINTENANCE = 'MAINTENANCE';
    case PAUSED = 'PAUSED';
    case ARCHIVED = 'ARCHIVED';

    public function label(): string
    {
        return match ($this) {
            self::PLANNING => 'Planning',
            self::DEVELOPMENT => 'Development',
            self::STAGING => 'Staging',
            self::PRODUCTION => 'Production',
            self::MAINTENANCE => 'Maintenance',
            self::PAUSED => 'Paused',
            self::ARCHIVED => 'Archived',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PLANNING => 'neutral',
            self::DEVELOPMENT => 'info',
            self::STAGING => 'warning',
            self::PRODUCTION => 'success',
            self::MAINTENANCE => 'info',
            self::PAUSED => 'warning',
            self::ARCHIVED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
