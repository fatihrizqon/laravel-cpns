<?php

namespace App\Exports;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CategoriesExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected Request $request
    ) {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return Category::query()
            ->filter($this->request->get('filters'))
            ->search($this->request->get('search'))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Parent ID',
            'Code',
            'Number',
            'Name',
            'Sort Order',
            'Depth',
            'Path',
            'Is Scored Root',
            'Passing Grade',
            'Points Per Correct',
            'Created At',
        ];
    }

    public function map($category): array
    {
        return [
            $category->id,
            $category->parent_id,
            $category->code,
            $category->number,
            $category->name,
            $category->sort_order,
            $category->depth,
            $category->path,
            $category->is_scored_root,
            $category->passing_grade,
            $category->points_per_correct,
            optional($category->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}
