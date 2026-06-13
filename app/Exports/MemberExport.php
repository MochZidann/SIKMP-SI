<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MemberExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Member::orderBy('memberNo')->get();
    }

    public function headings(): array
    {
        return ['No. Anggota', 'Nama', 'Telepon', 'Alamat', 'Status'];
    }

    public function map($member): array
    {
        return [
            $member->memberNo,
            $member->name,
            $member->phone ?? '-',
            $member->address ?? '-',
            $member->isActive ? 'Aktif' : 'Nonaktif',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
