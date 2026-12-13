<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Manajemen Insiden</h1>
            <p class="text-xs text-slate-500">Catatan gangguan layanan, insiden sistem, dan analisis akar masalah (RCA).</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('incidents.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Ekspor Excel
            </a>
            <a href="{{ route('incidents.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Laporkan Insiden</a>
        </div>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor Insiden</th>
                        <th>Judul</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Pelapor</th>
                        <th>Waktu Kejadian</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $inc)
                    <tr>
                        <td class="whitespace-nowrap">
                            <a href="{{ route('incidents.show', $inc) }}" class="link-primary font-mono text-xs font-semibold">{{ $inc->incident_number }}</a>
                        </td>
                        <td class="text-slate-900 font-medium">{{ Str::limit($inc->title, 50) }}</td>
                        <td><span class="badge badge-{{ strtolower($inc->severity) }}">{{ $inc->severity }}</span></td>
                        <td>
                            <span class="badge {{ in_array($inc->status, ['Open','Investigating']) ? 'badge-open' : ($inc->status === 'Resolved' ? 'badge-resolved' : 'badge-closed') }}">
                                {{ $inc->status }}
                            </span>
                        </td>
                        <td class="text-slate-700">{{ $inc->reporter->name ?? '-' }}</td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $inc->occurred_at->format('d M Y H:i') }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('incidents.show', $inc) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-400 py-10">Belum ada data insiden ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $incidents->withQueryString()->links() }}
    </div>
</x-app-layout>
