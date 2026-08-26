<?php

namespace App\Enums;

enum JobType: string
{
    case OBJECTIVE_ANALYSIS = 'OBJECTIVE_ANALYSIS';
    case RESEARCH = 'RESEARCH';
    case RESEARCH_REVIEW = 'RESEARCH_REVIEW';
    case PRODUCT_SPEC = 'PRODUCT_SPEC';
    case TECHNICAL_SPEC = 'TECHNICAL_SPEC';
    case DEVELOPMENT_PLAN = 'DEVELOPMENT_PLAN';
    case PROJECT_SETUP = 'PROJECT_SETUP';
    case GITHUB_SETUP = 'GITHUB_SETUP';
    case ISSUE_GENERATION = 'ISSUE_GENERATION';
    case DEVELOPMENT = 'DEVELOPMENT';
    case CODE_REVIEW = 'CODE_REVIEW';
    case CI_VALIDATION = 'CI_VALIDATION';
    case QA = 'QA';
    case STAGING_DEPLOY = 'STAGING_DEPLOY';
    case BROWSER_QA = 'BROWSER_QA';
    case DEPLOYMENT_APPROVAL = 'DEPLOYMENT_APPROVAL';
    case PRODUCTION_DEPLOY = 'PRODUCTION_DEPLOY';
    case PRODUCTION_SMOKE_TEST = 'PRODUCTION_SMOKE_TEST';
    case MONITORING = 'MONITORING';
    case REPAIR = 'REPAIR';
    case INCIDENT_DIAGNOSIS = 'INCIDENT_DIAGNOSIS';

    public function label(): string
    {
        return match ($this) {
            self::OBJECTIVE_ANALYSIS => 'Objective Analysis',
            self::RESEARCH => 'Research',
            self::RESEARCH_REVIEW => 'Research Review',
            self::PRODUCT_SPEC => 'Product Spec',
            self::TECHNICAL_SPEC => 'Technical Spec',
            self::DEVELOPMENT_PLAN => 'Development Plan',
            self::PROJECT_SETUP => 'Project Setup',
            self::GITHUB_SETUP => 'Github Setup',
            self::ISSUE_GENERATION => 'Issue Generation',
            self::DEVELOPMENT => 'Development',
            self::CODE_REVIEW => 'Code Review',
            self::CI_VALIDATION => 'Ci Validation',
            self::QA => 'Qa',
            self::STAGING_DEPLOY => 'Staging Deploy',
            self::BROWSER_QA => 'Browser Qa',
            self::DEPLOYMENT_APPROVAL => 'Deployment Approval',
            self::PRODUCTION_DEPLOY => 'Production Deploy',
            self::PRODUCTION_SMOKE_TEST => 'Production Smoke Test',
            self::MONITORING => 'Monitoring',
            self::REPAIR => 'Repair',
            self::INCIDENT_DIAGNOSIS => 'Incident Diagnosis',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OBJECTIVE_ANALYSIS => 'neutral',
            self::RESEARCH => 'neutral',
            self::RESEARCH_REVIEW => 'neutral',
            self::PRODUCT_SPEC => 'neutral',
            self::TECHNICAL_SPEC => 'neutral',
            self::DEVELOPMENT_PLAN => 'neutral',
            self::PROJECT_SETUP => 'neutral',
            self::GITHUB_SETUP => 'neutral',
            self::ISSUE_GENERATION => 'neutral',
            self::DEVELOPMENT => 'neutral',
            self::CODE_REVIEW => 'neutral',
            self::CI_VALIDATION => 'neutral',
            self::QA => 'neutral',
            self::STAGING_DEPLOY => 'neutral',
            self::BROWSER_QA => 'neutral',
            self::DEPLOYMENT_APPROVAL => 'neutral',
            self::PRODUCTION_DEPLOY => 'neutral',
            self::PRODUCTION_SMOKE_TEST => 'neutral',
            self::MONITORING => 'neutral',
            self::REPAIR => 'neutral',
            self::INCIDENT_DIAGNOSIS => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this->value, ['SUCCESS', 'COMPLETED', 'FAILED', 'CANCELLED', 'ARCHIVED', 'REJECTED', 'EXPIRED', 'MERGED', 'CLOSED', 'RESOLVED', 'DONE'], true);
    }
}
