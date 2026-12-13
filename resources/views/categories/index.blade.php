<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Kategori Tiket & Aset</h1>
            <p class="text-xs text-slate-500">Pengaturan klasifikasi kategori untuk tiket bantuan dan inventaris aset.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Tambah Kategori</a>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Tipe</th>
                        <th>Ikon</th>
                        <th>Deskripsi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $cat->name }}</td>
                        <td><span class="badge {{ $cat->type === 'ticket' ? 'badge-open' : 'badge-closed' }}">{{ $cat->type === 'ticket' ? 'Tiket' : 'Aset' }}</span></td>
                        <td class="font-mono text-xs text-slate-600">{{ $cat->icon ?? '-' }}</td>
                        <td class="text-slate-600">{{ $cat->description ?? '-' }}</td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('categories.edit', $cat) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus kategori ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-slate-400 py-10">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
</x-app-layout>
