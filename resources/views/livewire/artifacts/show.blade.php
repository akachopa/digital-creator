<div>
    <div class="flex justify-between mb-4">
        <div>
            <div class="text-xs" style="color:var(--muted)">{{ $artifact->type->label() }} · v{{ $artifact->version }}</div>
            <h1 class="text-xl font-semibold">{{ $artifact->name }}</h1>
        </div>
        <div class="flex gap-2">
            @foreach($versions as $v)
                <a class="btn {{ $v->id===$artifact->id ? 'btn-primary' : 'btn-ghost' }}" href="{{ route('artifacts.show',$v) }}">v{{ $v->version }}</a>
            @endforeach
        </div>
    </div>
    <div class="card p-5">
        @if($html)
            <div class="prose-os">{!! $html !!}</div>
        @else
            <pre class="text-xs overflow-auto">{{ $artifact->content }}</pre>
        @endif
    </div>
</div>
