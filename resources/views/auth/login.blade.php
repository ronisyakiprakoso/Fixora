<x-guest-layout>
    <div class="mb-7">
        <p class="text-sm font-medium text-slate-500">Selamat datang kembali</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Masuk ke FIXORA</h2>
        <p class="mt-2 text-sm text-slate-500">Gunakan akun Anda untuk melanjutkan.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md border border-success/20 bg-success-bg p-3 text-sm text-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 rounded-md border border-danger/20 bg-danger-bg p-3 text-sm text-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form id="login-form" method="POST" action="{{ route('login.store') }}" autocomplete="on" class="space-y-5">
        @csrf
        <div>
            <label for="email">Alamat email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.com" class="w-full">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <div class="mb-1.5 flex items-center justify-between"><label for="password" class="mb-0">Kata sandi</label><a href="{{ route('password.request') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-950">Lupa kata sandi?</a></div>
            <div class="relative">
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full pr-12">
                <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">
                    <i data-lucide="eye" data-password-show aria-hidden="true" class="h-4 w-4"></i>
                    <i data-lucide="eye-off" data-password-hide aria-hidden="true" class="hidden h-4 w-4"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <div>
            <label class="!mb-0 flex items-center gap-2 text-sm font-normal text-slate-600"><input type="checkbox" name="remember" class="rounded border-slate-300"> Tetap masuk di perangkat ini</label>
            <p class="mt-1 ml-6 text-xs text-slate-500">Isi otomatis setelah logout diatur oleh password manager browser.</p>
        </div>
        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Belum memiliki akun? <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:underline">Daftar</a></p>
</x-guest-layout>
