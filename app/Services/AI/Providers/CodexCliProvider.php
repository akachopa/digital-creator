<?php

namespace App\Services\AI\Providers;

class CodexCliProvider extends AbstractCliProvider
{
    public function __construct()
    {
        parent::__construct(
            'CODEX',
            ['coding', 'repository_analysis', 'refactor', 'debugging', 'code_review', 'test_generation'],
            (string) config('factory.bins.codex', 'codex'),
        );
    }
}
