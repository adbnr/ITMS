<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tag Dokumentasi</h1>
            <p class="text-xs text-slate-500">Pengelolaan tag untuk penyaringan artikel pada basis pengetahuan.</p>
        </div>
        @can('create', \App\Models\DocumentationTag::class)
        <a href="{{ route('doc-tags.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Tag Baru</a>
        @endcan
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Tag</th>
                        <th>Slug</th>
                        <th>Jumlah Dokumen</th>
                        <th>Dibuat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $tag)
                    <tr>
                        <td><span class="badge badge-closed"># {{ $tag->name }}</span></td>
                        <td class="font-mono text-xs text-slate-500">{{ $tag->slug }}</td>
                        <td>
                            <a href="{{ route('docs.index', ['tag_id' => $tag->id]) }}" class="link-primary font-mono font-semibold tabular-nums">{{ $tag->documentations_count }}</a>
                        </td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums">{{ $tag->created_at->format('d M Y') }}</td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @can('update', $tag)
                                <a href="{{ route('doc-tags.edit', $tag) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                @endcan
                                @can('delete', $tag)
                                <form method="POST" action="{{ route('doc-tags.destroy', $tag) }}" class="inline" onsubmit="return confirm('Hapus tag ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-slate-400 py-10">Belum ada tag tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('docs.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 no-underline">← Kembali ke Basis Pengetahuan</a>
    </div>
</x-app-layout>
