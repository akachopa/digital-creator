<?php

namespace App\Enums;

enum ResourceType: string
{
    case AI_CLI = 'AI_CLI';
    case AI_API = 'AI_API';
    case CODING_AGENT = 'CODING_AGENT';
    case AUTOMATION = 'AUTOMATION';
    case HUMAN = 'HUMAN';
    case SYSTEM = 'SYSTEM';

    public function label(): string
    {
        return match ($this) {
            self::AI_CLI => 'Ai Cli',
            self::AI_API => 'Ai Api',
            self::CODING_AGENT => 'Coding Agent',
            self::AUTOMATION => 'Automation',
            self::HUMAN => 'Human',
            self::SYSTEM => 'System',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AI_CLI => 'info',
            self::AI_API => 'info',
            self::CODING_AGENT => 'brand',
            self::AUTOMATION => 'success',
            self::HUMAN => 'warning',
            self::SYSTEM => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
