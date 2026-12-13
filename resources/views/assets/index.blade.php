<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Inventaris Aset TI</h1>
            <p class="text-xs text-slate-500">Pengelolaan inventaris perangkat keras, penugasan, garansi, dan kode tag aset.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('assets.import') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                Impor Excel
            </a>
            <a href="{{ route('assets.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Ekspor Excel
            </a>
            <button type="button" onclick="openTagFormatModal()" title="Pengaturan Format Tag Aset" class="btn-itms btn-itms-secondary btn-itms-sm px-2.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                Format Tag
            </button>
            <a href="{{ route('assets.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Daftarkan Aset
            </a>
        </div>
    </div>

    {{-- Summary Strip (6 Metrik Rapat, Tabular Nums) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 mb-4">
        <div class="bg-white border border-slate-200 rounded-lg px-3.5 py-2.5">
            <div class="text-[11px] font-medium text-slate-500">Total Aset</div>
            <div class="text-xl font-bold text-slate-900 tabular-nums mt-0.5">{{ $summary['total'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg px-3.5 py-2.5">
            <div class="text-[11px] font-medium text-slate-500">Aktif</div>
            <div class="text-xl font-bold text-emerald-700 tabular-nums mt-0.5">{{ $summary['active'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg px-3.5 py-2.5">
            <div class="text-[11px] font-medium text-slate-500">Dalam Perbaikan</div>
            <div class="text-xl font-bold text-amber-700 tabular-nums mt-0.5">{{ $summary['in_repair'] ?? 0 }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg px-3.5 py-2.5">
            <div class="text-[11px] font-medium text-slate-500">Tersedia (Stok)</div>
            <div class="text-xl font-bold text-blue-700 tabular-nums mt-0.5">{{ $summary['in_stock'] ?? 0 }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg px-3.5 py-2.5">
            <div class="text-[11px] font-medium text-slate-500">Garansi Berakhir</div>
            <div class="text-xl font-bold text-rose-700 tabular-nums mt-0.5">{{ $summary['warranty_expiring'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg px-3.5 py-2.5">
            <div class="text-[11px] font-medium text-slate-500">Ditugaskan</div>
            <div class="text-xl font-bold text-slate-800 tabular-nums mt-0.5">{{ $summary['assigned'] ?? 0 }}</div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('assets.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, tag, atau serial..." class="input-itms w-full sm:w-52">
                <select name="status" class="select-itms">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Asset::STATUSES as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <select name="category_id" class="select-itms">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="location_id" class="select-itms">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                    @endforeach
                </select>
                <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 px-1 cursor-pointer">
                    <input type="checkbox" name="warranty_expiring" value="1" {{ request('warranty_expiring') ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                    Garansi Segera Habis
                </label>
                <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm h-9 px-3.5">Terapkan</button>
                <a href="{{ route('assets.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2 no-underline">Reset</a>
            </form>
        </div>
    </div>

    {{-- Assets Table --}}
    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tag Aset</th>
                        <th>Nama Perangkat</th>
                        <th>Model</th>
                        <th>Kategori</th>
                        <th>Pengguna</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                    <tr>
                        <td class="whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('assets.show', $asset) }}" class="link-primary font-mono text-xs font-semibold" id="asset-tag-label-{{ $asset->id }}">{{ $asset->asset_tag ?? $asset->asset_code }}</a>
                                <button type="button" title="Ubah Tag Aset"
                                    onclick="openTagModal({{ $asset->id }}, '{{ addslashes($asset->asset_tag ?? $asset->asset_code) }}', '{{ route('assets.update-tag', $asset) }}')"
                                    class="p-1 rounded border border-slate-200 bg-white text-slate-400 hover:text-slate-900 hover:border-slate-300 leading-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3 h-3"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                                </button>
                            </div>
                        </td>
                        <td class="text-slate-900 font-medium">{{ $asset->name }}</td>
                        <td class="text-slate-600 text-xs">{{ $asset->display_model }}</td>
                        <td class="text-slate-600">{{ $asset->category->name ?? '-' }}</td>
                        <td class="text-slate-700">{{ $asset->assignedUser->name ?? '-' }}</td>
                        <td class="text-slate-500 text-xs">{{ $asset->display_location }}</td>
                        <td>
                            @php
                                $badgeClass = match($asset->status) {
                                    'Active' => 'badge-active',
                                    'In Repair' => 'badge-in-progress',
                                    'In Stock' => 'badge-open',
                                    'Retired' => 'badge-closed',
                                    'Lost', 'Broken' => 'badge-critical',
                                    default => 'badge-open',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $asset->status }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('assets.show', $asset) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Detail</a>
                                <a href="{{ route('assets.edit', $asset) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <a href="{{ route('assets.qrcode', $asset) }}" class="btn-itms btn-itms-secondary btn-itms-sm font-mono">QR</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-slate-400 py-10">
                            Tidak ada data aset ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $assets->withQueryString()->links() }}
    </div>

    {{-- ─── Change Asset Tag Modal ─── --}}
    <div id="tag-modal" style="display:none;" class="fixed inset-0 z-50 bg-slate-900/40 items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-lg p-5 w-full max-w-md relative">
            <button type="button" onclick="closeTagModal()" class="absolute top-3.5 right-3.5 text-slate-400 hover:text-slate-700 text-lg leading-none bg-transparent border-0 cursor-pointer">&times;</button>
            <h3 class="text-sm font-semibold text-slate-900">Ubah Tag Aset</h3>
            <p id="tag-modal-subtitle" class="text-xs font-mono text-slate-500 mt-0.5 mb-4"></p>

            <div id="tag-modal-error" style="display:none;" class="bg-rose-50 border border-rose-200 rounded p-2.5 text-rose-700 text-xs mb-3"></div>

            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tag Aset Baru</label>
            <input id="tag-modal-input" type="text" maxlength="50" placeholder="Misal: AST-LPT-0099"
                class="input-itms w-full font-mono mb-4"
                onkeydown="if(event.key==='Enter')submitTagChange();">

            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeTagModal()" class="btn-itms btn-itms-secondary">Batal</button>
                <button type="button" onclick="submitTagChange()" id="tag-modal-save-btn" class="btn-itms btn-itms-primary">Simpan Tag</button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div id="tag-toast" style="display:none;" class="fixed bottom-5 right-5 z-50 bg-slate-900 border border-slate-800 text-white px-4 py-2.5 rounded-md text-xs font-medium max-w-sm"></div>

    <script>
        let _tagAssetId = null, _tagUrl = null;

        function openTagModal(assetId, currentTag, url) {
            _tagAssetId = assetId;
            _tagUrl = url;
            document.getElementById('tag-modal-input').value = currentTag;
            document.getElementById('tag-modal-subtitle').textContent = 'ID Aset: ' + assetId + ' · Tag saat ini: ' + currentTag;
            document.getElementById('tag-modal-error').style.display = 'none';
            document.getElementById('tag-modal').style.display = 'flex';
            setTimeout(() => document.getElementById('tag-modal-input').select(), 80);
        }

        function closeTagModal() {
            document.getElementById('tag-modal').style.display = 'none';
        }

        function submitTagChange() {
            const newTag = document.getElementById('tag-modal-input').value.trim();
            if (!newTag) { showModalError('Tag aset tidak boleh kosong.'); return; }

            const btn = document.getElementById('tag-modal-save-btn');
            btn.disabled = true; btn.textContent = 'Menyimpan…';

            fetch(_tagUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-HTTP-Method-Override': 'PATCH',
                },
                body: JSON.stringify({ asset_tag: newTag, _method: 'PATCH' }),
            })
            .then(r => r.json().then(data => ({ ok: r.ok, data })))
            .then(({ ok, data }) => {
                btn.disabled = false; btn.textContent = 'Simpan Tag';
                if (!ok) {
                    const msgs = data.errors?.asset_tag || [data.message || 'Terjadi kesalahan'];
                    showModalError(msgs.join(' '));
                    return;
                }
                const label = document.getElementById('asset-tag-label-' + _tagAssetId);
                if (label) label.textContent = data.asset_tag;
                closeTagModal();
                showToast('Tag aset berhasil diubah menjadi ' + data.asset_tag);
            })
            .catch(() => { btn.disabled = false; btn.textContent = 'Simpan Tag'; showModalError('Terjadi kesalahan jaringan.'); });
        }

        function showModalError(msg) {
            const el = document.getElementById('tag-modal-error');
            el.textContent = msg; el.style.display = 'block';
        }

        function showToast(msg) {
            const t = document.getElementById('tag-toast');
            t.textContent = msg; t.style.display = 'block';
            setTimeout(() => { t.style.display = 'none'; }, 3500);
        }

        document.getElementById('tag-modal').addEventListener('click', function(e) {
            if (e.target === this) closeTagModal();
        });
    </script>

    {{-- ─── Asset Tag Format Settings Modal ─── --}}
    <div id="fmt-modal" style="display:none;" class="fixed inset-0 z-50 bg-slate-900/40 items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-lg w-full max-w-md overflow-hidden relative">
            <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Format Penomoran Tag Aset</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Atur pola pembuatan otomatis tag aset baru.</p>
                </div>
                <button type="button" onclick="closeFmtModal()" class="text-slate-400 hover:text-slate-700 text-lg leading-none bg-transparent border-0 cursor-pointer">&times;</button>
            </div>

            {{-- Live Preview --}}
            <div class="bg-slate-50 border-b border-slate-200 px-5 py-3.5">
                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Pratinjau Tag Berikutnya</div>
                <div id="fmt-preview" class="text-xl font-bold font-mono text-slate-900 tracking-wide">ITMS-000001</div>
            </div>

            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Awalan (Prefix) <span class="text-rose-600">*</span></label>
                    <input id="fmt-prefix" type="text" maxlength="20" placeholder="Misal: ITMS"
                        class="input-itms w-full font-mono uppercase"
                        oninput="this.value=this.value.toUpperCase().replace(/[^A-Z0-9]/g,''); debouncedPreview()">
                    <p class="text-[11px] text-slate-400 mt-1">Hanya huruf dan angka (otomatis huruf kapital).</p>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Pemisah (Separator)</label>
                    <div class="flex gap-2 flex-wrap">
                        <label id="sep-dash"  class="sep-option px-4 py-1.5 rounded border text-sm font-mono font-semibold cursor-pointer" onclick="selectSep('-')">-</label>
                        <label id="sep-slash" class="sep-option px-4 py-1.5 rounded border text-sm font-mono font-semibold cursor-pointer" onclick="selectSep('/')">/</label>
                        <label id="sep-under" class="sep-option px-4 py-1.5 rounded border text-sm font-mono font-semibold cursor-pointer" onclick="selectSep('_')">_</label>
                        <label id="sep-none"  class="sep-option px-3 py-1.5 rounded border text-xs font-medium cursor-pointer" onclick="selectSep('')">Tanpa Pemisah</label>
                    </div>
                    <input type="hidden" id="fmt-separator" value="-">
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                        Jumlah Digit <span class="text-rose-600">*</span> <span id="fmt-digits-label" class="font-mono text-blue-600 font-semibold ml-1">6 digit</span>
                    </label>
                    <input id="fmt-digits" type="range" min="3" max="8" value="6" step="1"
                        class="w-full accent-slate-900 cursor-pointer"
                        oninput="document.getElementById('fmt-digits-label').textContent=this.value+' digit'; document.getElementById('fmt-digits-example').textContent='Contoh: '+String(1).padStart(parseInt(this.value),'0'); debouncedPreview()">
                    <div class="flex justify-between font-mono text-[11px] text-slate-400 mt-1">
                        <span>3</span>
                        <span id="fmt-digits-example">Contoh: 000001</span>
                        <span>8</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nomor Awal / Berikutnya</label>
                    <input id="fmt-next" type="number" min="1" placeholder="Otomatis (deteksi dari database)"
                        class="input-itms w-full font-mono"
                        oninput="debouncedPreview()">
                    <p class="text-[11px] text-slate-400 mt-1">Kosongkan untuk melanjutkan nomor urut terakhir secara otomatis.</p>
                </div>

                <div id="fmt-error" style="display:none;" class="bg-rose-50 border border-rose-200 rounded p-2.5 text-rose-700 text-xs"></div>

                <div class="flex gap-2 justify-end pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeFmtModal()" class="btn-itms btn-itms-secondary">Batal</button>
                    <button type="button" onclick="saveFmtSettings()" id="fmt-save-btn" class="btn-itms btn-itms-primary">Simpan Format</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const _fmtShowUrl = '{{ route("assets.tag-format.show") }}';
        const _fmtSaveUrl = '{{ route("assets.tag-format.save") }}';

        function openTagFormatModal() {
            fetch(_fmtShowUrl, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
                .then(r => r.json())
                .then(data => {
                    document.getElementById('fmt-prefix').value = data.prefix || 'ITMS';
                    document.getElementById('fmt-digits').value = data.digits || 6;
                    document.getElementById('fmt-next').value = data.next_number || '';
                    document.getElementById('fmt-digits-label').textContent = (data.digits || 6) + ' digit';
                    document.getElementById('fmt-digits-example').textContent = 'Contoh: ' + String(1).padStart(data.digits || 6, '0');

                    const sep = data.separator !== undefined ? data.separator : '-';
                    document.getElementById('fmt-separator').value = sep;
                    selectSep(sep, false);

                    const nextNum = data.next_number || data.computed_next || 1;
                    document.getElementById('fmt-next').placeholder = 'Otomatis (berikutnya: ' + nextNum + ')';

                    updatePreview(data.prefix || 'ITMS', sep, data.digits || 6, nextNum);
                    document.getElementById('fmt-error').style.display = 'none';
                });
            document.getElementById('fmt-modal').style.display = 'flex';
        }

        function closeFmtModal() {
            document.getElementById('fmt-modal').style.display = 'none';
        }

        function selectSep(val, triggerPreview = true) {
            document.getElementById('fmt-separator').value = val;
            const map = { '-': 'sep-dash', '/': 'sep-slash', '_': 'sep-under', '': 'sep-none' };
            ['sep-dash','sep-slash','sep-under','sep-none'].forEach(id => {
                const el = document.getElementById(id);
                el.style.border = '1px solid #e2e8f0';
                el.style.background = '#ffffff';
                el.style.color = '#475569';
            });
            const active = document.getElementById(map[val]);
            if (active) {
                active.style.border = '1px solid #0f172a';
                active.style.background = '#f1f5f9';
                active.style.color = '#0f172a';
            }
            if (triggerPreview) debouncedPreview();
        }

        function updatePreview(prefix, sep, digits, next) {
            const tag = prefix + sep + String(Math.max(1, parseInt(next) || 1)).padStart(parseInt(digits), '0');
            document.getElementById('fmt-preview').textContent = tag;
        }

        let _previewTimer = null;
        function debouncedPreview() {
            clearTimeout(_previewTimer);
            _previewTimer = setTimeout(() => {
                const prefix = document.getElementById('fmt-prefix').value.trim() || 'ITMS';
                const sep    = document.getElementById('fmt-separator').value;
                const digits = parseInt(document.getElementById('fmt-digits').value) || 6;
                const next   = parseInt(document.getElementById('fmt-next').value) || 1;
                updatePreview(prefix, sep, digits, next);
            }, 200);
        }

        function saveFmtSettings() {
            const prefix = document.getElementById('fmt-prefix').value.trim();
            const sep    = document.getElementById('fmt-separator').value;
            const digits = parseInt(document.getElementById('fmt-digits').value);
            const nextRaw = document.getElementById('fmt-next').value.trim();
            const next   = nextRaw ? parseInt(nextRaw) : null;

            if (!prefix) { showFmtError('Awalan (prefix) tidak boleh kosong.'); return; }

            const btn = document.getElementById('fmt-save-btn');
            btn.disabled = true; btn.textContent = 'Menyimpan…';
            document.getElementById('fmt-error').style.display = 'none';

            fetch(_fmtSaveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ prefix, separator: sep, digits, next_number: next }),
            })
            .then(r => r.json().then(data => ({ ok: r.ok, data })))
            .then(({ ok, data }) => {
                btn.disabled = false; btn.textContent = 'Simpan Format';
                if (!ok) {
                    const errs = Object.values(data.errors || {}).flat();
                    showFmtError(errs.join(' ') || data.message || 'Terjadi kesalahan');
                    return;
                }
                closeFmtModal();
                showToast('Format tag disimpan. Pratinjau: ' + data.preview);
            })
            .catch(() => { btn.disabled = false; btn.textContent = 'Simpan Format'; showFmtError('Terjadi kesalahan jaringan.'); });
        }

        function showFmtError(msg) {
            const el = document.getElementById('fmt-error');
            el.textContent = msg; el.style.display = 'block';
        }

        document.getElementById('fmt-modal').addEventListener('click', function(e) {
            if (e.target === this) closeFmtModal();
        });
    </script>
</x-app-layout>
