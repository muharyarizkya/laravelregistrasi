<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $table = 'registrasi';

    protected $fillable = [
        'nama_lengkap',
        'nik',
        'nomor_hp',
        'password',
        'foto_profil',
        'foto_rumah',
        'foto_hewan',
        'ktp_pdf',
        'provinsi_id',
        'provinsi_nama',
        'kabupaten_id',
        'kabupaten_nama',
        'kecamatan_id',
        'kecamatan_nama',
        'kelurahan_id',
        'kelurahan_nama',
        'kode_pos',
        'alamat_lengkap',
        'latitude',
        'longitude',
        'otp_code',
        'otp_expires_at',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'otp_code',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'otp_expires_at' => 'datetime',
    ];

    protected $appends = [
        'foto_profil_url',
        'foto_url',
        'foto_rumah_url',
        'foto_hewan_url',
        'is_profile_complete',
        'profile_completeness',
    ];

    public function getFotoProfilUrlAttribute()
    {
        if ($this->foto_profil) {
            return asset('storage/' . $this->foto_profil);
        }
        return null;
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto_profil_url;
    }

    public function getFotoRumahUrlAttribute()
    {
        if ($this->foto_rumah) {
            return asset('storage/' . $this->foto_rumah);
        }
        return null;
    }

    public function getFotoHewanUrlAttribute()
    {
        if ($this->foto_hewan) {
            return asset('storage/' . $this->foto_hewan);
        }
        return null;
    }

    // ─── Profile Completeness ─────────────────────────────────────

    /**
     * Field WAJIB yang harus diisi agar profil dianggap lengkap.
     * Android menggunakan is_profile_complete untuk menentukan
     * navigasi setelah login: Home (true) atau Lengkapi Data (false).
     */
    public function isProfileComplete(): bool
    {
        return !empty($this->nik)
            && !empty($this->nama_lengkap)
            && !empty($this->alamat_lengkap)
            && !empty($this->provinsi_id)
            && !empty($this->kabupaten_id)
            && !empty($this->kecamatan_id)
            && !empty($this->kelurahan_id);
    }

    /**
     * Accessor: true/false apakah profil sudah lengkap (field wajib).
     */
    public function getIsProfileCompleteAttribute(): bool
    {
        return $this->isProfileComplete();
    }

    /**
     * Accessor: detail field mana yang sudah/belum diisi.
     * Berguna untuk menampilkan progress kelengkapan profil di Android.
     */
    public function getProfileCompletenessAttribute(): array
    {
        $fields = [
            'nik'          => ['label' => 'NIK',           'filled' => !empty($this->nik)],
            'nama_lengkap' => ['label' => 'Nama Lengkap',  'filled' => !empty($this->nama_lengkap)],
            'alamat_lengkap'=> ['label' => 'Alamat',       'filled' => !empty($this->alamat_lengkap)],
            'provinsi'     => ['label' => 'Provinsi',      'filled' => !empty($this->provinsi_id)],
            'kabupaten'    => ['label' => 'Kabupaten/Kota','filled' => !empty($this->kabupaten_id)],
            'kecamatan'    => ['label' => 'Kecamatan',     'filled' => !empty($this->kecamatan_id)],
            'kelurahan'    => ['label' => 'Kelurahan',     'filled' => !empty($this->kelurahan_id)],
            'foto_profil'  => ['label' => 'Foto Profil',   'filled' => !empty($this->foto_profil)],
            'koordinat'    => ['label' => 'Koordinat GPS', 'filled' => !empty($this->latitude) && !empty($this->longitude)],
        ];

        $totalFields   = count($fields);
        $filledFields  = collect($fields)->where('filled', true)->count();
        $missingFields = collect($fields)->where('filled', false)->keys()->values()->all();

        return [
            'persentase'      => (int) round(($filledFields / $totalFields) * 100),
            'total_field'     => $totalFields,
            'terisi'          => $filledFields,
            'belum_terisi'    => count($missingFields),
            'field_kurang'    => $missingFields,
            'detail'          => $fields,
        ];
    }

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'kelurahan_id');
    }

    public function layananPelanggan()
    {
        return $this->hasOne(LayananPelanggan::class, 'registrasi_id');
    }

    public function riwayatPembayaran()
    {
        return $this->hasMany(RiwayatPembayaran::class, 'registrasi_id');
    }
}
