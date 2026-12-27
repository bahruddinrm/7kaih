<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bermasyarakat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->boolean('status')->default(false);

            $table->string('jenis_kegiatan')->nullable();

            $table->string('lokasi')->nullable();

            $table->unsignedInteger('durasi')->nullable();

            $table->text('deskripsi')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bermasyarakat');
    }
};
