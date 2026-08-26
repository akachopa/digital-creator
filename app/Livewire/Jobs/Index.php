<?php

namespace App\Livewire\Jobs;

use App\Livewire\Concerns\WithTable;
use App\Models\WorkJob;
use App\Services\Workflow\JobDispatcher;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Jobs')]
class Index extends Component
{
    use WithTable;

    public string $type = '';

    public string $priority = '';

    public function retry(string $id, JobDispatcher $dispatcher): void
    {
        abort_unless(auth()->user()->canOperate(), 403);
        $dispatcher->retry(WorkJob::query()->findOrFail($id));
    }

    public function render()
    {
        $rows = WorkJob::query()
            ->where('company_id', auth()->user()->company_id)
            ->with(['objective', 'resource', 'project'])
            ->when($this->search, fn ($q) => $q->where('title', 'ilike', '%'.$this->search.'%'))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->type, fn ($q) => $q->where('type', $this->type))
            ->when($this->priority, fn ($q) => $q->where('priority', $this->priority))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.jobs.index', compact('rows'));
    }
}
