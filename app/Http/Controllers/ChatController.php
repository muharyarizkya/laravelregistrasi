<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * GET /api/chat
     * Mengambil riwayat percakapan antara user & admin CS
     */
    public function index(Request $request)
    {
        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $messages = ChatMessage::where('registrasi_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Tandai pesan dari admin sebagai dibaca
        ChatMessage::where('registrasi_id', $userId)
            ->where('pengirim', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'status'  => true,
            'message' => 'Riwayat chat berhasil diambil',
            'data'    => $messages,
        ]);
    }

    /**
     * POST /api/chat
     * Kirim pesan dari user ke Admin CS
     */
    public function send(Request $request)
    {
        $request->validate([
            'pesan'    => 'required|string',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx|max:5120',
        ]);

        $userId = $request->get('jwt_user_id') ?? $request->attributes->get('jwt_user_id');

        $lampiranUrl = null;
        if ($request->hasFile('lampiran')) {
            $path = $request->file('lampiran')->store('chat_lampiran', 'public');
            $lampiranUrl = asset('storage/' . $path);
        }

        $message = ChatMessage::create([
            'registrasi_id' => $userId,
            'pengirim'      => 'user',
            'pesan'         => $request->pesan,
            'lampiran_url'  => $lampiranUrl,
            'is_read'       => false,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Pesan berhasil dikirim',
            'data'    => $message,
        ], 201);
    }
}
