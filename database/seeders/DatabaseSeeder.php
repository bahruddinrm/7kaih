<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Data Pengguna
            UserSeeder::class,
            GuruSeeder::class,
            KelasSeeder::class,
            SiswaSeeder::class,
            OrangTuaSeeder::class,
            // Data Jurnal
            BangunPagiSeeder::class,
            BeribadahSeeder::class,
            BerolahragaSeeder::class,
            MakanSehatDanBergiziSeeder::class,
            KebiasaanBelajarSeeder::class,
            BermasyarakatSeeder::class,
            TidurLebihAwalSeeder::class,
        ]);
    }
}
