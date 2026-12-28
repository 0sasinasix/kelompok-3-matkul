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
        Schema::create('antrean_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('antrean_visit_id')->nullable()->constrained('antrean_visits')->restrictOnDelete();
            $table->string('kunjungan_ref', 100)->nullable()->index();
            $table->string('nomor_antrean', 20)->nullable()->index();
            $table->unsignedTinyInteger('status_asal')->nullable();
            $table->unsignedTinyInteger('status_tujuan')->nullable();
            $table->string('jenis_aksi', 40);
            $table->string('pemicu', 100);
            $table->string('aktor_ref', 100)->nullable()->index();
            $table->string('aktor_peran', 40)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('waktu')->useCurrent();
            $table->index(['kunjungan_ref', 'waktu'], 'antrean_histories_visit_ref_time_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_status_histories');
    }
};
