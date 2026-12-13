<x-app-layout>
    <div class="mb-4">
        <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ubah Lisensi & Penugasan Pengguna</h1>
        <p class="text-xs text-slate-500">Perbarui detail lisensi serta kelola pengguna yang menggunakan kuota lisensi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
        <div class="panel">
            <form method="POST" action="{{ route('licenses.update', $license) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Perangkat Lunak <span class="text-rose-600">*</span></label>
                        <select name="software_id" required class="select-itms w-full">
                            @foreach($software as $s)<option value="{{ $s->id }}" {{ old('software_id', $license->software_id) == $s->id ? 'selected' : '' }}>{{ $s->software_name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kunci Lisensi <span class="text-rose-600">*</span></label>
                        <input type="text" name="license_key" value="{{ old('license_key', $license->license_key) }}" required class="input-itms w-full font-mono">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Jumlah Kuota (Seats) <span class="text-rose-600">*</span></label>
                            <input type="number" name="seats" value="{{ old('seats', $license->seats) }}" min="1" required class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Kedaluwarsa</label>
                            <input type="date" name="expiration_date" value="{{ old('expiration_date', $license->expiration_date?->format('Y-m-d')) }}" class="input-itms w-full font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="2" class="textarea-itms w-full">{{ old('notes', $license->notes) }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('licenses.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        {{-- Panel Pengguna Terkait --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Pengguna Terkait (<span class="tabular-nums">{{ $license->users->count() }} / {{ $license->seats }}</span>)</div>
            </div>
            <div class="panel-body space-y-3">
                @if($license->available_seats > 0)
                <form method="POST" action="{{ route('licenses.assign-user', $license) }}" class="flex gap-2">
                    @csrf
                    <select name="user_id" required class="select-itms flex-1">
                        <option value="">Pilih Pengguna</option>
                        @foreach($users as $u)
                            @unless($license->users->contains($u->id))<option value="{{ $u->id }}">{{ $u->name }}</option>@endunless
                        @endforeach
                    </select>
                    <button type="submit" class="btn-itms btn-itms-primary">Tugaskan</button>
                </form>
                @else
                <div class="bg-amber-50 border border-amber-200 rounded px-3 py-2 text-xs text-amber-800">Seluruh kuota lisensi sedang terpakai.</div>
                @endif

                <div class="divide-y divide-slate-100 border border-slate-200 rounded-md">
                    @forelse($license->users as $u)
                    <div class="flex items-center justify-between px-3 py-2 text-xs">
                        <span class="font-medium text-slate-900">{{ $u->name }}</span>
                        <form method="POST" action="{{ route('licenses.revoke-user', [$license, $u]) }}">@csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Cabut akses lisensi pengguna ini?')" class="text-rose-600 hover:underline font-medium bg-transparent border-0 cursor-pointer">Cabut</button>
                        </form>
                    </div>
                    @empty <p class="text-slate-400 text-xs p-3 text-center">Belum ada pengguna ditugaskan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
