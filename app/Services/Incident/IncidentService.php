<?php

namespace App\Services\Incident;

use App\Enums\IncidentSeverity;
use App\Enums\IncidentStatus;
use App\Models\InAppNotification;
use App\Models\Incident;
use App\Models\Project;
use App\Services\Audit\AuditService;
use App\Services\Repair\RepairService;

class IncidentService
{
    public function __construct(
        protected AuditService $audit,
        protected RepairService $repair,
    ) {}

    public function open(Project $project, string $title, IncidentSeverity $severity, array $attrs = []): Incident
    {
        $incident = Incident::query()->create(array_merge([
            'company_id' => $project->company_id,
            'project_id' => $project->id,
            'environment' => $project->status->value === 'PRODUCTION' ? 'PRODUCTION' : 'STAGING',
            'severity' => $severity,
            'source' => 'monitor',
            'title' => $title,
            'status' => IncidentStatus::OPEN,
            'detected_at' => now(),
        ], $attrs));

        if (in_array($severity, [IncidentSeverity::HIGH, IncidentSeverity::CRITICAL], true)) {
            InAppNotification::query()->create([
                'company_id' => $project->company_id,
                'type' => 'incident',
                'title' => $severity->value.' incident: '.$title,
                'body' => $attrs['description'] ?? $title,
                'url' => '/incidents/'.$incident->id,
                'level' => 'danger',
            ]);
        }

        $this->audit->activity('Incident detected: '.$title, [
            'project_id' => $project->id,
            'icon' => 'alert',
            'level' => 'danger',
        ], $project->company_id);

        if ($incident->allowsAutoRepair()) {
            $this->repair->fromIncident($incident);
        }

        return $incident;
    }

    public function resolve(Incident $incident, string $resolution, ?string $rootCause = null): Incident
    {
        $incident->forceFill([
            'status' => IncidentStatus::RESOLVED,
            'resolved_at' => now(),
            'resolution' => $resolution,
            'root_cause' => $rootCause ?? $incident->root_cause,
        ])->save();

        return $incident;
    }
}
