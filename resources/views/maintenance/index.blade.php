<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Jadwal Pemeliharaan TI</h1>
            <p class="text-xs text-slate-500">Jadwal pemeliharaan preventif, korektif, dan perawatan aset berkala.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('maintenance.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Ekspor Excel
            </a>
            <a href="{{ route('maintenance.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Jadwal Baru</a>
        </div>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Pekerjaan</th>
                        <th>Jenis</th>
                        <th>Kode Aset</th>
                        <th>Status</th>
                        <th>Terjadwal</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $s)
                    <tr>
                        <td><a href="{{ route('maintenance.show', $s) }}" class="link-primary font-medium">{{ $s->title }}</a></td>
                        <td class="text-slate-700">{{ $s->maintenance_type }}</td>
                        <td class="font-mono text-xs text-slate-600">{{ $s->asset->asset_code ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $s->status === 'Completed' ? 'badge-resolved' : ($s->status === 'Cancelled' ? 'badge-closed' : ($s->status === 'In Progress' ? 'badge-in-progress' : 'badge-open')) }}">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $s->scheduled_date->format('d M Y') }}</td>
                        <td class="text-slate-700">{{ $s->assignee->name ?? '-' }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('maintenance.show', $s) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-400 py-10">Belum ada jadwal pemeliharaan ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $schedules->withQueryString()->links() }}
    </div>
</x-app-layout>
