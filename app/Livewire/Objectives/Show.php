<?php

namespace App\Livewire\Objectives;

use App\Enums\JobStatus;
use App\Models\Objective;
use App\Services\ObjectiveService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public Objective $objective;

    public string $tab = 'overview';

    public function mount(Objective $objective): void
    {
        abort_unless($objective->company_id === auth()->user()->company_id, 403);
        $this->objective = $objective;
    }

    public function start(ObjectiveService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->objective = $service->start($this->objective);
    }

    public function cancel(ObjectiveService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->objective = $service->cancel($this->objective);
    }

    public function render()
    {
        $this->objective->load(['project.repository', 'project.issues', 'project.deployments', 'project.incidents', 'workflow.steps', 'jobs.resource', 'artifacts', 'activities']);
        $jobs = $this->objective->jobs()->with('resource')->orderBy('created_at')->get();
        $successCount = $jobs->filter(fn ($job) => $job->status === JobStatus::SUCCESS)->count();
        $autonomy = $jobs->count() ? (int) round(($successCount / $jobs->count()) * 100) : 0;

        return view('livewire.objectives.show', [
            'jobs' => $jobs,
            'autonomy' => $autonomy,
            'successCount' => $successCount,
        ])->title($this->objective->title);
    }
}
