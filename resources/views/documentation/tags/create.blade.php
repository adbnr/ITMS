<x-app-layout>
    <div class="max-w-md">
        <div class="mb-4">
            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-1">
                <a href="{{ route('doc-tags.index') }}" class="hover:text-slate-900 no-underline">Tag Dokumen</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-medium">Tambah</span>
            </nav>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tambah Tag Baru</h1>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('doc-tags.store') }}" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5">
                    <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Nama Tag <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Misal: Kritis, VMware, Firewall…" class="input-itms w-full">
                    @error('name') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('doc-tags.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Buat Tag</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
