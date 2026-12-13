<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-base font-semibold text-slate-900">Verifikasi Email</h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Silakan verifikasi alamat email Anda melalui tautan yang telah dikirimkan ke kotak masuk Anda.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-2.5 rounded border border-emerald-200 bg-emerald-50 text-xs font-medium text-emerald-700">
            Tautan verifikasi baru telah dikirimkan ke alamat email terdaftar.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Kirim Ulang Tautan
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-xs font-medium text-slate-600 hover:text-slate-900 underline rounded focus:outline-none focus:ring-2 focus:ring-blue-600">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
