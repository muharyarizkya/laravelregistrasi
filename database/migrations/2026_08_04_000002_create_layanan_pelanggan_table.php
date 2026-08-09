<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_pelanggan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrasi_id')->constrained('registrasi')->onDelete('cascade');
            $table->foreignId('paket_wifi_id')->constrained('paket_wifi')->onDelete('restrict');
            $table->string('nomor_pelanggan')->unique();        // ID layanan unik, misal: WF-2026-00001
            $table->string('ssid')->nullable();                // Nama WiFi / SSID pelanggan
            $table->enum('status_layanan', ['aktif', 'nonaktif', 'suspend'])->default('aktif');
            $table->date('tanggal_jatuh_tempo')->nullable();   // Tanggal tagihan jatuh tempo
            $table->decimal('tagihan_bulan_ini', 10, 2)->nullable(); // Nominal tagihan
            $table->boolean('tagihan_lunas')->default(false);  // Apakah tagihan sudah dibayar
            $table->integer('perangkat_terhubung')->default(0); // Jumlah perangkat terhubung
            $table->bigInteger('penggunaan_fup_mb')->default(0); // Penggunaan FUP dalam MB
            $table->date('tanggal_aktivasi')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_pelanggan');
    }
};
