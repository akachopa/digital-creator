<div>
    <h1 class="text-xl font-semibold mb-4">Metrics & Benchmark</h1>
    <div class="grid md:grid-cols-3 gap-3 mb-5">
        @foreach(['task_success_rate'=>'Task Success','autonomous_completion'=>'Autonomy','first_pass_success'=>'First Pass','human_intervention_rate'=>'Human Intervention','rework_rate'=>'Rework','deployment_success'=>'Deployment Success'] as $key=>$label)
            <div class="card p-4">
                <div class="text-xs" style="color:var(--muted)">{{ $label }}</div>
                <div class="text-2xl font-semibold">{{ $kpis[$key] ?? 0 }}%</div>
                @if(isset($targets[$key]))
                    <div class="text-xs mt-1" style="color:var(--muted)">Target {{ $targets[$key] }}%</div>
                @endif
            </div>
        @endforeach
        <div class="card p-4">
            <div class="text-xs" style="color:var(--muted)">MTTR</div>
            <div class="text-2xl font-semibold">{{ $kpis['mttr_minutes'] ?? 0 }}m</div>
        </div>
        <div class="card p-4">
            <div class="text-xs" style="color:var(--muted)">Unauthorized production</div>
            <div class="text-2xl font-semibold">{{ $kpis['unauthorized_production'] ?? 0 }}</div>
        </div>
    </div>
    <div class="card p-4">
        <div class="font-semibold mb-3">Provider benchmark</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Provider</th><th>Jobs</th><th>Success</th><th>Failure</th><th>Avg</th><th>Status</th></tr></thead>
                <tbody>
                @foreach($providers as $p)
                    <tr>
                        <td>{{ $p['name'] }}</td>
                        <td>{{ $p['jobs'] }}</td>
                        <td>{{ $p['success_rate'] }}%</td>
                        <td>{{ $p['failure_rate'] }}%</td>
                        <td>{{ round($p['average_duration_ms']/1000) }}s</td>
                        <td>{{ $p['status'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
