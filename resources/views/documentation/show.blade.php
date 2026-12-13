<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-4">
        <div>
            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1">
                <a href="{{ route('docs.index') }}" class="hover:text-slate-900 no-underline">Basis Pengetahuan</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-700">{{ $documentation->category->name ?? 'Umum' }}</span>
            </nav>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">{{ $documentation->title }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="badge {{ $documentation->status === 'published' ? 'badge-active' : 'badge-open' }}">{{ ucfirst($documentation->status) }}</span>
            @if($documentation->attachment)
            <a href="{{ route('docs.download', $documentation) }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Unduh Lampiran
            </a>
            @endif
            @can('update', $documentation)
            <a href="{{ route('docs.edit', $documentation) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
            @endcan
            @can('delete', $documentation)
            <form method="POST" action="{{ route('docs.destroy', $documentation) }}" class="inline" onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
            </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <div class="lg:col-span-8 space-y-4">
            @if($documentation->description)
            <div class="panel p-4 border-l-2 border-l-blue-600">
                <p class="text-sm text-slate-600 m-0">{{ $documentation->description }}</p>
            </div>
            @endif

            @if($documentation->tags->count())
            <div class="flex flex-wrap gap-1.5">
                @foreach($documentation->tags as $tag)
                <a href="{{ route('docs.index', ['tag_id' => $tag->id]) }}" class="badge badge-closed no-underline hover:bg-slate-200">
                    # {{ $tag->name }}
                </a>
                @endforeach
            </div>
            @endif

            <div class="panel p-6">
                <div class="doc-content text-sm text-slate-800 leading-relaxed">
                    {!! $documentation->content !!}
                </div>
            </div>

            @if($documentation->meta->count())
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Informasi Terstruktur</div></div>
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <tbody>
                            @foreach($documentation->meta as $meta)
                            <tr>
                                <td class="font-semibold w-48 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">{{ ucwords(str_replace('_', ' ', $meta->key)) }}</td>
                                <td class="whitespace-pre-wrap text-sm text-slate-900 font-mono">{{ $meta->value ?: '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Detail Dokumen</div></div>
                <div class="divide-y divide-slate-100 text-xs">
                    <div class="px-4 py-2.5 flex items-center justify-between">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-medium text-slate-900">{{ $documentation->category->name ?? '—' }}</span>
                    </div>
                    <div class="px-4 py-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Dibuat Oleh</span>
                            <span class="font-medium text-slate-900">{{ $documentation->creator->name ?? '—' }}</span>
                        </div>
                        <div class="font-mono text-[11px] text-slate-400 text-right mt-0.5 tabular-nums">{{ $documentation->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    @if($documentation->updater)
                    <div class="px-4 py-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Diperbarui Oleh</span>
                            <span class="font-medium text-slate-900">{{ $documentation->updater->name }}</span>
                        </div>
                        <div class="font-mono text-[11px] text-slate-400 text-right mt-0.5 tabular-nums">{{ $documentation->updated_at->format('d M Y, H:i') }}</div>
                    </div>
                    @endif
                    @if($documentation->attachment)
                    <div class="px-4 py-2.5">
                        <div class="text-slate-500 mb-1">Lampiran</div>
                        <a href="{{ route('docs.download', $documentation) }}" class="link-primary font-mono text-xs break-all">
                            {{ $documentation->attachment_original_name ?? basename($documentation->attachment) }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <a href="{{ route('docs.index') }}" class="btn-itms btn-itms-secondary w-full">← Kembali ke Basis Pengetahuan</a>
        </div>
    </div>

    <style>
        .doc-content h1,.doc-content h2,.doc-content h3 { margin-top: 1.2em; margin-bottom: .5em; font-weight: 600; color: #0f172a; }
        .doc-content p { margin-bottom: .8em; }
        .doc-content ul,.doc-content ol { padding-left: 1.5em; margin-bottom: .8em; }
        .doc-content table { width: 100%; border-collapse: collapse; margin-bottom: 1em; }
        .doc-content table th,.doc-content table td { padding: 8px 12px; border: 1px solid #e2e8f0; }
        .doc-content table th { font-weight: 600; background: #f8fafc; }
        .doc-content code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 12px; font-family: 'JetBrains Mono', monospace; }
        .doc-content pre { background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 16px; border-radius: 6px; overflow-x: auto; margin-bottom: 1em; }
        .doc-content blockquote { border-left: 3px solid #2563eb; padding-left: 14px; color: #475569; margin-bottom: .8em; }
        .doc-content img { max-width: 100%; border-radius: 6px; border: 1px solid #e2e8f0; }
    </style>
</x-app-layout>
