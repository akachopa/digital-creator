<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\AiResource;
use App\Models\Approval;
use App\Models\Incident;
use App\Models\Objective;
use App\Models\Project;
use App\Models\WorkJob;
use App\Services\Metrics\MetricsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render(MetricsService $metrics)
    {
        $companyId = auth()->user()->company_id;
        $company = auth()->user()->company;
        $kpis = $company ? $metrics->forCompany($company) : [];

        return view('livewire.dashboard', [
            'kpis' => $kpis,
            'objectives' => Objective::query()->where('company_id', $companyId)->with('project')->latest('updated_at')->limit(5)->get(),
            'runningJobs' => WorkJob::query()->where('company_id', $companyId)->whereIn('status', ['RUNNING', 'QUEUED', 'DISPATCHING'])->with('resource')->latest()->limit(8)->get(),
            'approvals' => Approval::query()->where('company_id', $companyId)->where('status', 'PENDING')->with('project')->latest()->limit(5)->get(),
            'incidents' => Incident::query()->where('company_id', $companyId)->whereNotIn('status', ['RESOLVED', 'CLOSED'])->latest()->limit(5)->get(),
            'resources' => AiResource::query()->where('company_id', $companyId)->orderBy('priority')->get(),
            'activity' => Activity::query()->where('company_id', $companyId)->latest('occurred_at')->limit(10)->get(),
            'counts' => [
                'objectives' => Objective::query()->where('company_id', $companyId)->whereIn('status', ['RUNNING', 'PLANNING', 'WAITING_APPROVAL'])->count(),
                'projects' => Project::query()->where('company_id', $companyId)->count(),
                'running' => WorkJob::query()->where('company_id', $companyId)->whereIn('status', ['RUNNING', 'QUEUED'])->count(),
                'failed' => WorkJob::query()->where('company_id', $companyId)->where('status', 'FAILED')->count(),
                'approvals' => Approval::query()->where('company_id', $companyId)->where('status', 'PENDING')->count(),
                'incidents' => Incident::query()->where('company_id', $companyId)->whereNotIn('status', ['RESOLVED', 'CLOSED'])->count(),
                'ready' => AiResource::query()->where('company_id', $companyId)->where('status', 'READY')->count(),
            ],
        ]);
    }
}
