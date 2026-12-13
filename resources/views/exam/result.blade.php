<x-dashboard-layout>
    <div class="grid gap-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="grid space-y-2">
                <a href="{{ route('exam.index') }}" class="text-xs text-gray-500 hover:underline dark:text-neutral-400">&larr; Daftar ujian</a>
                <h1 class="page-title">Hasil: {{ $attempt->package->title }}</h1>
                <p class="page-subtitle">
                    Selesai {{ $attempt->finished_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}
                    @if($attempt->status === 'expired') · waktu habis @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('exam.download.pdf', array_filter(['attempt' => $attempt, 'section' => $sectionFilter])) }}" target="_blank" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    Download PDF
                </a>
                <a href="{{ route('exam.download', array_filter(['attempt' => $attempt, 'section' => $sectionFilter])) }}" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download Excel
                </a>
            </div>
        </div>

        <div class="rounded-xl border p-6 {{ $attempt->is_passed ? 'border-teal-200 bg-teal-50 dark:bg-teal-800/10 dark:border-teal-900' : 'border-red-200 bg-red-50 dark:bg-red-800/10 dark:border-red-900' }}">
            <p class="text-sm text-gray-600 dark:text-neutral-300">Total skor</p>
            <p class="text-4xl font-bold">{{ $attempt->score_total }}<span class="text-lg font-normal text-gray-500"> / {{ $attempt->max_score }}</span></p>
            <p class="mt-1 font-medium {{ $attempt->is_passed ? 'text-teal-700 dark:text-teal-400' : 'text-red-700 dark:text-red-400' }}">
                {{ $attempt->is_passed ? 'Memenuhi passing grade semua subtes' : 'Belum memenuhi passing grade' }}
            </p>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            @foreach($attempt->scores as $s)
            @php $isActive = $sectionFilter === $s->category->code; @endphp
            <a href="{{ route('exam.result', [$attempt, 'section' => $s->category->code]) }}"
               class="block border rounded-xl p-4 bg-white dark:bg-neutral-800 transition {{ $isActive ? 'border-blue-600 ring-2 ring-blue-500/30 dark:border-blue-500' : 'border-gray-200 hover:border-blue-400 dark:border-neutral-700' }}">
                <p class="text-sm text-gray-500 dark:text-neutral-400">{{ $s->category->code }} · {{ $s->category->name }}</p>
                <p class="text-2xl font-semibold">{{ $s->score }}<span class="text-sm font-normal text-gray-500"> / {{ $s->max_score }}</span></p>
                <p class="text-xs {{ $s->passed ? 'text-teal-600' : 'text-red-600' }}">
                    @if($s->passing_grade !== null) Passing grade {{ $s->passing_grade }} — @endif{{ $s->passed ? 'lulus' : 'belum lulus' }}
                </p>
            </a>
            @endforeach
        </div>

        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-lg">
                Pembahasan @if($sectionFilter) ({{ $sectionFilter }}) @endif
            </h2>
            @if($sectionFilter)
                <a href="{{ route('exam.result', $attempt) }}" class="py-1.5 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-300">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    Reset Filter
                </a>
            @endif
        </div>
        <div class="grid gap-4">
            @foreach($answers as $a)
            @php
                $q = $a->question;
                $byId = $q->options->keyBy('id');
            @endphp
            <article class="border border-gray-200 rounded-xl p-5 bg-white dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                    <span class="font-semibold">{{ $a->scoredRoot?->code }}</span> · Soal {{ $a->position }}
                    <span class="ms-auto font-semibold {{ ($a->score_obtained ?? 0) > 0 ? 'text-teal-600' : 'text-red-600' }}">+{{ $a->score_obtained ?? 0 }}</span>
                </div>
                @if($q->stimulus)<div class="mb-3 p-3 rounded bg-gray-50 text-sm dark:bg-neutral-900">{!! $q->stimulus->body_format === 'html' ? $q->stimulus->body : nl2br(e($q->stimulus->body)) !!}</div>@endif
                <div class="mb-3">{!! $q->body_format === 'html' ? $q->body : nl2br(e($q->body)) !!}</div>
                @if($q->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/questions/' . basename($q->image)) }}" alt="Gambar soal" class="max-h-64 rounded-lg border border-gray-200 dark:border-neutral-700" />
                    </div>
                @endif
                <ul class="grid gap-2 text-sm">
                    @foreach(($a->option_order ?? []) as $i => $oid)
                    @php $o = $byId[$oid] ?? null; @endphp
                    @continue(!$o)
                    @php $chosen = $a->option_id === $o->id; @endphp
                    <li class="p-3 rounded-lg border {{ $chosen ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-neutral-700' }}">
                        <div class="flex gap-2">
                            <span class="font-semibold">{{ chr(65 + $i) }}.</span>
                            <span class="grow">{{ $o->body }}</span>
                            <span class="text-xs text-gray-500">skor {{ $o->score }}@if($chosen) · pilihanmu @endif</span>
                        </div>
                        @if($o->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/questions/' . basename($o->image)) }}" alt="Gambar opsi {{ $o->label }}" class="max-h-32 rounded border border-gray-200 dark:border-neutral-700" />
                            </div>
                        @endif
                        @if($o->explanation)<p class="mt-1 text-xs text-gray-500 dark:text-neutral-400">{{ $o->explanation }}</p>@endif
                    </li>
                    @endforeach
                </ul>
                @if(!$a->option_id)<p class="mt-2 text-xs text-yellow-600">Tidak dijawab.</p>@endif
                @if($q->explanation)<p class="mt-3 text-sm text-gray-700 dark:text-neutral-300"><strong>Pembahasan:</strong> {{ $q->explanation }}</p>@endif
            </article>
            @endforeach
        </div>
    </div>
</x-dashboard-layout>
