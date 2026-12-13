<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ITMS — Autentikasi</title>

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
    <body class="font-sans text-slate-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div class="w-full sm:max-w-sm">
                <div class="flex items-center justify-between mb-5">
                    <a href="{{ route('helpdesk.index') }}" class="inline-flex items-center gap-2.5 no-underline text-slate-900">
                        <img src="/logo.png" alt="ITMS" class="w-7 h-7 rounded border border-slate-200 object-contain bg-white p-0.5">
                        <span class="text-sm font-bold tracking-tight">ITMS</span>
                        <span class="font-mono text-[10px] text-slate-500 bg-white border border-slate-200 px-1.5 py-0.5 rounded">v1.0</span>
                    </a>
                    <a href="{{ route('helpdesk.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900 no-underline">
                        Portal Helpdesk →
                    </a>
                </div>

                <div class="bg-white border border-slate-200 rounded-lg p-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
