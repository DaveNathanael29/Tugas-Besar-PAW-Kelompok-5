<header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button type="button" data-sidebar-toggle class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 lg:hidden" aria-label="Buka menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
        </button>

        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-slate-900">@yield('title', 'Dashboard')</p>
            <p class="hidden text-xs text-slate-500 sm:block">{{ now()->format('d/m/Y') }}</p>
        </div>

        <div class="ml-auto flex items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 sm:inline-flex">
                Lihat Katalog
            </a>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-2 py-1 transition hover:bg-slate-100" title="Profil Saya">
                <div class="hidden text-right sm:block">
                    <p class="max-w-[180px] truncate text-xs font-semibold text-slate-900">{{ auth()->user()?->name }}</p>
                    <p class="text-[11px] text-slate-500">{{ ucfirst(auth()->user()?->role ?? '-') }}</p>
                </div>

                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                </span>
            </a>
        </div>
    </div>
</header>
