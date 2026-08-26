<?php

namespace App\Services\AI\Providers;

class ClaudeCliProvider extends AbstractCliProvider
{
    public function __construct()
    {
        parent::__construct(
            'CLAUDE',
            ['research', 'reasoning', 'product_analysis', 'technical_analysis', 'code_review', 'coding', 'documentation', 'debugging'],
            (string) config('factory.bins.claude', 'claude'),
        );
    }
}
