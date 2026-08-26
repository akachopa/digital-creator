<div class="max-w-3xl">
    <h1 class="text-xl font-semibold">{{ $incident->title }}</h1>
    <div class="flex gap-2 mt-2 mb-4"><x-status-badge :status="$incident->severity" /><x-status-badge :status="$incident->status" /></div>
    <div class="card p-4 text-sm mb-4">{{ $incident->description }}</div>
    <div class="card p-4 text-sm mb-4">
        <div>Root cause: {{ $incident->root_cause ?? '—' }}</div>
        <div>Resolution: {{ $incident->resolution ?? '—' }}</div>
    </div>
    @if(!in_array($incident->status->value, ['RESOLVED','CLOSED']))
        <textarea class="input mb-3" wire:model="resolution" placeholder="Resolution notes"></textarea>
        <div class="flex gap-2">
            <button class="btn btn-primary" wire:click="resolve">Resolve</button>
            <button class="btn btn-ghost" wire:click="repair">Create repair job</button>
        </div>
    @endif
</div>
