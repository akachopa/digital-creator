<?php

namespace App\Enums;

enum ObjectiveStatus: string
{
    case DRAFT = 'DRAFT';
    case PLANNING = 'PLANNING';
    case RUNNING = 'RUNNING';
    case BLOCKED = 'BLOCKED';
    case WAITING_APPROVAL = 'WAITING_APPROVAL';
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case CANCELLED = 'CANCELLED';
    case ARCHIVED = 'ARCHIVED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::PLANNING => 'Planning',
            self::RUNNING => 'Running',
            self::BLOCKED => 'Blocked',
            self::WAITING_APPROVAL => 'Waiting Approval',
            self::COMPLETED => 'Completed',
            self::FAILED => 'Failed',
            self::CANCELLED => 'Cancelled',
            self::ARCHIVED => 'Archived',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'neutral',
            self::PLANNING => 'info',
            self::RUNNING => 'info',
            self::BLOCKED => 'danger',
            self::WAITING_APPROVAL => 'warning',
            self::COMPLETED => 'success',
            self::FAILED => 'danger',
            self::CANCELLED => 'neutral',
            self::ARCHIVED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
