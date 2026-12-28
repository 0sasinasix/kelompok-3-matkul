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
        Schema::create('antrean_statuses', function (Blueprint $table) {
            $table->unsignedTinyInteger('kode_status')->primary();
            $table->string('nama_status', 80);
            $table->string('tahap_layanan', 40);
            $table->boolean('tampil_display')->default(false);
            $table->text('keterangan_operasional')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_statuses');
    }
};
