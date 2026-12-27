<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\siswa\Beribadah;
use Carbon\Carbon;

class BeribadahSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = User::with('siswa')
            ->where('role', 'siswa')
            ->get();

        foreach ($siswa as $user) {

            $agama = strtolower(
                $user->siswa->agama ?? 'islam'
            );

            for ($i = 0; $i < 7; $i++) {

                $tanggal = Carbon::today()->subDays($i);

                if (str_contains($agama, 'islam')) {

                    $data = [
                        'subuh' => '04:30:00',
                        'dzuhur' => '12:00:00',
                        'ashar' => '15:15:00',
                        'maghrib' => '18:00:00',
                        'isya' => '19:15:00',
                        'sholat_sunnah' => 'Dhuha, Witir',
                        'waktu_ibadah' => null,
                        'nama_ibadah' => null,
                        'catatan' => 'Melaksanakan ibadah harian',
                    ];
                } else {

                    $data = [
                        'subuh' => null,
                        'dzuhur' => null,
                        'ashar' => null,
                        'maghrib' => null,
                        'isya' => null,
                        'sholat_sunnah' => null,
                        'waktu_ibadah' => '06:00:00',
                        'nama_ibadah' => 'Ibadah pagi',
                        'catatan' => 'Melaksanakan ibadah harian',
                    ];
                }

                $jurnal = Beribadah::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'tanggal' => $tanggal->format('Y-m-d'),
                    ],
                    $data
                );

                $jurnal->verifikasi()->firstOrCreate(
                    [],
                    ['status' => 'pending']
                );
            }
        }
    }
}
