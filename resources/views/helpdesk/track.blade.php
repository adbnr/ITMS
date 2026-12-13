@extends('layouts.helpdesk')

@section('title', 'Lacak Tiket — ITMS Helpdesk')

@section('content')
<div class="max-w-md mx-auto py-8">
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-3" aria-label="Breadcrumb">
        <a href="{{ route('helpdesk.index') }}" class="hover:text-slate-900 no-underline">Beranda</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-medium">Lacak Tiket</span>
    </nav>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/80">
            <h1 class="text-base font-semibold text-slate-900">Pelacakan Status Tiket</h1>
            <p class="text-xs text-slate-500 mt-0.5">Masukkan nomor tiket untuk melihat progres penanganan dan riwayat status.</p>
        </div>

        <form action="{{ route('helpdesk.track.submit') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="ticket_number" class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                    Nomor Tiket <span class="text-rose-600">*</span>
                </label>
                <input id="ticket_number"
                       type="text"
                       name="ticket_number"
                       value="{{ old('ticket_number') }}"
                       placeholder="TKT-20260619-0001"
                       autofocus
                       class="w-full h-9 px-3 font-mono text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('ticket_number') border-rose-500 @else border-slate-200 @enderror">
                @error('ticket_number')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="flex items-center justify-between gap-2 pt-1">
                <a href="{{ route('helpdesk.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 no-underline">
                    ← Kembali
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center h-9 px-4 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition">
                    Lacak Tiket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
