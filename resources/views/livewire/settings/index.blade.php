<div>
    <h1 class="text-xl font-semibold mb-4">Settings</h1>
    <div class="flex gap-2 overflow-x-auto mb-4 text-sm">
        @foreach(['general','resources','github','cursor','hostinger','infrastructure','workflow','policies','prompts','notifications','security'] as $s)
            <a class="btn {{ $section===$s ? 'btn-primary' : 'btn-ghost' }}" href="{{ route('settings.index',$s) }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>

    @if($section==='general')
        <div class="card p-5 max-w-xl space-y-2 text-sm">
            <div>Company<br><b>{{ $company->name }}</b></div>
            <div>Timezone<br><b>{{ $company->timezone }}</b></div>
            <div>Status<br><x-status-badge :status="$company->status" /></div>
        </div>
    @elseif($section==='resources')
        @foreach($resources as $r)
            <div class="card p-4 mb-2 flex justify-between"><span>{{ $r->name }}</span><x-status-badge :status="$r->status" /></div>
        @endforeach
    @elseif($section==='policies')
        <div class="card table-wrap"><table><thead><tr><th>Policy</th><th>Effect</th><th>Priority</th></tr></thead><tbody>
        @foreach($policies as $p)<tr><td>{{ $p->name }}<div class="text-xs" style="color:var(--muted)">{{ $p->description }}</div></td><td><x-status-badge :status="$p->effect" /></td><td>{{ $p->priority }}</td></tr>@endforeach
        </tbody></table></div>
    @elseif($section==='prompts')
        @foreach($prompts as $p)
            <div class="card p-4 mb-2"><b>{{ $p->name }}</b> · v{{ $p->current_version }} · {{ $p->status->label() }}</div>
        @endforeach
    @elseif($section==='workflow')
        @foreach($workflows as $w)
            <div class="card p-4 mb-3">
                <div class="font-semibold">{{ $w->name }} <span class="text-xs">v{{ $w->version }}</span></div>
                <ol class="mt-2 text-sm list-decimal pl-5" style="color:var(--muted)">
                    @foreach($w->steps as $step)<li>{{ $step->name }}</li>@endforeach
                </ol>
            </div>
        @endforeach
    @elseif($section==='security')
        <div class="card p-4 text-sm">Horizon hanya untuk admin. Production selalu butuh approval. Credential dienkripsi. Destructive action selalu DENY.</div>
        <div class="card p-4 mt-3">
            <div class="font-semibold mb-2">Credentials (masked)</div>
            @foreach($credentials as $c)
                <div class="text-sm py-1">{{ $c->name }} · {{ $c->kind->label() }} · {{ $c->status }}</div>
            @endforeach
        </div>
    @else
        <div class="card p-5 text-sm" style="color:var(--muted)">
            Konfigurasi {{ $section }} memakai environment variables:
            <pre class="mt-3 text-xs">GITHUB_APP_ID, GITHUB_WEBHOOK_SECRET, CURSOR_API_KEY, HOSTINGER_API_TOKEN, CLAUDE_BIN, CODEX_BIN, ANTIGRAVITY_BIN</pre>
            Jangan simpan password subscription AI di database.
        </div>
    @endif
</div>
