@php
$isDraft = $package->isDraft();
$btn = 'btn-sm btn-ghost focus:outline-hidden';
$page_title = $package->title;
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="flex flex-wrap items-start gap-3">
            <div class="grid space-y-2">
                <a href="{{ route('packages.index') }}" class="text-xs text-gray-500 hover:underline dark:text-neutral-400">&larr; Semua paket</a>
                <h1 class="page-title">{{ $page_title }}</h1>
                <p class="page-subtitle">
                    {{ $package->duration_minutes }} menit
                    · {{ $package->shuffle_questions ? 'soal diacak' : 'soal berurutan' }}
                    · {{ $package->shuffle_options ? 'opsi diacak' : 'opsi berurutan' }}
                    @if($package->description) · {{ $package->description }} @endif
                </p>
            </div>

            <div class="ms-auto flex flex-wrap gap-2">
                @if($isDraft)
                    <a href="{{ route('packages.edit', $package->id) }}" onclick="modalFormAjax(this,event)" class="{{ $btn }}">
                        <i data-lucide="settings-2" class="w-4 h-4"></i> Ubah
                    </a>
                    <a href="{{ route('packages.fill', $package->id) }}" onclick="modalConfirm(this,event)" data-title="Isi kekurangan soal" data-content="Ambil soal dari bank soal untuk bagian yang masih kurang?" data-method="POST" class="{{ $btn }}">
                        <i data-lucide="wand-sparkles" class="w-4 h-4"></i> Isi kekurangan
                    </a>
                    @if(!$issues)
                    <a href="{{ route('packages.publish', $package->id) }}" onclick="modalConfirm(this,event)" data-title="Publikasikan paket" data-content="Setelah dipublikasikan, isi paket tidak bisa diubah dan peserta bisa mulai mengerjakan." data-method="POST" class="py-2 px-3 inline-flex items-center gap-x-2 text-xs font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        <i data-lucide="send" class="w-4 h-4"></i> Publikasikan
                    </a>
                    @endif
                @else
                    <a href="{{ route('packages.unpublish', $package->id) }}" onclick="modalConfirm(this,event)" data-title="Kembalikan ke draft" data-content="Paket tidak akan tampil di daftar ujian peserta. Hanya bisa jika belum pernah dikerjakan." data-method="POST" class="{{ $btn }}">
                        <i data-lucide="undo-2" class="w-4 h-4"></i> Kembalikan ke draft
                    </a>
                @endif
            </div>
        </div>

        <x-alert-message />

        @if($isDraft && $issues)
        <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800 dark:border-yellow-900 dark:bg-yellow-800/10 dark:text-yellow-500">
            <strong>Belum bisa dipublikasikan.</strong> Soal masih kurang: {{ implode(', ', $issues) }}.
            Tambahkan soal (status <em>published</em>, minimal 2 opsi) ke bank soal, lalu klik <em>Isi kekurangan</em>.
        </div>
        @endif

        @foreach($stats as $row)
        @php
            $section = $row['section'];
            $ok = $row['missing'] === 0;
        @endphp
        <section class="border border-gray-200 rounded-lg dark:border-neutral-700">
            <header class="flex flex-wrap items-center gap-3 px-5 py-4 border-b border-gray-200 dark:border-neutral-700">
                <div>
                    <h2 class="font-semibold text-gray-800 dark:text-white">{{ $section->category->code }} · {{ $section->category->name }}</h2>
                    <p class="text-xs text-gray-500 dark:text-neutral-400">
                        Bank soal tersedia: {{ $row['available'] }} soal belum terpakai di paket ini
                    </p>
                </div>
                <span class="ms-auto inline-flex items-center py-1 px-2.5 rounded-full text-xs font-medium {{ $ok ? 'bg-teal-100 text-teal-800 dark:bg-teal-800/30 dark:text-teal-500' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800/30 dark:text-yellow-500' }}">
                    {{ $row['filled'] }}/{{ $row['target'] }} soal
                </span>
                @if($isDraft)
                <a href="{{ route('packages.sections.regenerate', [$package->id, $section->id]) }}" onclick="modalConfirm(this,event)" data-title="Acak ulang bagian {{ $section->category->code }}" data-content="Semua soal di bagian ini diganti dengan pilihan acak baru dari bank soal." data-method="POST" class="btn-sm btn-ghost focus:outline-hidden">
                    <i data-lucide="shuffle" class="w-4 h-4"></i> Acak ulang
                </a>
                @endif
            </header>

            @if($row['missing'] > 0)
            <p class="px-5 py-3 text-sm text-yellow-700 dark:text-yellow-500">
                Kurang {{ $row['missing'] }} soal. Bank soal {{ $section->category->code }} belum mencukupi.
            </p>
            @endif

            @if($section->packageQuestions->isNotEmpty())
            <ol class="divide-y divide-gray-100 dark:divide-neutral-700">
                @foreach($section->packageQuestions as $item)
                @php $q = $item->question; @endphp
                <li class="flex items-start gap-3 px-5 py-3 text-sm">
                    <span class="w-7 shrink-0 text-gray-400 tabular-nums">{{ $item->position }}</span>
                    <div class="min-w-0 grow">
                        <p class="text-gray-800 dark:text-neutral-200">{{ \Illuminate\Support\Str::limit(strip_tags((string) $q->body) ?: '(soal bergambar / hanya stimulus)', 140) }}</p>
                        <p class="text-xs text-gray-500 dark:text-neutral-400">{{ $q->q_key }}@if($q->difficulty) · {{ $q->difficulty }}@endif</p>
                    </div>
                    @if($isDraft)
                    <a href="{{ route('packages.questions.remove', [$package->id, $item->id]) }}" onclick="modalConfirm(this,event)" data-title="Keluarkan soal" data-content="Keluarkan soal ini dari paket? Soal tetap ada di bank soal." data-method="DELETE" class="p-1 text-red-600 dark:text-red-500 shrink-0" title="Keluarkan">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                    @endif
                </li>
                @endforeach
            </ol>
            @endif
        </section>
        @endforeach
    </div>
</x-dashboard-layout>
