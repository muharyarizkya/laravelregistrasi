<?php

namespace App\Http\Controllers;

use App\Models\TiketGangguan;
use App\Models\LayananPelanggan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class TiketGangguanController extends Controller
{
    /**
     * GET /api/tiket
     * Daftar tiket gangguan milik user
     */
    public function index(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $tiket = TiketGangguan::where('registrasi_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'status'  => true,
            'message' => 'Daftar tiket laporan gangguan berhasil diambil',
            'data'    => $tiket,
        ]);
    }

    /**
     * POST /api/tiket
     * Buat tiket gangguan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori'  => 'required|string',
            'deskripsi' => 'required|string|min:10',
            'prioritas' => 'nullable|in:rendah,sedang,tinggi,darurat',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $layanan = LayananPelanggan::where('registrasi_id', $userId)->first();
        if (!$layanan) {
            return response()->json([
                'status'  => false,
                'message' => 'Layanan pelanggan tidak ditemukan',
            ], 404);
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('tiket_lampiran', 'public');
            $fotoPath = asset('storage/' . $fotoPath);
        }

        $nomorTiket = TiketGangguan::generateNomorTiket();

        $tiket = TiketGangguan::create([
            'registrasi_id' => $userId,
            'nomor_tiket'   => $nomorTiket,
            'kategori'      => $request->kategori,
            'deskripsi'     => $request->deskripsi,
            'prioritas'     => $request->prioritas ?? 'sedang',
            'status'        => 'open',
            'foto_lampiran' => $fotoPath,
        ]);

        // Buat notifikasi otomatis
        Notifikasi::create([
            'registrasi_id' => $userId,
            'judul'         => 'Laporan Gangguan Diterima',
            'pesan'         => "Laporan Anda (#{$nomorTiket}) telah diterima dan sedang menunggu penanganan teknisi.",
            'tipe'          => 'gangguan',
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Laporan gangguan berhasil dibuat',
            'data'    => $tiket,
        ], 201);
    }

    /**
     * GET /api/tiket/{id}
     * Detail tiket laporan gangguan
     */
    public function show(Request $request, $id)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $tiket = TiketGangguan::where('registrasi_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$tiket) {
            return response()->json([
                'status'  => false,
                'message' => 'Tiket gangguan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Detail tiket gangguan berhasil diambil',
            'data'    => $tiket,
        ]);
    }
}
