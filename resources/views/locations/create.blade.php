<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Lokasi Baru</h1>
            <p class="text-xs text-slate-500">Tambahkan area penempatan baru dalam hierarki lokasi aset.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('locations.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Lokasi <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tipe <span class="text-rose-600">*</span></label>
                        <select name="type" required class="select-itms w-full">
                            @foreach(['location','building','floor','room'] as $t)<option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Lokasi Induk</label>
                        <select name="parent_id" class="select-itms w-full">
                            <option value="">Tidak Ada (Tingkat Atas)</option>
                            @foreach($parents as $p)<option value="{{ $p->id }}" {{ old('parent_id') == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->type }})</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="2" class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('locations.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
