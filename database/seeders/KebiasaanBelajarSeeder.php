<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\siswa\KebiasaanBelajar;
use Carbon\Carbon;

class KebiasaanBelajarSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil siswa pertama
        $siswa = User::where('role', 'siswa')->first();

        if (!$siswa) {
            $this->command->warn('User dengan role siswa belum tersedia.');
            return;
        }

        $data = [
            [
                'status' => true,
                'durasi' => 60,
                'tempat' => 'Rumah',
                'materi' => 'Matematika - Persamaan Linear',
                'sumber' => 'Buku Pelajaran',
                'catatan' => 'Mempelajari materi dan mengerjakan latihan soal.',
            ],
            [
                'status' => true,
                'durasi' => 45,
                'tempat' => 'Perpustakaan',
                'materi' => 'Bahasa Indonesia - Teks Eksplanasi',
                'sumber' => 'Buku dan Internet',
                'catatan' => 'Membaca dan memahami struktur teks eksplanasi.',
            ],
            [
                'status' => false,
                'durasi' => null,
                'tempat' => null,
                'materi' => null,
                'sumber' => null,
                'catatan' => 'Tidak ada kegiatan belajar mandiri.',
            ],
            [
                'status' => true,
                'durasi' => 90,
                'tempat' => 'Rumah',
                'materi' => 'IPA - Sistem Pencernaan',
                'sumber' => 'Buku dan YouTube',
                'catatan' => 'Belajar melalui buku dan video pembelajaran.',
            ],
            [
                'status' => true,
                'durasi' => 30,
                'tempat' => 'Sekolah',
                'materi' => 'Bahasa Inggris - Simple Present Tense',
                'sumber' => 'Catatan Guru',
                'catatan' => 'Mengulang materi yang telah dipelajari.',
            ],
            [
                'status' => false,
                'durasi' => null,
                'tempat' => null,
                'materi' => null,
                'sumber' => null,
                'catatan' => 'Tidak melakukan kegiatan belajar.',
            ],
            [
                'status' => true,
                'durasi' => 60,
                'tempat' => 'Rumah',
                'materi' => 'Informatika - Jaringan Komputer',
                'sumber' => 'Internet',
                'catatan' => 'Mempelajari dasar-dasar jaringan komputer.',
            ],
        ];

        foreach ($data as $index => $item) {

            $tanggal = Carbon::today()->subDays(6 - $index);

            $jurnal = KebiasaanBelajar::updateOrCreate(
                [
                    'user_id' => $siswa->id,
                    'tanggal' => $tanggal->toDateString(),
                ],
                $item
            );

            $jurnal->verifikasi()->firstOrCreate(
                [],
                ['status' => 'pending']
            );
        }

        $this->command->info('Seeder Kebiasaan Belajar berhasil dijalankan.');
    }
}
