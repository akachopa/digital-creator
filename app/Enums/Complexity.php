<?php

namespace App\Enums;

enum Complexity: string
{
    case XS = 'XS';
    case S = 'S';
    case M = 'M';
    case L = 'L';
    case XL = 'XL';

    public function label(): string
    {
        return match ($this) {
            self::XS => 'Xs',
            self::S => 'S',
            self::M => 'M',
            self::L => 'L',
            self::XL => 'Xl',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::XS => 'success',
            self::S => 'success',
            self::M => 'info',
            self::L => 'warning',
            self::XL => 'danger',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
