<x-app-layout>
    <div class="mb-4">
        <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1">
            <a href="{{ route('docs.index') }}" class="hover:text-slate-900 no-underline">Basis Pengetahuan</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('docs.show', $documentation) }}" class="hover:text-slate-900 no-underline">{{ Str::limit($documentation->title, 40) }}</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-900 font-medium">Ubah</span>
        </nav>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900">Ubah Dokumen</h1>
    </div>

    <form method="POST" action="{{ route('docs.update', $documentation) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            <div class="lg:col-span-8 space-y-4">
                <div class="panel">
                    <div class="panel-header"><div class="panel-title">Informasi Dokumen</div></div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                            <select name="category_id" id="category_id" required onchange="loadMetaFields(this)" class="select-itms w-full">
                                <option value="">Pilih Kategori…</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" data-slug="{{ $cat->slug }}" {{ (old('category_id', $documentation->category_id) == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Dokumen <span class="text-rose-600">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $documentation->title) }}" required class="input-itms w-full">
                            @error('title') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Ringkasan Singkat</label>
                            <input type="text" name="description" value="{{ old('description', $documentation->description) }}" maxlength="1000" class="input-itms w-full">
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header"><div class="panel-title">Konten Dokumen <span class="text-rose-600">*</span></div></div>
                    <div class="p-5">
                        <textarea name="content" id="content-editor" rows="16" class="textarea-itms w-full">{{ old('content', $documentation->content) }}</textarea>
                        @error('content') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="panel" id="meta-fields-card" style="display: none;">
                    <div class="panel-header">
                        <div>
                            <div class="panel-title">Metadata Terstruktur</div>
                            <p class="text-[11px] text-slate-400">Kolom spesifik sesuai kategori dokumentasi.</p>
                        </div>
                    </div>
                    <div class="p-5" id="meta-fields-container"></div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="panel">
                    <div class="panel-header"><div class="panel-title">Opsi Publikasi</div></div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status <span class="text-rose-600">*</span></label>
                            <select name="status" required class="select-itms w-full">
                                <option value="draft" {{ old('status', $documentation->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $documentation->status) === 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tag</label>
                            @php $selectedTags = old('tags', $documentation->tags->pluck('id')->toArray()); @endphp
                            <select name="tags[]" multiple class="w-full px-2.5 py-1.5 border border-slate-200 rounded text-sm text-slate-900 h-28 focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>{{ $tag->name }}</option>
                                @endforeach
                            </select>
                            <div class="text-[11px] text-slate-400 mt-1">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Ganti Lampiran</label>
                            @if($documentation->attachment)
                            <div class="font-mono text-[11px] text-slate-500 mb-1.5 truncate">
                                Saat ini: {{ $documentation->attachment_original_name ?? basename($documentation->attachment) }}
                            </div>
                            @endif
                            <input type="file" name="attachment" accept=".pdf,.docx,.xlsx,.png,.jpg,.jpeg" class="w-full text-xs text-slate-700">
                            <div class="text-[11px] text-slate-400 mt-1">Kosongkan untuk mempertahankan berkas saat ini.</div>
                            @error('attachment') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex flex-col gap-2 pt-2 border-t border-slate-100">
                            <button type="submit" class="btn-itms btn-itms-primary w-full">Simpan Perubahan</button>
                            <a href="{{ route('docs.show', $documentation) }}" class="btn-itms btn-itms-secondary w-full">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://unpkg.com/tinymce@6/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: '#content-editor',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image table | align lineheight | numlist bullist indent outdent | codesample | removeformat',
            height: 400,
            promotion: false,
            branding: false,
        });

        const metaDefinitions = {
            'network-documentation': [
                { key: 'device_name',  label: 'Nama Perangkat' },
                { key: 'ip_address',   label: 'Alamat IP' },
                { key: 'vlan',         label: 'VLAN' },
                { key: 'location',     label: 'Lokasi' },
                { key: 'notes',        label: 'Catatan', textarea: true },
            ],
            'server-rack-documentation': [
                { key: 'rack_name',        label: 'Nama Rak' },
                { key: 'rack_location',    label: 'Lokasi Rak' },
                { key: 'u_position',       label: 'Posisi U' },
                { key: 'device_installed', label: 'Perangkat Terpasang', textarea: true },
            ],
            'account-documentation': [
                { key: 'system_name',  label: 'Nama Sistem' },
                { key: 'account_type', label: 'Tipe Akun' },
                { key: 'username',     label: 'Nama Pengguna' },
                { key: 'description',  label: 'Deskripsi' },
                { key: 'notes',        label: 'Catatan', textarea: true },
            ],
            'sop-standard-operating-procedure': [
                { key: 'responsible_team', label: 'Tim Penanggung Jawab' },
                { key: 'procedure_steps',  label: 'Langkah Prosedur', textarea: true },
            ],
        };

        const existingMeta = @json($documentation->meta->pluck('value', 'key'));

        function loadMetaFields(select) {
            const slug = select.options[select.selectedIndex]?.dataset.slug || '';
            const card = document.getElementById('meta-fields-card');
            const container = document.getElementById('meta-fields-container');
            const fields = metaDefinitions[slug] || [];
            if (fields.length === 0) { card.style.display = 'none'; return; }
            card.style.display = 'block';
            container.innerHTML = fields.map(f => {
                const val = existingMeta[f.key] || '';
                const input = f.textarea
                    ? `<textarea name="meta[${f.key}]" rows="3" class="textarea-itms w-full">${val}</textarea>`
                    : `<input type="text" name="meta[${f.key}]" value="${val}" class="input-itms w-full ${f.key === 'ip_address' || f.key === 'vlan' || f.key === 'u_position' ? 'font-mono' : ''}">`;
                return `<div class="mb-3 last:mb-0"><label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">${f.label}</label>${input}</div>`;
            }).join('');
        }

        const catSel = document.getElementById('category_id');
        if (catSel.value) loadMetaFields(catSel);
    </script>
</x-app-layout>
