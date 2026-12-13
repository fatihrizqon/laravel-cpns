<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6 max-w-5xl">
        <div class="flex items-center justify-between">
            <div class="grid space-y-1">
                <a href="{{ route('questions.index') }}" class="text-xs text-gray-500 hover:underline dark:text-neutral-400">&larr; {{ __('Back to Questions') }}</a>
                <h1 class="page-title">Opsi Jawaban: {{ $question->q_key }}</h1>
                @if($question->body)
                    <p class="page-subtitle line-clamp-2">{{ strip_tags($question->body) }}</p>
                @endif
                @if($question->image)
                    <div class="pt-2">
                        <img src="{{ asset('storage/questions/' . basename($question->image)) }}" alt="Gambar soal" class="max-h-48 rounded-lg border border-gray-200 dark:border-neutral-700" />
                    </div>
                @endif
            </div>
        </div>

        <x-alert-message />

        <form action="{{ route('questions.options.save', $question->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div id="options-container" class="space-y-4">
                @foreach($options as $index => $option)
                    <div class="option-card p-5 bg-white border border-gray-200 rounded-xl shadow-xs dark:bg-neutral-900 dark:border-neutral-700 space-y-4">
                        <input type="hidden" name="options[{{ $index }}][id]" value="{{ $option->id }}">

                        <div class="flex items-center justify-between border-b border-gray-100 dark:border-neutral-800 pb-3">
                            <span class="text-sm font-semibold text-gray-800 dark:text-white">Opsi #<span class="option-number">{{ $index + 1 }}</span></span>
                            <button type="button" onclick="removeOptionCard(this)" class="text-xs text-red-600 hover:underline dark:text-red-400">Hapus Opsi</button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label>Label</x-input-label>
                                <input type="text" name="options[{{ $index }}][label]" value="{{ old("options.$index.label", $option->label) }}" maxlength="2" class="mt-1 py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300" required />
                            </div>
                            <div>
                                <x-input-label>Score</x-input-label>
                                <input type="number" name="options[{{ $index }}][score]" value="{{ old("options.$index.score", $option->score ?? 0) }}" min="0" max="255" class="mt-1 py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300" />
                            </div>
                            <div>
                                <x-input-label>Sort Order</x-input-label>
                                <input type="number" name="options[{{ $index }}][sort_order]" value="{{ old("options.$index.sort_order", $option->sort_order ?? ($index + 1)) }}" min="0" max="255" class="mt-1 py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300" />
                            </div>
                        </div>

                        <div>
                            <x-input-label>Body</x-input-label>
                            <textarea name="options[{{ $index }}][body]" rows="2" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300">{{ old("options.$index.body", $option->body) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label>Image</x-input-label>
                                <input type="hidden" name="options[{{ $index }}][image]" value="{{ old("options.$index.image", $option->image) }}" />
                                <input type="file" name="options[{{ $index }}][image_file]" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 dark:text-neutral-400 cursor-pointer" />
                                @if($option->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/questions/' . basename($option->image)) }}" alt="Gambar opsi {{ $option->label }}" class="max-h-28 rounded border border-gray-200 dark:border-neutral-700" />
                                    </div>
                                @endif
                            </div>
                            <div>
                                <x-input-label>Explanation</x-input-label>
                                <textarea name="options[{{ $index }}][explanation]" rows="2" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300">{{ old("options.$index.explanation", $option->explanation) }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between pt-2">
                <button type="button" onclick="addOptionCard()" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Opsi
                </button>

                <div class="flex items-center gap-x-3">
                    <a href="{{ route('questions.index') }}" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700">
                        Cancel
                    </a>
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700">
                        Save Options
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let optionIndex = {{ count($options) }};

        function addOptionCard() {
            const container = document.getElementById('options-container');
            const idx = optionIndex++;
            const num = container.querySelectorAll('.option-card').length + 1;
            const html = `
                <div class="option-card p-5 bg-white border border-gray-200 rounded-xl shadow-xs dark:bg-neutral-900 dark:border-neutral-700 space-y-4">
                    <input type="hidden" name="options[${idx}][id]" value="">
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-neutral-800 pb-3">
                        <span class="text-sm font-semibold text-gray-800 dark:text-white">Opsi #<span class="option-number">${num}</span></span>
                        <button type="button" onclick="removeOptionCard(this)" class="text-xs text-red-600 hover:underline dark:text-red-400">Hapus Opsi</button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-neutral-300">Label</label>
                            <input type="text" name="options[${idx}][label]" maxlength="2" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300" required />
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-neutral-300">Score</label>
                            <input type="number" name="options[${idx}][score]" value="0" min="0" max="255" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300" />
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-neutral-300">Sort Order</label>
                            <input type="number" name="options[${idx}][sort_order]" value="${num}" min="0" max="255" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300" />
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-sm text-gray-700 dark:text-neutral-300">Body</label>
                        <textarea name="options[${idx}][body]" rows="2" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-neutral-300">Image</label>
                            <input type="hidden" name="options[${idx}][image]" value="" />
                            <input type="file" name="options[${idx}][image_file]" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 dark:text-neutral-400 cursor-pointer" />
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-neutral-300">Explanation</label>
                            <textarea name="options[${idx}][explanation]" rows="2" class="mt-1 py-2 px-3 block w-full border-gray-200 rounded-lg text-sm dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300"></textarea>
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
        }

        function removeOptionCard(btn) {
            const container = document.getElementById('options-container');
            if (container.querySelectorAll('.option-card').length <= 1) return;
            btn.closest('.option-card').remove();
            container.querySelectorAll('.option-number').forEach((el, i) => el.textContent = i + 1);
        }
    </script>
</x-dashboard-layout>
