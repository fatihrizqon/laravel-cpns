<?php

namespace App\Exports;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class QuestionsExport implements FromCollection, WithHeadings, WithMapping, WithDrawings
{
    protected int $maxOptions = 0;
    protected Collection $questions;

    public function __construct(
        protected ?Request $request = null,
        protected bool $isTemplate = false
    ) {
        if ($this->isTemplate) {
            $this->maxOptions = 5; // A - E
            $this->questions = collect();
        } else {
            $this->questions = Question::with(['category', 'options' => fn ($q) => $q->orderBy('sort_order')->orderBy('label')])
                ->when($this->request, fn ($q) => $q->filter($this->request->get('filters'))->search($this->request->get('search')))
                ->orderBy('id')
                ->get();

            $this->maxOptions = max(
                1,
                (int) $this->questions->max(fn ($q) => $q->options->count())
            );
        }
    }

    public function collection(): Collection
    {
        if ($this->isTemplate) {
            return collect([
                (object) [
                    'q_key' => 'TWK-CONTOH-001',
                    'category_code' => 'TWK',
                    'body' => 'Contoh pertanyaan: Kapan Piagam Jakarta ditandatangani?',
                    'status' => 'published',
                    'image' => '',
                    'explanation' => 'Piagam Jakarta ditandatangani pada 22 Juni 1945.',
                    'options' => [
                        ['body' => '22 Juni 1945', 'score' => 5, 'image' => '', 'explanation' => 'Benar'],
                        ['body' => '17 Agustus 1945', 'score' => 0, 'image' => '', 'explanation' => 'Salah'],
                        ['body' => '18 Agustus 1945', 'score' => 0, 'image' => '', 'explanation' => 'Salah'],
                        ['body' => '1 Juni 1945', 'score' => 0, 'image' => '', 'explanation' => 'Salah'],
                        ['body' => '29 Mei 1945', 'score' => 0, 'image' => '', 'explanation' => 'Salah'],
                    ],
                ],
            ]);
        }

        return $this->questions;
    }

    public function headings(): array
    {
        $headings = [
            'question_code',
            'category',
            'body',
            'status',
            'image',
            'explanation',
        ];

        for ($i = 0; $i < $this->maxOptions; $i++) {
            $label = $this->indexToLabel($i);
            $headings[] = "option_{$label}_body";
            $headings[] = "option_{$label}_score";
            $headings[] = "option_{$label}_image";
            $headings[] = "option_{$label}_explanation";
        }

        return $headings;
    }

    public function map($question): array
    {
        if ($this->isTemplate) {
            $row = [
                $question->q_key,
                $question->category_code,
                $question->body,
                $question->status,
                $question->image,
                $question->explanation,
            ];

            for ($i = 0; $i < $this->maxOptions; $i++) {
                $opt = $question->options[$i] ?? null;
                $row[] = $opt['body'] ?? '';
                $row[] = $opt['score'] ?? '';
                $row[] = $opt['image'] ?? '';
                $row[] = $opt['explanation'] ?? '';
            }

            return $row;
        }

        $row = [
            $question->q_key,
            $question->category?->code ?? '',
            $question->body ?? '',
            $question->status ?? '',
            $question->image ?? '',
            $question->explanation ?? '',
        ];

        $options = $question->options->values();
        for ($i = 0; $i < $this->maxOptions; $i++) {
            $opt = $options->get($i);
            $row[] = $opt?->body ?? '';
            $row[] = $opt ? (string) $opt->score : '';
            $row[] = $opt?->image ?? '';
            $row[] = $opt?->explanation ?? '';
        }

        return $row;
    }

    public function drawings(): array
    {
        if ($this->isTemplate) {
            return [];
        }

        $drawings = [];
        foreach ($this->questions as $qIndex => $question) {
            $row = $qIndex + 2; // 1-based + header

            if ($question->image) {
                $d = $this->makeDrawing($question->image, 'D' . $row);
                if ($d) {
                    $drawings[] = $d;
                }
            }

            $options = $question->options->values();
            for ($i = 0; $i < $this->maxOptions; $i++) {
                $opt = $options->get($i);
                if ($opt && $opt->image) {
                    // Kolom dasar 5 (A-E), tiap opsi 4 kolom (body, score, image, explanation)
                    $colIndex = 5 + ($i * 4) + 3; // 1-based index of option_{label}_image
                    $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                    $d = $this->makeDrawing($opt->image, $colLetter . $row);
                    if ($d) {
                        $drawings[] = $d;
                    }
                }
            }
        }

        return $drawings;
    }

    protected function makeDrawing(string $filename, string $coordinates): ?Drawing
    {
        $path = Storage::disk('public')->path('questions/' . basename($filename));
        if (!is_file($path)) {
            return null;
        }

        $drawing = new Drawing();
        $drawing->setName(basename($filename));
        $drawing->setPath($path);
        $drawing->setCoordinates($coordinates);
        $drawing->setHeight(60);

        return $drawing;
    }

    protected function indexToLabel(int $index): string
    {
        $label = '';
        $n = $index;
        do {
            $label = chr(97 + ($n % 26)) . $label;
            $n = intdiv($n, 26) - 1;
        } while ($n >= 0);

        return $label;
    }
}
