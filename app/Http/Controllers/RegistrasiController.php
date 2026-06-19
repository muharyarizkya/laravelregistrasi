<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegistrasiController extends Controller
{
    /**
     * GET /api/registrasi
     * Ambil semua data registrasi
     */
    public function index()
    {
        $data = Registrasi::with(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data registrasi berhasil diambil',
            'data'    => $data,
        ]);
    }

    /**
     * POST /api/registrasi
     * Simpan data registrasi baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap'  => 'required|string|max:150',
            'nik'           => 'required|digits:16|unique:registrasi,nik',
            'nomor_hp'      => 'required|string|min:8|max:15',
            'provinsi_id'   => 'nullable|exists:provinsi,id',
            'kabupaten_id'  => 'nullable|exists:kabupaten,id',
            'kecamatan_id'  => 'nullable|exists:kecamatan,id',
            'kelurahan_id'  => 'nullable|exists:kelurahan,id',
            'kode_pos'      => 'nullable|string|max:10',
            'alamat_lengkap'=> 'required|string',
        ], [
            'nama_lengkap.required'   => 'Nama lengkap wajib diisi.',
            'nik.required'            => 'NIK wajib diisi.',
            'nik.digits'              => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'              => 'NIK sudah terdaftar.',
            'nomor_hp.required'       => 'Nomor HP wajib diisi.',
            'nomor_hp.min'            => 'Nomor HP minimal 8 karakter.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Ambil nama wilayah otomatis dari database jika id tersedia
        $provinsiNama  = null;
        $kabupatenNama = null;
        $kecamatanNama = null;
        $kelurahanNama = null;
        $kodePos       = $request->kode_pos;

        if ($request->provinsi_id) {
            $provinsiNama = optional(Provinsi::find($request->provinsi_id))->nama;
        }
        if ($request->kabupaten_id) {
            $kabupatenNama = optional(Kabupaten::find($request->kabupaten_id))->nama;
        }
        if ($request->kecamatan_id) {
            $kecamatanNama = optional(Kecamatan::find($request->kecamatan_id))->nama;
        }
        if ($request->kelurahan_id) {
            $kelurahanObj = Kelurahan::find($request->kelurahan_id);
            if ($kelurahanObj) {
                $kelurahanNama = $kelurahanObj->nama;
                // Jika request tidak mengirim kode pos secara spesifik, ambil otomatis dari kelurahan database
                if (empty($kodePos)) {
                    $kodePos = $kelurahanObj->kode_pos;
                }
            }
        }

        // Jika user mengetik manual nama wilayah (tidak pakai id)
        if ($request->filled('provinsi_nama'))  $provinsiNama  = $request->provinsi_nama;
        if ($request->filled('kabupaten_nama')) $kabupatenNama = $request->kabupaten_nama;
        if ($request->filled('kecamatan_nama')) $kecamatanNama = $request->kecamatan_nama;
        if ($request->filled('kelurahan_nama')) $kelurahanNama = $request->kelurahan_nama;

        $registrasi = Registrasi::create([
            'nama_lengkap'   => $request->nama_lengkap,
            'nik'            => $request->nik,
            'nomor_hp'       => $request->nomor_hp,
            'provinsi_id'    => $request->provinsi_id,
            'provinsi_nama'  => $provinsiNama,
            'kabupaten_id'   => $request->kabupaten_id,
            'kabupaten_nama' => $kabupatenNama,
            'kecamatan_id'   => $request->kecamatan_id,
            'kecamatan_nama' => $kecamatanNama,
            'kelurahan_id'   => $request->kelurahan_id,
            'kelurahan_nama' => $kelurahanNama,
            'kode_pos'       => $kodePos,
            'alamat_lengkap' => $request->alamat_lengkap,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Registrasi berhasil disimpan',
            'data'    => $registrasi,
        ], 201);
    }

    /**
     * GET /api/registrasi/{id}
     * Detail registrasi berdasarkan ID
     */
    public function show($id)
    {
        $registrasi = Registrasi::with(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'])->find($id);

        if (!$registrasi) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data registrasi berhasil diambil',
            'data'    => $registrasi,
        ]);
    }

    /**
     * GET /api/registrasi/nik/{nik}
     * Cek apakah NIK sudah terdaftar
     */
    public function cekNik($nik)
    {
        $exists = Registrasi::where('nik', $nik)->exists();

        return response()->json([
            'status'     => true,
            'terdaftar'  => $exists,
            'message'    => $exists ? 'NIK sudah terdaftar' : 'NIK belum terdaftar',
        ]);
    }

    /**
     * PUT /api/registrasi/{id}
     * Update data registrasi
     */
    public function update(Request $request, $id)
    {
        $registrasi = Registrasi::find($id);

        if (!$registrasi) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_lengkap'  => 'required|string|max:150',
            'nik'           => 'required|digits:16|unique:registrasi,nik,' . $id,
            'nomor_hp'      => 'required|string|min:8|max:15',
            'provinsi_id'   => 'nullable|exists:provinsi,id',
            'kabupaten_id'  => 'nullable|exists:kabupaten,id',
            'kecamatan_id'  => 'nullable|exists:kecamatan,id',
            'kelurahan_id'  => 'nullable|exists:kelurahan,id',
            'kode_pos'      => 'nullable|string|max:10',
            'alamat_lengkap'=> 'required|string',
        ], [
            'nama_lengkap.required'   => 'Nama lengkap wajib diisi.',
            'nik.required'            => 'NIK wajib diisi.',
            'nik.digits'              => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'              => 'NIK sudah terdaftar.',
            'nomor_hp.required'       => 'Nomor HP wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $provinsiNama  = $registrasi->provinsi_nama;
        $kabupatenNama = $registrasi->kabupaten_nama;
        $kecamatanNama = $registrasi->kecamatan_nama;
        $kelurahanNama = $registrasi->kelurahan_nama;
        $kodePos       = $request->filled('kode_pos') ? $request->kode_pos : $registrasi->kode_pos;

        if ($request->provinsi_id) {
            $provinsiNama = optional(Provinsi::find($request->provinsi_id))->nama;
        }
        if ($request->kabupaten_id) {
            $kabupatenNama = optional(Kabupaten::find($request->kabupaten_id))->nama;
        }
        if ($request->kecamatan_id) {
            $kecamatanNama = optional(Kecamatan::find($request->kecamatan_id))->nama;
        }
        if ($request->kelurahan_id) {
            $kelurahanObj = Kelurahan::find($request->kelurahan_id);
            if ($kelurahanObj) {
                $kelurahanNama = $kelurahanObj->nama;
                if (!$request->filled('kode_pos')) {
                    $kodePos = $kelurahanObj->kode_pos;
                }
            }
        }

        if ($request->filled('provinsi_nama'))  $provinsiNama  = $request->provinsi_nama;
        if ($request->filled('kabupaten_nama')) $kabupatenNama = $request->kabupaten_nama;
        if ($request->filled('kecamatan_nama')) $kecamatanNama = $request->kecamatan_nama;
        if ($request->filled('kelurahan_nama')) $kelurahanNama = $request->kelurahan_nama;

        $registrasi->update([
            'nama_lengkap'   => $request->nama_lengkap,
            'nik'            => $request->nik,
            'nomor_hp'       => $request->nomor_hp,
            'provinsi_id'    => $request->provinsi_id,
            'provinsi_nama'  => $provinsiNama,
            'kabupaten_id'   => $request->kabupaten_id,
            'kabupaten_nama' => $kabupatenNama,
            'kecamatan_id'   => $request->kecamatan_id,
            'kecamatan_nama' => $kecamatanNama,
            'kelurahan_id'   => $request->kelurahan_id,
            'kelurahan_nama' => $kelurahanNama,
            'kode_pos'       => $kodePos,
            'alamat_lengkap' => $request->alamat_lengkap,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Data registrasi berhasil diperbarui',
            'data'    => $registrasi,
        ]);
    }

    /**
     * DELETE /api/registrasi/{id}
     * Hapus data registrasi
     */
    public function destroy($id)
    {
        $registrasi = Registrasi::find($id);

        if (!$registrasi) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $registrasi->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data registrasi berhasil dihapus',
        ]);
    }
}
