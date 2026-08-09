<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketGangguan extends Model
{
    use HasFactory;

    protected $table = 'tiket_gangguan';

    protected $fillable = [
        'registrasi_id',
        'nomor_tiket',
        'kategori',
        'deskripsi',
        'status',
        'prioritas',
        'foto_lampiran',
        'catatan_admin',
        'selesai_pada',
    ];

    protected $casts = [
        'selesai_pada' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'registrasi_id');
    }

    public static function generateNomorTiket()
    {
        $prefix = 'TKT-' . date('Ymd') . '-';
        $last = self::where('nomor_tiket', 'LIKE', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $lastNum = (int) substr($last->nomor_tiket, -4);
            $nextNum = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '0001';
        }

        return $prefix . $nextNum;
    }
}
