<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $guruDemo = User::where('username', 'guru')
            ->where('role', 'guru')
            ->first();

        if (!$guruDemo) {
            throw new \Exception('User guru demo tidak ditemukan.');
        }

        Guru::updateOrCreate(
            ['user_id' => $guruDemo->id],
            [
                'nip' => '199001012020011002',
                'tanggal_lahir' => '1990-01-01',
                'jenis_kelamin' => 'Laki-laki',
                'agama' => 'Islam',
            ]
        );
    }
}
