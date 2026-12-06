<?php

namespace App\Exports;

use App\Models\Stimulus;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StimuliExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected Request $request
    ) {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return Stimulus::query()
            ->filter($this->request->get('filters'))
            ->search($this->request->get('search'))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'S Key',
            'Title',
            'Body',
            'Body Format',
            'Image',
            'Created At',
        ];
    }

    public function map($stimulus): array
    {
        return [
            $stimulus->id,
            $stimulus->s_key,
            $stimulus->title,
            $stimulus->body,
            $stimulus->body_format,
            $stimulus->image,
            optional($stimulus->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}
