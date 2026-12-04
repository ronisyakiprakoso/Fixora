@php
    $role = auth()->user()?->role?->slug;
    $isAdmin = $role === 'admin';
    $isManager = in_array($role, ['admin', 'facility-manager'], true);
    $navigation = [
        ['route' => 'dashboard', 'label' => 'Dasbor', 'icon' => 'layout-dashboard'],
    ];
    if ($role !== 'technician') {
        $navigation[] = ['route' => 'maintenance-requests.index', 'label' => 'Permintaan Perbaikan', 'icon' => 'clipboard-list'];
    }
    $management = [
        ['route' => 'buildings.index', 'label' => 'Gedung', 'icon' => 'building-2'],
        ['route' => 'assets.index', 'label' => 'Aset', 'icon' => 'package'],
        ['route' => 'locations.index', 'label' => 'Lokasi', 'icon' => 'map-pin'],
        ['route' => 'technicians.index', 'label' => 'Teknisi', 'icon' => 'wrench'],
        ['route' => 'work-orders.index', 'label' => 'Work Order', 'icon' => 'list-checks'],
        ['route' => 'spare-parts.index', 'label' => 'Suku Cadang', 'icon' => 'boxes'],
    ];
@endphp

<aside
    id="app-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-[var(--sidebar-width)] -translate-x-full flex-col border-r border-border bg-sunken transition-transform duration-200 lg:translate-x-0"
>
    <a
        href="{{ route('dashboard') }}"
        aria-label="FIXORA - kembali ke dashboard"
        class="group flex h-16 items-center gap-3 border-b border-border px-5 transition hover:bg-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary"
    >
        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-text text-white">
            <i data-lucide="wrench" class="h-[18px] w-[18px]" aria-hidden="true"></i>
        </span>
        <span>
            <span class="block font-heading text-base font-semibold tracking-wide text-text">FIXORA</span>
            <span class="block text-xs text-text-3">Manajemen fasilitas &amp; perawatan</span>
        </span>
    </a>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-6" aria-label="Navigasi utama">
        <div>
            <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-[0.06em] text-text-3">Workspace</p>
            @foreach ($navigation as $item)
                @php
                    $active = request()->routeIs($item['route']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'mb-1 flex min-h-10 items-center gap-3 rounded-md border-l-[3px] px-3 py-2 text-sm font-medium transition',
                        'border-primary bg-primary-soft text-primary-ink' => $active,
                        'border-transparent text-text-2 hover:bg-surface hover:text-text' => ! $active,
                    ])
                >
                    <i data-lucide="{{ $item['icon'] }}" class="h-[18px] w-[18px]" aria-hidden="true"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($isManager || $role === 'technician')
            <div>
                <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-[0.06em] text-text-3">Manajemen</p>
                @foreach ($management as $item)
                    @if ($isManager || in_array($item['route'], ['work-orders.index'], true))
                        @php
                            $active = request()->routeIs(str_replace('.index', '.*', $item['route']));
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'mb-1 flex min-h-10 items-center gap-3 rounded-md border-l-[3px] px-3 py-2 text-sm font-medium transition',
                                'border-primary bg-primary-soft text-primary-ink' => $active,
                                'border-transparent text-text-2 hover:bg-surface hover:text-text' => ! $active,
                            ])
                        >
                            <i data-lucide="{{ $item['icon'] }}" class="h-[18px] w-[18px]" aria-hidden="true"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        @if ($isAdmin)
            <div>
                <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-[0.06em] text-text-3">Administrasi</p>
                <a
                    href="{{ route('user-roles.index') }}"
                    @class([
                        'mb-1 flex min-h-10 items-center gap-3 rounded-md border-l-[3px] px-3 py-2 text-sm font-medium transition',
                        'border-primary bg-primary-soft text-primary-ink' => request()->routeIs('user-roles.*'),
                        'border-transparent text-text-2 hover:bg-surface hover:text-text' => ! request()->routeIs('user-roles.*'),
                    ])
                >
                    <i data-lucide="users-round" class="h-[18px] w-[18px]" aria-hidden="true"></i>
                    <span>Pengguna &amp; Role</span>
                </a>
            </div>
        @endif
    </nav>

    <div class="border-t border-border px-5 py-4">
        <p class="text-xs font-medium text-text-2">FIXORA</p>
        <p class="mt-1 text-xs text-text-3">Manajemen fasilitas &amp; perawatan</p>
    </div>
</aside>
