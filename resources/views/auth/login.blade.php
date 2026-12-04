<x-guest-layout>
    <div class="mb-7">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary-ink">Akses workspace</p>
        <h2 id="login-title" class="mt-2 font-heading text-3xl font-semibold tracking-tight text-text">Selamat datang kembali</h2>
        <p class="mt-2 text-sm leading-6 text-text-2">Masuk menggunakan email dan kata sandi akun FIXORA Anda.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-lg border border-success/20 bg-success-bg p-3.5 text-sm text-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-danger/20 bg-danger-bg p-3.5 text-sm text-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form id="login-form" method="POST" action="{{ route('login.store') }}" autocomplete="on" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-text-3" aria-hidden="true"></i>Alamat email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.com" class="w-full">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="mb-0 flex items-center gap-2"><i data-lucide="lock-keyhole" class="h-4 w-4 text-text-3" aria-hidden="true"></i>Kata sandi</label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-primary-ink hover:underline">Lupa kata sandi?</a>
            </div>
            <div class="relative">
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full pr-12">
                <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-md text-text-3 transition hover:bg-sunken hover:text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <i data-lucide="eye" data-password-show aria-hidden="true" class="h-4 w-4"></i>
                    <i data-lucide="eye-off" data-password-hide aria-hidden="true" class="hidden h-4 w-4"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <div>
            <label class="!mb-0 flex items-center gap-2 text-sm font-normal text-text-2"><input type="checkbox" name="remember" class="rounded border-border-strong"> Tetap masuk di perangkat ini</label>
            <p class="mt-1 ml-6 text-xs text-text-3">Sesi tetap aktif sampai Anda keluar.</p>
        </div>
        <button type="submit" class="btn-primary w-full justify-between rounded-lg px-4">
            <span>Masuk ke dashboard</span>
            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
        </button>
    </form>

    <div class="mt-7 border-t border-border pt-5 text-center text-sm text-text-2">
        Belum memiliki akun?
        <a href="{{ route('register') }}" class="ml-1 font-semibold text-primary-ink hover:underline">Buat akun</a>
    </div>
</x-guest-layout>
