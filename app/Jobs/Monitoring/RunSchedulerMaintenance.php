<?php

namespace App\Jobs\Monitoring;

use App\Enums\JobStatus;
use App\Models\AiResource;
use App\Models\Approval;
use App\Models\Company;
use App\Models\WorkJob;
use App\Services\AI\ResourceManager;
use App\Services\Metrics\MetricsService;
use App\Services\Monitoring\MonitoringService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunSchedulerMaintenance implements ShouldQueue
{
    use Queueable;

    public function handle(ResourceManager $resources, MetricsService $metrics, MonitoringService $monitoring): void
    {
        foreach (AiResource::query()->where('enabled', true)->get() as $resource) {
            $resources->healthCheck($resource);
        }

        $stuck = WorkJob::query()
            ->where('status', JobStatus::RUNNING)
            ->where('started_at', '<', now()->subMinutes(90))
            ->get();

        foreach ($stuck as $job) {
            $job->forceFill(['status' => JobStatus::STUCK, 'failure_class' => 'TIMEOUT'])->save();
        }

        Approval::query()
            ->where('status', 'PENDING')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['status' => 'EXPIRED']);

        foreach (Company::query()->get() as $company) {
            $metrics->snapshot($company);
        }

        $monitoring->health();
    }
}
