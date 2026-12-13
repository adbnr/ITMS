<x-app-layout>
    <div class="max-w-2xl">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('guide.index') }}" class="btn-itms btn-itms-secondary btn-itms-sm">← Kembali</a>
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-slate-900">
                    {{ isset($faq) ? 'Ubah FAQ' : 'Tambah FAQ' }}
                </h1>
            </div>
        </div>

        <div class="panel">
            <form method="POST" action="{{ isset($faq) ? route('guide.faqs.update', $faq) : route('guide.faqs.store') }}" class="divide-y divide-slate-200">
                @csrf
                @if(isset($faq)) @method('PUT') @endif

                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Pertanyaan <span class="text-rose-600">*</span></label>
                        <input type="text" name="question" value="{{ old('question', $faq->question ?? '') }}" required maxlength="255" placeholder="Contoh: Bagaimana cara membuat tiket baru?" class="input-itms w-full">
                        @error('question') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">
                            Jawaban <span class="text-rose-600">*</span>
                            <span class="font-normal normal-case text-slate-400">(tag HTML seperti &lt;strong&gt; diperbolehkan)</span>
                        </label>
                        <textarea name="answer" rows="5" required placeholder="Tulis jawaban lengkap di sini..." class="textarea-itms w-full">{{ old('answer', $faq->answer ?? '') }}</textarea>
                        @error('answer') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Urutan Tampil</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" min="0" class="input-itms w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                            <label class="inline-flex items-center gap-2 cursor-pointer pt-2 text-sm text-slate-700">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                                <span>Aktif (tampil di portal publik)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('guide.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">{{ isset($faq) ? 'Perbarui' : 'Simpan' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
