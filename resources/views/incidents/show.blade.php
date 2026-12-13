<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-mono text-lg font-bold tracking-tight text-slate-900">{{ $incident->incident_number }}</h1>
                <span class="badge {{ in_array($incident->status,['Open','Investigating']) ? 'badge-open' : ($incident->status==='Resolved' ? 'badge-resolved' : 'badge-closed') }}">{{ $incident->status }}</span>
                <span class="badge badge-{{ strtolower($incident->severity) }}">{{ $incident->severity }}</span>
            </div>
            <p class="text-sm text-slate-600 mt-0.5">{{ $incident->title }}</p>
        </div>
        <a href="{{ route('incidents.edit', $incident) }}" class="btn-itms btn-itms-secondary btn-itms-sm self-start sm:self-auto">Ubah Insiden</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <div class="lg:col-span-8 space-y-4">
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Deskripsi Insiden</div></div>
                <div class="panel-body space-y-4">
                    <div class="text-sm text-slate-700 leading-relaxed">{!! nl2br(e($incident->description)) !!}</div>
                    @if($incident->impact_description)
                        <div class="p-3 rounded-md bg-orange-50 border border-orange-200">
                            <div class="text-xs font-semibold uppercase tracking-wider text-orange-800">Dampak Operasional</div>
                            <p class="text-sm text-orange-900 mt-1">{{ $incident->impact_description }}</p>
                        </div>
                    @endif
                    @if($incident->resolution)
                        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200">
                            <div class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Resolusi</div>
                            <p class="text-sm text-emerald-900 mt-1">{{ $incident->resolution }}</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($incident->rootCauseAnalysis)
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Analisis Akar Masalah (RCA)</div></div>
                <div class="divide-y divide-slate-100 text-sm">
                    <div class="p-4">
                        <div class="text-xs font-medium uppercase tracking-wider text-slate-400">Akar Masalah</div>
                        <div class="text-slate-800 mt-1">{{ $incident->rootCauseAnalysis->root_cause }}</div>
                    </div>
                    <div class="p-4">
                        <div class="text-xs font-medium uppercase tracking-wider text-slate-400">Tindakan Perbaikan</div>
                        <div class="text-slate-800 mt-1">{{ $incident->rootCauseAnalysis->corrective_action }}</div>
                    </div>
                    @if($incident->rootCauseAnalysis->preventive_action)
                    <div class="p-4">
                        <div class="text-xs font-medium uppercase tracking-wider text-slate-400">Tindakan Pencegahan</div>
                        <div class="text-slate-800 mt-1">{{ $incident->rootCauseAnalysis->preventive_action }}</div>
                    </div>
                    @endif
                    <div class="p-4 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Dianalisis Oleh</span>
                        <span class="font-medium text-slate-900">{{ $incident->rootCauseAnalysis->analyst->name ?? '-' }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="lg:col-span-4 panel">
            <div class="panel-header"><div class="panel-title">Detail Insiden</div></div>
            <div class="divide-y divide-slate-100 text-xs">
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="badge {{ in_array($incident->status,['Open','Investigating']) ? 'badge-open' : ($incident->status==='Resolved' ? 'badge-resolved' : 'badge-closed') }}">{{ $incident->status }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Keparahan</span>
                    <span class="badge badge-{{ strtolower($incident->severity) }}">{{ $incident->severity }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Pelapor</span>
                    <span class="font-medium text-slate-900">{{ $incident->reporter->name ?? '-' }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Ditugaskan</span>
                    <span class="font-medium text-slate-900">{{ $incident->assignee->name ?? 'Belum ditugaskan' }}</span>
                </div>
                @if($incident->relatedAsset)
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Aset Terkait</span>
                    <a href="{{ route('assets.show', $incident->relatedAsset) }}" class="link-primary font-mono font-semibold">{{ $incident->relatedAsset->asset_code }}</a>
                </div>
                @endif
                @if($incident->relatedTicket)
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Tiket Terkait</span>
                    <a href="{{ route('tickets.show', $incident->relatedTicket) }}" class="link-primary font-mono font-semibold">{{ $incident->relatedTicket->ticket_number }}</a>
                </div>
                @endif
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Waktu Kejadian</span>
                    <span class="font-mono tabular-nums text-slate-700">{{ $incident->occurred_at->format('d M Y H:i') }}</span>
                </div>
                @if($incident->resolved_at)
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Diselesaikan</span>
                    <span class="font-mono tabular-nums text-emerald-700 font-medium">{{ $incident->resolved_at->format('d M Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
