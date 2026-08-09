@extends('admin.layouts.app')
@section('title','Paket WiFi')
@section('page-title','Manajemen Paket WiFi')

@section('content')
<div style="display:flex;gap:20px;align-items:flex-start">
  {{-- List Paket --}}
  <div style="flex:2">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Daftar Paket WiFi</div>
      </div>
      <div style="display:flex;flex-direction:column;gap:12px">
      @forelse($paket as $p)
        <div style="background:rgba(255,255,255,.04);border:1px solid {{ $p->is_active?'rgba(16,185,129,.2)':'rgba(255,255,255,.05)' }};border-radius:12px;padding:18px 20px;display:flex;align-items:center;gap:16px">
          <div style="width:56px;height:56px;background:linear-gradient(135deg,rgba(108,99,255,.3),rgba(168,85,247,.2));border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <span style="font-size:18px;font-weight:800;color:#A78BFA">{{ $p->kecepatan_mbps >= 1000 ? ($p->kecepatan_mbps/1000).'G' : $p->kecepatan_mbps.'M' }}</span>
          </div>
          <div style="flex:1">
            <div style="font-size:16px;font-weight:700">{{ $p->nama_paket }}</div>
            <div style="color:#94A3B8;font-size:13px;margin-top:2px">{{ $p->kecepatan_mbps }} Mbps &bull; FUP: {{ $p->fup_gb ? $p->fup_gb.' GB' : 'Unlimited' }}</div>
            @if($p->deskripsi)
              <div style="color:#64748B;font-size:12px;margin-top:4px">{{ $p->deskripsi }}</div>
            @endif
            <div style="margin-top:6px;display:flex;gap:8px;align-items:center">
              <span style="font-size:18px;font-weight:800;color:#34D399">Rp {{ number_format($p->harga_bulanan,0,',','.') }}</span>
              <span style="color:#64748B;font-size:12px">/bulan</span>
              <span class="badge {{ $p->is_active?'badge-green':'badge-gray' }}">{{ $p->is_active?'Aktif':'Nonaktif' }}</span>
              <span style="color:#64748B;font-size:12px">{{ $p->layanan_pelanggan_count }} pengguna</span>
            </div>
          </div>
          <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0">
            <button onclick="openEditPaket({{ $p->id }}, '{{ $p->nama_paket }}', {{ $p->kecepatan_mbps }}, {{ $p->harga_bulanan }}, {{ $p->fup_gb ?? 'null' }}, '{{ $p->deskripsi }}')"
              class="btn btn-outline btn-xs"><i class="fas fa-edit"></i> Edit
            </button>
            <form action="{{ route('admin.paket-wifi.toggle', $p->id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-xs {{ $p->is_active?'btn-warning':'btn-success' }}">
                <i class="fas fa-{{ $p->is_active?'pause':'play' }}"></i> {{ $p->is_active?'Nonaktifkan':'Aktifkan' }}
              </button>
            </form>
          </div>
        </div>
      @empty
        <div style="text-align:center;padding:40px;color:#64748B">Belum ada paket WiFi</div>
      @endforelse
      </div>
    </div>
  </div>

  {{-- Form Tambah Paket --}}
  <div style="flex:1">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-plus-circle" style="color:#6C63FF"></i> Tambah Paket</div>
      </div>
      <form action="{{ route('admin.paket-wifi.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">Nama Paket</label>
          <input type="text" name="nama_paket" class="form-control" placeholder="Contoh: Fiber 100 Mbps" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kecepatan (Mbps)</label>
          <input type="number" name="kecepatan_mbps" class="form-control" placeholder="Contoh: 100" required min="1">
        </div>
        <div class="form-group">
          <label class="form-label">Harga Bulanan (Rp)</label>
          <input type="number" name="harga_bulanan" class="form-control" placeholder="Contoh: 150000" required min="0">
        </div>
        <div class="form-group">
          <label class="form-label">FUP (GB) — kosongkan jika Unlimited</label>
          <input type="number" name="fup_gb" class="form-control" placeholder="Kosongkan untuk Unlimited" min="0">
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi singkat paket..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-plus"></i> Tambah Paket</button>
      </form>
    </div>
  </div>
</div>

{{-- Modal Edit Paket --}}
<div class="modal-overlay" id="modal-edit-paket" onclick="if(event.target===this)this.classList.remove('active')">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Paket WiFi</div>
      <button class="modal-close" onclick="document.getElementById('modal-edit-paket').classList.remove('active')">×</button>
    </div>
    <form id="form-edit-paket" method="POST">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Nama Paket</label>
        <input type="text" name="nama_paket" id="ep-nama" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Kecepatan (Mbps)</label>
        <input type="number" name="kecepatan_mbps" id="ep-kecepatan" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Harga Bulanan (Rp)</label>
        <input type="number" name="harga_bulanan" id="ep-harga" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">FUP (GB)</label>
        <input type="number" name="fup_gb" id="ep-fup" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" id="ep-deskripsi" class="form-control" rows="2"></textarea>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-primary" style="flex:1">Simpan</button>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('modal-edit-paket').classList.remove('active')">Batal</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openEditPaket(id, nama, kecepatan, harga, fup, deskripsi) {
  document.getElementById('form-edit-paket').action = '/admin/paket-wifi/' + id;
  document.getElementById('ep-nama').value = nama;
  document.getElementById('ep-kecepatan').value = kecepatan;
  document.getElementById('ep-harga').value = harga;
  document.getElementById('ep-fup').value = fup || '';
  document.getElementById('ep-deskripsi').value = deskripsi || '';
  document.getElementById('modal-edit-paket').classList.add('active');
}
</script>
@endpush
@endsection
