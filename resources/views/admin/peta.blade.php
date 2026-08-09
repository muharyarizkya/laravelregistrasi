@extends('admin.layouts.app')
@section('title','Peta Sebaran Pelanggan')
@section('page-title','Peta Sebaran Pelanggan')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
.peta-wrapper { display: flex; gap: 20px; height: calc(100vh - var(--header-h) - 80px); min-height: 600px; }

/* ── Panel Kiri (Statistik + Daftar) ── */
.peta-sidebar {
  width: 320px;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  gap: 14px;
  overflow-y: auto;
}

.peta-stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.peta-stat {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 14px 16px;
  text-align: center;
}
.peta-stat .val { font-size: 22px; font-weight: 800; }
.peta-stat .lbl { color: var(--text-muted); font-size: 11px; margin-top: 2px; }

.provinsi-list {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
  flex: 1;
}
.provinsi-list-header {
  padding: 12px 16px;
  border-bottom: 1px solid var(--border);
  font-weight: 700;
  font-size: 13px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.provinsi-list-scroll { overflow-y: auto; max-height: 300px; }
.provinsi-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 9px 16px;
  border-bottom: 1px solid rgba(255,255,255,.04);
  font-size: 12px;
  transition: .15s;
  cursor: pointer;
}
.provinsi-item:hover { background: rgba(108,99,255,.1); }
.provinsi-item:last-child { border-bottom: none; }
.provinsi-bar-wrap { flex: 1; height: 4px; background: rgba(255,255,255,.08); border-radius: 4px; margin: 0 10px; }
.provinsi-bar { height: 100%; border-radius: 4px; background: linear-gradient(90deg, #6C63FF, #A855F7); }

/* ── Filter Panel ── */
.filter-panel {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 14px 16px;
}
.filter-panel-title { font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 10px; text-transform: uppercase; letter-spacing: .06em; }
.filter-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.chip {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  border: 1px solid var(--border);
  background: transparent;
  color: var(--text-muted);
  cursor: pointer;
  transition: .15s;
}
.chip:hover, .chip.active { border-color: currentColor; }
.chip.green { color: #34D399; }.chip.green.active { background: rgba(16,185,129,.15); }
.chip.red { color: #F87171; }.chip.red.active { background: rgba(239,68,68,.15); }
.chip.yellow { color: #FCD34D; }.chip.yellow.active { background: rgba(245,158,11,.15); }
.chip.gray { color: #94A3B8; }.chip.gray.active { background: rgba(148,163,184,.15); }
.chip.all { color: #A78BFA; }.chip.all.active { background: rgba(108,99,255,.15); border-color: #6C63FF; }

/* ── Map ── */
.peta-map-wrap {
  flex: 1;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  position: relative;
}
#map { width: 100%; height: 100%; }

.map-badge {
  position: absolute;
  top: 12px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 1000;
  background: rgba(15,15,26,.85);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(108,99,255,.3);
  border-radius: 20px;
  padding: 6px 16px;
  font-size: 12px;
  font-weight: 600;
  color: #A78BFA;
  pointer-events: none;
  white-space: nowrap;
}

/* ── Popup override ── */
.leaflet-popup-content-wrapper {
  background: #1A1A2E !important;
  border: 1px solid rgba(108,99,255,.3) !important;
  border-radius: 12px !important;
  color: #E2E8F0 !important;
  box-shadow: 0 8px 32px rgba(0,0,0,.5) !important;
}
.leaflet-popup-tip { background: #1A1A2E !important; }
.leaflet-popup-content { margin: 14px 16px !important; font-family: 'Inter', sans-serif; }
.popup-name { font-size: 14px; font-weight: 700; margin-bottom: 6px; }
.popup-row { font-size: 12px; color: #94A3B8; margin: 3px 0; display: flex; gap: 6px; align-items: center; }
.popup-row i { width: 14px; text-align: center; }
.popup-link {
  display: inline-flex; align-items: center; gap: 6px;
  margin-top: 10px; padding: 5px 12px;
  background: rgba(108,99,255,.2); border: 1px solid rgba(108,99,255,.4);
  border-radius: 6px; color: #A78BFA; font-size: 11px; font-weight: 600;
  text-decoration: none; transition: .15s;
}
.popup-link:hover { background: rgba(108,99,255,.35); }

/* ── Cluster count ── */
.cluster-icon { border: none !important; background: none !important; }
</style>
@endpush

@section('content')
<div class="peta-wrapper">

  {{-- ── Sidebar Kiri ── --}}
  <div class="peta-sidebar">

    {{-- Stats --}}
    <div class="peta-stat-row">
      <div class="peta-stat purple">
        <div class="val" style="color:#A78BFA">{{ $totalDenganKoordinat }}</div>
        <div class="lbl">Terplot di Peta</div>
      </div>
      <div class="peta-stat red">
        <div class="val" style="color:#F87171">{{ $totalTanpaKoordinat }}</div>
        <div class="lbl">Tanpa Koordinat</div>
      </div>
      <div class="peta-stat green">
        <div class="val" style="color:#34D399">{{ $sebaranProvinsi->count() }}</div>
        <div class="lbl">Provinsi</div>
      </div>
      <div class="peta-stat orange">
        <div class="val" style="color:#FCD34D">{{ $pelanggan->count() }}</div>
        <div class="lbl">Total Marker</div>
      </div>
    </div>

    {{-- Filter Status --}}
    <div class="filter-panel">
      <div class="filter-panel-title"><i class="fas fa-filter"></i> Filter Status Layanan</div>
      <div class="filter-chips">
        <button class="chip all active" onclick="filterMarkers('semua', this)">🌐 Semua</button>
        <button class="chip green" onclick="filterMarkers('aktif', this)">✅ Aktif</button>
        <button class="chip red" onclick="filterMarkers('suspend', this)">🚫 Suspend</button>
        <button class="chip yellow" onclick="filterMarkers('tidak_ada', this)">⚠️ Belum Ada Layanan</button>
        <button class="chip gray" onclick="filterMarkers('nonaktif', this)">⏸ Nonaktif</button>
      </div>
    </div>

    {{-- Sebaran Provinsi --}}
    <div class="provinsi-list">
      <div class="provinsi-list-header">
        <i class="fas fa-chart-bar" style="color:#6C63FF"></i>
        Sebaran per Provinsi
      </div>
      <div class="provinsi-list-scroll">
        @php $maxProv = $sebaranProvinsi->max('total') ?: 1; @endphp
        @forelse($sebaranProvinsi as $prov)
          <div class="provinsi-item" onclick="flyToProvinsi('{{ $prov->provinsi_nama }}')">
            <div style="font-weight:600;min-width:130px">{{ $prov->provinsi_nama ?? 'Tidak Diketahui' }}</div>
            <div class="provinsi-bar-wrap">
              <div class="provinsi-bar" style="width:{{ round(($prov->total / $maxProv) * 100) }}%"></div>
            </div>
            <span class="badge badge-purple" style="font-size:10px;white-space:nowrap">{{ $prov->total }} org</span>
          </div>
        @empty
          <div style="padding:24px;text-align:center;color:#475569;font-size:13px">Belum ada data koordinat</div>
        @endforelse
      </div>
    </div>

    {{-- Legend --}}
    <div class="filter-panel" style="padding:12px 16px">
      <div class="filter-panel-title">Keterangan Marker</div>
      <div style="display:flex;flex-direction:column;gap:7px">
        <div style="display:flex;align-items:center;gap:8px;font-size:12px">
          <div style="width:14px;height:14px;border-radius:50%;background:#34D399;border:2px solid #fff;flex-shrink:0"></div>
          Layanan Aktif
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:12px">
          <div style="width:14px;height:14px;border-radius:50%;background:#F87171;border:2px solid #fff;flex-shrink:0"></div>
          Suspend
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:12px">
          <div style="width:14px;height:14px;border-radius:50%;background:#FCD34D;border:2px solid #fff;flex-shrink:0"></div>
          Belum Ada Layanan
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:12px">
          <div style="width:14px;height:14px;border-radius:50%;background:#94A3B8;border:2px solid #fff;flex-shrink:0"></div>
          Nonaktif
        </div>
      </div>
    </div>

  </div>

  {{-- ── Map Area ── --}}
  <div class="peta-map-wrap">
    <div class="map-badge" id="map-badge">
      <i class="fas fa-map-marker-alt"></i>
      <span id="badge-text">Menampilkan {{ $pelanggan->count() }} pelanggan</span>
    </div>
    <div id="map"></div>
  </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── Data Pelanggan dari PHP → JS ──────────────────────────────────────────
const pelangganData = @json($pelanggan);

// ── Warna marker per status ───────────────────────────────────────────────
const statusColor = {
  'aktif':     '#34D399',
  'suspend':   '#F87171',
  'nonaktif':  '#94A3B8',
  'tidak_ada': '#FCD34D',
};

function getStatusLabel(status) {
  const labels = {
    'aktif': '✅ Aktif', 'suspend': '🚫 Suspend',
    'nonaktif': '⏸ Nonaktif', 'tidak_ada': '⚠️ Belum Ada Layanan'
  };
  return labels[status] || status;
}

// ── Buat custom icon SVG ──────────────────────────────────────────────────
function createMarkerIcon(color) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 42" width="32" height="42">
    <filter id="shadow">
      <feDropShadow dx="0" dy="2" stdDeviation="2" flood-opacity="0.4"/>
    </filter>
    <path d="M16 2C9.373 2 4 7.373 4 14c0 9 12 26 12 26S28 23 28 14C28 7.373 22.627 2 16 2z"
      fill="${color}" stroke="#fff" stroke-width="2" filter="url(#shadow)"/>
    <circle cx="16" cy="14" r="6" fill="#fff" opacity="0.9"/>
  </svg>`;
  return L.divIcon({
    html: svg,
    className: 'cluster-icon',
    iconSize: [32, 42],
    iconAnchor: [16, 42],
    popupAnchor: [0, -44],
  });
}

// ── Init Map ──────────────────────────────────────────────────────────────
const map = L.map('map', {
  center: [-2.5, 118],
  zoom: 5,
  zoomControl: true,
});

// Tile layer dark
L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/">CARTO</a>',
  maxZoom: 19,
}).addTo(map);

// ── Buat semua markers ────────────────────────────────────────────────────
let allMarkers = [];

pelangganData.forEach(p => {
  const color = statusColor[p.status_layanan] || '#94A3B8';
  const icon = createMarkerIcon(color);

  const popup = `
    <div class="popup-name"><i class="fas fa-user" style="color:#A78BFA"></i> ${p.nama}</div>
    <div class="popup-row"><i class="fas fa-phone"></i> ${p.nomor_hp}</div>
    <div class="popup-row"><i class="fas fa-map-marker-alt"></i> ${p.alamat || p.kabupaten + ', ' + p.provinsi}</div>
    <div class="popup-row"><i class="fas fa-wifi"></i> Paket: <strong style="color:#fff">${p.paket}</strong></div>
    <div class="popup-row"><i class="fas fa-circle" style="color:${color};font-size:8px"></i> ${getStatusLabel(p.status_layanan)}</div>
    <a href="${p.detail_url}" class="popup-link" target="_blank">
      <i class="fas fa-external-link-alt"></i> Lihat Detail Pelanggan
    </a>`;

  const marker = L.marker([p.lat, p.lng], { icon })
    .bindPopup(popup, { maxWidth: 260 })
    .addTo(map);

  marker._statusLayanan = p.status_layanan;
  marker._provinsi = p.provinsi;
  allMarkers.push(marker);
});

// ── Filter Markers ────────────────────────────────────────────────────────
function filterMarkers(status, btn) {
  // Update chip active state
  document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
  if (btn) btn.classList.add('active');

  let shown = 0;
  allMarkers.forEach(marker => {
    if (status === 'semua' || marker._statusLayanan === status) {
      if (!map.hasLayer(marker)) map.addLayer(marker);
      shown++;
    } else {
      if (map.hasLayer(marker)) map.removeLayer(marker);
    }
  });

  document.getElementById('badge-text').textContent =
    `Menampilkan ${shown} pelanggan${status !== 'semua' ? ' (' + getStatusLabel(status) + ')' : ''}`;
}

// ── Fly to Provinsi ───────────────────────────────────────────────────────
function flyToProvinsi(provinsiNama) {
  const markersInProv = allMarkers.filter(m => m._provinsi === provinsiNama && map.hasLayer(m));
  if (markersInProv.length === 0) return;

  if (markersInProv.length === 1) {
    map.flyTo([markersInProv[0].getLatLng().lat, markersInProv[0].getLatLng().lng], 11, { duration: 1.2 });
    markersInProv[0].openPopup();
  } else {
    const group = L.featureGroup(markersInProv);
    map.flyToBounds(group.getBounds().pad(0.3), { duration: 1.2 });
  }
}

// ── Zoom ke Indonesia jika tidak ada data ─────────────────────────────────
if (allMarkers.length === 0) {
  const empty = L.popup({ closeButton: false })
    .setLatLng([-2.5, 118])
    .setContent(`<div style="text-align:center;padding:8px">
      <div style="font-size:14px;font-weight:700;color:#94A3B8">Belum ada pelanggan dengan koordinat GPS</div>
      <div style="font-size:12px;color:#475569;margin-top:4px">Data koordinat diisi saat registrasi mobile</div>
    </div>`)
    .openOn(map);
}
</script>
@endpush
