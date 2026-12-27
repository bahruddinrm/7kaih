<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\siswa\Berolahraga;
use Carbon\Carbon;

class BerolahragaSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = User::where('role', 'siswa')->get();

        $jenisOlahraga = [
            'Jogging',
            'Bersepeda',
            'Senam',
            'Bermain sepak bola',
            'Bulu tangkis',
            'Jalan kaki',
        ];

        $intensitas = [
            'Ringan',
            'Sedang',
            'Berat',
        ];

        foreach ($siswa as $user) {

            for ($i = 0; $i < 7; $i++) {

                $tanggal = Carbon::today()->subDays($i);

                // 80% kemungkinan berolahraga
                $status = rand(1, 10) <= 8;

                $data = [
                    'status' => $status,
                    'jenis_olahraga' => $status
                        ? $jenisOlahraga[array_rand($jenisOlahraga)]
                        : null,
                    'durasi' => $status
                        ? rand(15, 60)
                        : null,
                    'intensitas' => $status
                        ? $intensitas[array_rand($intensitas)]
                        : null,
                    'catatan' => $status
                        ? 'Melakukan aktivitas olahraga'
                        : 'Tidak melakukan olahraga',
                    'updated_at' => now(),
                    'created_at' => now(),
                ];

                $jurnal = Berolahraga::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'tanggal' => $tanggal->format('Y-m-d'),
                    ],
                    [
                        'status' => $status,
                        'jenis_olahraga' => $data['jenis_olahraga'],
                        'durasi' => $data['durasi'],
                        'intensitas' => $data['intensitas'],
                        'catatan' => $data['catatan'],
                    ]
                );

                $jurnal->verifikasi()->firstOrCreate(
                    [],
                    ['status' => 'pending']
                );
            }
        }
    }
}
