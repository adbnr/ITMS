<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ITMS Helpdesk — Portal Layanan Mandiri')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200" x-data="{ mobileNav: false }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('helpdesk.index') }}" class="flex items-center gap-2.5 no-underline text-slate-900 shrink-0">
                    <img src="/logo.png" alt="ITMS" class="w-7 h-7 rounded border border-slate-200 object-contain bg-white p-0.5">
                    <span class="text-sm font-bold tracking-tight">ITMS Helpdesk</span>
                </a>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2 py-0.5 rounded border border-emerald-200 bg-emerald-50 text-[11px] font-medium text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Semua Sistem Operasional
                </span>
            </div>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Portal Helpdesk">
                <a href="{{ route('helpdesk.index') }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium no-underline transition {{ request()->routeIs('helpdesk.index') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ route('helpdesk.guide') }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium no-underline transition {{ request()->routeIs('helpdesk.guide') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Panduan & FAQ
                </a>
                <a href="{{ route('helpdesk.track') }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium no-underline transition {{ request()->routeIs('helpdesk.track*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Lacak Tiket
                </a>
                <div class="h-4 w-px bg-slate-200 mx-1.5"></div>
                <a href="{{ route('helpdesk.create') }}"
                   class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 no-underline transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buat Tiket Baru
                </a>
            </nav>

            {{-- Mobile Nav Toggle --}}
            <div class="flex items-center gap-2 md:hidden">
                <a href="{{ route('helpdesk.create') }}"
                   class="inline-flex items-center gap-1 h-8 px-2.5 rounded-md bg-slate-900 text-white text-xs font-medium no-underline">
                    + Buat Tiket
                </a>
                <button type="button" @click="mobileNav = !mobileNav" aria-label="Buka menu"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-slate-200 bg-white text-slate-600 hover:text-slate-900">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div x-show="mobileNav" style="display: none;" class="md:hidden border-t border-slate-200 bg-white px-4 py-2 space-y-1">
            <a href="{{ route('helpdesk.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium no-underline {{ request()->routeIs('helpdesk.index') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600' }}">Beranda</a>
            <a href="{{ route('helpdesk.guide') }}" class="block px-3 py-2 rounded-md text-sm font-medium no-underline {{ request()->routeIs('helpdesk.guide') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600' }}">Panduan & FAQ</a>
            <a href="{{ route('helpdesk.track') }}" class="block px-3 py-2 rounded-md text-sm font-medium no-underline {{ request()->routeIs('helpdesk.track*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600' }}">Lacak Tiket</a>
            <a href="{{ route('helpdesk.create') }}" class="block px-3 py-2 rounded-md text-sm font-medium no-underline {{ request()->routeIs('helpdesk.create') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600' }}">Buat Tiket Baru</a>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6">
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

        @yield('content')
    </main>

    {{-- Compact Operational Footer --}}
    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-slate-500">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span class="font-medium text-slate-700">Layanan Meja Bantuan TI</span>
                <span>Jam Operasional: Senin–Jumat <span class="font-mono text-slate-700">08:00–17:00 WIB</span></span>
                <span>Target SLA: <span class="font-mono text-slate-700">Critical 4j</span> · <span class="font-mono text-slate-700">High 8j</span> · <span class="font-mono text-slate-700">Medium 24j</span></span>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <span>Darurat TI: <span class="font-mono font-medium text-slate-700">Ext. 1100</span></span>
                <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900 font-medium no-underline">Login Staf TI →</a>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
