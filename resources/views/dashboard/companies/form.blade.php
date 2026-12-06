@php
$action = empty($model->id) ? route('companies.store') : route('companies.update', $model->id);
@endphp

<form id="form-element" action="{{ $action }}" method="POST" enctype="multipart/form-data" class="modal-wrapper">
    @csrf
    @if (!empty($model->id))
    @method('PUT')
    @endif
    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">Form</h1>
    </div>
    <div class="modal-body">
        <!-- Name -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="name">Company Name</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="name" class="block w-full" type="text" name="name" autofocus autocomplete="organization" />
            </div>
        </div>

        <!-- Legal Name -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="legal_name">Legal Name</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="legal_name" class="block w-full" type="text" name="legal_name" />
            </div>
        </div>

        <!-- Tax ID -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="tax_id">Tax ID (NPWP)</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="tax_id" class="block w-full" type="text" name="tax_id" />
            </div>
        </div>

        <!-- Currency -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="currency">Currency</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="currency" class="block w-full" type="text" name="currency" value="IDR" />
            </div>
        </div>

        <!-- Industry -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="industry">Industry</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="industry" class="block w-full" type="text" name="industry" />
            </div>
        </div>

        <!-- Address -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="address">Address</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="address" class="block w-full" type="text" name="address" />
            </div>
        </div>

        <!-- Phone -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="phone">Phone</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="phone" class="block w-full" type="text" name="phone" />
            </div>
        </div>

        <!-- Email -->
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="email">Email</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="email" class="block w-full" type="email" name="email" />
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            Cancel
        </button>
        <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
            Save
        </button>
    </div>
</form>

<script>
    jsonScriptToFormFields('#form-element', @json($model));
    $('#form-element').formAjaxSubmit();
</script>
