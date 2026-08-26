<div>
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Objectives</h1>
        <a href="{{ route('objectives.create') }}" class="btn btn-primary">New Objective</a>
    </div>
    <div class="card">
        <div class="p-3 flex flex-wrap gap-2">
            <input class="input max-w-xs" placeholder="Search" wire:model.live.debounce.300ms="search">
            <select class="input w-40" wire:model.live="status">
                <option value="">All status</option>
                @foreach(['DRAFT','PLANNING','RUNNING','BLOCKED','WAITING_APPROVAL','COMPLETED','FAILED'] as $s)
                    <option>{{ $s }}</option>
                @endforeach
            </select>
            <select class="input w-28" wire:model.live="perPage">
                <option>10</option><option>25</option><option>50</option>
            </select>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th wire:click="sortBy('title')" class="cursor-pointer">Objective</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Priority</th>
                        <th>Target</th>
                        <th>Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($rows as $i => $row)
                    <tr>
                        <td>{{ $rows->firstItem() + $i }}</td>
                        <td class="font-medium">{{ $row->title }}</td>
                        <td>{{ $row->project?->name ?? '—' }}</td>
                        <td><x-status-badge :status="$row->status" /></td>
                        <td>{{ $row->progress }}%</td>
                        <td><x-status-badge :status="$row->priority" /></td>
                        <td>{{ optional($row->target_date)->format('d M Y') }}</td>
                        <td>{{ $row->updated_at->diffForHumans() }}</td>
                        <td>
                            <a class="icon-btn" href="{{ route('objectives.show', $row) }}" title="Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $rows->links() }}</div>
    </div>
</div>
