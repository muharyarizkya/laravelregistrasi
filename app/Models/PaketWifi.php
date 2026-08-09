<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketWifi extends Model
{
    protected $table = 'paket_wifi';

    protected $fillable = [
        'nama_paket',
        'kecepatan_mbps',
        'harga_bulanan',
        'fup_gb',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'harga_bulanan'  => 'float',
        'kecepatan_mbps' => 'integer',
        'fup_gb'         => 'integer',
    ];

    public function layananPelanggan()
    {
        return $this->hasMany(LayananPelanggan::class, 'paket_wifi_id');
    }
}
