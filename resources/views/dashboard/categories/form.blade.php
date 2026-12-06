@php
$action = empty($model->id) ? route('categories.store') : route('categories.update', $model->id);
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
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="parent_id">Parent Category</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="parent_id" name="parent_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="">-- None (Root) --</option>
                    @foreach($categories as $category)
                        @if($category->id !== $model->id)
                            <option value="{{ $category->id }}">{{ $category->code }} - {{ $category->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="code">Code</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="code" class="block w-full" type="text" name="code" autofocus />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="number">Number</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="number" class="block w-full" type="text" name="number" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="name">Name</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="name" class="block w-full" type="text" name="name" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="sort_order">Sort Order</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="sort_order" class="block w-full" type="number" name="sort_order" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="is_scored_root">Is Scored Root</x-input-label>
            </div>
            <div class="col-span-2 pt-2">
                <input id="is_scored_root" type="checkbox" name="is_scored_root" value="1" class="shrink-0 border-gray-300 rounded text-blue-600 focus:ring-blue-500 dark:bg-neutral-800 dark:border-neutral-700">
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="passing_grade">Passing Grade</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="passing_grade" class="block w-full" type="number" name="passing_grade" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="points_per_correct">Points Per Correct</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="points_per_correct" class="block w-full" type="number" name="points_per_correct" />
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
