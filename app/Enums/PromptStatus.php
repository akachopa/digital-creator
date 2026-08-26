<?php

namespace App\Enums;

enum PromptStatus: string
{
    case DRAFT = 'DRAFT';
    case ACTIVE = 'ACTIVE';
    case DEPRECATED = 'DEPRECATED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::ACTIVE => 'Active',
            self::DEPRECATED => 'Deprecated',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'neutral',
            self::ACTIVE => 'success',
            self::DEPRECATED => 'warning',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
