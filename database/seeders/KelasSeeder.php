<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $guru1 = Guru::where('nip', '198501012010011001')->first();
        $guru2 = Guru::where('nip', '199001012020011002')->first();

        $dataKelas = [
            [
                'nama_kelas' => '7A',
                'tingkat' => 7,
                'wali_kelas_id' => $guru1?->id,
            ],
            [
                'nama_kelas' => '7B',
                'tingkat' => 7,
                'wali_kelas_id' => $guru2?->id,
            ],
            [
                'nama_kelas' => '8A',
                'tingkat' => 8,
                'wali_kelas_id' => null,
            ],
            [
                'nama_kelas' => '8B',
                'tingkat' => 8,
                'wali_kelas_id' => null,
            ],
            [
                'nama_kelas' => '9A',
                'tingkat' => 9,
                'wali_kelas_id' => null,
            ],
            [
                'nama_kelas' => '9B',
                'tingkat' => 9,
                'wali_kelas_id' => null,
            ],
        ];

        foreach ($dataKelas as $item) {
            Kelas::updateOrCreate(
                [
                    'nama_kelas' => $item['nama_kelas'],
                    'tingkat' => $item['tingkat'],
                ],
                [
                    'wali_kelas_id' => $item['wali_kelas_id'],
                ]
            );
        }
    }
}
