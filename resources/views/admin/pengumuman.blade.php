@extends('admin.layouts.app')
@section('title','Pengumuman')
@section('page-title','Manajemen Pengumuman')

@section('content')
<div style="display:flex;gap:20px;align-items:flex-start">
  {{-- List Pengumuman --}}
  <div style="flex:2">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Daftar Pengumuman</div>
        <div class="card-subtitle">Total {{ $pengumuman->total() }} pengumuman</div>
      </div>
      <div style="display:flex;flex-direction:column;gap:12px">
      @forelse($pengumuman as $p)
        @php
          $tipeColor = match($p->tipe){
            'peringatan'=>'badge-yellow','promo'=>'badge-purple','gangguan'=>'badge-red',default=>'badge-blue'
          };
          $tipeIcon = match($p->tipe){
            'peringatan'=>'fa-triangle-exclamation','promo'=>'fa-tag','gangguan'=>'fa-bolt',default=>'fa-circle-info'
          };
        @endphp
        <div style="background:rgba(255,255,255,.04);border:1px solid {{ $p->is_active?'rgba(108,99,255,.2)':'rgba(255,255,255,.05)' }};border-radius:12px;padding:16px 20px">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px">
            <div style="flex:1">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                <span class="badge {{ $tipeColor }}"><i class="fas {{ $tipeIcon }}"></i> {{ ucfirst($p->tipe) }}</span>
                <span class="badge {{ $p->is_active?'badge-green':'badge-gray' }}">{{ $p->is_active?'Aktif':'Nonaktif' }}</span>
                <span style="color:#475569;font-size:11px">{{ $p->published_at?->format('d M Y') ?? $p->created_at->format('d M Y') }}</span>
              </div>
              <div style="font-size:15px;font-weight:700;margin-bottom:4px">{{ $p->judul }}</div>
              <div style="color:#94A3B8;font-size:13px;line-height:1.5">{{ $p->ringkasan ?? Str::limit($p->isi, 120) }}</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0">
              <form action="{{ route('admin.pengumuman.toggle', $p->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-xs {{ $p->is_active?'btn-warning':'btn-success' }}">
                  <i class="fas fa-{{ $p->is_active?'eye-slash':'eye' }}"></i> {{ $p->is_active?'Sembunyikan':'Tampilkan' }}
                </button>
              </form>
              <form action="{{ route('admin.pengumuman.delete', $p->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Hapus pengumuman ini?')">
                  <i class="fas fa-trash"></i> Hapus
                </button>
              </form>
            </div>
          </div>
        </div>
      @empty
        <div style="text-align:center;padding:40px;color:#64748B">Belum ada pengumuman</div>
      @endforelse
      </div>
      <div style="margin-top:16px">{{ $pengumuman->links('admin.partials.pagination') }}</div>
    </div>
  </div>

  {{-- Form Buat Pengumuman --}}
  <div style="flex:1">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-bullhorn" style="color:#F59E0B"></i> Buat Pengumuman</div>
      </div>
      <form action="{{ route('admin.pengumuman.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">Tipe</label>
          <select name="tipe" class="form-control">
            <option value="info">ℹ️ Info</option>
            <option value="peringatan">⚠️ Peringatan</option>
            <option value="promo">🏷️ Promo</option>
            <option value="gangguan">⚡ Gangguan</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Judul</label>
          <input type="text" name="judul" class="form-control" placeholder="Judul pengumuman..." required maxlength="200">
        </div>
        <div class="form-group">
          <label class="form-label">Ringkasan (opsional)</label>
          <input type="text" name="ringkasan" class="form-control" placeholder="Ringkasan singkat..." maxlength="150">
        </div>
        <div class="form-group">
          <label class="form-label">Isi Pengumuman</label>
          <textarea name="isi" class="form-control" rows="5" placeholder="Tulis isi pengumuman lengkap..." required></textarea>
        </div>
        <div class="form-group" style="display:flex;align-items:center;gap:10px">
          <input type="checkbox" name="is_active" id="is_active" value="1" checked style="width:16px;height:16px;accent-color:#6C63FF">
          <label for="is_active" class="form-label" style="margin:0;cursor:pointer">Langsung Publikasikan</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-paper-plane"></i> Publikasikan</button>
      </form>
    </div>
  </div>
</div>
@endsection
