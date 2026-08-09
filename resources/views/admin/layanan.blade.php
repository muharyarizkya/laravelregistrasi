@extends('admin.layouts.app')
@section('title','Layanan Pelanggan')
@section('page-title','Manajemen Layanan')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <div class="card-title">Daftar Layanan Aktif</div>
      <div class="card-subtitle">Total {{ $layanan->total() }} layanan terdaftar</div>
    </div>
  </div>

  <form method="GET" class="filter-bar">
    <select class="form-control" name="status">
      <option value="">Semua Status</option>
      <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
      <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>Nonaktif</option>
      <option value="suspend" {{ request('status')=='suspend'?'selected':'' }}>Suspend</option>
    </select>
    <select class="form-control" name="jatuh_tempo">
      <option value="">Semua Jatuh Tempo</option>
      <option value="segera" {{ request('jatuh_tempo')=='segera'?'selected':'' }}>7 Hari ke Depan</option>
      <option value="lewat" {{ request('jatuh_tempo')=='lewat'?'selected':'' }}>Sudah Lewat</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
    @if(request()->hasAny(['status','jatuh_tempo']))
      <a href="{{ route('admin.layanan') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Pelanggan</th>
          <th>No. Pelanggan</th>
          <th>Paket</th>
          <th>Status</th>
          <th>Tagihan</th>
          <th>Jatuh Tempo</th>
          <th>FUP</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @forelse($layanan as $l)
        <tr>
          <td>
            <div style="font-weight:600;font-size:13px">{{ $l->registrasi?->nama_lengkap ?? '—' }}</div>
            <div style="color:#64748B;font-size:11px">{{ $l->registrasi?->nomor_hp }}</div>
          </td>
          <td style="font-family:monospace;color:#A78BFA;font-size:12px">{{ $l->nomor_pelanggan }}</td>
          <td>
            <div style="font-weight:600;font-size:13px">{{ $l->paketWifi?->nama_paket ?? '—' }}</div>
            <div style="color:#64748B;font-size:11px">{{ $l->kecepatan_formatted }}</div>
          </td>
          <td>
            @php $s = $l->status_layanan @endphp
            <span class="badge {{ $s==='aktif'?'badge-green':($s==='suspend'?'badge-red':'badge-gray') }}">
              {{ ucfirst($s) }}
            </span>
          </td>
          <td>
            <div style="font-weight:600;color:{{ $l->tagihan_lunas?'#34D399':'#F87171' }}">{{ $l->tagihan_formatted }}</div>
            <div style="font-size:11px;color:#64748B">{{ $l->tagihan_lunas ? 'Lunas' : 'Belum Lunas' }}</div>
          </td>
          <td>
            @php
              $jt = $l->tanggal_jatuh_tempo;
              $isLewat = $jt && $jt->isPast();
              $isSegera = $jt && !$isLewat && $jt->diffInDays(now()) <= 7;
            @endphp
            <span style="color:{{ $isLewat?'#F87171':($isSegera?'#FCD34D':'#94A3B8') }};font-size:12px">
              {{ $jt?->format('d M Y') ?? '—' }}
              @if($isLewat) <span class="badge badge-red" style="font-size:9px">Lewat</span>
              @elseif($isSegera) <span class="badge badge-yellow" style="font-size:9px">Segera</span>
              @endif
            </span>
          </td>
          <td style="font-size:12px;color:#94A3B8">
            {{ $l->persentase_fup !== null ? $l->persentase_fup.'%' : 'Unlimited' }}
          </td>
          <td>
            <button onclick="openEditModal({{ $l->id }}, '{{ $l->status_layanan }}', '{{ $l->tanggal_jatuh_tempo?->format('Y-m-d') }}', {{ $l->tagihan_bulan_ini }}, {{ $l->tagihan_lunas?'true':'false' }})"
              class="btn btn-outline btn-xs"><i class="fas fa-edit"></i> Edit
            </button>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;color:#64748B;padding:40px">Tidak ada data layanan</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px">{{ $layanan->links('admin.partials.pagination') }}</div>
</div>

{{-- Modal Edit Layanan --}}
<div class="modal-overlay" id="modal-edit" onclick="if(event.target===this)this.classList.remove('active')">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Layanan</div>
      <button class="modal-close" onclick="document.getElementById('modal-edit').classList.remove('active')">×</button>
    </div>
    <form id="form-edit-layanan" method="POST">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Status Layanan</label>
        <select name="status_layanan" id="edit-status" class="form-control">
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
          <option value="suspend">Suspend</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Tanggal Jatuh Tempo</label>
        <input type="date" name="tanggal_jatuh_tempo" id="edit-jatuh-tempo" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Tagihan Bulan Ini (Rp)</label>
        <input type="number" name="tagihan_bulan_ini" id="edit-tagihan" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Tagihan Lunas</label>
        <select name="tagihan_lunas" id="edit-lunas" class="form-control">
          <option value="0">Belum Lunas</option>
          <option value="1">Lunas</option>
        </select>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-primary" style="flex:1">Simpan Perubahan</button>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('modal-edit').classList.remove('active')">Batal</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openEditModal(id, status, jatuhTempo, tagihan, lunas) {
  document.getElementById('form-edit-layanan').action = '/admin/layanan/' + id;
  document.getElementById('edit-status').value = status;
  document.getElementById('edit-jatuh-tempo').value = jatuhTempo;
  document.getElementById('edit-tagihan').value = tagihan;
  document.getElementById('edit-lunas').value = lunas ? '1' : '0';
  document.getElementById('modal-edit').classList.add('active');
}
</script>
@endpush
@endsection
