<?php

namespace App\Exports;

use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class QuestionOptionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected Request $request
    ) {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return QuestionOption::query()
            ->filter($this->request->get('filters'))
            ->search($this->request->get('search'))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Question ID',
            'Label',
            'Body',
            'Image',
            'Score',
            'Explanation',
            'Sort Order',
            'Created At',
        ];
    }

    public function map($option): array
    {
        return [
            $option->id,
            $option->question_id,
            $option->label,
            $option->body,
            $option->image,
            $option->score,
            $option->explanation,
            $option->sort_order,
            optional($option->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}
