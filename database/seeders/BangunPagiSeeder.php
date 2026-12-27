<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Siswa\BangunPagi;
use Carbon\Carbon;

class BangunPagiSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = User::where('role', 'siswa')->get();

        foreach ($siswa as $user) {
            for ($i = 0; $i < 7; $i++) {

                $tanggal = Carbon::today()->subDays($i);

                // Waktu bangun antara 04.00 - 06.00
                $jam = sprintf(
                    '%02d:%02d:00',
                    rand(4, 6),
                    rand(0, 59)
                );

                $jurnal = BangunPagi::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'tanggal' => $tanggal->format('Y-m-d'),
                    ],
                    [
                        'jam_bangun' => $jam,
                        'catatan' => 'Jurnal bangun pagi',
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
