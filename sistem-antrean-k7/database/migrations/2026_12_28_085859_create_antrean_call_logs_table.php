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
        Schema::create('antrean_call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('antrean_visit_id')->constrained('antrean_visits')->restrictOnDelete();
            $table->string('aktor_ref', 100)->nullable()->index();
            $table->string('jenis_panggilan', 30);
            $table->unsignedTinyInteger('nomor_penghitung')->nullable();
            $table->string('status_audio', 20)->nullable();
            $table->dateTime('waktu_panggil');
            $table->index(['antrean_visit_id', 'waktu_panggil'], 'antrean_call_logs_visit_time_idx');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrean_call_logs');
    }
};
