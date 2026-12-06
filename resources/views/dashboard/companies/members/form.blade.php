@php
$action = empty($model->id) ? route('companies.members.store', $company->id) : route('companies.members.update', [$company->id, $model->id]);
@endphp

<form id="form-element" action="{{ $action }}" method="POST" enctype="multipart/form-data" class="modal-wrapper">
    @csrf
    @if (!empty($model->id))
    @method('PUT')
    @endif
    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
            {{ empty($model->id) ? 'Invite Member' : 'Edit Member Role' }}
        </h1>
    </div>
    <div class="modal-body">
        @if (empty($model->id))
        <!-- Email Input for invite -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="email">User Email</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="email" class="block w-full" type="email" name="email" placeholder="user@example.com" autofocus />
            </div>
        </div>
        @else
        <!-- Member Info View -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="member_info">Member</x-input-label>
            </div>
            <div class="col-span-2 pt-2">
                <span class="text-sm font-semibold text-gray-800 dark:text-neutral-200">
                    {{ $model->name }} ({{ $model->email }})
                </span>
            </div>
        </div>
        @endif

        <!-- Role Select -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="role">Assign Role</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="role" name="role" required class="py-2.5 sm:py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:border-neutral-600 dark:focus:ring-neutral-600">
                    @foreach($roles as $key => $label)
                    <option value="{{ $key }}" {{ $model->roles->first()?->name === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            Cancel
        </button>
        <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
            Submit
        </button>
    </div>
</form>

<script>
    $('#form-element').formAjaxSubmit();
</script>
