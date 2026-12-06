<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Instant Theme Detection (Prevent FOUC in both light & dark mode) --}}
    <script>
        try {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch(e) {}
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white dark:bg-neutral-950 text-gray-900 dark:text-neutral-100 transition-colors duration-200 min-h-screen selection:bg-blue-600 selection:text-white">

{{-- ── Language & Dark Mode Toggle (top-right corner) ── --}}
<div class="fixed top-4 right-4 z-50 flex items-center gap-2">
    <x-locale-dropdown />

    <button id="auth-dark-mode-toggle" type="button"
        class="size-9 inline-flex items-center justify-center rounded-xl border border-gray-200 dark:border-neutral-800 bg-white/90 dark:bg-neutral-900/90 text-gray-600 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-800 shadow-sm backdrop-blur-sm transition focus:outline-none"
        aria-label="{{ __('Toggle Theme') }}">
        {{-- Sun icon (shown in dark mode) --}}
        <i id="auth-icon-sun" data-lucide="sun" class="size-4 hidden dark:block text-amber-400"></i>
        {{-- Moon icon (shown in light mode) --}}
        <i id="auth-icon-moon" data-lucide="moon" class="size-4 block dark:hidden text-gray-700"></i>
    </button>
</div>

<div class="min-h-screen flex">

    {{-- ── Left Panel (Desktop Branding & Live Architecture Showcase) ── --}}
    <div class="hidden lg:flex lg:w-[420px] xl:w-[480px] shrink-0 flex-col justify-between bg-gradient-to-b from-gray-50 via-gray-100/50 to-gray-50 dark:from-neutral-900 dark:via-neutral-900 dark:to-neutral-950 border-r border-gray-200 dark:border-neutral-800/80 px-10 py-10 relative overflow-hidden transition-colors">

        {{-- Subtle grid pattern --}}
        <div class="absolute inset-0 opacity-[0.04] dark:opacity-[0.03] pointer-events-none"
            style="background-image: linear-gradient(currentColor 1px, transparent 1px), linear-gradient(90deg, currentColor 1px, transparent 1px); background-size: 32px 32px;">
        </div>

        {{-- Top: Logo --}}
        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="size-9 rounded-xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-600 flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition">
                    <i data-lucide="layers" class="size-5 text-white"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-bold tracking-tight text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition leading-tight">
                        {{ config('app.name') }}
                    </span>
                    <span class="text-[10px] uppercase font-semibold tracking-wider text-blue-600 dark:text-blue-400">
                        {{ __('Enterprise Boilerplate') }}
                    </span>
                </div>
            </a>
        </div>

        {{-- Middle: Headline & Floating Showcase Cards --}}
        <div class="relative z-10 space-y-6">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white leading-snug">
                    {{ __('The simplest way to manage your enterprise.') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400 leading-relaxed">
                    {{ __('Built for teams that need high-volume chunked imports, real-time WebSockets, and clean architecture from day one.') }}
                </p>
            </div>

            {{-- Floating Card 1: Import Progress --}}
            <div class="rounded-xl bg-white/90 dark:bg-neutral-800/90 border border-gray-200 dark:border-neutral-700/80 p-4 shadow-lg shadow-gray-200/50 dark:shadow-black/40 backdrop-blur-sm transition">
                <div class="flex items-center justify-between mb-2.5">
                    <div class="flex items-center gap-2">
                        <i data-lucide="file-spreadsheet" class="size-4 text-blue-600 dark:text-blue-400"></i>
                        <span class="text-xs font-semibold text-gray-700 dark:text-neutral-300">{{ __('Chunked Batch Import') }}</span>
                    </div>
                    <span class="text-[10px] font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 px-2 py-0.5 rounded-full flex items-center gap-1">
                        <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        {{ __('Active') }}
                    </span>
                </div>
                <div class="space-y-1.5">
                    <div class="flex justify-between text-xs text-gray-500 dark:text-neutral-400">
                        <span class="font-mono text-[11px] truncate max-w-[200px]">users_production_q4.xlsx</span>
                        <span class="font-semibold text-blue-600 dark:text-blue-400">99.8%</span>
                    </div>
                    <div class="w-full h-1.5 bg-gray-100 dark:bg-neutral-700 rounded-full overflow-hidden">
                        <div class="h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 rounded-full" style="width: 99.8%"></div>
                    </div>
                </div>
                <div class="mt-2.5 flex items-center justify-between text-[11px] text-gray-500 dark:text-neutral-400 pt-2 border-t border-gray-100 dark:border-neutral-700/60 font-mono">
                    <span class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400">
                        <i data-lucide="check" class="size-3"></i> 49,988 {{ __('imported') }}
                    </span>
                    <span class="text-amber-600 dark:text-amber-400">12 {{ __('skipped') }}</span>
                </div>
            </div>

            {{-- Floating Card 2: Realtime Reverb Live Status --}}
            <div class="rounded-xl bg-white/90 dark:bg-neutral-800/90 border border-gray-200 dark:border-neutral-700/80 p-4 shadow-lg shadow-gray-200/50 dark:shadow-black/40 backdrop-blur-sm transition">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="size-7 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                            <i data-lucide="radio" class="size-3.5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-900 dark:text-white">{{ __('Realtime Reverb WebSockets') }}</p>
                            <p class="text-[11px] text-gray-500 dark:text-neutral-400 font-mono">Port :8080 • Latency &lt; 25ms</p>
                        </div>
                    </div>
                    <span class="size-2 rounded-full bg-emerald-500 animate-ping"></span>
                </div>
            </div>
        </div>

        {{-- Bottom: Architecture Highlights --}}
        <div class="relative z-10 pt-4 border-t border-gray-200 dark:border-neutral-800">
            <p class="text-[10px] text-gray-400 dark:text-neutral-500 uppercase tracking-widest font-semibold mb-2.5">
                {{ __('Powered by Modern Stack') }}
            </p>
            <div class="flex items-center gap-4 text-xs font-medium text-gray-600 dark:text-neutral-400">
                <span>Laravel 13+</span>
                <span>•</span>
                <span>PHP 8.4</span>
                <span>•</span>
                <span>Preline UI v3</span>
            </div>
        </div>

    </div>

    {{-- ── Right Panel (Form) ── --}}
    <div class="flex-1 flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-10 sm:py-12 bg-gray-50 dark:bg-neutral-950 transition-colors relative">
        
        {{-- Mobile Logo Header (visible on < lg) --}}
        <div class="lg:hidden flex items-center justify-center gap-2.5 mb-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="size-8 rounded-xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20">
                    <i data-lucide="layers" class="size-4"></i>
                </div>
                <span class="text-base font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ config('app.name') }}
                </span>
            </a>
        </div>

        {{-- Form Box --}}
        <div class="w-full max-w-sm sm:max-w-md mx-auto">
            {{ $slot }}
        </div>
    </div>

</div>

<script src="{{ asset('dist/js/vendor.js') }}" defer></script>

@stack('script')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Lucide Icons
        if (window.lucide) {
            window.lucide.createIcons();
        }

        // ── Dark Mode Toggle ──
        const btn = document.getElementById('auth-dark-mode-toggle');
        const root = document.documentElement;

        btn?.addEventListener('click', () => {
            const isDark = root.classList.toggle('dark');
            try {
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                localStorage.setItem('hs_theme', isDark ? 'dark' : 'light');
            } catch(e) {}
        });
    });
</script>
</body>
</html>