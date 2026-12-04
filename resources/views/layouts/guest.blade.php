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
    <div class="grid min-h-screen lg:grid-cols-[1fr_1.1fr]">
        <aside class="hidden bg-sunken px-12 py-10 text-text lg:flex lg:flex-col lg:justify-between">
            <a href="{{ url('/') }}" aria-label="FIXORA - kembali ke halaman utama" class="relative flex items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="flex h-10 w-10 items-center justify-center rounded-md bg-text text-white"><i data-lucide="wrench" class="h-[18px] w-[18px]" aria-hidden="true"></i></span>
                <span><span class="block font-heading text-base font-semibold tracking-wide">FIXORA</span><span class="block text-xs text-text-3">Manajemen fasilitas &amp; perawatan</span></span>
            </a>
            <div class="max-w-lg pb-10">
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.06em] text-text-3">Sistem informasi fasilitas</p>
                <h1 class="font-heading text-4xl font-semibold leading-tight tracking-tight">Fasilitas terkelola.<br>Operasional lebih andal.</h1>
                <p class="mt-5 max-w-md text-sm leading-6 text-text-2">Kelola aset, permintaan perbaikan, pekerjaan teknisi, dan persediaan dalam satu ruang kerja.</p>
            </div>
            <p class="text-xs text-text-3">© {{ date('Y') }} FIXORA</p>
        </aside>
        <main class="flex items-center justify-center bg-bg px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" aria-label="FIXORA - kembali ke halaman utama" class="mb-8 flex items-center justify-center gap-2 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-text text-white"><i data-lucide="wrench" class="h-[18px] w-[18px]" aria-hidden="true"></i></span>
                    <span class="font-heading font-semibold tracking-wide">FIXORA</span>
                </a>
                <div class="surface-panel p-6 sm:p-9">
                    {{ $slot }}
                </div>
                <p class="mt-6 text-center text-xs text-text-3">Akses aman untuk operasional fasilitas Anda.</p>
            </div>
        </main>
    </div>
</body>
</html>
