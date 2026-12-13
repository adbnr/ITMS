<x-app-layout>
    <div class="max-w-2xl">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-slate-900">{{ $user->name }}</h1>
                <p class="text-xs text-slate-500">Detail informasi akun pengguna sistem.</p>
            </div>
            <a href="{{ route('users.edit', $user) }}" class="btn-itms btn-itms-primary btn-itms-sm">Ubah Pengguna</a>
        </div>

        <div class="panel">
            <div class="divide-y divide-slate-100 text-xs">
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Email</span>
                    <span class="font-medium text-slate-900">{{ $user->email }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Telepon</span>
                    <span class="font-mono text-slate-900">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Departemen</span>
                    <span class="font-medium text-slate-900">{{ $user->department ?? '-' }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Peran</span>
                    <div class="flex flex-wrap gap-1">
                        @foreach($user->roles as $r)
                            <span class="badge badge-open">{{ $r->name }}</span>
                        @endforeach
                        @if($user->roles->isEmpty()) <span class="text-slate-400">-</span> @endif
                    </div>
                </div>
                <div class="px-4 py-3 flex items-center justify-between">
                    <span class="text-slate-500">Terdaftar</span>
                    <span class="font-mono tabular-nums text-slate-700">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
