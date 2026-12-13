<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Prioritas Tiket</h1>
            <p class="text-xs text-slate-500">Tetapkan tingkat prioritas dan target SLA baru.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('priorities.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Prioritas <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-itms w-full">
                        @error('name')<span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Target SLA (Jam) <span class="text-rose-600">*</span></label>
                            <input type="number" name="sla_hours" value="{{ old('sla_hours', 24) }}" required min="1" max="8760" class="input-itms w-full font-mono">
                            @error('sla_hours')<span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Urutan <span class="text-rose-600">*</span></label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" required min="0" class="input-itms w-full font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                            <span>Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('priorities.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
