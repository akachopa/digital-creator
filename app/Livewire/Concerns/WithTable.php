<?php

namespace App\Livewire\Concerns;

use Livewire\WithPagination;

trait WithTable
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $sortField = 'updated_at';

    public string $sortDirection = 'desc';

    public int $perPage = 10;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
}
