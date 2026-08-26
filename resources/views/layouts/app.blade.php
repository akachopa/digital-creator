<!DOCTYPE html>
<html lang="id" x-data="{
    dark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
    sidebar: false,
    searchOpen: false
}" x-init="$watch('dark', v => { localStorage.setItem('theme', v ? 'dark' : 'light'); document.documentElement.classList.toggle('dark', v) })" :class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700|ibm-plex-mono:400,500" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen antialiased" style="background: var(--bg); color: var(--text);">
    <div class="min-h-screen lg:grid lg:grid-cols-[240px_1fr]">
        <aside class="hidden lg:flex flex-col sticky top-0 h-screen border-r" style="background: var(--sidebar); color: var(--sidebar-text); border-color: #1b2535;">
            @include('partials.sidebar')
        </aside>

        <div class="min-h-screen flex flex-col pb-16 lg:pb-0">
            <header class="sticky top-0 z-30 flex items-center gap-3 px-4 py-3 border-b" style="background: var(--surface); border-color: var(--border);">
                <button class="lg:hidden icon-btn" @click="sidebar = true" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="flex-1">
                    <livewire:components.global-search />
                </div>
                <button class="icon-btn" @click="dark = !dark" title="Theme">
                    <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                    <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36 6.36l-1.42-1.42M7.05 7.05L5.64 5.64m12.72 0l-1.41 1.41M7.05 16.95l-1.41 1.41M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-sm">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" style="background: color-mix(in srgb, var(--accent) 20%, transparent); color: var(--accent);">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="leading-tight">
                        <div class="font-medium">{{ auth()->user()->name }}</div>
                        <div class="text-[11px]" style="color: var(--muted);">{{ auth()->user()->role->label() }}</div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <div x-show="sidebar" class="lg:hidden fixed inset-0 z-40" style="display:none;">
        <div class="absolute inset-0 bg-black/50" @click="sidebar=false"></div>
        <aside class="absolute inset-y-0 left-0 w-64 p-0" style="background: var(--sidebar); color: var(--sidebar-text);">
            @include('partials.sidebar')
        </aside>
    </div>

    @include('partials.mobile-nav')
    @livewireScripts
</body>
</html>
