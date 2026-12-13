<x-app-layout>
    <div class="max-w-xl">
        <div class="mb-4">
            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1">
                <a href="{{ route('doc-categories.index') }}" class="hover:text-slate-900 no-underline">Kategori Dokumen</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-medium">Tambah</span>
            </nav>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Kategori Dokumentasi</h1>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('doc-categories.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Kategori <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Misal: Dokumentasi Jaringan" class="input-itms w-full">
                        @error('name') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kode Ikon (Opsional)</label>
                        <input type="text" name="icon" value="{{ old('icon') }}" placeholder="Misal: network" maxlength="10" class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" maxlength="500" placeholder="Deskripsi singkat kategori ini…" class="textarea-itms w-full">{{ old('description') }}</textarea>
                        @error('description') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('doc-categories.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Buat Kategori</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
