<?php

return [
    'demo_mode' => env('AI_DEMO_MODE', true),
    'worker_enabled' => env('AI_WORKER_ENABLED', true),
    'worker_token' => env('AI_WORKER_TOKEN', 'local-worker-token'),
    'max_concurrency' => (int) env('AI_MAX_CONCURRENCY', 5),
    'production_approval_required' => env('PRODUCTION_APPROVAL_REQUIRED', true),
    'max_output_repairs' => 2,
    'max_repair_loops' => 3,
    'heartbeat_seconds' => 30,
    'execution_log_retention_days' => 90,
    'audit_log_retention_days' => 365,
    'debug_workspace_retention' => env('DEBUG_WORKSPACE_RETENTION', false),

    'timeouts' => [
        'objective_analysis' => 20 * 60,
        'research' => 30 * 60,
        'research_review' => 20 * 60,
        'product_spec' => 20 * 60,
        'technical_spec' => 20 * 60,
        'development_plan' => 20 * 60,
        'code_review' => 20 * 60,
        'development' => 90 * 60,
        'browser_qa' => 30 * 60,
        'default' => 30 * 60,
    ],

    'progress_weights' => [
        'research' => 10,
        'product' => 10,
        'technical' => 10,
        'development' => 35,
        'qa' => 15,
        'staging' => 10,
        'production' => 10,
    ],

    'routing' => [
        'research' => ['CLAUDE', 'ANTIGRAVITY', 'CODEX'],
        'research_review' => ['ANTIGRAVITY', 'CLAUDE', 'CODEX'],
        'product_spec' => ['CLAUDE', 'ANTIGRAVITY'],
        'technical_spec' => ['CLAUDE', 'CODEX'],
        'development' => ['CURSOR', 'CODEX', 'CLAUDE'],
        'code_review' => ['CLAUDE', 'CODEX'],
        'debugging' => ['CURSOR', 'CODEX', 'CLAUDE'],
        'qa' => ['CLAUDE', 'ANTIGRAVITY'],
        'browser_qa' => ['PLAYWRIGHT'],
        'staging_deploy' => ['HOSTINGER', 'GITHUB_ACTIONS'],
        'production_deploy' => ['GITHUB_ACTIONS', 'HOSTINGER'],
    ],

    'concurrency' => [
        'CLAUDE' => 2,
        'CODEX' => 2,
        'ANTIGRAVITY' => 1,
        'CURSOR' => 3,
        'PLAYWRIGHT' => 2,
    ],

    'bins' => [
        'claude' => env('CLAUDE_BIN', 'claude'),
        'codex' => env('CODEX_BIN', 'codex'),
        'antigravity' => env('ANTIGRAVITY_BIN', 'antigravity'),
    ],

    'confidence_threshold' => 0.80,
    'xl_must_split' => true,
];
