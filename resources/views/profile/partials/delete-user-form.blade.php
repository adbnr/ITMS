<section class="space-y-4">
    <header>
        <h2 class="text-sm font-semibold text-slate-900">Hapus Akun</h2>
        <p class="mt-0.5 text-xs text-slate-500">Setelah akun dihapus, seluruh data terkait akan dihapus permanen. Pastikan Anda telah mencadangkan data penting sebelum melanjutkan.</p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus Akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-5">
            @csrf
            @method('delete')

            <h2 class="text-sm font-semibold text-slate-900">Konfirmasi Penghapusan Akun</h2>
            <p class="mt-1 text-xs text-slate-600">Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.</p>

            <div class="mt-4">
                <x-input-label for="password" value="Kata Sandi" class="sr-only" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full sm:w-3/4" placeholder="Masukkan kata sandi" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-5 flex justify-end gap-2">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-danger-button>Hapus Akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
