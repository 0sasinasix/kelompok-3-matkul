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
        Schema::create('antrean_visits', function (Blueprint $table) {
            $table->id();
            $table->string('kunjungan_ref', 100)->unique();
            $table->string('pasien_ref', 100)->nullable()->index();
            $table->string('nama_pasien_snapshot', 150)->nullable();
            $table->string('dokter_ref', 100)->index();
            $table->string('dokter_nama_snapshot', 120);
            $table->string('poli_kode_ref', 50);
            $table->string('poli_nama_snapshot', 120);
            $table->foreignId('antrean_session_id')->nullable()->constrained('antrean_sessions')->nullOnDelete();
            $table->string('nomor_antrean', 20)->nullable();
            $table->date('tanggal_antrean')->nullable();
            $table->unsignedSmallInteger('nomor_urut')->nullable();
            $table->string('jenis_jaminan', 40)->nullable();
            $table->dateTime('ttv_tersimpan_pada')->nullable();
            $table->string('rekam_medis_ref', 100)->nullable()->index();
            $table->dateTime('pemeriksaan_tersimpan_pada')->nullable();
            $table->boolean('ada_resep')->nullable();
            $table->string('resep_ref', 100)->nullable()->index();
            $table->dateTime('pembayaran_lunas_pada')->nullable();
            $table->dateTime('obat_siap_pada')->nullable();
            $table->unsignedTinyInteger('kode_status')->nullable();
            $table->foreign('kode_status', 'antrean_visits_status_fk')
                ->references('kode_status')->on('antrean_statuses')->restrictOnDelete();
            $table->unsignedTinyInteger('jumlah_panggilan')->default(0);
            $table->boolean('dimasukkan_kembali')->default(false);
            $table->dateTime('dimasukkan_kembali_pada')->nullable();
            $table->unsignedInteger('urutan_prioritas')->nullable();
            $table->unsignedSmallInteger('jumlah_cetak')->default(0);
            $table->unique(['poli_kode_ref', 'tanggal_antrean', 'nomor_urut'], 'antrean_visits_daily_number_unique');
            $table->index(['poli_kode_ref', 'kode_status', 'tanggal_antrean'], 'antrean_visits_queue_lookup_idx');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_visits');
    }
};
