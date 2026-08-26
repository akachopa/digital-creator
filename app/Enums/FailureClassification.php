<?php

namespace App\Enums;

enum FailureClassification: string
{
    case PROVIDER_ERROR = 'PROVIDER_ERROR';
    case AUTH_ERROR = 'AUTH_ERROR';
    case RATE_LIMIT = 'RATE_LIMIT';
    case TIMEOUT = 'TIMEOUT';
    case INVALID_OUTPUT = 'INVALID_OUTPUT';
    case VALIDATION_ERROR = 'VALIDATION_ERROR';
    case TOOL_ERROR = 'TOOL_ERROR';
    case CODE_ERROR = 'CODE_ERROR';
    case TEST_FAILURE = 'TEST_FAILURE';
    case DEPLOY_FAILURE = 'DEPLOY_FAILURE';
    case UNKNOWN = 'UNKNOWN';

    public function label(): string
    {
        return match ($this) {
            self::PROVIDER_ERROR => 'Provider Error',
            self::AUTH_ERROR => 'Auth Error',
            self::RATE_LIMIT => 'Rate Limit',
            self::TIMEOUT => 'Timeout',
            self::INVALID_OUTPUT => 'Invalid Output',
            self::VALIDATION_ERROR => 'Validation Error',
            self::TOOL_ERROR => 'Tool Error',
            self::CODE_ERROR => 'Code Error',
            self::TEST_FAILURE => 'Test Failure',
            self::DEPLOY_FAILURE => 'Deploy Failure',
            self::UNKNOWN => 'Unknown',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PROVIDER_ERROR => 'neutral',
            self::AUTH_ERROR => 'neutral',
            self::RATE_LIMIT => 'neutral',
            self::TIMEOUT => 'neutral',
            self::INVALID_OUTPUT => 'neutral',
            self::VALIDATION_ERROR => 'neutral',
            self::TOOL_ERROR => 'neutral',
            self::CODE_ERROR => 'neutral',
            self::TEST_FAILURE => 'neutral',
            self::DEPLOY_FAILURE => 'neutral',
            self::UNKNOWN => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
