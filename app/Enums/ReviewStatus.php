<?php

namespace App\Enums;

enum ReviewStatus: string
{
    case PENDING = 'PENDING';
    case PASS = 'PASS';
    case PASS_WITH_NOTE = 'PASS_WITH_NOTE';
    case CHANGES_REQUIRED = 'CHANGES_REQUIRED';
    case BLOCK = 'BLOCK';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PASS => 'Pass',
            self::PASS_WITH_NOTE => 'Pass With Note',
            self::CHANGES_REQUIRED => 'Changes Required',
            self::BLOCK => 'Block',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'neutral',
            self::PASS => 'success',
            self::PASS_WITH_NOTE => 'info',
            self::CHANGES_REQUIRED => 'warning',
            self::BLOCK => 'danger',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
