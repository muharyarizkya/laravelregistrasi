<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Exception;

class ProfileController extends Controller
{
    /**
     * Get profile logged in user (GET /api/profile)
     */
    public function show(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::with(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'])->find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data profil berhasil diambil',
            'user'    => $user,
        ]);
    }

    /**
     * Update profile data (POST/PUT /api/profile)
     */
    public function update(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_lengkap'   => 'nullable|string|max:255',
            'nik'            => 'nullable|string|max:16|unique:registrasi,nik,' . $user->id,
            'provinsi_id'    => 'nullable|integer|exists:provinsi,id',
            'provinsi_nama'  => 'nullable|string',
            'kabupaten_id'   => 'nullable|integer|exists:kabupaten,id',
            'kabupaten_nama' => 'nullable|string',
            'kecamatan_id'   => 'nullable|integer|exists:kecamatan,id',
            'kecamatan_nama' => 'nullable|string',
            'kelurahan_id'   => 'nullable|integer|exists:kelurahan,id',
            'kelurahan_nama' => 'nullable|string',
            'kode_pos'       => 'nullable|string|max:10',
            'alamat_lengkap' => 'nullable|string',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
        ], [
            'nik.unique'          => 'NIK sudah digunakan oleh pengguna lain.',
            'provinsi_id.exists'  => 'Provinsi tidak valid.',
            'kabupaten_id.exists' => 'Kabupaten tidak valid.',
            'kecamatan_id.exists' => 'Kecamatan tidak valid.',
            'kelurahan_id.exists' => 'Kelurahan tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Fill only present fields
        $fields = [
            'nama_lengkap', 'nik', 'provinsi_id', 'provinsi_nama',
            'kabupaten_id', 'kabupaten_nama', 'kecamatan_id', 'kecamatan_nama',
            'kelurahan_id', 'kelurahan_nama', 'kode_pos', 'alamat_lengkap',
            'latitude', 'longitude'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $user->$field = $request->input($field);
            }
        }

        $user->save();

        // Load relations
        $user->load(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan']);

        return response()->json([
            'status'  => true,
            'message' => 'Profil berhasil diperbarui',
            'user'    => $user,
        ]);
    }

    /**
     * Upload/Edit Foto Profil (POST /api/profile/photo)
     */
    public function uploadPhoto(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // Maks 5MB
        ], [
            'foto.required' => 'File foto profil wajib diunggah.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'foto.max'      => 'Ukuran foto maksimal 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi foto gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Hapus foto lama jika ada
        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Simpan foto baru
        $path = $request->file('foto')->store('profile_photos', 'public');
        $user->foto_profil = $path;
        $user->save();

        return response()->json([
            'status'          => true,
            'message'         => 'Foto profil berhasil diunggah',
            'foto_profil'     => $user->foto_profil,
            'foto_profil_url' => $user->foto_profil_url,
            'user'            => $user,
        ]);
    }

    /**
     * Hapus Foto Profil (DELETE /api/profile/photo)
     */
    public function deletePhoto(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        if ($user->foto_profil) {
            if (Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = null;
            $user->save();
        }

        return response()->json([
            'status'          => true,
            'message'         => 'Foto profil berhasil dihapus',
            'foto_profil_url' => null,
            'user'            => $user,
        ]);
    }
}
