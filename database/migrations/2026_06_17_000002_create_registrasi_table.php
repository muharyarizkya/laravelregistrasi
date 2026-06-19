<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 150);
            $table->string('nik', 16)->unique();
            $table->string('nomor_hp', 15);

            // Relasi wilayah (nullable agar bisa diisi manual)
            $table->foreignId('provinsi_id')->nullable()->constrained('provinsi')->onDelete('set null');
            $table->string('provinsi_nama', 100)->nullable(); // simpan nama juga untuk kemudahan
            $table->foreignId('kabupaten_id')->nullable()->constrained('kabupaten')->onDelete('set null');
            $table->string('kabupaten_nama', 100)->nullable();
            $table->foreignId('kecamatan_id')->nullable()->constrained('kecamatan')->onDelete('set null');
            $table->string('kecamatan_nama', 100)->nullable();
            $table->foreignId('kelurahan_id')->nullable()->constrained('kelurahan')->onDelete('set null');
            $table->string('kelurahan_nama', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();

            $table->text('alamat_lengkap'); // Alamat detail yang diketik manual

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrasi');
    }
};
