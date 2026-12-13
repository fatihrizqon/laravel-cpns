<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6 max-w-5xl">
        <div class="flex items-center justify-between">
            <div class="grid space-y-1">
                <a href="{{ route('questions.index') }}" class="text-xs text-gray-500 hover:underline dark:text-neutral-400">&larr; {{ __('Back to Questions') }}</a>
                <h1 class="page-title">Preview Import Soal</h1>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 bg-white border border-gray-200 rounded-xl dark:bg-neutral-900 dark:border-neutral-700">
                <p class="text-xs text-gray-500 dark:text-neutral-400">Siap Diimport (Baru)</p>
                <p class="text-2xl font-semibold text-emerald-600">{{ count($preview['valid']) }}</p>
            </div>
            <div class="p-4 bg-white border border-gray-200 rounded-xl dark:bg-neutral-900 dark:border-neutral-700">
                <p class="text-xs text-gray-500 dark:text-neutral-400">Dilewati (Duplikat)</p>
                <p class="text-2xl font-semibold text-amber-600">{{ count($preview['skipped']) }}</p>
            </div>
            <div class="p-4 bg-white border border-gray-200 rounded-xl dark:bg-neutral-900 dark:border-neutral-700">
                <p class="text-xs text-gray-500 dark:text-neutral-400">Error Validasi</p>
                <p class="text-2xl font-semibold text-red-600">{{ count($preview['errors']) }}</p>
            </div>
        </div>

        @if(!empty($preview['errors']))
            <div class="p-4 bg-red-50 border border-red-200 rounded-xl dark:bg-red-900/20 dark:border-red-800 space-y-2">
                <h2 class="text-sm font-semibold text-red-700 dark:text-red-400">Daftar Error</h2>
                <ul class="text-xs text-red-700 dark:text-red-300 list-disc list-inside space-y-1">
                    @foreach($preview['errors'] as $err)
                        <li>Baris {{ $err['row'] }} [{{ $err['column'] }}]: {{ $err['message'] }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($preview['skipped']))
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl dark:bg-amber-900/20 dark:border-amber-800 space-y-2">
                <h2 class="text-sm font-semibold text-amber-700 dark:text-amber-400">Baris Dilewati</h2>
                <ul class="text-xs text-amber-700 dark:text-amber-300 list-disc list-inside space-y-1">
                    @foreach($preview['skipped'] as $skip)
                        <li>Baris {{ $skip['row'] }} ({{ $skip['question_code'] }}): {{ $skip['reason'] }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex items-center justify-end gap-x-3">
            <a href="{{ route('questions.index') }}" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white">
                Batal
            </a>
            @if(!empty($preview['valid']))
                <form action="{{ route('questions.import.confirm') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $preview['token'] }}">
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Konfirmasi Import ({{ count($preview['valid']) }} Soal)
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-dashboard-layout>
