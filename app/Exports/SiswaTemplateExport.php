<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class SiswaTemplateExport implements
    FromArray,
    WithHeadings,
    ShouldAutoSize,
    WithTitle
{
    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'nisn',
            'nama',
            'email',
            'no_hp',
            'kelas',
            'tanggal_lahir',
            'jenis_kelamin',
            'agama',
        ];
    }

    public function title(): string
    {
        return 'Template Siswa';
    }
}
