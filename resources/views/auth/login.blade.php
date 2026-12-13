<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-base font-semibold text-slate-900">Masuk ke Workspace</h1>
        <p class="text-xs text-slate-500 mt-0.5">Masukkan kredensial akun staf TI Anda.</p>
    </div>

    <!-- Status Sesi -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Alamat Email -->
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@perusahaan.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Kata Sandi -->
        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Ingat Sesi -->
        <div class="flex items-center justify-between pt-0.5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-slate-900 focus:ring-blue-600" name="remember">
                <span class="ms-2 text-xs text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-medium text-slate-600 hover:text-slate-900 no-underline focus:outline-none focus:ring-2 focus:ring-blue-600 rounded" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center">
                Masuk
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
