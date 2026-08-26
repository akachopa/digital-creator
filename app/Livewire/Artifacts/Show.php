<?php

namespace App\Livewire\Artifacts;

use App\Models\Artifact;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public Artifact $artifact;

    public function mount(Artifact $artifact): void
    {
        abort_unless($artifact->company_id === auth()->user()->company_id, 403);
        $this->artifact = $artifact;
    }

    public function render()
    {
        $html = $this->artifact->isMarkdown()
            ? Str::markdown((string) $this->artifact->content)
            : null;

        $versions = Artifact::query()
            ->where('objective_id', $this->artifact->objective_id)
            ->where('type', $this->artifact->type)
            ->where('name', $this->artifact->name)
            ->orderBy('version')
            ->get();

        return view('livewire.artifacts.show', compact('html', 'versions'))->title($this->artifact->name);
    }
}
