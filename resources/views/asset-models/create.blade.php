<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Model Perangkat</h1>
            <p class="text-xs text-slate-500">Definisikan tipe model perangkat baru untuk klasifikasi inventaris.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('asset-models.store') }}" enctype="multipart/form-data" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Pabrikan <span class="text-rose-600">*</span></label>
                        <select name="manufacturer_id" required class="select-itms w-full">
                            <option value="">Pilih Pabrikan</option>
                            @foreach($manufacturers as $m)<option value="{{ $m->id }}" {{ old('manufacturer_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Model <span class="text-rose-600">*</span></label>
                        <input type="text" name="model_name" value="{{ old('model_name') }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                        <select name="category_id" required class="select-itms w-full">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Garansi Bawaan (Bulan)</label>
                        <input type="number" name="default_warranty_months" value="{{ old('default_warranty_months') }}" min="0" class="input-itms w-full font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Gambar Perangkat</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 bg-slate-50">
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('asset-models.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Model</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
