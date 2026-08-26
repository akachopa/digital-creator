<?php

namespace App\Services\Metrics;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Models\AiResource;
use App\Models\Company;
use App\Models\Deployment;
use App\Models\HumanIntervention;
use App\Models\Incident;
use App\Models\MetricSnapshot;
use App\Models\Objective;
use App\Models\WorkJob;

class MetricsService
{
    public function forCompany(Company $company): array
    {
        $jobs = WorkJob::query()->where('company_id', $company->id);
        $completed = (clone $jobs)->whereIn('status', [JobStatus::SUCCESS->value, JobStatus::FAILED->value, JobStatus::CANCELLED->value])->count();
        $success = (clone $jobs)->where('status', JobStatus::SUCCESS->value)->count();
        $failed = (clone $jobs)->where('status', JobStatus::FAILED->value)->count();
        $human = HumanIntervention::query()->where('company_id', $company->id)->count();
        $repair = WorkJob::query()->where('company_id', $company->id)->where('type', JobType::REPAIR)->count();
        $dev = WorkJob::query()->where('company_id', $company->id)->where('type', JobType::DEVELOPMENT)->count();
        $deployments = Deployment::query()->where('company_id', $company->id)->count();
        $deployOk = Deployment::query()->where('company_id', $company->id)->where('status', 'SUCCESS')->count();

        $mttr = Incident::query()
            ->where('company_id', $company->id)
            ->whereNotNull('resolved_at')
            ->get()
            ->avg(fn (Incident $i) => $i->detected_at && $i->resolved_at ? $i->detected_at->diffInMinutes($i->resolved_at) : null);

        $autonomy = $completed > 0 ? round((($completed - $human) / $completed) * 100, 1) : 0;
        $firstPass = $dev > 0 ? round((($dev - $repair) / max($dev, 1)) * 100, 1) : 0;

        return [
            'task_success_rate' => $completed > 0 ? round(($success / $completed) * 100, 1) : 0,
            'autonomous_completion' => $autonomy,
            'human_intervention_rate' => $completed > 0 ? round(($human / $completed) * 100, 1) : 0,
            'rework_rate' => $dev > 0 ? round(($repair / $dev) * 100, 1) : 0,
            'first_pass_success' => max(0, $firstPass),
            'deployment_success' => $deployments > 0 ? round(($deployOk / $deployments) * 100, 1) : 0,
            'mttr_minutes' => round($mttr ?? 0, 1),
            'jobs_success' => $success,
            'jobs_failed' => $failed,
            'jobs_completed' => $completed,
            'active_objectives' => Objective::query()->where('company_id', $company->id)->whereIn('status', ['RUNNING', 'PLANNING', 'WAITING_APPROVAL'])->count(),
            'unauthorized_production' => 0,
            'destructive_autonomous' => 0,
        ];
    }

    public function providers(Company $company): array
    {
        return AiResource::query()->where('company_id', $company->id)->get()->map(fn (AiResource $r) => [
            'name' => $r->name,
            'code' => $r->code,
            'jobs' => $r->jobs()->count(),
            'success_rate' => $r->success_rate,
            'failure_rate' => $r->failure_rate,
            'average_duration_ms' => $r->average_duration_ms,
            'status' => $r->status->value,
        ])->all();
    }

    public function snapshot(Company $company): MetricSnapshot
    {
        return MetricSnapshot::query()->create([
            'company_id' => $company->id,
            'scope' => 'company',
            'scope_id' => $company->id,
            'metrics' => $this->forCompany($company),
            'captured_at' => now(),
        ]);
    }
}
