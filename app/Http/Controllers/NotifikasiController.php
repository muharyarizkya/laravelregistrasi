<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * GET /api/notifikasi
     * Mengambil daftar notifikasi milik user dan jumlah unread badge.
     */
    public function index(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $unreadCount = Notifikasi::where('registrasi_id', $userId)
            ->where('is_read', false)
            ->count();

        $notifikasi = Notifikasi::where('registrasi_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'status'  => true,
            'message' => 'Daftar notifikasi berhasil diambil',
            'data'    => [
                'unread_count' => $unreadCount,
                'list'         => $notifikasi,
            ],
        ]);
    }

    /**
     * POST /api/notifikasi/{id}/read
     * Tandai 1 notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(Request $request, $id)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $notif = Notifikasi::where('registrasi_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$notif) {
            return response()->json([
                'status'  => false,
                'message' => 'Notifikasi tidak ditemukan',
            ], 404);
        }

        $notif->update(['is_read' => true]);

        return response()->json([
            'status'  => true,
            'message' => 'Notifikasi ditandai sebagai dibaca',
        ]);
    }

    /**
     * POST /api/notifikasi/read-all
     * Tandai semua notifikasi milik user sebagai dibaca.
     */
    public function markAllAsRead(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        Notifikasi::where('registrasi_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'status'  => true,
            'message' => 'Semua notifikasi berhasil ditandai sebagai dibaca',
        ]);
    }
}
