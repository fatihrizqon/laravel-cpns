<form id="form-import" action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data" class="modal-wrapper">
    @csrf
    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">{{ __('Import Users') }}</h1>
    </div>
    <div class="modal-body space-y-4">
        {{-- Import Guidelines --}}
        <div class="flex gap-3 p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
            <i data-lucide="info" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i>
            <div class="text-xs text-blue-700 dark:text-blue-400 space-y-1">
                <p class="font-semibold">{{ __('Import Guidelines:') }}</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <li>{{ __('Files must be in .xlsx or .csv format') }}</li>
                    <li>{{ __('Required columns: Username, Name, Email') }}</li>
                    <li>{{ __('Use the Export file as a template') }}</li>
                    <li>{{ __('Passwords are automatically generated. Users can use Forgot Password to log in') }}</li>
                    <li>{{ __('Existing records (matched by email/username) will be skipped') }}</li>
                </ul>
            </div>
        </div>

        {{-- File Input --}}
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="import_file">{{ __('Excel / CSV File') }}</x-input-label>
            </div>
            <div class="col-span-2">
                <input
                    id="import_file"
                    name="import_file"
                    type="file"
                    accept=".xlsx,.xls,.csv"
                    required
                    class="block w-full text-sm text-gray-500
                        file:me-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                        file:text-sm file:font-semibold file:bg-blue-600 file:text-white
                        hover:file:bg-blue-700 focus:outline-none dark:text-neutral-400
                        file:cursor-pointer cursor-pointer"
                />
                <p class="mt-1.5 text-xs text-gray-500 dark:text-neutral-400">
                    {{ __('Need a template?') }}
                    <a href="{{ route('users.export') }}" class="text-blue-600 underline hover:opacity-80">{{ __('Download template here') }}</a>.
                </p>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            {{ __('Cancel') }}
        </button>
        <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
            {{ __('Upload & Import') }}
        </button>
    </div>
</form>

<script>
    lucide.createIcons();
</script>
