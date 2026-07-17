<x-app-layout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="font-size: 24px; font-weight: 700; color: var(--text-primary);">Kategori Tiket</h1>
        <a href="{{ route('categories.create') }}" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 8px 20px; border-radius: 10px; text-decoration: none; font-size: 14px; font-weight: 600;">+ Tambah Kategori</a>
    </div>
    <div class="panel"><div class="panel-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Icon</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td style="font-weight: 600;">{{ $cat->name }}</td>
                    <td><span class="badge {{ $cat->type === 'ticket' ? 'badge-primary' : 'badge-info' }}">{{ $cat->type === 'ticket' ? 'Tiket' : 'Aset' }}</span></td>
                    <td>{{ $cat->icon ? '<i class="fas fa-' . $cat->icon . '"></i>' : '-' }}</td>
                    <td>{{ $cat->description ?? '-' }}</td>
                    <td style="white-space: nowrap;">
                        <a href="{{ route('categories.edit', $cat) }}" style="color: var(--primary); font-size: 12px; font-weight: 600; text-decoration: none; padding: 4px 10px; border: 1px solid #c7d2fe; border-radius: 6px; margin-right: 4px;">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $cat) }}" style="display: inline;">@csrf @method('DELETE')<button onclick="return confirm('Hapus kategori ini?')" style="color: #ef4444; font-size: 12px; font-weight: 600; background: none; border: 1px solid #fecaca; border-radius: 6px; padding: 4px 10px; cursor: pointer;">Hapus</button></form>
                    </td>
                </tr>
                @empty <tr><td colspan="5" style="text-align:center; color: var(--text-muted); padding: 40px;">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $categories->links() }}
    </div></div>
</x-app-layout>