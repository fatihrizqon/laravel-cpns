@php
$indexHref = route('users.index');
$exportHref = route('users.export', request()->except([
    'page',
    'per-page',
]));
$createHref = route('users.create');
$updateHref = fn ($model) => route('users.edit', $model->id);
$lockHref = fn ($model) => route('users.lock', $model->id);
$unlockHref = fn ($model) => route('users.unlock', $model->id);
$deleteHref = fn ($model) => route('users.destroy', $model->id);

$page_title = __('User Management');
$page_subtitle = __('Manage user accounts, permissions, and credential access.');
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <!-- Page Title -->
            <h1 class="page-title">
                {{ $page_title }}
            </h1>

            <!-- Page Subtitle -->
            <p class="page-subtitle">
                {{ $page_subtitle }}
            </p>
        </div>

        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="w-full grid gap-3 align-middle">
                    <!-- Alert Message -->
                    <x-alert-message />

                    <!-- Table Actions -->
                    <div class="grid sm:flex items-center gap-2">
                        <div class="flex gap-2">
                            <a href="{{ $createHref }}" onclick="modalFormAjax(this,event)" class="btn-sm btn-ghost focus:outline-hidden">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Create
                            </a>

                            <div class="hs-dropdown [--strategy:absolute] [--flip:false] hs-dropdown-export-import relative inline-flex">
                                <button id="hs-dropdown-export-import" type="button" class="hs-dropdown-toggle btn-sm btn-ghost focus:outline-hidden" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                    <i data-lucide="arrow-up-down" class="w-4 h-4"></i>
                                    Export/Import
                                </button>

                                <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-100 w-44 hidden z-10 mt-2 bg-white shadow-md rounded-lg p-2 dark:bg-neutral-900 dark:border dark:border-neutral-700 dark:divide-neutral-700" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-export-import">
                                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-xs font-normal text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300 dark:focus:bg-neutral-700" href="{{ $exportHref }}">
                                        <i data-lucide="download" class="w-4 h-4"></i>
                                        Export
                                    </a>
                                    <a href="{{ route('users.import.form') }}" onclick="modalFormAjax(this,event)" class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-xs font-normal text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300 dark:focus:bg-neutral-700">
                                        <i data-lucide="upload" class="w-4 h-4"></i>
                                        Import
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="ms-auto flex gap-2">
                            <!-- Filter -->
                            <button type="button" class="btn-sm btn-ghost focus:outline-hidden" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-filter-modal" data-hs-overlay="#hs-filter-modal">
                                <i data-lucide="filter" class="w-4 h-4"></i>
                                Filter
                            </button>

                            <x-modal-filter :route="$indexHref">
                                <div class="grid grid-cols-3 items-start gap-4">
                                    <div class="col-span-1 pt-2">
                                        <x-input-label for="status" value="Status" />
                                    </div>
                                    <div class="col-span-2">
                                        <select id="status" name="filters[status]" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600">
                                            <option value="">All</option>
                                            <option value="1" {{ request('filters.status')==='1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ request('filters.status')==='0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </x-modal-filter>


                            <!-- Search -->
                            <x-search-input :route="$indexHref" />
                        </div>
                    </div>

                    <!-- Table View -->
                    <div class="border border-gray-200 rounded-lg shadow-xs overflow-x-auto dark:border-neutral-700 dark:shadow-gray-900">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="20">#</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="100">Action</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Name</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Username</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Email</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Registered</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @forelse($models as $model)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">{{ $models->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <div class="grid lg:flex gap-1">
                                            @if($model->id !== 1)
                                            <a href="{{ $updateHref($model) }}" onclick="modalFormAjax(this,event)" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-blue-500 dark:hover:text-blue-400 shrink-0">
                                                <i data-lucide="settings-2" class="w-4 h-4"></i>
                                            </a>
                                            @if($model->status === 1)
                                            <a href="{{ $lockHref($model) }}" onclick="modalConfirm(this,event)" data-title="Lock" data-content="Are you sure to disable this record?" data-method="PUT" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-amber-500 dark:hover:text-amber-400 shrink-0">
                                                <i data-lucide="lock" class="w-4 h-4"></i>
                                            </a>
                                            @else
                                            <a href="{{ $unlockHref($model) }}" onclick="modalConfirm(this,event)" data-title="Unlock" data-content="Are you sure to enable this record?" data-method="PUT" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-amber-500 dark:hover:text-amber-400 shrink-0">
                                                <i data-lucide="lock-open" class="w-4 h-4"></i>
                                            </a>
                                            @endif
                                            <a href="{{ $deleteHref($model) }}" onclick="modalConfirm(this,event)" data-title="Delete Confirmation" data-content="Are you sure to delete this record?" data-method="DELETE" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-red-500 dark:hover:text-red-400 shrink-0">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">{{ $model->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">{{ $model->username }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <a href="mailto:{{ $model->email }}" class="text-blue-600 underline decoration-blue-600 hover:opacity-80 focus:outline-hidden focus:opacity-80">{{ $model->email }}</a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        @if($model->status === 1)
                                        <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-500">
                                            <span class="animate-ping size-1.5 inline-block rounded-full bg-green-800 dark:bg-green-500"></span>
                                            Active
                                        </span>
                                        @else
                                        <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800/30 dark:text-red-500">
                                            <span class="animate-ping size-1.5 inline-block rounded-full bg-red-800 dark:bg-red-500"></span>
                                            Inactive
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">@date($model->created_at)</td>
                                    @empty
                                    <td colspan="999" class="text-center font-normal text-sm py-4 text-gray-500 dark:text-neutral-400">{{ __('No records found.') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Control -->
                    <div class="flex justify-between items-center">
                        <div class="flex space-x-2 items-center">
                            <span class="text-sm font-normal w-full">
                                @if ($models->count())
                                Showing {{ $models->firstItem() }} to {{ $models->lastItem() }} of {{ $models->total() }} item(s).
                                @else
                                No record found.
                                @endif
                            </span>
                            <form action="{{ $indexHref }}" method="GET">
                                <select name="per-page" class="py-2 px-2 pe-8 border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" onchange="this.form.submit()">
                                    @php
                                    $options = [10, 25, 50, 100];
                                    $selected = request('per-page');
                                    @endphp
                                    <option disabled {{ $selected ? '' : 'selected' }}>Page Size</option>
                                    @foreach ($options as $option)
                                    <option value="{{ $option }}" {{ $selected==$option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                        {{ $models->links() }}
                    </div>
                </div>
            </div>
        </div>
</x-dashboard-layout>
