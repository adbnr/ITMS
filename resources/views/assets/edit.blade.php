<x-app-layout>
    <div class="max-w-4xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ubah Data Aset</h1>
            <p class="text-xs text-slate-500"><span class="font-mono text-slate-700">{{ $asset->asset_tag ?? $asset->asset_code }}</span> — {{ $asset->name }}</p>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('assets.update', $asset) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Aset <span class="text-rose-600">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $asset->name) }}" required class="input-itms w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                            <select name="category_id" required class="select-itms w-full">
                                @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id', $asset->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Model Perangkat</label>
                            <select name="model_id" class="select-itms w-full">
                                <option value="">Pilih Model (Opsional)</option>
                                @foreach($assetModels as $m)<option value="{{ $m->id }}" {{ old('model_id', $asset->model_id) == $m->id ? 'selected' : '' }}>{{ $m->manufacturer->name ?? '' }} {{ $m->model_name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nomor Seri (Serial Number)</label>
                            <input type="text" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" class="input-itms w-full font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Merek</label>
                            <input type="text" name="brand" value="{{ old('brand', $asset->brand) }}" class="input-itms w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Model (Manual)</label>
                            <input type="text" name="model" value="{{ old('model', $asset->model) }}" class="input-itms w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Pemasok (Supplier)</label>
                            <input type="text" name="supplier" value="{{ old('supplier', $asset->supplier) }}" class="input-itms w-full">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Pembelian</label>
                            <input type="date" name="purchase_date" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}" class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Biaya Pembelian</label>
                            <input type="number" step="0.01" name="purchase_cost" value="{{ old('purchase_cost', $asset->purchase_cost) }}" class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kedaluwarsa Garansi</label>
                            <input type="date" name="warranty_expiration" value="{{ old('warranty_expiration', ($asset->warranty_expiration ?? $asset->warranty_expired)?->format('Y-m-d')) }}" class="input-itms w-full font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Lokasi</label>
                            <select name="location_id" class="select-itms w-full">
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $loc)<option value="{{ $loc->id }}" {{ old('location_id', $asset->location_id) == $loc->id ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->type }})</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status <span class="text-rose-600">*</span></label>
                            <select name="status" required class="select-itms w-full">
                                @foreach(\App\Models\Asset::STATUSES as $s)<option value="{{ $s }}" {{ old('status', $asset->status) == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Pengguna Terkait</label>
                            <select name="assigned_user_id" class="select-itms w-full">
                                <option value="">Tidak Ada</option>
                                @foreach($users as $user)<option value="{{ $user->id }}" {{ old('assigned_user_id', $asset->assigned_user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="3" class="textarea-itms w-full">{{ old('notes', $asset->notes) }}</textarea>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('assets.show', $asset) }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
