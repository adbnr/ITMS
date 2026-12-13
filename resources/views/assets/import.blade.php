<x-app-layout>
    <div class="max-w-xl">
        <div class="mb-4">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Impor Data Aset</h1>
            <p class="text-xs text-slate-500">Unggah berkas Excel (.xlsx, .xls, .csv) untuk menambahkan banyak aset sekaligus.</p>
        </div>

        <div class="panel">
            <form method="POST" action="{{ route('assets.import.store') }}" enctype="multipart/form-data" class="divide-y divide-slate-200">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-slate-600 mb-1.5">Berkas Excel <span class="text-rose-600">*</span></label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 bg-slate-50">
                        @error('file') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-md p-3.5">
                        <p class="text-xs font-semibold text-slate-800 mb-1.5">Kolom yang Diharapkan:</p>
                        <p class="font-mono text-[11px] text-slate-600 leading-relaxed">name, category, brand, model, serial_number, purchase_date, purchase_cost, supplier, warranty_expiration, location, status, notes</p>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 flex items-center justify-end gap-2">
                    <a href="{{ route('assets.index') }}" class="btn-itms btn-itms-secondary">Batal</a>
                    <button type="submit" class="btn-itms btn-itms-primary">Impor Data</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
