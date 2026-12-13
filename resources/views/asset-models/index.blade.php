<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Model Perangkat</h1>
            <p class="text-xs text-slate-500">Katalog model perangkat keras beserta pabrikan dan standar garansi.</p>
        </div>
        <a href="{{ route('asset-models.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Model Baru</a>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Model</th>
                        <th>Pabrikan</th>
                        <th>Kategori</th>
                        <th>Garansi Bawaan</th>
                        <th>Jumlah Aset</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($models as $m)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $m->model_name }}</td>
                        <td>{{ $m->manufacturer->name ?? '-' }}</td>
                        <td>{{ $m->category->name ?? '-' }}</td>
                        <td class="font-mono text-xs tabular-nums">{{ $m->default_warranty_months ? $m->default_warranty_months . ' bln' : '-' }}</td>
                        <td><span class="badge badge-open tabular-nums">{{ $m->assets_count }}</span></td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('asset-models.edit', $m) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('asset-models.destroy', $m) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus model perangkat ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-slate-400 py-10">Belum ada model perangkat ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $models->links() }}
    </div>
</x-app-layout>
