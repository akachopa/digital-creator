<?php

namespace App\Enums;

enum ResourceStatus: string
{
    case READY = 'READY';
    case BUSY = 'BUSY';
    case DEGRADED = 'DEGRADED';
    case RATE_LIMITED = 'RATE_LIMITED';
    case AUTH_REQUIRED = 'AUTH_REQUIRED';
    case OFFLINE = 'OFFLINE';
    case FAILED = 'FAILED';
    case DISABLED = 'DISABLED';

    public function label(): string
    {
        return match ($this) {
            self::READY => 'Ready',
            self::BUSY => 'Busy',
            self::DEGRADED => 'Degraded',
            self::RATE_LIMITED => 'Rate Limited',
            self::AUTH_REQUIRED => 'Auth Required',
            self::OFFLINE => 'Offline',
            self::FAILED => 'Failed',
            self::DISABLED => 'Disabled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::READY => 'success',
            self::BUSY => 'warning',
            self::DEGRADED => 'warning',
            self::RATE_LIMITED => 'warning',
            self::AUTH_REQUIRED => 'danger',
            self::OFFLINE => 'neutral',
            self::FAILED => 'danger',
            self::DISABLED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
