<?php

namespace App\Http\Controllers;

use App\Models\PaketWifi;
use App\Models\LayananPelanggan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class PaketWifiController extends Controller
{
    /**
     * GET /api/paket-wifi
     * Mengambil daftar seluruh paket internet aktif yang bisa dipilih/upgrade.
     */
    public function index()
    {
        $paketList = PaketWifi::where('is_active', true)
            ->orderBy('harga_bulanan', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id'                  => $item->id,
                    'nama_paket'          => $item->nama_paket,
                    'kecepatan_mbps'      => $item->kecepatan_mbps,
                    'kecepatan_formatted' => $item->kecepatan_mbps . ' Mbps',
                    'harga_bulanan'       => $item->harga_bulanan,
                    'harga_formatted'     => 'Rp ' . number_format($item->harga_bulanan, 0, ',', '.'),
                    'fup_gb'              => $item->fup_gb,
                    'fup_label'           => $item->fup_gb ? $item->fup_gb . ' GB' : 'Unlimited',
                    'deskripsi'           => $item->deskripsi,
                    'is_active'           => $item->is_active,
                ];
            });

        return response()->json([
            'status'  => true,
            'message' => 'Daftar paket internet berhasil diambil',
            'data'    => $paketList,
        ]);
    }

    /**
     * POST /api/paket-wifi/upgrade
     * Mengajukan upgrade/downgrade paket internet pelanggan.
     */
    public function upgrade(Request $request)
    {
        $request->validate([
            'paket_wifi_id' => 'required|exists:paket_wifi,id',
        ]);

        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $paketBaru = PaketWifi::find($request->paket_wifi_id);

        $layanan = LayananPelanggan::where('registrasi_id', $userId)->first();
        if (!$layanan) {
            $user = \App\Models\Registrasi::find($userId);
            $namaClean = $user ? strtoupper(substr($user->nama_lengkap, 0, 4)) : 'USER';

            $layanan = LayananPelanggan::create([
                'registrasi_id'       => $userId,
                'paket_wifi_id'       => $paketBaru->id,
                'nomor_pelanggan'     => 'WF-' . date('Y') . '-' . str_pad($userId, 5, '0', STR_PAD_LEFT),
                'ssid'                => 'FiberHome_' . $namaClean,
                'status_layanan'      => 'aktif',
                'tanggal_jatuh_tempo' => now()->addMonth()->startOfMonth(),
                'tagihan_bulan_ini'   => $paketBaru->harga_bulanan,
                'tagihan_lunas'       => true,
                'perangkat_terhubung' => 1,
                'penggunaan_fup_mb'   => 0,
                'tanggal_aktivasi'    => now(),
            ]);

            // Catat pembayaran pembelian paket baru ke riwayat & pendapatan
            \App\Models\RiwayatPembayaran::create([
                'layanan_pelanggan_id' => $layanan->id,
                'registrasi_id'        => $userId,
                'nomor_transaksi'      => \App\Models\RiwayatPembayaran::generateNomorTransaksi(),
                'jumlah'               => $paketBaru->harga_bulanan,
                'status'               => 'sukses',
                'metode_pembayaran'    => $request->input('metode_pembayaran', 'Saldo / E-Wallet'),
                'keterangan'           => "Pembelian paket awal: {$paketBaru->nama_paket}",
                'periode_bulan'        => now()->startOfMonth()->format('Y-m-d'),
                'dibayar_pada'         => now(),
            ]);

            Notifikasi::create([
                'registrasi_id' => $userId,
                'judul'         => 'Pendaftaran Layanan Berhasil',
                'pesan'         => "Selamat! Pendaftaran layanan WiFi Anda dengan paket {$paketBaru->nama_paket} ({$paketBaru->kecepatan_mbps} Mbps) telah berhasil.",
                'tipe'          => 'promo',
            ]);

            return response()->json([
                'status'  => true,
                'message' => "Pembelian paket {$paketBaru->nama_paket} berhasil diproses",
                'data'    => [
                    'nama_paket'     => $paketBaru->nama_paket,
                    'kecepatan_mbps' => $paketBaru->kecepatan_mbps,
                    'harga_bulanan'  => $paketBaru->harga_bulanan,
                    'harga_formatted'=> 'Rp ' . number_format($paketBaru->harga_bulanan, 0, ',', '.'),
                ],
            ]);
        }

        if ($layanan->paket_wifi_id == $paketBaru->id) {
            return response()->json([
                'status'  => false,
                'message' => 'Anda sudah berlangganan paket ini',
            ], 400);
        }

        // Catat/Update paket layanan
        $layanan->update([
            'paket_wifi_id'      => $paketBaru->id,
            'tagihan_bulan_ini'  => $paketBaru->harga_bulanan,
            'tagihan_lunas'      => true,
        ]);

        // Catat pembayaran perubahan / upgrade paket ke riwayat & pendapatan
        \App\Models\RiwayatPembayaran::create([
            'layanan_pelanggan_id' => $layanan->id,
            'registrasi_id'        => $userId,
            'nomor_transaksi'      => \App\Models\RiwayatPembayaran::generateNomorTransaksi(),
            'jumlah'               => $paketBaru->harga_bulanan,
            'status'               => 'sukses',
            'metode_pembayaran'    => $request->input('metode_pembayaran', 'Saldo / E-Wallet'),
            'keterangan'           => "Upgrade / Ubah paket ke {$paketBaru->nama_paket}",
            'periode_bulan'        => now()->startOfMonth()->format('Y-m-d'),
            'dibayar_pada'         => now(),
        ]);

        // Buat notifikasi otomatis
        Notifikasi::create([
            'registrasi_id' => $userId,
            'judul'         => 'Perubahan Paket Berhasil',
            'pesan'         => "Paket internet Anda berhasil diperbarui menjadi {$paketBaru->nama_paket} ({$paketBaru->kecepatan_mbps} Mbps).",
            'tipe'          => 'promo',
        ]);

        return response()->json([
            'status'  => true,
            'message' => "Permintaan ubah paket ke {$paketBaru->nama_paket} berhasil diproses",
            'data'    => [
                'nama_paket'     => $paketBaru->nama_paket,
                'kecepatan_mbps' => $paketBaru->kecepatan_mbps,
                'harga_bulanan'  => $paketBaru->harga_bulanan,
                'harga_formatted'=> 'Rp ' . number_format($paketBaru->harga_bulanan, 0, ',', '.'),
            ],
        ]);
    }
}
