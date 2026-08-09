<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_wifi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');                      // Contoh: "FiberHome 50Mbps"
            $table->integer('kecepatan_mbps');                 // Kecepatan dalam Mbps
            $table->decimal('harga_bulanan', 10, 2);           // Harga per bulan
            $table->integer('fup_gb')->nullable();             // Batas FUP dalam GB, null = unlimited
            $table->string('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_wifi');
    }
};
