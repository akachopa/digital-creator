<div>
    <h1 class="text-xl font-semibold mb-4">Jobs</h1>
    <div class="card">
        <div class="p-3 flex flex-wrap gap-2">
            <input class="input max-w-xs" placeholder="Search" wire:model.live.debounce.300ms="search">
            <select class="input w-40" wire:model.live="status"><option value="">Status</option>@foreach(['QUEUED','RUNNING','SUCCESS','FAILED','WAITING_APPROVAL','BLOCKED'] as $s)<option>{{ $s }}</option>@endforeach</select>
            <select class="input w-40" wire:model.live="type"><option value="">Type</option>@foreach(['RESEARCH','DEVELOPMENT','CODE_REVIEW','QA','STAGING_DEPLOY','PRODUCTION_DEPLOY','REPAIR'] as $s)<option>{{ $s }}</option>@endforeach</select>
            <select class="input w-32" wire:model.live="priority"><option value="">Priority</option><option>LOW</option><option>NORMAL</option><option>HIGH</option><option>URGENT</option></select>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Job</th><th>Objective</th><th>Type</th><th>Status</th><th>Resource</th><th>Updated</th><th>Action</th></tr></thead>
                <tbody>
                @foreach($rows as $i=>$row)
                    <tr>
                        <td>{{ $rows->firstItem()+$i }}</td>
                        <td>{{ $row->title }}</td>
                        <td>{{ $row->objective?->title }}</td>
                        <td>{{ $row->type->label() }}</td>
                        <td><x-status-badge :status="$row->status" /></td>
                        <td>{{ $row->resource?->name }}</td>
                        <td>{{ $row->updated_at->diffForHumans() }}</td>
                        <td class="flex gap-1">
                            <a class="icon-btn" href="{{ route('jobs.show',$row) }}" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></a>
                            @if(auth()->user()->canOperate())
                                <button class="icon-btn" wire:click="retry('{{ $row->id }}')" title="Retry"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M20 20v-6h-6M5 19a9 9 0 0014-7M19 5a9 9 0 00-14 7"/></svg></button>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $rows->links() }}</div>
    </div>
</div>
