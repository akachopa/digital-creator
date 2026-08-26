<?php

namespace App\Livewire\Resources;

use App\Livewire\Concerns\WithTable;
use App\Models\AiResource;
use App\Services\AI\ResourceManager;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Resources')]
class Index extends Component
{
    use WithTable;

    public function health(string $id, ResourceManager $manager): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $manager->healthCheck(AiResource::query()->findOrFail($id));
    }

    public function toggle(string $id): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $r = AiResource::query()->findOrFail($id);
        $r->forceFill(['enabled' => ! $r->enabled, 'status' => $r->enabled ? 'DISABLED' : 'READY'])->save();
    }

    public function render()
    {
        $rows = AiResource::query()
            ->where('company_id', auth()->user()->company_id)
            ->when($this->search, fn ($q) => $q->where('name', 'ilike', '%'.$this->search.'%'))
            ->orderBy('priority')
            ->paginate($this->perPage);

        return view('livewire.resources.index', compact('rows'));
    }
}
