<?php

namespace App\Livewire\Objectives;

use App\Services\ObjectiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Objective baru')]
class Create extends Component
{
    public string $title = '';

    public string $goal = '';

    public string $description = '';

    public string $priority = 'HIGH';

    public string $risk_level = 'MEDIUM';

    public string $target_date = '';

    public string $success_criteria = "aplikasi berjalan di staging\nauthentication berfungsi";

    public function save(ObjectiveService $service)
    {
        $this->validate([
            'title' => ['required', 'min:4'],
            'goal' => ['nullable', 'string'],
        ]);

        $objective = $service->create(auth()->user(), [
            'title' => $this->title,
            'goal' => $this->goal,
            'description' => $this->description,
            'priority' => $this->priority,
            'risk_level' => $this->risk_level,
            'target_date' => $this->target_date ?: null,
            'success_criteria' => array_values(array_filter(array_map('trim', explode("\n", $this->success_criteria)))),
        ]);

        return $this->redirectRoute('objectives.show', $objective, navigate: true);
    }

    public function render()
    {
        return view('livewire.objectives.create');
    }
}
