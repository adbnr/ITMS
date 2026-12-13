@extends('layouts.helpdesk')

@section('title', 'Tiket Terkirim — ITMS Helpdesk')

@section('content')
<div class="max-w-lg mx-auto py-8">
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-semibold mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Tiket Terdaftar
            </div>
            <h1 class="text-lg font-bold text-slate-900">Laporan Kendala Berhasil Dikirim</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Simpan nomor tiket di bawah ini untuk memantau progres penanganan oleh tim dukungan TI.</p>

            <div class="mt-4 p-3.5 rounded-md bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Nomor Tiket Anda</div>
                    <div class="font-mono text-lg font-bold text-slate-900 tracking-wide mt-0.5">{{ $ticketNumber }}</div>
                </div>
                @if($trackingUrl)
                    <a href="{{ $trackingUrl }}"
                       class="inline-flex items-center justify-center h-9 px-3.5 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 no-underline shrink-0">
                        Lacak Status →
                    </a>
                @endif
            </div>
        </div>

        <div class="p-5 bg-slate-50/60">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2.5">Tahap Selanjutnya</h2>
            <ul class="space-y-2 text-xs text-slate-600 list-disc pl-4">
                <li>Konfirmasi dan tautan pelacakan telah dikirimkan ke alamat email yang Anda daftarkan.</li>
                <li>Tim TI akan meninjau laporan dan menugaskan teknisi sesuai kategori dan prioritas SLA.</li>
                <li>Status terkini dapat dipantau kapan saja melalui menu <strong>Lacak Tiket</strong>.</li>
            </ul>

            <div class="mt-5 pt-4 border-t border-slate-200 flex items-center justify-between gap-3">
                <a href="{{ route('helpdesk.index') }}"
                   class="inline-flex items-center justify-center h-9 px-3.5 rounded-md bg-white border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-100 no-underline">
                    ← Kembali ke Beranda
                </a>
                <a href="{{ route('helpdesk.create') }}"
                   class="text-xs font-medium text-blue-600 hover:underline no-underline">
                    Buat Laporan Lainnya
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
