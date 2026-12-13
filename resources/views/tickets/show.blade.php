<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-mono text-lg font-bold tracking-tight text-slate-900">{{ $ticket->ticket_number }}</h1>
                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $ticket->status)) }}">{{ $ticket->status }}</span>
                <span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span>
            </div>
            <p class="text-sm text-slate-600 mt-0.5">{{ $ticket->title }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('tickets.edit', $ticket) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
            @if($ticket->status !== 'Closed')
                @if($ticket->status === 'On Hold')
                <form method="POST" action="{{ route('tickets.resume', $ticket) }}" class="inline">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-secondary btn-itms-sm text-blue-700 border-blue-200 bg-blue-50 hover:bg-blue-100">Lanjutkan</button>
                </form>
                @elseif($ticket->status !== 'Resolved')
                <button type="button" onclick="document.getElementById('hold-modal').style.display='flex'" class="btn-itms btn-itms-secondary btn-itms-sm text-amber-800 border-amber-200 bg-amber-50 hover:bg-amber-100">Tunda (On Hold)</button>
                @endif
                @if($ticket->status !== 'Resolved')
                <form method="POST" action="{{ route('tickets.resolve', $ticket) }}" class="inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="resolution_note" value="Diselesaikan melalui aksi cepat">
                    <button type="submit" class="btn-itms btn-itms-secondary btn-itms-sm text-emerald-700 border-emerald-200 bg-emerald-50 hover:bg-emerald-100">Selesaikan</button>
                </form>
                @endif
                <form method="POST" action="{{ route('tickets.complete', $ticket) }}" class="inline">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm" onclick="return confirm('Tandai tiket ini sebagai selesai dan tutup?')">
                        Tutup Tiket
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Main Content --}}
        <div class="lg:col-span-8 space-y-4">
            {{-- Description --}}
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Deskripsi Kendala</div></div>
                <div class="panel-body">
                    <div class="text-sm text-slate-700 leading-relaxed">{!! nl2br(e($ticket->description)) !!}</div>
                    @if($ticket->resolution_note)
                        <div class="mt-4 p-3 rounded-md bg-emerald-50 border border-emerald-200">
                            <div class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Catatan Penyelesaian</div>
                            <p class="text-sm text-emerald-900 mt-1">{{ $ticket->resolution_note }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Ticket Attachments --}}
            @if($ticket->attachments->isNotEmpty())
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Lampiran (<span class="tabular-nums">{{ $ticket->attachments->count() }}</span>)</div></div>
                <div class="panel-body">
                    @include('tickets.partials.attachments', ['attachments' => $ticket->attachments])
                </div>
            </div>
            @endif

            {{-- Comments --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Diskusi & Catatan (<span class="tabular-nums">{{ $ticket->comments->count() }}</span>)</div>
                </div>
                <div class="panel-body">
                    @if($ticket->comments->isNotEmpty())
                        <div class="space-y-2.5 mb-4">
                            @foreach($ticket->comments as $comment)
                            <div class="border-l-2 pl-3.5 py-2 rounded-r {{ $comment->is_internal ? 'border-amber-500 bg-amber-50/70' : 'border-slate-300 bg-slate-50/60' }}">
                                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                                    <span class="font-semibold text-slate-900">{{ $comment->user->name }}</span>
                                    <span class="font-mono text-[11px]">
                                        {{ $comment->created_at->diffForHumans() }}
                                        @if($comment->is_internal)
                                            <span class="ml-1 px-1.5 py-0.5 rounded border border-amber-200 bg-amber-100 text-amber-800 font-sans text-[10px] font-semibold">Internal</span>
                                        @endif
                                    </span>
                                </div>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $comment->body }}</p>
                                @if($comment->attachments->isNotEmpty())
                                    <div class="mt-2.5">
                                        @include('tickets.partials.attachments', ['attachments' => $comment->attachments])
                                    </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="{{ $ticket->comments->isNotEmpty() ? 'border-t border-slate-200 pt-4' : '' }}">
                        @csrf
                        <textarea name="body" rows="3" placeholder="Tambahkan komentar atau pembaruan penanganan..." required class="textarea-itms w-full"></textarea>
                        <div class="flex items-center justify-between mt-2.5">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                                <input type="checkbox" name="is_internal" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                                <span>Catatan internal (tidak terlihat oleh pelapor)</span>
                            </label>
                            <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm">Kirim Komentar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar Metadata --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Detail Tiket</div></div>
                <div class="divide-y divide-slate-100 text-xs">
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Status</span>
                        <span class="badge badge-{{ strtolower(str_replace(' ', '-', $ticket->status)) }}">{{ $ticket->status }}</span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Prioritas</span>
                        <span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-medium text-slate-900">{{ $ticket->category->name ?? '-' }}</span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Dibuat Oleh</span>
                        <span class="font-medium text-slate-900">
                            {{ $ticket->creator->name ?? $ticket->reporter->full_name ?? '-' }}
                            @if($ticket->source === 'public')
                                <span class="ml-1 px-1.5 py-0.5 rounded border border-amber-200 bg-amber-50 text-amber-700 text-[10px] font-medium">Publik</span>
                            @endif
                        </span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Teknisi</span>
                        <span class="font-medium text-slate-900">{{ $ticket->assignee->name ?? 'Belum ditugaskan' }}</span>
                    </div>
                    <div class="px-4 py-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Batas SLA</span>
                            <div id="sla-display-{{ $ticket->id }}" class="flex items-center gap-1.5">
                                <span class="font-mono tabular-nums {{ $ticket->isOverdue() ? 'text-rose-700 font-semibold' : 'text-slate-900 font-medium' }}">
                                    {{ $ticket->sla_deadline?->format('d M Y H:i') ?? '-' }}
                                </span>
                                <button type="button" onclick="toggleSlaEdit({{ $ticket->id }}, true)" title="Ubah Batas SLA"
                                        class="p-1 rounded text-slate-400 hover:text-slate-900 hover:bg-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div id="sla-form-{{ $ticket->id }}" style="display: none;" class="mt-2">
                            <form method="POST" action="{{ route('tickets.update-sla', $ticket) }}" class="space-y-2">
                                @csrf @method('PATCH')
                                <input type="datetime-local" name="sla_deadline" value="{{ $ticket->sla_deadline?->format('Y-m-d\TH:i') }}" required class="input-itms w-full font-mono text-xs">
                                <div class="flex gap-1.5">
                                    <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm flex-1">Simpan</button>
                                    <button type="button" onclick="toggleSlaEdit({{ $ticket->id }}, false)" class="btn-itms btn-itms-secondary btn-itms-sm flex-1">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Dibuat</span>
                        <span class="font-mono tabular-nums text-slate-700">{{ $ticket->created_at->format('d M Y H:i') }}</span>
                    </div>
                    @if($ticket->resolved_at)
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Diselesaikan</span>
                        <span class="font-mono tabular-nums text-emerald-700 font-medium">{{ $ticket->resolved_at->format('d M Y H:i') }}</span>
                    </div>
                    @endif
                    @if($ticket->closedByUser)
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Ditutup Oleh</span>
                        <span class="font-medium text-slate-900">{{ $ticket->closedByUser->name }}</span>
                    </div>
                    @endif
                    @if($ticket->total_hold_minutes > 0)
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">Total Durasi Tunda</span>
                        <span class="font-mono tabular-nums text-slate-900">
                            @if($ticket->total_hold_minutes >= 60)
                                {{ floor($ticket->total_hold_minutes / 60) }}j {{ $ticket->total_hold_minutes % 60 }}m
                            @else
                                {{ $ticket->total_hold_minutes }}m
                            @endif
                        </span>
                    </div>
                    @endif
                    @if($ticket->total_hold_minutes > 0 && $ticket->sla_deadline)
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-500">SLA Efektif</span>
                        <span class="font-mono tabular-nums font-semibold {{ $ticket->isOverdue() ? 'text-rose-700' : 'text-emerald-700' }}">
                            {{ $ticket->getEffectiveSlaDeadline()->format('d M Y H:i') }}
                        </span>
                    </div>
                    @endif
                </div>

                @if($ticket->reporter)
                <div class="border-t border-slate-200 px-4 py-3 bg-slate-50/50 space-y-1.5 text-xs">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Data Pelapor Publik</div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Nama</span>
                        <span class="font-semibold text-slate-900">{{ $ticket->reporter->full_name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Departemen</span>
                        <span class="text-slate-700">{{ $ticket->reporter->department ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Email</span>
                        <span class="text-slate-700 break-all text-right">{{ $ticket->reporter->email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">WhatsApp</span>
                        @if($ticket->reporter->whatsapp)
                            @php
                                $wa = $ticket->reporter->whatsapp;
                                $waInt = preg_replace('/^\+?0/', '62', preg_replace('/[\s\-()]/', '', $wa));
                            @endphp
                            <a href="https://wa.me/{{ $waInt }}" target="_blank" rel="noopener noreferrer" class="font-mono text-emerald-700 font-medium hover:underline no-underline">
                                {{ $wa }}
                            </a>
                        @else
                            <span class="text-slate-700">-</span>
                        @endif
                    </div>
                </div>
                @endif

                @if($ticket->isOnHold())
                <div class="m-3 p-3 rounded-md bg-amber-50 border border-amber-200 text-xs">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-amber-800">Tiket Ditunda (On Hold)</div>
                    <div class="font-semibold text-amber-900 mt-1">{{ $ticket->getHoldReasonLabel() }}</div>
                    @if($ticket->on_hold_note)
                        <div class="text-amber-800 mt-1 leading-relaxed">{{ $ticket->on_hold_note }}</div>
                    @endif
                    <div class="font-mono text-[11px] text-amber-700 mt-1.5">
                        Sejak {{ $ticket->on_hold_at?->format('d M Y, H:i') ?? '-' }}
                        @if($ticket->on_hold_at) ({{ $ticket->on_hold_at->diffForHumans() }}) @endif
                    </div>
                </div>
                @endif
            </div>

            {{-- Assign Form --}}
            @if($ticket->status !== 'Closed')
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Penugasan Teknisi</div></div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="space-y-2.5">
                        @csrf @method('PATCH')
                        <select name="assigned_to" required class="select-itms w-full">
                            <option value="">Pilih teknisi...</option>
                            @php
                                $technicians = \App\Models\User::whereHas('roles', fn($q) => $q->whereIn('slug', ['admin', 'it-staff']))->get();
                            @endphp
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}" {{ $ticket->assigned_to == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-itms btn-itms-primary w-full">Tugaskan Teknisi</button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Status Log Timeline --}}
    @if($ticket->statusLogs->isNotEmpty())
    <div class="mt-4">
        <div class="panel">
            <div class="panel-header"><div class="panel-title">Riwayat Perubahan Status</div></div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-40">Waktu</th>
                            <th>Perubahan</th>
                            <th>Alasan</th>
                            <th>Catatan</th>
                            <th>Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ticket->statusLogs as $log)
                        <tr>
                            <td class="font-mono text-xs text-slate-500 whitespace-nowrap tabular-nums">{{ $log->changed_at->format('d M Y, H:i') }}</td>
                            <td>
                                @if($log->old_status)
                                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $log->old_status)) }}">{{ $log->old_status }}</span>
                                <span class="text-slate-400 mx-1">→</span>
                                @endif
                                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $log->new_status)) }}">{{ $log->new_status }}</span>
                            </td>
                            <td class="text-xs">{{ $log->hold_reason_label !== '-' ? $log->hold_reason_label : '-' }}</td>
                            <td class="text-xs text-slate-600 max-w-xs truncate">{{ $log->note ?? '-' }}</td>
                            <td class="text-xs text-slate-700">{{ $log->changedByUser->name ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Hold Modal --}}
    <div id="hold-modal" style="display: none;" class="fixed inset-0 bg-slate-900/40 z-50 items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-lg p-5 w-full max-w-md">
            <h3 class="text-sm font-semibold text-slate-900">Tunda Tiket (On Hold)</h3>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Penghitungan waktu SLA akan dijeda selama tiket berstatus On Hold.</p>
            <form method="POST" action="{{ route('tickets.hold', $ticket) }}" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Alasan <span class="text-rose-600">*</span></label>
                    <select name="on_hold_reason" required class="select-itms w-full">
                        <option value="">Pilih alasan...</option>
                        @foreach(\App\Models\TicketStatusLog::HOLD_REASONS as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Catatan</label>
                    <textarea name="on_hold_note" rows="3" placeholder="Detail tambahan (nomor PO, estimasi waktu, dll.)" class="textarea-itms w-full"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('hold-modal').style.display='none'" class="btn-itms btn-itms-secondary">Batal</button>
                    <button type="submit" class="btn-itms btn-itms-primary">Simpan Status On Hold</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
function toggleSlaEdit(ticketId, show) {
    document.getElementById('sla-display-' + ticketId).style.display = show ? 'none' : 'flex';
    document.getElementById('sla-form-' + ticketId).style.display   = show ? 'block' : 'none';
}
</script>
