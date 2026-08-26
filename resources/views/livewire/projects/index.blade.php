<div>
    <h1 class="text-xl font-semibold mb-4">Projects</h1>
    <div class="card">
        <div class="p-3 flex gap-2">
            <input class="input max-w-xs" placeholder="Search" wire:model.live.debounce.300ms="search">
            <select class="input w-40" wire:model.live="status">
                <option value="">All status</option>
                @foreach(['PLANNING','DEVELOPMENT','STAGING','PRODUCTION','MAINTENANCE','PAUSED'] as $s)<option>{{ $s }}</option>@endforeach
            </select>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Project</th><th>Objective</th><th>Status</th><th>Staging</th><th>Updated</th><th>Action</th></tr></thead>
                <tbody>
                @foreach($rows as $i => $row)
                    <tr>
                        <td>{{ $rows->firstItem()+$i }}</td>
                        <td class="font-medium">{{ $row->name }}</td>
                        <td>{{ $row->objective?->title }}</td>
                        <td><x-status-badge :status="$row->status" /></td>
                        <td class="text-xs">{{ $row->staging_url ?? '—' }}</td>
                        <td>{{ $row->updated_at->diffForHumans() }}</td>
                        <td><a class="icon-btn" href="{{ route('projects.show', $row) }}" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $rows->links() }}</div>
    </div>
</div>
