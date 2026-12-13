<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ubah Perangkat Lunak</h1>
            <p class="text-xs text-slate-500">Perbarui informasi {{ $software->software_name }}.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('software.update', $software) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Perangkat Lunak <span class="text-rose-600">*</span></label>
                        <input type="text" name="software_name" value="{{ old('software_name', $software->software_name) }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Vendor</label>
                        <input type="text" name="vendor" value="{{ old('vendor', $software->vendor) }}" class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Versi</label>
                        <input type="text" name="version" value="{{ old('version', $software->version) }}" class="input-itms w-full font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $software->category) }}" class="input-itms w-full">
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('software.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
