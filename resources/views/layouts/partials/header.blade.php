@php
    // ==========================================================
    // Data & konfigurasi navbar
    // ==========================================================
    $user         = auth()->user();
    $unreadCount  = $user->unreadNotifications()->count();      // query COUNT, bukan load semua data
    $latestNotifs = $user->notifications()->limit(5)->get();     // sudah urut terbaru (latest) bawaan Laravel
    $avatarUrl    = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random';

    // Satu sumber menu untuk desktop & mobile
    $menu = [
        ['label' => __('Dashboard'), 'icon' => 'layout-dashboard', 'route' => 'dashboard', 'active' => 'dashboard'],
        ['label' => __('Master Data'), 'id' => 'master-data', 'children' => [
            ['label' => __('Categories'),       'icon' => 'folder-tree', 'route' => 'categories.index',       'active' => 'categories.*'],
            ['label' => __('Stimuli'),          'icon' => 'book-open',   'route' => 'stimuli.index',          'active' => 'stimuli.*'],
            ['label' => __('Questions'),        'icon' => 'help-circle', 'route' => 'questions.index',        'active' => 'questions.*'],
            ['label' => __('Question Options'), 'icon' => 'list-checks', 'route' => 'question-options.index', 'active' => 'question-options.*'],
        ]],
        ['label' => __('Simulation / Exam'), 'id' => 'exam', 'children' => [
            ['label' => __('Packages'), 'icon' => 'package',         'route' => 'packages.index', 'active' => 'packages.*'],
            ['label' => __('Exam'),     'icon' => 'clipboard-check', 'route' => 'exam.index',     'active' => 'exam.*'],
        ]],
        ['label' => __('User Management'), 'icon' => 'users', 'route' => 'users.index', 'active' => 'users.*'],
    ];

    // Class yang dipakai berulang
    $linkActive   = 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white';
    $linkInactive = 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700';
    $navBase      = 'py-2 px-3.5 text-sm font-medium rounded-lg whitespace-nowrap transition-colors';
    $navInactive  = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-neutral-300 dark:hover:bg-neutral-700/60 dark:hover:text-white';
    $iconBtn      = 'size-[2.375rem] inline-flex justify-center items-center rounded-full text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700';

    // Class warna ditulis lengkap agar tidak dibuang oleh Tailwind JIT
    $iconColors = [
        'gray'   => 'bg-gray-100 text-gray-600',
        'blue'   => 'bg-blue-100 text-blue-600',
        'green'  => 'bg-green-100 text-green-600',
        'red'    => 'bg-red-100 text-red-600',
        'yellow' => 'bg-yellow-100 text-yellow-600',
        'indigo' => 'bg-indigo-100 text-indigo-600',
    ];
@endphp

<header class="sticky top-0 inset-x-0 z-[48] w-full bg-white border-b border-gray-200 dark:bg-neutral-800 dark:border-neutral-700">

    {{-- ====================== Top Header ====================== --}}
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center gap-4 py-3">

            {{-- Kiri: Logo & toggle mobile --}}
            <div class="flex items-center gap-x-3">
                <a href="{{ route('dashboard') }}" aria-label="{{ config('app.name') }}"
                   class="inline-flex items-center gap-2 font-semibold text-gray-800 dark:text-white focus:outline-none focus:opacity-80">
                    <img src="{{ asset('images/laravel-logo.svg') }}" alt="" class="size-7">
                    <span class="text-xs md:text-lg">{{ config('app.name') }}</span>
                </a>

                <button id="mobile-nav-dropdown-toggle" type="button"
                        class="md:hidden size-8 flex justify-center items-center border border-gray-200 text-gray-800 hover:text-gray-500 rounded-lg focus:outline-none focus:text-gray-500 dark:border-neutral-700 dark:text-neutral-200 dark:hover:text-neutral-500"
                        aria-haspopup="menu" aria-expanded="false" aria-controls="mobile-nav-dropdown-menu" aria-label="{{ __('Toggle navigation') }}">
                    <i data-lucide="more-vertical" class="shrink-0 size-4"></i>
                </button>
            </div>

            {{-- Kanan: Bahasa, Bantuan, Notifikasi, Avatar --}}
            <div class="flex items-center justify-end gap-x-2">

                <x-locale-dropdown />

                {{-- Bantuan --}}
                <button type="button" class="{{ $iconBtn }}" aria-label="{{ __('Help') }}">
                    <i data-lucide="circle-help" class="size-5"></i>
                </button>

                {{-- Notifikasi --}}
                <div id="notification-dropdown" class="relative inline-flex">
                    <button id="notification-dropdown-toggle" type="button" class="relative {{ $iconBtn }}"
                            aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('Notifications') }}">
                        <i data-lucide="bell" class="size-5"></i>
                        @if ($unreadCount > 0)
                            <span class="absolute top-0 end-0 -translate-y-1/4 translate-x-1/4 inline-flex items-center py-0.5 px-1.5 rounded-full text-xs font-medium bg-red-500 text-white">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notification-dropdown-menu"
                         class="absolute right-0 top-full z-50 w-72 mt-2 opacity-0 invisible scale-95 transition-all duration-200 bg-white border border-gray-200 shadow-lg rounded-xl dark:bg-neutral-900 dark:border-neutral-700"
                         role="menu" aria-orientation="vertical" aria-labelledby="notification-dropdown-toggle">

                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-neutral-700">
                            <p class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-white">
                                <i data-lucide="bell" class="size-4"></i>
                                {{ __('Notifications') }}
                            </p>
                            @if ($unreadCount > 0)
                                <span class="text-xs rounded-full px-2 py-0.5 bg-red-100 text-red-700 dark:bg-red-800/30 dark:text-red-400">
                                    {{ $unreadCount }} {{ __('new') }}
                                </span>
                            @endif
                        </div>

                        @forelse ($latestNotifs as $notif)
                            @php
                                $data     = $notif->data;
                                $isUnread = is_null($notif->read_at);
                            @endphp
                            <a href="{{ isset($data['url']) ? url($data['url']) : '#' }}"
                               class="flex items-start gap-3 px-4 py-3 transition-colors hover:bg-gray-50 dark:hover:bg-neutral-800 {{ $isUnread ? 'bg-blue-50 dark:bg-blue-900/10' : '' }}">
                                <span class="shrink-0 mt-0.5 size-8 inline-flex justify-center items-center rounded-full {{ $iconColors[$data['icon_color'] ?? 'gray'] ?? $iconColors['gray'] }}">
                                    <i data-lucide="{{ $data['icon'] ?? 'bell' }}" class="size-4"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-medium text-gray-800 truncate dark:text-neutral-200">{{ $data['title'] ?? __('Notification') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-neutral-400">{{ $data['message'] ?? '' }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 dark:text-neutral-500">@date($notif->created_at)</p>
                                </div>
                                @if ($isUnread)
                                    <span class="shrink-0 size-2 mt-1.5 rounded-full bg-blue-500"></span>
                                @endif
                            </a>
                        @empty
                            <div class="px-4 py-6 text-center text-xs text-gray-400">{{ __('No notifications yet') }}</div>
                        @endforelse

                        <div class="px-4 py-2 border-t border-gray-200 dark:border-neutral-700">
                            <a href="{{ route('notifications.index') }}" class="block py-1 text-center text-xs text-blue-600 hover:underline">
                                {{ __('View all notifications') }}
                            </a>
                        </div>
                    </div>
                </div>

                <span class="hidden sm:block w-px h-6 mx-1 bg-gray-200 dark:bg-neutral-700"></span>

                {{-- Avatar --}}
                <div id="avatar-dropdown" class="relative inline-flex">
                    <button id="avatar-dropdown-toggle" type="button"
                            class="inline-flex items-center rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                            aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('User menu') }}">
                        <img class="size-9 rounded-full" src="{{ $avatarUrl }}" alt="{{ $user->name }}">
                    </button>

                    <div id="avatar-dropdown-menu"
                         class="absolute right-0 top-full z-50 w-72 mt-2 opacity-0 invisible scale-95 transition-all duration-200 bg-white border border-gray-200 shadow-lg rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-700"
                         role="menu" aria-orientation="vertical" aria-labelledby="avatar-dropdown-toggle">

                        {{-- Info user --}}
                        <div class="flex items-center gap-x-3 px-5 py-4 border-b border-gray-200 dark:border-neutral-700">
                            <img class="size-11 rounded-full" src="{{ $avatarUrl }}" alt="">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate dark:text-white">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500 truncate dark:text-neutral-400">{{ $user->email }}</p>
                            </div>
                        </div>

                        {{-- Akun --}}
                        <div class="p-2 border-b border-gray-200 dark:border-neutral-700">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm {{ $linkInactive }}">
                                <i data-lucide="user" class="size-4"></i>
                                {{ __('My account') }}
                            </a>
                        </div>

                        {{-- Dark mode --}}
                        <div class="px-5 py-3 border-b border-gray-200 dark:border-neutral-700">
                            <label for="dark-mode-toggle" class="flex items-center justify-between cursor-pointer">
                                <span class="text-sm text-gray-800 dark:text-neutral-200">{{ __('Dark mode') }}</span>
                                <input type="checkbox" id="dark-mode-toggle" class="peer sr-only">
                                <span class="relative w-11 h-6 rounded-full bg-gray-200 transition-colors peer-checked:bg-blue-600 dark:bg-neutral-700 dark:peer-checked:bg-blue-600
                                             after:content-[''] after:absolute after:top-0.5 after:start-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform
                                             peer-checked:after:translate-x-5"></span>
                            </label>
                        </div>

                        {{-- Keluar --}}
                        <div class="p-2">
                            <a href="{{ route('logout') }}"
                               onclick="modalConfirm(this, event)"
                               data-title="{{ __('Sign Out Confirmation') }}"
                               data-content="{{ __('Are you sure you want to sign out?') }}"
                               data-method="POST"
                               class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm {{ $linkInactive }}">
                                <i data-lucide="log-out" class="size-4"></i>
                                {{ __('Sign out') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ====================== Mobile Navigation ====================== --}}
    <div id="mobile-nav-dropdown-menu"
         class="md:hidden absolute inset-x-0 top-full z-50 opacity-0 invisible -translate-y-2 transition-all duration-200 bg-white border-b border-gray-200 shadow-lg dark:bg-neutral-800 dark:border-neutral-700"
         role="menu" aria-orientation="vertical" aria-labelledby="mobile-nav-dropdown-toggle">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-3 space-y-1">
            @foreach ($menu as $item)
                @isset($item['children'])
                    <div class="pt-2 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-neutral-400">
                        {{ $item['label'] }}
                    </div>
                    @foreach ($item['children'] as $child)
                        @php $isActive = request()->routeIs($child['active']); @endphp
                        <a href="{{ route($child['route']) }}"
                           class="flex items-center gap-x-3.5 py-2 pe-3 ps-5 rounded-lg text-sm font-medium {{ $isActive ? $linkActive : $linkInactive }}"
                           @if ($isActive) aria-current="page" @endif>
                            <i data-lucide="{{ $child['icon'] }}" class="shrink-0 size-4"></i>
                            {{ $child['label'] }}
                        </a>
                    @endforeach
                @else
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ $isActive ? $linkActive : $linkInactive }}"
                       @if ($isActive) aria-current="page" @endif>
                        <i data-lucide="{{ $item['icon'] }}" class="shrink-0 size-4"></i>
                        {{ $item['label'] }}
                    </a>
                @endisset
            @endforeach
        </div>
    </div>

    {{-- ====================== Desktop Navigation ====================== --}}
    <div class="hidden md:block border-t border-gray-200 dark:border-neutral-700">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-x-1 py-2" aria-label="Global">
                @foreach ($menu as $item)
                    @isset($item['children'])
                        @php $groupActive = request()->routeIs(...array_column($item['children'], 'active')); @endphp
                        <div class="relative inline-flex" data-nav-dropdown>
                            <button id="nav-dropdown-{{ $item['id'] }}-toggle" type="button"
                                    data-nav-dropdown-toggle
                                    class="inline-flex items-center gap-x-1.5 {{ $navBase }} {{ $groupActive ? $linkActive : $navInactive }}"
                                    aria-haspopup="menu" aria-expanded="false" aria-label="{{ $item['label'] }}">
                                {{ $item['label'] }}
                                <i data-lucide="chevron-down" class="size-4 transition-transform duration-200"></i>
                            </button>

                            <div data-nav-dropdown-menu
                                 class="absolute left-0 top-full z-50 w-52 mt-2 opacity-0 invisible scale-95 transition-all duration-200 bg-white border border-gray-200 shadow-lg rounded-xl p-1.5 dark:bg-[#1a1a1a] dark:border-neutral-700"
                                 role="menu" aria-orientation="vertical" aria-labelledby="nav-dropdown-{{ $item['id'] }}-toggle">
                                @foreach ($item['children'] as $child)
                                    @php $isActive = request()->routeIs($child['active']); @endphp
                                    <a href="{{ route($child['route']) }}"
                                       class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm {{ $isActive ? $linkActive : $linkInactive }}"
                                       @if ($isActive) aria-current="page" @endif>
                                        <i data-lucide="{{ $child['icon'] }}" class="size-4"></i>
                                        {{ $child['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="{{ $navBase }} {{ $isActive ? $linkActive : $navInactive }}"
                           @if ($isActive) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @endisset
                @endforeach
            </nav>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropdowns = document.querySelectorAll('[data-nav-dropdown]');

        const closeAll = (except = null) => {
            dropdowns.forEach((dd) => {
                if (dd === except) return;
                const menu = dd.querySelector('[data-nav-dropdown-menu]');
                const btn = dd.querySelector('[data-nav-dropdown-toggle]');
                menu.classList.add('opacity-0', 'invisible', 'scale-95');
                menu.classList.remove('opacity-100', 'visible', 'scale-100');
                btn.setAttribute('aria-expanded', 'false');
            });
        };

        dropdowns.forEach((dd) => {
            const btn = dd.querySelector('[data-nav-dropdown-toggle]');
            const menu = dd.querySelector('[data-nav-dropdown-menu]');
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = menu.classList.contains('opacity-100');
                closeAll(dd);
                if (isOpen) {
                    menu.classList.add('opacity-0', 'invisible', 'scale-95');
                    menu.classList.remove('opacity-100', 'visible', 'scale-100');
                    btn.setAttribute('aria-expanded', 'false');
                } else {
                    menu.classList.remove('opacity-0', 'invisible', 'scale-95');
                    menu.classList.add('opacity-100', 'visible', 'scale-100');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', () => closeAll());
    });
</script>