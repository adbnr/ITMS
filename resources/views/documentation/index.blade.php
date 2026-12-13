<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Basis Pengetahuan TI</h1>
            <p class="text-xs text-slate-500">Dokumentasi terpusat untuk SOP, topologi jaringan, rak server, dan sistem internal.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if(auth()->user()->hasAnyRole(['admin','manager','it-staff']))
            <a href="{{ route('docs.export', request()->query()) }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Ekspor Excel
            </a>
            @can('create', \App\Models\Documentation::class)
            <a href="{{ route('docs.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Dokumen Baru</a>
            @endcan
            @endif
        </div>
    </div>

    {{-- Stats & Recent --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <div class="lg:col-span-3 panel p-4 flex flex-col justify-between">
            <div>
                <div class="text-xs font-medium text-slate-500">Dokumen Terpublikasi</div>
                <div class="text-3xl font-bold text-slate-900 tabular-nums mt-1">{{ $totalCount }}</div>
            </div>
            @if(auth()->user()->hasRole('admin'))
            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-col gap-1.5 text-xs">
                <a href="{{ route('doc-categories.index') }}" class="text-slate-600 hover:text-slate-900 font-medium no-underline">Kelola Kategori →</a>
                <a href="{{ route('doc-tags.index') }}" class="text-slate-600 hover:text-slate-900 font-medium no-underline">Kelola Tag →</a>
            </div>
            @elseif(auth()->user()->hasRole('manager'))
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs">
                <a href="{{ route('doc-tags.index') }}" class="text-slate-600 hover:text-slate-900 font-medium no-underline">Kelola Tag →</a>
            </div>
            @endif
        </div>

        <div class="lg:col-span-9 panel overflow-hidden">
            <div class="px-4 py-2.5 border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-600">
                Pembaruan Terakhir
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentDocs as $recent)
                <a href="{{ route('docs.show', $recent) }}" class="flex items-center justify-between gap-3 px-4 py-2.5 hover:bg-slate-50 no-underline transition">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-slate-900 truncate">{{ $recent->title }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $recent->category->name ?? '-' }} · {{ $recent->updated_at->diffForHumans() }}</div>
                    </div>
                    <span class="badge {{ $recent->status === 'published' ? 'badge-active' : 'badge-open' }} shrink-0">{{ $recent->status === 'published' ? 'Published' : 'Draft' }}</span>
                </a>
                @empty
                <p class="text-slate-400 text-xs p-4 text-center">Belum ada dokumen tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('docs.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, kategori, atau tag…" class="input-itms w-full sm:w-56">
                <select name="category_id" class="select-itms">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="tag_id" class="select-itms">
                    <option value="">Semua Tag</option>
                    @foreach($tags as $tag)
                    <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                    @endforeach
                </select>
                @if(auth()->user()->hasAnyRole(['admin','manager','it-staff']))
                <select name="status" class="select-itms">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                @endif
                <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm h-9 px-3.5">Terapkan</button>
                @if(request()->hasAny(['search','category_id','tag_id','status']))
                <a href="{{ route('docs.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2 no-underline">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Documents Table --}}
    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Dokumen</th>
                        <th>Kategori</th>
                        <th>Tag</th>
                        <th>Status</th>
                        <th>Diperbarui Oleh</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documentations as $doc)
                    <tr>
                        <td>
                            <a href="{{ route('docs.show', $doc) }}" class="link-primary font-medium">{{ $doc->title }}</a>
                            @if($doc->description)
                            <div class="text-xs text-slate-400 mt-0.5">{{ Str::limit($doc->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="text-slate-700 whitespace-nowrap">{{ $doc->category->name ?? '-' }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @foreach($doc->tags->take(3) as $tag)
                                <span class="badge badge-closed">{{ $tag->name }}</span>
                                @endforeach
                                @if($doc->tags->count() > 3)
                                <span class="font-mono text-[11px] text-slate-400">+{{ $doc->tags->count() - 3 }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $doc->status === 'published' ? 'badge-active' : 'badge-open' }}">{{ ucfirst($doc->status) }}</span>
                        </td>
                        <td class="text-xs text-slate-600">{{ $doc->updater->name ?? $doc->creator->name ?? '-' }}</td>
                        <td class="font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $doc->updated_at->format('d M Y') }}</td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('docs.show', $doc) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Lihat</a>
                                @can('update', $doc)
                                <a href="{{ route('docs.edit', $doc) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                @endcan
                                @can('delete', $doc)
                                <form method="POST" action="{{ route('docs.destroy', $doc) }}" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-400 py-10">Belum ada dokumen ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $documentations->withQueryString()->links() }}
    </div>
</x-app-layout>
