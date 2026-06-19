<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    /**
     * GET /api/wilayah/provinsi
     * Ambil semua provinsi
     */
    public function provinsi()
    {
        $data = Provinsi::orderBy('nama')->get(['id', 'kode', 'nama']);

        return response()->json([
            'status'  => true,
            'message' => 'Data provinsi berhasil diambil',
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/wilayah/kabupaten/{provinsi_id}
     * Ambil kabupaten berdasarkan provinsi
     */
    public function kabupaten($provinsi_id)
    {
        $provinsi = Provinsi::find($provinsi_id);

        if (!$provinsi) {
            return response()->json([
                'status'  => false,
                'message' => 'Provinsi tidak ditemukan',
            ], 404);
        }

        $data = Kabupaten::where('provinsi_id', $provinsi_id)
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama']);

        return response()->json([
            'status'  => true,
            'message' => 'Data kabupaten berhasil diambil',
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/wilayah/kecamatan/{kabupaten_id}
     * Ambil kecamatan berdasarkan kabupaten
     */
    public function kecamatan($kabupaten_id)
    {
        $kabupaten = Kabupaten::find($kabupaten_id);

        if (!$kabupaten) {
            return response()->json([
                'status'  => false,
                'message' => 'Kabupaten tidak ditemukan',
            ], 404);
        }

        $data = Kecamatan::where('kabupaten_id', $kabupaten_id)
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama']);

        return response()->json([
            'status'  => true,
            'message' => 'Data kecamatan berhasil diambil',
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/wilayah/kelurahan/{kecamatan_id}
     * Ambil kelurahan berdasarkan kecamatan
     */
    public function kelurahan($kecamatan_id)
    {
        $kecamatan = Kecamatan::find($kecamatan_id);

        if (!$kecamatan) {
            return response()->json([
                'status'  => false,
                'message' => 'Kecamatan tidak ditemukan',
            ], 404);
        }

        $data = Kelurahan::where('kecamatan_id', $kecamatan_id)
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama', 'kode_pos']);

        return response()->json([
            'status'  => true,
            'message' => 'Data kelurahan berhasil diambil',
            'data'    => $data,
        ]);
    }
}
