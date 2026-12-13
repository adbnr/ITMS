<x-app-layout>
    <div class="max-w-2xl">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('guide.index') }}" class="btn-itms btn-itms-secondary btn-itms-sm">← Kembali</a>
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-slate-900">
                    {{ isset($tip) ? 'Ubah Solusi Mandiri' : 'Tambah Solusi Mandiri' }}
                </h1>
            </div>
        </div>

        <div class="panel">
            <form method="POST" action="{{ isset($tip) ? route('guide.tips.update', $tip) : route('guide.tips.store') }}" class="divide-y divide-slate-200">
                @csrf
                @if(isset($tip)) @method('PUT') @endif

                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kelas Ikon (FontAwesome) <span class="text-rose-600">*</span></label>
                        <input type="text" name="icon" value="{{ old('icon', $tip->icon ?? 'fas fa-lightbulb') }}" required placeholder="Contoh: fas fa-wifi" class="input-itms w-full font-mono">
                        <p class="text-[11px] text-slate-400 mt-1">Referensi ikon: <a href="https://fontawesome.com/icons" target="_blank" class="link-primary">fontawesome.com/icons</a></p>
                        @error('icon') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Warna Latar Ikon <span class="text-rose-600">*</span></label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="icon_bg" value="{{ old('icon_bg', $tip->icon_bg ?? '#dbeafe') }}" class="w-9 h-9 border border-slate-200 rounded cursor-pointer p-0.5 bg-white">
                                <input type="text" id="icon_bg_text" value="{{ old('icon_bg', $tip->icon_bg ?? '#dbeafe') }}" class="input-itms flex-1 font-mono" oninput="syncColor('icon_bg_text','icon_bg_color')">
                            </div>
                            <input type="hidden" name="icon_bg" id="icon_bg_color" value="{{ old('icon_bg', $tip->icon_bg ?? '#dbeafe') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Warna Ikon <span class="text-rose-600">*</span></label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="icon_color_picker" value="{{ old('icon_color', $tip->icon_color ?? '#2563eb') }}" class="w-9 h-9 border border-slate-200 rounded cursor-pointer p-0.5 bg-white" oninput="syncColorPicker(this,'icon_color_text','icon_color')">
                                <input type="text" id="icon_color_text" value="{{ old('icon_color', $tip->icon_color ?? '#2563eb') }}" class="input-itms flex-1 font-mono" oninput="syncColor('icon_color_text','icon_color')">
                            </div>
                            <input type="hidden" name="icon_color" id="icon_color" value="{{ old('icon_color', $tip->icon_color ?? '#2563eb') }}">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $tip->title ?? '') }}" required maxlength="255" placeholder="Contoh: Internet Bermasalah?" class="input-itms w-full">
                        @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Isi / Langkah Solusi <span class="text-rose-600">*</span></label>
                        <textarea name="body" rows="3" required placeholder="Langkah-langkah solusi mandiri..." class="textarea-itms w-full">{{ old('body', $tip->body ?? '') }}</textarea>
                        @error('body') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Urutan Tampil</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $tip->sort_order ?? 0) }}" min="0" class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                            <label class="inline-flex items-center gap-2 cursor-pointer pt-2 text-sm text-slate-700">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $tip->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                                <span>Aktif (tampil di portal publik)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('guide.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">{{ isset($tip) ? 'Perbarui' : 'Simpan' }}</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function syncColor(textId, hiddenId) {
        document.getElementById(hiddenId).value = document.getElementById(textId).value;
    }
    function syncColorPicker(picker, textId, hiddenId) {
        document.getElementById(textId).value = picker.value;
        document.getElementById(hiddenId).value = picker.value;
    }
    document.querySelector('[name="icon_bg"]')?.addEventListener('input', function() {
        document.getElementById('icon_bg_text').value = this.value;
        document.getElementById('icon_bg_color').value = this.value;
    });
    </script>
</x-app-layout>
