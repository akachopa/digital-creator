<?php

namespace App\Livewire\Jobs;

use App\Models\WorkJob;
use App\Services\Workflow\JobDispatcher;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public WorkJob $job;

    public function mount(WorkJob $job): void
    {
        abort_unless($job->company_id === auth()->user()->company_id, 403);
        $this->job = $job;
    }

    public function retry(JobDispatcher $dispatcher): void
    {
        abort_unless(auth()->user()->canOperate(), 403);
        $this->job = $dispatcher->retry($this->job);
    }

    public function cancel(JobDispatcher $dispatcher): void
    {
        abort_unless(auth()->user()->canOperate(), 403);
        $this->job = $dispatcher->cancel($this->job);
    }

    public function render()
    {
        $this->job->load(['objective', 'project', 'resource', 'executions', 'artifacts', 'dependencies.dependsOn']);

        return view('livewire.jobs.show')->title($this->job->title);
    }
}
