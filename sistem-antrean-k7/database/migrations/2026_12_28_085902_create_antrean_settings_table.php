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
        Schema::create('antrean_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('kapasitas_nomor_per_poli')->default(100);
            $table->unsignedSmallInteger('jeda_audio_detik')->default(3);
            $table->unsignedSmallInteger('tenggang_tutup_sesi_menit')->default(30);
            $table->time('waktu_pengaman_tutup')->default('23:59:00');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_settings');
    }
};
