@extends('layouts.helpdesk')

@section('title', 'ITMS Helpdesk — Portal Layanan Mandiri TI')

@section('content')
@php
    $kbItems = collect();

    foreach ($tips as $tip) {
        $kbItems->push([
            'id' => 'tip-' . $tip->id,
            'type' => 'Pemecahan Masalah',
            'title' => $tip->title,
            'body' => $tip->body,
            'is_html' => false,
            'icon' => $tip->icon ?: 'fas fa-wrench',
        ]);
    }

    foreach ($faqs as $faq) {
        $kbItems->push([
            'id' => 'faq-' . $faq->id,
            'type' => 'FAQ',
            'title' => $faq->question,
            'body' => $faq->answer,
            'is_html' => true,
            'icon' => 'fas fa-circle-question',
        ]);
    }
@endphp

<div x-data="{
    query: '',
    openId: null,
    popularTags: ['Internet', 'Printer', 'Lambat', 'Tiket', 'Akun'],
    focusSearch() {
        this.$refs.kbSearch?.focus();
    },
    matches(title, body) {
        const q = this.query.trim().toLowerCase();
        if (!q) return true;
        return title.toLowerCase().includes(q) || body.toLowerCase().includes(q);
    },
    toggleItem(id) {
        this.openId = this.openId === id ? null : id;
    }
}"
@keydown.window="
    if (($event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) || (($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k')) {
        $event.preventDefault();
        focusSearch();
    } else if ($event.key === 'Escape' && document.activeElement === $refs.kbSearch) {
        query = '';
        $refs.kbSearch.blur();
    }
">
    {{-- Header Portal & Metrik Antrean Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-5 mb-5 border-b border-slate-200">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Portal Layanan Mandiri TI</h1>
            <p class="text-sm text-slate-600 mt-0.5">Cari panduan penanganan mandiri, lacak progres laporan, atau ajukan tiket kendala teknis.</p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <div class="bg-white border border-slate-200 rounded-md px-3.5 py-2 flex items-center gap-3">
                <div>
                    <div class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Tiket Aktif</div>
                    <div class="text-lg font-bold text-slate-900 tabular-nums leading-tight">{{ $activeCount }}</div>
                </div>
                <div class="h-7 w-px bg-slate-200"></div>
                <div>
                    <div class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Selesai Hari Ini</div>
                    <div class="text-lg font-bold text-emerald-700 tabular-nums leading-tight">{{ $resolvedTodayCount }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search Bar KB dengan Shortcut / dan Ctrl+K --}}
    <div class="bg-white border border-slate-200 rounded-lg p-4 mb-5">
        <form action="{{ route('helpdesk.guide') }}" method="GET" class="relative">
            <label for="kb-search-input" class="sr-only">Cari panduan atau kendala teknis</label>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                 class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input x-ref="kbSearch"
                   x-model="query"
                   id="kb-search-input"
                   type="text"
                   name="q"
                   autocomplete="off"
                   placeholder="Cari solusi cepat: koneksi jaringan, printer error, perangkat lambat, pelacakan tiket..."
                   class="w-full h-10 pl-9 pr-24 text-sm text-slate-900 bg-slate-50 border border-slate-200 rounded focus:bg-white focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400">
            <div class="absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                <button type="button" x-show="query.length > 0" @click="query = ''" style="display: none;"
                        class="text-xs text-slate-400 hover:text-slate-700 px-1.5 py-0.5 rounded border border-slate-200 bg-white">
                    Reset
                </button>
                <kbd class="hidden sm:inline-flex items-center px-1.5 py-0.5 text-[11px] font-mono text-slate-500 bg-white border border-slate-200 rounded">/</kbd>
                <kbd class="hidden sm:inline-flex items-center px-1.5 py-0.5 text-[11px] font-mono text-slate-500 bg-white border border-slate-200 rounded">Ctrl+K</kbd>
            </div>
        </form>

        <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-xs">
            <span class="text-slate-400 font-medium mr-1">Topik populer:</span>
            <template x-for="tag in popularTags" :key="tag">
                <button type="button"
                        @click="query = (query.toLowerCase() === tag.toLowerCase() ? '' : tag)"
                        :class="query.toLowerCase() === tag.toLowerCase() ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900'"
                        class="px-2 py-0.5 rounded border text-xs font-medium transition">
                    <span x-text="tag"></span>
                </button>
            </template>
        </div>
    </div>

    {{-- Main Grid: 68% Panduan Populer | 32% Aksi Cepat & Pelacakan --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Kolom Kiri: Daftar Panduan & Pemecahan Masalah Populer --}}
        <section class="lg:col-span-8 bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/80 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Panduan & Pemecahan Masalah Populer</h2>
                    <p class="text-xs text-slate-500">Periksa langkah penanganan awal sebelum membuat tiket baru.</p>
                </div>
                <a href="{{ route('helpdesk.guide') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 no-underline shrink-0">
                    Semua Panduan →
                </a>
            </div>

            @if($kbItems->isNotEmpty())
                <div class="divide-y divide-slate-200">
                    @foreach($kbItems->take(4) as $item)
                        @php
                            $plainText = strip_tags($item['body']);
                        @endphp
                        <div x-show="matches(@js($item['title']), @js($plainText))" class="transition hover:bg-slate-50/70">
                            <button type="button"
                                    @click="toggleItem('{{ $item['id'] }}')"
                                    class="w-full px-4 py-3 text-left flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded border border-slate-200 bg-slate-50 text-slate-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                                        <i class="{{ $item['icon'] }}"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-semibold text-slate-900">{{ $item['title'] }}</span>
                                            <span class="px-1.5 py-0.5 rounded border border-slate-200 bg-slate-50 text-[10px] font-medium uppercase tracking-wider text-slate-500">
                                                {{ $item['type'] }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-1" x-show="openId !== '{{ $item['id'] }}'">
                                            {{ Str::limit($plainText, 110) }}
                                        </p>
                                    </div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                                     :class="openId === '{{ $item['id'] }}' ? 'rotate-180 text-slate-900' : 'text-slate-400'"
                                     class="w-4 h-4 shrink-0 mt-1 transition-transform duration-150">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div x-show="openId === '{{ $item['id'] }}'" style="display: none;"
                                 class="px-4 pb-3.5 pl-14 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                @if($item['is_html'])
                                    {!! $item['body'] !!}
                                @else
                                    {{ $item['body'] }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer filter jika user mengetik pencarian --}}
                <div x-show="query.trim().length > 0" style="display: none;"
                     class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Mencari "<strong class="text-slate-800" x-text="query"></strong>" pada panduan populer</span>
                    <a :href="'{{ route('helpdesk.guide') }}?q=' + encodeURIComponent(query.trim())"
                       class="font-medium text-blue-600 hover:underline no-underline">
                        Cari di seluruh Panduan & FAQ →
                    </a>
                </div>
            @else
                <div class="px-4 py-8 text-center text-xs text-slate-500">
                    Belum ada artikel panduan tersedia. Silakan laporkan kendala melalui formulir tiket.
                </div>
            @endif
        </section>

        {{-- Kolom Kanan: Aksi Cepat & Pelacakan Tiket --}}
        <aside class="lg:col-span-4 space-y-4">
            {{-- Buat Tiket Baru --}}
            <div class="bg-white border border-slate-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-1.5">
                    <h2 class="text-sm font-semibold text-slate-900">Laporkan Kendala Teknis</h2>
                    <span class="px-1.5 py-0.5 rounded border border-blue-200 bg-blue-50 text-[10px] font-semibold text-blue-700">Prioritas SLA</span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed mb-3.5">
                    Kendala belum teratasi melalui panduan mandiri? Kirim laporan ke tim dukungan TI untuk penanganan terjadwal.
                </p>
                <a href="{{ route('helpdesk.create') }}"
                   class="w-full inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 no-underline transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buat Tiket Baru
                </a>
            </div>

            {{-- Lacak Tiket Cepat --}}
            <div class="bg-white border border-slate-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-1.5">
                    <h2 class="text-sm font-semibold text-slate-900">Lacak Status Tiket</h2>
                    <a href="{{ route('helpdesk.track') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 no-underline">Halaman Penuh</a>
                </div>
                <p class="text-xs text-slate-600 mb-3">Masukkan nomor tiket untuk memantau progres penanganan teknisi.</p>

                <form action="{{ route('helpdesk.track.submit') }}" method="POST" class="space-y-2.5">
                    @csrf
                    <div>
                        <label for="quick-ticket-number" class="sr-only">Nomor Tiket</label>
                        <input id="quick-ticket-number"
                               type="text"
                               name="ticket_number"
                               value="{{ old('ticket_number') }}"
                               placeholder="TKT-20260619-0001"
                               required
                               class="w-full h-9 px-3 font-mono text-xs text-slate-900 bg-white border border-slate-200 rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400">
                    </div>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-md bg-white border border-slate-200 text-slate-700 text-xs font-medium hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition">
                        Lacak Tiket
                    </button>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection
