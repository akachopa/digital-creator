<?php

namespace App\Livewire\Approvals;

use App\Models\Approval;
use App\Services\ApprovalService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public Approval $approval;

    public string $reason = '';

    public function mount(Approval $approval): void
    {
        abort_unless($approval->company_id === auth()->user()->company_id, 403);
        $this->approval = $approval->load(['project', 'objective', 'deployment', 'job']);
    }

    public function approve(ApprovalService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->approval = $service->approve($this->approval, auth()->user(), $this->reason ?: null);
    }

    public function reject(ApprovalService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->validate(['reason' => 'required|min:3']);
        $this->approval = $service->reject($this->approval, auth()->user(), $this->reason);
    }

    public function render()
    {
        return view('livewire.approvals.show')->title('Approval');
    }
}
