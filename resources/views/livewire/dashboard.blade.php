<div wire:poll.15s>
    <div class="flex items-end justify-between mb-5">
        <div>
            <h1 class="text-xl font-semibold">Command center</h1>
            <p class="text-sm" style="color:var(--muted)">Objective → outcome, human by exception.</p>
        </div>
        <a href="{{ route('objectives.create') }}" class="btn btn-primary">New Objective</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3 mb-6">
        @foreach([
            ['Active Objectives', $counts['objectives'], 'objectives.index'],
            ['Projects', $counts['projects'], 'projects.index'],
            ['Running Jobs', $counts['running'], 'jobs.index'],
            ['Failed Jobs', $counts['failed'], 'jobs.index'],
            ['Waiting Approval', $counts['approvals'], 'approvals.index'],
            ['Incidents', $counts['incidents'], 'incidents.index'],
            ['AI Ready', $counts['ready'], 'resources.index'],
            ['Autonomy', ($kpis['autonomous_completion'] ?? 0).'%', 'metrics.index'],
            ['Task Success', ($kpis['task_success_rate'] ?? 0).'%', 'metrics.index'],
        ] as [$label, $value, $route])
            <a href="{{ route($route) }}" class="card p-4">
                <div class="text-xs" style="color:var(--muted)">{{ $label }}</div>
                <div class="text-2xl font-semibold mt-1">{{ $value }}</div>
            </a>
        @endforeach
    </div>

    <div class="grid xl:grid-cols-3 gap-4">
        <div class="xl:col-span-2 space-y-4">
            <div class="card p-4">
                <div class="font-semibold mb-3">Current objectives</div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Objective</th><th>Progress</th><th>Status</th><th>Target</th></tr></thead>
                        <tbody>
                        @foreach($objectives as $o)
                            <tr>
                                <td><a class="font-medium" href="{{ route('objectives.show', $o) }}">{{ $o->title }}</a><div class="text-xs" style="color:var(--muted)">{{ $o->project?->name }}</div></td>
                                <td>
                                    <div class="h-1.5 rounded-full" style="background:var(--surface-2)"><div class="h-1.5 rounded-full" style="width: {{ $o->progress }}%; background:var(--accent)"></div></div>
                                    <div class="text-xs mt-1">{{ $o->progress }}%</div>
                                </td>
                                <td><x-status-badge :status="$o->status" /></td>
                                <td class="text-xs">{{ optional($o->target_date)->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card p-4">
                <div class="font-semibold mb-3">Running activity</div>
                @forelse($runningJobs as $job)
                    <a href="{{ route('jobs.show', $job) }}" class="flex items-center justify-between py-2 border-b" style="border-color:var(--border)">
                        <div>
                            <div class="text-sm font-medium">{{ $job->title }}</div>
                            <div class="text-xs" style="color:var(--muted)">{{ $job->resource?->name ?? 'Unassigned' }} · {{ $job->type->label() }}</div>
                        </div>
                        <x-status-badge :status="$job->status" />
                    </a>
                @empty
                    <p class="text-sm" style="color:var(--muted)">Tidak ada job berjalan.</p>
                @endforelse
            </div>
        </div>
        <div class="space-y-4">
            <div class="card p-4">
                <div class="font-semibold mb-3">Waiting approval</div>
                @forelse($approvals as $a)
                    <a href="{{ route('approvals.show', $a) }}" class="block py-2 text-sm">
                        <div class="font-medium">{{ $a->type->label() }}</div>
                        <div class="text-xs" style="color:var(--muted)">{{ $a->project?->name }} · {{ $a->risk_level->label() }}</div>
                    </a>
                @empty
                    <p class="text-sm" style="color:var(--muted)">Tidak ada approval pending.</p>
                @endforelse
            </div>
            <div class="card p-4">
                <div class="font-semibold mb-3">System health</div>
                @foreach($resources as $r)
                    <div class="flex items-center justify-between py-1.5 text-sm">
                        <span>{{ $r->name }}</span>
                        <x-status-badge :status="$r->status" />
                    </div>
                @endforeach
            </div>
            <div class="card p-4">
                <div class="font-semibold mb-3">Timeline</div>
                @foreach($activity as $act)
                    <div class="text-sm py-1.5">
                        <div>{{ $act->title }}</div>
                        <div class="text-[11px]" style="color:var(--muted)">{{ optional($act->occurred_at)->format('H:i') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
