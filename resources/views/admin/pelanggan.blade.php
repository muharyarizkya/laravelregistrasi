@extends('admin.layouts.app')
@section('title','Data Pelanggan')
@section('page-title','Data Pelanggan')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <div class="card-title">Daftar Pelanggan</div>
      <div class="card-subtitle">Total {{ $pelanggan->total() }} pelanggan terdaftar</div>
    </div>
  </div>

  <form method="GET" class="filter-bar">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input class="form-control" name="search" placeholder="Cari nama, NIK, no HP..." value="{{ request('search') }}">
    </div>
    <select class="form-control" name="status" style="width:180px">
      <option value="">Semua Status</option>
      <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
      <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>Nonaktif</option>
      <option value="suspend" {{ request('status')=='suspend'?'selected':'' }}>Suspend</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
    @if(request()->hasAny(['search','status']))
      <a href="{{ route('admin.pelanggan') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Pelanggan</th>
          <th>NIK</th>
          <th>No. HP</th>
          <th>Paket</th>
          <th>Status Layanan</th>
          <th>Jatuh Tempo</th>
          <th>Tagihan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @forelse($pelanggan as $p)
        @php $layanan = $p->layananPelanggan @endphp
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div class="user-avatar">{{ strtoupper(substr($p->nama_lengkap,0,1)) }}</div>
              <div>
                <div style="font-weight:600">{{ $p->nama_lengkap }}</div>
                <div style="color:#64748B;font-size:11px">{{ $p->kabupaten_nama }}, {{ $p->provinsi_nama }}</div>
              </div>
            </div>
          </td>
          <td style="font-family:monospace;font-size:12px;color:#94A3B8">{{ $p->nik }}</td>
          <td style="color:#94A3B8;font-size:13px">{{ $p->nomor_hp }}</td>
          <td>
            @if($layanan?->paketWifi)
              <div style="font-weight:600;font-size:13px">{{ $layanan->paketWifi->nama_paket }}</div>
              <div style="color:#64748B;font-size:11px">{{ $layanan->paketWifi->kecepatan_mbps }} Mbps</div>
            @else
              <span style="color:#475569;font-size:12px">—</span>
            @endif
          </td>
          <td>
            @if($layanan)
              @php $s = $layanan->status_layanan @endphp
              <span class="badge {{ $s==='aktif'?'badge-green':($s==='suspend'?'badge-red':'badge-gray') }}">
                <i class="fas fa-circle" style="font-size:6px"></i> {{ ucfirst($s) }}
              </span>
            @else
              <span class="badge badge-yellow">Belum Ada Layanan</span>
            @endif
          </td>
          <td style="font-size:12px;color:#94A3B8">
            {{ $layanan?->tanggal_jatuh_tempo?->format('d M Y') ?? '—' }}
          </td>
          <td>
            @if($layanan)
              <div style="font-weight:600;font-size:13px;color:{{ $layanan->tagihan_lunas ? '#34D399' : '#F87171' }}">
                {{ $layanan->tagihan_formatted }}
              </div>
              <div style="font-size:11px;color:#64748B">{{ $layanan->tagihan_lunas ? 'Lunas' : 'Belum Lunas' }}</div>
            @else
              <span style="color:#475569">—</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.pelanggan.detail', $p->id) }}" class="btn btn-outline btn-xs">
              <i class="fas fa-eye"></i> Detail
            </a>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;color:#64748B;padding:40px">Tidak ada data pelanggan</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div style="margin-top:16px">{{ $pelanggan->links('admin.partials.pagination') }}</div>
</div>
@endsection
