<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Database\Seeder;
use RuntimeException;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelas7A = Kelas::where('nama_kelas', '7A')
            ->where('tingkat', 7)
            ->firstOrFail();

        $kelas7B = Kelas::where('nama_kelas', '7B')
            ->where('tingkat', 7)
            ->firstOrFail();

        $dataSiswa = [
            [
                'username' => 'budi',
                'kelas_id' => $kelas7B->id,
                'nisn' => '0098765432',
                'tanggal_lahir' => '2013-05-12',
                'jenis_kelamin' => 'Laki-laki',
                'agama' => 'Islam',
            ],
        ];

        foreach ($dataSiswa as $item) {
            $user = User::where('username', $item['username'])
                ->where('role', 'siswa')
                ->first();

            if (!$user) {
                throw new RuntimeException(
                    "User siswa {$item['username']} tidak ditemukan."
                );
            }

            Siswa::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'kelas_id' => $item['kelas_id'],
                    'nisn' => $item['nisn'],
                    'tanggal_lahir' => $item['tanggal_lahir'],
                    'jenis_kelamin' => $item['jenis_kelamin'],
                    'agama' => $item['agama'],
                ]
            );
        }
    }
}
