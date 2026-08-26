<?php

namespace App\Livewire\Metrics;

use App\Services\Metrics\MetricsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Metrics')]
class Index extends Component
{
    public function render(MetricsService $metrics)
    {
        $company = auth()->user()->company;

        return view('livewire.metrics.index', [
            'kpis' => $metrics->forCompany($company),
            'providers' => $metrics->providers($company),
            'targets' => [
                'task_success_rate' => 85,
                'autonomous_completion' => 80,
                'first_pass_success' => 70,
                'human_intervention_rate' => 20,
                'deployment_success' => 95,
            ],
        ]);
    }
}
