<?php

namespace App\Enums;

enum RepositoryStatus: string
{
    case PENDING = 'PENDING';
    case ACTIVE = 'ACTIVE';
    case ARCHIVED = 'ARCHIVED';
    case ERROR = 'ERROR';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::ACTIVE => 'Active',
            self::ARCHIVED => 'Archived',
            self::ERROR => 'Error',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'neutral',
            self::ACTIVE => 'success',
            self::ARCHIVED => 'neutral',
            self::ERROR => 'danger',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
