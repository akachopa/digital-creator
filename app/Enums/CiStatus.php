<?php

namespace App\Enums;

enum CiStatus: string
{
    case PENDING = 'PENDING';
    case RUNNING = 'RUNNING';
    case PASS = 'PASS';
    case FAIL = 'FAIL';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::RUNNING => 'Running',
            self::PASS => 'Pass',
            self::FAIL => 'Fail',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'neutral',
            self::RUNNING => 'info',
            self::PASS => 'success',
            self::FAIL => 'danger',
            self::CANCELLED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
