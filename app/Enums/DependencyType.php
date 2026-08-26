<?php

namespace App\Enums;

enum DependencyType: string
{
    case REQUIRES_SUCCESS = 'REQUIRES_SUCCESS';
    case REQUIRES_COMPLETION = 'REQUIRES_COMPLETION';
    case OPTIONAL = 'OPTIONAL';

    public function label(): string
    {
        return match ($this) {
            self::REQUIRES_SUCCESS => 'Requires Success',
            self::REQUIRES_COMPLETION => 'Requires Completion',
            self::OPTIONAL => 'Optional',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::REQUIRES_SUCCESS => 'neutral',
            self::REQUIRES_COMPLETION => 'neutral',
            self::OPTIONAL => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
