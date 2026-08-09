<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananPelanggan extends Model
{
    protected $table = 'layanan_pelanggan';

    protected $fillable = [
        'registrasi_id',
        'paket_wifi_id',
        'nomor_pelanggan',
        'ssid',
        'status_layanan',
        'tanggal_jatuh_tempo',
        'tagihan_bulan_ini',
        'tagihan_lunas',
        'perangkat_terhubung',
        'penggunaan_fup_mb',
        'tanggal_aktivasi',
        'catatan',
    ];

    protected $casts = [
        'tagihan_lunas'       => 'boolean',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_aktivasi'    => 'date',
        'tagihan_bulan_ini'   => 'float',
        'penggunaan_fup_mb'   => 'integer',
        'perangkat_terhubung' => 'integer',
    ];

    protected $appends = [
        'persentase_fup',
        'status_label',
        'tagihan_formatted',
        'kecepatan_formatted',
    ];

    // ─── Relasi ───────────────────────────────────────────────────

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'registrasi_id');
    }

    public function paketWifi()
    {
        return $this->belongsTo(PaketWifi::class, 'paket_wifi_id');
    }

    public function riwayatPembayaran()
    {
        return $this->hasMany(RiwayatPembayaran::class, 'layanan_pelanggan_id')
            ->orderBy('created_at', 'desc');
    }

    // ─── Computed Attributes ──────────────────────────────────────

    /**
     * Persentase penggunaan FUP (0-100), null jika paket unlimited
     */
    public function getPersentaseFupAttribute(): ?float
    {
        if (!$this->paketWifi || !$this->paketWifi->fup_gb) {
            return null; // Unlimited
        }

        $fupMbTotal = $this->paketWifi->fup_gb * 1024;
        $persentase = ($this->penggunaan_fup_mb / $fupMbTotal) * 100;

        return min(round($persentase, 1), 100.0);
    }

    /**
     * Label status layanan dalam Bahasa Indonesia
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_layanan) {
            'aktif'    => 'Aktif',
            'nonaktif' => 'Nonaktif',
            'suspend'  => 'Disuspend',
            default    => 'Tidak Diketahui',
        };
    }

    /**
     * Format tagihan ke format Rupiah
     */
    public function getTagihanFormattedAttribute(): string
    {
        if ($this->tagihan_bulan_ini === null) {
            return 'Rp 0';
        }
        return 'Rp ' . number_format($this->tagihan_bulan_ini, 0, ',', '.');
    }

    /**
     * Format kecepatan internet
     */
    public function getKecepatanFormattedAttribute(): string
    {
        if (!$this->paketWifi) {
            return '-';
        }
        $kecepatan = $this->paketWifi->kecepatan_mbps;
        return $kecepatan >= 1000
            ? ($kecepatan / 1000) . ' Gbps'
            : $kecepatan . ' Mbps';
    }
}
