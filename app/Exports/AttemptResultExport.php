<?php

namespace App\Exports;

use App\Models\Attempt;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttemptResultExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected Attempt $attempt,
        protected ?string $sectionFilter = null
    ) {
        $this->attempt->loadMissing([
            'user',
            'package',
            'scores.category',
            'answers.question.options',
            'answers.scoredRoot',
        ]);
    }

    public function collection(): Collection
    {
        return $this->attempt->answers->sortBy('position')
            ->when($this->sectionFilter, fn ($c) => $c->filter(fn ($a) => $a->scoredRoot?->code === $this->sectionFilter))
            ->values();
    }

    public function headings(): array
    {
        return [
            'No',
            'Subtes',
            'Kode Soal',
            'Pertanyaan',
            'Jawaban Peserta',
            'Skor Diperoleh',
            'Kunci Jawaban (Skor Tertinggi)',
            'Pembahasan Soal',
            'Detail Opsi & Penjelasan',
        ];
    }

    public function map($answer): array
    {
        $question = $answer->question;
        $optionsById = $question->options->keyBy('id');

        $chosenOption = $answer->option_id ? ($optionsById[$answer->option_id] ?? null) : null;
        $chosenText = $chosenOption
            ? "{$chosenOption->label}. " . strip_tags((string) ($chosenOption->body ?? '[Gambar]'))
            : '-';

        $bestOption = $question->options->sortByDesc('score')->first();
        $bestText = $bestOption
            ? "{$bestOption->label} (Skor {$bestOption->score}) - " . strip_tags((string) ($bestOption->body ?? '[Gambar]'))
            : '-';

        $optionDetails = [];
        foreach (($answer->option_order ?? []) as $oid) {
            $opt = $optionsById[$oid] ?? null;
            if (!$opt) {
                continue;
            }
            $body = strip_tags((string) ($opt->body ?? '[Gambar]'));
            $exp = $opt->explanation ? ' | Ket: ' . strip_tags($opt->explanation) : '';
            $optionDetails[] = "{$opt->label} (Skor {$opt->score}): {$body}{$exp}";
        }

        return [
            $answer->position,
            $answer->scoredRoot?->code ?? '-',
            $question->q_key,
            strip_tags((string) ($question->body ?? '')),
            $chosenText,
            $answer->score_obtained ?? 0,
            $bestText,
            strip_tags((string) ($question->explanation ?? '')),
            implode("\n", $optionDetails),
        ];
    }
}
