<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Laporan Ringkasan Aset</h1>
            <p class="text-xs text-slate-500">Distribusi perangkat berdasarkan status, kategori, dan masa berlaku garansi.</p>
        </div>
        <a href="{{ route('reports.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm self-start sm:self-auto">Ekspor Excel</a>
    </div>

    <div class="flex gap-1 border-b border-slate-200 mb-4">
        <a href="{{ route('reports.tickets') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline -mb-px">Laporan Tiket</a>
        <a href="{{ route('reports.assets') }}" class="px-3.5 py-2 text-xs font-semibold border-b-2 border-blue-600 text-slate-900 no-underline -mb-px">Laporan Aset</a>
        <a href="{{ route('reports.sla') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline -mb-px">Target SLA</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-card-label">Total Aset</span>
            <div class="stat-card-value">{{ $summary['total'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Aktif</span>
            <div class="stat-card-value text-emerald-700">{{ $summary['active'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Dalam Perbaikan</span>
            <div class="stat-card-value text-amber-700">{{ $summary['in_repair'] ?? $summary['maintenance'] ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Pensiun / Nonaktif</span>
            <div class="stat-card-value text-slate-500">{{ $summary['retired'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="panel">
            <div class="panel-header"><div class="panel-title">Aset Berdasarkan Kategori</div></div>
            <div class="p-4">
                @forelse($summary['by_category'] as $cat => $count)
                    <div class="metric-row">
                        <span class="metric-label">{{ $cat }}</span>
                        <span class="metric-value primary">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-slate-400 text-xs py-4 text-center">Belum ada data kategori aset.</p>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel-header"><div class="panel-title">Peringatan Inventaris</div></div>
            <div class="p-4">
                <div class="flex items-center justify-between p-3 rounded border border-amber-200 bg-amber-50">
                    <span class="text-xs font-medium text-amber-900">Garansi Berakhir dalam 30 Hari</span>
                    <span class="font-mono text-sm font-bold text-amber-800 tabular-nums">{{ $summary['warranty_expiring'] }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
