<nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 border-t grid grid-cols-5 text-[11px]" style="background: var(--surface); border-color: var(--border);">
    @foreach ([
        ['dashboard', 'Home', 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['objectives.index', 'Objectives', 'M4 6h16M4 12h10M4 18h7'],
        ['jobs.index', 'Jobs', 'M4 7h16v10H4z'],
        ['approvals.index', 'Approvals', 'M9 12l2 2 4-4'],
        ['settings.index', 'More', 'M5 12h.01M12 12h.01M19 12h.01'],
    ] as [$route, $label, $d])
        <a href="{{ route($route) }}" class="flex flex-col items-center py-2 {{ request()->routeIs($route) ? 'font-semibold' : '' }}" style="color: {{ request()->routeIs($route) ? 'var(--accent)' : 'var(--muted)' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $d }}"/></svg>
            {{ $label }}
        </a>
    @endforeach
</nav>
