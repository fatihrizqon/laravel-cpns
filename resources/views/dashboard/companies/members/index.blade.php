@php
$indexHref = route('companies.members.index', $company->id);
$createHref = route('companies.members.create', $company->id);
$updateHref = fn ($model) => route('companies.members.edit', [$company->id, $model->id]);
$deleteHref = fn ($model) => route('companies.members.destroy', [$company->id, $model->id]);

$page_title = __('Company Members');
$page_subtitle = __('Manage team members and role access permissions.');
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
            <div class="-m-1.5 overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                <div class="w-full grid gap-3 align-middle">
                    <!-- Alert Message -->
                    <x-alert-message />

                    <!-- Table Actions -->
                    <div class="grid sm:flex items-center gap-2">
                        <div class="flex gap-2">
                            <a href="{{ route('companies.index') }}" class="btn-sm btn-ghost focus:outline-hidden">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                All Companies
                            </a>
                            <a href="{{ $createHref }}" onclick="modalFormAjax(this,event)" class="btn-sm btn-ghost focus:outline-hidden">
                                <i data-lucide="user-plus" class="w-4 h-4"></i>
                                Invite Member
                            </a>
                        </div>

                        <div class="ms-auto flex gap-2">
                            <!-- Search -->
                            <x-search-input :route="$indexHref" />
                        </div>
                    </div>

                    <!-- Table View -->
                    <div class="border border-gray-200 rounded-lg shadow-xs overflow-hidden dark:border-neutral-700 dark:shadow-gray-900">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="20">#</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="100">Action</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Name</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Username</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Email</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Role</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Joined At</th>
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
                                            @if($model->getRoleEnum() !== \App\Enum\RolesEnum::Owner)
                                            <!-- Edit Role -->
                                            <a href="{{ $updateHref($model) }}" onclick="modalFormAjax(this,event)" title="{{ __('Edit Role') }}" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-blue-500 dark:hover:text-blue-400 shrink-0">
                                                <i data-lucide="settings-2" class="w-4 h-4"></i>
                                            </a>

                                            <!-- Remove Member -->
                                            <a href="{{ $deleteHref($model) }}" onclick="modalConfirm(this,event)" data-title="Remove Member" data-content="Are you sure to remove this user from company?" data-method="DELETE" class="p-2 inline-flex items-center gap-x-2 text-xs font-normal text-gray-800 shadow-2xs focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:bg-transparent dark:text-red-500 dark:hover:text-red-400 shrink-0">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                            @else
                                            <span class="text-xs text-gray-400 italic px-2">Owner</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200 font-semibold">
                                        {{ $model->user?->name }}
                                        @if($model->getRoleEnum() === \App\Enum\RolesEnum::Owner)
                                        <span class="ms-1.5 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                                            Owner
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $model->user?->username }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <a href="mailto:{{ $model->user?->email }}" class="text-blue-600 underline decoration-blue-600 hover:opacity-80">
                                            {{ $model->user?->email }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        <span class="inline-flex items-center gap-x-1.5 py-1 px-2.5 rounded-full text-xs font-semibold {{ $model->getRoleEnum()->badgeClass() }}">
                                            {{ $model->getRoleEnum()->label() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-normal text-sm text-gray-800 dark:text-neutral-200">
                                        @date($model->joined_at ?? $model->created_at)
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
