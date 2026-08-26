<?php

namespace App\Enums;

enum DeploymentStatus: string
{
    case QUEUED = 'QUEUED';
    case BUILDING = 'BUILDING';
    case DEPLOYING = 'DEPLOYING';
    case VERIFYING = 'VERIFYING';
    case SUCCESS = 'SUCCESS';
    case FAILED = 'FAILED';
    case ROLLED_BACK = 'ROLLED_BACK';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::QUEUED => 'Queued',
            self::BUILDING => 'Building',
            self::DEPLOYING => 'Deploying',
            self::VERIFYING => 'Verifying',
            self::SUCCESS => 'Success',
            self::FAILED => 'Failed',
            self::ROLLED_BACK => 'Rolled Back',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::QUEUED => 'neutral',
            self::BUILDING => 'info',
            self::DEPLOYING => 'info',
            self::VERIFYING => 'info',
            self::SUCCESS => 'success',
            self::FAILED => 'danger',
            self::ROLLED_BACK => 'warning',
            self::CANCELLED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
