<div class="relative">
    <input class="input text-sm" placeholder="Cari objective, project, job, incident, artifact, issue…" wire:model.live.debounce.300ms="q">
    @if(strlen($q) >= 2)
        <div class="absolute mt-2 w-full card p-3 z-40 max-h-96 overflow-auto text-sm">
            @forelse($results as $group => $items)
                @if($items->isNotEmpty())
                    <div class="text-[11px] uppercase mb-1 mt-2" style="color:var(--muted)">{{ $group }}</div>
                    @foreach($items as $item)
                        @php
                            $href = match($group) {
                                'objectives' => route('objectives.show', $item),
                                'projects' => route('projects.show', $item),
                                'jobs' => route('jobs.show', $item),
                                'incidents' => route('incidents.show', $item),
                                'artifacts' => route('artifacts.show', $item),
                                default => route('projects.show', $item->project_id ?? $item->id),
                            };
                            $label = $item->title ?? $item->name;
                        @endphp
                        <a href="{{ $href }}" class="block py-1.5 hover:underline">{{ $label }}</a>
                    @endforeach
                @endif
            @empty
                <div style="color:var(--muted)">Tidak ada hasil</div>
            @endforelse
        </div>
    @endif
</div>
