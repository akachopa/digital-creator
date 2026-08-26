<?php

namespace App\Livewire\Activity;

use App\Models\Activity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Activity')]
class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $rows = Activity::query()
            ->where('company_id', auth()->user()->company_id)
            ->with(['objective', 'project'])
            ->latest('occurred_at')
            ->paginate(30);

        return view('livewire.activity.index', compact('rows'));
    }
}
