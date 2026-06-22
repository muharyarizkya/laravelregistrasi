<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key constraints to allow safe truncation
        Schema::disableForeignKeyConstraints();
        DB::table('kelurahan')->truncate();
        DB::table('kecamatan')->truncate();
        DB::table('kabupaten')->truncate();
        DB::table('provinsi')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Populate Provinsi
        DB::statement("
            INSERT INTO provinsi (kode, nama, created_at, updated_at)
            SELECT kode, nama, NOW(), NOW()
            FROM wilayah
            WHERE CHAR_LENGTH(kode) = 2
        ");

        // 2. Populate Kabupaten
        DB::statement("
            INSERT INTO kabupaten (kode, provinsi_id, nama, created_at, updated_at)
            SELECT w.kode, p.id, w.nama, NOW(), NOW()
            FROM wilayah w
            JOIN provinsi p ON p.kode = LEFT(w.kode, 2)
            WHERE CHAR_LENGTH(w.kode) = 5
        ");

        // 3. Populate Kecamatan
        DB::statement("
            INSERT INTO kecamatan (kode, kabupaten_id, nama, created_at, updated_at)
            SELECT w.kode, k.id, w.nama, NOW(), NOW()
            FROM wilayah w
            JOIN kabupaten k ON k.kode = LEFT(w.kode, 5)
            WHERE CHAR_LENGTH(w.kode) = 8
        ");

        // 4. Populate Kelurahan
        DB::statement("
            INSERT INTO kelurahan (kode, kecamatan_id, nama, kode_pos, created_at, updated_at)
            SELECT w.kode, kc.id, w.nama, NULL, NOW(), NOW()
            FROM wilayah w
            JOIN kecamatan kc ON kc.kode = LEFT(w.kode, 8)
            WHERE CHAR_LENGTH(w.kode) = 13
        ");

        // Populate Kode Pos jika file SQL pendukung tersedia
        $kodeposSql = database_path('wilayah_kodepos.sql');
        if (file_exists($kodeposSql)) {
            DB::unprepared(file_get_contents($kodeposSql));
            DB::statement("
                UPDATE kelurahan k
                JOIN wilayah_kodepos wk ON wk.kode = k.kode
                SET k.kode_pos = wk.kodepos
            ");
            Schema::dropIfExists('wilayah_kodepos');
        }

        // 5. Restore relationships for existing registrations
        DB::statement("
            UPDATE registrasi r
            JOIN provinsi p ON p.nama = r.provinsi_nama
            SET r.provinsi_id = p.id
        ");

        DB::statement("
            UPDATE registrasi r
            JOIN kabupaten k ON k.nama = r.kabupaten_nama AND k.provinsi_id = r.provinsi_id
            SET r.kabupaten_id = k.id
        ");

        DB::statement("
            UPDATE registrasi r
            JOIN kecamatan kc ON kc.nama = r.kecamatan_nama AND kc.kabupaten_id = r.kabupaten_id
            SET r.kecamatan_id = kc.id
        ");

        DB::statement("
            UPDATE registrasi r
            JOIN kelurahan kl ON kl.nama = r.kelurahan_nama AND kl.kecamatan_id = r.kecamatan_id
            SET r.kelurahan_id = kl.id
        ");
    }
}
