<?php

namespace App\Enums;

enum UserRole: string
{
    case OWNER = 'OWNER';
    case ADMIN = 'ADMIN';
    case OPERATOR = 'OPERATOR';
    case VIEWER = 'VIEWER';

    public function label(): string
    {
        return match ($this) {
            self::OWNER => 'Owner',
            self::ADMIN => 'Admin',
            self::OPERATOR => 'Operator',
            self::VIEWER => 'Viewer',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OWNER => 'brand',
            self::ADMIN => 'info',
            self::OPERATOR => 'warning',
            self::VIEWER => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
