<?php

namespace App\Livewire\Settings;

use App\Models\AiResource;
use App\Models\Credential;
use App\Models\Policy;
use App\Models\Prompt;
use App\Models\Workflow;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $section = 'general';

    public function mount(?string $section = 'general'): void
    {
        $this->section = $section ?: 'general';
    }

    public function render()
    {
        $company = auth()->user()->company;

        return view('livewire.settings.index', [
            'company' => $company,
            'resources' => AiResource::query()->where('company_id', $company->id)->get(),
            'policies' => Policy::query()->where('company_id', $company->id)->orderByDesc('priority')->get(),
            'prompts' => Prompt::query()->with('versions')->get(),
            'workflows' => Workflow::query()->with('steps')->get(),
            'credentials' => Credential::query()->where('company_id', $company->id)->get(['id', 'name', 'kind', 'environment', 'status', 'last_used_at']),
        ])->title('Settings');
    }
}
