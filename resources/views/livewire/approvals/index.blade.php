<div>
    <h1 class="text-xl font-semibold mb-4">Approvals</h1>
    <div class="card">
        <div class="p-3 flex gap-2">
            <input class="input max-w-xs" placeholder="Search" wire:model.live="search">
            <select class="input w-40" wire:model.live="status"><option value="">Status</option><option>PENDING</option><option>APPROVED</option><option>REJECTED</option></select>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Request</th><th>Project</th><th>Risk</th><th>Requested</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                @foreach($rows as $i=>$row)
                    <tr>
                        <td>{{ $rows->firstItem()+$i }}</td>
                        <td>{{ $row->type->label() }}</td>
                        <td>{{ $row->project?->name }}</td>
                        <td><x-status-badge :status="$row->risk_level" /></td>
                        <td>{{ optional($row->requested_at)->diffForHumans() }}</td>
                        <td><x-status-badge :status="$row->status" /></td>
                        <td>
                            <a class="icon-btn" href="{{ route('approvals.show',$row) }}" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></a>
                            @if($row->isPending() && auth()->user()->isAdmin())
                                <button class="btn btn-primary ml-1" wire:click="approve('{{ $row->id }}')">Approve</button>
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
