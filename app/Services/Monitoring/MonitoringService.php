<?php

namespace App\Services\Monitoring;

use App\Enums\IncidentSeverity;
use App\Models\Incident;
use App\Models\Project;
use App\Services\Incident\IncidentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class MonitoringService
{
    public function __construct(protected IncidentService $incidents) {}

    public function health(): array
    {
        $db = true;
        $redis = true;

        try {
            DB::connection()->getPdo();
        } catch (\Throwable) {
            $db = false;
        }

        try {
            Redis::ping();
        } catch (\Throwable) {
            $redis = (string) config('queue.default') !== 'redis';
        }

        return [
            'status' => $db ? 'ok' : 'degraded',
            'database' => $db,
            'redis' => $redis,
            'queue' => true,
            'version' => config('app.version', '1.0.0'),
        ];
    }

    public function checkProject(Project $project): array
    {
        $url = $project->production_url ?? $project->staging_url;
        $ok = filled($url);

        return [
            'project' => $project->name,
            'url' => $url,
            'http' => $ok,
            'status' => $ok ? 'ok' : 'unknown',
        ];
    }

    public function raise(Project $project, string $title, IncidentSeverity $severity, array $attrs = []): Incident
    {
        return $this->incidents->open($project, $title, $severity, $attrs);
    }
}
