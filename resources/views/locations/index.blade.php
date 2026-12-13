<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Lokasi Penempatan</h1>
            <p class="text-xs text-slate-500">Hierarki lokasi fisik aset (lokasi, gedung, lantai, dan ruangan).</p>
        </div>
        <a href="{{ route('locations.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Lokasi Baru</a>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Lokasi</th>
                        <th>Tipe</th>
                        <th>Induk</th>
                        <th>Jumlah Aset</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations as $loc)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $loc->name }}</td>
                        <td><span class="badge badge-open capitalize">{{ $loc->type }}</span></td>
                        <td>{{ $loc->parent?->name ?? '-' }}</td>
                        <td class="font-mono text-xs tabular-nums">{{ $loc->assets_count }}</td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('locations.edit', $loc) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('locations.destroy', $loc) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus lokasi ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @if($loc->children->count())
                        @foreach($loc->children as $child)
                        <tr class="bg-slate-50/60">
                            <td class="pl-8 text-slate-700"><span class="text-slate-400 mr-1.5">↳</span>{{ $child->name }}</td>
                            <td><span class="badge badge-closed capitalize">{{ $child->type }}</span></td>
                            <td class="text-xs">{{ $loc->name }}</td>
                            <td class="font-mono text-xs tabular-nums">{{ $child->assets_count ?? 0 }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('locations.edit', $child) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                    <form method="POST" action="{{ route('locations.destroy', $child) }}" class="inline">@csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus lokasi ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                    @empty
                    <tr><td colspan="5" class="text-center text-slate-400 py-10">Belum ada data lokasi ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $locations->links() }}
    </div>
</x-app-layout>
