@props(['field', 'label', 'options'])
<div class="grid grid-cols-3 items-start gap-4">
    <div class="col-span-1 pt-2">
        <x-input-label for="filter-{{ $field }}" :value="$label" />
    </div>
    <div class="col-span-2">
        <select id="filter-{{ $field }}" name="filters[{{ $field }}]" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600">
            <option value="">Semua</option>
            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected(request("filters.$field") === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
    </div>
</div>
