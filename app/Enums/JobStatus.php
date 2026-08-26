<?php

namespace App\Enums;

enum JobStatus: string
{
    case DRAFT = 'DRAFT';
    case QUEUED = 'QUEUED';
    case DISPATCHING = 'DISPATCHING';
    case RUNNING = 'RUNNING';
    case WAITING = 'WAITING';
    case REVIEWING = 'REVIEWING';
    case WAITING_APPROVAL = 'WAITING_APPROVAL';
    case SUCCESS = 'SUCCESS';
    case FAILED = 'FAILED';
    case RETRYING = 'RETRYING';
    case BLOCKED = 'BLOCKED';
    case CANCELLED = 'CANCELLED';
    case STUCK = 'STUCK';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::QUEUED => 'Queued',
            self::DISPATCHING => 'Dispatching',
            self::RUNNING => 'Running',
            self::WAITING => 'Waiting',
            self::REVIEWING => 'Reviewing',
            self::WAITING_APPROVAL => 'Waiting Approval',
            self::SUCCESS => 'Success',
            self::FAILED => 'Failed',
            self::RETRYING => 'Retrying',
            self::BLOCKED => 'Blocked',
            self::CANCELLED => 'Cancelled',
            self::STUCK => 'Stuck',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'neutral',
            self::QUEUED => 'neutral',
            self::DISPATCHING => 'info',
            self::RUNNING => 'info',
            self::WAITING => 'warning',
            self::REVIEWING => 'info',
            self::WAITING_APPROVAL => 'warning',
            self::SUCCESS => 'success',
            self::FAILED => 'danger',
            self::RETRYING => 'warning',
            self::BLOCKED => 'danger',
            self::CANCELLED => 'neutral',
            self::STUCK => 'danger',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
