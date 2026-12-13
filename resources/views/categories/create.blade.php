<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Kategori</h1>
            <p class="text-xs text-slate-500">Buat kategori baru untuk pengelompokan tiket atau perangkat aset.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('categories.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Kategori <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-itms w-full">
                        @error('name')<span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tipe <span class="text-rose-600">*</span></label>
                        <select name="type" required class="select-itms w-full">
                            <option value="ticket" {{ old('type') === 'ticket' ? 'selected' : '' }}>Tiket</option>
                            <option value="asset" {{ old('type') === 'asset' ? 'selected' : '' }}>Aset</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kode Ikon (Opsional)</label>
                        <input type="text" name="icon" value="{{ old('icon') }}" placeholder="Misal: server, laptop, printer" class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('categories.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
