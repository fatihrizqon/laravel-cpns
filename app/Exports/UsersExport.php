<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected Request $request
    ) {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return User::query()
            ->filter($this->request->get('filters'))
            ->search($this->request->get('search'))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Username',
            'Name',
            'Email',
            'Status',
            'Created At',
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->username,
            $user->name,
            $user->email,
            $user->status,
            optional($user->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}
