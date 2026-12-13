<x-app-layout>
    <div class="max-w-3xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-slate-900">{{ $schedule->title }}</h1>
                <p class="text-xs text-slate-500">Detail jadwal pemeliharaan dan status pelaksanaan.</p>
            </div>
            @if($schedule->status === 'Scheduled' || $schedule->status === 'In Progress')
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('maintenance.edit', $schedule) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                <form method="POST" action="{{ route('maintenance.complete', $schedule) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm">Tandai Selesai</button>
                </form>
            </div>
            @endif
        </div>

        <div class="panel">
            <div class="divide-y divide-slate-100 text-xs">
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="badge {{ $schedule->status==='Completed' ? 'badge-resolved' : ($schedule->status==='Cancelled' ? 'badge-closed' : 'badge-open') }}">{{ $schedule->status }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Jenis Pemeliharaan</span>
                    <span class="font-medium text-slate-900">{{ $schedule->maintenance_type }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Frekuensi</span>
                    <span class="font-medium text-slate-900">{{ $schedule->frequency ?? '-' }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Tanggal Terjadwal</span>
                    <span class="font-mono tabular-nums text-slate-900">{{ $schedule->scheduled_date->format('d M Y H:i') }}</span>
                </div>
                @if($schedule->completed_date)
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Selesai Pada</span>
                    <span class="font-mono tabular-nums text-emerald-700 font-medium">{{ $schedule->completed_date->format('d M Y H:i') }}</span>
                </div>
                @endif
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Aset Terkait</span>
                    <span class="font-mono text-slate-900">{{ $schedule->asset ? $schedule->asset->asset_code . ' — ' . $schedule->asset->name : '-' }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Penanggung Jawab</span>
                    <span class="font-medium text-slate-900">{{ $schedule->assignee->name ?? '-' }}</span>
                </div>
                @if($schedule->description)
                <div class="px-4 py-3">
                    <div class="text-slate-500 mb-1">Deskripsi</div>
                    <p class="text-sm text-slate-800">{{ $schedule->description }}</p>
                </div>
                @endif
                @if($schedule->notes)
                <div class="px-4 py-3">
                    <div class="text-slate-500 mb-1">Catatan</div>
                    <p class="text-sm text-slate-800">{{ $schedule->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
