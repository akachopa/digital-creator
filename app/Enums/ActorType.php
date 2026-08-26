<?php

namespace App\Enums;

enum ActorType: string
{
    case HUMAN = 'HUMAN';
    case AI = 'AI';
    case SYSTEM = 'SYSTEM';
    case API = 'API';
    case MCP = 'MCP';
    case GITHUB = 'GITHUB';
    case CURSOR = 'CURSOR';

    public function label(): string
    {
        return match ($this) {
            self::HUMAN => 'Human',
            self::AI => 'Ai',
            self::SYSTEM => 'System',
            self::API => 'Api',
            self::MCP => 'Mcp',
            self::GITHUB => 'Github',
            self::CURSOR => 'Cursor',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::HUMAN => 'neutral',
            self::AI => 'neutral',
            self::SYSTEM => 'neutral',
            self::API => 'neutral',
            self::MCP => 'neutral',
            self::GITHUB => 'neutral',
            self::CURSOR => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
