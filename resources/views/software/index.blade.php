<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Perangkat Lunak</h1>
            <p class="text-xs text-slate-500">Katalog aplikasi dan vendor perangkat lunak terdaftar.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('licenses.index') }}" class="btn-itms btn-itms-secondary btn-itms-sm">Lihat Lisensi</a>
            <a href="{{ route('software.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Perangkat Lunak Baru</a>
        </div>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Perangkat Lunak</th>
                        <th>Vendor</th>
                        <th>Versi</th>
                        <th>Kategori</th>
                        <th>Lisensi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($software as $s)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $s->software_name }}</td>
                        <td>{{ $s->vendor ?? '-' }}</td>
                        <td class="font-mono text-xs">{{ $s->version ?? '-' }}</td>
                        <td>{{ $s->category ?? '-' }}</td>
                        <td><span class="badge badge-open tabular-nums">{{ $s->licenses_count }}</span></td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('software.edit', $s) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('software.destroy', $s) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus perangkat lunak ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-slate-400 py-10">Belum ada data perangkat lunak.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $software->links() }}
    </div>
</x-app-layout>
