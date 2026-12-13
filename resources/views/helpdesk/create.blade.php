@extends('layouts.helpdesk')

@section('title', 'Buat Tiket Baru — ITMS Helpdesk')

@section('styles')
<style>
    .file-upload {
        border: 1px dashed #cbd5e1;
        border-radius: 6px;
        padding: 18px 16px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.15s, background-color 0.15s;
        position: relative;
        background: #f8fafc;
    }
    .file-upload:hover,
    .file-upload.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .file-upload input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 1;
    }
    .file-list {
        margin-top: 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .file-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        font-size: 12px;
    }
    .file-item .file-icon { color: #475569; flex-shrink: 0; }
    .file-item .file-name { flex: 1; color: #0f172a; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0; }
    .file-item .file-size { color: #64748b; font-family: 'JetBrains Mono', monospace; font-size: 11px; flex-shrink: 0; }
    .file-item .file-remove {
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 2px 4px;
        border-radius: 4px;
        flex-shrink: 0;
        line-height: 1;
    }
    .file-item .file-remove:hover { color: #be123c; background: #fff1f2; }
    .file-count {
        margin-top: 6px;
        font-size: 11px;
        font-family: 'JetBrains Mono', monospace;
        color: #64748b;
    }
</style>
@endsection

@section('content')
@php
    $priorityData = $priorities->mapWithKeys(fn($p) => [
        $p->name => [
            'name' => $p->name,
            'description' => $p->description ?? '',
            'sla_hours' => $p->sla_hours,
        ]
    ]);
    $categoryData = $categories->mapWithKeys(fn($c) => [
        (string) $c->id => [
            'name' => $c->name,
            'description' => $c->description ?? '',
        ]
    ]);
    $initialPriority = old('priority', 'Medium');
    $initialCategory = (string) old('category_id', '');
@endphp

<div x-data="{
    selectedPriority: @js($initialPriority),
    selectedCategory: @js($initialCategory),
    priorities: @js($priorityData),
    categories: @js($categoryData),
    get currentPriority() {
        return this.priorities[this.selectedPriority] || Object.values(this.priorities)[0] || { name: '-', sla_hours: 24, description: '' };
    },
    get currentCategory() {
        return this.categories[this.selectedCategory] || null;
    }
}">
    {{-- Header & Breadcrumb --}}
    <div class="pb-4 mb-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('helpdesk.index') }}" class="hover:text-slate-900 no-underline">Beranda</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-medium">Buat Tiket Baru</span>
            </nav>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Formulir Pelaporan Kendala TI</h1>
        </div>
        <a href="{{ route('helpdesk.guide') }}" class="text-xs font-medium text-blue-600 hover:underline no-underline self-start sm:self-auto">
            Cek Panduan Mandiri →
        </a>
    </div>

    {{-- 2-Column Asymmetric Layout: 70% Form Utama | 30% Sticky Panduan --}}
    <div class="grid grid-cols-1 lg:grid-cols-10 gap-5 items-start">
        {{-- Kolom Kiri (70%): Form Terstruktur Rapat --}}
        <div class="lg:col-span-7">
            <form action="{{ route('helpdesk.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="bg-white border border-slate-200 rounded-lg divide-y divide-slate-200 overflow-hidden">
                    {{-- Bagian 1: Data Pelapor --}}
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">1. Data Pelapor</h2>
                            <span class="text-[11px] text-slate-400">Wajib diisi (<span class="text-rose-600">*</span>)</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                    Nama Lengkap <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" name="full_name"
                                       value="{{ old('full_name') }}"
                                       placeholder="Masukkan nama lengkap"
                                       class="w-full h-9 px-3 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('full_name') border-rose-500 @else border-slate-200 @enderror">
                                @error('full_name')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                    Departemen <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" name="department"
                                       value="{{ old('department') }}"
                                       placeholder="Contoh: Produksi, HR, Keuangan"
                                       class="w-full h-9 px-3 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('department') border-rose-500 @else border-slate-200 @enderror">
                                @error('department')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                    Nomor WhatsApp <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" name="whatsapp"
                                       value="{{ old('whatsapp') }}"
                                       placeholder="08xx-xxxx-xxxx"
                                       class="w-full h-9 px-3 font-mono text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('whatsapp') border-rose-500 @else border-slate-200 @enderror">
                                @error('whatsapp')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                    Alamat Email <span class="text-rose-600">*</span>
                                </label>
                                <input type="email" name="email"
                                       value="{{ old('email') }}"
                                       placeholder="nama@perusahaan.com"
                                       class="w-full h-9 px-3 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('email') border-rose-500 @else border-slate-200 @enderror">
                                @error('email')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Detail Kendala --}}
                    <div class="p-5 space-y-4">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">2. Detail Kendala</h2>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                Judul Laporan <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Ringkasan singkat kendala, misal: Printer lantai 3 tidak merespons"
                                   class="w-full h-9 px-3 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('title') border-rose-500 @else border-slate-200 @enderror">
                            @error('title')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                    Kategori <span class="text-rose-600">*</span>
                                </label>
                                <select name="category_id"
                                        x-model="selectedCategory"
                                        class="w-full h-9 px-3 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 @error('category_id') border-rose-500 @else border-slate-200 @enderror">
                                    <option value="">— Pilih Kategori —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                    Prioritas <span class="text-rose-600">*</span>
                                </label>
                                <select name="priority"
                                        x-model="selectedPriority"
                                        class="w-full h-9 px-3 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 @error('priority') border-rose-500 @else border-slate-200 @enderror">
                                    @foreach($priorities as $p)
                                        <option value="{{ $p->name }}" {{ old('priority', 'Medium') == $p->name ? 'selected' : '' }}>
                                            {{ $p->name }}@if($p->description) — {{ $p->description }}@endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('priority')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                Deskripsi Kendala <span class="text-rose-600">*</span>
                            </label>
                            <textarea name="description" rows="5"
                                      placeholder="Jelaskan kronologi, pesan galat (error), lokasi perangkat, atau langkah yang sudah dicoba..."
                                      class="w-full px-3 py-2 text-sm text-slate-900 bg-white border rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 @error('description') border-rose-500 @else border-slate-200 @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                                Lampiran Bukti / Tangkapan Layar (Opsional)
                            </label>
                            <div class="file-upload" id="fileUploadArea">
                                <input type="file" name="attachment[]" id="attachmentInput" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" multiple>
                                <div class="text-xs font-medium text-slate-700">
                                    Klik untuk memilih berkas, seret ke area ini, atau tempel tangkapan layar (<span class="font-mono">Ctrl+V</span>)
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">
                                    Format: <span class="font-mono">JPG, PNG, PDF, DOC, DOCX</span> · Maks. <span class="font-mono">5 MB</span> per berkas · Maks. <span class="font-mono">5</span> berkas
                                </div>
                            </div>
                            <div class="file-list" id="fileList"></div>
                            <div class="file-count" id="fileCount"></div>
                            @error('attachment.*')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                            @error('attachment')<div class="text-xs text-rose-600 mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Bagian 3: Aksi Form --}}
                    <div class="px-5 py-3.5 bg-slate-50 flex items-center justify-between gap-3">
                        <a href="{{ route('helpdesk.index') }}"
                           class="inline-flex items-center justify-center h-9 px-3.5 rounded-md bg-white border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-100 no-underline transition">
                            ← Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md bg-slate-900 border border-slate-900 text-xs font-medium text-white hover:bg-slate-800 transition">
                            Kirim Laporan Tiket
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Kolom Kanan (30%): Sticky Sidebar Panduan Prioritas & SLA --}}
        <aside class="lg:col-span-3 lg:sticky lg:top-20 space-y-4">
            {{-- Estimasi SLA Terpilih --}}
            <div class="bg-white border border-slate-200 rounded-lg p-4">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Estimasi Respons & SLA</div>
                <div class="flex items-baseline justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <div class="text-xs text-slate-500">Target Penyelesaian</div>
                        <div class="text-2xl font-bold text-slate-900 tabular-nums mt-0.5">
                            <span x-text="currentPriority.sla_hours"></span> <span class="text-sm font-medium text-slate-500">jam</span>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded border text-xs font-semibold"
                          :class="{
                              'bg-rose-50 text-rose-700 border-rose-200': selectedPriority === 'Critical',
                              'bg-orange-50 text-orange-700 border-orange-200': selectedPriority === 'High',
                              'bg-amber-50 text-amber-700 border-amber-200': selectedPriority === 'Medium',
                              'bg-emerald-50 text-emerald-700 border-emerald-200': selectedPriority === 'Low'
                          }"
                          x-text="selectedPriority"></span>
                </div>

                <div class="mt-3 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Kategori Dipilih</span>
                        <span class="font-medium text-slate-900" x-text="currentCategory ? currentCategory.name : 'Belum dipilih'"></span>
                    </div>
                    <template x-if="currentCategory && currentCategory.description">
                        <p class="text-[11px] text-slate-500 bg-slate-50 border border-slate-200 rounded p-2 mt-1.5" x-text="currentCategory.description"></p>
                    </template>
                </div>
            </div>

            {{-- Panduan Tingkat Prioritas --}}
            <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                <div class="px-4 py-2.5 bg-slate-50/80 border-b border-slate-200">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700">Panduan Tingkat Prioritas</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($priorities as $p)
                        @php
                            $badgeStyle = match(strtolower($p->name)) {
                                'critical' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'high' => 'bg-orange-50 text-orange-700 border-orange-200',
                                'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            };
                            $criteria = match(strtolower($p->name)) {
                                'critical' => 'Sistem inti mati total atau berdampak ke seluruh divisi.',
                                'high' => 'Operasional utama terhambat dan tidak ada solusi sementara.',
                                'medium' => 'Kendala pada satu pengguna/unit, masih ada jalur kerja alternatif.',
                                default => 'Permintaan informasi, konfigurasi minor, atau pembaruan non-mendesak.',
                            };
                        @endphp
                        <div class="p-3 transition" :class="selectedPriority === @js($p->name) ? 'bg-slate-50' : ''">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="px-1.5 py-0.5 rounded border text-[11px] font-semibold {{ $badgeStyle }}">{{ $p->name }}</span>
                                <span class="font-mono text-[11px] font-medium text-slate-600 tabular-nums">SLA {{ $p->sla_hours }} jam</span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $p->description ? $p->description . ' — ' : '' }}{{ $criteria }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Daftar Periksa Pelaporan --}}
            <div class="bg-white border border-slate-200 rounded-lg p-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">Informasi Pendukung</h3>
                <ul class="space-y-1.5 text-xs text-slate-600 list-disc pl-4">
                    <li>Sertakan kode aset (misal <span class="font-mono text-slate-800">AST-001</span>) bila kendala terkait perangkat keras.</li>
                    <li>Tempel tangkapan layar pesan galat langsung dengan <span class="font-mono text-slate-800">Ctrl+V</span>.</li>
                    <li>Nomor tiket & tautan pelacakan akan dikirimkan ke email pelapor.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const MAX_FILES = 5;
    const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB
    const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];

    /** @type {File[]} */
    let selectedFiles = [];

    const input = document.getElementById('attachmentInput');
    const listEl = document.getElementById('fileList');
    const countEl = document.getElementById('fileCount');
    const uploadArea = document.getElementById('fileUploadArea');

    function formatFileSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function fileExt(name) {
        const parts = name.split('.');
        return parts.length > 1 ? parts.pop().toLowerCase() : '';
    }

    function validateFile(file) {
        const ext = fileExt(file.name);
        if (!ALLOWED_EXT.includes(ext)) {
            alert('Format berkas tidak didukung: ' + file.name + '\nFormat yang diizinkan: JPG, PNG, PDF, DOC, DOCX');
            return false;
        }
        if (file.size > MAX_FILE_SIZE) {
            alert('Ukuran berkas melebihi batas: ' + file.name + ' (' + formatFileSize(file.size) + ')\nMaksimal 5 MB per berkas');
            return false;
        }
        return true;
    }

    function isDuplicate(file) {
        return selectedFiles.some(f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified);
    }

    function iconForFile(file) {
        const ext = fileExt(file.name);
        if (['jpg', 'jpeg', 'png'].includes(ext)) return 'fa-file-image';
        if (ext === 'pdf') return 'fa-file-pdf';
        if (['doc', 'docx'].includes(ext)) return 'fa-file-word';
        return 'fa-file';
    }

    function syncInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        input.files = dt.files;
    }

    function renderFileList() {
        listEl.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'file-item';
            item.innerHTML =
                '<i class="fas ' + iconForFile(file) + ' file-icon"></i>' +
                '<span class="file-name" title="' + escapeHtml(file.name) + '">' + escapeHtml(file.name) + '</span>' +
                '<span class="file-size">' + formatFileSize(file.size) + '</span>' +
                '<button type="button" class="file-remove" data-index="' + index + '" aria-label="Hapus berkas">' +
                    '<i class="fas fa-times"></i>' +
                '</button>';
            listEl.appendChild(item);
        });

        countEl.textContent = selectedFiles.length > 0
            ? selectedFiles.length + ' / ' + MAX_FILES + ' berkas dipilih'
            : '';

        syncInput();
    }

    function addFiles(files) {
        let added = 0;
        Array.from(files).forEach(file => {
            if (selectedFiles.length >= MAX_FILES) {
                alert('Maksimal ' + MAX_FILES + ' berkas. Hapus berkas lain terlebih dahulu.');
                return;
            }
            if (!validateFile(file)) return;
            if (isDuplicate(file)) return;
            selectedFiles.push(file);
            added++;
        });
        if (added > 0) renderFileList();
        return added;
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        renderFileList();
    }

    function flashUploadArea() {
        uploadArea.classList.add('dragover');
        setTimeout(() => uploadArea.classList.remove('dragover'), 1500);
    }

    input.addEventListener('change', function () {
        if (this.files && this.files.length) {
            addFiles(this.files);
        }
        syncInput();
    });

    listEl.addEventListener('click', function (e) {
        const btn = e.target.closest('.file-remove');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        removeFile(parseInt(btn.dataset.index, 10));
    });

    document.addEventListener('paste', function (e) {
        const items = (e.clipboardData || e.originalEvent?.clipboardData)?.items;
        if (!items) return;

        const pasted = [];
        for (const item of items) {
            if (!item.type.startsWith('image/')) continue;
            const blob = item.getAsFile();
            if (!blob) continue;

            const ext = (item.type.split('/')[1] || 'png').replace('jpeg', 'jpg');
            const name = 'screenshot-' + Date.now() + '-' + pasted.length + '.' + ext;
            pasted.push(new File([blob], name, { type: item.type }));
        }

        if (pasted.length === 0) return;

        const added = addFiles(pasted);
        if (added > 0) {
            flashUploadArea();
            e.preventDefault();
        }
    });

    ['dragenter', 'dragover'].forEach(evt => {
        uploadArea.addEventListener(evt, e => {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.add('dragover');
        });
    });
    ['dragleave', 'drop'].forEach(evt => {
        uploadArea.addEventListener(evt, e => {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('dragover');
        });
    });
    uploadArea.addEventListener('drop', e => {
        if (e.dataTransfer?.files?.length) {
            addFiles(e.dataTransfer.files);
        }
    });
</script>
@endsection
