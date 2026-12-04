<section>
    <header>
        <h2 class="text-lg font-semibold text-text">{{ __('Hapus akun') }}</h2>
        <p class="mt-1 text-sm text-text-2">{{ __('Menghapus akun akan menghapus seluruh data dan sumber daya secara permanen.') }}</p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end" onsubmit="return confirm('Hapus akun FIXORA Anda secara permanen?')">
        @csrf
        @method('delete')
        <div class="w-full sm:max-w-sm">
            <label for="delete-account-password">{{ __('Konfirmasi dengan kata sandi') }}</label>
            <input id="delete-account-password" name="password" type="password" autocomplete="current-password" required class="w-full">
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
        </div>
        <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-md bg-danger px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-danger/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger">{{ __('Hapus akun') }}</button>
    </form>
</section>
