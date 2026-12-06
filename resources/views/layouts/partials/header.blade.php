<header class="sticky top-0 inset-x-0 z-[48] w-full bg-white border-b border-gray-200 dark:bg-neutral-800 dark:border-neutral-700">

    <!-- Top Header -->
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:justify-between items-center gap-4 py-3">

            <!-- Logo & Mobile Toggle (kiri) -->
            <div class="flex items-center gap-x-3">
                <a href="{{ route('dashboard') }}" aria-label="{{ env('APP_NAME') }}"
                   class="inline-flex items-center gap-2 text-xl font-semibold text-gray-800 dark:text-white focus:outline-none focus:opacity-80">
                    <img src="{{ asset('images/laravel-logo.svg') }}" alt="Laravel" class="size-7">
                    <span class="text-xs md:text-lg">{{ env('APP_NAME') }}</span>
                </a>

                <!-- Mobile Nav Toggle Button -->
                <button id="mobile-nav-dropdown-toggle" type="button" class="md:hidden size-8 flex justify-center items-center gap-x-2 border border-gray-200 text-gray-800 hover:text-gray-500 rounded-lg focus:outline-none focus:text-gray-500 disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-200 dark:hover:text-neutral-500 dark:focus:text-neutral-500" aria-haspopup="menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i data-lucide="more-vertical" class="shrink-0 size-4"></i>
                </button>

                <!-- Active Company Switcher -->
            </div>

            <!-- Language, Help, Notifikasi & Avatar (kanan) -->
            <div class="flex items-center justify-end gap-x-2">

                <!-- Language Dropdown -->
                <x-locale-dropdown />

                <!-- Help -->
                <button type="button"
                        class="size-[2.375rem] inline-flex justify-center items-center rounded-full text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700">
                    <i data-lucide="circle-help" class="size-5"></i>
                </button>

                @php
                $unreadCount = auth()->user()->unreadNotifications->count();
                @endphp

                {{-- Notifications --}}
                <div id="notification-dropdown" class="relative inline-flex">
                    <button id="notification-dropdown-toggle" type="button"
                            class="relative size-[2.375rem] inline-flex justify-center items-center rounded-full text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('Notifications') }}">
                        <i data-lucide="bell" class="size-5"></i>
                        @if($unreadCount > 0)
                        <span class="absolute top-0 end-0 -translate-y-1/4 translate-x-1/4 inline-flex items-center py-0.5 px-1.5 rounded-full text-xs font-medium bg-red-500 text-white">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                        @endif
                    </button>

                    <div id="notification-dropdown-menu" 
                         class="absolute right-0 top-full opacity-0 invisible scale-95 transition-all duration-200 z-50 w-72 mt-2 bg-white border border-gray-200 shadow-lg rounded-xl dark:bg-neutral-900 dark:border-neutral-700"
                         role="menu" aria-orientation="vertical" aria-labelledby="notification-dropdown-toggle">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-neutral-700">
                            <p class="text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                                <i data-lucide="bell" class="w-4 h-4"></i>
                                {{ __('Notifications') }}
                            </p>
                            @if($unreadCount > 0)
                            <span class="text-xs bg-red-100 text-red-700 dark:bg-red-800/30 dark:text-red-400 rounded-full px-2 py-0.5">{{ $unreadCount }} {{ __('new') }}</span>
                            @endif
                        </div>

                        @php
                        $latestNotifs = auth()->user()->notifications()->limit(5)->get();
                        @endphp

                        @forelse($latestNotifs as $notif)
                        <a href="{{ isset($notif->data['url']) ? url($notif->data['url']) : '#' }}"
                           class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors {{ is_null($notif->read_at) ? 'bg-blue-50 dark:bg-blue-900/10' : '' }}">
                            <div class="shrink-0 mt-0.5">
                                <span class="size-8 inline-flex justify-center items-center rounded-full bg-{{ $notif->data['icon_color'] ?? 'gray' }}-100 text-{{ $notif->data['icon_color'] ?? 'gray' }}-600">
                                    <i data-lucide="{{ $notif->data['icon'] ?? 'bell' }}" class="w-4 h-4"></i>
                                </span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-gray-800 dark:text-neutral-200 truncate">{{ $notif->data['title'] ?? __('Notification') }}</p>
                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                    {{ $notif->data['message'] ?? '' }}
                                </p>
                                <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">@date($notif->created_at)</p>
                            </div>
                            @if(is_null($notif->read_at))
                            <span class="shrink-0 size-2 rounded-full bg-blue-500 mt-1.5"></span>
                            @endif
                        </a>
                        @empty
                        <div class="px-4 py-6 text-center text-xs text-gray-400">{{ __('No notifications yet') }}</div>
                        @endforelse

                        <div class="px-4 py-2 border-t border-gray-200 dark:border-neutral-700">
                            <a href="{{ route('notifications.index') }}" class="block text-center text-xs text-blue-600 hover:underline py-1">
                                {{ __('View all notifications') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <span class="hidden sm:block w-px h-6 mx-1 bg-gray-200 dark:bg-neutral-700"></span>

                <!-- Avatar + Dropdown -->
                <div id="avatar-dropdown" class="relative inline-flex">
                    <button id="avatar-dropdown-toggle" type="button"
                            class="inline-flex items-center rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                            aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('User menu') }}">
                        <img class="size-9 rounded-full"
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'James Collison') }}&background=random"
                            alt="User Image">
                    </button>

                    <div id="avatar-dropdown-menu"
                        class="absolute right-0 top-full opacity-0 invisible scale-95 transition-all duration-200 z-50 w-72 mt-2 bg-white border border-gray-200 shadow-lg rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-700"
                        role="menu" aria-orientation="vertical" aria-labelledby="avatar-dropdown-toggle">

                        <!-- User info -->
                        <div class="flex items-center gap-x-3 px-5 py-4 border-b border-gray-200 dark:border-neutral-700">
                            <img class="size-11 rounded-full"
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'James Collison') }}&background=random"
                                alt="User Image">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate dark:text-white">{{ Auth::user()->name ?? 'James Collison' }}</p>
                                <p class="text-sm text-gray-500 truncate dark:text-neutral-400">{{ Auth::user()->email ?? 'james@example.com' }}</p>
                            </div>
                        </div>

                        <!-- Group 1 -->
                        <div class="p-2 border-b border-gray-200 dark:border-neutral-700">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 dark:text-neutral-200 dark:hover:bg-neutral-800">
                                <i data-lucide="user" class="size-4"></i> {{ __('My account') }}
                            </a>
                        </div>

                        <!-- Dark mode toggle -->
                        <div class="px-5 py-3 border-b border-gray-200 dark:border-neutral-700">
                            <label for="dark-mode-toggle" class="flex items-center justify-between cursor-pointer">
                                <span class="text-sm text-gray-800 dark:text-neutral-200">{{ __('Dark mode') }}</span>
                                <input type="checkbox" id="dark-mode-toggle" class="peer sr-only">
                                <span class="relative w-11 h-6 rounded-full bg-gray-200 transition-colors peer-checked:bg-blue-600 dark:bg-neutral-700 dark:peer-checked:bg-blue-600
                                            after:content-[''] after:absolute after:top-0.5 after:start-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform
                                            peer-checked:after:translate-x-5"></span>
                            </label>
                        </div>

                        <!-- Group 2 -->
                        <div class="p-2 border-b border-gray-200 dark:border-neutral-700">
                            <a href="{{ route('logout') }}"
                            onclick="modalConfirm(this, event)"
                            data-title="{{ __('Sign Out Confirmation') }}"
                            data-content="{{ __('Are you sure you want to sign out?') }}"
                            data-method="POST"
                            class="w-full flex items-center py-2.5 px-3 rounded-lg text-sm text-start text-gray-800 hover:bg-gray-100 dark:text-neutral-200 dark:hover:bg-neutral-800">
                                {{ __('Sign out') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Mobile Navigation Menu (Full Width Dropdown) -->
    <div id="mobile-nav-dropdown-menu" class="absolute inset-x-0 top-full opacity-0 invisible -translate-y-2 transition-all duration-200 z-50 bg-white border-b border-gray-200 shadow-lg dark:bg-neutral-800 dark:border-neutral-700 md:hidden" role="menu" aria-orientation="vertical" aria-labelledby="mobile-nav-dropdown-toggle">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-3 space-y-1">
            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}" href="{{ route('dashboard') }}">
                <i data-lucide="layout-dashboard" class="shrink-0 size-4"></i>
                Dashboard
            </a>
            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ request()->routeIs('users.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}" href="{{ route('users.index') }}">
                <i data-lucide="users" class="shrink-0 size-4"></i>
                User Management
            </a>
            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}" href="{{ route('categories.index') }}">
                <i data-lucide="folder-tree" class="shrink-0 size-4"></i>
                Categories
            </a>
            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ request()->routeIs('stimuli.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}" href="{{ route('stimuli.index') }}">
                <i data-lucide="book-open" class="shrink-0 size-4"></i>
                Stimuli
            </a>
            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ request()->routeIs('questions.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}" href="{{ route('questions.index') }}">
                <i data-lucide="help-circle" class="shrink-0 size-4"></i>
                Questions
            </a>
            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm font-medium {{ request()->routeIs('question-options.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}" href="{{ route('question-options.index') }}">
                <i data-lucide="list-checks" class="shrink-0 size-4"></i>
                Question Options
            </a>
        </div>
    </div>

    <!-- Secondary Navigation -->
    <div class="hidden md:block border-t border-gray-200 dark:border-neutral-700">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-x-1 py-2 overflow-x-auto" aria-label="Global">

                @php
                    $base     = 'py-2 px-3.5 text-sm font-medium rounded-lg whitespace-nowrap transition-colors';
                    $active   = 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white';
                    $inactive = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-neutral-300 dark:hover:bg-neutral-700/60 dark:hover:text-white';
                @endphp

                <a href="{{ route('dashboard') }}"
                   class="{{ $base }} {{ request()->routeIs('dashboard') ? $active : $inactive }}"
                   @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    Dashboard
                </a>

                <a href="{{ route('users.index') }}"
                   class="{{ $base }} {{ request()->routeIs('users.*') ? $active : $inactive }}"
                   @if(request()->routeIs('users.*')) aria-current="page" @endif>
                    User Management
                </a>

                <a href="{{ route('categories.index') }}"
                   class="{{ $base }} {{ request()->routeIs('categories.*') ? $active : $inactive }}"
                   @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                    Categories
                </a>

                <a href="{{ route('stimuli.index') }}"
                   class="{{ $base }} {{ request()->routeIs('stimuli.*') ? $active : $inactive }}"
                   @if(request()->routeIs('stimuli.*')) aria-current="page" @endif>
                    Stimuli
                </a>

                <a href="{{ route('questions.index') }}"
                   class="{{ $base }} {{ request()->routeIs('questions.*') ? $active : $inactive }}"
                   @if(request()->routeIs('questions.*')) aria-current="page" @endif>
                    Questions
                </a>

                <a href="{{ route('question-options.index') }}"
                   class="{{ $base }} {{ request()->routeIs('question-options.*') ? $active : $inactive }}"
                   @if(request()->routeIs('question-options.*')) aria-current="page" @endif>
                    Question Options
                </a>

            </nav>
        </div>
    </div>
</header>
