<div>
    <h1 class="text-2xl font-semibold">{{ $project->name }}</h1>
    <div class="flex gap-2 mt-2 mb-5"><x-status-badge :status="$project->status" /></div>
    <div class="flex gap-2 overflow-x-auto mb-4 text-sm">
        @foreach(['overview','issues','pull_requests','deployments','incidents'] as $key)
            <button class="btn {{ $tab===$key ? 'btn-primary' : 'btn-ghost' }}" wire:click="$set('tab','{{ $key }}')">{{ str_replace('_',' ', ucfirst($key)) }}</button>
        @endforeach
    </div>
    @if($tab==='overview')
        <div class="grid md:grid-cols-2 gap-4">
            <div class="card p-4">
                <div class="text-sm" style="color:var(--muted)">{{ $project->description }}</div>
                <div class="mt-3 text-sm">Repo: {{ $project->repository?->url }}</div>
                <div class="text-sm">Staging: {{ $project->staging_url }}</div>
                <div class="text-sm">Production: {{ $project->production_url }}</div>
            </div>
            <div class="card p-4">
                <div class="font-semibold mb-2">Stack</div>
                <div class="flex flex-wrap gap-2">@foreach($project->stack ?? [] as $s)<span class="badge badge-neutral">{{ $s }}</span>@endforeach</div>
            </div>
        </div>
    @elseif($tab==='issues')
        <div class="card table-wrap"><table><thead><tr><th>#</th><th>Title</th><th>Status</th></tr></thead><tbody>
        @foreach($project->issues as $issue)<tr><td>{{ $issue->number }}</td><td>{{ $issue->title }}</td><td><x-status-badge :status="$issue->status" /></td></tr>@endforeach
        </tbody></table></div>
    @elseif($tab==='pull_requests')
        <div class="card table-wrap"><table><thead><tr><th>#</th><th>Title</th><th>CI</th><th>Review</th><th>Status</th></tr></thead><tbody>
        @foreach($project->pullRequests as $pr)
            <tr><td>{{ $pr->number }}</td><td>{{ $pr->title }}</td><td><x-status-badge :status="$pr->ci_status" /></td><td><x-status-badge :status="$pr->review_status" /></td><td><x-status-badge :status="$pr->status" /></td></tr>
        @endforeach
        </tbody></table></div>
    @elseif($tab==='deployments')
        <div class="card table-wrap"><table><thead><tr><th>Env</th><th>Version</th><th>Status</th></tr></thead><tbody>
        @foreach($project->deployments as $d)<tr><td>{{ $d->environment->label() }}</td><td>{{ $d->version }}</td><td><x-status-badge :status="$d->status" /></td></tr>@endforeach
        </tbody></table></div>
    @else
        @foreach($project->incidents as $inc)
            <a href="{{ route('incidents.show',$inc) }}" class="card p-4 block mb-2">{{ $inc->title }} · <x-status-badge :status="$inc->status" /></a>
        @endforeach
    @endif
</div>
