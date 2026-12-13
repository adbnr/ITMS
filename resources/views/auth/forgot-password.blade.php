<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-base font-semibold text-slate-900">Atur Ulang Kata Sandi</h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Masukkan alamat email terdaftar untuk menerima tautan pengaturan ulang kata sandi.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <a href="{{ route('login') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 no-underline">← Kembali ke Login</a>
            <x-primary-button>
                Kirim Tautan Reset
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
