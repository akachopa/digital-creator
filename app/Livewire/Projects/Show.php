<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public Project $project;

    public string $tab = 'overview';

    public function mount(Project $project): void
    {
        abort_unless($project->company_id === auth()->user()->company_id, 403);
        $this->project = $project->load(['objective', 'repository', 'issues', 'pullRequests', 'deployments', 'incidents']);
    }

    public function render()
    {
        return view('livewire.projects.show')->title($this->project->name);
    }
}
