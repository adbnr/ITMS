<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Lisensi Perangkat Lunak</h1>
            <p class="text-xs text-slate-500">Pemantauan kunci lisensi, kuota kursi (seats), dan masa berlaku.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('software.index') }}" class="btn-itms btn-itms-secondary btn-itms-sm">Lihat Perangkat Lunak</a>
            <a href="{{ route('licenses.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Lisensi Baru</a>
        </div>
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Perangkat Lunak</th>
                        <th>Kunci Lisensi</th>
                        <th>Total Kuota</th>
                        <th>Terpakai</th>
                        <th>Kedaluwarsa</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($licenses as $l)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $l->software->software_name ?? '-' }}</td>
                        <td class="font-mono text-xs text-slate-700">{{ Str::limit($l->license_key, 30) }}</td>
                        <td class="font-mono text-xs tabular-nums">{{ $l->seats }}</td>
                        <td class="font-mono text-xs tabular-nums">{{ $l->users->count() }} / {{ $l->seats }}</td>
                        <td class="font-mono text-xs tabular-nums whitespace-nowrap">
                            @if($l->isExpired()) <span class="badge badge-critical">Kedaluwarsa {{ $l->expiration_date->format('d M Y') }}</span>
                            @elseif($l->isExpiringSoon()) <span class="badge badge-in-progress">{{ $l->expiration_date->format('d M Y') }}</span>
                            @elseif($l->expiration_date) {{ $l->expiration_date->format('d M Y') }}
                            @else - @endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('licenses.edit', $l) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('licenses.destroy', $l) }}" class="inline">@csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus lisensi ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-slate-400 py-10">Belum ada data lisensi ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $licenses->links() }}
    </div>
</x-app-layout>
