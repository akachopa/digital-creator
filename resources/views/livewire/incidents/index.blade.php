<div>
    <h1 class="text-xl font-semibold mb-4">Incidents</h1>
    <div class="card">
        <div class="p-3 flex gap-2">
            <input class="input max-w-xs" wire:model.live="search" placeholder="Search">
            <select class="input w-40" wire:model.live="status"><option value="">Status</option>@foreach(['OPEN','ACKNOWLEDGED','REPAIRING','RESOLVED'] as $s)<option>{{ $s }}</option>@endforeach</select>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Incident</th><th>Project</th><th>Severity</th><th>Status</th><th>Detected</th><th>Action</th></tr></thead>
                <tbody>
                @foreach($rows as $i=>$row)
                    <tr>
                        <td>{{ $rows->firstItem()+$i }}</td>
                        <td>{{ $row->title }}</td>
                        <td>{{ $row->project?->name }}</td>
                        <td><x-status-badge :status="$row->severity" /></td>
                        <td><x-status-badge :status="$row->status" /></td>
                        <td>{{ optional($row->detected_at)->diffForHumans() }}</td>
                        <td>
                            <a class="icon-btn" href="{{ route('incidents.show',$row) }}" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></a>
                            @if($row->status->value==='OPEN' && auth()->user()->canOperate())
                                <button class="btn btn-ghost" wire:click="ack('{{ $row->id }}')">Ack</button>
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
