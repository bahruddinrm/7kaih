<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\siswa\MakanSehatDanBergizi;
use Carbon\Carbon;

class MakanSehatDanBergiziSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = User::where('role', 'siswa')->first();

        if (!$siswa) {
            $this->command->warn('Akun siswa belum tersedia.');
            return;
        }

        $dataJurnal = [
            [
                'tanggal' => now()->toDateString(),
                'menu_makanan' => json_encode([
                    'makanan_pokok' => 'Nasi',
                    'lauk_pauk' => 'Telur dadar',
                    'sayuran' => 'Sayur bayam',
                    'buah' => 'Pisang',
                    'susu' => 'Susu sapi',
                ]),
                'catatan' => 'Sarapan sebelum sekolah.',
            ],
            [
                'tanggal' => now()->subDay()->toDateString(),
                'menu_makanan' => json_encode([
                    'makanan_pokok' => 'Nasi',
                    'lauk_pauk' => 'Ikan goreng',
                    'sayuran' => 'Tumis kangkung',
                    'buah' => 'Pepaya',
                    'susu' => null,
                ]),
                'catatan' => 'Makan bersama keluarga.',
            ],
        ];

        foreach ($dataJurnal as $item) {

            $jurnal = MakanSehatDanBergizi::updateOrCreate(
                [
                    'user_id' => $siswa->id,
                    'tanggal' => $item['tanggal'],
                ],
                [
                    'menu_makanan' => $item['menu_makanan'],
                    'catatan' => $item['catatan'],
                ]
            );

            $jurnal->verifikasi()->firstOrCreate(
                [],
                ['status' => 'pending']
            );
        }

        $this->command->info(
            'Seeder Makan Sehat dan Bergizi berhasil dijalankan!'
        );
    }
}
