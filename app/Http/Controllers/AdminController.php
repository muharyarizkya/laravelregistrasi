<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\LayananPelanggan;
use App\Models\RiwayatPembayaran;
use App\Models\PaketWifi;
use App\Models\TiketGangguan;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ─── Auth ──────────────────────────────────────────────────────────────

    public function loginPage()
    {
        if (Session::get('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $adminUser = config('admin.username', 'admin');
        $adminPass = config('admin.password', 'admin123');

        if ($request->username === $adminUser && $request->password === $adminPass) {
            Session::put('admin_logged_in', true);
            Session::put('admin_name', 'Administrator');
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function logout()
    {
        Session::forget(['admin_logged_in', 'admin_name']);
        return redirect()->route('admin.login');
    }

    // ─── Dashboard ─────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_pelanggan'   => Registrasi::count(),
            'layanan_aktif'     => LayananPelanggan::where('status_layanan', 'aktif')->count(),
            'layanan_suspend'   => LayananPelanggan::where('status_layanan', 'suspend')->count(),
            'belum_bayar'       => LayananPelanggan::where('tagihan_lunas', false)->where('status_layanan', 'aktif')->count(),
            'pendapatan_bulan'  => RiwayatPembayaran::where('status', 'sukses')
                ->whereMonth('created_at', now()->month)
                ->sum('jumlah'),
            'tiket_pending'     => TiketGangguan::whereIn('status', ['baru', 'diproses'])->count(),
            'tiket_selesai'     => TiketGangguan::where('status', 'selesai')->count(),
            'total_paket'       => PaketWifi::where('is_active', true)->count(),
        ];

        $pelangganBaru = Registrasi::with('layananPelanggan')
            ->latest()
            ->limit(5)
            ->get();

        $tiketTerbaru = TiketGangguan::with('registrasi')
            ->latest()
            ->limit(5)
            ->get();

        $pendapatanPerBulan = RiwayatPembayaran::where('status', 'sukses')
            ->selectRaw('MONTH(created_at) as bulan, YEAR(created_at) as tahun, SUM(jumlah) as total')
            ->groupBy('tahun', 'bulan')
            ->orderByRaw('tahun DESC, bulan DESC')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        return view('admin.dashboard', compact('stats', 'pelangganBaru', 'tiketTerbaru', 'pendapatanPerBulan'));
    }

    // ─── Pelanggan ─────────────────────────────────────────────────────────

    public function pelanggan(Request $request)
    {
        $query = Registrasi::with(['layananPelanggan.paketWifi']);

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('nomor_hp', 'like', "%{$search}%");
            });
        }

        if ($status = $request->status) {
            $query->whereHas('layananPelanggan', fn($q) => $q->where('status_layanan', $status));
        }

        $pelanggan = $query->latest()->paginate(15)->withQueryString();

        return view('admin.pelanggan', compact('pelanggan'));
    }

    public function pelangganDetail($id)
    {
        $pelanggan = Registrasi::with([
            'layananPelanggan.paketWifi',
            'riwayatPembayaran',
        ])->findOrFail($id);

        $tiket = TiketGangguan::where('registrasi_id', $id)->latest()->get();

        return view('admin.pelanggan-detail', compact('pelanggan', 'tiket'));
    }

    // ─── Pembayaran ────────────────────────────────────────────────────────

    public function pembayaran(Request $request)
    {
        $query = RiwayatPembayaran::with(['registrasi', 'layananPelanggan.paketWifi'])
            ->latest();

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($bulan = $request->bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('registrasi', fn($r) => $r->where('nama_lengkap', 'like', "%{$search}%"));
            });
        }

        $pembayaran = $query->paginate(15)->withQueryString();

        $totalPendapatan = RiwayatPembayaran::where('status', 'sukses')->sum('jumlah');
        $bulanIni = RiwayatPembayaran::where('status', 'sukses')
            ->whereMonth('created_at', now()->month)->sum('jumlah');

        return view('admin.pembayaran', compact('pembayaran', 'totalPendapatan', 'bulanIni'));
    }

    public function konfirmasiPembayaran($id)
    {
        $pembayaran = RiwayatPembayaran::findOrFail($id);
        $pembayaran->update(['status' => 'sukses', 'dibayar_pada' => now()]);

        if ($pembayaran->layananPelanggan) {
            $pembayaran->layananPelanggan->update(['tagihan_lunas' => true]);
        }

        Notifikasi::create([
            'registrasi_id' => $pembayaran->registrasi_id,
            'judul'         => 'Pembayaran Dikonfirmasi',
            'pesan'         => "Pembayaran #{$pembayaran->nomor_transaksi} sebesar Rp " . number_format($pembayaran->jumlah, 0, ',', '.') . " telah dikonfirmasi.",
            'tipe'          => 'pembayaran',
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function tambahPembayaran(Request $request)
    {
        $request->validate([
            'registrasi_id' => 'required|exists:registrasi,id',
            'jumlah'        => 'required|numeric|min:1',
            'metode'        => 'required|string',
            'keterangan'    => 'nullable|string',
        ]);

        $layanan = LayananPelanggan::where('registrasi_id', $request->registrasi_id)->first();

        RiwayatPembayaran::create([
            'layanan_pelanggan_id' => $layanan?->id,
            'registrasi_id'        => $request->registrasi_id,
            'nomor_transaksi'      => RiwayatPembayaran::generateNomorTransaksi(),
            'jumlah'               => $request->jumlah,
            'status'               => 'sukses',
            'metode_pembayaran'    => $request->metode,
            'keterangan'           => $request->keterangan ?? 'Pembayaran manual oleh admin',
            'periode_bulan'        => now()->startOfMonth()->format('Y-m-d'),
            'dibayar_pada'         => now(),
        ]);

        if ($layanan) {
            $layanan->update(['tagihan_lunas' => true]);
        }

        return back()->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    // ─── Paket WiFi ────────────────────────────────────────────────────────

    public function paketWifi()
    {
        $paket = PaketWifi::withCount('layananPelanggan')->orderBy('harga_bulanan')->get();
        return view('admin.paket-wifi', compact('paket'));
    }

    public function paketWifiStore(Request $request)
    {
        $request->validate([
            'nama_paket'     => 'required|string|max:100',
            'kecepatan_mbps' => 'required|integer|min:1',
            'harga_bulanan'  => 'required|numeric|min:0',
            'fup_gb'         => 'nullable|integer|min:0',
            'deskripsi'      => 'nullable|string',
        ]);

        PaketWifi::create([
            'nama_paket'     => $request->nama_paket,
            'kecepatan_mbps' => $request->kecepatan_mbps,
            'harga_bulanan'  => $request->harga_bulanan,
            'fup_gb'         => $request->fup_gb ?: null,
            'deskripsi'      => $request->deskripsi,
            'is_active'      => true,
        ]);

        return back()->with('success', 'Paket WiFi berhasil ditambahkan.');
    }

    public function paketWifiUpdate(Request $request, $id)
    {
        $paket = PaketWifi::findOrFail($id);
        $paket->update($request->only(['nama_paket', 'kecepatan_mbps', 'harga_bulanan', 'fup_gb', 'deskripsi', 'is_active']));
        return back()->with('success', 'Paket WiFi berhasil diperbarui.');
    }

    public function paketWifiToggle($id)
    {
        $paket = PaketWifi::findOrFail($id);
        $paket->update(['is_active' => !$paket->is_active]);
        return back()->with('success', 'Status paket berhasil diubah.');
    }

    // ─── Layanan Pelanggan ─────────────────────────────────────────────────

    public function layanan(Request $request)
    {
        $query = LayananPelanggan::with(['registrasi', 'paketWifi'])->latest();

        if ($status = $request->status) {
            $query->where('status_layanan', $status);
        }

        if ($jatuh_tempo = $request->jatuh_tempo) {
            if ($jatuh_tempo === 'segera') {
                $query->whereBetween('tanggal_jatuh_tempo', [now(), now()->addDays(7)]);
            } elseif ($jatuh_tempo === 'lewat') {
                $query->where('tanggal_jatuh_tempo', '<', now());
            }
        }

        $layanan = $query->paginate(15)->withQueryString();

        return view('admin.layanan', compact('layanan'));
    }

    public function layananUpdate(Request $request, $id)
    {
        $layanan = LayananPelanggan::findOrFail($id);
        $layanan->update($request->only([
            'status_layanan', 'paket_wifi_id', 'tanggal_jatuh_tempo',
            'tagihan_bulan_ini', 'tagihan_lunas', 'catatan'
        ]));

        Notifikasi::create([
            'registrasi_id' => $layanan->registrasi_id,
            'judul'         => 'Status Layanan Diperbarui',
            'pesan'         => "Status layanan Anda telah diperbarui menjadi: " . ucfirst($request->status_layanan ?? $layanan->status_layanan),
            'tipe'          => 'sistem',
        ]);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    // ─── Tiket Gangguan ────────────────────────────────────────────────────

    public function tiket(Request $request)
    {
        $query = TiketGangguan::with('registrasi')->latest();

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($prioritas = $request->prioritas) {
            $query->where('prioritas', $prioritas);
        }

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                  ->orWhereHas('registrasi', fn($r) => $r->where('nama_lengkap', 'like', "%{$search}%"));
            });
        }

        $tiket = $query->paginate(15)->withQueryString();

        $countByStatus = TiketGangguan::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('admin.tiket', compact('tiket', 'countByStatus'));
    }

    public function tiketUpdate(Request $request, $id)
    {
        $tiket = TiketGangguan::findOrFail($id);

        $data = $request->only(['status', 'prioritas', 'catatan_admin']);
        if ($request->status === 'selesai' && !$tiket->selesai_pada) {
            $data['selesai_pada'] = now();
        }

        $tiket->update($data);

        Notifikasi::create([
            'registrasi_id' => $tiket->registrasi_id,
            'judul'         => 'Update Tiket Gangguan',
            'pesan'         => "Tiket #{$tiket->nomor_tiket} telah diperbarui statusnya menjadi: " . ucfirst($request->status),
            'tipe'          => 'sistem',
        ]);

        return back()->with('success', 'Tiket berhasil diperbarui.');
    }

    // ─── Pengumuman ────────────────────────────────────────────────────────

    public function pengumuman()
    {
        $pengumuman = Pengumuman::latest()->paginate(10);
        return view('admin.pengumuman', compact('pengumuman'));
    }

    public function pengumumanStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:200',
            'isi'   => 'required|string',
            'tipe'  => 'required|in:info,peringatan,promo,gangguan',
        ]);

        Pengumuman::create([
            'judul'        => $request->judul,
            'isi'          => $request->isi,
            'ringkasan'    => $request->ringkasan ?? substr(strip_tags($request->isi), 0, 150),
            'tipe'         => $request->tipe,
            'is_active'    => $request->boolean('is_active', true),
            'published_at' => now(),
        ]);

        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function pengumumanToggle($id)
    {
        $p = Pengumuman::findOrFail($id);
        $p->update(['is_active' => !$p->is_active]);
        return back()->with('success', 'Status pengumuman berhasil diubah.');
    }

    public function pengumumanDelete($id)
    {
        Pengumuman::findOrFail($id)->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    // ─── Peta Sebaran Pelanggan ────────────────────────────────────────────

    public function peta(Request $request)
    {
        // Ambil semua pelanggan yang punya koordinat GPS
        $pelanggan = Registrasi::with(['layananPelanggan.paketWifi'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->get()
            ->map(function ($p) {
                $layanan = $p->layananPelanggan;
                return [
                    'id'             => $p->id,
                    'nama'           => $p->nama_lengkap,
                    'nomor_hp'       => $p->nomor_hp,
                    'lat'            => (float) $p->latitude,
                    'lng'            => (float) $p->longitude,
                    'alamat'         => trim(implode(', ', array_filter([
                        $p->alamat_lengkap,
                        $p->kelurahan_nama,
                        $p->kecamatan_nama,
                        $p->kabupaten_nama,
                        $p->provinsi_nama,
                    ]))),
                    'provinsi'       => $p->provinsi_nama,
                    'kabupaten'      => $p->kabupaten_nama,
                    'status_layanan' => $layanan?->status_layanan ?? 'tidak_ada',
                    'paket'          => $layanan?->paketWifi?->nama_paket ?? '—',
                    'tagihan_lunas'  => $layanan?->tagihan_lunas ?? null,
                    'detail_url'     => route('admin.pelanggan.detail', $p->id),
                ];
            });

        // Statistik wilayah per provinsi
        $sebaranProvinsi = Registrasi::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw('provinsi_nama, COUNT(*) as total')
            ->groupBy('provinsi_nama')
            ->orderByDesc('total')
            ->get();

        // Total stats untuk peta
        $totalDenganKoordinat = Registrasi::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('latitude', '!=', 0)
            ->count();

        $totalTanpaKoordinat = Registrasi::where(function ($q) {
            $q->whereNull('latitude')->orWhereNull('longitude')
              ->orWhere('latitude', 0)->orWhere('longitude', 0);
        })->count();

        return view('admin.peta', compact(
            'pelanggan', 'sebaranProvinsi', 'totalDenganKoordinat', 'totalTanpaKoordinat'
        ));
    }

    // ─── Chat CS ───────────────────────────────────────────────────────────

    public function chat(Request $request)
    {
        $conversations = ChatMessage::with('registrasi')
            ->selectRaw('registrasi_id, MAX(created_at) as last_msg, COUNT(*) as total_msg')
            ->groupBy('registrasi_id')
            ->orderByDesc('last_msg')
            ->paginate(20);

        $activeId = $request->user_id;
        $activeMessages = $activeId
            ? ChatMessage::where('registrasi_id', $activeId)->with('registrasi')->orderBy('created_at')->get()
            : collect();

        $activeUser = $activeId ? Registrasi::find($activeId) : null;

        return view('admin.chat', compact('conversations', 'activeMessages', 'activeUser', 'activeId'));
    }

    public function chatReply(Request $request)
    {
        $request->validate([
            'registrasi_id' => 'required|exists:registrasi,id',
            'pesan'         => 'required|string|max:1000',
        ]);

        ChatMessage::create([
            'registrasi_id' => $request->registrasi_id,
            'pengirim'      => 'admin',
            'pesan'         => $request->pesan,
        ]);

        Notifikasi::create([
            'registrasi_id' => $request->registrasi_id,
            'judul'         => 'Pesan Baru dari CS',
            'pesan'         => substr($request->pesan, 0, 100),
            'tipe'          => 'sistem',
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}
