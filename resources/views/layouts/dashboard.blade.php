<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<script>
    // Apply saved theme instantly (before paint) to prevent FOUC
    try {
        if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark');
        else if (localStorage.getItem('theme') === 'light') document.documentElement.classList.remove('dark');
    } catch(e) {}
</script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Caveat:wght@400..700&family=Geist:wght@100..900&display=swap" rel="stylesheet">


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-neutral-900 dark:text-white">
    <!-- Header -->
    @include('layouts.partials.header')

    <!-- Content -->
    <div class="w-full max-w-screen-2xl mx-auto pt-4 px-4 sm:px-6 md:px-8">
        <main>
            {{ $slot }}
        </main>
    </div>

    <script src="{{ asset('dist/js/vendor.js') }}" defer></script>

    @stack('script')

    @include('templates/modals')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Re-init Preline components (dropdowns, overlays, etc.)
            if (window.HSStaticMethods) {
                window.HSStaticMethods.autoInit();
            }

            // ── Avatar Dropdown ──
            const avatarToggle = document.getElementById('avatar-dropdown-toggle');
            const avatarMenu   = document.getElementById('avatar-dropdown-menu');

            if (avatarToggle && avatarMenu) {
                function openMenu() {
                    avatarMenu.classList.remove('opacity-0', 'invisible', 'scale-95');
                    avatarMenu.classList.add('opacity-100', 'visible', 'scale-100');
                    avatarToggle.setAttribute('aria-expanded', 'true');
                }
                function closeMenu() {
                    avatarMenu.classList.add('opacity-0', 'invisible', 'scale-95');
                    avatarMenu.classList.remove('opacity-100', 'visible', 'scale-100');
                    avatarToggle.setAttribute('aria-expanded', 'false');
                }
                function isOpen() {
                    return avatarMenu.classList.contains('visible');
                }

                avatarToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    isOpen() ? closeMenu() : openMenu();
                });

                // Close on click outside
                document.addEventListener('click', (e) => {
                    if (isOpen() && !avatarMenu.contains(e.target)) {
                        closeMenu();
                    }
                });

                // Close on Escape
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && isOpen()) closeMenu();
                });
            }

            // ── Notification Dropdown ──
            const notifToggle = document.getElementById('notification-dropdown-toggle');
            const notifMenu   = document.getElementById('notification-dropdown-menu');

            if (notifToggle && notifMenu) {
                function openNotifMenu() {
                    notifMenu.classList.remove('opacity-0', 'invisible', 'scale-95');
                    notifMenu.classList.add('opacity-100', 'visible', 'scale-100');
                    notifToggle.setAttribute('aria-expanded', 'true');
                }
                function closeNotifMenu() {
                    notifMenu.classList.add('opacity-0', 'invisible', 'scale-95');
                    notifMenu.classList.remove('opacity-100', 'visible', 'scale-100');
                    notifToggle.setAttribute('aria-expanded', 'false');
                }
                function isNotifOpen() {
                    return notifMenu.classList.contains('visible');
                }

                notifToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    isNotifOpen() ? closeNotifMenu() : openNotifMenu();
                });

                // Close on click outside
                document.addEventListener('click', (e) => {
                    if (isNotifOpen() && !notifMenu.contains(e.target)) {
                        closeNotifMenu();
                    }
                });

                // Close on Escape
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && isNotifOpen()) closeNotifMenu();
                });
            }

            // ── Mobile Nav Dropdown ──
            const mobileNavToggle = document.getElementById('mobile-nav-dropdown-toggle');
            const mobileNavMenu   = document.getElementById('mobile-nav-dropdown-menu');

            if (mobileNavToggle && mobileNavMenu) {
                function openMobileMenu() {
                    mobileNavMenu.classList.remove('opacity-0', 'invisible', '-translate-y-2');
                    mobileNavMenu.classList.add('opacity-100', 'visible', 'translate-y-0');
                    mobileNavToggle.setAttribute('aria-expanded', 'true');
                }
                function closeMobileMenu() {
                    mobileNavMenu.classList.add('opacity-0', 'invisible', '-translate-y-2');
                    mobileNavMenu.classList.remove('opacity-100', 'visible', 'translate-y-0');
                    mobileNavToggle.setAttribute('aria-expanded', 'false');
                }
                function isMobileMenuOpen() {
                    return mobileNavMenu.classList.contains('visible');
                }

                mobileNavToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    isMobileMenuOpen() ? closeMobileMenu() : openMobileMenu();
                });

                document.addEventListener('click', (e) => {
                    if (isMobileMenuOpen() && !mobileNavMenu.contains(e.target)) {
                        closeMobileMenu();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && isMobileMenuOpen()) closeMobileMenu();
                });
            }

            // ── Dark mode toggle ──
            const toggle = document.getElementById('dark-mode-toggle');
            if (!toggle) return;
            const root = document.documentElement;

            toggle.checked = root.classList.contains('dark');

            toggle.addEventListener('change', () => {
                root.classList.toggle('dark', toggle.checked);
                try { localStorage.setItem('theme', toggle.checked ? 'dark' : 'light'); } catch (e) {}
            });
        });
    </script>
    
    @auth
    <script type="module">
        if (window.Echo) {
            window.Echo.private(`App.Models.User.{{ auth()->id() }}`)
                    .notification((notification) => {
                        console.log("Realtime Notification:", notification);
                        
                        // 1. Update Badge Unread Count
                        const badgeContainer = document.getElementById('notification-dropdown-toggle');
                        if (badgeContainer) {
                            let badge = badgeContainer.querySelector('.bg-red-500');
                            if (!badge) {
                                badge = document.createElement('span');
                                badge.className = 'absolute top-0 end-0 -translate-y-1/4 translate-x-1/4 inline-flex items-center py-0.5 px-1.5 rounded-full text-xs font-medium bg-red-500 text-white';
                                badge.innerText = '1';
                                badgeContainer.appendChild(badge);
                            } else {
                                let count = parseInt(badge.innerText.replace('+', '')) || 0;
                                badge.innerText = (count + 1) > 99 ? '99+' : (count + 1);
                            }
                        }

                        // 2. Tampilkan Toast Alert Keren
                        const toast = document.createElement('div');
                        toast.className = 'fixed bottom-5 right-5 z-[100] max-w-xs bg-white border border-gray-200 rounded-xl shadow-lg dark:bg-neutral-800 dark:border-neutral-700 transform transition-all translate-y-10 opacity-0';
                        toast.innerHTML = `
                            <div class="flex p-4 gap-3">
                                <div class="shrink-0 mt-0.5">
                                    <span class="size-8 inline-flex justify-center items-center rounded-full bg-${notification.icon_color || 'blue'}-100 text-${notification.icon_color || 'blue'}-600 dark:bg-${notification.icon_color || 'blue'}-900/30 dark:text-${notification.icon_color || 'blue'}-400">
                                        <i data-lucide="${notification.icon || 'bell'}" class="size-4"></i>
                                    </span>
                                </div>
                                <div class="ms-1 w-full">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">${notification.title || 'New Notification'}</h3>
                                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">${notification.message || ''}</p>
                                    <a href="${notification.url || '#'}" class="mt-2 text-xs font-medium text-blue-600 hover:underline">View details</a>
                                </div>
                            </div>
                        `;
                        
                        document.body.appendChild(toast);
                        
                        // Render Lucide Icon inside Toast
                        const renderIcons = (target) => {
                            try {
                                if (window.lucide && window.lucide.createIcons) {
                                    window.lucide.createIcons({ root: target });
                                } else if (typeof lucide !== 'undefined' && lucide.createIcons) {
                                    lucide.createIcons({ root: target });
                                }
                            } catch(e) {}
                        };

                        renderIcons(toast);

                        // Animate In
                        requestAnimationFrame(() => {
                            toast.classList.remove('translate-y-10', 'opacity-0');
                        });

                        // 3. Tambahkan ke Dropdown Menu
                        const notifMenu = document.getElementById('notification-dropdown-menu');
                        if (notifMenu) {
                            // Hapus pesan "Belum ada notifikasi" jika ada
                            const emptyMsg = notifMenu.querySelector('.text-center.text-gray-400');
                            if (emptyMsg) emptyMsg.remove();
                            
                            const url = notification.url ? (notification.url.startsWith('/') ? notification.url : '/' + notification.url) : '#';
                            const newNotifHtml = `
                                <a href="${url}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors bg-blue-50 dark:bg-blue-900/10">
                                    <div class="shrink-0 mt-0.5">
                                        <span class="size-8 inline-flex justify-center items-center rounded-full bg-${notification.icon_color || 'gray'}-100 text-${notification.icon_color || 'gray'}-600">
                                            <i data-lucide="${notification.icon || 'bell'}" class="w-4 h-4"></i>
                                        </span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-medium text-gray-800 dark:text-neutral-200 truncate">${notification.title || 'Notification'}</p>
                                        <p class="text-xs text-gray-500 dark:text-neutral-400">${notification.message || ''}</p>
                                        <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">Just now</p>
                                    </div>
                                    <span class="shrink-0 size-2 rounded-full bg-blue-500 mt-1.5"></span>
                                </a>
                            `;
                            
                            // Insert setelah header dropdown (elemen pertama)
                            notifMenu.children[0].insertAdjacentHTML('afterend', newNotifHtml);
                            
                            // Render Lucide Icon untuk item baru
                            renderIcons(notifMenu);
                        }

                        // Auto hapus toast setelah 6 detik
                        setTimeout(() => {
                            toast.classList.add('translate-y-10', 'opacity-0');
                            setTimeout(() => toast.remove(), 300);
                        }, 6000);
                    });
            }
    </script>
    @endauth
</body>
</html>
