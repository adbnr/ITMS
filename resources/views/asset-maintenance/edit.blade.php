<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ubah Catatan Pemeliharaan</h1>
            <p class="text-xs text-slate-500">Perbarui status, biaya, atau tanggal penyelesaian pemeliharaan aset.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('asset-maintenance.update', $assetMaintenance) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Jenis Pemeliharaan <span class="text-rose-600">*</span></label>
                        <input type="text" name="maintenance_type" value="{{ old('maintenance_type', $assetMaintenance->maintenance_type) }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Vendor</label>
                        <input type="text" name="vendor" value="{{ old('vendor', $assetMaintenance->vendor) }}" class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Biaya</label>
                        <input type="number" step="0.01" name="cost" value="{{ old('cost', $assetMaintenance->cost) }}" class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Mulai <span class="text-rose-600">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', $assetMaintenance->start_date->format('Y-m-d')) }}" required class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $assetMaintenance->end_date?->format('Y-m-d')) }}" class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status <span class="text-rose-600">*</span></label>
                        <select name="status" required class="select-itms w-full">
                            @foreach(['Scheduled','In Progress','Completed'] as $s)<option value="{{ $s }}" {{ old('status', $assetMaintenance->status) == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="2" class="textarea-itms w-full">{{ old('description', $assetMaintenance->description) }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('asset-maintenance.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
