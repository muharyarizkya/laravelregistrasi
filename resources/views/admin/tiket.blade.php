@extends('admin.layouts.app')
@section('title','Tiket Gangguan')
@section('page-title','Tiket Laporan Gangguan')

@section('content')
{{-- Count Summary --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px">
  <div class="stat-card yellow">
    <div class="stat-icon orange"><i class="fas fa-inbox"></i></div>
    <div class="stat-value">{{ $countByStatus['baru'] ?? 0 }}</div>
    <div class="stat-label">Tiket Baru</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fas fa-spinner"></i></div>
    <div class="stat-value">{{ $countByStatus['diproses'] ?? 0 }}</div>
    <div class="stat-label">Diproses</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
    <div class="stat-value">{{ $countByStatus['selesai'] ?? 0 }}</div>
    <div class="stat-label">Selesai</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
    <div class="stat-value">{{ $countByStatus['ditutup'] ?? 0 }}</div>
    <div class="stat-label">Ditutup</div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">Daftar Tiket</div>
  </div>

  <form method="GET" class="filter-bar">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input class="form-control" name="search" placeholder="Cari nomor tiket / nama..." value="{{ request('search') }}">
    </div>
    <select class="form-control" name="status">
      <option value="">Semua Status</option>
      <option value="baru" {{ request('status')=='baru'?'selected':'' }}>Baru</option>
      <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
      <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
      <option value="ditutup" {{ request('status')=='ditutup'?'selected':'' }}>Ditutup</option>
    </select>
    <select class="form-control" name="prioritas">
      <option value="">Semua Prioritas</option>
      <option value="rendah" {{ request('prioritas')=='rendah'?'selected':'' }}>Rendah</option>
      <option value="sedang" {{ request('prioritas')=='sedang'?'selected':'' }}>Sedang</option>
      <option value="tinggi" {{ request('prioritas')=='tinggi'?'selected':'' }}>Tinggi</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
    @if(request()->hasAny(['search','status','prioritas']))
      <a href="{{ route('admin.tiket') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>No. Tiket</th>
          <th>Pelanggan</th>
          <th>Kategori</th>
          <th>Deskripsi</th>
          <th>Status</th>
          <th>Prioritas</th>
          <th>Dibuat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @forelse($tiket as $t)
        <tr>
          <td style="font-family:monospace;color:#A78BFA;font-size:12px;font-weight:600">{{ $t->nomor_tiket }}</td>
          <td>
            <div style="font-weight:600;font-size:13px">{{ $t->registrasi?->nama_lengkap ?? '—' }}</div>
            <div style="color:#64748B;font-size:11px">{{ $t->registrasi?->nomor_hp }}</div>
          </td>
          <td style="font-size:12px;color:#94A3B8">{{ $t->kategori }}</td>
          <td>
            <div style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;color:#94A3B8" title="{{ $t->deskripsi }}">
              {{ $t->deskripsi }}
            </div>
          </td>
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
          <td style="color:#64748B;font-size:12px">{{ $t->created_at->format('d M Y') }}</td>
          <td>
            <button onclick="openTiketModal({{ $t->id }}, '{{ $t->status }}', '{{ $t->prioritas }}', `{{ addslashes($t->catatan_admin) }}`)"
              class="btn btn-outline btn-xs"><i class="fas fa-edit"></i> Update
            </button>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;color:#64748B;padding:40px">Tidak ada tiket gangguan</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px">{{ $tiket->links('admin.partials.pagination') }}</div>
</div>

{{-- Modal Update Tiket --}}
<div class="modal-overlay" id="modal-tiket" onclick="if(event.target===this)this.classList.remove('active')">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Update Status Tiket</div>
      <button class="modal-close" onclick="document.getElementById('modal-tiket').classList.remove('active')">×</button>
    </div>
    <form id="form-tiket" method="POST">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Status Tiket</label>
        <select name="status" id="tiket-status" class="form-control">
          <option value="baru">Baru</option>
          <option value="diproses">Diproses</option>
          <option value="selesai">Selesai</option>
          <option value="ditutup">Ditutup</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Prioritas</label>
        <select name="prioritas" id="tiket-prioritas" class="form-control">
          <option value="rendah">Rendah</option>
          <option value="sedang">Sedang</option>
          <option value="tinggi">Tinggi</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Catatan Admin</label>
        <textarea name="catatan_admin" id="tiket-catatan" class="form-control" rows="3" placeholder="Tambahkan catatan penanganan..."></textarea>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-primary" style="flex:1">Simpan Update</button>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('modal-tiket').classList.remove('active')">Batal</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openTiketModal(id, status, prioritas, catatan) {
  document.getElementById('form-tiket').action = '/admin/tiket/' + id;
  document.getElementById('tiket-status').value = status;
  document.getElementById('tiket-prioritas').value = prioritas;
  document.getElementById('tiket-catatan').value = catatan;
  document.getElementById('modal-tiket').classList.add('active');
}
</script>
@endpush
@endsection
