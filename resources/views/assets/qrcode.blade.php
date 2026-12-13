<x-app-layout>
    <div class="max-w-md mx-auto text-center py-4">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Kode QR Aset</h1>
            <p class="text-xs text-slate-500 mt-0.5"><span class="font-mono text-slate-700">{{ $asset->asset_tag ?? $asset->asset_code }}</span> — {{ $asset->name }}</p>
        </div>

        <div class="panel p-8 inline-block">
            <div class="mb-4 flex justify-center">{!! $qrCode !!}</div>
            <div class="font-mono text-base font-bold text-slate-900">{{ $asset->asset_tag ?? $asset->asset_code }}</div>
            <div class="text-sm font-medium text-slate-700 mt-1">{{ $asset->name }}</div>
            <div class="text-xs text-slate-500 mt-0.5">{{ $asset->display_model }}</div>
        </div>

        <div class="mt-5 flex items-center justify-center gap-2">
            <button type="button" onclick="window.print()" class="btn-itms btn-itms-primary">Cetak Label</button>
            <a href="{{ route('assets.show', $asset) }}" class="btn-itms btn-itms-secondary">Kembali ke Detail</a>
        </div>
    </div>
</x-app-layout>
