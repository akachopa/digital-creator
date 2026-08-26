<div>
    <div class="flex justify-between mb-4">
        <div>
            <h1 class="text-xl font-semibold">{{ $job->title }}</h1>
            <div class="flex gap-2 mt-2"><x-status-badge :status="$job->status" /><x-status-badge :status="$job->type" /><x-status-badge :status="$job->priority" /></div>
        </div>
        <div class="flex gap-2">
            @can('operate')
                <button class="btn btn-ghost" wire:click="retry">Retry</button>
                <button class="btn btn-danger" wire:click="cancel">Cancel</button>
            @endcan
        </div>
    </div>
    <div class="grid md:grid-cols-3 gap-3 mb-4">
        <div class="card p-4 text-sm">Resource<br><b>{{ $job->resource?->name ?? '—' }}</b></div>
        <div class="card p-4 text-sm">Duration<br><b>{{ $job->durationSeconds() ? gmdate('H:i:s', $job->durationSeconds()) : '—' }}</b></div>
        <div class="card p-4 text-sm">Retry<br><b>{{ $job->retry_count }}/{{ $job->max_retry }}</b></div>
    </div>
    <div class="grid lg:grid-cols-2 gap-4">
        <div class="card p-4"><div class="font-semibold mb-2">Input</div><pre class="text-xs overflow-auto">{{ json_encode($job->input, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></div>
        <div class="card p-4"><div class="font-semibold mb-2">Output</div><pre class="text-xs overflow-auto">{{ json_encode($job->result, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></div>
    </div>
    <div class="card p-4 mt-4">
        <div class="font-semibold mb-2">Execution history</div>
        @foreach($job->executions as $ex)
            <div class="py-2 border-b text-sm" style="border-color:var(--border)">
                <div class="flex justify-between"><span>{{ $ex->provider }} · run {{ $ex->run_number }}</span><x-status-badge :status="$ex->status" /></div>
                <pre class="text-xs mt-2 max-h-40 overflow-auto">{{ \Illuminate\Support\Str::limit($ex->stdout, 800) }}</pre>
            </div>
        @endforeach
    </div>
    <div class="card p-4 mt-4">
        <div class="font-semibold mb-2">Dependencies</div>
        @forelse($job->dependencies as $dep)
            <div class="text-sm">Requires {{ $dep->dependsOn?->title }} ({{ $dep->dependency_type->label() }})</div>
        @empty
            <div class="text-sm" style="color:var(--muted)">Tidak ada dependency</div>
        @endforelse
    </div>
    <div class="mt-4 flex flex-wrap gap-2">
        @foreach($job->artifacts as $art)
            <a class="btn btn-ghost" href="{{ route('artifacts.show',$art) }}">{{ $art->name }}</a>
        @endforeach
    </div>
</div>
