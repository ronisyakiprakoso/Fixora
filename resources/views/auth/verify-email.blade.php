<x-guest-layout>
    <div class="mb-4 text-sm text-text-2">
        {{ __('Terima kasih telah mendaftar. Verifikasi alamat email Anda melalui tautan yang kami kirim. Jika email belum diterima, Anda dapat meminta tautan baru.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm font-medium text-success">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Kirim ulang email verifikasi') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn-quiet">
                {{ __('Keluar') }}
            </button>
        </form>
    </div>
</x-guest-layout>
