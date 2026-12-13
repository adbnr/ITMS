<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ajukan Permintaan Perubahan</h1>
            <p class="text-xs text-slate-500">Catat rencana perubahan sistem beserta analisis dampak, risiko, dan rencana rollback.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('change-requests.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Perubahan <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi <span class="text-rose-600">*</span></label>
                        <textarea name="description" rows="3" required class="textarea-itms w-full">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Alasan Perubahan <span class="text-rose-600">*</span></label>
                        <textarea name="reason" rows="2" required class="textarea-itms w-full">{{ old('reason') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Dampak <span class="text-rose-600">*</span></label>
                            <select name="impact" required class="select-itms w-full">
                                @foreach(['Low','Medium','High'] as $i)<option value="{{ $i }}" {{ old('impact','Low')==$i?'selected':'' }}>{{ $i }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tingkat Risiko <span class="text-rose-600">*</span></label>
                            <select name="risk_level" required class="select-itms w-full">
                                @foreach(['Low','Medium','High'] as $r)<option value="{{ $r }}" {{ old('risk_level','Low')==$r?'selected':'' }}>{{ $r }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Jadwal Pelaksanaan</label>
                            <input type="datetime-local" name="scheduled_date" value="{{ old('scheduled_date') }}" class="input-itms w-full font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Rencana Pemulihan (Rollback Plan)</label>
                        <textarea name="rollback_plan" rows="2" class="textarea-itms w-full">{{ old('rollback_plan') }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('change-requests.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Buat Permintaan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
