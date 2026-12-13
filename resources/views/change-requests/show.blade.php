<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-mono text-lg font-bold tracking-tight text-slate-900">{{ $changeRequest->change_number }}</h1>
                <span class="badge badge-open">{{ $changeRequest->status }}</span>
            </div>
            <p class="text-sm text-slate-600 mt-0.5">{{ $changeRequest->title }}</p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            @if($changeRequest->status === 'Draft')
                <form method="POST" action="{{ route('change-requests.submit', $changeRequest) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm">Ajukan Persetujuan</button>
                </form>
            @endif
            @if($changeRequest->status === 'Submitted')
                <form method="POST" action="{{ route('change-requests.approve', $changeRequest) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-secondary btn-itms-sm text-emerald-700 border-emerald-200 bg-emerald-50 hover:bg-emerald-100">Setujui</button>
                </form>
                <form method="POST" action="{{ route('change-requests.reject', $changeRequest) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Tolak</button>
                </form>
            @endif
            @if($changeRequest->status === 'Approved')
                <form method="POST" action="{{ route('change-requests.implement', $changeRequest) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm">Tandai Diimplementasikan</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <div class="lg:col-span-8 panel">
            <div class="panel-header"><div class="panel-title">Rincian Perubahan</div></div>
            <div class="divide-y divide-slate-100 text-sm">
                <div class="p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-400">Deskripsi</div>
                    <p class="text-slate-700 mt-1 leading-relaxed">{{ $changeRequest->description }}</p>
                </div>
                <div class="p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-400">Alasan Perubahan</div>
                    <p class="text-slate-700 mt-1 leading-relaxed">{{ $changeRequest->reason }}</p>
                </div>
                @if($changeRequest->rollback_plan)
                <div class="p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-400">Rencana Pemulihan (Rollback)</div>
                    <p class="text-slate-700 mt-1 leading-relaxed">{{ $changeRequest->rollback_plan }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-4 panel">
            <div class="panel-header"><div class="panel-title">Metadata</div></div>
            <div class="divide-y divide-slate-100 text-xs">
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="badge badge-open">{{ $changeRequest->status }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Dampak</span>
                    <span class="font-medium text-slate-900">{{ $changeRequest->impact }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Tingkat Risiko</span>
                    <span class="font-medium text-slate-900">{{ $changeRequest->risk_level }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Pemohon</span>
                    <span class="font-medium text-slate-900">{{ $changeRequest->requester->name ?? '-' }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Disetujui Oleh</span>
                    <span class="font-medium text-slate-900">{{ $changeRequest->approver->name ?? '-' }}</span>
                </div>
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Terjadwal</span>
                    <span class="font-mono tabular-nums text-slate-700">{{ $changeRequest->scheduled_date?->format('d M Y H:i') ?? '-' }}</span>
                </div>
                @if($changeRequest->implemented_at)
                <div class="px-4 py-2.5 flex items-center justify-between">
                    <span class="text-slate-500">Diimplementasikan</span>
                    <span class="font-mono tabular-nums text-emerald-700 font-medium">{{ $changeRequest->implemented_at->format('d M Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
