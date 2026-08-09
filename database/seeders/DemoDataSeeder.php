<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengumuman;
use App\Models\PaketWifi;
use App\Models\Notifikasi;
use App\Models\Registrasi;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengumuman Sample
        Pengumuman::firstOrCreate(['judul' => 'Jadwal Pemeliharaan Jaringan Berkala'], [
            'ringkasan'    => 'Pemeliharaan jaringan rutin di wilayah Sulawesi Selatan & sekitarnya.',
            'isi'          => 'Pelanggan Yth, Kami akan melakukan pemeliharaan infrastruktur jaringan fiber optik pada tanggal 10 Agustus 2026 pukul 01:00 - 04:00 WITA. Selama rentang waktu ini, kemungkinan koneksi akan mengalami penurunan kualitas secara sementara. Mohon maaf atas ketidaknyamanannya.',
            'tipe'         => 'maintenance',
            'gambar_url'   => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800',
            'is_active'    => true,
            'published_at' => now(),
        ]);

        Pengumuman::firstOrCreate(['judul' => 'Promo Upgrade Kecepatan Internet 100 Mbps!'], [
            'ringkasan'    => 'Nikmati promo diskon 20% biaya bulanan untuk upgrade ke Paket Super Speed.',
            'isi'          => 'Khusus bulan ini, dapatkan potongan harga dan kebebasan bandwidth hingga 100 Mbps dengan biaya yang terjangkau. Klik menu Upgrade Paket sekarang juga untuk melakukan perubahan paket tanpa biaya pasang baru!',
            'tipe'         => 'promo',
            'gambar_url'   => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800',
            'is_active'    => true,
            'published_at' => now()->subDays(2),
        ]);

        Pengumuman::firstOrCreate(['judul' => 'Fitur Baru: Live Chat Admin & Tiket Laporan'], [
            'ringkasan'    => 'Kini Anda dapat berkonsultasi langsung dengan Tim CS & pantau perbaikan via aplikasi.',
            'isi'          => 'Aplikasi Registrasi Mobile kini mendukung fitur Live Chat CS real-time dan Pelaporan Gangguan terintegrasi. Anda tidak perlu lagi keluar dari aplikasi untuk menghubungi tim dukungan kami.',
            'tipe'         => 'info',
            'gambar_url'   => 'https://images.unsplash.com/photo-1534536281715-e28d76689b4d?w=800',
            'is_active'    => true,
            'published_at' => now()->subDays(5),
        ]);

        // 2. Sample Notifikasi untuk registrasi teratas jika ada
        $user = Registrasi::first();
        if ($user) {
            Notifikasi::firstOrCreate(['registrasi_id' => $user->id, 'judul' => 'Selamat Datang di Layanan WiFi Mobile'], [
                'pesan'        => 'Terima kasih telah menggunakan aplikasi registrasi & kontrol WiFi. Pantau tagihan dan koneksi Anda di sini.',
                'tipe'         => 'info',
                'is_read'      => false,
            ]);

            Notifikasi::firstOrCreate(['registrasi_id' => $user->id, 'judul' => 'Tagihan Bulan Ini Siap Dibayar'], [
                'pesan'        => 'Tagihan internet periode bulan ini telah diterbitkan. Silakan lakukan pembayaran sebelum tanggal jatuh tempo.',
                'tipe'         => 'tagihan',
                'is_read'      => false,
            ]);

            Notifikasi::firstOrCreate(['registrasi_id' => $user->id, 'judul' => 'Penawaran Khusus Upgrade Paket'], [
                'pesan'        => 'Dapatkan kecepatan hingga 200 Mbps dengan harga spesial. Cek menu Upgrade Paket sekarang!',
                'tipe'         => 'promo',
                'is_read'      => true,
            ]);
        }
    }
}
