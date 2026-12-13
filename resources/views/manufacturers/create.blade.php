<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Pabrikan</h1>
            <p class="text-xs text-slate-500">Daftarkan produsen perangkat keras baru ke dalam katalog.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('manufacturers.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Pabrikan <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-itms w-full">
                        @error('name')<span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Situs Web</label>
                        <input type="url" name="website" value="{{ old('website') }}" class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Email Dukungan</label>
                        <input type="email" name="support_email" value="{{ old('support_email') }}" class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="3" class="textarea-itms w-full">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('manufacturers.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Pabrikan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
