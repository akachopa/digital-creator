<?php

namespace App\Enums;

enum ProviderCode: string
{
    case CLAUDE = 'CLAUDE';
    case CODEX = 'CODEX';
    case ANTIGRAVITY = 'ANTIGRAVITY';
    case CURSOR = 'CURSOR';
    case HUMAN = 'HUMAN';
    case PLAYWRIGHT = 'PLAYWRIGHT';
    case GITHUB_ACTIONS = 'GITHUB_ACTIONS';
    case HOSTINGER = 'HOSTINGER';
    case SYSTEM = 'SYSTEM';

    public function label(): string
    {
        return match ($this) {
            self::CLAUDE => 'Claude',
            self::CODEX => 'Codex',
            self::ANTIGRAVITY => 'Antigravity',
            self::CURSOR => 'Cursor',
            self::HUMAN => 'Human',
            self::PLAYWRIGHT => 'Playwright',
            self::GITHUB_ACTIONS => 'Github Actions',
            self::HOSTINGER => 'Hostinger',
            self::SYSTEM => 'System',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CLAUDE => 'neutral',
            self::CODEX => 'neutral',
            self::ANTIGRAVITY => 'neutral',
            self::CURSOR => 'neutral',
            self::HUMAN => 'neutral',
            self::PLAYWRIGHT => 'neutral',
            self::GITHUB_ACTIONS => 'neutral',
            self::HOSTINGER => 'neutral',
            self::SYSTEM => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
