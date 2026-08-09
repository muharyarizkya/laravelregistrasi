<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layanan_pelanggan_id')->constrained('layanan_pelanggan')->onDelete('cascade');
            $table->foreignId('registrasi_id')->constrained('registrasi')->onDelete('cascade');
            $table->string('nomor_transaksi')->unique();        // Nomor unik transaksi
            $table->decimal('jumlah', 10, 2);                  // Jumlah yang dibayar
            $table->enum('status', ['sukses', 'gagal', 'pending'])->default('pending');
            $table->string('metode_pembayaran')->nullable();    // Transfer, QRIS, dll.
            $table->text('keterangan')->nullable();
            $table->date('periode_bulan')->nullable();          // Periode pembayaran (bulan/tahun)
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pembayaran');
    }
};
