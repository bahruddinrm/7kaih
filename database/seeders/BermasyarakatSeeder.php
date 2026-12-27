<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\siswa\Bermasyarakat;
use Carbon\Carbon;

class BermasyarakatSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil satu akun siswa
        $user = User::where('role', 'siswa')->first();

        // Jika belum ada siswa, hentikan proses
        if (!$user) {
            $this->command->warn('Seeder Bermasyarakat dilewati: akun siswa belum tersedia.');
            return;
        }

        $data = [
            [
                'tanggal' => Carbon::today()->subDays(4)->toDateString(),
                'status' => true,
                'jenis_kegiatan' => 'Kerja Bakti',
                'lokasi' => 'Lingkungan Rumah',
                'durasi' => 60,
                'deskripsi' => 'Membersihkan lingkungan sekitar rumah bersama warga.',
                'catatan' => 'Kegiatan dilakukan bersama tetangga.',
            ],
            [
                'tanggal' => Carbon::today()->subDays(3)->toDateString(),
                'status' => true,
                'jenis_kegiatan' => 'Membantu Tetangga',
                'lokasi' => 'Rumah Tetangga',
                'durasi' => 30,
                'deskripsi' => 'Membantu tetangga membawa barang.',
                'catatan' => 'Belajar saling membantu.',
            ],
            [
                'tanggal' => Carbon::today()->subDays(2)->toDateString(),
                'status' => false,
                'jenis_kegiatan' => null,
                'lokasi' => null,
                'durasi' => null,
                'deskripsi' => null,
                'catatan' => 'Tidak ada kegiatan bermasyarakat.',
            ],
            [
                'tanggal' => Carbon::today()->subDay()->toDateString(),
                'status' => true,
                'jenis_kegiatan' => 'Kegiatan Sosial',
                'lokasi' => 'Lingkungan RT',
                'durasi' => 45,
                'deskripsi' => 'Ikut membantu kegiatan sosial di lingkungan RT.',
                'catatan' => 'Menumbuhkan kepedulian sosial.',
            ],
            [
                'tanggal' => Carbon::today()->toDateString(),
                'status' => true,
                'jenis_kegiatan' => 'Membantu Orang Tua',
                'lokasi' => 'Rumah',
                'durasi' => 30,
                'deskripsi' => 'Membantu orang tua membersihkan rumah.',
                'catatan' => 'Melaksanakan kegiatan bersama keluarga.',
            ],
        ];

        foreach ($data as $item) {
            $jurnal = Bermasyarakat::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'tanggal' => $item['tanggal'],
                ],
                $item
            );

            $jurnal->verifikasi()->firstOrCreate(
                [],
                ['status' => 'pending']
            );
        }

        $this->command->info('Seeder Bermasyarakat berhasil dijalankan.');
    }
}
