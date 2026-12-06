@props(['stat'])

<div class="flex flex-col bg-white border border-gray-200 rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-800">
    <div class="p-4 md:p-5">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-sm font-medium text-gray-500 dark:text-neutral-400">{{ $stat['label'] }}</h3>
            <i data-lucide="{{ $stat['icon'] }}" class="size-4 text-gray-400 dark:text-neutral-500"></i>
        </div>
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-1">{{ $stat['total'] }}</h2>
        <div class="flex items-center gap-x-2">
            <span class="text-sm text-gray-500 dark:text-neutral-400">vs last month</span>
            <span class="inline-flex items-center gap-x-1 text-sm font-medium {{ $stat['is_up'] ? 'text-green-600 dark:text-green-500' : 'text-red-600 dark:text-red-500' }}">
                @if($stat['is_up'])
                    <i data-lucide="trending-up" class="size-4"></i>
                @else
                    <i data-lucide="trending-down" class="size-4"></i>
                @endif
                {{ $stat['growth'] }}%
            </span>
        </div>
    </div>
</div>
