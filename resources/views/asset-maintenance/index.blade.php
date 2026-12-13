<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Pemeliharaan Aset</h1>
            <p class="text-xs text-slate-500">Catatan perbaikan, peningkatan perangkat, dan inspeksi aset.</p>
        </div>
        <a href="{{ route('asset-maintenance.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Catat Pemeliharaan</a>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Aset</th>
                        <th>Jenis</th>
                        <th>Vendor</th>
                        <th>Biaya</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenance as $m)
                    <tr>
                        <td><a href="{{ route('assets.show', $m->asset_id) }}" class="link-primary font-medium">{{ $m->asset->name ?? '-' }}</a></td>
                        <td class="text-slate-800">{{ $m->maintenance_type }}</td>
                        <td>{{ $m->vendor ?? '-' }}</td>
                        <td class="font-mono text-xs tabular-nums">{{ $m->cost ? 'Rp ' . number_format($m->cost, 0, ',', '.') : '-' }}</td>
                        <td class="font-mono text-xs tabular-nums whitespace-nowrap">{{ $m->start_date->format('d M Y') }}</td>
                        <td class="font-mono text-xs tabular-nums whitespace-nowrap">{{ $m->end_date?->format('d M Y') ?? '-' }}</td>
                        <td>@php $mc = match($m->status) { 'Completed' => 'badge-active', 'In Progress' => 'badge-in-progress', default => 'badge-open' }; @endphp <span class="badge {{ $mc }}">{{ $m->status }}</span></td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('asset-maintenance.edit', $m) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('asset-maintenance.destroy', $m) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus catatan pemeliharaan ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-slate-400 py-10">Belum ada catatan pemeliharaan aset.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $maintenance->links() }}
    </div>
</x-app-layout>
