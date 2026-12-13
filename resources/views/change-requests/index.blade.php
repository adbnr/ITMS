<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Permintaan Perubahan (RFC)</h1>
            <p class="text-xs text-slate-500">Pengajuan, persetujuan, dan implementasi perubahan infrastruktur serta sistem TI.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('change-requests.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Ekspor Excel
            </a>
            <a href="{{ route('change-requests.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Permintaan Baru</a>
        </div>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor Perubahan</th>
                        <th>Judul</th>
                        <th>Dampak</th>
                        <th>Status</th>
                        <th>Pemohon</th>
                        <th>Terjadwal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($changeRequests as $cr)
                    <tr>
                        <td class="whitespace-nowrap">
                            <a href="{{ route('change-requests.show', $cr) }}" class="link-primary font-mono text-xs font-semibold">{{ $cr->change_number }}</a>
                        </td>
                        <td class="text-slate-900 font-medium">{{ Str::limit($cr->title, 50) }}</td>
                        <td>
                            <span class="badge badge-{{ $cr->impact === 'High' ? 'critical' : ($cr->impact === 'Medium' ? 'medium' : 'low') }}">{{ $cr->impact }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ strtolower(str_replace(' ', '-', $cr->status)) === 'draft' ? 'closed' : (strtolower($cr->status) === 'approved' ? 'active' : (strtolower($cr->status) === 'implemented' ? 'resolved' : 'open')) }}">{{ $cr->status }}</span>
                        </td>
                        <td class="text-slate-700">{{ $cr->requester->name ?? '-' }}</td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $cr->scheduled_date?->format('d M Y') ?? '-' }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('change-requests.show', $cr) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-400 py-10">Belum ada permintaan perubahan ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $changeRequests->withQueryString()->links() }}
    </div>
</x-app-layout>
