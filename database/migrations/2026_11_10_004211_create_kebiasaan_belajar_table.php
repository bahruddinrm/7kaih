<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebiasaan_belajar', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->boolean('status')->default(true);

            $table->unsignedInteger('durasi')->nullable();

            $table->string('tempat')->nullable();

            $table->string('materi')->nullable();

            $table->string('sumber')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            // Mencegah jurnal ganda pada tanggal yang sama
            $table->unique(['user_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebiasaan_belajar');
    }
};
