<?php

namespace App\Enums;

enum QaStatus: string
{
    case PASS = 'PASS';
    case FAIL = 'FAIL';
    case BLOCKED = 'BLOCKED';

    public function label(): string
    {
        return match ($this) {
            self::PASS => 'Pass',
            self::FAIL => 'Fail',
            self::BLOCKED => 'Blocked',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PASS => 'success',
            self::FAIL => 'danger',
            self::BLOCKED => 'warning',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
