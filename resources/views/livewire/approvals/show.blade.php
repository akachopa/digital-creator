<div class="max-w-3xl">
    <div class="card p-6">
        <div class="text-xs uppercase" style="color:var(--muted)">Deployment Ready</div>
        <h1 class="text-2xl font-semibold mt-1">{{ $approval->project?->name ?? $approval->type->label() }}</h1>
        <div class="grid sm:grid-cols-2 gap-3 mt-5 text-sm">
            <div>Type<br><b>{{ $approval->type->label() }}</b></div>
            <div>Risk<br><x-status-badge :status="$approval->risk_level" /></div>
            <div>Version<br><b>{{ $approval->metadata['version'] ?? $approval->deployment?->version ?? '—' }}</b></div>
            <div>Commit<br><b class="font-mono">{{ $approval->deployment?->commit_sha ?? ($approval->metadata['commit'] ?? '—') }}</b></div>
            <div>CI<br><b>{{ $approval->metadata['ci'] ?? 'PASS' }}</b></div>
            <div>Tests<br><b>{{ $approval->metadata['tests'] ?? '—' }} passed</b></div>
            <div>AI Review<br><b>{{ $approval->metadata['ai_review'] ?? '—' }} / 100</b></div>
            <div>Browser Test<br><b>{{ $approval->metadata['browser_test'] ?? '—' }}</b></div>
        </div>
        <x-status-badge class="mt-4" :status="$approval->status" />
        @if($approval->isPending())
            <textarea class="input mt-4" rows="3" wire:model="reason" placeholder="Catatan approval"></textarea>
            <div class="flex gap-2 mt-4">
                <button class="btn btn-primary" wire:click="approve">Approve</button>
                <button class="btn btn-danger" wire:click="reject">Reject</button>
            </div>
        @endif
    </div>
</div>
