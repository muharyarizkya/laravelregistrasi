<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RiwayatPembayaran extends Model
{
    protected $table = 'riwayat_pembayaran';

    protected $fillable = [
        'layanan_pelanggan_id',
        'registrasi_id',
        'nomor_transaksi',
        'jumlah',
        'status',
        'metode_pembayaran',
        'keterangan',
        'periode_bulan',
        'dibayar_pada',
    ];

    protected $casts = [
        'jumlah'       => 'float',
        'periode_bulan' => 'date',
        'dibayar_pada'  => 'datetime',
    ];

    protected $appends = [
        'jumlah_formatted',
        'periode_label',
    ];

    // ─── Relasi ───────────────────────────────────────────────────

    public function layananPelanggan()
    {
        return $this->belongsTo(LayananPelanggan::class, 'layanan_pelanggan_id');
    }

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'registrasi_id');
    }

    // ─── Computed Attributes ──────────────────────────────────────

    public function getJumlahFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    public function getPeriodeLabelAttribute(): string
    {
        if (!$this->periode_bulan) {
            return '-';
        }
        return $this->periode_bulan->translatedFormat('F Y');
    }

    // ─── Static Helper ────────────────────────────────────────────

    /**
     * Generate nomor transaksi unik
     */
    public static function generateNomorTransaksi(): string
    {
        do {
            $nomor = 'TRX-' . strtoupper(Str::random(8)) . '-' . date('Ymd');
        } while (self::where('nomor_transaksi', $nomor)->exists());

        return $nomor;
    }
}
