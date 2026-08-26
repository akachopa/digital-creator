<div class="max-w-2xl">
    <h1 class="text-xl font-semibold mb-4">New Objective</h1>
    <form wire:submit="save" class="card p-5 space-y-4">
        <div>
            <label class="text-xs font-semibold">Objective</label>
            <input class="input mt-1" wire:model="title" placeholder="Buat SaaS sederhana untuk scan nota">
            @error('title') <p class="text-xs" style="color:var(--danger)">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-xs font-semibold">Goal</label>
            <textarea class="input mt-1" rows="3" wire:model="goal"></textarea>
        </div>
        <div>
            <label class="text-xs font-semibold">Description</label>
            <textarea class="input mt-1" rows="3" wire:model="description"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold">Priority</label>
                <select class="input mt-1" wire:model="priority"><option>LOW</option><option>NORMAL</option><option>HIGH</option><option>URGENT</option></select>
            </div>
            <div>
                <label class="text-xs font-semibold">Risk</label>
                <select class="input mt-1" wire:model="risk_level"><option>LOW</option><option>MEDIUM</option><option>HIGH</option><option>CRITICAL</option></select>
            </div>
        </div>
        <div>
            <label class="text-xs font-semibold">Target date</label>
            <input class="input mt-1" type="date" wire:model="target_date">
        </div>
        <div>
            <label class="text-xs font-semibold">Success criteria (satu baris satu item)</label>
            <textarea class="input mt-1" rows="5" wire:model="success_criteria"></textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
