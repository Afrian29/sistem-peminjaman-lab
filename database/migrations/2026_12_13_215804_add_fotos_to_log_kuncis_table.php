<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('log_kuncis', function (Blueprint $table) {
            $table->string('foto_ambil')->nullable()->after('waktu_diambil');
            $table->string('foto_kembali')->nullable()->after('waktu_dikembalikan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('log_kuncis', function (Blueprint $table) {
            $table->dropColumn(['foto_ambil', 'foto_kembali']);
        });
    }
};
