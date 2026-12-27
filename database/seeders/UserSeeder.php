<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@7kaih.test',
            'no_hp' => '081234567890',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        /*
        |--------------------------------------------------------------------------
        | GURU
        |--------------------------------------------------------------------------
        */

        // User::create([
        //     'nama' => 'M. Syafieudin, S.Si.',
        //     'email' => 'syafieudin@7kaih.test',
        //     'no_hp' => '081234567891',
        //     'username' => 'syafieudin',
        //     'password' => Hash::make('guru123'),
        //     'role' => 'guru',
        // ]);

        User::create([
            'nama' => 'Guru Demo',
            'email' => 'guru@7kaih.test',
            'no_hp' => '081234567892',
            'username' => 'guru',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SISWA
        |--------------------------------------------------------------------------
        */

        User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@7kaih.test',
            'no_hp' => '081234567893',
            'username' => 'budi',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        // User::create([
        //     'nama' => 'Siti Aminah',
        //     'email' => 'siti@7kaih.test',
        //     'no_hp' => '081234567894',
        //     'username' => 'siti',
        //     'password' => Hash::make('siswa123'),
        //     'role' => 'siswa',
        // ]);

        /*
        |--------------------------------------------------------------------------
        | ORANG TUA
        |--------------------------------------------------------------------------
        */

        User::create([
            'nama' => 'Orang Tua Budi',
            'email' => 'ortu.budi@7kaih.test',
            'no_hp' => '081234567895',
            'username' => 'ortu.budi',
            'password' => Hash::make('ortu123'),
            'role' => 'orang_tua',
        ]);
    }
}
