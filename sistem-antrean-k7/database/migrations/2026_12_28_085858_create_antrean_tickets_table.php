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
        Schema::create('antrean_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('antrean_visit_id')->unique()->constrained('antrean_visits')->restrictOnDelete();
            $table->string('nomor_antrean', 20);
            $table->string('nama_klinik', 150);
            $table->string('poli_nama_snapshot', 120);
            $table->string('dokter_nama_snapshot', 120);
            $table->string('kunjungan_ref', 100)->index();
            $table->dateTime('waktu_terbit');
            $table->unsignedSmallInteger('jumlah_cetak')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_tickets');
    }
};
