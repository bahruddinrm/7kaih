<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SiswaExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    public function collection()
    {
        return Siswa::with(['user', 'kelas'])
            ->orderBy('nisn')
            ->get();
    }

    public function headings(): array
    {
        return [
            'NISN',
            'Nama',
            'Email',
            'No HP',
            'Kelas',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
        ];
    }

    public function map($siswa): array
    {
        return [
            $siswa->nisn,
            $siswa->user?->nama,
            $siswa->user?->email,
            $siswa->user?->no_hp,
            $siswa->kelas?->nama_kelas,
            $siswa->tanggal_lahir?->format('Y-m-d'),
            $siswa->jenis_kelamin,
            $siswa->agama,
        ];
    }
}
