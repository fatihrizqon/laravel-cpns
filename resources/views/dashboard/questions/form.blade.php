@php
$action = empty($model->id) ? route('questions.store') : route('questions.update', $model->id);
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
                <x-input-label for="q_key">Q Key</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="q_key" class="block w-full" type="text" name="q_key" autofocus />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="category_id">Category</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="category_id" name="category_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->code }} - {{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="scored_root_id">Scored Root</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="scored_root_id" name="scored_root_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="">-- None --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->code }} - {{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="stimulus_id">Stimulus</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="stimulus_id" name="stimulus_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="">-- None --</option>
                    @foreach($stimuli as $stimulus)
                        <option value="{{ $stimulus->id }}">{{ $stimulus->s_key }}{{ $stimulus->title ? ' - ' . $stimulus->title : '' }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="body_format">Body Format</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="body_format" name="body_format" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="text">text</option>
                    <option value="html">html</option>
                    <option value="latex">latex</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="body">Body</x-input-label>
            </div>
            <div class="col-span-2">
                <textarea id="body" name="body" rows="4" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"></textarea>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="image">Image</x-input-label>
            </div>
            <div class="col-span-2 space-y-2">
                <input id="image" type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-500 file:me-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 dark:text-neutral-400 cursor-pointer" />
                @if(!empty($model->image))
                    <img src="{{ asset('storage/questions/' . basename($model->image)) }}" alt="Gambar soal" class="max-h-32 rounded border border-gray-200 dark:border-neutral-700" />
                @endif
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="explanation">Explanation</x-input-label>
            </div>
            <div class="col-span-2">
                <textarea id="explanation" name="explanation" rows="3" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"></textarea>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="difficulty">Difficulty</x-input-label>
            </div>
            <div class="col-span-2">
                <x-text-input id="difficulty" class="block w-full" type="text" name="difficulty" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="status">Status</x-input-label>
            </div>
            <div class="col-span-2">
                <select id="status" name="status" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="draft">draft</option>
                    <option value="needs_review">needs_review</option>
                    <option value="published">published</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2">
                <x-input-label for="review_note">Review Note</x-input-label>
            </div>
            <div class="col-span-2">
                <textarea id="review_note" name="review_note" rows="2" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"></textarea>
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
