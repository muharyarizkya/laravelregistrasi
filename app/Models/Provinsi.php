<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    protected $table = 'provinsi';
    protected $fillable = ['kode', 'nama'];

    public function kabupaten()
    {
        return $this->hasMany(Kabupaten::class, 'provinsi_id');
    }

    public function registrasi()
    {
        return $this->hasMany(Registrasi::class, 'provinsi_id');
    }
}
