@extends('layouts.app')

@section('title', 'Dasbor')
@section('page-description', 'Ringkasan operasional · '.now()->locale('id')->translatedFormat('l, d F Y'))

@section('content')
    <section class="relative isolate mb-6 overflow-hidden rounded-2xl bg-gradient-to-br from-[#172a35] via-[#203844] to-[#26334a] px-6 py-7 text-white shadow-[0_20px_60px_-24px_rgba(15,23,42,0.5)] sm:px-8 sm:py-9 lg:px-10" aria-labelledby="dashboard-welcome-title">
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-36 h-96 w-96 rounded-full border-[36px] border-white/[0.04]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 right-40 h-80 w-80 rounded-full border border-emerald-200/[0.08]"></div>

        <div class="relative flex flex-col justify-between gap-8 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.07] px-3 py-1.5 text-xs font-semibold tracking-wide text-white/75">
                    <i data-lucide="calendar-clock" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <h2 id="dashboard-welcome-title" class="mt-4 font-heading text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                    {{ $isTechnician ? 'Fokus pekerjaan Anda.' : ($isEmployee ? 'Laporkan masalah, pantau progres.' : 'Semua fasilitas, satu kendali.') }}
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-6 text-white/70 sm:text-base">
                    @if ($isTechnician)
                        Lihat Work Order yang ditugaskan kepada Anda, pantau jadwal, dan catat progres pekerjaan.
                    @elseif ($isEmployee)
                        Ajukan perbaikan fasilitas dan pantau perkembangan setiap laporan yang Anda kirim.
                    @else
                        Pantau permintaan perbaikan, kondisi aset, dan pekerjaan pemeliharaan dari satu tempat.
                    @endif
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($isTechnician)
                        <a href="{{ route('work-orders.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#ea6b3b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#f07b4f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            <i data-lucide="wrench" class="h-4 w-4" aria-hidden="true"></i>
                            Work Order saya
                        </a>
                    @elseif ($isEmployee)
                        <a href="{{ route('maintenance-requests.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#ea6b3b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#f07b4f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                            Buat laporan
                        </a>
                        <a href="{{ route('maintenance-requests.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-white/20 bg-white/[0.06] px-4 py-2.5 text-sm font-semibold text-white/90 transition hover:bg-white/[0.12] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            Permintaan saya
                            <span aria-hidden="true">→</span>
                        </a>
                    @else
                        <a href="{{ route('maintenance-requests.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#ea6b3b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#f07b4f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            <i data-lucide="clipboard-list" class="h-4 w-4" aria-hidden="true"></i>
                            Tinjau permintaan
                        </a>
                        <a href="{{ route('work-orders.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-white/20 bg-white/[0.06] px-4 py-2.5 text-sm font-semibold text-white/90 transition hover:bg-white/[0.12] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            Work Order
                            <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="relative hidden w-64 shrink-0 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.06] p-5 backdrop-blur-sm sm:block lg:mr-2">
                <div aria-hidden="true" class="absolute -right-8 -top-10 h-32 w-32 rounded-full border-[18px] border-emerald-200/[0.08]"></div>
                <p class="relative text-xs font-semibold uppercase tracking-[0.14em] text-white/55">{{ $isTechnician ? 'Area teknisi' : ($isEmployee ? 'Area employee' : 'Pusat kendali') }}</p>
                <div class="relative mt-5 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-300/15 text-emerald-200">
                        <i data-lucide="{{ $isTechnician ? 'wrench' : ($isEmployee ? 'clipboard-list' : 'building-2') }}" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="font-heading text-base font-semibold text-white">{{ $isTechnician ? 'Work Order' : ($isEmployee ? 'Permintaan saya' : 'FIXORA') }}</p>
                        <p class="mt-0.5 text-xs text-white/60">{{ $isTechnician ? 'Tugas yang ditugaskan' : ($isEmployee ? 'Status laporan perbaikan' : 'Manajemen fasilitas') }}</p>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-xs text-white/65">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    {{ $isTechnician ? 'Daftar tugas sesuai penugasan Anda' : ($isEmployee ? 'Pantau progres laporan Anda' : 'Satu ruang untuk operasional harian') }}
                </div>
            </div>
        </div>
    </section>

    @unless ($isEmployee)
    <section class="surface-panel overflow-hidden rounded-xl" aria-labelledby="attention-title">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-warning-bg text-warning">
                    <i data-lucide="clipboard-clock" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 id="attention-title" class="font-heading text-lg font-semibold text-text">{{ $isTechnician ? 'Perlu ditangani' : 'Perlu perhatian' }}</h2>
                    <p class="mt-1 text-sm text-text-2">
                        {{ $isTechnician ? 'Work Order atau jadwal Anda yang perlu ditindaklanjuti.' : 'Hal yang perlu ditinjau atau segera ditindaklanjuti.' }}
                    </p>
                </div>
            </div>
            <a href="{{ $isTechnician ? route('work-orders.index') : route('maintenance-requests.index') }}" class="btn-quiet">
                {{ $isTechnician ? 'Lihat Work Order' : 'Lihat semua' }} <span aria-hidden="true">→</span>
            </a>
        </div>

        @if ($attentionItems->isNotEmpty())
            <ul class="divide-y divide-border">
                @foreach ($attentionItems as $item)
                    <li class="flex flex-col gap-3 px-5 py-4 transition-colors hover:bg-sunken/60 sm:flex-row sm:items-center sm:px-6">
                        <x-status-badge :status="$item['badge']" :type="$item['badge_type']" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-text">{{ $item['title'] }}</p>
                            <p class="mt-0.5 truncate text-sm text-text-2">{{ $item['context'] ?: 'Informasi aset tidak tersedia' }}</p>
                        </div>
                        <p class="text-xs text-text-3 sm:w-32 sm:text-right">{{ $item['date'] }}</p>
                        <a href="{{ $item['url'] }}" class="btn-secondary w-full sm:w-auto">
                            {{ $item['action'] }} <span aria-hidden="true">→</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="flex flex-col items-start gap-3 px-5 py-6 sm:flex-row sm:items-center sm:px-6">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-success-bg text-success">
                    <i data-lucide="circle-check" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-text">Tidak ada yang menunggu.</p>
                    <p class="mt-0.5 text-sm text-text-2">Semua permintaan yang perlu ditangani sudah ditinjau.</p>
                </div>
                @if ($isManager || $role === 'technician')
                    <a href="{{ route('work-orders.index') }}" class="btn-quiet">Lihat Work Order <span aria-hidden="true">→</span></a>
                @else
                    <a href="{{ route('maintenance-requests.index') }}" class="btn-quiet">Lihat permintaan <span aria-hidden="true">→</span></a>
                @endif
            </div>
        @endif
    </section>
    @endunless

    <section class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan operasional">
        @foreach ($stats as $stat)
            @php
                $statTheme = match ($stat['icon']) {
                    'clipboard-clock' => [
                        'card' => 'border-amber-200 bg-amber-50',
                        'icon' => 'bg-amber-100 text-amber-700',
                        'label' => 'text-amber-950/75',
                        'value' => 'text-amber-950',
                        'hint' => 'text-amber-900/65',
                        'action' => 'text-amber-800',
                    ],
                    'wrench' => [
                        'card' => 'border-blue-200 bg-blue-50',
                        'icon' => 'bg-blue-100 text-blue-700',
                        'label' => 'text-blue-950/75',
                        'value' => 'text-blue-950',
                        'hint' => 'text-blue-900/65',
                        'action' => 'text-blue-800',
                    ],
                    'circle-check' => [
                        'card' => 'border-emerald-200 bg-emerald-50',
                        'icon' => 'bg-emerald-100 text-emerald-700',
                        'label' => 'text-emerald-950/75',
                        'value' => 'text-emerald-950',
                        'hint' => 'text-emerald-900/65',
                        'action' => 'text-emerald-800',
                    ],
                    'clipboard-list' => [
                        'card' => 'border-violet-200 bg-violet-50',
                        'icon' => 'bg-violet-100 text-violet-700',
                        'label' => 'text-violet-950/75',
                        'value' => 'text-violet-950',
                        'hint' => 'text-violet-900/65',
                        'action' => 'text-violet-800',
                    ],
                    default => [
                        'card' => 'border-[#243c49] bg-[#203844]',
                        'icon' => 'bg-white/10 text-emerald-200',
                        'label' => 'text-white/75',
                        'value' => 'text-white',
                        'hint' => 'text-white/60',
                        'action' => 'text-white',
                    ],
                };
            @endphp
            @if (! empty($stat['url']))
                <a href="{{ $stat['url'] }}" class="group block rounded-xl border p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-md {{ $statTheme['card'] }}">
            @else
                <article class="rounded-xl border p-5 {{ $statTheme['card'] }}">
            @endif
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium {{ $statTheme['label'] }}">{{ $stat['label'] }}</p>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $statTheme['icon'] }}">
                        <i data-lucide="{{ $stat['icon'] }}" class="h-[18px] w-[18px]" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="font-data mt-4 text-4xl leading-none tracking-tight {{ $statTheme['value'] }}">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                <div class="mt-3 flex min-h-5 items-center justify-between gap-2">
                    <p class="text-xs leading-5 {{ $statTheme['hint'] }}">{{ $stat['hint'] }}</p>
                    @if (isset($stat['action']))
                        <span class="shrink-0 text-xs font-semibold {{ $statTheme['action'] }} transition sm:opacity-0 sm:group-hover:opacity-100">{{ $stat['action'] }} <span aria-hidden="true">→</span></span>
                    @endif
                </div>
            @if (! empty($stat['url']))
                </a>
            @else
                </article>
            @endif
        @endforeach
    </section>

    @if ($isTechnician)
        <section class="surface-panel mt-6 overflow-hidden rounded-xl" aria-labelledby="technician-work-orders-title">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-info-bg text-info">
                        <i data-lucide="wrench" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 id="technician-work-orders-title" class="font-heading text-lg font-semibold text-text">Work Order saya</h2>
                        <p class="mt-1 text-sm text-text-2">Pekerjaan yang ditugaskan kepada Anda.</p>
                    </div>
                </div>
                <a href="{{ route('work-orders.index') }}" class="btn-quiet">Lihat semua <span aria-hidden="true">→</span></a>
            </div>

            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pekerjaan / aset</th>
                            <th>Lokasi</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($recentWorkOrders as $workOrder)
                            <tr class="transition-colors hover:bg-sunken">
                                <td>
                                    <a href="{{ route('work-orders.show', $workOrder) }}" class="font-data text-xs font-medium text-primary-ink hover:underline">{{ $workOrder->work_order_code }}</a>
                                    <span class="mt-1 block font-data text-xs text-text-3">{{ $workOrder->created_at?->locale('id')->translatedFormat('d M Y') }}</span>
                                </td>
                                <td>
                                    <span class="block font-medium text-text">{{ $workOrder->title }}</span>
                                    <span class="mt-1 block text-xs text-text-3">{{ $workOrder->maintenanceRequest?->asset?->name ?? 'Tidak terkait aset' }}</span>
                                </td>
                                <td>{{ $workOrder->maintenanceRequest?->location?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap">{{ $workOrder->scheduled_start_at?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Belum dijadwalkan' }}</td>
                                <td><x-status-badge :status="$workOrder->status" /></td>
                                <td>
                                    <a href="{{ route('work-orders.show', $workOrder) }}" class="btn-secondary">Buka <span aria-hidden="true">→</span></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <p class="text-sm font-medium text-text">Belum ada Work Order yang ditugaskan.</p>
                                    <p class="mt-1 text-sm text-text-3">Work Order baru akan muncul di daftar ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
    <section class="mt-6 grid grid-cols-1 gap-4 {{ $isEmployee ? 'xl:grid-cols-2' : 'xl:grid-cols-5' }}" aria-label="{{ $isEmployee ? 'Aktivitas dan status permintaan saya' : 'Aktivitas dan kondisi fasilitas' }}">
        <article class="surface-panel rounded-xl p-5 sm:p-6 {{ $isEmployee ? 'xl:col-span-1' : 'xl:col-span-3' }}">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-soft text-primary-ink">
                        <i data-lucide="clipboard-list" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 class="font-heading text-lg font-semibold text-text">{{ $isEmployee ? 'Aktivitas permintaan saya' : 'Aktivitas permintaan' }}</h2>
                        <p class="mt-1 text-sm text-text-2">{{ $isEmployee ? 'Tren laporan yang Anda kirim selama 30 hari.' : 'Tren laporan perbaikan selama 30 hari.' }}</p>
                    </div>
                </div>
                <span class="rounded-full bg-sunken px-3 py-1 font-data text-[10px] font-medium tracking-wide text-text-3">30 HARI</span>
            </div>
            @if ($maintenanceChart['total'] === 0)
                <div class="mt-5 flex min-h-44 items-center justify-center border-t border-border text-center">
                    <div>
                        <p class="font-data text-4xl text-text">0</p>
                        <p class="mt-2 text-sm text-text-2">Belum ada permintaan dalam periode ini.</p>
                    </div>
                </div>
            @elseif ($maintenanceChart['total'] < 10)
                <div class="mt-5 grid min-h-44 grid-cols-[auto_minmax(0,1fr)] items-center gap-4 border-t border-border pt-5">
                    <div>
                        <p class="font-data text-4xl leading-none text-text">{{ number_format($maintenanceChart['total'], 0, ',', '.') }}</p>
                        <p class="mt-2 text-sm text-text-2">permintaan masuk</p>
                        <p class="mt-1 text-xs text-text-3">dalam 30 hari terakhir</p>
                    </div>
                    <div class="h-32 min-w-0">
                        <canvas
                            data-maintenance-chart
                            data-compact-chart
                            data-labels="{{ json_encode($maintenanceChart['labels']) }}"
                            data-values="{{ json_encode($maintenanceChart['values']) }}"
                            aria-label="Grafik permintaan harian dengan tanggal"
                        ></canvas>
                    </div>
                </div>
            @else
                <div class="mt-5 h-56 border-t border-border pt-4">
                    <canvas
                        data-maintenance-chart
                        data-labels="{{ json_encode($maintenanceChart['labels']) }}"
                        data-values="{{ json_encode($maintenanceChart['values']) }}"
                        aria-label="Grafik jumlah permintaan harian"
                    ></canvas>
                </div>
            @endif
        </article>

        @if ($isManager)
            <article class="surface-panel rounded-xl p-5 sm:p-6 xl:col-span-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success-bg text-success">
                        <i data-lucide="package" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 class="font-heading text-lg font-semibold text-text">Kondisi aset</h2>
                        <p class="mt-1 text-sm text-text-2">Kondisi seluruh aset terdaftar.</p>
                    </div>
                </div>
                @if ($conditionChart['total'] === 0)
                    <div class="flex min-h-56 items-center justify-center text-center text-sm text-text-3">Belum ada data kondisi aset.</div>
                @else
                    <div class="relative mx-auto mt-3 h-60 max-w-sm">
                        <canvas
                            data-condition-chart
                            data-labels="{{ json_encode($conditionChart['labels']) }}"
                            data-values="{{ json_encode($conditionChart['values']) }}"
                            aria-label="Grafik kondisi {{ $conditionChart['total'] }} aset"
                        ></canvas>
                        <div class="pointer-events-none absolute inset-x-0 top-[30%] flex flex-col items-center">
                            <span class="font-data text-2xl font-medium text-text">{{ number_format($conditionChart['total'], 0, ',', '.') }}</span>
                            <span class="text-xs text-text-3">aset</span>
                        </div>
                    </div>
                @endif
            </article>
        @else
            <article class="surface-panel rounded-xl p-5 sm:p-6 xl:col-span-1" aria-labelledby="request-status-title">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-soft text-primary-ink">
                        <i data-lucide="list-checks" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 id="request-status-title" class="font-heading text-lg font-semibold text-text">Status permintaan saya</h2>
                        <p class="mt-1 text-sm text-text-2">Ringkasan laporan yang Anda kirim.</p>
                    </div>
                </div>
                @php
                    $requestCountForProgress = max($employeeRequestCount, 1);
                    $requestStatusColor = [
                        'pending' => 'bg-warning',
                        'approved' => 'bg-info',
                        'in_progress' => 'bg-primary',
                        'completed' => 'bg-success',
                        'rejected' => 'bg-danger',
                    ];
                @endphp
                @if ($employeeRequestCount === 0)
                    <p class="mt-8 text-center text-sm text-text-3">Belum ada permintaan untuk diringkas.</p>
                @else
                    <ul class="mt-5 space-y-4">
                        @foreach ($requestStatusSummary as $statusSummary)
                            <li>
                                <div class="mb-1.5 flex items-center justify-between gap-3 text-sm">
                                    <span class="text-text-2">{{ $statusSummary['label'] }}</span>
                                    <span class="font-data text-xs font-medium text-text">{{ $statusSummary['value'] }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-sunken" role="progressbar" aria-label="{{ $statusSummary['label'] }}" aria-valuemin="0" aria-valuemax="{{ $requestCountForProgress }}" aria-valuenow="{{ $statusSummary['value'] }}">
                                    <div class="h-full rounded-full {{ $requestStatusColor[$statusSummary['status']] }}" style="width: {{ $statusSummary['value'] / $requestCountForProgress * 100 }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </article>
        @endif
    </section>

    <section class="surface-panel mt-6 overflow-hidden rounded-xl" aria-labelledby="recent-requests-title">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sunken text-text-2">
                    <i data-lucide="list-checks" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 id="recent-requests-title" class="font-heading text-lg font-semibold text-text">{{ $isEmployee ? 'Permintaan saya' : 'Permintaan terbaru' }}</h2>
                    <p class="mt-1 text-sm text-text-2">{{ $isEmployee ? 'Status terbaru dari laporan yang Anda kirim.' : 'Pantau status laporan perbaikan terkini.' }}</p>
                </div>
            </div>
            <a href="{{ route('maintenance-requests.index') }}" class="btn-quiet">Lihat semua <span aria-hidden="true">→</span></a>
        </div>

        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>Kode / tanggal</th>
                        <th>Permintaan</th>
                        <th>Aset / lokasi</th>
                        @if ($isManager)
                            <th>Pelapor</th>
                        @endif
                        <th>Prioritas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($recentRequests as $request)
                        <tr class="transition-colors hover:bg-sunken">
                            <td>
                                <a href="{{ route('maintenance-requests.show', $request) }}" class="font-data text-xs font-medium text-primary-ink hover:underline">{{ $request->request_code }}</a>
                                <span class="mt-1 block font-data text-xs text-text-3">{{ $request->created_at?->locale('id')->translatedFormat('d M Y') }}</span>
                            </td>
                            <td class="max-w-xs">
                                <span class="block truncate font-medium text-text">{{ $request->title }}</span>
                                @if ($isManager)
                                    <span class="mt-1 block truncate text-xs text-text-3">{{ $request->reporter?->name }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="block">{{ $request->asset?->name ?? 'Tidak terkait aset' }}</span>
                                <span class="mt-1 block text-xs text-text-3">{{ $request->location?->name }}</span>
                            </td>
                            @if ($isManager)
                                <td>{{ $request->reporter?->name ?? '—' }}</td>
                            @endif
                            <td><x-status-badge :status="$request->priority" type="priority" /></td>
                            <td><x-status-badge :status="$request->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isManager ? 6 : 5 }}" class="px-6 py-10 text-center">
                                <p class="text-sm font-medium text-text">{{ $isEmployee ? 'Anda belum mengirim permintaan.' : 'Belum ada permintaan perbaikan.' }}</p>
                                <p class="mt-1 text-sm text-text-3">{{ $isEmployee ? 'Gunakan tombol Buat laporan untuk melaporkan masalah fasilitas.' : 'Permintaan yang Anda kirim akan tampil di sini.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @endif

    @if ($isManager || $role === 'technician')
        <section class="mt-6 grid gap-4 xl:grid-cols-3" aria-label="Pemeliharaan dan persediaan">
            <article class="surface-panel rounded-xl p-5">
                <div class="flex items-start justify-between gap-3 border-b border-border pb-3">
                    <div>
                        <h2 class="font-heading text-base font-semibold text-text">Jadwal pemeliharaan</h2>
                        <p class="mt-1 text-sm text-text-2">Jatuh tempo dalam 30 hari.</p>
                    </div>
                    <i data-lucide="calendar-clock" class="h-[18px] w-[18px] text-text-3" aria-hidden="true"></i>
                </div>
                <ul class="divide-y divide-border">
                    @forelse ($schedules as $schedule)
                        <li class="flex items-start justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-text">{{ $schedule->title }}</p>
                                <p class="mt-1 truncate text-xs text-text-3">{{ $schedule->asset?->name }}</p>
                            </div>
                            <time class="shrink-0 font-data text-xs text-text-2">{{ $schedule->next_due_date?->locale('id')->translatedFormat('d M') }}</time>
                        </li>
                    @empty
                        <li class="py-5 text-sm text-text-3">Tidak ada jadwal mendatang.</li>
                    @endforelse
                </ul>
            </article>

            @if ($isManager)
                <article class="surface-panel rounded-xl p-5">
                    <div class="flex items-start justify-between gap-3 border-b border-border pb-3">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-text">Stok perlu diperiksa</h2>
                            <p class="mt-1 text-sm text-text-2">Suku cadang di batas minimum.</p>
                        </div>
                        <i data-lucide="boxes" class="h-[18px] w-[18px] text-text-3" aria-hidden="true"></i>
                    </div>
                    <ul class="divide-y divide-border">
                        @forelse ($lowStockParts as $part)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-text">{{ $part->name }}</p>
                                    <p class="mt-1 font-data text-xs text-text-3">{{ $part->part_code }}</p>
                                </div>
                                <span class="shrink-0 text-right">
                                    <span class="block font-data text-sm font-medium text-warning">{{ number_format($part->stock_quantity, 0, ',', '.') }} {{ $part->unit }}</span>
                                    <span class="block text-xs text-text-3">min. {{ number_format($part->minimum_stock, 0, ',', '.') }}</span>
                                </span>
                            </li>
                        @empty
                            <li class="py-5 text-sm text-text-3">Tidak ada stok yang mencapai batas minimum.</li>
                        @endforelse
                    </ul>
                </article>

                <article class="surface-panel rounded-xl p-5">
                    <div class="flex items-start justify-between gap-3 border-b border-border pb-3">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-text">Beban teknisi</h2>
                            <p class="mt-1 text-sm text-text-2">Work Order yang masih aktif.</p>
                        </div>
                        <i data-lucide="users-round" class="h-[18px] w-[18px] text-text-3" aria-hidden="true"></i>
                    </div>
                    @php
                        $maxWorkload = max($technicianWorkload->max('active_work_orders_count') ?? 0, 1);
                    @endphp
                    <ul class="divide-y divide-border">
                        @forelse ($technicianWorkload as $technician)
                            <li class="py-3">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="truncate text-sm font-medium text-text">{{ $technician->name ?: $technician->user?->name }}</span>
                                    <span class="font-data text-xs text-text-2">{{ $technician->active_work_orders_count }}</span>
                                </div>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-sunken" role="progressbar" aria-label="Beban kerja {{ $technician->name }}" aria-valuemin="0" aria-valuemax="{{ $maxWorkload }}" aria-valuenow="{{ $technician->active_work_orders_count }}">
                                    <div class="h-full rounded-full bg-text" style="width: {{ min(100, $technician->active_work_orders_count / $maxWorkload * 100) }}%"></div>
                                </div>
                            </li>
                        @empty
                            <li class="py-5 text-sm text-text-3">Belum ada teknisi aktif.</li>
                        @endforelse
                    </ul>
                </article>
            @endif
        </section>
    @endif
@endsection
