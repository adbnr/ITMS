<x-app-layout>
    <div class="max-w-3xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Buat Tiket Baru</h1>
            <p class="text-xs text-slate-500">Catat permintaan dukungan atau insiden internal untuk ditangani tim TI.</p>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('tickets.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Judul Tiket <span class="text-rose-600">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="input-itms w-full" required>
                        @error('title') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi Kendala <span class="text-rose-600">*</span></label>
                        <textarea name="description" rows="4" class="textarea-itms w-full" required>{{ old('description') }}</textarea>
                        @error('description') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                            <select name="category_id" class="select-itms w-full" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Prioritas <span class="text-rose-600">*</span></label>
                            <select name="priority" class="select-itms w-full" required>
                                @foreach(['Low', 'Medium', 'High', 'Critical'] as $p)
                                    <option value="{{ $p }}" {{ old('priority', 'Medium') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                            @error('priority') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Tugaskan Kepada (Opsional)</label>
                        <select name="assigned_to" class="select-itms w-full">
                            <option value="">Belum Ditugaskan</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}" {{ old('assigned_to') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('tickets.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Buat Tiket</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
