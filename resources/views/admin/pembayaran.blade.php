@extends('admin.layouts.app')
@section('title','Manajemen Pembayaran')
@section('page-title','Manajemen Pembayaran')

@section('content')
{{-- Summary --}}
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
    <div class="stat-value" style="font-size:20px">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
    <div class="stat-label">Total Pendapatan</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div>
    <div class="stat-value" style="font-size:20px">Rp {{ number_format($bulanIni,0,',','.') }}</div>
    <div class="stat-label">Bulan Ini</div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple"><i class="fas fa-receipt"></i></div>
    <div class="stat-value">{{ $pembayaran->total() }}</div>
    <div class="stat-label">Total Transaksi</div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">Riwayat Pembayaran</div>
    <button onclick="document.getElementById('modal-tambah').classList.add('active')" class="btn btn-primary btn-sm">
      <i class="fas fa-plus"></i> Tambah Pembayaran
    </button>
  </div>

  <form method="GET" class="filter-bar">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input class="form-control" name="search" placeholder="Cari transaksi / nama..." value="{{ request('search') }}">
    </div>
    <select class="form-control" name="status">
      <option value="">Semua Status</option>
      <option value="sukses" {{ request('status')=='sukses'?'selected':'' }}>Sukses</option>
      <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
      <option value="gagal" {{ request('status')=='gagal'?'selected':'' }}>Gagal</option>
    </select>
    <select class="form-control" name="bulan">
      <option value="">Semua Bulan</option>
      @for($i=1;$i<=12;$i++)
        <option value="{{ $i }}" {{ request('bulan')==$i?'selected':'' }}>
          {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
        </option>
      @endfor
    </select>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
    @if(request()->hasAny(['search','status','bulan']))
      <a href="{{ route('admin.pembayaran') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>No. Transaksi</th>
          <th>Pelanggan</th>
          <th>Paket</th>
          <th>Jumlah</th>
          <th>Metode</th>
          <th>Status</th>
          <th>Periode</th>
          <th>Dibayar Pada</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @forelse($pembayaran as $p)
        <tr>
          <td style="font-family:monospace;color:#A78BFA;font-size:12px">{{ $p->nomor_transaksi }}</td>
          <td>
            <div style="font-weight:600;font-size:13px">{{ $p->registrasi?->nama_lengkap ?? '—' }}</div>
            <div style="color:#64748B;font-size:11px">{{ $p->registrasi?->nomor_hp }}</div>
          </td>
          <td style="font-size:12px;color:#94A3B8">{{ $p->layananPelanggan?->paketWifi?->nama_paket ?? '—' }}</td>
          <td style="font-weight:700;color:#34D399">{{ $p->jumlah_formatted }}</td>
          <td style="font-size:12px;color:#94A3B8">{{ $p->metode_pembayaran }}</td>
          <td>
            <span class="badge {{ $p->status==='sukses'?'badge-green':($p->status==='pending'?'badge-yellow':'badge-red') }}">
              {{ ucfirst($p->status) }}
            </span>
          </td>
          <td style="font-size:12px;color:#94A3B8">{{ $p->periode_bulan?->format('M Y') ?? '—' }}</td>
          <td style="font-size:12px;color:#64748B">{{ $p->dibayar_pada?->format('d M Y, H:i') ?? '—' }}</td>
          <td>
            @if($p->status === 'pending')
              <form action="{{ route('admin.pembayaran.konfirmasi', $p->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-xs" onclick="return confirm('Konfirmasi pembayaran ini?')">
                  <i class="fas fa-check"></i> Konfirmasi
                </button>
              </form>
            @else
              <span style="color:#475569;font-size:12px">—</span>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="9" style="text-align:center;color:#64748B;padding:40px">Tidak ada data pembayaran</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px">{{ $pembayaran->links('admin.partials.pagination') }}</div>
</div>

{{-- Modal Tambah Pembayaran --}}
<div class="modal-overlay" id="modal-tambah" onclick="if(event.target===this)this.classList.remove('active')">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Tambah Pembayaran Manual</div>
      <button class="modal-close" onclick="document.getElementById('modal-tambah').classList.remove('active')">×</button>
    </div>
    <form action="{{ route('admin.pembayaran.tambah') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">ID Pelanggan (Registrasi ID)</label>
        <input type="number" name="registrasi_id" class="form-control" placeholder="Contoh: 1" required>
      </div>
      <div class="form-group">
        <label class="form-label">Jumlah (Rp)</label>
        <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 150000" required min="1">
      </div>
      <div class="form-group">
        <label class="form-label">Metode Pembayaran</label>
        <select name="metode" class="form-control">
          <option value="Transfer Bank">Transfer Bank</option>
          <option value="Tunai">Tunai</option>
          <option value="QRIS">QRIS</option>
          <option value="GoPay">GoPay</option>
          <option value="OVO">OVO</option>
          <option value="Dana">Dana</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control" placeholder="Opsional">
      </div>
      <div style="display:flex;gap:8px;margin-top:8px">
        <button type="submit" class="btn btn-primary" style="flex:1">Simpan Pembayaran</button>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('modal-tambah').classList.remove('active')">Batal</button>
      </div>
    </form>
  </div>
</div>
@endsection
