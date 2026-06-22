<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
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
        $data = Registrasi::with(['provinsi', 'kabupaten', 'kecamatan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data registrasi berhasil diambil',
            'data'    => $data,
        ]);
    }

<<<<<<< HEAD

=======
    /**
     * POST /api/registrasi
     * Simpan data registrasi awal
     */
>>>>>>> 581596b (Menambahkan maps)
    public function store(Request $request)
    {
        if ($request->has('nomor_hp')) {
            $request->merge([
                'nomor_hp' => $this->formatPhoneNumber($request->nomor_hp)
            ]);
        }

        $validator = Validator::make($request->all(), [
            'nama_lengkap'  => 'required|string|max:150',
            'nik'           => 'nullable|digits:16|unique:registrasi,nik',
            'nomor_hp'      => 'required|string|min:8|max:15|unique:registrasi,nomor_hp',
            'password'      => [
                'required',
                'string',
                'min:6',
                'regex:/^(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).+$/',
            ],
            'provinsi_id'   => 'nullable|exists:provinsi,id',
            'kabupaten_id'  => 'nullable|exists:kabupaten,id',
            'kecamatan_id'  => 'nullable|exists:kecamatan,id',
<<<<<<< HEAD
            'alamat_lengkap'=> 'required|string',
=======
            'kelurahan_id'  => 'nullable|exists:kelurahan,id',
            'alamat_lengkap'=> 'nullable|string',
>>>>>>> 581596b (Menambahkan maps)
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
        ], [
            'nama_lengkap.required'   => 'Nama lengkap wajib diisi.',
            'nomor_hp.required'       => 'Nomor HP wajib diisi.',
            'nomor_hp.min'            => 'Nomor HP minimal 8 karakter.',
            'nomor_hp.unique'         => 'Nomor HP sudah terdaftar.',
            'password.required'       => 'Password wajib diisi.',
            'password.min'            => 'Password minimal 6 karakter.',
            'password.regex'          => 'Password harus mengandung setidaknya satu huruf besar dan satu simbol.',
            'nik.digits'              => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'              => 'NIK sudah terdaftar.',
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
<<<<<<< HEAD
=======
        $kelurahanNama = null;
>>>>>>> 581596b (Menambahkan maps)

        if ($request->provinsi_id) {
            $provinsiNama = optional(Provinsi::find($request->provinsi_id))->nama;
        }
        if ($request->kabupaten_id) {
            $kabupatenNama = optional(Kabupaten::find($request->kabupaten_id))->nama;
        }
        if ($request->kecamatan_id) {
            $kecamatanNama = optional(Kecamatan::find($request->kecamatan_id))->nama;
        }
<<<<<<< HEAD
=======
        if ($request->kelurahan_id) {
            $kelurahanNama = optional(Kelurahan::find($request->kelurahan_id))->nama;
        }
>>>>>>> 581596b (Menambahkan maps)

        // Jika user mengetik manual nama wilayah (tidak pakai id)
        if ($request->filled('provinsi_nama'))  $provinsiNama  = $request->provinsi_nama;
        if ($request->filled('kabupaten_nama')) $kabupatenNama = $request->kabupaten_nama;
        if ($request->filled('kecamatan_nama')) $kecamatanNama = $request->kecamatan_nama;

        $otpCode = strval(rand(100000, 999999));
        $otpExpiresAt = now()->addMinutes(10);

        $registrasi = Registrasi::create([
            'nama_lengkap'   => $request->nama_lengkap,
            'nik'            => $request->nik,
            'nomor_hp'       => $request->nomor_hp,
            'password'       => bcrypt($request->password),
            'provinsi_id'    => $request->provinsi_id,
            'provinsi_nama'  => $provinsiNama,
            'kabupaten_id'   => $request->kabupaten_id,
            'kabupaten_nama' => $kabupatenNama,
            'kecamatan_id'   => $request->kecamatan_id,
            'kecamatan_nama' => $kecamatanNama,
<<<<<<< HEAD
            'alamat_lengkap' => $request->alamat_lengkap,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
=======
            'kelurahan_id'   => $request->kelurahan_id,
            'kelurahan_nama' => $kelurahanNama,
            'alamat_lengkap' => $request->alamat_lengkap,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'otp_code'       => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
            'is_verified'    => false,
>>>>>>> 581596b (Menambahkan maps)
        ]);

        $this->sendOtp($registrasi);

        return response()->json([
            'status'   => true,
            'message'  => 'Registrasi berhasil disimpan. Silakan verifikasi OTP Anda.',
            'otp_code' => $otpCode,
            'data'     => $registrasi,
        ], 201);
    }

    /**
     * GET /api/registrasi/{id}
     * Detail registrasi berdasarkan ID
     */
    public function show($id)
    {
        $registrasi = Registrasi::with(['provinsi', 'kabupaten', 'kecamatan'])->find($id);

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
     * Update data registrasi (Lengkapi Data)
     */
    public function update(Request $request, $id)
    {
        $registrasi = Registrasi::find($id);

        if (!$registrasi) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data' => $request->all(),
            ], 404);
        }

        if ($request->has('nomor_hp')) {
            $request->merge([
                'nomor_hp' => $this->formatPhoneNumber($request->nomor_hp)
            ]);
        }

        $validator = Validator::make($request->all(), [
            'nama_lengkap'  => 'required|string|max:150',
            'nik'           => 'required|digits:16|unique:registrasi,nik,' . $id,
            'nomor_hp'      => 'required|string|min:8|max:15',
            'provinsi_id'   => 'nullable|exists:provinsi,id',
            'kabupaten_id'  => 'nullable|exists:kabupaten,id',
            'kecamatan_id'  => 'nullable|exists:kecamatan,id',
<<<<<<< HEAD
=======
            'kelurahan_id'  => 'nullable|exists:kelurahan,id',
>>>>>>> 581596b (Menambahkan maps)
            'alamat_lengkap'=> 'required|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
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
<<<<<<< HEAD
=======
        $kelurahanNama = $registrasi->kelurahan_nama;
>>>>>>> 581596b (Menambahkan maps)

        if ($request->provinsi_id) {
            $provinsiNama = optional(Provinsi::find($request->provinsi_id))->nama;
        }
        if ($request->kabupaten_id) {
            $kabupatenNama = optional(Kabupaten::find($request->kabupaten_id))->nama;
        }
        if ($request->kecamatan_id) {
            $kecamatanNama = optional(Kecamatan::find($request->kecamatan_id))->nama;
        }
<<<<<<< HEAD
=======
        if ($request->kelurahan_id) {
            $kelurahanNama = optional(Kelurahan::find($request->kelurahan_id))->nama;
        }
>>>>>>> 581596b (Menambahkan maps)

        if ($request->filled('provinsi_nama'))  $provinsiNama  = $request->provinsi_nama;
        if ($request->filled('kabupaten_nama')) $kabupatenNama = $request->kabupaten_nama;
        if ($request->filled('kecamatan_nama')) $kecamatanNama = $request->kecamatan_nama;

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
<<<<<<< HEAD
=======
            'kelurahan_id'   => $request->kelurahan_id,
            'kelurahan_nama' => $kelurahanNama,
>>>>>>> 581596b (Menambahkan maps)
            'alamat_lengkap' => $request->alamat_lengkap,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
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

    /**
     * POST /api/registrasi/verify
     * Verifikasi kode OTP
     */
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_hp' => 'required|string',
            'otp_code' => 'required|string|size:6',
        ], [
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'otp_code.required' => 'Kode OTP wajib diisi.',
            'otp_code.size'     => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $formattedPhone = $this->formatPhoneNumber($request->nomor_hp);
        $registrasi = Registrasi::where('nomor_hp', $formattedPhone)->first();

        if (!$registrasi) {
            return response()->json([
                'status'  => false,
                'message' => 'Data registrasi dengan nomor HP tersebut tidak ditemukan.',
            ], 404);
        }

        if ($registrasi->is_verified) {
            return response()->json([
                'status'  => true,
                'message' => 'Akun sudah diverifikasi sebelumnya.',
                'data'    => $registrasi
            ]);
        }

        if ($registrasi->otp_code !== $request->otp_code) {
            return response()->json([
                'status'  => false,
                'message' => 'Kode OTP yang Anda masukkan salah.',
            ], 400);
        }

        if ($registrasi->otp_expires_at && now()->greaterThan($registrasi->otp_expires_at)) {
            return response()->json([
                'status'  => false,
                'message' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.',
            ], 400);
        }

        // Sukses verifikasi
        $registrasi->update([
            'is_verified'    => true,
            'otp_code'       => null,
            'otp_expires_at' => null,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Akun berhasil diverifikasi.',
            'data'    => $registrasi
        ]);
    }

    /**
     * POST /api/registrasi/resend-otp
     * Kirim ulang kode OTP
     */
    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_hp' => 'required|string',
        ], [
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $formattedPhone = $this->formatPhoneNumber($request->nomor_hp);
        $registrasi = Registrasi::where('nomor_hp', $formattedPhone)->first();

        if (!$registrasi) {
            return response()->json([
                'status'  => false,
                'message' => 'Data registrasi tidak ditemukan.',
            ], 404);
        }

        if ($registrasi->is_verified) {
            return response()->json([
                'status'  => false,
                'message' => 'Akun sudah terverifikasi.',
            ], 400);
        }

        // Generate new OTP
        $otpCode = strval(rand(100000, 999999));
        $otpExpiresAt = now()->addMinutes(10);

        $registrasi->update([
            'otp_code'       => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
        ]);

        $this->sendOtp($registrasi);

        return response()->json([
            'status'   => true,
            'message'  => 'Kode OTP baru berhasil dikirim.',
            'otp_code' => $otpCode,
        ]);
    }

    /**
     * Send OTP Notification using Fonnte API
     */
    private function sendOtp($user)
    {
        $otp = $user->otp_code;
        $phone = $user->nomor_hp;
        
        // Bersihkan nomor HP dari tanda + agar sesuai dengan kebutuhan target Fonnte
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        
        \Illuminate\Support\Facades\Log::info("Mengirim OTP {$otp} ke nomor HP {$cleanPhone} via Fonnte.");

        $token = env('FONNTE_TOKEN', 'aNm9xHzyAGeqKYas8Nmo');

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)
                ->withHeaders([
                    'Authorization' => $token
                ])->post('https://api.fonnte.com/send', [
                    'target' => $cleanPhone,
                    'message' => "Kode OTP pendaftaran akun Anda adalah: *{$otp}*.\n\nKode ini bersifat rahasia, berlaku selama 10 menit, dan hanya digunakan sekali.",
                    'countryCode' => '62',
                ]);

            if ($response->failed()) {
                \Illuminate\Support\Facades\Log::error("Fonnte API Error: " . $response->body());
            } else {
                \Illuminate\Support\Facades\Log::info("Fonnte API Response: " . $response->body());
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Fonnte API Connection Error: " . $e->getMessage());
        }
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
