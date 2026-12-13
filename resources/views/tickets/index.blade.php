<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tiket Aktif</h1>
            <p class="text-xs text-slate-500">Daftar permintaan dukungan aktif (Open, In Progress, dan On Hold).</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('tickets.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Ekspor Excel
            </a>
            <a href="{{ route('tickets.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tiket Baru
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('tickets.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor atau judul tiket..." class="input-itms w-full sm:w-56">
                <select name="priority" class="select-itms">
                    <option value="">Semua Prioritas</option>
                    @foreach(['Low', 'Medium', 'High', 'Critical'] as $p)
                        <option value="{{ $p }}" {{ request('priority') == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
                <select name="category_id" class="select-itms">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm h-9 px-3.5">Terapkan</button>
                <a href="{{ route('tickets.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2 no-underline">Reset</a>
            </form>
        </div>
    </div>

    {{-- Tickets Table --}}
    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Judul Kendala</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Teknisi</th>
                        <th>Batas SLA</th>
                        <th>Dibuat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td class="whitespace-nowrap">
                            <a href="{{ route('tickets.show', $ticket) }}" class="link-primary font-mono text-xs font-semibold">{{ $ticket->ticket_number }}</a>
                        </td>
                        <td class="text-slate-900 font-medium">{{ Str::limit($ticket->title, 48) }}</td>
                        <td><span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span></td>
                        <td>
                            <span class="badge badge-{{ strtolower(str_replace(' ', '-', $ticket->status)) }}">{{ $ticket->status }}</span>
                            @if($ticket->isOnHold())
                                <div class="text-[11px] text-amber-800 mt-0.5">{{ $ticket->getHoldReasonLabel() }}</div>
                            @endif
                        </td>
                        <td class="text-slate-700">{{ $ticket->assignee->name ?? '-' }}</td>
                        <td class="font-mono text-xs tabular-nums whitespace-nowrap {{ $ticket->isOverdue() ? 'text-rose-700 font-semibold' : 'text-slate-500' }}">
                            {{ $ticket->sla_deadline?->format('d M H:i') ?? '-' }}
                        </td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $ticket->created_at->format('d M Y') }}</td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @if($ticket->status !== 'Closed')
                                <form method="POST" action="{{ route('tickets.complete', $ticket) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-itms btn-itms-secondary btn-itms-sm text-emerald-700 hover:bg-emerald-50 hover:border-emerald-200" onclick="return confirm('Tandai tiket ini selesai?')">
                                        Selesaikan
                                    </button>
                                </form>
                                @endif
                                @if(auth()->user()->hasRole('admin'))
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="inline"
                                      onsubmit="return confirm('Hapus tiket {{ $ticket->ticket_number }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-slate-400 py-10">
                            Tidak ada tiket aktif ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tickets->withQueryString()->links() }}
    </div>
</x-app-layout>
