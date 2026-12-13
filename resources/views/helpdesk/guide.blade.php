@extends('layouts.helpdesk')

@section('title', 'Panduan & FAQ — ITMS Helpdesk')

@section('content')
<div class="max-w-4xl mx-auto" x-data="{ openFaq: null }">
    {{-- Header & Breadcrumb --}}
    <div class="pb-4 mb-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('helpdesk.index') }}" class="hover:text-slate-900 no-underline">Beranda</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-medium">Panduan & FAQ</span>
            </nav>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Panduan Penanganan Mandiri & FAQ</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Periksa panduan pemecahan masalah sebelum mengirimkan tiket baru.</p>
        </div>
        <a href="{{ route('helpdesk.create') }}"
           class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 no-underline shrink-0">
            + Buat Tiket Baru
        </a>
    </div>

    {{-- Pencarian Panduan --}}
    <form method="GET" action="{{ route('helpdesk.guide') }}" class="mb-5 flex items-center gap-2">
        <div class="relative flex-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                 class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="text" name="q" value="{{ $searchQuery ?? '' }}"
                   placeholder="Cari kata kunci panduan atau pertanyaan umum..."
                   class="w-full h-9 pl-9 pr-3 text-sm text-slate-900 bg-white border border-slate-200 rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400">
        </div>
        <button type="submit" class="h-9 px-3.5 rounded-md bg-white border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50">
            Cari
        </button>
        @if(!empty($searchQuery))
            <a href="{{ route('helpdesk.guide') }}" class="h-9 px-3 inline-flex items-center rounded-md border border-slate-200 bg-white text-xs text-slate-500 hover:text-slate-900 no-underline">
                Reset
            </a>
        @endif
    </form>

    {{-- Panduan Pemecahan Masalah (Tip Cards) --}}
    @if($tips->isNotEmpty())
        <section class="mb-6">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Langkah Pemecahan Masalah</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($tips as $tip)
                    <div class="bg-white border border-slate-200 rounded-lg p-4">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="w-7 h-7 rounded border border-slate-200 bg-slate-50 text-slate-700 inline-flex items-center justify-center text-xs shrink-0">
                                <i class="{{ $tip->icon ?: 'fas fa-wrench' }}"></i>
                            </span>
                            <h3 class="text-sm font-semibold text-slate-900">{{ $tip->title }}</h3>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $tip->body }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Daftar FAQ --}}
    @if($faqs->isNotEmpty())
        <section class="bg-white border border-slate-200 rounded-lg overflow-hidden mb-6">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/80">
                <h2 class="text-sm font-semibold text-slate-900">Pertanyaan Umum (FAQ)</h2>
            </div>
            <div class="divide-y divide-slate-200">
                @foreach($faqs as $faq)
                    <div>
                        <button type="button"
                                @click="openFaq = (openFaq === {{ $faq->id }} ? null : {{ $faq->id }})"
                                class="w-full px-4 py-3 text-left flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                            <span class="text-sm font-medium text-slate-900">{{ $faq->question }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                                 :class="openFaq === {{ $faq->id }} ? 'rotate-180 text-slate-900' : 'text-slate-400'"
                                 class="w-4 h-4 shrink-0 transition-transform duration-150">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div x-show="openFaq === {{ $faq->id }}" style="display: none;"
                             class="px-4 pb-3.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {!! $faq->answer !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($tips->isEmpty() && $faqs->isEmpty())
        <div class="bg-white border border-slate-200 rounded-lg p-8 text-center text-xs text-slate-500 mb-6">
            @if(!empty($searchQuery))
                Tidak ada panduan yang cocok dengan kata kunci "<strong class="text-slate-800">{{ $searchQuery }}</strong>".
            @else
                Belum ada konten panduan tersedia.
            @endif
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-sm font-semibold text-slate-900">Kendala masih berlanjut?</div>
            <div class="text-xs text-slate-500">Kirim tiket laporan agar tim dukungan TI dapat menindaklanjuti sesuai target SLA.</div>
        </div>
        <a href="{{ route('helpdesk.create') }}"
           class="inline-flex items-center justify-center h-9 px-4 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 no-underline shrink-0">
            Buat Tiket Sekarang
        </a>
    </div>
</div>
@endsection
