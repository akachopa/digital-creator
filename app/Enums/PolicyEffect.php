<?php

namespace App\Enums;

enum PolicyEffect: string
{
    case ALLOW = 'ALLOW';
    case DENY = 'DENY';
    case REQUIRE_APPROVAL = 'REQUIRE_APPROVAL';

    public function label(): string
    {
        return match ($this) {
            self::ALLOW => 'Allow',
            self::DENY => 'Deny',
            self::REQUIRE_APPROVAL => 'Require Approval',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ALLOW => 'success',
            self::DENY => 'danger',
            self::REQUIRE_APPROVAL => 'warning',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
