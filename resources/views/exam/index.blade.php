<x-dashboard-layout>
    <div class="grid gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">Simulasi Ujian</h1>
            <p class="page-subtitle">Pilih paket soal. Waktu berjalan di server, jadi menutup browser tidak menghentikan timer.</p>
        </div>

        <x-alert-message />

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($list as $package)
            @php
                $history = $mine[$package->id] ?? collect();
                $ongoing = $history->firstWhere('status', 'ongoing');
                $done = $history->where('status', '!=', 'ongoing');
            @endphp
            <div class="border border-gray-200 rounded-xl p-5 bg-white dark:bg-neutral-800 dark:border-neutral-700 flex flex-col gap-3">
                <div>
                    <h2 class="font-semibold text-gray-800 dark:text-white">{{ $package->title }}</h2>
                    @if($package->description)<p class="text-sm text-gray-500 dark:text-neutral-400">{{ $package->description }}</p>@endif
                </div>
                <p class="text-sm text-gray-600 dark:text-neutral-300">
                    {{ $package->sections->sum('target_count') }} soal · {{ $package->duration_minutes }} menit<br>
                    @foreach($package->sections as $s){{ $s->category->code }} {{ $s->target_count }}@if(!$loop->last) · @endif @endforeach
                </p>

                @if($done->isNotEmpty())
                <ul class="text-xs text-gray-500 dark:text-neutral-400 space-y-1">
                    @foreach($done->take(3) as $a)
                    <li>
                        <a class="hover:underline" href="{{ route('exam.result', $a) }}">
                            {{ $a->finished_at?->timezone(config('app.timezone'))->format('d M Y H:i') }} — skor {{ $a->score_total }}/{{ $a->max_score }}
                            ({{ $a->is_passed ? 'lulus' : 'belum lulus' }})
                        </a>
                    </li>
                    @endforeach
                </ul>
                @endif

                <div class="mt-auto">
                    @if($ongoing)
                    <a href="{{ route('exam.take', $ongoing) }}" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-yellow-500 text-white hover:bg-yellow-600">Lanjutkan ujian</a>
                    @else
                    <form method="POST" action="{{ route('exam.start', $package) }}">
                        @csrf
                        <button class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                            {{ $done->isEmpty() ? 'Mulai ujian' : 'Kerjakan lagi' }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500 dark:text-neutral-400">Belum ada paket soal yang dipublikasikan.</p>
            @endforelse
        </div>
    </div>
</x-dashboard-layout>
