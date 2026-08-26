<div class="h-full flex flex-col px-4 py-5">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-2 mb-6">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold" style="background: #14b8a6; color: #042f2e;">OS</div>
        <div>
            <div class="text-sm font-semibold text-white">AI Company OS</div>
            <div class="text-[11px] opacity-60">Digital Product Factory</div>
        </div>
    </a>
    <nav class="flex-1 space-y-1 text-sm">
        @php
            $items = [
                ['dashboard', 'Dashboard', 'M3 12l9-9 9 9M5 10v10h14V10'],
                ['objectives.index', 'Objectives', 'M4 6h16M4 12h10M4 18h7'],
                ['projects.index', 'Projects', 'M3 7h8v10H3zM13 7h8v4h-8zM13 13h8v4h-8z'],
                ['jobs.index', 'Jobs', 'M4 7h16v10H4zM8 7V5h8v2'],
                ['approvals.index', 'Approvals', 'M9 12l2 2 4-4M5 7h14v12H5z'],
                ['resources.index', 'Resources', 'M12 3v18M5 8h14M5 16h14'],
                ['incidents.index', 'Incidents', 'M12 9v4m0 4h.01M10.3 4h3.4L20 19H4L10.3 4z'],
                ['activity.index', 'Activity', 'M12 8v4l3 2M12 22a10 10 0 110-20 10 10 0 010 20z'],
                ['metrics.index', 'Metrics', 'M4 19V5m0 14h16M8 15v4m4-8v8m4-5v5'],
                ['settings.index', 'Settings', 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9c.3.6.9 1 1.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z'],
            ];
        @endphp
        @foreach ($items as [$route, $label, $d])
            <a href="{{ route($route) }}" @click="sidebar=false" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs(str_replace('.index','', $route).'*') || request()->routeIs($route) ? 'bg-white/10 text-white' : 'hover:bg-white/5' }}">
                <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $d }}"/></svg>
                {{ $label }}
            </a>
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="px-2 pt-4">
        @csrf
        <button class="text-xs opacity-70 hover:opacity-100">Keluar</button>
    </form>
</div>
