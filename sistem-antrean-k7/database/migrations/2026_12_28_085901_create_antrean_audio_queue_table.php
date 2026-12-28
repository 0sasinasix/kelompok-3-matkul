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
        Schema::create('antrean_audio_queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('antrean_visit_id')->nullable()->constrained('antrean_visits')->restrictOnDelete();
            $table->string('jenis', 30);
            $table->string('nomor_antrean', 20);
            $table->string('dokter_nama_snapshot', 120)->nullable();
            $table->string('poli_nama_snapshot', 120)->nullable();
            $table->string('loket', 80)->nullable();
            $table->string('status', 20)->default('MENUNGGU');
            $table->dateTime('waktu_tekan');
            $table->dateTime('mulai_diputar')->nullable();
            $table->dateTime('selesai_diputar')->nullable();
            $table->text('pesan_gagal')->nullable();
            $table->index(['status', 'waktu_tekan'], 'antrean_audio_status_time_idx');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_audio_queue');
    }
};
