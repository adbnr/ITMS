<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-base font-semibold text-slate-900">Konfirmasi Kata Sandi</h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Area ini memerlukan verifikasi ulang. Masukkan kata sandi Anda untuk melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex justify-end pt-1">
            <x-primary-button>
                Konfirmasi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
