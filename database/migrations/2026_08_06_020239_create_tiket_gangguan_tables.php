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
        Schema::create('tiket_gangguan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrasi_id')->constrained('registrasi')->onDelete('cascade');
            $table->string('nomor_tiket')->unique();
            $table->string('kategori')->default('Koneksi Lambat'); // Koneksi Mati, WiFi No Internet, Router Rusak, Lainnya
            $table->text('deskripsi');
            $table->enum('status', ['open', 'diproses', 'selesai', 'ditolak'])->default('open');
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi', 'darurat'])->default('sedang');
            $table->string('foto_lampiran')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket_gangguan');
    }
};
