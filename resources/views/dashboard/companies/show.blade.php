@php
$action = route('companies.transfer-ownership', $model->id);
$members = $model->members()->where('users.id', '!=', $model->owner_id)->get();
@endphp

<form id="form-element" action="{{ $action }}" method="POST" class="modal-wrapper">
    @csrf
    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">Transfer Ownership</h1>
    </div>
    <div class="modal-body">
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="current_owner">Current Owner</x-input-label>
            </div>
            <div class="col-span-2 pt-2">
                <span class="text-sm font-medium text-gray-800 dark:text-neutral-200">
                    {{ $model->owner->name ?? '-' }} ({{ $model->owner->email ?? '-' }})
                </span>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="new_owner_id">New Owner</x-input-label>
            </div>
            <div class="col-span-2">
                @if($members->isEmpty())
                <p class="text-xs text-red-500 py-2">
                    {{ __('No other members in this company. Please add members first.') }}
                </p>
                @else
                <select id="new_owner_id" name="new_owner_id" required class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600">
                    <option value="">Select Member</option>
                    @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                    @endforeach
                </select>
                @endif
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            Cancel
        </button>
        <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-hidden focus:bg-red-700 disabled:opacity-50 disabled:pointer-events-none" {{ $members->isEmpty() ? 'disabled' : '' }}>
            Transfer
        </button>
    </div>
</form>

<script>
    $('#form-element').formAjaxSubmit();
</script>
