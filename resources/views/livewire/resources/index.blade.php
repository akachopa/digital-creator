<div>
    <h1 class="text-xl font-semibold mb-4">AI Resources</h1>
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($rows as $r)
            <div class="card p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="font-semibold">{{ $r->name }}</div>
                        <div class="text-xs" style="color:var(--muted)">{{ $r->provider->label() }}</div>
                    </div>
                    <x-status-badge :status="$r->status" />
                </div>
                <div class="grid grid-cols-2 gap-2 mt-4 text-sm">
                    <div>Jobs today<br><b>{{ $r->jobs()->whereDate('created_at', today())->count() }}</b></div>
                    <div>Running<br><b>{{ $r->current_jobs }}</b></div>
                    <div>Success<br><b>{{ $r->success_rate }}%</b></div>
                    <div>Avg<br><b>{{ round($r->average_duration_ms/1000) }}s</b></div>
                </div>
                <div class="flex gap-2 mt-4">
                    <a class="btn btn-ghost" href="{{ route('resources.show',$r) }}">View</a>
                    @if(auth()->user()->isAdmin())
                        <button class="btn btn-ghost" wire:click="health('{{ $r->id }}')">Health Check</button>
                        <button class="btn btn-ghost" wire:click="toggle('{{ $r->id }}')">{{ $r->enabled ? 'Disable' : 'Enable' }}</button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $rows->links() }}</div>
</div>
