<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ubah Prioritas: {{ $priority->name }}</h1>
            <p class="text-xs text-slate-500">Perbarui keterangan, target SLA, dan status prioritas.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('priorities.update', $priority) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Prioritas <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $priority->name) }}" required class="input-itms w-full">
                        @error('name')<span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" class="textarea-itms w-full">{{ old('description', $priority->description) }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Target SLA (Jam) <span class="text-rose-600">*</span></label>
                            <input type="number" name="sla_hours" value="{{ old('sla_hours', $priority->sla_hours) }}" required min="1" max="8760" class="input-itms w-full font-mono">
                            @error('sla_hours')<span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Urutan <span class="text-rose-600">*</span></label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $priority->sort_order) }}" required min="0" class="input-itms w-full font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $priority->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                            <span>Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('priorities.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
