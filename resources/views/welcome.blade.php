<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="FIXORA membantu tim mengelola fasilitas, aset, dan pemeliharaan dalam satu ruang kerja.">
    <title>FIXORA | Manajemen fasilitas &amp; perawatan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&family=Space+Grotesk:wght@600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-text antialiased">
    <header class="border-b border-border bg-surface">
        <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="{{ url('/') }}" aria-label="FIXORA - kembali ke halaman utama" class="flex items-center gap-3 rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="flex h-10 w-10 items-center justify-center rounded-md bg-text text-white"><i data-lucide="wrench" class="h-[18px] w-[18px]" aria-hidden="true"></i></span>
                <span>
                    <span class="block font-heading text-base font-semibold tracking-wide">FIXORA</span>
                    <span class="block text-xs text-text-3">Manajemen fasilitas &amp; perawatan</span>
                </span>
            </a>
            <nav class="flex items-center gap-2" aria-label="Navigasi akun">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Buka dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-quiet">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[1.05fr_.95fr] lg:gap-16 lg:py-20">
        <section>
            <p class="inline-flex items-center gap-2 rounded-sm border border-border px-2.5 py-1.5 text-xs font-semibold uppercase tracking-wide text-text-2">
                <span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>
                Sistem informasi fasilitas
            </p>
            <h1 class="mt-6 max-w-2xl font-heading text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                Operasional fasilitas yang lebih <span class="text-primary">terkendali.</span>
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-text-2">
                Kelola aset, lokasi, permintaan perbaikan, pekerjaan teknisi, dan suku cadang dari satu ruang kerja yang jelas.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Buka dashboard <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i></a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">Mulai menggunakan <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i></a>
                    <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                @endauth
            </div>
        </section>

        <section class="surface-panel p-5 sm:p-7" aria-label="Ringkasan fitur FIXORA">
            <div class="flex items-start justify-between gap-4 border-b border-border pb-4">
                <div>
                    <p class="font-heading text-lg font-semibold">Satu alur kerja yang terhubung</p>
                    <p class="mt-1 text-sm text-text-2">Dari laporan hingga pekerjaan selesai.</p>
                </div>
                <span class="rounded-sm bg-primary-soft p-2 text-primary-ink"><i data-lucide="workflow" class="h-5 w-5" aria-hidden="true"></i></span>
            </div>
            <ol class="mt-2 divide-y divide-border">
                @foreach ([
                    ['1', 'Catat fasilitas', 'Gedung, lokasi, aset, dan stok suku cadang.'],
                    ['2', 'Tinjau permintaan', 'Prioritaskan laporan dan tentukan tindakan.'],
                    ['3', 'Tugaskan teknisi', 'Pantau progres serta dokumentasikan hasil.'],
                ] as [$number, $title, $description])
                    <li class="flex gap-4 py-4">
                        <span class="font-data pt-0.5 text-sm text-primary">{{ $number }}</span>
                        <span>
                            <span class="block text-sm font-semibold text-text">{{ $title }}</span>
                            <span class="mt-1 block text-sm leading-5 text-text-2">{{ $description }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>
            <div class="mt-2 flex items-center gap-2 rounded-md bg-sunken px-3 py-2.5 text-xs font-medium text-text-2">
                <i data-lucide="shield-check" class="h-4 w-4 text-success" aria-hidden="true"></i>
                Akses disesuaikan dengan peran setiap pengguna.
            </div>
        </section>
    </main>

    <footer class="border-t border-border bg-surface px-5 py-5 text-center text-xs text-text-3">
        © {{ date('Y') }} FIXORA · Manajemen fasilitas &amp; perawatan
    </footer>
</body>
</html>
