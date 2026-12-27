<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beribadah', function (Blueprint $table) {
            $table->id();

            // Relasi ke users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Tanggal jurnal
            $table->date('tanggal');

            /*
            |--------------------------------------------------------------------------
            | Untuk Murid Muslim
            |--------------------------------------------------------------------------
            */
            $table->time('subuh')->nullable();
            $table->time('dzuhur')->nullable();
            $table->time('ashar')->nullable();
            $table->time('maghrib')->nullable();
            $table->time('isya')->nullable();

            // Ibadah sunnah: Dhuha, Tahajud, Witir, dan lainnya
            $table->string('sholat_sunnah')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Untuk Murid Non-Muslim
            |--------------------------------------------------------------------------
            */
            $table->time('waktu_ibadah')->nullable();
            $table->string('nama_ibadah')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Data Umum
            |--------------------------------------------------------------------------
            */
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Satu murid hanya boleh memiliki satu jurnal per tanggal
            $table->unique(['user_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beribadah');
    }
};
