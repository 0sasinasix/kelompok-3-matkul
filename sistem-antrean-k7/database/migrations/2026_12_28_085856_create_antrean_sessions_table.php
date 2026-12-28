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
        Schema::create('antrean_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('jadwal_ref', 100)->nullable()->index();
            $table->string('dokter_ref', 100)->index();
            $table->string('dokter_nama_snapshot', 120);
            $table->string('poli_kode_ref', 50);
            $table->string('poli_nama_snapshot', 120);
            $table->date('tanggal_praktik');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('status_sesi', 20)->default('TERTUNDA');
            $table->dateTime('dibuka_pada')->nullable();
            $table->dateTime('waktu_tutup_terjadwal')->nullable();
            $table->dateTime('ditutup_pada')->nullable();
            $table->index(['poli_kode_ref', 'tanggal_praktik', 'status_sesi'], 'antrean_sessions_poli_date_status_idx');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_sessions');
    }
};
