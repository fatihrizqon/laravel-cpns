@php
$page_title = __('Import Details: :filename', ['filename' => $batch->original_filename ?? $batch->batch_id]);
$page_subtitle = __('Error report for import batch executed on :date', ['date' => optional($batch->created_at)->format('d M Y H:i')]);
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">{{ $page_title }}</h1>
            <p class="page-subtitle">{{ $page_subtitle }}</p>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500 dark:text-neutral-400">{{ __('Total Rows') }}</p>
                <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ number_format($batch->total_rows) }}</p>
            </div>
            <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500 dark:text-neutral-400">{{ __('Successful') }}</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($batch->success_rows) }}</p>
            </div>
            <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500 dark:text-neutral-400">{{ __('Errors / Skipped') }}</p>
                <p class="text-2xl font-bold text-red-600">{{ number_format($batch->error_rows) }}</p>
            </div>
            <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500 dark:text-neutral-400">{{ __('Status') }}</p>
                <p class="text-lg font-bold {{ $batch->status === 'done' ? 'text-green-600' : ($batch->status === 'failed' ? 'text-red-600' : 'text-yellow-500') }} capitalize">{{ $batch->status }}</p>
            </div>
        </div>

        {{-- Error Table --}}
        @if($errors->count())
        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="w-full grid gap-3 align-middle">
                    <h2 class="text-sm font-semibold text-gray-700 dark:text-neutral-300 flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-500"></i>
                        {{ __('Rows that Failed to Import') }}
                    </h2>
                    <div class="border border-gray-200 rounded-lg shadow-xs overflow-x-auto dark:border-neutral-700">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                                <tr>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="40">#</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">{{ __('Error Message') }}</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">{{ __('Row Data (from Excel)') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @foreach($errors as $error)
                                <tr>
                                    <td class="px-4 py-3 text-center text-sm text-gray-500">{{ $errors->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800/30 dark:text-red-400">
                                            <i data-lucide="x-circle" class="w-3 h-3"></i>
                                            {{ $error->error_message }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-500 dark:text-neutral-400 font-mono">
                                        @if($error->row_data)
                                            @foreach($error->row_data as $key => $val)
                                                <span class="text-gray-400">{{ $key }}:</span>
                                                <span class="text-gray-700 dark:text-neutral-300">{{ $val ?? 'null' }}</span>
                                                @if(!$loop->last) &nbsp;|&nbsp; @endif
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="flex justify-end">
                        {{ $errors->links() }}
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-12 text-gray-400">
            @if($batch->status === 'failed')
                <i data-lucide="x-circle" class="w-12 h-12 mx-auto mb-3 text-red-500"></i>
                <p class="text-sm text-red-500">{{ __('Import failed to process.') }}</p>
            @else
                <i data-lucide="check-circle" class="w-12 h-12 mx-auto mb-3 text-green-400"></i>
                <p class="text-sm">{{ __('No errors. All data was successfully imported!') }}</p>
            @endif
        </div>
        @endif

        <div>
            <a href="{{ route('notifications.index') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                {{ __('Back to Notifications') }}
            </a>
        </div>
    </div>
</x-dashboard-layout>
