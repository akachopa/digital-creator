<?php

namespace App\Jobs\AI;

use App\Models\WorkJob;
use App\Services\Workflow\ExecutionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ExecuteWorkJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 5400;

    public function __construct(public string $workJobId) {}

    public function handle(ExecutionService $executions): void
    {
        $job = WorkJob::query()->findOrFail($this->workJobId);
        $executions->run($job);
    }
}
