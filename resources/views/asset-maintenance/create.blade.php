<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Catat Pemeliharaan Aset</h1>
            <p class="text-xs text-slate-500">Tambahkan riwayat perbaikan atau pemeliharaan untuk perangkat terdaftar.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('asset-maintenance.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Aset <span class="text-rose-600">*</span></label>
                        <select name="asset_id" required class="select-itms w-full">
                            @foreach($assets as $a)<option value="{{ $a->id }}" {{ old('asset_id', $selectedAssetId ?? '') == $a->id ? 'selected' : '' }}>{{ $a->asset_tag ?? $a->asset_code }} — {{ $a->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Jenis Pemeliharaan <span class="text-rose-600">*</span></label>
                        <input type="text" name="maintenance_type" value="{{ old('maintenance_type') }}" required placeholder="Misal: Perbaikan, Peningkatan, Inspeksi" class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Vendor</label>
                        <input type="text" name="vendor" value="{{ old('vendor') }}" class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Biaya</label>
                        <input type="number" step="0.01" name="cost" value="{{ old('cost') }}" class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Mulai <span class="text-rose-600">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" class="input-itms w-full font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status <span class="text-rose-600">*</span></label>
                        <select name="status" required class="select-itms w-full">
                            @foreach(['Scheduled','In Progress','Completed'] as $s)<option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="2" class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('asset-maintenance.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
