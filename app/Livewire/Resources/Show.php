<?php

namespace App\Livewire\Resources;

use App\Models\AiResource;
use App\Services\AI\ResourceManager;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public AiResource $resource;

    public function mount(AiResource $resource): void
    {
        abort_unless($resource->company_id === auth()->user()->company_id, 403);
        $this->resource = $resource;
    }

    public function health(ResourceManager $manager): void
    {
        $this->resource = $manager->healthCheck($this->resource);
    }

    public function render()
    {
        $this->resource->load(['usage' => fn ($q) => $q->latest()->limit(20)]);
        $failures = $this->resource->jobs()->where('status', 'FAILED')->latest()->limit(10)->get();

        return view('livewire.resources.show', compact('failures'))->title($this->resource->name);
    }
}
