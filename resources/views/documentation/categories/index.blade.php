<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Kategori Dokumentasi</h1>
            <p class="text-xs text-slate-500">Pengaturan kategori dan struktur metadata dokumentasi TI.</p>
        </div>
        @can('create', \App\Models\DocumentationCategory::class)
        <a href="{{ route('doc-categories.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Kategori Baru</a>
        @endcan
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Dokumen</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $category->name }}</td>
                        <td class="font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                        <td class="text-xs text-slate-600">{{ $category->description ?: '—' }}</td>
                        <td>
                            <a href="{{ route('docs.index', ['category_id' => $category->id]) }}" class="link-primary font-mono font-semibold tabular-nums">{{ $category->documentations_count }}</a>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @can('update', $category)
                                <a href="{{ route('doc-categories.edit', $category) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                @endcan
                                @can('delete', $category)
                                @if($category->documentations_count == 0)
                                <form method="POST" action="{{ route('doc-categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                                @else
                                <span class="text-[11px] text-slate-400">Memiliki dokumen</span>
                                @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-slate-400 py-10">Belum ada kategori dokumentasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('docs.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 no-underline">← Kembali ke Basis Pengetahuan</a>
    </div>
</x-app-layout>
