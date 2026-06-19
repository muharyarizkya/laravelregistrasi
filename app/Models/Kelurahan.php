<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelurahan extends Model
{
    protected $table = 'kelurahan';
    protected $fillable = ['kode', 'kecamatan_id', 'nama', 'kode_pos'];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function registrasi()
    {
        return $this->hasMany(Registrasi::class, 'kelurahan_id');
    }
}
