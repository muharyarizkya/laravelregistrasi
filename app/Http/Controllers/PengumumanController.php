<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    /**
     * GET /api/pengumuman
     * Mengambil seluruh pengumuman (Arsip Pengumuman untuk "Lihat Semua")
     */
    public function index(Request $request)
    {
        $pengumuman = Pengumuman::where('is_active', true)
            ->orderBy('published_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'status'  => true,
            'message' => 'Arsip pengumuman berhasil diambil',
            'data'    => $pengumuman,
        ]);
    }

    /**
     * GET /api/pengumuman/{id}
     * Mengambil detail isi pengumuman
     */
    public function show($id)
    {
        $item = Pengumuman::where('is_active', true)
            ->where('id', $id)
            ->first();

        if (!$item) {
            return response()->json([
                'status'  => false,
                'message' => 'Pengumuman tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Detail pengumuman berhasil diambil',
            'data'    => $item,
        ]);
    }
}
