<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Kelola Panduan & FAQ</h1>
            <p class="text-xs text-slate-500">Konten pemecahan masalah dan pertanyaan umum yang tampil di portal publik /helpdesk/guide.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('guide.tips.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Solusi Mandiri</a>
            <a href="{{ route('guide.faqs.create') }}" class="btn-itms btn-itms-secondary btn-itms-sm">+ Tambah FAQ</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
        {{-- Solusi Mandiri --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Solusi Mandiri <span class="text-xs font-normal text-slate-400">({{ $tips->count() }} item)</span></div>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Urutan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tips as $tip)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-6 h-6 rounded border border-slate-200 bg-slate-50 text-slate-600 inline-flex items-center justify-center text-xs shrink-0">
                                        <i class="{{ $tip->icon }}"></i>
                                    </span>
                                    <span class="font-medium text-slate-900">{{ $tip->title }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $tip->is_active ? 'badge-active' : 'badge-closed' }}">
                                    {{ $tip->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-center font-mono text-xs tabular-nums text-slate-500">{{ $tip->sort_order }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('guide.tips.edit', $tip) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                    <form method="POST" action="{{ route('guide.tips.destroy', $tip) }}" class="inline" onsubmit="return confirm('Hapus solusi mandiri ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-slate-400 py-8">Belum ada solusi mandiri.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Pertanyaan Umum (FAQ) <span class="text-xs font-normal text-slate-400">({{ $faqs->count() }} item)</span></div>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pertanyaan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Urutan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($faqs as $faq)
                        <tr>
                            <td class="max-w-[220px]">
                                <span class="block truncate font-medium text-slate-900">{{ $faq->question }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $faq->is_active ? 'badge-active' : 'badge-closed' }}">
                                    {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-center font-mono text-xs tabular-nums text-slate-500">{{ $faq->sort_order }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('guide.faqs.edit', $faq) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                    <form method="POST" action="{{ route('guide.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Hapus FAQ ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-slate-400 py-8">Belum ada FAQ.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
