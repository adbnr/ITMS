<x-app-layout>
    <h1 style="font-size: 24px; font-weight: 700; color: var(--text-primary); margin-bottom: 24px;">Edit Prioritas: {{ $priority->name }}</h1>
    <div class="panel"><div class="panel-body" style="padding: 24px;">
        <form method="POST" action="{{ route('priorities.update', $priority) }}">@csrf @method('PUT')
            <div style="display: grid; gap: 16px; max-width: 600px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Nama Prioritas <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $priority->name) }}" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none;">
                    @error('name')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Deskripsi</label>
                    <textarea name="description" rows="3" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none; resize: vertical;">{{ old('description', $priority->description) }}</textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">SLA (Jam) <span class="required">*</span></label>
                        <input type="number" name="sla_hours" value="{{ old('sla_hours', $priority->sla_hours) }}" required min="1" max="8760" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none;">
                        @error('sla_hours')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Urutan <span class="required">*</span></label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $priority->sort_order) }}" required min="0" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none;">
                    </div>
                </div>
                <div>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--text-secondary); cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $priority->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                        Aktif
                    </label>
                </div>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; border: none; cursor: pointer;">Simpan</button>
                <a href="{{ route('priorities.index') }}" style="padding: 10px 24px; border: 1px solid var(--border-color); border-radius: 8px; text-decoration: none; color: var(--text-secondary); font-size: 14px;">Batal</a>
            </div>
        </form>
    </div></div>
</x-app-layout>