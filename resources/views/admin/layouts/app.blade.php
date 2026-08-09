<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin Panel') — RegistrasiMobile</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --primary: #6C63FF;
  --primary-dark: #5A52D5;
  --primary-light: #EEF0FF;
  --secondary: #10B981;
  --danger: #EF4444;
  --warning: #F59E0B;
  --info: #3B82F6;
  --bg: #0F0F1A;
  --bg-card: #1A1A2E;
  --bg-card2: #16213E;
  --border: rgba(255,255,255,0.07);
  --text: #E2E8F0;
  --text-muted: #94A3B8;
  --sidebar-w: 260px;
  --header-h: 64px;
  --radius: 12px;
  --shadow: 0 4px 24px rgba(0,0,0,0.3);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh;overflow-x:hidden}

/* ── Sidebar ── */
.sidebar{width:var(--sidebar-w);background:var(--bg-card);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;transition:transform .3s}
.sidebar-brand{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.sidebar-brand .logo{width:40px;height:40px;background:linear-gradient(135deg,var(--primary),#A855F7);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff}
.sidebar-brand span{font-size:15px;font-weight:700;line-height:1.2}
.sidebar-brand small{color:var(--text-muted);font-size:11px;display:block}

.nav-section{padding:16px 12px 8px;color:var(--text-muted);font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.08em}
.nav-item{display:flex;align-items:center;gap:12px;padding:10px 16px;margin:2px 8px;border-radius:8px;color:var(--text-muted);text-decoration:none;font-size:14px;font-weight:500;transition:.2s;cursor:pointer;border:none;background:none;width:calc(100% - 16px)}
.nav-item:hover{background:rgba(108,99,255,.15);color:var(--text)}
.nav-item.active{background:linear-gradient(135deg,rgba(108,99,255,.3),rgba(168,85,247,.2));color:#fff;border-left:3px solid var(--primary)}
.nav-item i{width:18px;text-align:center}
.nav-badge{margin-left:auto;background:var(--danger);color:#fff;font-size:10px;padding:1px 7px;border-radius:20px;font-weight:600}

.sidebar-footer{margin-top:auto;padding:16px;border-top:1px solid var(--border)}
.admin-info{display:flex;align-items:center;gap:10px}
.admin-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),#A855F7);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
.admin-info span{font-size:13px;font-weight:600}
.admin-info small{color:var(--text-muted);font-size:11px}
.btn-logout{margin-left:auto;background:rgba(239,68,68,.15);border:none;color:var(--danger);padding:6px 10px;border-radius:8px;cursor:pointer;font-size:13px;transition:.2s}
.btn-logout:hover{background:var(--danger);color:#fff}

/* ── Main ── */
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{height:var(--header-h);background:var(--bg-card);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 28px;gap:16px;position:sticky;top:0;z-index:50}
.topbar-title{font-size:18px;font-weight:700;flex:1}
.topbar-time{color:var(--text-muted);font-size:13px}
.topbar-badge{background:var(--primary-light);color:var(--primary);padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600}

.content{padding:28px;flex:1}

/* ── Cards ── */
.card{background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px}
.card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.card-title{font-size:16px;font-weight:700}
.card-subtitle{color:var(--text-muted);font-size:13px;margin-top:2px}

/* Stats */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;position:relative;overflow:hidden;transition:.2s}
.stat-card:hover{border-color:rgba(108,99,255,.4);transform:translateY(-2px)}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px}
.stat-card.purple::before{background:linear-gradient(90deg,var(--primary),#A855F7)}
.stat-card.green::before{background:linear-gradient(90deg,var(--secondary),#059669)}
.stat-card.orange::before{background:linear-gradient(90deg,var(--warning),#D97706)}
.stat-card.red::before{background:linear-gradient(90deg,var(--danger),#DC2626)}
.stat-card.blue::before{background:linear-gradient(90deg,var(--info),#2563EB)}
.stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px}
.stat-icon.purple{background:rgba(108,99,255,.2);color:var(--primary)}
.stat-icon.green{background:rgba(16,185,129,.2);color:var(--secondary)}
.stat-icon.orange{background:rgba(245,158,11,.2);color:var(--warning)}
.stat-icon.red{background:rgba(239,68,68,.2);color:var(--danger)}
.stat-icon.blue{background:rgba(59,130,246,.2);color:var(--info)}
.stat-value{font-size:28px;font-weight:800;line-height:1}
.stat-label{color:var(--text-muted);font-size:12px;margin-top:4px;font-weight:500}

/* Grid */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px}

/* Table */
.table-wrap{overflow-x:auto;border-radius:8px}
table{width:100%;border-collapse:collapse;font-size:13px}
th{background:rgba(255,255,255,.04);padding:10px 14px;text-align:left;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border);white-space:nowrap}
td{padding:12px 14px;border-bottom:1px solid var(--border);vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(255,255,255,.02)}

/* Badges */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.badge-green{background:rgba(16,185,129,.15);color:#34D399}
.badge-red{background:rgba(239,68,68,.15);color:#F87171}
.badge-yellow{background:rgba(245,158,11,.15);color:#FCD34D}
.badge-blue{background:rgba(59,130,246,.15);color:#60A5FA}
.badge-gray{background:rgba(148,163,184,.15);color:#94A3B8}
.badge-purple{background:rgba(108,99,255,.15);color:#A78BFA}

/* Buttons */
.btn{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;border:none;cursor:pointer;transition:.2s;text-decoration:none}
.btn-primary{background:var(--primary);color:#fff}.btn-primary:hover{background:var(--primary-dark)}
.btn-success{background:var(--secondary);color:#fff}.btn-success:hover{background:#059669}
.btn-danger{background:var(--danger);color:#fff}.btn-danger:hover{background:#DC2626}
.btn-warning{background:var(--warning);color:#fff}.btn-warning:hover{background:#D97706}
.btn-outline{background:transparent;border:1px solid var(--border);color:var(--text)}.btn-outline:hover{background:rgba(255,255,255,.05)}
.btn-sm{padding:6px 12px;font-size:12px}
.btn-xs{padding:4px 8px;font-size:11px}

/* Forms */
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text-muted)}
.form-control{width:100%;background:rgba(255,255,255,.06);border:1px solid var(--border);border-radius:8px;padding:9px 13px;color:var(--text);font-size:13px;font-family:'Inter',sans-serif;transition:.2s}
.form-control:focus{outline:none;border-color:var(--primary);background:rgba(108,99,255,.08)}
.form-control::placeholder{color:var(--text-muted)}
select.form-control option{background:var(--bg-card);color:var(--text)}

/* Alerts */
.alert{padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:10px}
.alert-success{background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);color:#34D399}
.alert-danger{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#F87171}
.alert-warning{background:rgba(245,158,11,.15);border:1px solid rgba(245,158,11,.3);color:#FCD34D}

/* Pagination */
.pagination{display:flex;gap:4px;align-items:center;margin-top:16px}
.pagination a,.pagination span{padding:6px 12px;border-radius:6px;font-size:13px;text-decoration:none;background:var(--bg-card);border:1px solid var(--border);color:var(--text);transition:.2s}
.pagination a:hover{border-color:var(--primary);color:var(--primary)}
.pagination .active span{background:var(--primary);border-color:var(--primary);color:#fff}

/* Filter bar */
.filter-bar{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:20px}
.filter-bar .form-control{width:auto;min-width:160px}
.search-box{position:relative;flex:1;max-width:320px}
.search-box i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px}
.search-box input{padding-left:32px;width:100%}

/* Modal */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:200;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:.2s}
.modal-overlay.active{opacity:1;pointer-events:all}
.modal{background:var(--bg-card);border:1px solid var(--border);border-radius:16px;padding:28px;width:90%;max-width:520px;max-height:90vh;overflow-y:auto;transform:scale(.95);transition:.2s}
.modal-overlay.active .modal{transform:scale(1)}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.modal-title{font-size:18px;font-weight:700}
.modal-close{background:none;border:none;color:var(--text-muted);font-size:20px;cursor:pointer;padding:4px}
.modal-close:hover{color:var(--text)}

/* Avatar */
.user-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),#A855F7);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#fff;flex-shrink:0}

/* Responsive */
@media(max-width:1200px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:768px){.sidebar{transform:translateX(-100%)}.main{margin-left:0}.stats-grid{grid-template-columns:1fr 1fr}.grid-2,.grid-3{grid-template-columns:1fr}}
</style>
@stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="logo"><i class="fas fa-wifi"></i></div>
    <div>
      <span>RegistrasiMobile</span>
      <small>Admin Console</small>
    </div>
  </div>

  <nav style="flex:1;overflow-y:auto;padding:8px 0">
    <div class="nav-section">Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fas fa-chart-pie"></i> Dashboard
    </a>

    <div class="nav-section">Pelanggan</div>
    <a href="{{ route('admin.pelanggan') }}" class="nav-item {{ request()->routeIs('admin.pelanggan*') ? 'active' : '' }}">
      <i class="fas fa-users"></i> Data Pelanggan
    </a>
    <a href="{{ route('admin.peta') }}" class="nav-item {{ request()->routeIs('admin.peta') ? 'active' : '' }}">
      <i class="fas fa-map-location-dot"></i> Peta Sebaran
    </a>
    <a href="{{ route('admin.layanan') }}" class="nav-item {{ request()->routeIs('admin.layanan*') ? 'active' : '' }}">
      <i class="fas fa-network-wired"></i> Layanan Aktif
    </a>

    <div class="nav-section">Keuangan</div>
    <a href="{{ route('admin.pembayaran') }}" class="nav-item {{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}">
      <i class="fas fa-credit-card"></i> Pembayaran
    </a>
    <a href="{{ route('admin.paket-wifi') }}" class="nav-item {{ request()->routeIs('admin.paket-wifi*') ? 'active' : '' }}">
      <i class="fas fa-box"></i> Paket WiFi
    </a>

    <div class="nav-section">Laporan</div>
    <a href="{{ route('admin.tiket') }}" class="nav-item {{ request()->routeIs('admin.tiket*') ? 'active' : '' }}">
      <i class="fas fa-ticket"></i> Tiket Gangguan
      @php $pendingTickets = \App\Models\TiketGangguan::whereIn('status',['baru','diproses'])->count() @endphp
      @if($pendingTickets > 0)
        <span class="nav-badge">{{ $pendingTickets }}</span>
      @endif
    </a>
    <a href="{{ route('admin.pengumuman') }}" class="nav-item {{ request()->routeIs('admin.pengumuman*') ? 'active' : '' }}">
      <i class="fas fa-bullhorn"></i> Pengumuman
    </a>
    <a href="{{ route('admin.chat') }}" class="nav-item {{ request()->routeIs('admin.chat*') ? 'active' : '' }}">
      <i class="fas fa-comments"></i> Chat CS
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="admin-info">
      <div class="admin-avatar">A</div>
      <div>
        <span>{{ session('admin_name', 'Admin') }}</span>
        <small>Administrator</small>
      </div>
      <form action="{{ route('admin.logout') }}" method="POST" style="margin-left:auto">
        @csrf
        <button type="submit" class="btn-logout" title="Logout"><i class="fas fa-sign-out-alt"></i></button>
      </form>
    </div>
  </div>
</aside>

<!-- Main Content -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
    <div class="topbar-time" id="clock"></div>
    <div class="topbar-badge"><i class="fas fa-shield-halved"></i> Admin Panel</div>
  </div>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->has('login'))
      <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('login') }}</div>
    @endif

    @yield('content')
  </div>
</div>

<script>
function updateClock() {
  const now = new Date();
  document.getElementById('clock').textContent = now.toLocaleString('id-ID', {
    weekday:'short', day:'numeric', month:'short', year:'numeric',
    hour:'2-digit', minute:'2-digit', second:'2-digit'
  });
}
updateClock();
setInterval(updateClock, 1000);
</script>
@stack('scripts')
</body>
</html>
