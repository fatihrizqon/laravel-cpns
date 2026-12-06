@php
$page_title = __('All Notifications');
$page_subtitle = __('System activity history and broadcast alerts.');
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">{{ $page_title }}</h1>
            <p class="page-subtitle">{{ $page_subtitle }}</p>
        </div>

        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="w-full grid gap-3 align-middle">
                    <x-alert-message />

                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                        <ul class="divide-y divide-gray-200 dark:divide-neutral-700">
                            @forelse($notifications as $notif)
                            <li>
                                <a href="{{ isset($notif->data['url']) ? url($notif->data['url']) : '#' }}" class="flex gap-x-4 px-6 py-4 hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors {{ is_null($notif->read_at) ? 'bg-blue-50/50 dark:bg-blue-900/10' : '' }}">
                                    <div class="shrink-0 mt-1">
                                        <span class="size-10 inline-flex justify-center items-center rounded-full bg-{{ $notif->data['icon_color'] ?? 'blue' }}-100 text-{{ $notif->data['icon_color'] ?? 'blue' }}-600 dark:bg-{{ $notif->data['icon_color'] ?? 'blue' }}-900/30 dark:text-{{ $notif->data['icon_color'] ?? 'blue' }}-400">
                                            <i data-lucide="{{ $notif->data['icon'] ?? 'bell' }}" class="size-5"></i>
                                        </span>
                                    </div>
                                    
                                    <div class="flex-grow">
                                        <div class="flex justify-between items-center gap-x-2">
                                            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                                                {{ $notif->data['title'] ?? __('System Alert') }}
                                                @if(is_null($notif->read_at))
                                                <span class="inline-block size-2 rounded-full bg-blue-500 ms-1" title="Unread"></span>
                                                @endif
                                            </h3>
                                            <span class="text-xs text-gray-500 dark:text-neutral-500 whitespace-nowrap">
                                                @date($notif->created_at)
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-neutral-400 mt-1">
                                            {{ $notif->data['message'] ?? __('No additional message details.') }}
                                        </p>
                                    </div>
                                </a>
                            </li>
                            @empty
                            <div class="px-6 py-10 text-center">
                                <i data-lucide="bell-off" class="size-10 text-gray-300 mx-auto mb-3 dark:text-neutral-600"></i>
                                <p class="text-sm text-gray-500 dark:text-neutral-400">{{ __('No notifications at this time.') }}</p>
                            </div>
                            @endforelse
                        </ul>
                    </div>

                    <div class="flex justify-end mt-2">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
