<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Pabrikan Perangkat</h1>
            <p class="text-xs text-slate-500">Daftar produsen perangkat keras beserta tautan dukungan resmi.</p>
        </div>
        <a href="{{ route('manufacturers.create') }}" class="btn-itms btn-itms-primary btn-itms-sm self-start sm:self-auto">+ Pabrikan Baru</a>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Pabrikan</th>
                        <th>Situs Web</th>
                        <th>Email Dukungan</th>
                        <th>Model</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($manufacturers as $m)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $m->name }}</td>
                        <td>@if($m->website)<a href="{{ $m->website }}" target="_blank" class="link-primary text-xs">{{ $m->website }}</a>@else - @endif</td>
                        <td class="text-xs">{{ $m->support_email ?? '-' }}</td>
                        <td><span class="badge badge-open tabular-nums">{{ $m->asset_models_count }}</span></td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('manufacturers.edit', $m) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('manufacturers.destroy', $m) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus pabrikan ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-slate-400 py-10">Belum ada data pabrikan ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $manufacturers->links() }}
    </div>
</x-app-layout>
