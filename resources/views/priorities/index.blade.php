<x-app-layout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="font-size: 24px; font-weight: 700; color: var(--text-primary);">Prioritas Tiket</h1>
        <a href="{{ route('priorities.create') }}" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 8px 20px; border-radius: 10px; text-decoration: none; font-size: 14px; font-weight: 600;">+ Tambah Prioritas</a>
    </div>
    <div class="panel">
        <div class="panel-body" style="padding: 0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>SLA (Jam)</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($priorities as $p)
                    <tr>
                        <td style="font-weight: 600;">{{ $p->name }}</td>
                        <td>{{ $p->description ?? '-' }}</td>
                        <td>{{ $p->sla_hours }} jam</td>
                        <td>{{ $p->sort_order }}</td>
                        <td>
                            <span class="badge {{ $p->is_active ? 'badge-success' : 'badge-secondary' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('priorities.edit', $p) }}" style="color: var(--primary); font-size: 12px; font-weight: 600; text-decoration: none; padding: 4px 10px; border: 1px solid #c7d2fe; border-radius: 6px; margin-right: 4px;">Edit</a>
                            <form method="POST" action="{{ route('priorities.destroy', $p) }}" style="display: inline;">@csrf @method('DELETE')<button onclick="return confirm('Hapus prioritas ini?')" style="color: #ef4444; font-size: 12px; font-weight: 600; background: none; border: 1px solid #fecaca; border-radius: 6px; padding: 4px 10px; cursor: pointer;">Hapus</button></form>
                        </td>
                    </tr>
                    @empty <tr><td colspan="6" style="text-align:center; color: var(--text-muted); padding: 40px;">Belum ada prioritas.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $priorities->links() }}
        </div>
    </div>
</x-app-layout>