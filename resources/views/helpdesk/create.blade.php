@extends('layouts.helpdesk')

@section('title', 'Buat Tiket — IT Helpdesk')

@section('styles')
<style>
    .page-header {
        margin-bottom: 28px;
    }
    .page-header h1 {
        font-size: 24px;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 4px;
    }
    .page-header p {
        color: var(--gray-500);
        font-size: 14px;
    }
    .form-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    .form-section-title {
        padding: 16px 24px;
        background: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
        font-size: 14px;
        font-weight: 700;
        color: var(--primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-section-body { padding: 24px; }
    .form-section-body + .form-section-title { border-top: 1px solid var(--gray-200); }

    .file-upload {
        border: 2px dashed var(--gray-300);
        border-radius: 8px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
    }
    .file-upload:hover { border-color: var(--primary-lighter); background: #f7fafc; }
    .file-upload.dragover { border-color: var(--primary-lighter); background: #f0f7ff; }
    .file-upload input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 1;
    }
    .file-upload .icon { font-size: 28px; color: var(--gray-400); margin-bottom: 8px; }
    .file-upload .text { font-size: 14px; color: var(--gray-500); }
    .file-upload .hint { font-size: 12px; color: var(--gray-400); margin-top: 4px; }
    .file-list {
        margin-top: 10px;
        text-align: left;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .file-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: var(--gray-50);
        border: 1px solid var(--gray-200);
        border-radius: 6px;
        font-size: 13px;
    }
    .file-item .file-icon { color: var(--primary-lighter); flex-shrink: 0; }
    .file-item .file-name { flex: 1; color: var(--gray-700); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0; }
    .file-item .file-size { color: var(--gray-400); font-size: 11px; flex-shrink: 0; }
    .file-item .file-remove {
        background: none;
        border: none;
        color: var(--gray-400);
        cursor: pointer;
        padding: 4px 6px;
        border-radius: 3px;
        transition: color 0.2s;
        flex-shrink: 0;
        line-height: 1;
    }
    .file-item .file-remove:hover { color: #e53e3e; }
    .file-count {
        margin-top: 6px;
        font-size: 12px;
        color: var(--gray-400);
    }

    .form-actions {
        padding: 20px 24px;
        background: var(--gray-50);
        border-top: 1px solid var(--gray-200);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
</style>
@endsection

@section('content')
<div class="page-header animate-in">
    <h1><i class="fas fa-plus-circle"></i> Buat Tiket Baru</h1>
    <p>Isi formulir di bawah ini untuk melaporkan kendala IT Anda</p>
</div>

<form action="{{ route('helpdesk.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-card animate-in" style="animation-delay:0.1s">
        {{-- Reporter Data --}}
        <div class="form-section-title"><i class="fas fa-user"></i> Data Pelapor</div>
        <div class="form-section-body">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                           value="{{ old('full_name') }}" placeholder="Masukkan nama lengkap">
                    @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Departemen <span class="required">*</span></label>
                    <input type="text" name="department" class="form-control @error('department') is-invalid @enderror"
                           value="{{ old('department') }}" placeholder="Contoh: Produksi, HR, Finance">
                    @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp <span class="required">*</span></label>
                    <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                           value="{{ old('whatsapp') }}" placeholder="08xx-xxxx-xxxx">
                    @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="email@perusahaan.com">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Ticket Data --}}
        <div class="form-section-title"><i class="fas fa-ticket-alt"></i> Detail Kendala</div>
        <div class="form-section-body">
            <div class="form-group">
                <label class="form-label">Judul Laporan <span class="required">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" placeholder="Ringkasan singkat kendala, contoh: Printer lantai 3 tidak bisa print">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi Kendala <span class="required">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="5" placeholder="Jelaskan detail kendala yang Anda alami. Semakin detail, semakin cepat kami bisa membantu...">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Kategori <span class="required">*</span></label>
                    <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                        <option value="">— Pilih Kategori —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Prioritas <span class="required">*</span></label>
                    <select name="priority" class="form-control @error('priority') is-invalid @enderror">
                        @foreach($priorities as $p)
                            <option value="{{ $p->name }}" {{ old('priority', 'Medium') == $p->name ? 'selected' : '' }}>
                                {{ $p->name }}
                                @if($p->description) — {{ $p->description }} @endif
                            </option>
                        @endforeach
                    </select>
                    @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Lampiran (opsional)</label>
                <div class="file-upload" id="fileUploadArea">
                    <input type="file" name="attachment[]" id="attachmentInput" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" multiple>
                    <div class="icon"><i class="fas fa-cloud-upload-alt"></i></div>
                    <div class="text">Klik, seret file ke sini, atau <strong>tempel screenshot (Ctrl+V)</strong></div>
                    <div class="hint">Format: JPG, PNG, PDF, DOC, DOCX — Maks 5MB per file, maksimal 5 file</div>
                </div>
                <div class="file-list" id="fileList"></div>
                <div class="file-count" id="fileCount"></div>
                @error('attachment.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @error('attachment')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <a href="{{ route('helpdesk.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane"></i> Kirim Laporan
            </button>
        </div>
    </div>
</form>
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
            alert('File tidak didukung: ' + file.name + '\nFormat: JPG, PNG, PDF, DOC, DOCX');
            return false;
        }
        if (file.size > MAX_FILE_SIZE) {
            alert('File terlalu besar: ' + file.name + ' (' + formatFileSize(file.size) + ')\nMaksimal 5MB per file');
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
                '<button type="button" class="file-remove" data-index="' + index + '" aria-label="Hapus file">' +
                    '<i class="fas fa-times"></i>' +
                '</button>';
            listEl.appendChild(item);
        });

        countEl.textContent = selectedFiles.length > 0
            ? selectedFiles.length + ' / ' + MAX_FILES + ' file dipilih'
            : '';

        syncInput();
    }

    /**
     * Add files (from picker, drag-drop, or paste). Appends without replacing.
     * @param {FileList|File[]} files
     * @returns {number} number of files actually added
     */
    function addFiles(files) {
        let added = 0;
        Array.from(files).forEach(file => {
            if (selectedFiles.length >= MAX_FILES) {
                alert('Maksimal ' + MAX_FILES + ' file. Hapus file lain terlebih dahulu.');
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

    // File picker — append, jangan replace
    input.addEventListener('change', function () {
        if (this.files && this.files.length) {
            addFiles(this.files);
        }
        // Selalu re-sync dari selectedFiles agar pilihan yang ditolak tidak menempel di input
        syncInput();
    });

    // Hapus file
    listEl.addEventListener('click', function (e) {
        const btn = e.target.closest('.file-remove');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        removeFile(parseInt(btn.dataset.index, 10));
    });

    // ── Paste screenshot (Ctrl+V) — APPEND, tidak mengganti ──────────────────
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

    // Drag & drop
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
