<?php

namespace App\Enums;

enum ApprovalType: string
{
    case PRODUCTION_DEPLOY = 'PRODUCTION_DEPLOY';
    case HIGH_RISK_CHANGE = 'HIGH_RISK_CHANGE';
    case DESTRUCTIVE_ACTION = 'DESTRUCTIVE_ACTION';
    case RESEARCH_CONFLICT = 'RESEARCH_CONFLICT';
    case POLICY_EXCEPTION = 'POLICY_EXCEPTION';

    public function label(): string
    {
        return match ($this) {
            self::PRODUCTION_DEPLOY => 'Production Deploy',
            self::HIGH_RISK_CHANGE => 'High Risk Change',
            self::DESTRUCTIVE_ACTION => 'Destructive Action',
            self::RESEARCH_CONFLICT => 'Research Conflict',
            self::POLICY_EXCEPTION => 'Policy Exception',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PRODUCTION_DEPLOY => 'neutral',
            self::HIGH_RISK_CHANGE => 'neutral',
            self::DESTRUCTIVE_ACTION => 'neutral',
            self::RESEARCH_CONFLICT => 'neutral',
            self::POLICY_EXCEPTION => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
