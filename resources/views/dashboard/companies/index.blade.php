@php
$indexHref = route('companies.index');
$createHref = route('companies.create');
$updateHref = fn ($model) => route('companies.edit', $model->id);
$transferHref = fn ($model) => route('companies.show', $model->id);
$deleteHref = fn ($model) => route('companies.destroy', $model->id);
$activeCompanyId = session('active_company_id');

$page_title = __('Company Management');
$page_subtitle = __('Manage registered companies, tax legalities, and ownership transfers.');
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
                        </div>

                        <div class="ms-auto flex gap-2">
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
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Company Name</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Legal Name</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Tax ID (NPWP)</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Currency</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Owner</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Active Tenant</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @forelse($models as $model)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $models->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <div class="grid lg:flex gap-1">
                                            <!-- Edit Detail -->
                                            <a href="{{ $updateHref($model) }}" onclick="modalFormAjax(this,event)" title="{{ __('Edit Detail') }}" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-blue-500 dark:hover:text-blue-400 shrink-0">
                                                <i data-lucide="settings-2" class="w-4 h-4"></i>
                                            </a>

                                            <!-- Members Management -->
                                            <a href="{{ route('companies.members.index', $model->id) }}" title="{{ __('Kelola Anggota') }}" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-purple-500 dark:hover:text-purple-400 shrink-0">
                                                <i data-lucide="users" class="w-4 h-4"></i>
                                            </a>

                                            <!-- Transfer Ownership (Owner / Superadmin only) -->
                                            @if(auth()->user()->id === $model->owner_id || auth()->user()->hasRole('superadmin'))
                                            <a href="{{ $transferHref($model) }}" onclick="modalFormAjax(this,event)" title="{{ __('Transfer Ownership') }}" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-amber-500 dark:hover:text-amber-400 shrink-0">
                                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                            </a>
                                            @endif

                                            <!-- Delete (Superadmin only) -->
                                            @if(auth()->user()->hasRole('superadmin'))
                                            <a href="{{ $deleteHref($model) }}" onclick="modalConfirm(this,event)" data-title="Delete Company" data-content="Are you sure to delete this company?" data-method="DELETE" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-red-500 dark:hover:text-red-400 shrink-0">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200 font-semibold">
                                        {{ $model->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $model->legal_name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $model->tax_id ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 dark:bg-neutral-800 dark:text-neutral-300">
                                            {{ $model->currency }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <span class="font-medium">{{ $model->owner->name ?? '-' }}</span>
                                        <div class="text-xs text-gray-400">{{ $model->owner->email ?? '' }}</div>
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
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        @if($activeCompanyId === $model->id)
                                        <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-400">
                                            <i data-lucide="check" class="size-3.5"></i>
                                            In Use
                                        </span>
                                        @else
                                        <form action="{{ route('company.switch') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="company_id" value="{{ $model->id }}">
                                            <button type="submit" class="btn-sm btn-ghost text-blue-600 hover:text-blue-700 dark:text-blue-400">
                                                Switch Here
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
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
    </div>
</x-dashboard-layout>
