@extends('layouts.helpdesk')

@section('title', 'Status Tiket — ITMS Helpdesk')

@section('content')
@php
    $statuses = ['Open', 'In Progress', 'On Hold', 'Resolved', 'Closed'];
    $currentIdx = array_search($ticket->status, $statuses);

    $badgeClass = match($ticket->status) {
        'Open' => 'badge-open',
        'In Progress' => 'badge-progress',
        'On Hold' => 'badge-on-hold',
        'Resolved' => 'badge-resolved',
        'Closed' => 'badge-closed',
        default => 'badge-open',
    };
@endphp

<div>
    {{-- Header & Breadcrumb --}}
    <div class="pb-4 mb-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('helpdesk.index') }}" class="hover:text-slate-900 no-underline">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('helpdesk.track') }}" class="hover:text-slate-900 no-underline">Lacak Tiket</a>
                <span class="text-slate-300">/</span>
                <span class="font-mono text-slate-900 font-medium">{{ $ticket->ticket_number }}</span>
            </nav>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">{{ $ticket->title }}</h1>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <span class="px-2.5 py-1 rounded border border-slate-200 bg-white font-mono text-xs font-semibold text-slate-900">
                {{ $ticket->ticket_number }}
            </span>
            <span class="badge {{ $badgeClass }}">{{ $ticket->status }}</span>
        </div>
    </div>

    {{-- Progress Stepper Presisi --}}
    <div class="bg-white border border-slate-200 rounded-lg p-4 mb-5">
        <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Tahapan Penanganan</div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
            @foreach($statuses as $idx => $st)
                @php
                    $isDone = $currentIdx !== false && $idx < $currentIdx;
                    $isActive = $currentIdx !== false && $idx === $currentIdx;
                @endphp
                <div class="px-3 py-2 rounded border text-xs flex items-center gap-2 {{ $isActive ? 'bg-slate-900 border-slate-900 text-white font-semibold' : ($isDone ? 'bg-emerald-50 border-emerald-200 text-emerald-800 font-medium' : 'bg-slate-50 border-slate-200 text-slate-400') }}">
                    <span class="font-mono text-[11px] tabular-nums">{{ $idx + 1 }}.</span>
                    <span>{{ $st }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Grid Informasi Tiket & Deskripsi --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/80">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-700">Metadata Tiket</h2>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                <div class="px-4 py-2.5 flex justify-between gap-3">
                    <span class="text-slate-500">Kategori</span>
                    <span class="font-medium text-slate-900 text-right">{{ $ticket->category->name ?? '-' }}</span>
                </div>
                <div class="px-4 py-2.5 flex justify-between gap-3 items-center">
                    <span class="text-slate-500">Prioritas</span>
                    <span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span>
                </div>
                <div class="px-4 py-2.5 flex justify-between gap-3 items-center">
                    <span class="text-slate-500">Status Saat Ini</span>
                    <span class="badge {{ $badgeClass }}">{{ $ticket->status }}</span>
                </div>
                <div class="px-4 py-2.5 flex justify-between gap-3">
                    <span class="text-slate-500">Batas SLA</span>
                    <span class="font-mono tabular-nums text-right {{ $ticket->isOverdue() ? 'text-rose-700 font-semibold' : 'text-slate-900 font-medium' }}">
                        @if($ticket->total_hold_minutes > 0)
                            {{ $ticket->getEffectiveSlaDeadline()->format('d M Y, H:i') }}
                            <span class="text-[10px] text-amber-700 font-sans">(disesuaikan)</span>
                        @else
                            {{ $ticket->sla_deadline?->format('d M Y, H:i') ?? '-' }}
                        @endif
                    </span>
                </div>
                <div class="px-4 py-2.5 flex justify-between gap-3">
                    <span class="text-slate-500">Ditangani Oleh</span>
                    <span class="font-medium text-slate-900 text-right">{{ $ticket->assignee->name ?? 'Belum ditugaskan' }}</span>
                </div>
                <div class="px-4 py-2.5 flex justify-between gap-3">
                    <span class="text-slate-500">Waktu Pelaporan</span>
                    <span class="font-mono tabular-nums text-slate-700 text-right">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            @if($ticket->isOnHold())
                <div class="m-4 p-3 rounded border border-amber-200 bg-amber-50">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Tiket Sedang Ditunda (On Hold)</div>
                    <div class="text-xs font-semibold text-amber-900 mt-1">{{ $ticket->getHoldReasonLabel() }}</div>
                    @if($ticket->on_hold_note)
                        <div class="text-xs text-amber-800 mt-1 leading-relaxed">{{ $ticket->on_hold_note }}</div>
                    @endif
                    <div class="text-[11px] font-mono text-amber-700 mt-1.5 tabular-nums">Sejak {{ $ticket->on_hold_at?->format('d M Y, H:i') ?? '-' }}</div>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/80">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi Kendala</h2>
                </div>
                <div class="p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $ticket->description }}</div>
            </div>

            @if($ticket->resolution_note)
                <div class="bg-emerald-50 border border-emerald-200 rounded-lg overflow-hidden">
                    <div class="px-4 py-2.5 border-b border-emerald-200">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Catatan Penyelesaian</h2>
                    </div>
                    <div class="p-4 text-sm text-emerald-900 leading-relaxed whitespace-pre-wrap">{{ $ticket->resolution_note }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- Komentar Publik & Riwayat Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
        @if($ticket->comments->isNotEmpty())
            <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/80">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-700">Pembaruan Teknisi</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($ticket->comments as $comment)
                        <div class="p-4">
                            <p class="text-sm text-slate-800 leading-relaxed">{{ $comment->body ?? $comment->content }}</p>
                            <div class="text-[11px] font-mono text-slate-400 mt-1.5">{{ $comment->created_at->diffForHumans() }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($ticket->statusLogs->isNotEmpty())
            <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/80">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-700">Riwayat Perubahan Status</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($ticket->statusLogs as $log)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <div>
                                    @if($log->old_status)
                                        <span class="text-slate-400">{{ $log->old_status }}</span>
                                        <span class="text-slate-300 mx-1">→</span>
                                    @endif
                                    <span class="font-semibold text-slate-900">{{ $log->new_status }}</span>
                                    @if($log->on_hold_reason)
                                        <span class="text-amber-700">· {{ $log->hold_reason_label }}</span>
                                    @endif
                                </div>
                                <span class="font-mono text-[11px] text-slate-400 tabular-nums shrink-0">{{ $log->changed_at->format('d M Y, H:i') }}</span>
                            </div>
                            @if($log->note)
                                <p class="text-xs text-slate-600 mt-1">{{ $log->note }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div>
        <a href="{{ route('helpdesk.index') }}"
           class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-md bg-white border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">
            ← Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
