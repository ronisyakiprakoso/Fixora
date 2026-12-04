<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') | FIXORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&family=Space+Grotesk:wght@600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-text antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)]">
        <aside class="relative hidden min-h-screen overflow-hidden bg-text px-10 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
            <div class="pointer-events-none absolute -left-32 top-1/3 h-96 w-96 rounded-full bg-primary/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-36 bottom-0 h-96 w-96 rounded-full bg-white/5 blur-3xl" aria-hidden="true"></div>

            <a href="{{ url('/') }}" aria-label="FIXORA - kembali ke halaman utama" class="relative flex w-fit items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-white"><i data-lucide="wrench" class="h-5 w-5" aria-hidden="true"></i></span>
                <span><span class="block font-heading text-lg font-semibold tracking-wide">FIXORA</span><span class="block text-xs text-white/60">Facility &amp; Maintenance</span></span>
            </a>

            <div class="relative max-w-xl py-12">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/75">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    Facility management system
                </span>
                <h1 class="mt-6 font-heading text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">Operasional fasilitas, lebih mudah dikendalikan.</h1>
                <p class="mt-5 max-w-lg text-base leading-7 text-white/65">Satu ruang kerja untuk mengelola aset, menangani permintaan, dan memantau pemeliharaan.</p>

                <ul class="mt-9 grid gap-4 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-primary"><i data-lucide="boxes" class="h-4 w-4" aria-hidden="true"></i></span>
                        <span><span class="block text-sm font-medium text-white">Aset terdata</span><span class="mt-1 block text-xs leading-5 text-white/55">Informasi fasilitas terpusat.</span></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-primary"><i data-lucide="clipboard-list" class="h-4 w-4" aria-hidden="true"></i></span>
                        <span><span class="block text-sm font-medium text-white">Permintaan terlacak</span><span class="mt-1 block text-xs leading-5 text-white/55">Status pekerjaan lebih jelas.</span></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-primary"><i data-lucide="calendar-clock" class="h-4 w-4" aria-hidden="true"></i></span>
                        <span><span class="block text-sm font-medium text-white">Perawatan terjadwal</span><span class="mt-1 block text-xs leading-5 text-white/55">Jadwal dan tindak lanjut tercatat.</span></span>
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-white/45">© {{ date('Y') }} FIXORA · Manajemen fasilitas &amp; perawatan</p>
        </aside>

        <main class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-8 lg:px-12">
            <div class="w-full max-w-[440px]">
                <a href="{{ url('/') }}" aria-label="FIXORA - kembali ke halaman utama" class="mb-7 flex w-fit items-center gap-2 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-text text-white"><i data-lucide="wrench" class="h-4 w-4" aria-hidden="true"></i></span>
                    <span class="font-heading font-semibold tracking-wide">FIXORA</span>
                </a>
                <div class="surface-panel rounded-2xl p-6 sm:p-9">
                    {{ $slot }}
                </div>
                <p class="mt-5 text-center text-xs text-text-3">Akses aman untuk operasional fasilitas Anda.</p>
            </div>
        </main>
    </div>
</body>
</html>
