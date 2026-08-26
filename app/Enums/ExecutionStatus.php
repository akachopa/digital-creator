<?php

namespace App\Enums;

enum ExecutionStatus: string
{
    case STARTING = 'STARTING';
    case RUNNING = 'RUNNING';
    case SUCCESS = 'SUCCESS';
    case FAILED = 'FAILED';
    case TIMEOUT = 'TIMEOUT';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::STARTING => 'Starting',
            self::RUNNING => 'Running',
            self::SUCCESS => 'Success',
            self::FAILED => 'Failed',
            self::TIMEOUT => 'Timeout',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::STARTING => 'info',
            self::RUNNING => 'info',
            self::SUCCESS => 'success',
            self::FAILED => 'danger',
            self::TIMEOUT => 'danger',
            self::CANCELLED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
