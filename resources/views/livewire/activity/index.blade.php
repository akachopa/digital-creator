<div>
    <h1 class="text-xl font-semibold mb-4">Activity</h1>
    <div class="card p-4">
        @foreach($rows as $row)
            <div class="flex gap-3 py-3 border-b" style="border-color:var(--border)">
                <div class="text-xs w-28" style="color:var(--muted)">{{ optional($row->occurred_at)->format('d M H:i') }}</div>
                <div>
                    <div class="text-sm font-medium">{{ $row->title }}</div>
                    <div class="text-xs" style="color:var(--muted)">{{ $row->objective?->title }} {{ $row->project?->name }}</div>
                </div>
            </div>
        @endforeach
        <div class="pt-3">{{ $rows->links() }}</div>
    </div>
</div>
