@extends('admin.layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')
{{-- Stats Grid --}}
<div class="stats-grid">
  <div class="stat-card purple">
    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
    <div class="stat-value">{{ number_format($stats['total_pelanggan']) }}</div>
    <div class="stat-label">Total Pelanggan</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-wifi"></i></div>
    <div class="stat-value">{{ number_format($stats['layanan_aktif']) }}</div>
    <div class="stat-label">Layanan Aktif</div>
  </div>
  <div class="stat-card orange">
    <div class="stat-icon orange"><i class="fas fa-file-invoice-dollar"></i></div>
    <div class="stat-value">{{ number_format($stats['belum_bayar']) }}</div>
    <div class="stat-label">Belum Bayar</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-wallet"></i></div>
    <div class="stat-value" style="font-size:20px">Rp {{ number_format($stats['pendapatan_bulan'],0,',','.') }}</div>
    <div class="stat-label">Pendapatan Bulan Ini</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon red"><i class="fas fa-ticket"></i></div>
    <div class="stat-value">{{ number_format($stats['tiket_pending']) }}</div>
    <div class="stat-label">Tiket Pending</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
    <div class="stat-value">{{ number_format($stats['tiket_selesai']) }}</div>
    <div class="stat-label">Tiket Selesai</div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple"><i class="fas fa-box"></i></div>
    <div class="stat-value">{{ number_format($stats['total_paket']) }}</div>
    <div class="stat-label">Paket Aktif</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon red"><i class="fas fa-ban"></i></div>
    <div class="stat-value">{{ number_format($stats['layanan_suspend']) }}</div>
    <div class="stat-label">Layanan Suspend</div>
  </div>
</div>

<div class="grid-2">
  {{-- Pelanggan Baru --}}
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Pelanggan Terbaru</div>
        <div class="card-subtitle">5 registrasi terbaru</div>
      </div>
      <a href="{{ route('admin.pelanggan') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nama</th><th>No. HP</th><th>Status</th><th>Waktu</th></tr></thead>
        <tbody>
        @forelse($pelangganBaru as $p)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <div class="user-avatar" style="width:30px;height:30px;font-size:12px">{{ strtoupper(substr($p->nama_lengkap,0,1)) }}</div>
                <div>
                  <div style="font-weight:600;font-size:13px">{{ $p->nama_lengkap }}</div>
                  <div style="color:#64748B;font-size:11px">NIK: {{ substr($p->nik,0,6).'**...' }}</div>
                </div>
              </div>
            </td>
            <td style="color:#94A3B8;font-size:12px">{{ $p->nomor_hp }}</td>
            <td>
              @if($p->layananPelanggan)
                @php $s = $p->layananPelanggan->status_layanan @endphp
                <span class="badge {{ $s==='aktif'?'badge-green':($s==='suspend'?'badge-red':'badge-gray') }}">
                  {{ ucfirst($s) }}
                </span>
              @else
                <span class="badge badge-yellow">Belum Ada Layanan</span>
              @endif
            </td>
            <td style="color:#64748B;font-size:11px">{{ $p->created_at->diffForHumans() }}</td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:#64748B;padding:24px">Belum ada data</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Tiket Terbaru --}}
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Tiket Gangguan Terbaru</div>
        <div class="card-subtitle">Perlu penanganan segera</div>
      </div>
      <a href="{{ route('admin.tiket') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Tiket</th><th>Pelanggan</th><th>Status</th><th>Prioritas</th></tr></thead>
        <tbody>
        @forelse($tiketTerbaru as $t)
          <tr>
            <td>
              <div style="font-weight:600;font-size:12px;color:#A78BFA">{{ $t->nomor_tiket }}</div>
              <div style="color:#64748B;font-size:11px">{{ $t->kategori }}</div>
            </td>
            <td style="font-size:12px">{{ $t->registrasi?->nama_lengkap ?? '-' }}</td>
            <td>
              @php $s = $t->status @endphp
              <span class="badge {{ $s==='selesai'?'badge-green':($s==='diproses'?'badge-blue':($s==='baru'?'badge-yellow':'badge-gray')) }}">
                {{ ucfirst($s) }}
              </span>
            </td>
            <td>
              @php $pr = $t->prioritas @endphp
              <span class="badge {{ $pr==='tinggi'?'badge-red':($pr==='sedang'?'badge-yellow':'badge-blue') }}">
                {{ ucfirst($pr) }}
              </span>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:#64748B;padding:24px">Tidak ada tiket pending</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Pendapatan Chart --}}
<div class="card" style="margin-top:20px">
  <div class="card-header">
    <div>
      <div class="card-title">Pendapatan 6 Bulan Terakhir</div>
      <div class="card-subtitle">Riwayat pembayaran yang berhasil</div>
    </div>
  </div>
  <div style="display:flex;align-items:flex-end;gap:12px;height:180px;padding-top:20px">
    @php
      $maxVal = $pendapatanPerBulan->max('total') ?: 1;
      $bulanNames = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    @endphp
    @forelse($pendapatanPerBulan as $item)
      @php $h = max(8, ($item->total / $maxVal) * 140) @endphp
      <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:8px">
        <div style="font-size:11px;color:#94A3B8;font-weight:600">Rp {{ number_format($item->total/1000000,1) }}jt</div>
        <div style="width:100%;background:linear-gradient(180deg,#6C63FF,#A855F7);border-radius:6px 6px 0 0;height:{{ $h }}px;min-height:8px;transition:.3s"></div>
        <div style="font-size:11px;color:#64748B">{{ $bulanNames[$item->bulan] }} {{ substr($item->tahun,2) }}</div>
      </div>
    @empty
      <div style="width:100%;text-align:center;color:#64748B;padding:40px">Belum ada data pendapatan</div>
    @endforelse
  </div>
</div>
@endsection
