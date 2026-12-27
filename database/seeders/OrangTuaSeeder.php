<?php

namespace Database\Seeders;

use App\Models\OrangTua;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class OrangTuaSeeder extends Seeder
{
    public function run(): void
    {
        $ortuBudi = User::where('username', 'ortu.budi')
            ->where('role', 'orang_tua')
            ->first();

        $budi = Siswa::where('nisn', '0098765432')->first();

        OrangTua::create([
            'user_id' => $ortuBudi->id,
            'siswa_id' => $budi->id,
            'hubungan' => 'Ayah',
        ]);
    }
}
