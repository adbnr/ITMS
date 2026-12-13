<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Riwayat Tiket</h1>
            <p class="text-xs text-slate-500">Arsip tiket yang telah diselesaikan (Resolved dan Closed).</p>
        </div>
        <a href="{{ route('tickets.history.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Ekspor Excel
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('tickets.history') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tiket..." class="input-itms w-full sm:w-52">
                <select name="status" class="select-itms">
                    <option value="">Semua Status</option>
                    @foreach(['Resolved', 'Closed'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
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
                <a href="{{ route('tickets.history') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2 no-underline">Reset</a>
            </form>
        </div>
    </div>

    {{-- History Table --}}
    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Judul Kendala</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Pelapor</th>
                        <th>Diselesaikan</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        @php
                            $creatorName = $ticket->creator->name ?? $ticket->reporter->full_name ?? '-';
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap">
                                <a href="{{ route('tickets.show', $ticket) }}" class="link-primary font-mono text-xs font-semibold">{{ $ticket->ticket_number }}</a>
                            </td>
                            <td class="text-slate-900 font-medium">{{ Str::limit($ticket->title, 48) }}</td>
                            <td><span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span></td>
                            <td><span class="badge badge-{{ strtolower(str_replace(' ', '-', $ticket->status)) }}">{{ $ticket->status }}</span></td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded border border-slate-200 bg-slate-50 inline-flex items-center justify-center font-mono text-[10px] font-semibold text-slate-700 shrink-0">
                                        {{ strtoupper(substr($creatorName, 0, 2)) }}
                                    </span>
                                    <span class="text-slate-700">{{ $creatorName }}</span>
                                    @if($ticket->source === 'public')
                                        <span class="px-1.5 py-0.5 rounded border border-amber-200 bg-amber-50 text-amber-700 text-[10px] font-medium">Publik</span>
                                    @endif
                                </div>
                            </td>
                            <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $ticket->resolved_at?->format('d M Y, H:i') ?? '-' }}</td>
                            <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $ticket->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-slate-400 py-10">
                                Tidak ada riwayat tiket ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tickets->withQueryString()->links() }}
    </div>
</x-app-layout>
