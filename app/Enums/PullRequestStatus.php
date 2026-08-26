<?php

namespace App\Enums;

enum PullRequestStatus: string
{
    case OPEN = 'OPEN';
    case MERGED = 'MERGED';
    case CLOSED = 'CLOSED';
    case DRAFT = 'DRAFT';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Open',
            self::MERGED => 'Merged',
            self::CLOSED => 'Closed',
            self::DRAFT => 'Draft',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OPEN => 'info',
            self::MERGED => 'success',
            self::CLOSED => 'neutral',
            self::DRAFT => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
