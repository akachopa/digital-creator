<?php

namespace App\Livewire\Objectives;

use App\Livewire\Concerns\WithTable;
use App\Models\Objective;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Objectives')]
class Index extends Component
{
    use WithTable;

    public function render()
    {
        $rows = Objective::query()
            ->where('company_id', auth()->user()->company_id)
            ->with('project')
            ->when($this->search, fn ($q) => $q->where('title', 'ilike', '%'.$this->search.'%'))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.objectives.index', compact('rows'));
    }
}
