@php
$user = auth()->user();
$activeCompanyId = session('active_company_id');
$userCompanies = $user ? ($user->hasRole('superadmin') ? \App\Models\Company::where('status', 1)->get() : $user->companies()->where('status', 1)->get()) : collect();
$activeCompany = $userCompanies->firstWhere('id', $activeCompanyId) ?? $userCompanies->first();
$dropdownId = 'company-switcher-' . uniqid();
@endphp

@if($user && $userCompanies->isNotEmpty())
<div id="{{ $dropdownId }}" class="company-switcher-wrapper relative inline-flex">
    <button type="button" 
            class="company-switcher-toggle inline-flex items-center gap-x-2 py-1.5 px-2.5 sm:px-3 text-xs sm:text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-2xs hover:bg-gray-50 focus:outline-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800 transition-colors" 
            aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('Company Switcher') }}">
        <i data-lucide="building-2" class="size-4 text-blue-600 dark:text-blue-400 shrink-0"></i>
        <span class="max-w-[120px] sm:max-w-[180px] md:max-w-[220px] truncate font-semibold">
            {{ $activeCompany ? $activeCompany->name : __('Pilih Perusahaan') }}
        </span>
        <i data-lucide="chevron-down" class="size-3.5 text-gray-400 dark:text-neutral-500 transition-transform duration-200 shrink-0"></i>
    </button>

    <div class="company-switcher-menu absolute left-0 top-full opacity-0 invisible scale-95 transition-all duration-150 min-w-64 z-50 mt-1.5 bg-white shadow-xl rounded-xl p-1.5 border border-gray-200 dark:bg-neutral-900 dark:border-neutral-700" 
         role="menu" aria-orientation="vertical">
        
        <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-neutral-500 border-b border-gray-100 dark:border-neutral-800 mb-1">
            {{ __('Perusahaan Aktif') }}
        </div>

        <div class="max-h-60 overflow-y-auto space-y-0.5">
            @foreach($userCompanies as $comp)
            <form action="{{ route('company.switch') }}" method="POST" class="w-full m-0 p-0">
                @csrf
                <input type="hidden" name="company_id" value="{{ $comp->id }}">
                <button type="submit" 
                        class="w-full flex items-center justify-between px-3 py-2 text-xs sm:text-sm rounded-lg text-left transition-colors {{ $activeCompany && $activeCompany->id === $comp->id ? 'bg-blue-50 text-blue-600 font-semibold dark:bg-blue-900/20 dark:text-blue-400' : 'text-gray-700 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-800' }}">
                    <div class="flex items-center gap-x-2 truncate">
                        <i data-lucide="briefcase" class="size-3.5 shrink-0 opacity-70"></i>
                        <span class="truncate">{{ $comp->name }}</span>
                    </div>
                    @if($activeCompany && $activeCompany->id === $comp->id)
                    <i data-lucide="check" class="size-3.5 text-blue-600 dark:text-blue-400 shrink-0"></i>
                    @endif
                </button>
            </form>
            @endforeach
        </div>

        <div class="mt-1 pt-1 border-t border-gray-100 dark:border-neutral-800">
            <a href="{{ route('companies.index') }}" 
               class="flex items-center gap-x-2 px-3 py-2 text-xs font-medium text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-lg dark:text-neutral-400 dark:hover:text-blue-400 dark:hover:bg-neutral-800 transition">
                <i data-lucide="settings" class="size-3.5"></i>
                {{ __('Kelola Semua Perusahaan') }}
            </a>
        </div>
    </div>
</div>

@once
@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.company-switcher-wrapper').forEach(function (wrapper) {
            const toggle = wrapper.querySelector('.company-switcher-toggle');
            const menu = wrapper.querySelector('.company-switcher-menu');
            const chevron = toggle.querySelector('[data-lucide="chevron-down"]');

            if (!toggle || !menu) return;

            function open() {
                // Close other open menus
                document.querySelectorAll('.company-switcher-menu.visible, .locale-dropdown-menu.visible').forEach(m => {
                    if (m !== menu) {
                        m.classList.add('opacity-0', 'invisible', 'scale-95');
                        m.classList.remove('opacity-100', 'visible', 'scale-100');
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

            // Close click outside
            document.addEventListener('click', function (e) {
                if (isOpen() && !wrapper.contains(e.target)) {
                    close();
                }
            });

            // Close Escape key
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
@endif
