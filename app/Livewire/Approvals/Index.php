<?php

namespace App\Livewire\Approvals;

use App\Livewire\Concerns\WithTable;
use App\Models\Approval;
use App\Services\ApprovalService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Approvals')]
class Index extends Component
{
    use WithTable;

    public function approve(string $id, ApprovalService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $service->approve(Approval::query()->findOrFail($id), auth()->user());
    }

    public function render()
    {
        $rows = Approval::query()
            ->where('company_id', auth()->user()->company_id)
            ->with('project')
            ->when($this->search, fn ($q) => $q->where('type', 'ilike', '%'.$this->search.'%'))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.approvals.index', compact('rows'));
    }
}
