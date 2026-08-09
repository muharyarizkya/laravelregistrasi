@extends('admin.layouts.app')
@section('title','Detail Pelanggan')
@section('page-title','Detail Pelanggan')

@section('content')
@php $layanan = $pelanggan->layananPelanggan @endphp

<div style="margin-bottom:16px">
  <a href="{{ route('admin.pelanggan') }}" class="btn btn-outline btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

<div class="grid-2" style="margin-bottom:20px">
  {{-- Info Pelanggan --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-user" style="color:#6C63FF"></i> Informasi Pelanggan</div>
    </div>
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
      @if($pelanggan->foto_profil_url)
        <img src="{{ $pelanggan->foto_profil_url }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:2px solid rgba(108,99,255,.4)">
      @else
        <div class="user-avatar" style="width:64px;height:64px;font-size:24px">{{ strtoupper(substr($pelanggan->nama_lengkap,0,1)) }}</div>
      @endif
      <div>
        <div style="font-size:20px;font-weight:700">{{ $pelanggan->nama_lengkap }}</div>
        <div style="color:#94A3B8;font-size:13px">NIK: {{ $pelanggan->nik }}</div>
        <div style="color:#94A3B8;font-size:13px">{{ $pelanggan->nomor_hp }}</div>
      </div>
    </div>
    @foreach([
      ['Provinsi', $pelanggan->provinsi_nama],
      ['Kabupaten/Kota', $pelanggan->kabupaten_nama],
      ['Kecamatan', $pelanggan->kecamatan_nama],
      ['Kelurahan', $pelanggan->kelurahan_nama],
      ['Alamat', $pelanggan->alamat_lengkap],
      ['Kode Pos', $pelanggan->kode_pos],
      ['Terdaftar', $pelanggan->created_at->format('d M Y, H:i')],
    ] as [$label, $val])
    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:13px">
      <span style="color:#64748B">{{ $label }}</span>
      <span style="font-weight:500;text-align:right;max-width:220px">{{ $val ?? '—' }}</span>
    </div>
    @endforeach
  </div>

  {{-- Info Layanan --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-wifi" style="color:#10B981"></i> Status Layanan</div>
      @if($layanan)
        <span class="badge {{ $layanan->status_layanan==='aktif'?'badge-green':($layanan->status_layanan==='suspend'?'badge-red':'badge-gray') }}">
          {{ ucfirst($layanan->status_layanan) }}
        </span>
      @endif
    </div>

    @if($layanan)
      @foreach([
        ['No. Pelanggan', $layanan->nomor_pelanggan],
        ['SSID', $layanan->ssid],
        ['Paket', $layanan->paketWifi?->nama_paket.' ('.$layanan->kecepatan_formatted.')'],
        ['Harga Bulanan', $layanan->tagihan_formatted],
        ['Tagihan Lunas', $layanan->tagihan_lunas ? '✅ Sudah Lunas' : '❌ Belum Lunas'],
        ['Aktivasi', $layanan->tanggal_aktivasi?->format('d M Y')],
        ['Jatuh Tempo', $layanan->tanggal_jatuh_tempo?->format('d M Y')],
        ['Perangkat Terhubung', $layanan->perangkat_terhubung.' perangkat'],
        ['Penggunaan FUP', ($layanan->persentase_fup !== null ? $layanan->persentase_fup.'%' : 'Unlimited')],
      ] as [$label, $val])
      <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:13px">
        <span style="color:#64748B">{{ $label }}</span>
        <span style="font-weight:500">{{ $val ?? '—' }}</span>
      </div>
      @endforeach

      {{-- Update Status Layanan --}}
      <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" style="margin-top:16px">
        @csrf @method('PUT')
        <div style="display:flex;gap:8px">
          <select name="status_layanan" class="form-control">
            <option value="aktif" {{ $layanan->status_layanan==='aktif'?'selected':'' }}>Aktif</option>
            <option value="nonaktif" {{ $layanan->status_layanan==='nonaktif'?'selected':'' }}>Nonaktif</option>
            <option value="suspend" {{ $layanan->status_layanan==='suspend'?'selected':'' }}>Suspend</option>
          </select>
          <button type="submit" class="btn btn-primary btn-sm">Update Status</button>
        </div>
      </form>
    @else
      <div style="text-align:center;padding:40px;color:#64748B">
        <i class="fas fa-wifi-slash" style="font-size:32px;margin-bottom:8px;display:block"></i>
        Pelanggan ini belum memiliki layanan aktif
      </div>
    @endif
  </div>
</div>

{{-- Riwayat Pembayaran --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-credit-card" style="color:#F59E0B"></i> Riwayat Pembayaran</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>No. Transaksi</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Periode</th><th>Tanggal Bayar</th></tr></thead>
      <tbody>
      @forelse($pelanggan->riwayatPembayaran as $r)
        <tr>
          <td style="font-family:monospace;color:#A78BFA;font-size:12px">{{ $r->nomor_transaksi }}</td>
          <td style="font-weight:600">{{ $r->jumlah_formatted }}</td>
          <td style="color:#94A3B8;font-size:12px">{{ $r->metode_pembayaran }}</td>
          <td>
            <span class="badge {{ $r->status==='sukses'?'badge-green':($r->status==='pending'?'badge-yellow':'badge-red') }}">
              {{ ucfirst($r->status) }}
            </span>
          </td>
          <td style="color:#94A3B8;font-size:12px">{{ $r->periode_bulan?->format('M Y') ?? '—' }}</td>
          <td style="color:#94A3B8;font-size:12px">{{ $r->dibayar_pada?->format('d M Y, H:i') ?? '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:#64748B;padding:24px">Belum ada riwayat pembayaran</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Tiket Gangguan --}}
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-ticket" style="color:#EF4444"></i> Tiket Gangguan</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>No. Tiket</th><th>Kategori</th><th>Status</th><th>Prioritas</th><th>Dibuat</th></tr></thead>
      <tbody>
      @forelse($tiket as $t)
        <tr>
          <td style="font-family:monospace;color:#A78BFA;font-size:12px">{{ $t->nomor_tiket }}</td>
          <td style="font-size:12px">{{ $t->kategori }}</td>
          <td>
            <span class="badge {{ $t->status==='selesai'?'badge-green':($t->status==='diproses'?'badge-blue':'badge-yellow') }}">
              {{ ucfirst($t->status) }}
            </span>
          </td>
          <td>
            <span class="badge {{ $t->prioritas==='tinggi'?'badge-red':($t->prioritas==='sedang'?'badge-yellow':'badge-blue') }}">
              {{ ucfirst($t->prioritas) }}
            </span>
          </td>
          <td style="color:#64748B;font-size:12px">{{ $t->created_at->format('d M Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:#64748B;padding:24px">Tidak ada tiket gangguan</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
