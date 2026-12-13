<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Buat Jadwal Pemeliharaan</h1>
            <p class="text-xs text-slate-500">Tetapkan agenda perawatan perangkat atau infrastruktur secara berkala.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('maintenance.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Pemeliharaan <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="2" class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Jenis Pemeliharaan <span class="text-rose-600">*</span></label>
                            <select name="maintenance_type" required class="select-itms w-full">
                                @foreach(['Preventive','Corrective','Emergency'] as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Frekuensi</label>
                            <select name="frequency" class="select-itms w-full">
                                <option value="">Tidak Berulang</option>
                                @foreach(['Daily','Weekly','Monthly','Quarterly','Yearly','One-time'] as $f)<option value="{{ $f }}">{{ $f }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Terjadwal <span class="text-rose-600">*</span></label>
                            <input type="datetime-local" name="scheduled_date" value="{{ old('scheduled_date') }}" required class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Aset Terkait</label>
                            <select name="asset_id" class="select-itms w-full">
                                <option value="">Tidak Ada</option>
                                @foreach($assets as $a)<option value="{{ $a->id }}">{{ $a->asset_code }} — {{ $a->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Penanggung Jawab</label>
                        <select name="assigned_to" class="select-itms w-full">
                            <option value="">Belum Ditugaskan</option>
                            @foreach($technicians as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="2" class="textarea-itms w-full">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('maintenance.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Buat Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
