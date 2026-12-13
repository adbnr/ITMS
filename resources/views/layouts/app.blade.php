<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ITMS — Manajemen Layanan TI</title>

        {{-- Favicon --}}
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

        <!-- Fonts: Inter + JetBrains Mono -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        @php
            $user = auth()->user();
            $routeName = request()->route()?->getName() ?? '';

            $breadcrumbMap = [
                'dashboard' => ['Operasional', 'Dashboard'],
                'tickets.index' => ['Operasional', 'Tiket Aktif'],
                'tickets.create' => ['Operasional', 'Buat Tiket Baru'],
                'tickets.show' => ['Operasional', 'Detail Tiket'],
                'tickets.edit' => ['Operasional', 'Ubah Tiket'],
                'tickets.history' => ['Operasional', 'Riwayat Tiket'],
                'assets.index' => ['Manajemen Aset', 'Inventaris Aset'],
                'assets.create' => ['Manajemen Aset', 'Daftarkan Aset'],
                'assets.show' => ['Manajemen Aset', 'Detail Aset'],
                'assets.edit' => ['Manajemen Aset', 'Ubah Aset'],
                'assets.import' => ['Manajemen Aset', 'Impor Aset'],
                'assets.qrcode' => ['Manajemen Aset', 'Kode QR Aset'],
                'manufacturers.index' => ['Manajemen Aset', 'Pabrikan'],
                'manufacturers.create' => ['Manajemen Aset', 'Tambah Pabrikan'],
                'manufacturers.edit' => ['Manajemen Aset', 'Ubah Pabrikan'],
                'asset-models.index' => ['Manajemen Aset', 'Model Perangkat'],
                'asset-models.create' => ['Manajemen Aset', 'Tambah Model'],
                'asset-models.edit' => ['Manajemen Aset', 'Ubah Model'],
                'locations.index' => ['Manajemen Aset', 'Lokasi'],
                'locations.create' => ['Manajemen Aset', 'Tambah Lokasi'],
                'locations.edit' => ['Manajemen Aset', 'Ubah Lokasi'],
                'asset-maintenance.index' => ['Manajemen Aset', 'Pemeliharaan Aset'],
                'asset-maintenance.create' => ['Manajemen Aset', 'Catat Pemeliharaan'],
                'asset-maintenance.edit' => ['Manajemen Aset', 'Ubah Pemeliharaan'],
                'software.index' => ['Manajemen Aset', 'Perangkat Lunak & Lisensi'],
                'software.create' => ['Manajemen Aset', 'Tambah Perangkat Lunak'],
                'software.edit' => ['Manajemen Aset', 'Ubah Perangkat Lunak'],
                'licenses.index' => ['Manajemen Aset', 'Lisensi'],
                'licenses.create' => ['Manajemen Aset', 'Tambah Lisensi'],
                'licenses.edit' => ['Manajemen Aset', 'Ubah Lisensi'],
                'incidents.index' => ['Operasi TI', 'Insiden'],
                'incidents.create' => ['Operasi TI', 'Catat Insiden'],
                'incidents.show' => ['Operasi TI', 'Detail Insiden'],
                'incidents.edit' => ['Operasi TI', 'Ubah Insiden'],
                'change-requests.index' => ['Operasi TI', 'Permintaan Perubahan'],
                'change-requests.create' => ['Operasi TI', 'Ajukan Perubahan'],
                'change-requests.show' => ['Operasi TI', 'Detail Perubahan'],
                'maintenance.index' => ['Operasi TI', 'Jadwal Pemeliharaan'],
                'maintenance.create' => ['Operasi TI', 'Buat Jadwal'],
                'maintenance.show' => ['Operasi TI', 'Detail Jadwal'],
                'docs.index' => ['Dokumentasi TI', 'Basis Pengetahuan'],
                'docs.create' => ['Dokumentasi TI', 'Buat Dokumen'],
                'docs.show' => ['Dokumentasi TI', 'Detail Dokumen'],
                'docs.edit' => ['Dokumentasi TI', 'Ubah Dokumen'],
                'doc-categories.index' => ['Dokumentasi TI', 'Kategori Dokumen'],
                'doc-categories.create' => ['Dokumentasi TI', 'Tambah Kategori'],
                'doc-categories.edit' => ['Dokumentasi TI', 'Ubah Kategori'],
                'doc-tags.index' => ['Dokumentasi TI', 'Tag Dokumen'],
                'doc-tags.create' => ['Dokumentasi TI', 'Tambah Tag'],
                'doc-tags.edit' => ['Dokumentasi TI', 'Ubah Tag'],
                'reports.tickets' => ['Analitik', 'Laporan Tiket'],
                'reports.assets' => ['Analitik', 'Laporan Aset'],
                'reports.sla' => ['Analitik', 'Laporan SLA'],
                'users.index' => ['Administrasi', 'Pengguna'],
                'users.create' => ['Administrasi', 'Tambah Pengguna'],
                'users.show' => ['Administrasi', 'Detail Pengguna'],
                'users.edit' => ['Administrasi', 'Ubah Pengguna'],
                'priorities.index' => ['Administrasi', 'Prioritas Tiket'],
                'priorities.create' => ['Administrasi', 'Tambah Prioritas'],
                'priorities.edit' => ['Administrasi', 'Ubah Prioritas'],
                'categories.index' => ['Administrasi', 'Kategori Tiket'],
                'categories.create' => ['Administrasi', 'Tambah Kategori'],
                'categories.edit' => ['Administrasi', 'Ubah Kategori'],
                'guide.index' => ['Administrasi', 'Panduan & FAQ'],
                'guide.tips.create' => ['Administrasi', 'Tambah Panduan'],
                'guide.tips.edit' => ['Administrasi', 'Ubah Panduan'],
                'guide.faqs.create' => ['Administrasi', 'Tambah FAQ'],
                'guide.faqs.edit' => ['Administrasi', 'Ubah FAQ'],
                'profile.edit' => ['Akun', 'Pengaturan Profil'],
            ];

            $crumbs = $breadcrumbMap[$routeName] ?? ['Workspace', 'Ringkasan'];

            $commandItems = [
                ['label' => 'Dashboard Operasional', 'group' => 'Navigasi', 'url' => route('dashboard'), 'shortcut' => 'G D'],
                ['label' => 'Daftar Tiket Aktif', 'group' => 'Navigasi', 'url' => route('tickets.index'), 'shortcut' => 'G T'],
                ['label' => 'Buat Tiket Baru', 'group' => 'Aksi Cepat', 'url' => route('tickets.create'), 'shortcut' => 'C T'],
                ['label' => 'Riwayat Tiket', 'group' => 'Navigasi', 'url' => route('tickets.history'), 'shortcut' => ''],
                ['label' => 'Basis Pengetahuan (Dokumentasi TI)', 'group' => 'Navigasi', 'url' => route('docs.index'), 'shortcut' => 'G K'],
                ['label' => 'Portal Helpdesk Publik', 'group' => 'Portal', 'url' => route('helpdesk.index'), 'shortcut' => ''],
            ];

            if ($user->hasAnyRole(['admin', 'it-staff'])) {
                $commandItems[] = ['label' => 'Inventaris Aset TI', 'group' => 'Manajemen Aset', 'url' => route('assets.index'), 'shortcut' => 'G A'];
                $commandItems[] = ['label' => 'Daftarkan Aset Baru', 'group' => 'Aksi Cepat', 'url' => route('assets.create'), 'shortcut' => 'C A'];
                $commandItems[] = ['label' => 'Pemeliharaan Aset', 'group' => 'Manajemen Aset', 'url' => route('asset-maintenance.index'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Perangkat Lunak & Lisensi', 'group' => 'Manajemen Aset', 'url' => route('software.index'), 'shortcut' => ''];
            }

            if ($user->hasAnyRole(['admin', 'it-staff', 'manager'])) {
                $commandItems[] = ['label' => 'Daftar Insiden', 'group' => 'Operasi TI', 'url' => route('incidents.index'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Permintaan Perubahan (RFC)', 'group' => 'Operasi TI', 'url' => route('change-requests.index'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Jadwal Pemeliharaan', 'group' => 'Operasi TI', 'url' => route('maintenance.index'), 'shortcut' => ''];
            }

            if ($user->hasAnyRole(['admin', 'manager'])) {
                $commandItems[] = ['label' => 'Laporan Tiket & SLA', 'group' => 'Analitik', 'url' => route('reports.tickets'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Laporan Aset', 'group' => 'Analitik', 'url' => route('reports.assets'), 'shortcut' => ''];
            }

            if ($user->hasRole('admin')) {
                $commandItems[] = ['label' => 'Manajemen Pengguna', 'group' => 'Administrasi', 'url' => route('users.index'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Prioritas Tiket & SLA', 'group' => 'Administrasi', 'url' => route('priorities.index'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Kategori Tiket', 'group' => 'Administrasi', 'url' => route('categories.index'), 'shortcut' => ''];
                $commandItems[] = ['label' => 'Kelola Panduan & FAQ', 'group' => 'Administrasi', 'url' => route('guide.index'), 'shortcut' => ''];
            }
        @endphp

        <div class="app-layout"
             x-data="{
                sidebarOpen: false,
                cmdOpen: false,
                cmdQuery: '',
                cmdSelected: 0,
                cmdItems: @js($commandItems),
                get filteredCmd() {
                    const q = this.cmdQuery.trim().toLowerCase();
                    if (!q) return this.cmdItems;
                    return this.cmdItems.filter(i => i.label.toLowerCase().includes(q) || i.group.toLowerCase().includes(q));
                },
                openCmd() {
                    this.cmdOpen = true;
                    this.cmdQuery = '';
                    this.cmdSelected = 0;
                    this.$nextTick(() => this.$refs.cmdInput?.focus());
                }
             }"
             @keydown.window="
                if ((($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k')) {
                    $event.preventDefault();
                    cmdOpen ? (cmdOpen = false) : openCmd();
                } else if ($event.key === 'Escape' && cmdOpen) {
                    cmdOpen = false;
                }
             ">

            {{-- ─── Sidebar Overlay (Mobile) ─── --}}
            <div class="sidebar-overlay" :class="{ 'active': sidebarOpen }" @click="sidebarOpen = false"></div>

            {{-- ─── Slim Sidebar (w-60) ─── --}}
            <aside class="sidebar w-60" :class="{ 'open': sidebarOpen }">
                {{-- Brand --}}
                <div class="sidebar-brand">
                    <a href="{{ route('dashboard') }}" class="sidebar-brand-link">
                        <img src="/logo.png" alt="ITMS" class="w-7 h-7 rounded border border-slate-200 object-contain bg-white p-0.5 shrink-0">
                        <div class="sidebar-brand-text">
                            ITMS
                            <span class="sidebar-brand-version">v1.0</span>
                        </div>
                    </a>
                </div>

                {{-- Navigation --}}
                <nav class="sidebar-nav" aria-label="Navigasi Utama">
                    <div class="sidebar-section-label">Operasional</div>

                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('tickets.index') }}" class="sidebar-link {{ request()->routeIs('tickets.index') || request()->routeIs('tickets.create') || request()->routeIs('tickets.show') || request()->routeIs('tickets.edit') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                        <span>Tiket Aktif</span>
                        @php $openTickets = \App\Models\Ticket::active()->count(); @endphp
                        @if($openTickets > 0)
                            <span class="sidebar-link-badge">{{ $openTickets }}</span>
                        @endif
                    </a>

                    <a href="{{ route('tickets.history') }}" class="sidebar-link {{ request()->routeIs('tickets.history') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Riwayat Tiket</span>
                    </a>

                    @if(auth()->user()->hasAnyRole(['admin', 'it-staff']))
                    <div class="sidebar-section-label">Manajemen Aset</div>

                    <a href="{{ route('assets.index') }}" class="sidebar-link {{ request()->routeIs('assets.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6.878V6a2.25 2.25 0 0 1 2.25-2.25h7.5A2.25 2.25 0 0 1 18 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 0 0 4.5 9v.878m13.5-3A2.25 2.25 0 0 1 19.5 9v.878m0 0a2.246 2.246 0 0 0-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0 1 21 12v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6c0-1.243 1.007-2.25 2.25-2.25h13.5" />
                        </svg>
                        <span>Inventaris Aset</span>
                    </a>

                    <a href="{{ route('manufacturers.index') }}" class="sidebar-link {{ request()->routeIs('manufacturers.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <span>Pabrikan</span>
                    </a>

                    <a href="{{ route('asset-models.index') }}" class="sidebar-link {{ request()->routeIs('asset-models.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25Z" />
                        </svg>
                        <span>Model Perangkat</span>
                    </a>

                    <a href="{{ route('locations.index') }}" class="sidebar-link {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>Lokasi</span>
                    </a>

                    <a href="{{ route('asset-maintenance.index') }}" class="sidebar-link {{ request()->routeIs('asset-maintenance.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                        </svg>
                        <span>Pemeliharaan Aset</span>
                    </a>

                    <a href="{{ route('software.index') }}" class="sidebar-link {{ request()->routeIs('software.*') || request()->routeIs('licenses.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                        </svg>
                        <span>Perangkat Lunak & Lisensi</span>
                    </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['admin', 'it-staff', 'manager']))
                    <div class="sidebar-section-label">Operasi TI</div>

                    <a href="{{ route('incidents.index') }}" class="sidebar-link {{ request()->routeIs('incidents.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>Insiden</span>
                    </a>

                    <a href="{{ route('change-requests.index') }}" class="sidebar-link {{ request()->routeIs('change-requests.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 0 0-3.7-3.7 48.678 48.678 0 0 0-7.324 0 4.006 4.006 0 0 0-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 0 0 3.7 3.7 48.656 48.656 0 0 0 7.324 0 4.006 4.006 0 0 0 3.7-3.7c.017-.22.032-.441.046-.662M4.5 12l3 3m-3-3-3 3" />
                        </svg>
                        <span>Permintaan Perubahan</span>
                    </a>

                    <a href="{{ route('maintenance.index') }}" class="sidebar-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <span>Jadwal Pemeliharaan</span>
                    </a>
                    @endif

                    {{-- Dokumentasi TI (semua pengguna) --}}
                    <div class="sidebar-section-label">Dokumentasi TI</div>

                    <a href="{{ route('docs.index') }}" class="sidebar-link {{ request()->routeIs('docs.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        <span>Basis Pengetahuan</span>
                    </a>

                    @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('doc-categories.index') }}" class="sidebar-link {{ request()->routeIs('doc-categories.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                        </svg>
                        <span>Kategori Dokumen</span>
                    </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['admin','manager']))
                    <a href="{{ route('doc-tags.index') }}" class="sidebar-link {{ request()->routeIs('doc-tags.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        <span>Tag Dokumen</span>
                    </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['admin', 'manager']))
                    <div class="sidebar-section-label">Analitik</div>
                    <a href="{{ route('reports.tickets') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                        <span>Laporan & Analitik</span>
                    </a>
                    @endif

                    @if(auth()->user()->hasRole('admin'))
                    <div class="sidebar-section-label">Administrasi</div>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <span>Pengguna</span>
                    </a>

                    <a href="{{ route('priorities.index') }}" class="sidebar-link {{ request()->routeIs('priorities.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0-3.75-3.75M17.25 21l3.75-3.75" />
                        </svg>
                        <span>Prioritas Tiket</span>
                    </a>

                    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        </svg>
                        <span>Kategori Tiket</span>
                    </a>

                    <a href="{{ route('guide.index') }}" class="sidebar-link {{ request()->routeIs('guide.*') ? 'active' : '' }}">
                        <svg class="sidebar-link-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                        <span>Panduan & FAQ</span>
                    </a>
                    @endif
                </nav>

                {{-- User Profile --}}
                <div class="sidebar-user" x-data="{ userMenuOpen: false }" @click.outside="userMenuOpen = false">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                        <div class="sidebar-user-role">
                            @php
                                $roles = Auth::user()->roles->pluck('name');
                                $roleLabels = $roles->map(fn($r) => match($r) {
                                    'admin' => 'Administrator',
                                    'it-staff' => 'Staf TI',
                                    'manager' => 'Manajer',
                                    'user' => 'Pengguna',
                                    default => ucfirst($r),
                                });
                            @endphp
                            {{ $roleLabels->join(', ') ?: 'Pengguna' }}
                        </div>
                    </div>
                    <div class="sidebar-user-menu-wrap">
                        <button type="button" class="sidebar-user-menu-btn" @click.stop="userMenuOpen = !userMenuOpen" title="Menu Akun" aria-label="Menu Akun">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </button>
                        <div class="sidebar-user-dropdown" x-show="userMenuOpen"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             style="display:none;">
                            <a href="{{ route('profile.edit') }}" class="sidebar-user-dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                Profil Akun
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="sidebar-user-dropdown-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- ─── Main Content ─── --}}
            <div class="main-content">
                {{-- Top Header Bar: Breadcrumb + Global Command Search (Ctrl+K) + Quick Actions --}}
                <header class="main-header">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" class="mobile-menu-btn shrink-0" @click="sidebarOpen = !sidebarOpen" aria-label="Buka menu navigasi">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <nav class="flex items-center gap-1.5 text-xs sm:text-sm min-w-0 truncate" aria-label="Breadcrumb">
                            <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-700 font-medium no-underline hidden sm:inline">ITMS</a>
                            <span class="text-slate-300 hidden sm:inline">/</span>
                            <span class="text-slate-500 hidden md:inline truncate">{{ $crumbs[0] }}</span>
                            <span class="text-slate-300 hidden md:inline">/</span>
                            <span class="text-slate-900 font-semibold truncate">{{ $crumbs[1] }}</span>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        {{-- Global Command Search Trigger --}}
                        <button type="button"
                                id="global-search"
                                @click="openCmd()"
                                class="inline-flex items-center justify-between gap-3 h-8 px-2.5 sm:w-64 lg:w-72 bg-slate-50 border border-slate-200 rounded text-xs text-slate-500 hover:bg-white hover:border-slate-300 hover:text-slate-700 transition">
                            <span class="inline-flex items-center gap-2 min-w-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-3.5 h-3.5 text-slate-400 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <span class="hidden sm:inline truncate">Cari menu atau data...</span>
                            </span>
                            <kbd class="hidden sm:inline-flex items-center whitespace-nowrap shrink-0 px-1.5 py-0.5 text-[10px] font-mono font-medium text-slate-500 bg-white border border-slate-200 rounded">Ctrl K</kbd>
                        </button>

                        {{-- Quick Actions --}}
                        @if(auth()->user()->hasAnyRole(['admin', 'it-staff']))
                            <a href="{{ route('assets.create') }}"
                               class="hidden md:inline-flex items-center gap-1.5 h-8 px-2.5 bg-white border border-slate-200 rounded-md text-xs font-medium text-slate-700 hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 no-underline whitespace-nowrap shrink-0 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-slate-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Daftarkan Aset
                            </a>
                        @endif

                        <a href="{{ route('tickets.create') }}"
                           class="inline-flex items-center gap-1.5 h-8 px-3 bg-slate-900 border border-slate-900 rounded-md text-xs font-medium text-white hover:bg-slate-800 no-underline whitespace-nowrap shrink-0 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Tiket Baru
                        </a>
                    </div>
                </header>

                {{-- Page Content --}}
                <main class="page-content">
                    @if(session('success'))
                        <div class="flash-success">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="flash-error">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>

            {{-- ─── Global Command Palette Modal (Ctrl+K) ─── --}}
            <div x-show="cmdOpen"
                 x-transition.opacity.duration.150ms
                 class="fixed inset-0 z-50 flex items-start justify-center pt-[12vh] px-4 bg-slate-900/40"
                 style="display: none;"
                 @click.self="cmdOpen = false">
                <div class="w-full max-w-lg bg-white border border-slate-200 rounded-lg overflow-hidden">
                    <div class="flex items-center gap-2.5 px-3.5 h-11 border-b border-slate-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4 text-slate-400 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input x-ref="cmdInput"
                               x-model="cmdQuery"
                               @input="cmdSelected = 0"
                               @keydown.arrow-down.prevent="cmdSelected = (cmdSelected + 1) % Math.max(filteredCmd.length, 1)"
                               @keydown.arrow-up.prevent="cmdSelected = (cmdSelected - 1 + Math.max(filteredCmd.length, 1)) % Math.max(filteredCmd.length, 1)"
                               @keydown.enter.prevent="if (filteredCmd[cmdSelected]) { window.location = filteredCmd[cmdSelected].url; } else if (cmdQuery.trim()) { window.location = '{{ route('tickets.index') }}?search=' + encodeURIComponent(cmdQuery.trim()); }"
                               type="text"
                               placeholder="Ketik nama menu, atau cari tiket/aset..."
                               class="w-full text-sm text-slate-900 placeholder:text-slate-400 border-0 focus:ring-0 p-0 bg-transparent">
                        <kbd class="px-1.5 py-0.5 text-[10px] font-mono text-slate-400 bg-slate-50 border border-slate-200 rounded">ESC</kbd>
                    </div>

                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                        <template x-if="filteredCmd.length > 0">
                            <div class="p-1.5">
                                <template x-for="(item, idx) in filteredCmd" :key="item.url + item.label">
                                    <a :href="item.url"
                                       @mouseenter="cmdSelected = idx"
                                       :class="cmdSelected === idx ? 'bg-slate-100 text-slate-900' : 'text-slate-700 hover:bg-slate-50'"
                                       class="flex items-center justify-between px-2.5 py-2 rounded-md text-xs font-medium no-underline transition">
                                        <span class="flex items-center gap-2">
                                            <span class="text-[10px] font-medium uppercase tracking-wider text-slate-400 w-28 shrink-0" x-text="item.group"></span>
                                            <span x-text="item.label"></span>
                                        </span>
                                        <template x-if="item.shortcut">
                                            <span class="font-mono text-[10px] text-slate-400" x-text="item.shortcut"></span>
                                        </template>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <template x-if="cmdQuery.trim().length > 0">
                            <div class="p-1.5 bg-slate-50/60">
                                <div class="px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Cari di Data</div>
                                <a :href="'{{ route('tickets.index') }}?search=' + encodeURIComponent(cmdQuery.trim())"
                                   class="flex items-center justify-between px-2.5 py-1.5 rounded text-xs text-slate-700 hover:bg-slate-100 no-underline">
                                    <span>Cari tiket: "<strong x-text="cmdQuery.trim()"></strong>"</span>
                                    <span class="font-mono text-[10px] text-slate-400">Tiket</span>
                                </a>
                                @if(auth()->user()->hasAnyRole(['admin', 'it-staff']))
                                <a :href="'{{ route('assets.index') }}?search=' + encodeURIComponent(cmdQuery.trim())"
                                   class="flex items-center justify-between px-2.5 py-1.5 rounded text-xs text-slate-700 hover:bg-slate-100 no-underline">
                                    <span>Cari aset: "<strong x-text="cmdQuery.trim()"></strong>"</span>
                                    <span class="font-mono text-[10px] text-slate-400">Aset</span>
                                </a>
                                @endif
                                <a :href="'{{ route('docs.index') }}?search=' + encodeURIComponent(cmdQuery.trim())"
                                   class="flex items-center justify-between px-2.5 py-1.5 rounded text-xs text-slate-700 hover:bg-slate-100 no-underline">
                                    <span>Cari dokumentasi: "<strong x-text="cmdQuery.trim()"></strong>"</span>
                                    <span class="font-mono text-[10px] text-slate-400">Dokumen</span>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const sidebar = document.querySelector('.sidebar-nav');
                if (!sidebar) return;

                const saved = sessionStorage.getItem('sidebarScrollTop');
                if (saved !== null) {
                    sidebar.scrollTop = parseInt(saved, 10);
                }

                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.addEventListener('click', function () {
                        sessionStorage.setItem('sidebarScrollTop', sidebar.scrollTop);
                        if (window.innerWidth <= 1024) {
                            document.querySelector('.sidebar')?.classList.remove('open');
                            document.querySelector('.sidebar-overlay')?.classList.remove('active');
                        }
                    });
                });

                sidebar.addEventListener('scroll', function () {
                    sessionStorage.setItem('sidebarScrollTop', sidebar.scrollTop);
                }, { passive: true });
            })();
        </script>
    </body>
</html>
