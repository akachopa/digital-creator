<?php

namespace App\Livewire\Incidents;

use App\Models\Incident;
use App\Services\Incident\IncidentService;
use App\Services\Repair\RepairService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public Incident $incident;

    public string $resolution = '';

    public function mount(Incident $incident): void
    {
        abort_unless($incident->company_id === auth()->user()->company_id, 403);
        $this->incident = $incident->load('project');
    }

    public function resolve(IncidentService $service): void
    {
        abort_unless(auth()->user()->canOperate(), 403);
        $this->validate(['resolution' => 'required']);
        $this->incident = $service->resolve($this->incident, $this->resolution);
    }

    public function repair(RepairService $repair): void
    {
        abort_unless(auth()->user()->canOperate(), 403);
        $repair->fromIncident($this->incident);
        $this->incident->refresh();
    }

    public function render()
    {
        return view('livewire.incidents.show')->title($this->incident->title);
    }
}
