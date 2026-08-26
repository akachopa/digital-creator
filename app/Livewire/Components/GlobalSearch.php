<?php

namespace App\Livewire\Components;

use App\Models\Artifact;
use App\Models\GithubIssue;
use App\Models\Incident;
use App\Models\Objective;
use App\Models\Project;
use App\Models\WorkJob;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $q = '';

    public function render()
    {
        $companyId = auth()->user()->company_id;
        $results = [];

        if (strlen($this->q) >= 2) {
            $term = '%'.$this->q.'%';
            $results = [
                'objectives' => Objective::query()->where('company_id', $companyId)->where('title', 'ilike', $term)->limit(5)->get(),
                'projects' => Project::query()->where('company_id', $companyId)->where('name', 'ilike', $term)->limit(5)->get(),
                'jobs' => WorkJob::query()->where('company_id', $companyId)->where('title', 'ilike', $term)->limit(5)->get(),
                'incidents' => Incident::query()->where('company_id', $companyId)->where('title', 'ilike', $term)->limit(5)->get(),
                'artifacts' => Artifact::query()->where('company_id', $companyId)->where('name', 'ilike', $term)->limit(5)->get(),
                'issues' => GithubIssue::query()->whereHas('project', fn ($q) => $q->where('company_id', $companyId))->where('title', 'ilike', $term)->limit(5)->get(),
            ];
        }

        return view('livewire.components.global-search', compact('results'));
    }
}
