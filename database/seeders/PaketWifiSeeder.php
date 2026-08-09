<?php

namespace Database\Seeders;

use App\Models\PaketWifi;
use App\Models\LayananPelanggan;
use App\Models\Registrasi;
use Illuminate\Database\Seeder;

class PaketWifiSeeder extends Seeder
{
    public function run(): void
    {
        // ── Buat Paket WiFi ───────────────────────────────────────
        $paketData = [
            [
                'nama_paket'     => 'FiberHome Starter 20 Mbps',
                'kecepatan_mbps' => 20,
                'harga_bulanan'  => 150000,
                'fup_gb'         => 60,
                'deskripsi'      => 'Paket ekonomis untuk 1-2 pengguna. Cocok untuk browsing dan streaming ringan.',
                'is_active'      => true,
            ],
            [
                'nama_paket'     => 'FiberHome Basic 50 Mbps',
                'kecepatan_mbps' => 50,
                'harga_bulanan'  => 250000,
                'fup_gb'         => 120,
                'deskripsi'      => 'Paket seimbang untuk keluarga kecil. Streaming HD dan video call lancar.',
                'is_active'      => true,
            ],
            [
                'nama_paket'     => 'FiberHome Plus 100 Mbps',
                'kecepatan_mbps' => 100,
                'harga_bulanan'  => 350000,
                'fup_gb'         => null,
                'deskripsi'      => 'Paket unlimited untuk keluarga aktif. Tanpa batas FUP, kecepatan tetap stabil.',
                'is_active'      => true,
            ],
            [
                'nama_paket'     => 'FiberHome Pro 200 Mbps',
                'kecepatan_mbps' => 200,
                'harga_bulanan'  => 499000,
                'fup_gb'         => null,
                'deskripsi'      => 'Paket profesional untuk WFH, gaming, dan streaming 4K tanpa gangguan.',
                'is_active'      => true,
            ],
            [
                'nama_paket'     => 'FiberHome Ultra 500 Mbps',
                'kecepatan_mbps' => 500,
                'harga_bulanan'  => 750000,
                'fup_gb'         => null,
                'deskripsi'      => 'Kecepatan super untuk bisnis dan multiple streaming 4K secara bersamaan.',
                'is_active'      => true,
            ],
            [
                'nama_paket'     => 'FiberHome Giga 1 Gbps',
                'kecepatan_mbps' => 1000,
                'harga_bulanan'  => 1200000,
                'fup_gb'         => null,
                'deskripsi'      => 'Paket premium gigabit untuk kantor dan bisnis yang membutuhkan koneksi tertinggi.',
                'is_active'      => true,
            ],
        ];

        foreach ($paketData as $paket) {
            PaketWifi::firstOrCreate(
                ['nama_paket' => $paket['nama_paket']],
                $paket
            );
        }

        $this->command->info('✅ ' . count($paketData) . ' paket WiFi berhasil dibuat.');

        // ── Buat Contoh Layanan untuk User Pertama (jika ada) ─────
        $userPertama = Registrasi::where('is_verified', true)->first();
        $paketBasic  = PaketWifi::where('kecepatan_mbps', 50)->first();

        if ($userPertama && $paketBasic) {
            $layananExisting = LayananPelanggan::where('registrasi_id', $userPertama->id)->first();

            if (!$layananExisting) {
                LayananPelanggan::create([
                    'registrasi_id'       => $userPertama->id,
                    'paket_wifi_id'       => $paketBasic->id,
                    'nomor_pelanggan'     => 'WF-' . date('Y') . '-' . str_pad($userPertama->id, 5, '0', STR_PAD_LEFT),
                    'ssid'                => 'FiberHome_' . strtoupper(substr($userPertama->nama_lengkap, 0, 4)),
                    'status_layanan'      => 'aktif',
                    'tanggal_jatuh_tempo' => now()->addMonth()->startOfMonth(),
                    'tagihan_bulan_ini'   => $paketBasic->harga_bulanan,
                    'tagihan_lunas'       => false,
                    'perangkat_terhubung' => 3,
                    'penggunaan_fup_mb'   => 40960, // 40 GB dari 120 GB FUP
                    'tanggal_aktivasi'    => now()->subMonths(3),
                ]);

                $this->command->info("✅ Contoh layanan WiFi untuk user '{$userPertama->nama_lengkap}' berhasil dibuat.");
            } else {
                $this->command->info("ℹ️ User '{$userPertama->nama_lengkap}' sudah memiliki layanan, skip.");
            }
        } else {
            $this->command->warn('⚠️ Tidak ada user terverifikasi. Contoh layanan tidak dibuat.');
        }
    }
}
