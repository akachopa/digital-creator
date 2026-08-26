<?php

namespace App\Enums;

enum IncidentStatus: string
{
    case OPEN = 'OPEN';
    case ACKNOWLEDGED = 'ACKNOWLEDGED';
    case INVESTIGATING = 'INVESTIGATING';
    case REPAIRING = 'REPAIRING';
    case RESOLVED = 'RESOLVED';
    case CLOSED = 'CLOSED';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Open',
            self::ACKNOWLEDGED => 'Acknowledged',
            self::INVESTIGATING => 'Investigating',
            self::REPAIRING => 'Repairing',
            self::RESOLVED => 'Resolved',
            self::CLOSED => 'Closed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OPEN => 'danger',
            self::ACKNOWLEDGED => 'warning',
            self::INVESTIGATING => 'info',
            self::REPAIRING => 'info',
            self::RESOLVED => 'success',
            self::CLOSED => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
