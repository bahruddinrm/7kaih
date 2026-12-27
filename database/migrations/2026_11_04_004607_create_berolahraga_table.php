<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berolahraga', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Tanggal jurnal
            $table->date('tanggal');

            // Status: 1 = Berolahraga, 0 = Tidak Berolahraga
            $table->boolean('status')->default(false);

            // Detail olahraga
            $table->string('jenis_olahraga')->nullable();
            $table->unsignedInteger('durasi')->nullable(); // Dalam menit

            // Intensitas olahraga
            $table->enum('intensitas', [
                'Ringan',
                'Sedang',
                'Berat'
            ])->nullable();

            // Catatan tambahan
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Satu siswa hanya boleh memiliki satu jurnal per tanggal
            $table->unique(['user_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berolahraga');
    }
};
