<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Laporan Tiket & SLA</h1>
            <p class="text-xs text-slate-500">Analisis volume permintaan dukungan dan kepatuhan target SLA.</p>
        </div>
        <a href="{{ route('reports.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            Ekspor Excel
        </a>
    </div>

    {{-- Sub-navigasi Laporan --}}
    <div class="flex gap-1 border-b border-slate-200 mb-4">
        <a href="{{ route('reports.tickets') }}" class="px-3.5 py-2 text-xs font-semibold border-b-2 border-blue-600 text-slate-900 no-underline -mb-px">Laporan Tiket</a>
        <a href="{{ route('reports.assets') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline -mb-px">Laporan Aset</a>
        <a href="{{ route('reports.sla') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline -mb-px">Target SLA</a>
    </div>

    {{-- KPI Ringkas SLA --}}
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-card-label">Total Diselesaikan</span>
            <div class="stat-card-value">{{ $slaPerformance['total'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Memenuhi SLA</span>
            <div class="stat-card-value text-emerald-700">{{ $slaPerformance['met_sla'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Melewati Batas SLA</span>
            <div class="stat-card-value text-rose-700">{{ $slaPerformance['breached_sla'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Tingkat Kepatuhan</span>
            <div class="stat-card-value">{{ $slaPerformance['compliance_rate'] }}%</div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('reports.tickets') }}" class="flex flex-wrap items-center gap-2">
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="input-itms font-mono text-xs" title="Tanggal Mulai">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="input-itms font-mono text-xs" title="Tanggal Akhir">
                <select name="priority" class="select-itms">
                    <option value="">Semua Prioritas</option>
                    @foreach(['Low','Medium','High','Critical'] as $p)<option value="{{ $p }}" {{ ($filters['priority'] ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                </select>
                <select name="status" class="select-itms">
                    <option value="">Semua Status</option>
                    @foreach(['Open','In Progress','Resolved','Closed'] as $s)<option value="{{ $s }}" {{ ($filters['status'] ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                </select>
                <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm h-9 px-3.5">Terapkan</button>
                <a href="{{ route('reports.tickets') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2 no-underline">Reset</a>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Judul</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="text-center">Status SLA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $t)
                    <tr>
                        <td class="font-mono text-xs font-semibold text-slate-900">{{ $t->ticket_number }}</td>
                        <td class="text-slate-800">{{ Str::limit($t->title, 48) }}</td>
                        <td><span class="badge badge-{{ strtolower($t->priority) }}">{{ $t->priority }}</span></td>
                        <td><span class="badge badge-{{ strtolower(str_replace(' ', '-', $t->status)) }}">{{ $t->status }}</span></td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums">{{ $t->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            @if($t->resolved_at && $t->sla_deadline)
                                <span class="badge {{ $t->resolved_at <= $t->sla_deadline ? 'badge-resolved' : 'badge-critical' }}">
                                    {{ $t->resolved_at <= $t->sla_deadline ? 'Sesuai' : 'Terlambat' }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-slate-400 py-10">Tidak ada data tiket ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tickets->withQueryString()->links() }}
    </div>
</x-app-layout>
