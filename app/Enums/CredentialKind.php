<?php

namespace App\Enums;

enum CredentialKind: string
{
    case GITHUB = 'GITHUB';
    case CURSOR = 'CURSOR';
    case HOSTINGER = 'HOSTINGER';
    case AI_CLI = 'AI_CLI';
    case STAGING = 'STAGING';
    case PRODUCTION = 'PRODUCTION';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::GITHUB => 'Github',
            self::CURSOR => 'Cursor',
            self::HOSTINGER => 'Hostinger',
            self::AI_CLI => 'Ai Cli',
            self::STAGING => 'Staging',
            self::PRODUCTION => 'Production',
            self::OTHER => 'Other',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::GITHUB => 'neutral',
            self::CURSOR => 'neutral',
            self::HOSTINGER => 'neutral',
            self::AI_CLI => 'neutral',
            self::STAGING => 'neutral',
            self::PRODUCTION => 'neutral',
            self::OTHER => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
