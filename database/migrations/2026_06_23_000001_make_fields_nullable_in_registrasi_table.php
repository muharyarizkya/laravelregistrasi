<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE registrasi MODIFY COLUMN nik VARCHAR(16) NULL');
        DB::statement('ALTER TABLE registrasi MODIFY COLUMN alamat_lengkap TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE registrasi MODIFY COLUMN nik VARCHAR(16) NOT NULL');
        DB::statement('ALTER TABLE registrasi MODIFY COLUMN alamat_lengkap TEXT NOT NULL');
    }
};
