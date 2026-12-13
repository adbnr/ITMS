<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">
                Ubah Insiden <span class="font-mono text-slate-600">{{ $incident->incident_number }}</span>
            </h1>
            <p class="text-xs text-slate-500">Perbarui status investigasi, tingkat keparahan, dan resolusi insiden.</p>
        </div>
        <div class="panel">
            <form method="POST" action="{{ route('incidents.update', $incident) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Insiden <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $incident->title) }}" required class="input-itms w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi <span class="text-rose-600">*</span></label>
                        <textarea name="description" rows="4" required class="textarea-itms w-full">{{ old('description', $incident->description) }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tingkat Keparahan</label>
                            <select name="severity" class="select-itms w-full">
                                @foreach(['Low','Medium','High','Critical'] as $s)<option value="{{ $s }}" {{ old('severity', $incident->severity)==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                            <select name="status" class="select-itms w-full">
                                @foreach(['Open','Investigating','Resolved','Closed'] as $s)<option value="{{ $s }}" {{ old('status', $incident->status)==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Ditugaskan Kepada</label>
                        <select name="assigned_to" class="select-itms w-full">
                            <option value="">Belum Ditugaskan</option>
                            @foreach($technicians as $t)<option value="{{ $t->id }}" {{ old('assigned_to', $incident->assigned_to)==$t->id?'selected':'' }}>{{ $t->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Resolusi</label>
                        <textarea name="resolution" rows="3" class="textarea-itms w-full">{{ old('resolution', $incident->resolution) }}</textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('incidents.show', $incident) }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
