
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_jurnal', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel kegiatan 7KAIH
            $table->string('jurnal_type');
            $table->unsignedBigInteger('jurnal_id');

            // Status verifikasi
            $table->enum('status', [
                'pending',
                'diterima',
                'ditolak'
            ])->default('pending');

            // Wali kelas yang melakukan verifikasi
            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Waktu verifikasi
            $table->dateTime('diverifikasi_pada')->nullable();

            // Catatan wali kelas
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Mencegah satu jurnal memiliki verifikasi ganda
            $table->unique(
                ['jurnal_type', 'jurnal_id'],
                'verifikasi_jurnal_unique'
            );

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_jurnal');
    }
};
