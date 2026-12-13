<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian - {{ $attempt->package->title }}</title>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1f2937; font-size: 12px; line-height: 1.5; margin: 0; padding: 20px; }
        .no-print { margin-bottom: 16px; display: flex; gap: 8px; }
        .btn { padding: 8px 14px; border-radius: 6px; border: 1px solid #d1d5db; background: #fff; cursor: pointer; font-size: 12px; text-decoration: none; color: #111827; }
        .btn-primary { background: #2563eb; color: #fff; border-color: #2563eb; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .meta { color: #6b7280; font-size: 11px; margin-bottom: 16px; }
        .summary { border: 1px solid #d1d5db; border-radius: 8px; padding: 14px; margin-bottom: 16px; background: #f9fafb; }
        .score-big { font-size: 26px; font-weight: bold; margin: 4px 0; }
        .passed { color: #0f766e; font-weight: 600; }
        .failed { color: #b91c1c; font-weight: 600; }
        .sections { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .sections th, .sections td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 11px; }
        .sections th { background: #f3f4f6; }
        .question { border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 12px; page-break-inside: avoid; }
        .q-head { display: flex; justify-content: space-between; font-size: 11px; color: #6b7280; margin-bottom: 6px; }
        .q-body { margin-bottom: 8px; }
        .stimulus { background: #f3f4f6; padding: 8px; border-radius: 4px; margin-bottom: 8px; font-size: 11px; }
        .options { list-style: none; padding: 0; margin: 0 0 8px; }
        .options li { padding: 4px 8px; border: 1px solid #e5e7eb; border-radius: 4px; margin-bottom: 4px; font-size: 11px; }
        .options li.chosen { background: #eff6ff; border-color: #93c5fd; }
        .options li.best { border-color: #10b981; }
        .explanation { background: #f9fafb; border-left: 3px solid #3b82f6; padding: 6px 10px; font-size: 11px; color: #374151; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn btn-primary" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <a class="btn" href="{{ route('exam.result', $attempt) }}">Kembali</a>
    </div>

    <h1>Hasil Ujian: {{ $attempt->package->title }}</h1>
    <div class="meta">
        Peserta: {{ $attempt->user->name }} ·
        Selesai: {{ $attempt->finished_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}
        @if($attempt->status === 'expired') · Waktu habis @endif
    </div>

    <div class="summary">
        <div>Total Skor: <span class="score-big">{{ $attempt->score_total }}</span> / {{ $attempt->max_score }}</div>
        <div class="{{ $attempt->is_passed ? 'passed' : 'failed' }}">
            {{ $attempt->is_passed ? 'Memenuhi passing grade semua subtes' : 'Belum memenuhi passing grade' }}
        </div>
    </div>

    <table class="sections">
        <thead>
            <tr>
                <th>Subtes</th>
                <th>Skor</th>
                <th>Passing Grade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attempt->scores as $s)
            <tr>
                <td>{{ $s->category->code }} - {{ $s->category->name }}</td>
                <td>{{ $s->score }} / {{ $s->max_score }}</td>
                <td>{{ $s->passing_grade ?? '-' }}</td>
                <td class="{{ $s->passed ? 'passed' : 'failed' }}">{{ $s->passed ? 'Lulus' : 'Belum Lulus' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Pembahasan @if($sectionFilter) ({{ $sectionFilter }}) @endif</h2>
    @foreach($answers as $a)
        @php
            $q = $a->question;
            $byId = $q->options->keyBy('id');
            $maxOptScore = $q->options->max('score');
        @endphp
        <div class="question">
            <div class="q-head">
                <span><strong>{{ $a->scoredRoot?->code }}</strong> · Soal {{ $a->position }} ({{ $q->q_key }})</span>
                <span>Skor: <strong>+{{ $a->score_obtained ?? 0 }}</strong></span>
            </div>
            @if($q->stimulus)
                <div class="stimulus">{!! $q->stimulus->body_format === 'html' ? $q->stimulus->body : nl2br(e($q->stimulus->body)) !!}</div>
            @endif
            <div class="q-body">{!! $q->body_format === 'html' ? $q->body : nl2br(e($q->body)) !!}</div>
            @if($q->image)
                <div style="margin-bottom:8px;">
                    <img src="{{ asset('storage/questions/' . basename($q->image)) }}" alt="Gambar soal" style="max-height:180px; border:1px solid #e5e7eb; border-radius:4px;" />
                </div>
            @endif
            <ul class="options">
                @foreach(($a->option_order ?? []) as $oid)
                    @php $o = $byId[$oid] ?? null; @endphp
                    @continue(!$o)
                    @php
                        $chosen = $a->option_id === $o->id;
                        $isBest = $maxOptScore > 0 && $o->score === $maxOptScore;
                    @endphp
                    <li class="{{ $chosen ? 'chosen' : '' }} {{ $isBest ? 'best' : '' }}">
                        <strong>{{ $o->label }}.</strong>
                        {!! nl2br(e($o->body ?? '[Gambar]')) !!}
                        (Skor: {{ $o->score }})
                        @if($chosen) <strong>[Jawaban Anda]</strong> @endif
                        @if($isBest) <strong>[Kunci]</strong> @endif
                        @if($o->image)
                            <div style="margin-top:4px;">
                                <img src="{{ asset('storage/questions/' . basename($o->image)) }}" alt="Gambar opsi {{ $o->label }}" style="max-height:90px; border:1px solid #e5e7eb; border-radius:4px;" />
                            </div>
                        @endif
                        @if($o->explanation)
                            <div style="color:#6b7280; margin-top:2px;">Ket: {{ strip_tags($o->explanation) }}</div>
                        @endif
                    </li>
                @endforeach
            </ul>
            @if($q->explanation)
                <div class="explanation">
                    <strong>Pembahasan:</strong> {!! nl2br(e(strip_tags($q->explanation))) !!}
                </div>
            @endif
        </div>
    @endforeach

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
