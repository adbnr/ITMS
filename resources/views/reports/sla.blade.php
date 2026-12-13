<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Laporan Performa SLA</h1>
            <p class="text-xs text-slate-500">Ringkasan kepatuhan Service Level Agreement (SLA) dan target respons.</p>
        </div>
        <a href="{{ route('reports.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm self-start sm:self-auto">Ekspor Excel</a>
    </div>

    <div class="flex gap-1 border-b border-slate-200 mb-4">
        <a href="{{ route('reports.tickets') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline -mb-px">Laporan Tiket</a>
        <a href="{{ route('reports.assets') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline -mb-px">Laporan Aset</a>
        <a href="{{ route('reports.sla') }}" class="px-3.5 py-2 text-xs font-semibold border-b-2 border-blue-600 text-slate-900 no-underline -mb-px">Target SLA</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-card-label">Total Diselesaikan</span>
            <div class="stat-card-value">{{ $sla['total'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Memenuhi SLA</span>
            <div class="stat-card-value text-emerald-700">{{ $sla['met_sla'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Melewati Batas</span>
            <div class="stat-card-value text-rose-700">{{ $sla['breached_sla'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-card-label">Tingkat Kepatuhan</span>
            <div class="stat-card-value">{{ $sla['compliance_rate'] }}%</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header"><div class="panel-title">Standar Target SLA</div></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tingkat Prioritas</th>
                        <th>Target Waktu Penyelesaian</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><span class="badge badge-critical">Critical</span></td><td class="font-mono text-xs tabular-nums">4 jam</td></tr>
                    <tr><td><span class="badge badge-high">High</span></td><td class="font-mono text-xs tabular-nums">8 jam</td></tr>
                    <tr><td><span class="badge badge-medium">Medium</span></td><td class="font-mono text-xs tabular-nums">24 jam</td></tr>
                    <tr><td><span class="badge badge-low">Low</span></td><td class="font-mono text-xs tabular-nums">48 jam</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
