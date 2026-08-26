<div>
    <h1 class="text-xl font-semibold">{{ $resource->name }}</h1>
    <div class="flex gap-2 mt-2 mb-4"><x-status-badge :status="$resource->status" /><x-status-badge :status="$resource->auth_status" /></div>
    <div class="grid md:grid-cols-4 gap-3 mb-4">
        <div class="card p-4 text-sm">Success<br><b>{{ $resource->success_rate }}%</b></div>
        <div class="card p-4 text-sm">Failure<br><b>{{ $resource->failure_rate }}%</b></div>
        <div class="card p-4 text-sm">Concurrency<br><b>{{ $resource->current_jobs }}/{{ $resource->max_concurrency }}</b></div>
        <div class="card p-4 text-sm">Avg duration<br><b>{{ round($resource->average_duration_ms/1000) }}s</b></div>
    </div>
    <button class="btn btn-primary mb-4" wire:click="health">Health Check</button>
    <div class="card p-4 mb-4">
        <div class="font-semibold mb-2">Capabilities</div>
        <div class="flex flex-wrap gap-2">@foreach($resource->capabilities ?? [] as $c)<span class="badge badge-neutral">{{ $c }}</span>@endforeach</div>
    </div>
    <div class="card p-4">
        <div class="font-semibold mb-2">Recent usage</div>
        @foreach($resource->usage as $u)
            <div class="text-sm py-1">{{ $u->usage_type }} · {{ $u->quantity }} {{ $u->unit }} · {{ $u->created_at->diffForHumans() }}</div>
        @endforeach
    </div>
    <div class="card p-4 mt-4">
        <div class="font-semibold mb-2">Failures</div>
        @forelse($failures as $job)
            <a href="{{ route('jobs.show',$job) }}" class="block text-sm py-1">{{ $job->title }} · {{ $job->failure_class }}</a>
        @empty
            <p class="text-sm" style="color:var(--muted)">Tidak ada failure tercatat.</p>
        @endforelse
    </div>
</div>
