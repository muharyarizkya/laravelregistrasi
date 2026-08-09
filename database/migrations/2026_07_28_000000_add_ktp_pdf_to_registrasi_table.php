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
        Schema::table('registrasi', function (Blueprint $table) {
            if (!Schema::hasColumn('registrasi', 'ktp_pdf')) {
                $table->string('ktp_pdf')->nullable()->after('foto_profil');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrasi', function (Blueprint $table) {
            if (Schema::hasColumn('registrasi', 'ktp_pdf')) {
                $table->dropColumn('ktp_pdf');
            }
        });
    }
};
