<?php

namespace App\Livewire\Incidents;

use App\Livewire\Concerns\WithTable;
use App\Models\Incident;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Incidents')]
class Index extends Component
{
    use WithTable;

    public function ack(string $id): void
    {
        abort_unless(auth()->user()->canOperate(), 403);
        Incident::query()->findOrFail($id)->forceFill(['status' => 'ACKNOWLEDGED', 'acknowledged_at' => now()])->save();
    }

    public function render()
    {
        $rows = Incident::query()
            ->where('company_id', auth()->user()->company_id)
            ->with('project')
            ->when($this->search, fn ($q) => $q->where('title', 'ilike', '%'.$this->search.'%'))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.incidents.index', compact('rows'));
    }
}
