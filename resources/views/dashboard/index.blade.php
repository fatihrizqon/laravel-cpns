<x-dashboard-layout>
    <!-- Greeting Section -->
    @php
        $hour = now()->hour;

        $greeting = match (true) {
            $hour >= 5 && $hour < 12 => __('Good morning'),
            $hour >= 12 && $hour < 18 => __('Good afternoon'),
            default => __('Good evening'),
        };
    @endphp

    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            {{ $greeting }}, {{ Auth::user()->name ?? 'Admin' }}.
        </h1>

        <p class="text-sm text-gray-500 dark:text-neutral-400">
            {{ __('Here is the latest overview of your CPNS question bank statistics.') }}
        </p>
    </div>


    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach($stats as $stat)
            <x-dashboard-card :stat="$stat" />
        @endforeach
    </div>

    <!-- Chart Panel -->
    <div class="bg-white border border-gray-200 rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-800">
        <!-- Header -->
        <div class="px-4 py-3 sm:px-6 flex justify-between items-center border-b border-gray-200 dark:border-neutral-800">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white">{{ __('Questions Added') }} ({{ \Carbon\Carbon::now()->year }})</h2>
            <div class="flex items-center gap-x-3">
                <button type="button" class="inline-flex items-center gap-x-2 py-1.5 px-3 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-[#1a1a1a] dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800">
                    This Year
                    <i data-lucide="chevron-down" class="size-4"></i>
                </button>
            </div>
        </div>
        
        <!-- Body Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:border-neutral-800 dark:divide-neutral-800">
            <!-- Chart Area -->
            <div class="lg:col-span-2 p-4 sm:p-6">
                <div id="hs-users-chart" class="h-64 sm:h-[300px] w-full flex items-end justify-between px-2 pb-6 relative">
                    <!-- Y Axis labels placeholder -->
                    <div class="absolute left-0 top-0 h-full flex flex-col justify-between text-xs text-gray-500 dark:text-neutral-500 pb-10">
                        <span>{{ $chartData['max'] }}</span>
                        <span>{{ round($chartData['max'] * 0.75) }}</span>
                        <span>{{ round($chartData['max'] * 0.5) }}</span>
                        <span>{{ round($chartData['max'] * 0.25) }}</span>
                        <span>0</span>
                    </div>
                    
                    <!-- Horizontal Lines -->
                    <div class="absolute left-8 right-0 top-0 h-full flex flex-col justify-between pb-10 z-0">
                        <div class="border-t border-gray-100 dark:border-neutral-800 w-full h-0"></div>
                        <div class="border-t border-gray-100 dark:border-neutral-800 w-full h-0"></div>
                        <div class="border-t border-gray-100 dark:border-neutral-800 w-full h-0"></div>
                        <div class="border-t border-gray-100 dark:border-neutral-800 w-full h-0"></div>
                        <div class="border-t border-gray-100 dark:border-neutral-800 w-full h-0"></div>
                    </div>
                    
                    <div class="w-full h-full flex items-end justify-between pl-10 z-10 pb-8 relative">
                        @foreach($chartData['data'] as $index => $count)
                            @php
                                $percentage = $chartData['max'] > 0 ? ($count / $chartData['max']) * 100 : 0;
                            @endphp
                            <!-- Bar -->
                            <div class="flex flex-col items-center gap-2 group w-full relative">
                                <div class="flex items-end gap-1 h-[200px] w-full justify-center">
                                    <div class="w-3 sm:w-5 md:w-8 bg-blue-600 rounded-t-sm transition-all duration-300 hover:bg-blue-500" style="height: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-neutral-500 absolute -bottom-6">{{ $chartData['labels'][$index] }}</span>
                                <!-- Tooltip on hover -->
                                <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-800 text-white text-xs rounded py-1 px-2 pointer-events-none whitespace-nowrap z-20">
                                    {{ $count }} Questions
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Legend -->
                <div class="flex justify-center items-center gap-x-6 mt-4">
                    <span class="inline-flex items-center gap-x-1.5 text-xs text-gray-600 dark:text-neutral-400">
                        <span class="size-2.5 inline-block bg-blue-600 rounded-sm"></span>
                        {{ __('New Questions') }}
                    </span>
                </div>
            </div>

            <!-- Insights / Right Sidebar -->
            <div class="lg:col-span-1 p-4 sm:p-6 flex flex-col">
                <!-- Tabs -->
                <nav class="flex space-x-6 mb-6 border-b border-gray-200 dark:border-neutral-800" aria-label="Tabs">
                    <button type="button" class="py-2.5 px-1 text-sm font-medium border-b-2 border-gray-800 text-gray-800 dark:border-neutral-200 dark:text-neutral-200">
                        Registrations
                    </button>
                    <button type="button" class="py-2.5 px-1 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 dark:text-neutral-500 dark:hover:text-neutral-400">
                        Activity
                    </button>
                </nav>

                <!-- Total -->
                <div class="mb-5">
                    <h2 class="text-3xl font-semibold text-gray-800 dark:text-white">{{ $chartData['total'] }}</h2>
                </div>

                <!-- Progress Bar -->
                <div class="mb-2">
                    <div class="flex w-full h-1.5 bg-gray-200 rounded-full overflow-hidden dark:bg-neutral-700">
                        <div class="flex flex-col justify-center overflow-hidden bg-blue-600" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500 dark:text-neutral-400 mb-6">
                    <span>0</span>
                    <span>{{ $chartData['total'] }}</span>
                </div>

                <!-- Description -->
                <p class="text-sm text-gray-600 dark:text-neutral-400 mb-6 leading-relaxed">
                    {{ __('A yearly breakdown of total questions added to the question bank.') }}
                </p>

                <!-- Action Links -->
                <div class="mt-auto flex flex-col gap-y-2">
                    <a href="{{ route('categories.index') }}" class="flex items-center justify-between py-2 px-3 bg-gray-50 hover:bg-gray-100 rounded-lg dark:bg-neutral-800 dark:hover:bg-neutral-700 transition">
                        <div class="flex items-center gap-x-3">
                            <span class="inline-flex justify-center items-center size-6 rounded-md bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700">
                                <i data-lucide="folder-tree" class="size-3.5 text-blue-600"></i>
                            </span>
                            <span class="text-sm font-medium text-gray-800 dark:text-neutral-200">{{ __('Manage categories') }}</span>
                        </div>
                        <i data-lucide="chevron-right" class="size-4 text-gray-500"></i>
                    </a>

                    <a href="{{ route('stimuli.index') }}" class="flex items-center justify-between py-2 px-3 bg-gray-50 hover:bg-gray-100 rounded-lg dark:bg-neutral-800 dark:hover:bg-neutral-700 transition">
                        <div class="flex items-center gap-x-3">
                            <span class="inline-flex justify-center items-center size-6 rounded-md bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700">
                                <i data-lucide="book-open" class="size-3.5 text-blue-600"></i>
                            </span>
                            <span class="text-sm font-medium text-gray-800 dark:text-neutral-200">{{ __('Manage stimuli') }}</span>
                        </div>
                        <i data-lucide="chevron-right" class="size-4 text-gray-500"></i>
                    </a>

                    <a href="{{ route('questions.index') }}" class="flex items-center justify-between py-2 px-3 bg-gray-50 hover:bg-gray-100 rounded-lg dark:bg-neutral-800 dark:hover:bg-neutral-700 transition">
                        <div class="flex items-center gap-x-3">
                            <span class="inline-flex justify-center items-center size-6 rounded-md bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700">
                                <i data-lucide="help-circle" class="size-3.5 text-blue-600"></i>
                            </span>
                            <span class="text-sm font-medium text-gray-800 dark:text-neutral-200">{{ __('Manage questions') }}</span>
                        </div>
                        <i data-lucide="chevron-right" class="size-4 text-gray-500"></i>
                    </a>

                    <a href="{{ route('question-options.index') }}" class="flex items-center justify-between py-2 px-3 bg-gray-50 hover:bg-gray-100 rounded-lg dark:bg-neutral-800 dark:hover:bg-neutral-700 transition">
                        <div class="flex items-center gap-x-3">
                            <span class="inline-flex justify-center items-center size-6 rounded-md bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700">
                                <i data-lucide="list-checks" class="size-3.5 text-blue-600"></i>
                            </span>
                            <span class="text-sm font-medium text-gray-800 dark:text-neutral-200">{{ __('Manage question options') }}</span>
                        </div>
                        <i data-lucide="chevron-right" class="size-4 text-gray-500"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
