<x-app-layout>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="font-mono text-lg font-bold tracking-tight text-slate-900">{{ $asset->asset_tag ?? $asset->asset_code }}</h1>
            <p class="text-sm text-slate-600 mt-0.5">{{ $asset->name }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('assets.qrcode', $asset) }}" class="btn-itms btn-itms-secondary btn-itms-sm font-mono">Kode QR</a>
            <a href="{{ route('assets.edit', $asset) }}" class="btn-itms btn-itms-primary btn-itms-sm">Ubah Aset</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Main Content --}}
        <div class="lg:col-span-8" x-data="{ tab: 'info' }">
            <div class="flex flex-wrap gap-1 border-b border-slate-200 mb-4">
                <button type="button" @click="tab = 'info'" :class="tab === 'info' ? 'border-b-2 border-blue-600 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="px-3.5 py-2 text-xs bg-transparent border-0 cursor-pointer -mb-px">Informasi Umum</button>
                <button type="button" @click="tab = 'assignments'" :class="tab === 'assignments' ? 'border-b-2 border-blue-600 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="px-3.5 py-2 text-xs bg-transparent border-0 cursor-pointer -mb-px">Penugasan (<span class="tabular-nums">{{ $asset->assignments->count() }}</span>)</button>
                <button type="button" @click="tab = 'maintenance'" :class="tab === 'maintenance' ? 'border-b-2 border-blue-600 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="px-3.5 py-2 text-xs bg-transparent border-0 cursor-pointer -mb-px">Pemeliharaan (<span class="tabular-nums">{{ $asset->maintenanceLogs->count() }}</span>)</button>
                <button type="button" @click="tab = 'files'" :class="tab === 'files' ? 'border-b-2 border-blue-600 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="px-3.5 py-2 text-xs bg-transparent border-0 cursor-pointer -mb-px">Berkas (<span class="tabular-nums">{{ $asset->files->count() }}</span>)</button>
                <button type="button" @click="tab = 'logs'" :class="tab === 'logs' ? 'border-b-2 border-blue-600 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="px-3.5 py-2 text-xs bg-transparent border-0 cursor-pointer -mb-px">Log Audit</button>
            </div>

            {{-- Tab: Informasi Umum --}}
            <div x-show="tab === 'info'" class="panel">
                <div class="p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Model</div>
                            <div class="font-medium text-slate-900 mt-0.5">{{ $asset->display_model }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Nomor Seri</div>
                            <div class="font-mono font-medium text-slate-900 mt-0.5">{{ $asset->serial_number ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Lokasi</div>
                            <div class="font-medium text-slate-900 mt-0.5">{{ $asset->display_location }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Pemasok</div>
                            <div class="font-medium text-slate-900 mt-0.5">{{ $asset->supplier ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Tanggal Pembelian</div>
                            <div class="font-mono text-xs text-slate-800 mt-0.5 tabular-nums">{{ $asset->purchase_date?->format('d M Y') ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Biaya Pembelian</div>
                            <div class="font-mono text-xs font-medium text-slate-900 mt-0.5 tabular-nums">{{ $asset->purchase_cost ? 'Rp ' . number_format($asset->purchase_cost, 0, ',', '.') : '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Garansi</div>
                            <div class="font-mono text-xs mt-0.5 tabular-nums {{ $asset->isWarrantyExpired() ? 'text-rose-700 font-semibold' : 'text-slate-800' }}">{{ $asset->warranty_date?->format('d M Y') ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Nilai Buku (Depresiasi)</div>
                            <div class="font-mono text-xs font-medium text-slate-900 mt-0.5 tabular-nums">Rp {{ number_format($depreciation['current_value'], 0, ',', '.') }} ({{ $depreciation['age_years'] }} thn)</div>
                        </div>
                    </div>
                    @if($asset->notes)
                        <div class="mt-4 pt-4 border-t border-slate-200">
                            <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Catatan</div>
                            <p class="text-sm text-slate-700 mt-1">{{ $asset->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tab: Penugasan --}}
            <div x-show="tab === 'assignments'" style="display:none;" class="space-y-4">
                @if(!$asset->assigned_user_id)
                <div class="panel">
                    <div class="panel-header"><div class="panel-title">Tugaskan Aset ke Pengguna</div></div>
                    <div class="panel-body">
                        <form method="POST" action="{{ route('assets.assign', $asset) }}" class="flex flex-wrap gap-3 items-end">
                            @csrf
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1">Pengguna *</label>
                                <select name="assigned_to_user_id" required class="select-itms">
                                    <option value="">Pilih Pengguna</option>
                                    @foreach(\App\Models\User::where('is_active', true)->get() as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1">Estimasi Kembali</label>
                                <input type="date" name="expected_return_date" class="input-itms font-mono">
                            </div>
                            <div class="flex-1 min-w-[160px]">
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1">Catatan</label>
                                <input type="text" name="notes" class="input-itms w-full">
                            </div>
                            <button type="submit" class="btn-itms btn-itms-primary">Tugaskan</button>
                        </form>
                    </div>
                </div>
                @else
                <div class="panel">
                    <div class="p-4 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-sm text-slate-600">Saat ini digunakan oleh <strong class="text-slate-900">{{ $asset->assignedUser->name }}</strong></span>
                        <form method="POST" action="{{ route('assets.return', $asset) }}">
                            @csrf
                            <button type="submit" class="btn-itms btn-itms-secondary btn-itms-sm text-amber-800 border-amber-200 bg-amber-50 hover:bg-amber-100">Kembalikan Aset</button>
                        </form>
                    </div>
                </div>
                @endif

                <div class="panel">
                    <div class="overflow-x-auto">
                        <table class="data-table">
                            <thead><tr><th>Pengguna</th><th>Ditugaskan Oleh</th><th>Tanggal</th><th>Estimasi Kembali</th><th>Status Kembali</th><th>Catatan</th></tr></thead>
                            <tbody>
                                @forelse($asset->assignments as $a)
                                <tr>
                                    <td class="font-medium text-slate-900">{{ $a->assignedTo->name ?? '-' }}</td>
                                    <td>{{ $a->assignedByUser->name ?? '-' }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $a->assigned_date->format('d M Y') }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $a->expected_return_date?->format('d M Y') ?? '-' }}</td>
                                    <td>{!! $a->returned_date ? '<span class="badge badge-active font-mono">' . $a->returned_date->format('d M Y') . '</span>' : '<span class="badge badge-in-progress">Dipinjam</span>' !!}</td>
                                    <td class="text-slate-500 text-xs">{{ $a->notes ?? '-' }}</td>
                                </tr>
                                @empty <tr><td colspan="6" class="text-center text-slate-400 py-6">Belum ada riwayat penugasan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tab: Pemeliharaan --}}
            <div x-show="tab === 'maintenance'" style="display:none;" class="space-y-3">
                <div class="flex justify-end">
                    <a href="{{ route('asset-maintenance.create', ['asset_id' => $asset->id]) }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Tambah Pemeliharaan</a>
                </div>
                <div class="panel">
                    <div class="overflow-x-auto">
                        <table class="data-table">
                            <thead><tr><th>Jenis</th><th>Vendor</th><th>Biaya</th><th>Mulai</th><th>Selesai</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($asset->maintenanceLogs as $m)
                                <tr>
                                    <td class="font-medium text-slate-900">{{ $m->maintenance_type }}</td>
                                    <td>{{ $m->vendor ?? '-' }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $m->cost ? 'Rp ' . number_format($m->cost, 0, ',', '.') : '-' }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $m->start_date->format('d M Y') }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $m->end_date?->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        @php $mc = match($m->status) { 'Completed' => 'badge-active', 'In Progress' => 'badge-in-progress', default => 'badge-open' }; @endphp
                                        <span class="badge {{ $mc }}">{{ $m->status }}</span>
                                    </td>
                                </tr>
                                @empty <tr><td colspan="6" class="text-center text-slate-400 py-6">Belum ada catatan pemeliharaan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tab: Berkas --}}
            <div x-show="tab === 'files'" style="display:none;" class="space-y-4">
                <div class="panel">
                    <div class="panel-header"><div class="panel-title">Unggah Berkas</div></div>
                    <div class="panel-body">
                        <form method="POST" action="{{ route('asset-files.store', $asset) }}" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-center">
                            @csrf
                            <input type="file" name="file" required class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-slate-200 file:text-xs file:font-medium file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100">
                            <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm">Unggah</button>
                        </form>
                    </div>
                </div>

                <div class="panel">
                    <div class="overflow-x-auto">
                        <table class="data-table">
                            <thead><tr><th>Nama Berkas</th><th>Tipe</th><th>Ukuran</th><th>Diunggah Oleh</th><th>Tanggal</th><th class="text-right">Aksi</th></tr></thead>
                            <tbody>
                                @forelse($asset->files as $f)
                                <tr>
                                    <td class="font-medium text-slate-900">{{ $f->file_name }}</td>
                                    <td class="font-mono text-xs">{{ $f->file_type ?? '-' }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $f->human_size }}</td>
                                    <td>{{ $f->uploader->name ?? '-' }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $f->created_at->format('d M Y') }}</td>
                                    <td class="text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('asset-files.download', $f) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Unduh</a>
                                            <form method="POST" action="{{ route('asset-files.destroy', $f) }}" class="inline">@csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('Hapus berkas ini?')" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty <tr><td colspan="6" class="text-center text-slate-400 py-6">Tidak ada berkas terlampir.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tab: Log Audit --}}
            <div x-show="tab === 'logs'" style="display:none;" class="panel">
                <div class="divide-y divide-slate-100">
                    @forelse($asset->auditLogs as $log)
                    <div class="p-4 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="font-semibold text-slate-900">{{ $log->action }}</span>
                                <span class="text-slate-400">oleh {{ $log->user->name ?? 'Sistem' }}</span>
                            </div>
                            @if($log->changes)<pre class="font-mono text-[11px] text-slate-500 mt-1.5 bg-slate-50 border border-slate-200 rounded p-2 whitespace-pre-wrap">{{ json_encode($log->changes, JSON_PRETTY_PRINT) }}</pre>@endif
                        </div>
                        <span class="font-mono text-[11px] text-slate-400 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                    @empty <p class="text-center text-slate-400 text-xs py-8">Belum ada log audit.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Sidebar Details --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Ringkasan Aset</div></div>
                <div class="divide-y divide-slate-100 text-xs">
                    <div class="px-4 py-2.5 flex items-center justify-between">
                        <span class="text-slate-500">Status</span>
                        @php $bc = match($asset->status) { 'Active' => 'badge-active', 'In Repair' => 'badge-in-progress', 'In Stock' => 'badge-open', default => 'badge-closed' }; @endphp
                        <span class="badge {{ $bc }}">{{ $asset->status }}</span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-medium text-slate-900">{{ $asset->category->name ?? '-' }}</span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between">
                        <span class="text-slate-500">Pengguna</span>
                        <span class="font-medium text-slate-900">{{ $asset->assignedUser->name ?? 'Belum ditugaskan' }}</span>
                    </div>
                    <div class="px-4 py-2.5 flex items-center justify-between">
                        <span class="text-slate-500">Kode Inventaris</span>
                        <span class="font-mono text-slate-900">{{ $asset->asset_code }}</span>
                    </div>
                </div>
            </div>

            <div class="panel p-4">
                <form method="POST" action="{{ route('assets.destroy', $asset) }}">@csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin? Data aset ini akan dihapus.')" class="btn-itms btn-itms-danger w-full">Hapus Aset</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
