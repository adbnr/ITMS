<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Manajemen Pengguna</h1>
            <p class="text-xs text-slate-500">Pengelolaan akun, peran akses (role), dan status aktivasi pengguna sistem.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('users.export') }}" class="btn-itms btn-itms-secondary btn-itms-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Ekspor Excel
            </a>
            <a href="{{ route('users.create') }}" class="btn-itms btn-itms-primary btn-itms-sm">+ Pengguna Baru</a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="input-itms w-full sm:w-56">
                <select name="role" class="select-itms">
                    <option value="">Semua Peran</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->slug }}" {{ request('role') == $role->slug ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="select-itms">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn-itms btn-itms-primary btn-itms-sm h-9 px-3.5">Terapkan</button>
                <a href="{{ route('users.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2 no-underline">Reset</a>
            </form>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Departemen</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded border border-slate-200 bg-slate-50 inline-flex items-center justify-center font-mono text-[11px] font-semibold text-slate-700 shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </span>
                                <a href="{{ route('users.show', $user) }}" class="font-semibold text-slate-900 hover:underline no-underline">{{ $user->name }}</a>
                            </div>
                        </td>
                        <td class="text-xs text-slate-600">{{ $user->email }}</td>
                        <td class="text-xs text-slate-500">{{ $user->department ?? '-' }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @foreach($user->roles as $role)
                                    <span class="badge badge-open">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('users.edit', $user) }}" class="btn-itms btn-itms-secondary btn-itms-sm">Ubah</a>
                                <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-itms btn-itms-secondary btn-itms-sm {{ $user->is_active ? 'text-amber-700' : 'text-emerald-700' }}">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pengguna {{ addslashes($user->name) }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-itms btn-itms-danger btn-itms-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-slate-400 py-10">Tidak ada pengguna ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->withQueryString()->links() }}
    </div>
</x-app-layout>
