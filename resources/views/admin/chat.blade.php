@extends('admin.layouts.app')
@section('title','Chat CS')
@section('page-title','Chat Customer Service')

@push('styles')
<style>
.chat-layout{display:flex;gap:0;height:calc(100vh - var(--header-h) - 56px);background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden}
.chat-list{width:280px;border-right:1px solid var(--border);display:flex;flex-direction:column;overflow:hidden}
.chat-list-header{padding:16px 20px;border-bottom:1px solid var(--border);font-weight:700;font-size:15px}
.chat-list-scroll{flex:1;overflow-y:auto}
.chat-user-item{padding:14px 16px;border-bottom:1px solid var(--border);cursor:pointer;transition:.15s;display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit}
.chat-user-item:hover{background:rgba(255,255,255,.04)}
.chat-user-item.active{background:rgba(108,99,255,.15);border-left:3px solid var(--primary)}
.chat-user-name{font-size:13px;font-weight:600}
.chat-user-last{color:#64748B;font-size:11px;margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.chat-main{flex:1;display:flex;flex-direction:column}
.chat-header{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.chat-messages{flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:12px}
.msg{max-width:75%;padding:10px 14px;border-radius:12px;font-size:13px;line-height:1.5}
.msg-user{background:rgba(255,255,255,.08);align-self:flex-start;border-radius:0 12px 12px 12px}
.msg-admin{background:linear-gradient(135deg,rgba(108,99,255,.4),rgba(168,85,247,.3));align-self:flex-end;border-radius:12px 12px 0 12px}
.msg-time{font-size:10px;color:#475569;margin-top:4px}
.chat-input{padding:16px 20px;border-top:1px solid var(--border);display:flex;gap:10px}
.chat-input textarea{flex:1;resize:none;height:44px;padding:10px 14px;line-height:1.4}
.chat-empty{flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;color:#475569}
</style>
@endpush

@section('content')
<div class="chat-layout">
  {{-- List Conversations --}}
  <div class="chat-list">
    <div class="chat-list-header"><i class="fas fa-comments" style="color:#6C63FF"></i> Percakapan</div>
    <div class="chat-list-scroll">
      @forelse($conversations as $c)
        <a href="{{ route('admin.chat', ['user_id' => $c->registrasi_id]) }}"
           class="chat-user-item {{ $activeId == $c->registrasi_id ? 'active' : '' }}">
          <div class="user-avatar" style="width:36px;height:36px;font-size:13px;flex-shrink:0">
            {{ strtoupper(substr($c->registrasi?->nama_lengkap ?? '?', 0, 1)) }}
          </div>
          <div style="overflow:hidden;flex:1">
            <div class="chat-user-name">{{ $c->registrasi?->nama_lengkap ?? 'Pengguna #'.$c->registrasi_id }}</div>
            <div class="chat-user-last">{{ $c->total_msg }} pesan &bull; {{ \Carbon\Carbon::parse($c->last_msg)->diffForHumans() }}</div>
          </div>
        </a>
      @empty
        <div style="padding:24px;text-align:center;color:#475569;font-size:13px">Belum ada percakapan</div>
      @endforelse
    </div>
  </div>

  {{-- Chat Main --}}
  <div class="chat-main">
    @if($activeUser)
      <div class="chat-header">
        <div class="user-avatar">{{ strtoupper(substr($activeUser->nama_lengkap, 0, 1)) }}</div>
        <div>
          <div style="font-weight:700">{{ $activeUser->nama_lengkap }}</div>
          <div style="color:#64748B;font-size:12px">{{ $activeUser->nomor_hp }}</div>
        </div>
        <a href="{{ route('admin.pelanggan.detail', $activeUser->id) }}" class="btn btn-outline btn-sm" style="margin-left:auto">
          <i class="fas fa-user"></i> Lihat Profil
        </a>
      </div>

      <div class="chat-messages" id="chat-messages">
        @forelse($activeMessages as $msg)
          <div>
            <div class="msg {{ $msg->pengirim === 'admin' ? 'msg-admin' : 'msg-user' }}">
              {{ $msg->pesan }}
            </div>
            <div class="msg-time" style="{{ $msg->pengirim === 'admin' ? 'text-align:right' : '' }}">
              {{ $msg->pengirim === 'admin' ? 'Admin CS' : $activeUser->nama_lengkap }}
              &bull; {{ $msg->created_at->format('d M, H:i') }}
            </div>
          </div>
        @empty
          <div style="text-align:center;color:#475569;font-size:13px;margin:auto">Belum ada pesan</div>
        @endforelse
      </div>

      <div class="chat-input">
        <form action="{{ route('admin.chat.reply') }}" method="POST" style="display:flex;gap:10px;flex:1">
          @csrf
          <input type="hidden" name="registrasi_id" value="{{ $activeUser->id }}">
          <textarea name="pesan" class="form-control" placeholder="Ketik balasan..." required></textarea>
          <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
        </form>
      </div>
    @else
      <div class="chat-empty">
        <i class="fas fa-comments" style="font-size:48px;color:rgba(108,99,255,.3)"></i>
        <div style="font-size:15px;color:#475569">Pilih percakapan untuk membalas pesan</div>
      </div>
    @endif
  </div>
</div>

@push('scripts')
<script>
  const chatMessages = document.getElementById('chat-messages');
  if (chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;
</script>
@endpush
@endsection
