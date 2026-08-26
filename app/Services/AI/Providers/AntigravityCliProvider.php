<?php

namespace App\Services\AI\Providers;

class AntigravityCliProvider extends AbstractCliProvider
{
    public function __construct()
    {
        parent::__construct(
            'ANTIGRAVITY',
            ['research', 'web_research', 'reasoning', 'review', 'coding', 'browser_task'],
            (string) config('factory.bins.antigravity', 'antigravity'),
        );
    }
}
