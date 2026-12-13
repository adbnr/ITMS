<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Pengguna Baru</h1>
            <p class="text-xs text-slate-500">Buat akun baru dan tetapkan peran akses sistem.</p>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('users.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap <span class="text-rose-600">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="input-itms w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email <span class="text-rose-600">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="input-itms w-full">
                            @error('email') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi <span class="text-rose-600">*</span></label>
                            <input type="password" name="password" required class="input-itms w-full">
                            @error('password') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-600">*</span></label>
                            <input type="password" name="password_confirmation" required class="input-itms w-full">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Departemen</label>
                            <input type="text" name="department" value="{{ old('department') }}" class="input-itms w-full">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-2">Peran Akses (Role)</label>
                        <div class="flex flex-wrap gap-4">
                            @foreach($roles as $role)
                                <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="rounded border-slate-300 text-slate-900 focus:ring-blue-600" {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
                                    <span>{{ $role->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('users.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Buat Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
