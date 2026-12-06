<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="High-Performance Enterprise Laravel Boilerplate with Realtime WebSockets, Background Batch Processing, and Preline UI.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} — {{ __('Enterprise Boilerplate') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Instant Theme Detection (Prevent FOUC) -->
    <script>
        try {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 dark:bg-neutral-950 dark:text-neutral-200 font-sans antialiased selection:bg-blue-600 selection:text-white transition-colors duration-200 overflow-x-hidden">

    {{-- ═══════════════════════════════════════════════════════════
         1. NAVBAR (Full nav on xl+, hamburger drawer below)
    ═══════════════════════════════════════════════════════════ --}}
    <header class="sticky top-0 z-50 w-full border-b border-gray-200/80 bg-white/90 backdrop-blur-md dark:border-neutral-800/80 dark:bg-neutral-950/90 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">

                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0">
                    <div class="size-9 shrink-0 rounded-xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20 group-hover:scale-105 transition duration-300">
                        <i data-lucide="layers" class="size-5"></i>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="truncate max-w-[9rem] sm:max-w-[16rem] text-sm sm:text-base font-bold tracking-tight text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition leading-tight">
                            {{ config('app.name') }}
                        </span>
                        <span class="hidden sm:block truncate text-[10px] uppercase font-semibold tracking-wider text-blue-600 dark:text-blue-400">
                            {{ __('Enterprise Boilerplate') }}
                        </span>
                    </div>
                </a>

                {{-- Navigation Links (Desktop: xl & up) --}}
                <nav class="hidden xl:flex items-center gap-x-8 text-sm font-medium text-gray-600 dark:text-neutral-400 whitespace-nowrap">
                    <a href="#features" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Key Features') }}</a>
                    <a href="#performance" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Performance & Queue') }}</a>
                    <a href="#realtime" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Realtime Reverb') }}</a>
                    <a href="#architecture" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Architecture') }}</a>
                    <a href="#tech-stack" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Tech Stack') }}</a>
                </nav>

                {{-- Right Header Actions --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                    {{-- Language Selector --}}
                    <x-locale-dropdown />

                    {{-- Theme Toggle Button --}}
                    <button id="theme-toggle" type="button"
                        class="size-9 inline-flex items-center justify-center rounded-lg border border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-400 hover:bg-gray-100 dark:hover:bg-neutral-800 transition"
                        aria-label="{{ __('Toggle Theme') }}">
                        <i id="theme-sun-icon" data-lucide="sun" class="size-4 hidden dark:block"></i>
                        <i id="theme-moon-icon" data-lucide="moon" class="size-4 block dark:hidden"></i>
                    </button>

                    {{-- Desktop Auth Buttons --}}
                    <div class="hidden xl:flex items-center gap-2 whitespace-nowrap">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-semibold rounded-lg bg-blue-600 hover:bg-blue-500 text-white shadow-sm shadow-blue-600/30 transition">
                                <i data-lucide="layout-dashboard" class="size-4"></i>
                                <span>{{ __('Dashboard') }}</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="text-sm font-medium text-gray-700 dark:text-neutral-300 hover:text-blue-600 dark:hover:text-white px-2.5 py-2 transition">
                                {{ __('Sign In') }}
                            </a>
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-semibold rounded-lg bg-blue-600 hover:bg-blue-500 text-white shadow-sm shadow-blue-600/30 transition">
                                <span>{{ __('Get Started') }}</span>
                                <i data-lucide="arrow-right" class="size-4"></i>
                            </a>
                        @endauth
                    </div>

                    {{-- Mobile Hamburger Menu Toggle (visible < xl) --}}
                    <button id="mobile-menu-toggle" type="button"
                        class="xl:hidden size-9 inline-flex items-center justify-center rounded-lg border border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-800 transition focus:outline-none"
                        aria-label="{{ __('Toggle Navigation Menu') }}"
                        aria-expanded="false">
                        <i id="mobile-menu-open-icon" data-lucide="menu" class="size-5 block"></i>
                        <i id="mobile-menu-close-icon" data-lucide="x" class="size-5 hidden"></i>
                    </button>

                </div>
            </div>
        </div>

        {{-- Mobile Collapsible Menu Panel --}}
        <div id="mobile-menu" class="hidden xl:hidden border-t border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-950 px-4 pt-3 pb-5 space-y-3 transition-all duration-200">
            <nav class="flex flex-col space-y-1">
                <a href="#features" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-900 transition">
                    <i data-lucide="sparkles" class="size-4 text-blue-600 dark:text-blue-400"></i>
                    <span>{{ __('Key Features') }}</span>
                </a>
                <a href="#performance" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-900 transition">
                    <i data-lucide="gauge" class="size-4 text-emerald-600 dark:text-emerald-400"></i>
                    <span>{{ __('Performance & Queue') }}</span>
                </a>
                <a href="#realtime" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-900 transition">
                    <i data-lucide="radio" class="size-4 text-indigo-600 dark:text-indigo-400"></i>
                    <span>{{ __('Realtime Reverb') }}</span>
                </a>
                <a href="#architecture" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-900 transition">
                    <i data-lucide="layers" class="size-4 text-violet-600 dark:text-violet-400"></i>
                    <span>{{ __('Architecture') }}</span>
                </a>
                <a href="#tech-stack" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-900 transition">
                    <i data-lucide="cpu" class="size-4 text-cyan-600 dark:text-cyan-400"></i>
                    <span>{{ __('Tech Stack') }}</span>
                </a>
            </nav>

            {{-- Mobile Auth Quick Action Buttons --}}
            <div class="pt-3 border-t border-gray-100 dark:border-neutral-800/80 flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg bg-blue-600 hover:bg-blue-500 text-white shadow-sm shadow-blue-600/30 transition">
                        <i data-lucide="layout-dashboard" class="size-4"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium rounded-lg border border-gray-200 dark:border-neutral-800 text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-900 transition">
                            {{ __('Sign In') }}
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 text-sm font-semibold rounded-lg bg-blue-600 hover:bg-blue-500 text-white shadow-sm shadow-blue-600/30 transition">
                            <span>{{ __('Get Started') }}</span>
                            <i data-lucide="arrow-right" class="size-3.5"></i>
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>


    {{-- ═══════════════════════════════════════════════════════════
         2. HERO SECTION (Mobile-First Fluid Typography & CTAs)
    ═══════════════════════════════════════════════════════════ --}}
    <section class="relative overflow-hidden pt-8 pb-14 sm:pt-14 sm:pb-20 md:pt-20 md:pb-32">
        {{-- Subtle background decoration grid --}}
        <div class="absolute inset-0 -z-10 opacity-30 dark:opacity-20 pointer-events-none"
            style="background-image: radial-gradient(rgba(59, 130, 246, 0.25) 1px, transparent 1px); background-size: 32px 32px;">
        </div>

        {{-- Glowing ambient gradient blur --}}
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] sm:w-[500px] md:w-[650px] h-[250px] sm:h-[350px] bg-gradient-to-tr from-blue-500/20 via-indigo-500/20 to-purple-500/20 blur-[80px] sm:blur-[100px] -z-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            {{-- Badge Pill --}}
            <div class="inline-flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 px-3 py-1.5 rounded-full border border-blue-200 dark:border-blue-900/50 bg-blue-50/80 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 text-[11px] sm:text-xs font-semibold mb-5 sm:mb-6 shadow-sm max-w-full">
                <span class="size-2 rounded-full bg-blue-600 animate-pulse shrink-0"></span>
                <span>{{ __('Laravel 13+ & PHP 8.4') }}</span>
                <span class="text-blue-400 dark:text-blue-500 hidden xs:inline">•</span>
                <span class="hidden xs:inline">{{ __('Enterprise Architecture') }}</span>
                <span class="text-blue-400 dark:text-blue-500">•</span>
                <span class="text-blue-600 dark:text-blue-400 font-bold">Preline UI v3</span>
            </div>

            {{-- Main Headline --}}
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 dark:text-white max-w-4xl mx-auto leading-[1.2] sm:leading-[1.15]">
                {{ __('A Rock-Solid Foundation for Modern') }}
                <span class="block sm:inline bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 dark:from-blue-400 dark:via-indigo-300 dark:to-purple-400 bg-clip-text text-transparent">
                    {{ __('Enterprise Web Apps.') }}
                </span>
            </h1>

            {{-- Subtitle --}}
            <p class="mt-4 sm:mt-6 text-sm sm:text-base md:text-lg lg:text-xl text-gray-600 dark:text-neutral-400 max-w-2xl mx-auto leading-relaxed">
                {{ __('Stop reinventing auth, permissions, background queues, and real-time WebSockets from scratch. This boilerplate delivers production-grade architecture that is fast, resilient, and developer-friendly.') }}
            </p>

            {{-- CTA Buttons --}}
            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4 max-w-md sm:max-w-none mx-auto">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm sm:text-base font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/35 transition duration-200">
                        <i data-lucide="layout-dashboard" class="size-5"></i>
                        <span>{{ __('Open Dashboard') }}</span>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm sm:text-base font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/35 transition duration-200">
                        <span>{{ __('Get Started Now') }}</span>
                        <i data-lucide="arrow-right" class="size-5"></i>
                    </a>
                @endauth

                <a href="#features"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm sm:text-base font-medium text-gray-700 dark:text-neutral-300 bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 hover:bg-gray-100 dark:hover:bg-neutral-800 rounded-xl transition">
                    <i data-lucide="sparkles" class="size-5 text-blue-500"></i>
                    <span>{{ __('Explore Features') }}</span>
                </a>
            </div>

            {{-- Key Pillars Badges --}}
            <div class="mt-8 sm:mt-12 grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap items-center justify-center gap-2 sm:gap-x-6 sm:gap-y-3 text-xs sm:text-sm font-medium text-gray-500 dark:text-neutral-400 text-left sm:text-center">
                <div class="flex items-center justify-start sm:justify-center gap-2 py-1 px-2 rounded-lg bg-gray-100/60 dark:bg-neutral-900/40 sm:bg-transparent">
                    <i data-lucide="check-circle-2" class="size-4 text-green-500 shrink-0"></i>
                    <span>{{ __('High-Volume Chunked Import') }}</span>
                </div>
                <div class="flex items-center justify-start sm:justify-center gap-2 py-1 px-2 rounded-lg bg-gray-100/60 dark:bg-neutral-900/40 sm:bg-transparent">
                    <i data-lucide="check-circle-2" class="size-4 text-green-500 shrink-0"></i>
                    <span>{{ __('Self-Hosted Realtime Reverb') }}</span>
                </div>
                <div class="flex items-center justify-start sm:justify-center gap-2 py-1 px-2 rounded-lg bg-gray-100/60 dark:bg-neutral-900/40 sm:bg-transparent">
                    <i data-lucide="check-circle-2" class="size-4 text-green-500 shrink-0"></i>
                    <span>{{ __('Spatie RBAC & Backed Enums') }}</span>
                </div>
                <div class="flex items-center justify-start sm:justify-center gap-2 py-1 px-2 rounded-lg bg-gray-100/60 dark:bg-neutral-900/40 sm:bg-transparent">
                    <i data-lucide="check-circle-2" class="size-4 text-green-500 shrink-0"></i>
                    <span>{{ __('Clean Trait Controllers') }}</span>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 HERO INTERACTIVE MOCKUP SHOWCASE
            ═══════════════════════════════════════════════════════════ --}}
            <div class="mt-10 sm:mt-14 max-w-5xl mx-auto relative">

                {{-- Glow background behind the card --}}
                <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 opacity-20 blur-xl"></div>

                <div class="relative rounded-2xl border border-gray-200/90 dark:border-neutral-800 bg-white dark:bg-neutral-900 shadow-2xl overflow-hidden text-left">

                    {{-- Window Header Bar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 sm:px-4 py-2.5 sm:py-3 border-b border-gray-200 dark:border-neutral-800 bg-gray-50/90 dark:bg-neutral-950/90">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <span class="size-2.5 sm:size-3 rounded-full bg-red-500/80 shrink-0"></span>
                            <span class="size-2.5 sm:size-3 rounded-full bg-amber-500/80 shrink-0"></span>
                            <span class="size-2.5 sm:size-3 rounded-full bg-emerald-500/80 shrink-0"></span>
                            <span class="ml-1 sm:ml-2 text-[10px] sm:text-xs font-mono text-gray-500 dark:text-neutral-400 truncate">
                                live-orchestration
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 sm:gap-2 text-[10px] sm:text-xs font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 px-2 sm:px-2.5 py-0.5 rounded-full shrink-0">
                            <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="hidden sm:inline">WebSocket Connected :8080</span>
                            <span class="sm:hidden">WS :8080</span>
                        </div>
                    </div>

                    {{-- Mockup Content Grid --}}
                    <div class="p-3.5 sm:p-6 md:p-8 space-y-4 sm:space-y-6">

                        {{-- Live Notification Alert Banner --}}
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-3.5 sm:p-4 rounded-xl border border-blue-200 dark:border-blue-900/60 bg-blue-50/80 dark:bg-blue-950/30">
                            <div class="flex items-start gap-3">
                                <div class="size-8 sm:size-9 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-500/30">
                                    <i data-lucide="bell" class="size-4 sm:size-5"></i>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                        <h4 class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white">{{ __('Import Users Completed') }}</h4>
                                        <span class="text-[10px] sm:text-[11px] font-semibold bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 px-2 py-0.5 rounded-full">{{ __('Just now') }}</span>
                                    </div>
                                    <p class="mt-1 text-[11px] sm:text-xs text-gray-600 dark:text-neutral-400 leading-normal">
                                        File <code class="font-mono text-blue-600 dark:text-blue-400">users_production.xlsx</code> {{ __('has been processed in the background') }}:
                                        <strong class="text-emerald-600 dark:text-emerald-400">49,988 {{ __('rows') }}</strong>,
                                        <span class="text-amber-600 dark:text-amber-400">12 {{ __('skipped') }}</span>.
                                    </p>
                                </div>
                            </div>
                            <span class="self-end sm:self-center text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline cursor-pointer shrink-0">
                                {{ __('Details →') }}
                            </span>
                        </div>

                        {{-- Metric Stat Cards --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">

                            {{-- Card 1 --}}
                            <div class="p-3.5 sm:p-4 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50/60 dark:bg-neutral-950/60">
                                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400 mb-1.5 sm:mb-2">
                                    <span>{{ __('Background Throughput') }}</span>
                                    <i data-lucide="cpu" class="size-4 text-blue-500"></i>
                                </div>
                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">5,000 /chunk</div>
                                <div class="mt-1.5 flex items-center gap-1.5 text-[11px] sm:text-xs text-emerald-600 dark:text-emerald-400">
                                    <i data-lucide="check" class="size-3.5 shrink-0"></i>
                                    <span>{{ __('Zero Memory Leak') }}</span>
                                </div>
                            </div>

                            {{-- Card 2 --}}
                            <div class="p-3.5 sm:p-4 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50/60 dark:bg-neutral-950/60">
                                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400 mb-1.5 sm:mb-2">
                                    <span>{{ __('Realtime Latency (Reverb)') }}</span>
                                    <i data-lucide="zap" class="size-4 text-amber-500"></i>
                                </div>
                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">&lt; 25 ms</div>
                                <div class="mt-1.5 flex items-center gap-1.5 text-[11px] sm:text-xs text-blue-600 dark:text-blue-400">
                                    <i data-lucide="server" class="size-3.5 shrink-0"></i>
                                    <span>{{ __('Zero Subscription Cost') }}</span>
                                </div>
                            </div>

                            {{-- Card 3 --}}
                            <div class="p-3.5 sm:p-4 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50/60 dark:bg-neutral-950/60">
                                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400 mb-1.5 sm:mb-2">
                                    <span>{{ __('Controller Efficiency') }}</span>
                                    <i data-lucide="code-2" class="size-4 text-purple-500"></i>
                                </div>
                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">~60% Less Code</div>
                                <div class="mt-1.5 flex items-center gap-1.5 text-[11px] sm:text-xs text-purple-600 dark:text-purple-400">
                                    <i data-lucide="layers" class="size-3.5 shrink-0"></i>
                                    <span>{{ __('Trait-Based Architecture') }}</span>
                                </div>
                            </div>

                        </div>

                        {{-- Mock Data Table --}}
                        <div class="rounded-xl border border-gray-200 dark:border-neutral-800 overflow-hidden">
                            <div class="px-3.5 sm:px-4 py-2.5 sm:py-3 bg-gray-100/70 dark:bg-neutral-800/60 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-neutral-300">
                                    <i data-lucide="table" class="size-4 text-blue-500 shrink-0"></i>
                                    <span class="truncate">{{ __('Spatie RBAC & User Management Snapshot') }}</span>
                                </div>
                                <span class="text-[11px] sm:text-xs text-gray-500 dark:text-neutral-400 font-mono shrink-0">1,240 Users</span>
                            </div>

                            {{-- Scrollable Container on Mobile --}}
                            <div class="overflow-x-auto">
                                <div class="divide-y divide-gray-200 dark:divide-neutral-800 text-xs min-w-[340px]">

                                    {{-- Row 1 --}}
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-3 bg-white dark:bg-neutral-900">
                                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                            <div class="size-7 sm:size-8 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center text-xs shrink-0">AD</div>
                                            <div class="truncate">
                                                <p class="font-semibold text-gray-900 dark:text-white truncate">Super Administrator</p>
                                                <p class="text-[11px] text-gray-500 dark:text-neutral-400 truncate">admin@enterprise.local</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-medium bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 font-mono">RolesEnum::Admin</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-medium bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">{{ __('Active') }}</span>
                                        </div>
                                    </div>

                                    {{-- Row 2 --}}
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-3 bg-white dark:bg-neutral-900">
                                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                            <div class="size-7 sm:size-8 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 font-bold flex items-center justify-center text-xs shrink-0">MG</div>
                                            <div class="truncate">
                                                <p class="font-semibold text-gray-900 dark:text-white truncate">Marketing Lead</p>
                                                <p class="text-[11px] text-gray-500 dark:text-neutral-400 truncate">lead.marketing@enterprise.local</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-medium bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 font-mono">RolesEnum::User</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-medium bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">{{ __('Active') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         3. CORE VALUE HIGHLIGHTS (THE 6 PILLARS)
    ═══════════════════════════════════════════════════════════ --}}
    <section id="features" class="py-14 sm:py-20 border-t border-gray-200 dark:border-neutral-800/80 bg-white dark:bg-neutral-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
                <h2 class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-2 sm:mb-3">{{ __('Architectural Highlights') }}</h2>
                <p class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight">
                    {{ __('Engineered to Solve Real-World Enterprise Challenges') }}
                </p>
                <p class="mt-3 sm:mt-4 text-sm sm:text-base text-gray-600 dark:text-neutral-400">
                    {{ __('Not just a simple auth starter kit. Every line is intentionally crafted for heavy workloads, data reliability, and developer happiness.') }}
                </p>
            </div>

            {{-- 6 Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8">

                {{-- Pillar 1: High Perf Import --}}
                <div class="group p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900 hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:shadow-blue-500/5 transition duration-300">
                    <div class="size-11 sm:size-12 rounded-xl bg-blue-600/10 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-4 sm:mb-5 group-hover:scale-110 transition duration-300">
                        <i data-lucide="file-spreadsheet" class="size-5 sm:size-6"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">
                        {{ __('High-Volume Chunked Import') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                        {{ __('Upload Excel & CSV spreadsheets containing hundreds of thousands of rows with zero timeout. Runs in background queue with 5,000-row chunks under flat memory consumption.') }}
                    </p>
                    <ul class="space-y-1.5 text-xs text-gray-500 dark:text-neutral-400">
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-blue-500 shrink-0 mt-0.5"></i> <span>{{ __('Atomic progress counter via database increments') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-blue-500 shrink-0 mt-0.5"></i> <span>{{ __('Skip & log row-level error audit table') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-blue-500 shrink-0 mt-0.5"></i> <span>{{ __('Safe across multi-worker queue clusters') }}</span></li>
                    </ul>
                </div>

                {{-- Pillar 2: Realtime Reverb --}}
                <div class="group p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900 hover:border-indigo-500/50 dark:hover:border-indigo-500/50 hover:shadow-xl hover:shadow-indigo-500/5 transition duration-300">
                    <div class="size-11 sm:size-12 rounded-xl bg-indigo-600/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-4 sm:mb-5 group-hover:scale-110 transition duration-300">
                        <i data-lucide="radio" class="size-5 sm:size-6"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">
                        {{ __('Realtime Reverb WebSockets') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                        {{ __('Blazing-fast self-hosted WebSocket server without recurring third-party bills. Background task completion and live updates push directly to the client.') }}
                    </p>
                    <ul class="space-y-1.5 text-xs text-gray-500 dark:text-neutral-400">
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-indigo-500 shrink-0 mt-0.5"></i> <span>{{ __('Self-hosted server on port 8080') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-indigo-500 shrink-0 mt-0.5"></i> <span>{{ __('Dual-channel dispatch (Database & Broadcast)') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-indigo-500 shrink-0 mt-0.5"></i> <span>{{ __('Seamless client-side Laravel Echo bindings') }}</span></li>
                    </ul>
                </div>

                {{-- Pillar 3: Trait RESTful Architecture --}}
                <div class="group p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900 hover:border-violet-500/50 dark:hover:border-violet-500/50 hover:shadow-xl hover:shadow-violet-500/5 transition duration-300">
                    <div class="size-11 sm:size-12 rounded-xl bg-violet-600/10 text-violet-600 dark:text-violet-400 flex items-center justify-center mb-4 sm:mb-5 group-hover:scale-110 transition duration-300">
                        <i data-lucide="git-merge" class="size-5 sm:size-6"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">
                        {{ __('Trait-Based Clean Architecture') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                        {{ __('Smart architectural traits eliminate up to 60% of repetitive controller code. Define only form() and save() methods for full-featured RESTful CRUD cycles.') }}
                    </p>
                    <ul class="space-y-1.5 text-xs text-gray-500 dark:text-neutral-400">
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-violet-500 shrink-0 mt-0.5"></i> <span>{{ __('Unified ControllerTrait resource routing') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-violet-500 shrink-0 mt-0.5"></i> <span>{{ __('Scenario-based ValidatableTrait in Models') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-violet-500 shrink-0 mt-0.5"></i> <span>{{ __('ModelTrait schema introspection helpers') }}</span></li>
                    </ul>
                </div>

                {{-- Pillar 4: Spatie RBAC & Enums --}}
                <div class="group p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900 hover:border-emerald-500/50 dark:hover:border-emerald-500/50 hover:shadow-xl hover:shadow-emerald-500/5 transition duration-300">
                    <div class="size-11 sm:size-12 rounded-xl bg-emerald-600/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4 sm:mb-5 group-hover:scale-110 transition duration-300">
                        <i data-lucide="shield-check" class="size-5 sm:size-6"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">
                        {{ __('Spatie RBAC & PHP 8.4 Enums') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                        {{ __('Industrial-grade Role-Based Access Control using Spatie Permission backed by PHP Enums, eliminating string typos and ensuring strict type safety.') }}
                    </p>
                    <ul class="space-y-1.5 text-xs text-gray-500 dark:text-neutral-400">
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-emerald-500 shrink-0 mt-0.5"></i> <span>{{ __('Backed Enums for Roles and Permissions') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-emerald-500 shrink-0 mt-0.5"></i> <span>{{ __('Granular permission policies and middleware') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-emerald-500 shrink-0 mt-0.5"></i> <span>{{ __('Guarded auto-fill mass-assignment protection') }}</span></li>
                    </ul>
                </div>

                {{-- Pillar 5: Preline UI & Dark Mode --}}
                <div class="group p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900 hover:border-amber-500/50 dark:hover:border-amber-500/50 hover:shadow-xl hover:shadow-amber-500/5 transition duration-300">
                    <div class="size-11 sm:size-12 rounded-xl bg-amber-600/10 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-4 sm:mb-5 group-hover:scale-110 transition duration-300">
                        <i data-lucide="palette" class="size-5 sm:size-6"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">
                        {{ __('Preline UI & Native Dark Mode') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                        {{ __('Clean, responsive, and elegant enterprise UI crafted with Preline UI v3 and Tailwind CSS. Seamless dark mode switching with zero page flicker (FOUC-free).') }}
                    </p>
                    <ul class="space-y-1.5 text-xs text-gray-500 dark:text-neutral-400">
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-amber-500 shrink-0 mt-0.5"></i> <span>{{ __('Instant theme persistence via localStorage') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-amber-500 shrink-0 mt-0.5"></i> <span>{{ __('Preline modal overlays, dropdowns, and data tables') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-amber-500 shrink-0 mt-0.5"></i> <span>{{ __('Integrated Lucide icons library') }}</span></li>
                    </ul>
                </div>

                {{-- Pillar 6: Search & Developer Tooling --}}
                <div class="group p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900 hover:border-cyan-500/50 dark:hover:border-cyan-500/50 hover:shadow-xl hover:shadow-cyan-500/5 transition duration-300">
                    <div class="size-11 sm:size-12 rounded-xl bg-cyan-600/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center mb-4 sm:mb-5 group-hover:scale-110 transition duration-300">
                        <i data-lucide="search-check" class="size-5 sm:size-6"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">
                        {{ __('Scout Search & Developer Tooling') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                        {{ __('Blazing fast full-text searching powered by Laravel Scout, lightning-fast Vite 6 builds, reusable AJAX modal helpers, and multi-format Excel exports.') }}
                    </p>
                    <ul class="space-y-1.5 text-xs text-gray-500 dark:text-neutral-400">
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-cyan-500 shrink-0 mt-0.5"></i> <span>{{ __('Laravel Scout full-text search integration') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-cyan-500 shrink-0 mt-0.5"></i> <span>{{ __('AJAX modal form helpers with live validation') }}</span></li>
                        <li class="flex items-start gap-2"><i data-lucide="check" class="size-3.5 text-cyan-500 shrink-0 mt-0.5"></i> <span>{{ __('Maatwebsite Excel 4.0 data streaming') }}</span></li>
                    </ul>
                </div>

            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         4. PERFORMANCE & QUEUE DEEP DIVE
    ═══════════════════════════════════════════════════════════ --}}
    <section id="performance" class="py-14 sm:py-20 border-t border-gray-200 dark:border-neutral-800/80 bg-gray-50/50 dark:bg-neutral-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                {{-- Left Text Column --}}
                <div class="lg:col-span-6 space-y-4 sm:space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                        <i data-lucide="gauge" class="size-3.5"></i>
                        <span>{{ __('High-Performance Pipeline') }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight">
                        {{ __('How This Boilerplate Seamlessly Handles 100,000+ Rows') }}
                    </h2>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-neutral-400 leading-relaxed">
                        {{ __('Traditional approaches crash with memory exhaustion or gateway timeouts. This boilerplate transforms file ingestion into a parallel, asynchronous chunking pipeline.') }}
                    </p>

                    <div class="space-y-3 sm:space-y-4 pt-1 sm:pt-2">
                        <div class="flex items-start gap-3">
                            <div class="size-7 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-xs font-bold font-mono">1</span>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white">{{ __('5,000 Rows Chunking per Job') }}</h4>
                                <p class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">{{ __('Massive files are split into manageable jobs executed concurrently by queue workers.') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="size-7 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-xs font-bold font-mono">2</span>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white">{{ __('Atomic Database Increments') }}</h4>
                                <p class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">{{ __('Progress tracking increments atomically in the database, avoiding race conditions across multi-worker setups.') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="size-7 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-xs font-bold font-mono">3</span>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white">{{ __('"Skip & Log Error" Strategy') }}</h4>
                                <p class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">{{ __('Invalid rows do not abort the entire batch. Raw row data and errors are logged for audit and re-import.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Visual Column: Pipeline Diagram --}}
                <div class="lg:col-span-6">
                    <div class="rounded-2xl border border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-900 p-4 sm:p-6 md:p-8 shadow-xl">
                        <div class="flex items-center justify-between mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-100 dark:border-neutral-800">
                            <span class="text-[11px] sm:text-xs font-mono font-semibold text-gray-500 dark:text-neutral-400 uppercase">{{ __('PIPELINE EXECUTION FLOW') }}</span>
                            <span class="text-[10px] sm:text-xs font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-full">{{ __('Queue Worker') }}</span>
                        </div>

                        <div class="space-y-2.5 sm:space-y-4 font-mono text-xs">
                            <div class="p-3 sm:p-3.5 rounded-lg border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-950 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="upload" class="size-4 text-blue-500 shrink-0"></i>
                                    <span class="text-gray-800 dark:text-neutral-200 font-sans sm:font-mono text-xs">1. {{ __('Upload File (100k+ rows)') }}</span>
                                </div>
                                <span class="text-gray-400 text-[11px] self-end sm:self-auto">HTTP 200 (Instant)</span>
                            </div>

                            <div class="flex justify-center text-gray-400 dark:text-neutral-600">
                                <i data-lucide="arrow-down" class="size-3.5 sm:size-4"></i>
                            </div>

                            <div class="p-3 sm:p-3.5 rounded-lg border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-950 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="database" class="size-4 text-purple-500 shrink-0"></i>
                                    <span class="text-gray-800 dark:text-neutral-200 font-sans sm:font-mono text-xs">2. {{ __('Create ImportBatch & Push Queue') }}</span>
                                </div>
                                <span class="text-blue-500 text-[11px] self-end sm:self-auto font-mono">'processing'</span>
                            </div>

                            <div class="flex justify-center text-gray-400 dark:text-neutral-600">
                                <i data-lucide="arrow-down" class="size-3.5 sm:size-4"></i>
                            </div>

                            <div class="p-3 sm:p-3.5 rounded-lg border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-950 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="cpu" class="size-4 text-amber-500 shrink-0"></i>
                                    <span class="text-gray-800 dark:text-neutral-200 font-sans sm:font-mono text-xs">3. {{ __('20x Parallel Jobs (5k chunk)') }}</span>
                                </div>
                                <span class="text-emerald-500 text-[11px] self-end sm:self-auto font-mono">Bulk Upsert</span>
                            </div>

                            <div class="flex justify-center text-gray-400 dark:text-neutral-600">
                                <i data-lucide="arrow-down" class="size-3.5 sm:size-4"></i>
                            </div>

                            <div class="p-3 sm:p-3.5 rounded-lg border border-emerald-300 dark:border-emerald-900 bg-emerald-50 dark:bg-emerald-950/30 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="bell-ring" class="size-4 text-emerald-600 dark:text-emerald-400 shrink-0"></i>
                                    <span class="font-semibold text-emerald-800 dark:text-emerald-300 font-sans sm:font-mono text-xs">4. {{ __('Reverb Broadcast & Alert') }}</span>
                                </div>
                                <span class="text-emerald-600 dark:text-emerald-400 font-semibold text-[11px] self-end sm:self-auto">{{ __('Done in seconds') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         5. REALTIME REVERB SECTION
    ═══════════════════════════════════════════════════════════ --}}
    <section id="realtime" class="py-14 sm:py-20 border-t border-gray-200 dark:border-neutral-800/80 bg-white dark:bg-neutral-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-xs font-semibold mb-2 sm:mb-3">
                    <i data-lucide="sparkles" class="size-3.5"></i>
                    <span>{{ __('Zero Third-Party Cost') }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight">
                    {{ __('Real-Time WebSockets Without Monthly Subscriptions') }}
                </h2>
                <p class="mt-3 sm:mt-4 text-sm sm:text-base text-gray-600 dark:text-neutral-400">
                    {{ __('Powered by Laravel Reverb, a native self-hosted WebSocket server engineered for blazing speed and zero external dependencies.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">

                {{-- Feature 1 --}}
                <div class="p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900">
                    <div class="size-10 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-3 sm:mb-4">
                        <i data-lucide="server" class="size-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-2">{{ __('100% Self-Hosted') }}</h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed">
                        {{ __('Run Reverb directly on your own infrastructure. No concurrent connection caps, no vendor lock-in, and zero unexpected overage charges.') }}
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900">
                    <div class="size-10 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-3 sm:mb-4">
                        <i data-lucide="layers" class="size-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-2">{{ __('Dual-Channel Delivery') }}</h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed">
                        {{ __('Every notification event is reliably stored in the database for history and broadcast over WebSockets for instant live toasts.') }}
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900">
                    <div class="size-10 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-3 sm:mb-4">
                        <i data-lucide="shield-check" class="size-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-2">{{ __('Private User Channels') }}</h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed">
                        {{ __('Channel authentication via channels.php ensures data streams are encrypted and delivered exclusively to authorized users.') }}
                    </p>
                </div>

            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         6. ARCHITECTURE & CODE PATTERNS
    ═══════════════════════════════════════════════════════════ --}}
    <section id="architecture" class="py-14 sm:py-20 border-t border-gray-200 dark:border-neutral-800/80 bg-gray-50/50 dark:bg-neutral-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
                <h2 class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-2 sm:mb-3">{{ __('Code Architecture') }}</h2>
                <p class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight">
                    {{ __('Clean Patterns That Make Coding a Joy') }}
                </p>
                <p class="mt-3 sm:mt-4 text-sm sm:text-base text-gray-600 dark:text-neutral-400">
                    {{ __('How this boilerplate saves hundreds of lines of repetitive boilerplate across every resource module you create.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 md:gap-8">

                {{-- Architecture Card 1 --}}
                <div class="p-5 sm:p-6 md:p-8 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-900 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 sm:mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 font-mono">ControllerTrait Pattern</span>
                            <span class="text-[11px] bg-blue-500/10 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded font-mono">~60% Code Reduction</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">{{ __('One Controller, Two Core Methods') }}</h3>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                            {{ __('Instead of repeating duplicate code across create, edit, store, and update, ControllerTrait unifies the CRUD lifecycle into form() and save().') }}
                        </p>
                    </div>
                    <div class="p-3 sm:p-4 rounded-xl bg-gray-950 text-gray-300 font-mono text-[11px] sm:text-xs overflow-x-auto">
                        <pre><code><span class="text-purple-400">class</span> <span class="text-yellow-300">UserController</span> <span class="text-purple-400">extends</span> Controller {
    <span class="text-purple-400">use</span> ControllerTrait;

    <span class="text-purple-400">public function</span> <span class="text-blue-400">form</span>(?string $id = null) { ... }
    <span class="text-purple-400">public function</span> <span class="text-blue-400">save</span>(Request $req, ?string $id = null) { ... }
}</code></pre>
                    </div>
                </div>

                {{-- Architecture Card 2 --}}
                <div class="p-5 sm:p-6 md:p-8 rounded-2xl border border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-900 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 sm:mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400 font-mono">ValidatableTrait Pattern</span>
                            <span class="text-[11px] bg-purple-500/10 text-purple-600 dark:text-purple-400 px-2 py-0.5 rounded font-mono">Single Source of Truth</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2">{{ __('Centralized Scenario-Based Validation') }}</h3>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-neutral-400 leading-relaxed mb-4">
                            {{ __('Validation rules live directly inside Models with scenario support (create vs update). No need to scaffold dozens of duplicate FormRequest classes.') }}
                        </p>
                    </div>
                    <div class="p-3 sm:p-4 rounded-xl bg-gray-950 text-gray-300 font-mono text-[11px] sm:text-xs overflow-x-auto">
                        <pre><code><span class="text-purple-400">public function</span> <span class="text-blue-400">rules</span>($scenario = null) {
    <span class="text-purple-400">return</span> match($scenario) {
        <span class="text-green-300">'update'</span> => [<span class="text-green-300">'username'</span> => [<span class="text-green-300">'nullable'</span>]],
        <span class="text-purple-400">default</span>  => [<span class="text-green-300">'username'</span> => [<span class="text-green-300">'required'</span>, <span class="text-green-300">'unique'</span>]],
    };
}</code></pre>
                    </div>
                </div>

            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         7. TECH STACK SHOWCASE
    ═══════════════════════════════════════════════════════════ --}}
    <section id="tech-stack" class="py-12 sm:py-16 border-t border-gray-200 dark:border-neutral-800/80 bg-white dark:bg-neutral-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <p class="text-[11px] sm:text-xs font-bold uppercase tracking-widest text-gray-500 dark:text-neutral-400 mb-6 sm:mb-8">
                {{ __('Powered by Modern Technologies in the Laravel Ecosystem') }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 md:gap-4">
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-red-500"></span> Laravel 13+
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-blue-500"></span> PHP 8.4
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-indigo-500"></span> Laravel Reverb
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-cyan-500"></span> Preline UI v3
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-sky-500"></span> Tailwind CSS 3.4
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-purple-500"></span> Spatie Permissions
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-emerald-500"></span> Maatwebsite Excel
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-yellow-500"></span> Laravel Scout
                </span>
                <span class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl border border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-900 text-xs sm:text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-pink-500"></span> Lucide Icons
                </span>
            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         8. CALL TO ACTION (CTA)
    ═══════════════════════════════════════════════════════════ --}}
    <section class="py-14 sm:py-20 border-t border-gray-200 dark:border-neutral-800/80 bg-gray-50/50 dark:bg-neutral-950">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <div class="relative rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-14 overflow-hidden bg-gradient-to-tr from-blue-600 via-indigo-600 to-violet-700 text-white shadow-2xl">

                {{-- Decorative pattern overlay --}}
                <div class="absolute inset-0 opacity-10 pointer-events-none"
                    style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;">
                </div>

                <div class="relative z-10 max-w-2xl mx-auto space-y-4 sm:space-y-6">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight leading-tight">
                        {{ __('Ready to Build Enterprise Applications?') }}
                    </h2>
                    <p class="text-blue-100 text-sm sm:text-base md:text-lg leading-relaxed">
                        {{ __('Kickstart your project with production-tested architecture today. Save months of development time and focus squarely on your core business features.') }}
                    </p>
                    <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4 max-w-sm sm:max-w-none mx-auto">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white text-blue-600 font-bold text-sm hover:bg-blue-50 shadow-lg transition">
                                <i data-lucide="layout-dashboard" class="size-4"></i>
                                <span>{{ __('Open Main Dashboard') }}</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white text-blue-600 font-bold text-sm hover:bg-blue-50 shadow-lg transition">
                                <span>{{ __('Create Account & Demo') }}</span>
                                <i data-lucide="arrow-right" class="size-4"></i>
                            </a>
                            <a href="{{ route('login') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-blue-700/60 hover:bg-blue-700 text-white font-medium text-sm border border-blue-400/40 transition">
                                <span>{{ __('Sign In to Dashboard') }}</span>
                            </a>
                        @endauth
                    </div>
                </div>

            </div>

        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         9. FOOTER
    ═══════════════════════════════════════════════════════════ --}}
    <footer class="border-t border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-950 py-10 sm:py-12 text-sm text-gray-500 dark:text-neutral-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">

            <div class="flex items-center gap-2.5">
                <div class="size-7 rounded-lg bg-gradient-to-tr from-blue-600 to-violet-600 flex items-center justify-center text-white shrink-0">
                    <i data-lucide="layers" class="size-4"></i>
                </div>
                <span class="font-bold text-gray-900 dark:text-white">{{ config('app.name') }}</span>
                <span class="text-xs text-gray-400 dark:text-neutral-500">— {{ __('Enterprise Laravel Boilerplate') }}</span>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs">
                <a href="#features" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Features') }}</a>
                <a href="#performance" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Performance') }}</a>
                <a href="#realtime" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Realtime') }}</a>
                <a href="#architecture" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Architecture') }}</a>
                <a href="{{ route('login') }}" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Login') }}</a>
                <a href="{{ route('register') }}" class="hover:text-blue-600 dark:hover:text-white transition">{{ __('Register') }}</a>
            </div>

            <p class="text-xs text-gray-400 dark:text-neutral-500">
                &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
            </p>

        </div>
    </footer>


    {{-- ═══════════════════════════════════════════════════════════
         SCRIPTS, MOBILE MENU CONTROLLER & THEME CONTROLLER
    ═══════════════════════════════════════════════════════════ --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Lucide Icons
            if (window.lucide) {
                window.lucide.createIcons();
            }

            // Theme Toggle Logic synced with localStorage('theme')
            const themeToggleBtn = document.getElementById('theme-toggle');
            const root = document.documentElement;

            themeToggleBtn?.addEventListener('click', () => {
                const isDark = root.classList.toggle('dark');
                try {
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    localStorage.setItem('hs_theme', isDark ? 'dark' : 'light');
                } catch(e) {}
            });

            // Mobile Menu Toggle Logic
            const mobileMenuToggleBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuOpenIcon = document.getElementById('mobile-menu-open-icon');
            const mobileMenuCloseIcon = document.getElementById('mobile-menu-close-icon');

            if (mobileMenuToggleBtn && mobileMenu) {
                mobileMenuToggleBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    const isExpanded = !isHidden;
                    mobileMenuToggleBtn.setAttribute('aria-expanded', isExpanded);

                    if (mobileMenuOpenIcon && mobileMenuCloseIcon) {
                        mobileMenuOpenIcon.classList.toggle('hidden', isExpanded);
                        mobileMenuCloseIcon.classList.toggle('hidden', !isExpanded);
                    }
                });

                // Auto-close menu when tapping on anchor links
                document.querySelectorAll('.mobile-nav-link').forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        mobileMenuToggleBtn.setAttribute('aria-expanded', 'false');
                        if (mobileMenuOpenIcon && mobileMenuCloseIcon) {
                            mobileMenuOpenIcon.classList.remove('hidden');
                            mobileMenuCloseIcon.classList.add('hidden');
                        }
                    });
                });
            }
        });
    </script>

    @stack('script')

</body>
</html>