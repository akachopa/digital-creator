<div>
    <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
        <div>
            <div class="text-xs" style="color:var(--muted)">Objective</div>
            <h1 class="text-2xl font-semibold">{{ $objective->title }}</h1>
            <div class="flex flex-wrap items-center gap-2 mt-2">
                <x-status-badge :status="$objective->status" />
                <x-status-badge :status="$objective->priority" />
                <span class="text-sm" style="color:var(--muted)">Target {{ optional($objective->target_date)->format('d M Y') }}</span>
            </div>
        </div>
        <div class="flex gap-2">
            @if($objective->status->value === 'DRAFT')
                <button class="btn btn-primary" wire:click="start">Start</button>
            @endif
            @if(!in_array($objective->status->value, ['COMPLETED','CANCELLED','ARCHIVED']))
                <button class="btn btn-danger" wire:click="cancel">Cancel</button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <div class="card p-4"><div class="text-xs" style="color:var(--muted)">Progress</div><div class="text-2xl font-semibold">{{ $objective->progress }}%</div></div>
        <div class="card p-4"><div class="text-xs" style="color:var(--muted)">Autonomy</div><div class="text-2xl font-semibold">{{ $autonomy }}%</div></div>
        <div class="card p-4"><div class="text-xs" style="color:var(--muted)">Jobs</div><div class="text-2xl font-semibold">{{ $successCount }}/{{ $jobs->count() }}</div></div>
        <div class="card p-4"><div class="text-xs" style="color:var(--muted)">Project</div><div class="font-semibold">{{ $objective->project?->name }}</div></div>
    </div>

    <div class="flex gap-2 overflow-x-auto mb-4 text-sm">
        @foreach(['overview'=>'Overview','workflow'=>'Workflow','jobs'=>'Jobs','artifacts'=>'Artifacts','development'=>'Development','deployments'=>'Deployments','incidents'=>'Incidents','activity'=>'Activity','metrics'=>'Metrics'] as $key=>$label)
            <button class="btn {{ $tab===$key ? 'btn-primary' : 'btn-ghost' }}" wire:click="$set('tab', '{{ $key }}')">{{ $label }}</button>
        @endforeach
    </div>

    @if($tab==='overview')
        <div class="grid md:grid-cols-2 gap-4">
            <div class="card p-4">
                <div class="font-semibold mb-2">Goal</div>
                <p class="text-sm" style="color:var(--muted)">{{ $objective->goal }}</p>
                <div class="font-semibold mt-4 mb-2">Success criteria</div>
                <ul class="text-sm list-disc pl-5" style="color:var(--muted)">
                    @foreach($objective->success_criteria ?? [] as $c)<li>{{ is_array($c) ? json_encode($c) : $c }}</li>@endforeach
                </ul>
            </div>
            <div class="card p-4">
                <div class="font-semibold mb-2">Constraints</div>
                <ul class="text-sm list-disc pl-5" style="color:var(--muted)">
                    @foreach($objective->constraints ?? [] as $c)<li>{{ is_array($c) ? json_encode($c) : $c }}</li>@endforeach
                </ul>
            </div>
        </div>
    @elseif($tab==='workflow')
        <div class="card p-5">
            @foreach($jobs->whereNotNull('workflow_step_id') as $job)
                <div class="flex items-start gap-3 mb-4">
                    <div class="mt-1 w-3 h-3 rounded-full" style="background: {{ $job->status->color()==='success' ? 'var(--success)' : ($job->status->color()==='danger' ? 'var(--danger)' : ($job->status->color()==='info' ? 'var(--info)' : 'var(--muted)')) }}"></div>
                    <div>
                        <div class="font-medium">{{ $job->title }}</div>
                        <div class="text-xs" style="color:var(--muted)">{{ $job->status->label() }} · {{ $job->resource?->name }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($tab==='jobs')
        <div class="card table-wrap">
            <table>
                <thead><tr><th>Job</th><th>Type</th><th>Status</th><th>Resource</th><th>Confidence</th></tr></thead>
                <tbody>
                @foreach($jobs as $job)
                    <tr>
                        <td><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></td>
                        <td>{{ $job->type->label() }}</td>
                        <td><x-status-badge :status="$job->status" /></td>
                        <td>{{ $job->resource?->name }}</td>
                        <td>{{ $job->confidence ? number_format($job->confidence*100,0).'%' : '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @elseif($tab==='artifacts')
        <div class="grid md:grid-cols-2 gap-3">
            @foreach($objective->artifacts as $art)
                <a href="{{ route('artifacts.show', $art) }}" class="card p-4">
                    <div class="text-xs" style="color:var(--muted)">{{ $art->type->label() }} · v{{ $art->version }}</div>
                    <div class="font-medium">{{ $art->name }}</div>
                </a>
            @endforeach
        </div>
    @elseif($tab==='development')
        @php $project = $objective->project; @endphp
        <div class="card p-4">
            <div class="mb-3">Repo: {{ $project?->repository?->fullName() ?? 'Belum ada' }}</div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Issue</th><th>Status</th><th>Branch</th></tr></thead>
                    <tbody>
                    @foreach($project?->issues ?? [] as $issue)
                        <tr>
                            <td>{{ $issue->number }}</td>
                            <td>{{ $issue->title }}</td>
                            <td><x-status-badge :status="$issue->status" /></td>
                            <td class="font-mono text-xs">{{ $issue->branch }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($tab==='deployments')
        <div class="card table-wrap">
            <table>
                <thead><tr><th>Env</th><th>Version</th><th>Commit</th><th>Status</th></tr></thead>
                <tbody>
                @foreach($objective->project?->deployments ?? [] as $d)
                    <tr>
                        <td>{{ $d->environment->label() }}</td>
                        <td>{{ $d->version }}</td>
                        <td class="font-mono text-xs">{{ $d->commit_sha }}</td>
                        <td><x-status-badge :status="$d->status" /></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @elseif($tab==='incidents')
        @foreach($objective->project?->incidents ?? [] as $inc)
            <a href="{{ route('incidents.show', $inc) }}" class="card p-4 block mb-2">
                <div class="font-medium">{{ $inc->title }}</div>
                <x-status-badge :status="$inc->severity" /> <x-status-badge :status="$inc->status" />
            </a>
        @endforeach
    @elseif($tab==='activity')
        @foreach($objective->activities()->latest('occurred_at')->limit(40)->get() as $act)
            <div class="py-2 border-b text-sm" style="border-color:var(--border)">
                <div>{{ $act->title }}</div>
                <div class="text-xs" style="color:var(--muted)">{{ optional($act->occurred_at)->format('d M H:i') }}</div>
            </div>
        @endforeach
    @else
        <div class="card p-4 text-sm" style="color:var(--muted)">Metrics dihitung dari job, autonomy, dan cycle time objective ini. Lihat halaman Metrics untuk agregat perusahaan.</div>
    @endif
</div>
