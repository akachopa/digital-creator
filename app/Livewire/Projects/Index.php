<?php

namespace App\Livewire\Projects;

use App\Livewire\Concerns\WithTable;
use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Projects')]
class Index extends Component
{
    use WithTable;

    public function render()
    {
        $rows = Project::query()
            ->where('company_id', auth()->user()->company_id)
            ->with('objective')
            ->when($this->search, fn ($q) => $q->where('name', 'ilike', '%'.$this->search.'%'))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.projects.index', compact('rows'));
    }
}
