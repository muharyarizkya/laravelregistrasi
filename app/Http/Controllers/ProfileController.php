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
            'foto' => 'required|file|image|mimes:jpeg,png,jpg|max:5120', // Maks 5MB
        ], [
            'foto.required' => 'File foto profil wajib diunggah.',
            'foto.file'     => 'File harus berupa unggahan file yang valid.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format gambar harus jpeg, png, atau jpg.',
            'foto.max'      => 'Ukuran foto maksimal 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi foto gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Validasi tambahan (Double Check) ukuran file secara manual
        $file = $request->file('foto');
        if ($file && $file->isValid()) {
            $maxSizeBytes = 5 * 1024 * 1024; // 5MB in bytes
            if ($file->getSize() > $maxSizeBytes) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validasi foto gagal',
                    'errors'  => [
                        'foto' => ['Ukuran foto melebihi batas maksimal 5MB.']
                    ],
                ], 422);
            }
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

    /**
     * Upload KTP PDF secara aman (POST /api/profile/ktp)
     */
    public function uploadKtp(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        // 1. Validasi MIME type, ekstensi, dan ukuran file (Maks 2MB)
        $validator = Validator::make($request->all(), [
            'ktp_file' => 'required|file|mimes:pdf|max:2048',
        ], [
            'ktp_file.required' => 'File KTP wajib diunggah.',
            'ktp_file.file'     => 'File harus berupa unggahan yang valid.',
            'ktp_file.mimes'    => 'Format file harus berupa PDF.',
            'ktp_file.max'      => 'Ukuran file KTP maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $file = $request->file('ktp_file');

        if (!$file || !$file->isValid()) {
            return response()->json([
                'status'  => false,
                'message' => 'File tidak valid atau rusak.',
            ], 400);
        }

        // 2. Cek Header/Magic Number File (Memastikan file benar-benar PDF, bukan shell disguised)
        // Header PDF harus dimulai dengan %PDF (hex: 25 50 44 46)
        $handle = fopen($file->getRealPath(), 'r');
        $header = fread($handle, 4);
        fclose($handle);

        if ($header !== '%PDF') {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal: File yang Anda unggah bukan dokumen PDF asli.',
                'errors'  => [
                    'ktp_file' => ['File terdeteksi memiliki isi yang tidak aman / bukan PDF valid.']
                ]
            ], 422);
        }

        // 3. Simpan di direktori lokal privat (storage/app/secure_ktps) dengan nama acak/random
        // Ini berada di luar folder 'public/' sehingga tidak bisa diakses secara langsung dari web browser.
        $randomName = \Illuminate\Support\Str::random(40) . '.pdf';
        
        // Hapus file KTP lama jika ada
        if ($user->ktp_pdf && Storage::disk('local')->exists($user->ktp_pdf)) {
            Storage::disk('local')->delete($user->ktp_pdf);
        }

        // Simpan file baru secara aman
        $path = $file->storeAs('secure_ktps', $randomName, 'local');

        if (!$path) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan file KTP.',
            ], 500);
        }

        // Simpan path ke database
        $user->ktp_pdf = $path;
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'File KTP PDF berhasil diunggah dengan aman.',
            'user'    => $user,
        ]);
    }

    /**
     * Download/View KTP PDF secara aman (GET /api/profile/ktp)
     */
    public function downloadKtp(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        if (!$user->ktp_pdf) {
            return response()->json([
                'status'  => false,
                'message' => 'Anda belum mengunggah file KTP.',
            ], 404);
        }

        // Pastikan file KTP ada di storage lokal privat
        if (!Storage::disk('local')->exists($user->ktp_pdf)) {
            return response()->json([
                'status'  => false,
                'message' => 'File KTP tidak ditemukan di server.',
            ], 404);
        }

        // Serve file secara aman dengan response inline agar bisa dirender
        $filePath = Storage::disk('local')->path($user->ktp_pdf);
        
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="ktp_' . $user->nik . '.pdf"',
            // Header keamanan tambahan untuk mencegah XSS/eksekusi script di browser
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ]);
    }

    /**
     * Upload Foto Rumah (POST /api/profile/foto-rumah)
     * Validasi MIME type menggunakan getMimeType()
     * → Membaca magic number / isi byte file yang sesungguhnya di server
     */
    public function uploadFotoRumah(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        // Validasi awal melalui Laravel Validator (ekstensi + ukuran)
        $validator = Validator::make($request->all(), [
            'foto_rumah' => 'required|file|image|max:5120', // Maks 5MB
        ], [
            'foto_rumah.required' => 'File foto rumah wajib diunggah.',
            'foto_rumah.file'     => 'File harus berupa unggahan file yang valid.',
            'foto_rumah.image'    => 'File harus berupa gambar.',
            'foto_rumah.max'      => 'Ukuran foto maksimal 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi foto rumah gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $file = $request->file('foto_rumah');

        if (!$file || !$file->isValid()) {
            return response()->json([
                'status'  => false,
                'message' => 'File tidak valid atau rusak.',
            ], 400);
        }

        // === Validasi MIME menggunakan getMimeType() ===
        // getMimeType() membaca konten file asli di server menggunakan FileInfo/magic bytes
        // Tidak bergantung pada klaim client → lebih aman untuk validasi server-side
        $serverMimeType = $file->getMimeType();
        $allowedMimes   = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

        if (!in_array($serverMimeType, $allowedMimes)) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi foto rumah gagal',
                'errors'  => [
                    'foto_rumah' => [
                        'Format file tidak diizinkan. Harus jpeg, png, jpg, atau webp.',
                        'MIME type terdeteksi (dari konten file): ' . $serverMimeType,
                    ]
                ],
                'mime_info' => [
                    'method'    => 'getMimeType() — membaca byte/magic number file asli',
                    'detected'  => $serverMimeType,
                    'allowed'   => $allowedMimes,
                ],
            ], 422);
        }

        // Hapus foto rumah lama jika ada
        if ($user->foto_rumah && Storage::disk('public')->exists($user->foto_rumah)) {
            Storage::disk('public')->delete($user->foto_rumah);
        }

        // Simpan foto baru ke direktori 'rumah_photos'
        $path = $file->store('rumah_photos', 'public');
        $user->foto_rumah = $path;
        $user->save();

        return response()->json([
            'status'       => true,
            'message'      => 'Foto rumah berhasil diunggah',
            'foto_rumah'   => $user->foto_rumah,
            'foto_rumah_url' => Storage::disk('public')->url($user->foto_rumah),
            'mime_info'    => [
                'method'   => 'getMimeType() — membaca magic bytes / isi file asli',
                'detected' => $serverMimeType,
            ],
            'user'         => $user,
        ]);
    }

    /**
     * Upload Foto Hewan (POST /api/profile/foto-hewan)
     * Validasi MIME type menggunakan getClientMimeType()
     * → Membaca MIME type yang dideklarasikan oleh client (Android) dalam header multipart
     */
    public function uploadFotoHewan(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');
        $user = Registrasi::find($userId);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        // Validasi awal melalui Laravel Validator (ekstensi + ukuran)
        $validator = Validator::make($request->all(), [
            'foto_hewan' => 'required|file|image|max:5120', // Maks 5MB
        ], [
            'foto_hewan.required' => 'File foto hewan wajib diunggah.',
            'foto_hewan.file'     => 'File harus berupa unggahan file yang valid.',
            'foto_hewan.image'    => 'File harus berupa gambar.',
            'foto_hewan.max'      => 'Ukuran foto maksimal 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi foto hewan gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $file = $request->file('foto_hewan');

        if (!$file || !$file->isValid()) {
            return response()->json([
                'status'  => false,
                'message' => 'File tidak valid atau rusak.',
            ], 400);
        }

        // === Validasi MIME menggunakan getClientMimeType() ===
        // getClientMimeType() mengambil nilai Content-Type yang dikirim oleh client
        // dalam header multipart/form-data — tidak diverifikasi ke konten file
        // Cocok untuk logging / audit trail info dari client
        $clientMimeType = $file->getClientMimeType();
        $allowedMimes   = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

        if (!in_array($clientMimeType, $allowedMimes)) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi foto hewan gagal',
                'errors'  => [
                    'foto_hewan' => [
                        'Format file tidak diizinkan. Harus jpeg, png, jpg, atau webp.',
                        'MIME type yang diklaim client: ' . $clientMimeType,
                    ]
                ],
                'mime_info' => [
                    'method'   => 'getClientMimeType() — membaca header Content-Type dari client',
                    'detected' => $clientMimeType,
                    'allowed'  => $allowedMimes,
                    'warning'  => 'Nilai ini berasal dari klaim client, belum diverifikasi ke isi file.',
                ],
            ], 422);
        }

        // Hapus foto hewan lama jika ada
        if ($user->foto_hewan && Storage::disk('public')->exists($user->foto_hewan)) {
            Storage::disk('public')->delete($user->foto_hewan);
        }

        // Simpan foto baru ke direktori 'hewan_photos'
        $path = $file->store('hewan_photos', 'public');
        $user->foto_hewan = $path;
        $user->save();

        return response()->json([
            'status'      => true,
            'message'     => 'Foto hewan berhasil diunggah',
            'foto_hewan'  => $user->foto_hewan,
            'foto_hewan_url' => Storage::disk('public')->url($user->foto_hewan),
            'mime_info'   => [
                'method'   => 'getClientMimeType() — membaca header Content-Type dari client',
                'declared' => $clientMimeType,
                'warning'  => 'Nilai ini berasal dari klaim client, belum diverifikasi ke isi file.',
            ],
            'user'        => $user,
        ]);
    }

    /**
     * ============================================================
     * TEST ENDPOINT: Perbandingan ketiga metode MIME type
     * POST /api/test-mime  (PUBLIC - tidak perlu JWT)
     * 
     * Kirim file apapun dengan field name: "file"
     * Response akan menampilkan ketiga nilai sekaligus untuk dibandingkan
     * ============================================================
     */
    public function testMimeType(Request $request)
    {
        if (!$request->hasFile('file')) {
            return response()->json([
                'status'  => false,
                'message' => 'Kirim file dengan field name "file"',
                'contoh'  => 'POST /api/test-mime (multipart/form-data, field: file)',
            ], 400);
        }

        $file = $request->file('file');

        if (!$file->isValid()) {
            return response()->json([
                'status'  => false,
                'message' => 'File tidak valid atau gagal diupload.',
            ], 400);
        }

        //MIME type umum (dari ekstensi file, via Symfony guesser)
        $mimeFromExtension = \Symfony\Component\Mime\MimeTypes::getDefault()
            ->getMimeTypes(pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION))[0] ?? 'unknown';

        // getMimeType() → PHP FileInfo membaca magic bytes / isi file asli di server
        $serverMimeType = $file->getMimeType();

        // getClientMimeType() → Content-Type header yang diklaim oleh client (Android/Postman)
        $clientMimeType = $file->getClientMimeType();

        // Baca 8 byte pertama dari file (magic bytes mentah)
        $handle      = fopen($file->getRealPath(), 'r');
        $magicBytes  = bin2hex(fread($handle, 8));
        fclose($handle);

        // Apakah server dan client sepakat?
        $isConsistent = ($serverMimeType === $clientMimeType);

        return response()->json([
            'status'  => true,
            'message' => 'Perbandingan ketiga metode MIME type berhasil',

            // Info file dari client
            'file_info' => [
                'nama_asli'   => $file->getClientOriginalName(),
                'ekstensi'    => $file->getClientOriginalExtension(),
                'ukuran_byte' => $file->getSize(),
                'ukuran_kb'   => round($file->getSize() / 1024, 2) . ' KB',
            ],

            // Ketiga nilai MIME
            'mime_comparison' => [

                // ① MIME dari ekstensi (konsep umum, bukan upload method)
                'mime_dari_ekstensi' => [
                    'nilai'   => $mimeFromExtension,
                    'sumber'  => 'Ditebak dari ekstensi nama file client (.jpg, .png, dll)',
                    'akurat'  => false,
                    'catatan' => 'Bisa salah jika ekstensi tidak sesuai isi file',
                ],

                // ② getMimeType() — server baca magic bytes
                'get_mime_type' => [
                    'nilai'       => $serverMimeType,
                    'sumber'      => 'PHP FileInfo membaca magic bytes / isi byte pertama file di server',
                    'magic_bytes' => $magicBytes . ' (hex)',
                    'akurat'      => true,
                    'catatan'     => 'Tidak bisa dipalsukan oleh client. Paling aman untuk validasi.',
                ],

                // ③ getClientMimeType() — client yang bilang
                'get_client_mime_type' => [
                    'nilai'   => $clientMimeType,
                    'sumber'  => 'Content-Type header dalam multipart/form-data yang dikirim client',
                    'akurat'  => false,
                    'catatan' => 'Bisa dipalsukan. Client bebas mengisi nilai ini.',
                ],
            ],

            // Kesimpulan
            'kesimpulan' => [
                'server_vs_client_sepakat' => $isConsistent,
                'rekomendasi'              => $isConsistent
                    ? 'Aman: server dan client melaporkan MIME yang sama.'
                    : '⚠️ PERINGATAN: Server dan client TIDAK sepakat! Kemungkinan file dipalsukan.',
            ],
        ]);
    }
}
