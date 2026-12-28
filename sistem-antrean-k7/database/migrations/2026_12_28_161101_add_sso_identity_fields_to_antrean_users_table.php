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
        Schema::table('antrean_users', function (Blueprint $table) {
            $table->string('sso_subject', 100)->nullable()->unique();
            $table->string('role', 32)->default('registration')->index();
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('antrean_users', function (Blueprint $table) {
            $table->dropUnique(['sso_subject']);
            $table->dropIndex(['role']);
            $table->dropColumn(['sso_subject', 'role', 'is_active']);
        });
    }
};
