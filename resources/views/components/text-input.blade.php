@props(['disabled' => false])

<div class="grid">
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:outline-hidden focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:border-blue-500 dark:focus:ring-blue-500']) }}>

    <span class="invalid-feedback text-xs text-red-600 mt-2"></span>
</div>
