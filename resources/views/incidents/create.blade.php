<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Laporkan Insiden Baru</h1>
            <p class="text-xs text-slate-500">Catat gangguan operasional untuk investigasi dan penanganan eskalasi.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('incidents.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Insiden <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi <span class="text-rose-600">*</span></label>
                        <textarea name="description" rows="4" required class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tingkat Keparahan <span class="text-rose-600">*</span></label>
                            <select name="severity" required class="select-itms w-full">
                                @foreach(['Low','Medium','High','Critical'] as $s)<option value="{{ $s }}" {{ old('severity','Medium')==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Waktu Kejadian <span class="text-rose-600">*</span></label>
                            <input type="datetime-local" name="occurred_at" value="{{ old('occurred_at') }}" required class="input-itms w-full font-mono">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Aset Terkait</label>
                            <select name="related_asset_id" class="select-itms w-full">
                                <option value="">Tidak Ada</option>
                                @foreach($assets as $a)<option value="{{ $a->id }}">{{ $a->asset_code }} — {{ $a->name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tiket Terkait</label>
                            <select name="related_ticket_id" class="select-itms w-full">
                                <option value="">Tidak Ada</option>
                                @foreach($tickets as $t)<option value="{{ $t->id }}">{{ $t->ticket_number }} — {{ $t->title }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi Dampak</label>
                        <textarea name="impact_description" rows="2" class="textarea-itms w-full">{{ old('impact_description') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('incidents.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Kirim Laporan Insiden</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
