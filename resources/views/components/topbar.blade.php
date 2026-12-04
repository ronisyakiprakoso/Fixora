<header class="sticky top-0 z-20 border-b border-border bg-bg">
    <div class="flex min-h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button
                id="sidebar-toggle"
                class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-strong bg-surface text-text-2 hover:bg-sunken lg:hidden"
                type="button"
                aria-label="Buka navigasi"
                aria-expanded="false"
            >
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
            <div class="min-w-0">
                <h1 class="truncate font-heading text-xl font-semibold text-text">@yield('title', 'Dasbor')</h1>
                <p class="hidden text-xs text-text-3 sm:block">@yield('page-description', 'Manajemen fasilitas & perawatan')</p>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            @yield('header-action')
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-md p-1.5 text-left transition hover:bg-sunken sm:gap-3 sm:px-2">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft text-sm font-semibold text-primary-ink">
                    {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->take(2)->implode('') }}
                </span>
                <span class="hidden max-w-48 sm:block">
                    <span class="block truncate text-sm font-semibold text-text">{{ auth()->user()->name }}</span>
                    <span class="block truncate text-xs text-text-3">{{ auth()->user()->email }}</span>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-quiet" aria-label="Keluar">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>
