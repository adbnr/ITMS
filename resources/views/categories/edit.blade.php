<x-app-layout>
    <h1 style="font-size: 24px; font-weight: 700; color: var(--text-primary); margin-bottom: 24px;">Edit Kategori: {{ $category->name }}</h1>
    <div class="panel"><div class="panel-body" style="padding: 24px;">
        <form method="POST" action="{{ route('categories.update', $category) }}">@csrf @method('PUT')
            <div style="display: grid; gap: 16px; max-width: 600px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Nama Kategori <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none;">
                    @error('name')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Tipe <span class="required">*</span></label>
                    <select name="type" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none;">
                        <option value="ticket" {{ old('type', $category->type) === 'ticket' ? 'selected' : '' }}>Tiket</option>
                        <option value="asset" {{ old('type', $category->type) === 'asset' ? 'selected' : '' }}>Aset</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Icon (FontAwesome class, e.g. server, laptop, printer)</label>
                    <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none;">
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Deskripsi</label>
                    <textarea name="description" rows="3" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none; resize: vertical;">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; border: none; cursor: pointer;">Simpan</button>
                <a href="{{ route('categories.index') }}" style="padding: 10px 24px; border: 1px solid var(--border-color); border-radius: 8px; text-decoration: none; color: var(--text-secondary); font-size: 14px;">Batal</a>
            </div>
        </form>
    </div></div>
</x-app-layout>