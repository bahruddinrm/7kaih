<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\siswa\TidurLebihAwal;
use Carbon\Carbon;

class TidurLebihAwalSeeder extends Seeder
{
    public function run(): void
    {
        // Cari siswa pertama
        $siswa = User::where('role', 'siswa')->first();

        if (!$siswa) {
            $this->command->warn(
                'Data siswa belum tersedia. Seeder Tidur Lebih Awal dilewati.'
            );

            return;
        }

        // Data jurnal contoh
        $data = [
            [
                'hari' => 1,
                'jam_tidur' => '20:00',
                'status' => 'Tepat Waktu',
                'alasan' => null,
                'catatan' => 'Tidur lebih awal setelah belajar.',
            ],
            [
                'hari' => 2,
                'jam_tidur' => '20:30',
                'status' => 'Tepat Waktu',
                'alasan' => null,
                'catatan' => 'Menyelesaikan tugas sekolah.',
            ],
            [
                'hari' => 3,
                'jam_tidur' => '22:15',
                'status' => 'Terlambat',
                'alasan' => 'Mengerjakan tugas sekolah.',
                'catatan' => 'Perlu mengatur waktu belajar.',
            ],
            [
                'hari' => 4,
                'jam_tidur' => '20:15',
                'status' => 'Tepat Waktu',
                'alasan' => null,
                'catatan' => 'Tidur sesuai jadwal.',
            ],
            [
                'hari' => 5,
                'jam_tidur' => '22:00',
                'status' => 'Terlambat',
                'alasan' => 'Ada kegiatan keluarga.',
                'catatan' => 'Akan berusaha tidur lebih awal.',
            ],
        ];

        foreach ($data as $item) {
            $tanggal = Carbon::today()
                ->subDays($item['hari'] - 1)
                ->toDateString();

            $jurnal = TidurLebihAwal::updateOrCreate(
                [
                    'user_id' => $siswa->id,
                    'tanggal' => $tanggal,
                ],
                [
                    'jam_tidur' => $item['jam_tidur'],
                    'status' => $item['status'],
                    'alasan' => $item['alasan'],
                    'catatan' => $item['catatan'],
                ]
            );

            $jurnal->verifikasi()->firstOrCreate(
                [],
                ['status' => 'pending']
            );
        }

        $this->command->info(
            'Seeder Tidur Lebih Awal berhasil dijalankan.'
        );
    }
}
