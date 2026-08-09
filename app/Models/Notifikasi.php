<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    protected $fillable = [
        'registrasi_id',
        'judul',
        'pesan',
        'tipe',
        'is_read',
        'data_payload',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data_payload' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'registrasi_id');
    }
}
