<x-app-layout>
    {{-- Page Title Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ringkasan Operasional TI</h1>
            <p class="text-xs text-slate-500">Pemantauan tiket layanan, kepatuhan SLA, insiden terbuka, dan inventaris perangkat.</p>
        </div>
        <div class="text-xs font-mono text-slate-400 tabular-nums">
            Pembaruan: {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    {{-- ─── KPI Summary Row (4 Kolom Rapat, Tabular Nums, Tanpa Kotak Ikon Pastel) ─── --}}
    <div class="stats-grid">
        {{-- Tiket Aktif --}}
        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <span class="stat-card-label">Tiket Aktif</span>
                @if($stats['overdue_tickets'] > 0)
                    <span class="badge badge-critical tabular-nums">{{ $stats['overdue_tickets'] }} Terlambat</span>
                @else
                    <span class="badge badge-resolved">Sesuai SLA</span>
                @endif
            </div>
            <div class="stat-card-value">{{ $stats['open_tickets'] }}</div>
            <div class="stat-card-trend {{ $stats['overdue_tickets'] > 0 ? 'down' : 'up' }}">
                @if($stats['overdue_tickets'] > 0)
                    <span>{{ $stats['overdue_tickets'] }} tiket melewati batas waktu SLA</span>
                @else
                    <span>Tidak ada tiket melewati batas SLA</span>
                @endif
            </div>
        </div>

        {{-- Total Aset --}}
        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <span class="stat-card-label">Total Aset TI</span>
                <span class="font-mono text-[11px] text-slate-400 tabular-nums">
                    {{ $stats['total_assets'] > 0 ? round(($stats['active_assets'] / $stats['total_assets']) * 100) : 0 }}% Aktif
                </span>
            </div>
            <div class="stat-card-value">{{ $stats['total_assets'] }}</div>
            <div class="stat-card-trend up">
                <span>{{ $stats['active_assets'] }} perangkat berstatus aktif</span>
            </div>
        </div>

        {{-- Insiden Terbuka --}}
        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <span class="stat-card-label">Insiden Terbuka</span>
                @if($stats['open_incidents'] > 0)
                    <span class="badge badge-high">Perlu Penanganan</span>
                @else
                    <span class="badge badge-closed">Nihil</span>
                @endif
            </div>
            <div class="stat-card-value">{{ $stats['open_incidents'] }}</div>
            <div class="stat-card-trend {{ $stats['open_incidents'] > 0 ? 'down' : 'text-slate-500' }}">
                <span>{{ $stats['upcoming_maintenance'] }} jadwal pemeliharaan (7 hari)</span>
            </div>
        </div>

        {{-- Kepatuhan SLA --}}
        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <span class="stat-card-label">Kepatuhan SLA</span>
                <span class="badge {{ $slaPerformance['compliance_rate'] >= 80 ? 'badge-resolved' : 'badge-critical' }}">
                    {{ $slaPerformance['compliance_rate'] >= 80 ? 'Optimal' : 'Di Bawah Target' }}
                </span>
            </div>
            <div class="stat-card-value">{{ $slaPerformance['compliance_rate'] }}%</div>
            <div class="stat-card-trend {{ $slaPerformance['compliance_rate'] >= 80 ? 'up' : 'down' }}">
                <span>{{ $slaPerformance['met_sla'] }} dari {{ $slaPerformance['total'] }} tiket memenuhi SLA</span>
            </div>
        </div>
    </div>

    {{-- ─── Panels Row (Performa SLA & Ringkasan Aset) ─── --}}
    <div class="panel-grid">
        {{-- Performa SLA --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Performa SLA</div>
                @if(auth()->user()->hasAnyRole(['admin', 'manager']))
                    <a href="{{ route('reports.tickets') }}" class="panel-subtitle">Lihat Laporan →</a>
                @endif
            </div>
            <div class="panel-body">
                <div class="progress-bar-container">
                    <div class="progress-bar-label">
                        <span>Tingkat Kepatuhan Penyelesaian</span>
                        <strong>{{ $slaPerformance['compliance_rate'] }}%</strong>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: {{ $slaPerformance['compliance_rate'] }}%"></div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="metric-row">
                        <span class="metric-label">Total Tiket Diselesaikan</span>
                        <span class="metric-value primary">{{ $slaPerformance['total'] }}</span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-600"></span>
                            Memenuhi SLA
                        </span>
                        <span class="metric-value green">{{ $slaPerformance['met_sla'] }}</span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-rose-600"></span>
                            Melewati Batas SLA
                        </span>
                        <span class="metric-value red">{{ $slaPerformance['breached_sla'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Aset --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Ringkasan Inventaris Aset</div>
                @if(auth()->user()->hasAnyRole(['admin', 'it-staff']))
                    <a href="{{ route('assets.index') }}" class="panel-subtitle">Lihat Semua →</a>
                @endif
            </div>
            <div class="panel-body">
                @php
                    $totalAssetSummary = max($assetSummary['active'] + $assetSummary['in_repair'] + $assetSummary['retired'], 1);
                    $pctActive = round(($assetSummary['active'] / $totalAssetSummary) * 100);
                    $pctRepair = round(($assetSummary['in_repair'] / $totalAssetSummary) * 100);
                    $pctRetired = max(0, 100 - $pctActive - $pctRepair);
                @endphp

                {{-- Komposisi Distribusi Aset (Segmented Bar Bersih) --}}
                <div class="mb-4">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                        <span>Distribusi Status Perangkat</span>
                        <span class="font-mono tabular-nums text-slate-700">{{ $assetSummary['active'] + $assetSummary['in_repair'] + $assetSummary['retired'] }} unit</span>
                    </div>
                    <div class="h-2.5 w-full rounded bg-slate-100 overflow-hidden flex gap-0.5">
                        @if($assetSummary['active'] > 0)
                            <div class="h-full bg-emerald-600" style="width: {{ $pctActive }}%" title="Aktif: {{ $assetSummary['active'] }}"></div>
                        @endif
                        @if($assetSummary['in_repair'] > 0)
                            <div class="h-full bg-amber-500" style="width: {{ $pctRepair }}%" title="Dalam Perbaikan: {{ $assetSummary['in_repair'] }}"></div>
                        @endif
                        @if($assetSummary['retired'] > 0)
                            <div class="h-full bg-slate-400" style="width: {{ $pctRetired }}%" title="Pensiun: {{ $assetSummary['retired'] }}"></div>
                        @endif
                    </div>
                </div>

                <div>
                    <div class="metric-row">
                        <span class="metric-label flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-600"></span>
                            Aktif Beroperasi
                        </span>
                        <span class="metric-value green">{{ $assetSummary['active'] }}</span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                            Dalam Perbaikan
                        </span>
                        <span class="metric-value orange">{{ $assetSummary['in_repair'] }}</span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-slate-400"></span>
                            Tidak Aktif / Pensiun
                        </span>
                        <span class="metric-value muted">{{ $assetSummary['retired'] }}</span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label">Garansi Berakhir (30 Hari)</span>
                        <span class="metric-value {{ $assetSummary['warranty_expiring'] > 0 ? 'orange' : 'muted' }}">{{ $assetSummary['warranty_expiring'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Tabel Tiket Terbaru (Compact Enterprise Table) ─── --}}
    <div class="panel">
        <div class="panel-header">
            <div class="flex items-center gap-2">
                <div class="panel-title">Tiket Terbaru</div>
                <span class="text-xs text-slate-400 hidden sm:inline">· Permintaan dukungan terkini</span>
            </div>
            <a href="{{ route('tickets.index') }}" class="panel-subtitle">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Judul Kendala</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Pelapor</th>
                        <th>Dibuat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTickets as $ticket)
                        @php
                            $creatorName = $ticket->creator->name ?? $ticket->reporter->full_name ?? '-';
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap">
                                <a href="{{ route('tickets.show', $ticket) }}" class="link-primary font-mono text-xs font-semibold">
                                    {{ $ticket->ticket_number }}
                                </a>
                            </td>
                            <td class="text-slate-900 font-medium">
                                {{ Str::limit($ticket->title, 50) }}
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower($ticket->priority) }}">
                                    {{ $ticket->priority }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $ticket->status)) }}">
                                    {{ $ticket->status }}
                                </span>
                            </td>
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
                            <td class="font-mono text-xs text-slate-500 whitespace-nowrap tabular-nums">
                                {{ $ticket->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('tickets.show', $ticket) }}"
                                   class="btn-itms btn-itms-secondary btn-itms-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-slate-400 py-8">
                                Belum ada tiket masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
