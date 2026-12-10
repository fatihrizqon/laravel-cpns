@php
$action = empty($model->id) ? route('packages.store') : route('packages.update', $model->id);
$selectCls = 'py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400';
$duration = $model->duration_minutes ?? $defaults['duration_minutes'];
$shuffleQ = $model->exists ? $model->shuffle_questions : $defaults['shuffle_questions'];
$shuffleO = $model->exists ? $model->shuffle_options : $defaults['shuffle_options'];
@endphp

<form id="form-element" action="{{ $action }}" method="POST" class="modal-wrapper">
    @csrf
    @if (!empty($model->id))
    @method('PUT')
    @endif
    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
            {{ $model->exists ? 'Ubah Paket Soal' : 'Buat Paket Soal' }}
        </h1>
    </div>
    <div class="modal-body">
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label for="title">Judul</x-input-label></div>
            <div class="col-span-2">
                <x-text-input id="title" class="block w-full" type="text" name="title" autofocus />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label for="description">Deskripsi</x-input-label></div>
            <div class="col-span-2">
                <textarea id="description" name="description" rows="2" class="{{ $selectCls }}"></textarea>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label for="duration_minutes">Durasi (menit)</x-input-label></div>
            <div class="col-span-2">
                <x-text-input id="duration_minutes" class="block w-full" type="number" name="duration_minutes" min="1" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label>Jumlah Soal</x-input-label></div>
            <div class="col-span-2 grid grid-cols-3 gap-3">
                @foreach($roots as $root)
                <div>
                    <label for="target_{{ $root->id }}" class="block text-xs text-gray-500 mb-1 dark:text-neutral-400">{{ $root->code }}</label>
                    <input id="target_{{ $root->id }}" type="number" min="0" name="targets[{{ $root->id }}]"
                           value="{{ $targets[$root->id] ?? 0 }}" class="{{ $selectCls }}">
                </div>
                @endforeach
                <p class="col-span-3 text-xs text-gray-500 dark:text-neutral-400">
                    Soal diambil otomatis dari bank soal (yang paling jarang dipakai paket lain lebih diprioritaskan).
                </p>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label>Pengacakan</x-input-label></div>
            <div class="col-span-2 pt-2 space-y-2 text-sm text-gray-800 dark:text-neutral-300">
                <label class="flex items-center gap-2">
                    <input type="hidden" name="shuffle_questions" value="0">
                    <input type="checkbox" name="shuffle_questions" value="1" @checked($shuffleQ) class="shrink-0 border-gray-300 rounded text-blue-600 focus:ring-blue-500 dark:bg-neutral-800 dark:border-neutral-700">
                    Acak urutan soal dalam tiap bagian
                </label>
                <label class="flex items-center gap-2">
                    <input type="hidden" name="shuffle_options" value="0">
                    <input type="checkbox" name="shuffle_options" value="1" @checked($shuffleO) class="shrink-0 border-gray-300 rounded text-blue-600 focus:ring-blue-500 dark:bg-neutral-800 dark:border-neutral-700">
                    Acak urutan opsi jawaban
                </label>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700" onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            Batal
        </button>
        <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
            {{ $model->exists ? 'Simpan' : 'Buat & Isi Otomatis' }}
        </button>
    </div>
</form>

<script>
    jsonScriptToFormFields('#form-element', @json(['title' => $model->title, 'description' => $model->description, 'duration_minutes' => $duration]));
    $('#form-element').formAjaxSubmit();
</script>
