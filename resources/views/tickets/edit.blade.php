<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">
                Ubah Tiket <span class="font-mono text-slate-600">{{ $ticket->ticket_number }}</span>
            </h1>
            <p class="text-xs text-slate-500">Perbarui detail kendala, status penanganan, teknisi, atau batas SLA.</p>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="divide-y divide-slate-200">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Tiket <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $ticket->title) }}" class="input-itms w-full" required>
                        @error('title') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi Kendala <span class="text-rose-600">*</span></label>
                        <textarea name="description" rows="4" class="textarea-itms w-full" required>{{ old('description', $ticket->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kategori</label>
                            <select name="category_id" class="select-itms w-full" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $ticket->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Prioritas</label>
                            <select name="priority" class="select-itms w-full" required>
                                @foreach(['Low', 'Medium', 'High', 'Critical'] as $p)
                                    <option value="{{ $p }}" {{ old('priority', $ticket->priority) == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                            <select name="status" id="edit-status-select" class="select-itms w-full" onchange="document.getElementById('on-hold-fields').style.display = this.value === 'On Hold' ? 'block' : 'none'">
                                @foreach(['Open', 'In Progress', 'On Hold', 'Resolved', 'Closed'] as $s)
                                    <option value="{{ $s }}" {{ old('status', $ticket->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tugaskan Kepada</label>
                            <select name="assigned_to" class="select-itms w-full">
                                <option value="">Belum Ditugaskan</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('assigned_to', $ticket->assigned_to) == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan Penyelesaian</label>
                        <textarea name="resolution_note" rows="3" class="textarea-itms w-full">{{ old('resolution_note', $ticket->resolution_note) }}</textarea>
                    </div>

                    {{-- Kolom On Hold --}}
                    <div id="on-hold-fields" style="display: {{ old('status', $ticket->status) === 'On Hold' ? 'block' : 'none' }};"
                         class="bg-amber-50 border border-amber-200 rounded-md p-4 space-y-3">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-amber-800 mb-1.5">Alasan Penundaan</label>
                            <select name="on_hold_reason" class="select-itms w-full border-amber-200">
                                <option value="">Pilih alasan...</option>
                                @foreach(\App\Models\TicketStatusLog::HOLD_REASONS as $key => $label)
                                    <option value="{{ $key }}" {{ old('on_hold_reason', $ticket->on_hold_reason) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-amber-800 mb-1.5">Catatan Penundaan</label>
                            <textarea name="on_hold_note" rows="2" class="textarea-itms w-full border-amber-200" placeholder="Detail tambahan (misal: nomor PO, estimasi selesai)">{{ old('on_hold_note', $ticket->on_hold_note) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('tickets.show', $ticket) }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
