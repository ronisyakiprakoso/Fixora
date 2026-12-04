<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') | FIXORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&family=Space+Grotesk:wght@600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-text antialiased">
    @include('components.sidebar')

    <button
        id="sidebar-overlay"
        class="fixed inset-0 z-30 hidden bg-text/30 lg:hidden"
        type="button"
        aria-label="Close navigation"
    ></button>

    <div class="min-h-screen lg:pl-[var(--sidebar-width)]">
        @include('components.topbar')

        <main class="mx-auto w-full max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-5 flex items-center gap-3 rounded-md border border-success/20 bg-success-bg px-4 py-3 text-sm text-success" role="status">
                    <i data-lucide="circle-check" class="h-5 w-5 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-md border border-danger/20 bg-danger-bg px-4 py-3 text-sm text-danger" role="alert">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
