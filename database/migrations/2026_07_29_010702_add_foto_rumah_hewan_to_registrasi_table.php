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
            // Foto Rumah: MIME divalidasi pakai getMimeType() (magic bytes server-side)
            $table->string('foto_rumah')->nullable()->after('foto_profil');
            // Foto Hewan: MIME divalidasi pakai getClientMimeType() (header dari client)
            $table->string('foto_hewan')->nullable()->after('foto_rumah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrasi', function (Blueprint $table) {
            $table->dropColumn(['foto_rumah', 'foto_hewan']);
        });
    }
};
