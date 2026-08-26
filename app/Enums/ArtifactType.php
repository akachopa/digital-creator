<?php

namespace App\Enums;

enum ArtifactType: string
{
    case RESEARCH = 'RESEARCH';
    case RESEARCH_REVIEW = 'RESEARCH_REVIEW';
    case PRD = 'PRD';
    case TECH_SPEC = 'TECH_SPEC';
    case DEVELOPMENT_PLAN = 'DEVELOPMENT_PLAN';
    case GITHUB_PLAN = 'GITHUB_PLAN';
    case QA_REPORT = 'QA_REPORT';
    case CODE_REVIEW = 'CODE_REVIEW';
    case TEST_REPORT = 'TEST_REPORT';
    case DEPLOYMENT_REPORT = 'DEPLOYMENT_REPORT';
    case INCIDENT_REPORT = 'INCIDENT_REPORT';
    case SCREENSHOT = 'SCREENSHOT';
    case DOCUMENTATION = 'DOCUMENTATION';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::RESEARCH => 'Research',
            self::RESEARCH_REVIEW => 'Research Review',
            self::PRD => 'Prd',
            self::TECH_SPEC => 'Tech Spec',
            self::DEVELOPMENT_PLAN => 'Development Plan',
            self::GITHUB_PLAN => 'Github Plan',
            self::QA_REPORT => 'Qa Report',
            self::CODE_REVIEW => 'Code Review',
            self::TEST_REPORT => 'Test Report',
            self::DEPLOYMENT_REPORT => 'Deployment Report',
            self::INCIDENT_REPORT => 'Incident Report',
            self::SCREENSHOT => 'Screenshot',
            self::DOCUMENTATION => 'Documentation',
            self::OTHER => 'Other',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::RESEARCH => 'neutral',
            self::RESEARCH_REVIEW => 'neutral',
            self::PRD => 'neutral',
            self::TECH_SPEC => 'neutral',
            self::DEVELOPMENT_PLAN => 'neutral',
            self::GITHUB_PLAN => 'neutral',
            self::QA_REPORT => 'neutral',
            self::CODE_REVIEW => 'neutral',
            self::TEST_REPORT => 'neutral',
            self::DEPLOYMENT_REPORT => 'neutral',
            self::INCIDENT_REPORT => 'neutral',
            self::SCREENSHOT => 'neutral',
            self::DOCUMENTATION => 'neutral',
            self::OTHER => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
