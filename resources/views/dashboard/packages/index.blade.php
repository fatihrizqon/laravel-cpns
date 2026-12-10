@php
$indexHref = route('packages.index');
$createHref = route('packages.create');
$page_title = 'Paket Soal';
$page_subtitle = 'Susun paket simulasi dari bank soal, lalu publikasikan agar peserta bisa mengerjakannya.';
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">{{ $page_title }}</h1>
            <p class="page-subtitle">{{ $page_subtitle }}</p>
        </div>

        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="w-full grid gap-3 align-middle">
                    <x-alert-message />

                    <div class="grid sm:flex items-center gap-2">
                        <div class="flex gap-2">
                            <a href="{{ $createHref }}" onclick="modalFormAjax(this,event)" class="btn-sm btn-ghost focus:outline-hidden">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Buat Paket
                            </a>
                        </div>

                        <div class="ms-auto flex gap-2">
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
                                        <select id="status" name="filters[status]" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                                            <option value="">Semua</option>
                                            <option value="draft" @selected(request('filters.status')==='draft')>Draft</option>
                                            <option value="published" @selected(request('filters.status')==='published')>Terbit</option>
                                        </select>
                                    </div>
                                </div>
                            </x-modal-filter>

                            <x-search-input :route="$indexHref" />
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg shadow-xs overflow-x-auto dark:border-neutral-700 dark:shadow-gray-900">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                                <tr>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="20">#</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="100">Aksi</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Judul</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Komposisi</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Durasi</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Dikerjakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @forelse($models as $model)
                                @php
                                    $incomplete = $model->sections->contains(fn ($s) => ($filled[$s->id] ?? 0) < $s->target_count);
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">{{ $models->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        <div class="grid lg:flex gap-1">
                                            <a href="{{ route('packages.show', $model->id) }}" class="p-2 inline-flex items-center text-xs dark:text-blue-500 dark:hover:text-blue-400 shrink-0" title="Lihat isi paket">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            @if($model->isDraft())
                                            <a href="{{ route('packages.edit', $model->id) }}" onclick="modalFormAjax(this,event)" class="p-2 inline-flex items-center text-xs dark:text-blue-500 dark:hover:text-blue-400 shrink-0" title="Ubah">
                                                <i data-lucide="settings-2" class="w-4 h-4"></i>
                                            </a>
                                            @endif
                                            <a href="{{ route('packages.destroy', $model->id) }}" onclick="modalConfirm(this,event)" data-title="Hapus paket" data-content="Hapus paket ini beserta daftar soalnya? Soal di bank soal tidak ikut terhapus." data-method="DELETE" class="p-2 inline-flex items-center text-xs text-red-600 dark:text-red-500 dark:hover:text-red-400 shrink-0" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-neutral-200">
                                        <a href="{{ route('packages.show', $model->id) }}" class="font-medium hover:underline">{{ $model->title }}</a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($model->isPublished())
                                            <span class="inline-flex items-center gap-x-1 py-0.5 px-2 rounded-full text-xs font-medium bg-teal-100 text-teal-800 dark:bg-teal-800/30 dark:text-teal-500">Terbit</span>
                                        @elseif($incomplete)
                                            <span class="inline-flex items-center gap-x-1 py-0.5 px-2 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800/30 dark:text-yellow-500">Belum lengkap</span>
                                        @else
                                            <span class="inline-flex items-center gap-x-1 py-0.5 px-2 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-neutral-300">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        @foreach($model->sections as $s)
                                            @php $f = $filled[$s->id] ?? 0; @endphp
                                            <span class="{{ $f < $s->target_count ? 'text-yellow-700 font-semibold dark:text-yellow-500' : '' }}">{{ $s->category->code }} {{ $f }}/{{ $s->target_count }}</span>@if(!$loop->last)<span class="text-gray-400"> · </span>@endif
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">{{ $model->duration_minutes }} menit</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">{{ $model->attempts_count }}x</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-neutral-400">Belum ada paket soal.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div>{{ $models->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
