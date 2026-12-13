<x-app-layout>
    <div class="max-w-2xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Lisensi Baru</h1>
            <p class="text-xs text-slate-500">Catat kunci lisensi dan jumlah kursi untuk perangkat lunak terdaftar.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('licenses.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Perangkat Lunak <span class="text-rose-600">*</span></label>
                        <select name="software_id" required class="select-itms w-full">
                            @foreach($software as $s)<option value="{{ $s->id }}" {{ old('software_id') == $s->id ? 'selected' : '' }}>{{ $s->software_name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Jumlah Kuota (Seats) <span class="text-rose-600">*</span></label>
                        <input type="number" name="seats" value="{{ old('seats', 1) }}" min="1" required class="input-itms w-full font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kunci Lisensi <span class="text-rose-600">*</span></label>
                        <input type="text" name="license_key" value="{{ old('license_key') }}" required class="input-itms w-full font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Kedaluwarsa</label>
                        <input type="date" name="expiration_date" value="{{ old('expiration_date') }}" class="input-itms w-full font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="2" class="textarea-itms w-full">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('licenses.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Lisensi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
