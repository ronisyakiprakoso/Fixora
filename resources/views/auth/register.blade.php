<x-guest-layout>
    <div class="mb-7">
        <p class="text-sm font-medium text-slate-500">Buat akun baru</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Daftar FIXORA</h2>
        <p class="mt-2 text-sm text-slate-500">Akun baru akan mendapatkan akses sebagai Employee.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-md border border-danger/20 bg-danger-bg p-3 text-sm text-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div><label for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="w-full"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
        <div><label for="email">Alamat email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="w-full"><x-input-error :messages="$errors->get('email')" class="mt-1" /></div>
        <div><label for="password">Kata sandi</label><input id="password" name="password" type="password" required autocomplete="new-password" class="w-full"><x-input-error :messages="$errors->get('password')" class="mt-1" /></div>
        <div><label for="password_confirmation">Konfirmasi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full"></div>
        <button type="submit" class="btn-primary w-full">Buat akun</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-slate-900 hover:underline">Masuk</a></p>
</x-guest-layout>
