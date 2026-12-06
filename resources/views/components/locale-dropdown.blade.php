@php
$currentLocale = app()->getLocale();
$locales = [
    'en' => [
        'name' => 'English',
        'short' => 'EN',
        'flag' => '🇬🇧',
    ],
    'id' => [
        'name' => 'Bahasa Indonesia',
        'short' => 'ID',
        'flag' => '🇮🇩',
    ],
    'jv' => [
        'name' => 'Basa Jawa',
        'short' => 'JV',
        'flag' => 'ꦗꦮ',
    ],
];
$dropdownId = 'locale-dropdown-' . uniqid();
@endphp

<div id="{{ $dropdownId }}" class="locale-dropdown-wrapper relative inline-flex">
    <button type="button"
        class="locale-dropdown-toggle inline-flex items-center gap-x-1.5 py-1.5 px-2.5 sm:px-3 text-xs sm:text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-2xs hover:bg-gray-50 focus:outline-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800"
        aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('Language') }}">
        <span class="text-xs sm:text-sm">{{ $locales[$currentLocale]['flag'] ?? '🌐' }}</span>
        <span class="font-semibold">{{ $locales[$currentLocale]['short'] ?? strtoupper($currentLocale) }}</span>
        <i data-lucide="chevron-down" class="size-3.5 text-gray-400 dark:text-neutral-500 transition-transform duration-200"></i>
    </button>

    <div class="locale-dropdown-menu absolute right-0 top-full opacity-0 invisible scale-95 transition-all duration-150 min-w-44 z-50 mt-1.5 bg-white shadow-lg rounded-xl p-1.5 border border-gray-200 dark:bg-neutral-900 dark:border-neutral-700"
        role="menu" aria-orientation="vertical">
        <div class="px-3 py-1.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider dark:text-neutral-500">
            {{ __('Language') }}
        </div>
        @foreach($locales as $code => $data)
        <a href="{{ route('locale.switch', $code) }}"
           class="flex items-center justify-between gap-x-3 py-2 px-3 rounded-lg text-xs sm:text-sm text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-800 {{ $currentLocale === $code ? 'bg-blue-50 text-blue-600 font-semibold dark:bg-blue-900/20 dark:text-blue-400' : '' }}"
           role="menuitem">
            <span class="flex items-center gap-x-2">
                <span class="text-sm">{{ $data['flag'] }}</span>
                <span>{{ $data['name'] }}</span>
            </span>
            @if($currentLocale === $code)
            <i data-lucide="check" class="size-3.5 text-blue-600 dark:text-blue-400"></i>
            @endif
        </a>
        @endforeach
    </div>
</div>

@once
@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.locale-dropdown-wrapper').forEach(function (wrapper) {
            const toggle = wrapper.querySelector('.locale-dropdown-toggle');
            const menu = wrapper.querySelector('.locale-dropdown-menu');
            const chevron = toggle.querySelector('[data-lucide="chevron-down"]');

            if (!toggle || !menu) return;

            function open() {
                // Close other open dropdowns first
                document.querySelectorAll('.locale-dropdown-menu.visible').forEach(m => {
                    if (m !== menu) {
                        m.classList.add('opacity-0', 'invisible', 'scale-95');
                        m.classList.remove('opacity-100', 'visible', 'scale-100');
                        m.parentElement.querySelector('.locale-dropdown-toggle')?.setAttribute('aria-expanded', 'false');
                    }
                });

                menu.classList.remove('opacity-0', 'invisible', 'scale-95');
                menu.classList.add('opacity-100', 'visible', 'scale-100');
                toggle.setAttribute('aria-expanded', 'true');
                if (chevron) chevron.classList.add('rotate-180');
            }

            function close() {
                menu.classList.add('opacity-0', 'invisible', 'scale-95');
                menu.classList.remove('opacity-100', 'visible', 'scale-100');
                toggle.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.classList.remove('rotate-180');
            }

            function isOpen() {
                return menu.classList.contains('visible');
            }

            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                isOpen() ? close() : open();
            });

            // Close if click outside
            document.addEventListener('click', function (e) {
                if (isOpen() && !wrapper.contains(e.target)) {
                    close();
                }
            });

            // Close if Escape key pressed
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && isOpen()) {
                    close();
                }
            });
        });
    });
</script>
@endpush
@endonce
