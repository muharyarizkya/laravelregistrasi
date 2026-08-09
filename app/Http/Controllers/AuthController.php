<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Helpers\JwtHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;

class AuthController extends Controller
{
    /**
     * POST /api/login
     */
    public function login(Request $request)
    {
        if ($request->has('nomor_hp')) {
            $request->merge([
                'nomor_hp' => $this->formatPhoneNumber($request->nomor_hp)
            ]);
        }

        $validator = Validator::make($request->all(), [
            'nomor_hp' => 'required|string',
            'password' => 'required|string',
        ], [
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Cari user berdasarkan nomor hp
        $user = Registrasi::where('nomor_hp', $request->nomor_hp)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Nomor HP atau password salah',
            ], 401);
        }

        // Cek apakah akun sudah diverifikasi (verified)
        if (!$user->is_verified) {
            return response()->json([
                'status'  => false,
                'message' => 'Akun Anda belum terverifikasi. Silakan lakukan verifikasi OTP terlebih dahulu.',
            ], 403);
        }

        // Generate JWT
        $payload = [
            'sub'      => $user->id,
            'nama'     => $user->nama_lengkap,
            'nomor_hp' => $user->nomor_hp,
        ];

        $token = JwtHelper::encode($payload);

        // Tentukan halaman tujuan setelah login:
        // - 'home'             → profil sudah lengkap, langsung ke halaman utama
        // - 'complete_profile' → ada field wajib yang belum diisi
        $isComplete  = $user->isProfileComplete();
        $redirectTo  = $isComplete ? 'home' : 'complete_profile';

        return response()->json([
            'status'               => true,
            'message'              => 'Login berhasil',
            'token'                => $token,
            'redirect_to'          => $redirectTo,
            'is_profile_complete'  => $isComplete,
            'user'                 => $user,
        ]);
    }

    /**
     * GET /api/auth/me (JWT Debugger & User Profile)
     */
    public function me(Request $request)
    {
        $authHeader = $request->header('Authorization');
        if (!$authHeader) {
            return response()->json([
                'status'  => false,
                'message' => 'Token Authorization tidak ditemukan',
            ], 401);
        }

        $token = null;
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
        }

        if (!$token) {
            return response()->json([
                'status'  => false,
                'message' => 'Token Bearer tidak valid',
            ], 401);
        }

        try {
            // Decode and verify JWT
            $decoded = JwtHelper::decode($token);
            
            // Ambil data user
            $user = Registrasi::with(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'])->find($decoded['sub']);
            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Token valid',
                'debug' => [
                    'raw_payload' => $decoded,
                    'header_type' => 'JWT',
                    'algorithm' => 'HS256',
                    'issued_at' => date('Y-m-d H:i:s', $decoded['iat']),
                    'expired_at' => date('Y-m-d H:i:s', $decoded['exp']),
                    'time_remaining_seconds' => $decoded['exp'] - time()
                ],
                'user' => $user
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Token tidak valid atau kedaluwarsa',
                'error'   => $e->getMessage()
            ], 401);
        }
    }

    /**
     * GET /api/auth/check-profile (JWT Protected)
     * Endpoint ringan untuk Android cek kelengkapan profil.
     * Dipanggil saat: splash screen, app resume, atau setelah update profil.
     *
     * Response redirect_to:
     *   - 'home'             → data lengkap, arahkan ke HomeActivity
     *   - 'complete_profile' → data belum lengkap, arahkan ke CompleteProfileActivity
     */
    public function checkProfile(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user   = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        $isComplete = $user->isProfileComplete();

        return response()->json([
            'status'              => true,
            'is_profile_complete' => $isComplete,
            'redirect_to'         => $isComplete ? 'home' : 'complete_profile',
            'completeness'        => $user->profile_completeness,
        ]);
    }

    private function formatPhoneNumber($phone)
    {
        $phone = trim($phone);
        if (str_starts_with($phone, '+62')) {
            return $phone;
        }
        if (str_starts_with($phone, '62')) {
            return '+' . $phone;
        }
        if (str_starts_with($phone, '0')) {
            return '+62' . substr($phone, 1);
        }
        return '+62' . $phone;
    }
}
