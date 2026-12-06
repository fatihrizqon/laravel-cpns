<?php

namespace App\Exports;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class QuestionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected Request $request
    ) {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return Question::query()
            ->filter($this->request->get('filters'))
            ->search($this->request->get('search'))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Q Key',
            'Category ID',
            'Scored Root ID',
            'Stimulus ID',
            'Body',
            'Body Format',
            'Image',
            'Explanation',
            'Difficulty',
            'Status',
            'Review Note',
            'Created At',
        ];
    }

    public function map($question): array
    {
        return [
            $question->id,
            $question->q_key,
            $question->category_id,
            $question->scored_root_id,
            $question->stimulus_id,
            $question->body,
            $question->body_format,
            $question->image,
            $question->explanation,
            $question->difficulty,
            $question->status,
            $question->review_note,
            optional($question->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}
