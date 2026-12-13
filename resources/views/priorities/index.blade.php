<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Prioritas Tiket & SLA</h1>
            <p class="text-xs text-slate-500">Konfigurasi tingkat prioritas dan target waktu penyelesaian (SLA).</p>
        </div>
        <a href="{{ route('priorities.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Tambah Prioritas</a>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Prioritas</th>
                        <th>Deskripsi</th>
                        <th>Target SLA</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($priorities as $p)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $p->name }}</td>
                        <td class="text-slate-600">{{ $p->description ?? '-' }}</td>
                        <td class="font-mono text-xs tabular-nums">{{ $p->sla_hours }} jam</td>
                        <td class="font-mono text-xs tabular-nums">{{ $p->sort_order }}</td>
                        <td>
                            <span class="badge {{ $p->is_active ? 'badge-active' : 'badge-closed' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('priorities.edit', $p) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('priorities.destroy', $p) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus prioritas ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-slate-400 py-10">Belum ada prioritas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $priorities->links() }}
    </div>
</x-app-layout>
