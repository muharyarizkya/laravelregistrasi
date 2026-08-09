<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\LayananPelanggan;
use App\Models\RiwayatPembayaran;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * GET /api/home
     * Halaman utama: data ringkasan layanan WiFi pelanggan
     */
    public function index(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        /** @var Registrasi $user */
        $user = Registrasi::with([
            'provinsi',
            'kabupaten',
            'kecamatan',
            'kelurahan',
        ])->find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        // ── Data Layanan Aktif ────────────────────────────────────
        $layanan = LayananPelanggan::with(['paketWifi'])
            ->where('registrasi_id', $userId)
            ->first();

        // ── Riwayat Pembayaran Terbaru (5 transaksi) ─────────────
        $riwayatPembayaran = [];
        if ($layanan) {
            $riwayatPembayaran = RiwayatPembayaran::where('registrasi_id', $userId)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id'               => $item->id,
                        'nomor_transaksi'  => $item->nomor_transaksi,
                        'jumlah'           => $item->jumlah,
                        'jumlah_formatted' => $item->jumlah_formatted,
                        'status'           => $item->status,
                        'metode_pembayaran'=> $item->metode_pembayaran,
                        'periode_bulan'    => $item->periode_bulan?->format('Y-m-d'),
                        'periode_label'    => optional($item->periode_bulan)->format('F Y'),
                        'dibayar_pada'     => $item->dibayar_pada?->toIso8601String(),
                        'keterangan'       => $item->keterangan,
                    ];
                });
        }

        // ── Lokasi Pemasangan (dari data registrasi) ──────────────
        $lokasiPemasangan = null;
        if ($user->latitude && $user->longitude) {
            $lokasiPemasangan = [
                'latitude'       => (float) $user->latitude,
                'longitude'      => (float) $user->longitude,
                'alamat_lengkap' => $user->alamat_lengkap,
                'kelurahan'      => $user->kelurahan_nama,
                'kecamatan'      => $user->kecamatan_nama,
                'kabupaten'      => $user->kabupaten_nama,
                'provinsi'       => $user->provinsi_nama,
                'kode_pos'       => $user->kode_pos,
                'alamat_display' => implode(', ', array_filter([
                    $user->alamat_lengkap,
                    $user->kelurahan_nama,
                    $user->kecamatan_nama,
                    $user->kabupaten_nama,
                    $user->provinsi_nama,
                    $user->kode_pos,
                ])),
            ];
        }

        // ── Unread Notification Badge Count ────────────────────────
        $unreadNotifCount = \App\Models\Notifikasi::where('registrasi_id', $userId)
            ->where('is_read', false)
            ->count();

        // ── Pengumuman Aktif Terbaru ─────────────────────────────
        $pengumumanTerbaru = \App\Models\Pengumuman::where('is_active', true)
            ->orderBy('published_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        // ── Build Response ─────────────────────────────────────────
        $data = [
            // Info pengguna (ringkasan untuk header Home)
            'pelanggan' => [
                'id'              => $user->id,
                'nama_lengkap'    => $user->nama_lengkap,
                'nomor_hp'        => $user->nomor_hp,
                'foto_profil_url' => $user->foto_profil_url,
            ],

            // Badge Notifikasi Belum Dibaca
            'unread_notification_count' => $unreadNotifCount,

            // Status layanan WiFi
            'layanan' => $layanan ? [
                'id'                   => $layanan->id,
                'nomor_pelanggan'      => $layanan->nomor_pelanggan,
                'status_layanan'       => $layanan->status_layanan,
                'status_label'         => $layanan->status_label,
                'ssid'                 => $layanan->ssid ?? 'Arya_WiFi',
                'status_router'        => 'Online',
                'terakhir_online'      => now()->format('d F Y, H:i'),
                'perangkat_terhubung'  => $layanan->perangkat_terhubung,
                'tanggal_aktivasi'     => $layanan->tanggal_aktivasi?->format('Y-m-d'),
                'tanggal_jatuh_tempo'  => $layanan->tanggal_jatuh_tempo?->format('Y-m-d'),
                'tanggal_jatuh_tempo_display' => $layanan->tanggal_jatuh_tempo
                    ? $layanan->tanggal_jatuh_tempo->format('d F Y')
                    : '25 Agustus 2026',
                'tagihan_bulan_ini'    => $layanan->tagihan_bulan_ini,
                'tagihan_formatted'    => $layanan->tagihan_formatted,
                'tagihan_lunas'        => $layanan->tagihan_lunas,
                // FUP
                'penggunaan_fup_mb'    => $layanan->penggunaan_fup_mb,
                'penggunaan_fup_gb'    => round($layanan->penggunaan_fup_mb / 1024, 2),
                'persentase_fup'       => $layanan->persentase_fup,
                // Paket
                'paket' => $layanan->paketWifi ? [
                    'id'             => $layanan->paketWifi->id,
                    'nama_paket'     => $layanan->paketWifi->nama_paket,
                    'kecepatan_mbps' => $layanan->paketWifi->kecepatan_mbps,
                    'kecepatan_formatted' => $layanan->kecepatan_formatted,
                    'harga_bulanan'  => $layanan->paketWifi->harga_bulanan,
                    'harga_formatted'=> 'Rp ' . number_format($layanan->paketWifi->harga_bulanan, 0, ',', '.'),
                    'fup_gb'         => $layanan->paketWifi->fup_gb,
                    'fup_label'      => $layanan->paketWifi->fup_gb
                        ? $layanan->paketWifi->fup_gb . ' GB'
                        : 'Unlimited',
                    'deskripsi'      => $layanan->paketWifi->deskripsi,
                ] : null,
            ] : null,

            // Pengumuman Admin Terbaru
            'pengumuman' => $pengumumanTerbaru ? [
                'id'        => $pengumumanTerbaru->id,
                'judul'     => $pengumumanTerbaru->judul,
                'ringkasan' => $pengumumanTerbaru->ringkasan ?? $pengumumanTerbaru->isi,
                'isi'       => $pengumumanTerbaru->isi,
                'tipe'      => $pengumumanTerbaru->tipe,
                'gambar_url'=> $pengumumanTerbaru->gambar_url,
                'tanggal'   => optional($pengumumanTerbaru->published_at ?? $pengumumanTerbaru->created_at)->format('Y-m-d'),
            ] : [
                'id'        => 1,
                'judul'     => 'Pengumuman Sistem',
                'ringkasan' => 'Selamat datang di Layanan WiFi Mobile.',
                'isi'       => 'Selamat datang di Layanan WiFi Mobile. Pantau status koneksi dan tagihan Anda di sini.',
                'tipe'      => 'info',
                'gambar_url'=> null,
                'tanggal'   => now()->format('Y-m-d'),
            ],

            // Riwayat pembayaran terbaru
            'riwayat_pembayaran' => $riwayatPembayaran,

            // Lokasi pemasangan WiFi
            'lokasi_pemasangan' => $lokasiPemasangan,

            // Meta informasi untuk client
            'has_layanan' => $layanan !== null,
        ];

        return response()->json([
            'status'  => true,
            'message' => 'Data home berhasil diambil',
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/home/tagihan
     * Detail tagihan & riwayat pembayaran lengkap
     */
    public function tagihan(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $layanan = LayananPelanggan::where('registrasi_id', $userId)->first();

        if (!$layanan) {
            return response()->json([
                'status'  => false,
                'message' => 'Layanan tidak ditemukan',
            ], 404);
        }

        $riwayat = RiwayatPembayaran::where('registrasi_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'status'  => true,
            'message' => 'Data tagihan berhasil diambil',
            'data'    => [
                'tagihan_aktif' => [
                    'nomor_pelanggan'  => $layanan->nomor_pelanggan,
                    'jumlah'           => $layanan->tagihan_bulan_ini,
                    'jumlah_formatted' => $layanan->tagihan_formatted,
                    'jatuh_tempo'      => $layanan->tanggal_jatuh_tempo?->format('Y-m-d'),
                    'jatuh_tempo_display' => $layanan->tanggal_jatuh_tempo
                        ? $layanan->tanggal_jatuh_tempo->format('d F Y')
                        : null,
                    'lunas'            => $layanan->tagihan_lunas,
                ],
                'riwayat' => $riwayat,
            ],
        ]);
    }

    /**
     * POST /api/home/bayar
     * Catat pembayaran tagihan
     */
    public function bayar(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $layanan = LayananPelanggan::where('registrasi_id', $userId)->first();

        if (!$layanan) {
            return response()->json([
                'status'  => false,
                'message' => 'Layanan tidak ditemukan',
            ], 404);
        }

        if ($layanan->tagihan_lunas) {
            return response()->json([
                'status'  => false,
                'message' => 'Tagihan bulan ini sudah dilunasi',
            ], 400);
        }

        // Catat transaksi
        $transaksi = RiwayatPembayaran::create([
            'layanan_pelanggan_id' => $layanan->id,
            'registrasi_id'        => $userId,
            'nomor_transaksi'      => RiwayatPembayaran::generateNomorTransaksi(),
            'jumlah'               => $layanan->tagihan_bulan_ini,
            'status'               => 'sukses',
            'metode_pembayaran'    => $request->input('metode_pembayaran', 'Transfer Bank'),
            'keterangan'           => $request->input('keterangan', 'Pembayaran tagihan WiFi'),
            'periode_bulan'        => now()->startOfMonth()->format('Y-m-d'),
            'dibayar_pada'         => now(),
        ]);

        // Tandai tagihan lunas
        $layanan->update([
            'tagihan_lunas' => true,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Pembayaran berhasil dicatat',
            'data'    => [
                'nomor_transaksi'  => $transaksi->nomor_transaksi,
                'jumlah'           => $transaksi->jumlah,
                'jumlah_formatted' => $transaksi->jumlah_formatted,
                'dibayar_pada'     => $transaksi->dibayar_pada->toIso8601String(),
            ],
        ]);
    }

    /**
     * POST /api/home/lapor-gangguan
     * Catat laporan gangguan (placeholder — bisa dikembangkan)
     */
    public function laporGangguan(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $layanan = LayananPelanggan::where('registrasi_id', $userId)->first();

        if (!$layanan) {
            return response()->json([
                'status'  => false,
                'message' => 'Layanan tidak ditemukan untuk melaporkan gangguan',
            ], 404);
        }

        $deskripsi = $request->input('deskripsi', 'Gangguan tidak dispesifikasi');

        // Untuk saat ini, catat di log. Bisa dikembangkan ke tabel tiket_gangguan.
        \Illuminate\Support\Facades\Log::info("Laporan Gangguan dari pelanggan #{$layanan->nomor_pelanggan}: {$deskripsi}");

        return response()->json([
            'status'  => true,
            'message' => 'Laporan gangguan berhasil dikirim. Tim teknis kami akan segera menghubungi Anda.',
            'data'    => [
                'nomor_pelanggan' => $layanan->nomor_pelanggan,
                'deskripsi'       => $deskripsi,
                'waktu_lapor'     => now()->toIso8601String(),
                'estimasi_respon' => '1x24 jam kerja',
            ],
        ]);
    }
}
