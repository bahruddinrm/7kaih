<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data dasar akun
            $table->string('nama');
            $table->string('email')->nullable()->unique();
            $table->string('no_hp', 20)->nullable();

            // Login
            $table->string('username')->unique();
            $table->string('password');

            // Hak akses
            $table->enum('role', [
                'admin',
                'guru',
                'siswa',
                'orang_tua'
            ])->default('siswa');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};