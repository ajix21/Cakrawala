@extends('layouts.sigmap')
@section('title', 'SIGMAP — Peta Aksi Jawa Tengah')
@section('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0a0c10;--surface:#111318;--surface2:#171b22;
  --border:rgba(255,255,255,.07);--border2:rgba(255,255,255,.12);
  --accent:#e85d2f;--accent2:#f28c5a;
  --text:#e8eaf0;--text2:#8b90a0;--text3:#555a6a;
  --green:#2ecc71;--red:#e74c3c;--blue:#3498db;
}
body.light-mode{
  --bg:#f0f4ff;--surface:#fff;--surface2:#e8eeff;
  --border:rgba(37,99,235,.12);--border2:rgba(37,99,235,.25);
  --accent:#1d4ed8;--accent2:#2563eb;
  --text:#0f172a;--text2:#334155;--text3:#64748b;
  --green:#16a34a;--red:#dc2626;--blue:#2563eb;
}
body{font-family:'IBM Plex Sans',sans-serif;background:var(--bg);color:var(--text);height:100vh;display:flex;flex-direction:column;overflow:hidden}
header{display:flex;align-items:center;justify-content:space-between;padding:0 20px;height:48px;border-bottom:1px solid var(--border);background:var(--surface);flex-shrink:0;z-index:100}
.logo{display:flex;align-items:center;gap:10px}
.logo-mark{width:28px;height:28px;background:var(--accent);clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%)}
.logo-text{font-family:'IBM Plex Mono',monospace;font-size:14px;font-weight:500;letter-spacing:.1em}
.logo-sub{font-size:10px;color:var(--text3);font-family:'IBM Plex Mono',monospace;letter-spacing:.08em}
.header-right{display:flex;align-items:center;gap:10px}
.btn-upload{background:var(--accent);color:#fff;border:none;border-radius:4px;padding:6px 14px;font-size:12px;font-weight:500;cursor:pointer;transition:background .15s;font-family:'IBM Plex Sans',sans-serif}
.btn-upload:hover{background:var(--accent2)}
.btn-nav{background:var(--surface2);border:1px solid var(--border2);color:var(--text2);border-radius:4px;padding:5px 12px;font-size:11px;font-family:'IBM Plex Mono',monospace;cursor:pointer;letter-spacing:.04em;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center}
.btn-nav:hover{border-color:var(--accent);color:var(--accent)}
.btn-theme{background:var(--surface2);border:1px solid var(--border2);color:var(--text2);border-radius:4px;padding:5px 10px;font-size:11px;font-family:'IBM Plex Mono',monospace;cursor:pointer;letter-spacing:.05em;transition:all .2s}
.btn-theme:hover{border-color:var(--accent);color:var(--accent)}
#file-input{display:none}
.status-dot{width:7px;height:7px;border-radius:50%;background:var(--green);box-shadow:0 0 6px var(--green);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
.main{display:flex;flex:1;overflow:hidden}
.sidebar{width:280px;flex-shrink:0;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;overflow-y:auto;scrollbar-width:thin;scrollbar-color:var(--border2) transparent}
.panel-section{padding:14px 16px;border-bottom:1px solid var(--border)}
.panel-label{font-family:'IBM Plex Mono',monospace;font-size:10px;font-weight:500;letter-spacing:.12em;color:var(--text3);text-transform:uppercase;margin-bottom:10px}
.stat-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.stat-card{background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:10px 12px}
.stat-card.full{grid-column:1/-1}
.stat-val{font-family:'IBM Plex Mono',monospace;font-size:22px;font-weight:500;color:var(--text);line-height:1;margin-bottom:4px}
.stat-val.accent{color:var(--accent)}.stat-val.green{color:var(--green)}.stat-val.blue{color:var(--blue)}
.stat-lbl{font-size:10px;color:var(--text3);font-family:'IBM Plex Mono',monospace;letter-spacing:.06em;text-transform:uppercase}
.filter-row{margin-bottom:10px}
.filter-row label{font-size:11px;color:var(--text2);display:block;margin-bottom:5px;font-family:'IBM Plex Mono',monospace}
.filter-row input[type="date"],.filter-row select{width:100%;background:var(--surface2);border:1px solid var(--border2);border-radius:4px;color:var(--text);font-family:'IBM Plex Mono',monospace;font-size:12px;padding:6px 8px;outline:none;transition:border .15s;-webkit-appearance:none;appearance:none}
.filter-row input:focus,.filter-row select:focus{border-color:var(--accent)}
.btn-apply{width:100%;background:transparent;border:1px solid var(--accent);color:var(--accent);border-radius:4px;padding:7px;font-size:12px;font-family:'IBM Plex Mono',monospace;cursor:pointer;letter-spacing:.05em;transition:all .15s;margin-top:6px}
.btn-apply:hover{background:var(--accent);color:#fff}
.rank-list{display:flex;flex-direction:column;gap:5px}
.rank-item{display:flex;align-items:center;gap:8px;padding:7px 8px;background:var(--surface2);border-radius:4px;border:1px solid var(--border);cursor:pointer;transition:border-color .15s}
.rank-item:hover{border-color:var(--border2)}
.rank-num{font-family:'IBM Plex Mono',monospace;font-size:10px;color:var(--text3);width:16px;flex-shrink:0}
.rank-bar-wrap{flex:1;height:3px;background:var(--border);border-radius:2px;overflow:hidden}
.rank-bar{height:100%;background:var(--accent);border-radius:2px;transition:width .4s ease}
.rank-name{font-size:11px;color:var(--text2);flex-shrink:0;min-width:70px;text-align:right;font-family:'IBM Plex Mono',monospace}
.rank-count{font-family:'IBM Plex Mono',monospace;font-size:11px;color:var(--accent2);width:22px;text-align:right;flex-shrink:0}
.event-list{display:flex;flex-direction:column;gap:4px;max-height:220px;overflow-y:auto}
.event-list::-webkit-scrollbar{width:3px}
.event-list::-webkit-scrollbar-thumb{background:var(--border2);border-radius:2px}
.event-item{padding:8px 10px;background:var(--surface2);border-left:2px solid var(--accent);border-radius:0 4px 4px 0;cursor:pointer;transition:background .1s}
.event-item:hover{background:var(--surface)}
.event-name{font-size:12px;color:var(--text);font-weight:500}
.event-meta{font-size:10px;color:var(--text2);font-family:'IBM Plex Mono',monospace;margin-top:3px;display:flex;gap:8px;flex-wrap:wrap}
.drop-zone{border:1px dashed var(--border2);border-radius:6px;padding:16px;text-align:center;cursor:pointer;transition:border-color .15s;margin-bottom:8px}
.drop-zone:hover{border-color:var(--accent)}
.drop-zone p{font-size:11px;color:var(--text3);font-family:'IBM Plex Mono',monospace;margin-bottom:4px}
.template-link{font-size:10px;color:var(--text3);font-family:'IBM Plex Mono',monospace;text-align:center;cursor:pointer;text-decoration:underline;display:block;margin-top:4px}
.template-link:hover{color:var(--accent2)}
.map-wrap{flex:1;position:relative;overflow:hidden}
#map{width:100%;height:100%;background:#0d1117}
.map-legend{position:absolute;bottom:20px;left:16px;background:rgba(17,19,24,.92);border:1px solid var(--border2);border-radius:6px;padding:10px 12px;z-index:500;backdrop-filter:blur(4px)}
.legend-title{font-family:'IBM Plex Mono',monospace;font-size:9px;color:var(--text3);text-transform:uppercase;letter-spacing:.1em;margin-bottom:7px}
.legend-items{display:flex;flex-direction:column;gap:4px}
.legend-row{display:flex;align-items:center;gap:7px}
.legend-dot{width:10px;height:10px;border-radius:2px;flex-shrink:0}
.legend-lbl{font-size:10px;color:var(--text2);font-family:'IBM Plex Mono',monospace}
.layer-toggle{position:absolute;top:10px;right:10px;z-index:500;display:flex;flex-direction:column;gap:4px}
.layer-btn{background:rgba(17,19,24,.92);border:1px solid var(--border2);border-radius:4px;padding:5px 10px;font-size:10px;font-family:'IBM Plex Mono',monospace;color:var(--text2);cursor:pointer;letter-spacing:.06em;transition:all .15s;backdrop-filter:blur(4px)}
.layer-btn.active{border-color:var(--accent);color:var(--accent)}
.leaflet-container{background:#0d1117}
.leaflet-control-zoom a{background:rgba(17,19,24,.9)!important;border-color:var(--border2)!important;color:var(--text2)!important}
.leaflet-control-zoom a:hover{background:var(--surface)!important;color:var(--text)!important}
.leaflet-control-attribution{background:rgba(10,12,16,.7)!important;color:var(--text3)!important;font-size:9px!important}
.leaflet-tooltip-custom{background:rgba(17,19,24,.95)!important;border:1px solid var(--border2)!important;border-radius:5px!important;color:var(--text)!important;font-family:'IBM Plex Mono',monospace!important;font-size:11px!important;padding:7px 10px!important;box-shadow:none!important;pointer-events:none!important}
body.light-mode .leaflet-container{background:#dce8f7!important}
body.light-mode .leaflet-control-zoom a{background:#fff!important;border-color:rgba(37,99,235,.3)!important;color:#1d4ed8!important}
body.light-mode .leaflet-tooltip-custom{background:rgba(255,255,255,.97)!important;border:1px solid rgba(37,99,235,.3)!important;color:#0f172a!important}
body.light-mode .map-legend{background:rgba(255,255,255,.95)!important}
body.light-mode .layer-btn{background:rgba(255,255,255,.95)!important}
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9000;display:none;align-items:center;justify-content:center}
.modal-bg.open{display:flex}
.modal{background:var(--surface);border:1px solid var(--border2);border-radius:8px;padding:24px;width:500px;max-width:94vw;max-height:80vh;overflow-y:auto}
.modal h2{font-size:14px;font-family:'IBM Plex Mono',monospace;color:var(--accent);margin-bottom:6px;letter-spacing:.05em}
.modal-close{float:right;background:none;border:none;color:var(--text2);font-size:18px;cursor:pointer}
.modal table{width:100%;border-collapse:collapse;margin-top:12px;font-size:12px}
.modal table td{padding:6px 4px;border-bottom:1px solid var(--border);color:var(--text2);font-family:'IBM Plex Mono',monospace}
.modal table td:first-child{color:var(--text3);width:35%}
.toast{position:fixed;bottom:20px;right:20px;background:var(--surface2);border:1px solid var(--accent);border-radius:6px;padding:10px 16px;font-size:12px;font-family:'IBM Plex Mono',monospace;color:var(--accent);z-index:9999;display:none;animation:fadeInUp .3s ease}
@keyframes fadeInUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.alert-pulse-wrap{pointer-events:none}
.alert-pulse{width:60px;height:60px;border-radius:50%;animation:mapPulse 2s infinite}
.alert-pulse.WARNING{background:rgba(251,191,36,.25);border:2px solid rgba(251,191,36,.7)}
.alert-pulse.KRITIS{background:rgba(248,113,113,.25);border:2px solid rgba(248,113,113,.8);animation-duration:1.2s}
@keyframes mapPulse{0%{transform:scale(.6);opacity:1}70%{transform:scale(2);opacity:0}100%{transform:scale(.6);opacity:0}}
</style>
@endsection

@section('content')
<header>
  <div class="logo">
    <div class="logo-mark"></div>
    <div>
      <div class="logo-text">SIGMAP</div>
      <div class="logo-sub">PETA AKSI — JAWA TENGAH</div>
    </div>
  </div>
  <div class="header-right">
    <div class="status-dot" title="Sistem aktif"></div>
    @if($isAdmin)
    <a href="{{ route('admin') }}" class="btn-nav">&#9881; Admin</a>
    @endif
    <button class="btn-theme" id="btn-theme" onclick="toggleTheme()">&#9728; Light</button>
    <button class="btn-upload" onclick="document.getElementById('file-input').click()">+ Muat Data</button>
    <input type="file" id="file-input" accept=".csv,.xlsx,.xls">
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
      @csrf
      <button type="submit" class="btn-nav">Logout</button>
    </form>
  </div>
</header>

<div class="main">
  <div class="sidebar">
    <div class="panel-section">
      <div class="panel-label">Ringkasan</div>
      <div class="stat-grid">
        <div class="stat-card full"><div class="stat-val accent" id="stat-aksi">0</div><div class="stat-lbl">Total Aksi</div></div>
        <div class="stat-card"><div class="stat-val green" id="stat-kota">0</div><div class="stat-lbl">Kab/Kota</div></div>
        <div class="stat-card"><div class="stat-val blue" id="stat-massa">0</div><div class="stat-lbl">Total Massa</div></div>
        <div class="stat-card"><div class="stat-val" id="stat-leader">—</div><div class="stat-lbl">Key Leader</div></div>
        <div class="stat-card"><div class="stat-val" id="stat-period" style="font-size:12px">—</div><div class="stat-lbl">Periode Data</div></div>
      </div>
    </div>
    <div class="panel-section">
      <div class="panel-label">Filter</div>
      <div class="filter-row"><label>Tanggal Mulai</label><input type="date" id="f-start"></div>
      <div class="filter-row"><label>Tanggal Akhir</label><input type="date" id="f-end"></div>
      <div class="filter-row"><label>Wilayah</label><select id="f-wilayah"><option value="">Semua Wilayah</option></select></div>
      <div class="filter-row"><label>Key Leader</label><select id="f-leader"><option value="">Semua Leader</option></select></div>
      <button class="btn-apply" onclick="applyFilter()">&#8635; Terapkan Filter</button>
    </div>
    <div class="panel-section">
      <div class="panel-label">Ranking Wilayah</div>
      <div class="rank-list" id="rank-list">
        <div style="font-size:11px;color:var(--text3);text-align:center;padding:12px 0;font-family:'IBM Plex Mono',monospace">Memuat data...</div>
      </div>
    </div>
    <div class="panel-section">
      <div class="panel-label">Log Aksi Terbaru</div>
      <div class="event-list" id="event-list">
        <div style="font-size:11px;color:var(--text3);text-align:center;padding:12px 0;font-family:'IBM Plex Mono',monospace">Belum ada data</div>
      </div>
    </div>
    <div class="panel-section">
      <div class="panel-label">Import Data</div>
      <div class="drop-zone" onclick="document.getElementById('file-input').click()">
        <p>Klik atau seret file ke sini</p>
        <p style="color:var(--accent)">CSV / Excel (.xlsx)</p>
        <p style="font-size:10px;margin-top:4px">Kolom: tanggal, wilayah, aksi, massa, leader</p>
        <p style="font-size:9px;margin-top:2px">Format tanggal: dd/mm/yyyy</p>
      </div>
      <span class="template-link" onclick="downloadTemplate()">&#8595; Unduh template CSV</span>
    </div>
  </div>

  <div class="map-wrap">
    <div id="map"></div>
    <div class="map-legend">
      <div class="legend-title">Intensitas Aksi</div>
      <div class="legend-items">
        <div class="legend-row"><div class="legend-dot" style="background:#e85d2f"></div><span class="legend-lbl">Sangat Tinggi (&ge;75%)</span></div>
        <div class="legend-row"><div class="legend-dot" style="background:#f28c5a"></div><span class="legend-lbl">Tinggi (50&ndash;75%)</span></div>
        <div class="legend-row"><div class="legend-dot" style="background:#f5c179"></div><span class="legend-lbl">Sedang (25&ndash;50%)</span></div>
        <div class="legend-row"><div class="legend-dot" style="background:#4a6fa5"></div><span class="legend-lbl">Rendah (&lt;25%)</span></div>
        <div class="legend-row"><div class="legend-dot" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15)"></div><span class="legend-lbl">Tidak ada data</span></div>
      </div>
    </div>
    <div class="layer-toggle">
      <button class="layer-btn active" id="btn-heat" onclick="toggleLayer('heat')">Heatmap</button>
      <button class="layer-btn" id="btn-marker" onclick="toggleLayer('marker')">Marker</button>
    </div>
  </div>
</div>

<div class="modal-bg" id="modal-bg">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">&#10005;</button>
    <h2 id="modal-title">Detail</h2>
    <div id="modal-body"></div>
  </div>
</div>
<div class="toast" id="toast"></div>
@endsection

@section('scripts')
<script>
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
const API_AKSI   = '{{ url("/api/aksi") }}';
const API_MASTER = '{{ url("/api") }}';
const API_ALERT  = '{{ url("/api/alert") }}';

const JATENG_CENTER = [-7.20, 110.0];
const JATENG_ZOOM   = 8;

const WILAYAH = {
  "Kota Semarang":{lat:-6.9667,lng:110.4167,r:20},"Kota Solo":{lat:-7.5561,lng:110.8319,r:14},
  "Kota Magelang":{lat:-7.4705,lng:110.2178,r:10},"Kota Pekalongan":{lat:-6.8897,lng:109.6753,r:10},
  "Kota Tegal":{lat:-6.8694,lng:109.1253,r:10},"Kota Salatiga":{lat:-7.3306,lng:110.5083,r:8},
  "Kab. Semarang":{lat:-7.1167,lng:110.4333,r:30},"Kab. Banyumas":{lat:-7.5264,lng:109.2956,r:30},
  "Kab. Cilacap":{lat:-7.7253,lng:109.0169,r:35},"Kab. Kudus":{lat:-6.8056,lng:110.8361,r:20},
  "Kab. Brebes":{lat:-6.8694,lng:108.9575,r:28},"Kab. Pati":{lat:-6.7486,lng:111.0383,r:28},
  "Kab. Demak":{lat:-6.8942,lng:110.6381,r:22},"Kab. Jepara":{lat:-6.5886,lng:110.6681,r:24},
  "Kab. Blora":{lat:-6.9681,lng:111.4142,r:30},"Kab. Rembang":{lat:-6.7069,lng:111.3422,r:26},
  "Kab. Grobogan":{lat:-7.0261,lng:110.9222,r:30},"Kab. Boyolali":{lat:-7.5333,lng:110.5997,r:24},
  "Kab. Klaten":{lat:-7.7058,lng:110.6000,r:22},"Kab. Sukoharjo":{lat:-7.6803,lng:110.8386,r:20},
  "Kab. Wonogiri":{lat:-7.8133,lng:110.9214,r:32},"Kab. Karanganyar":{lat:-7.6025,lng:111.0283,r:24},
  "Kab. Sragen":{lat:-7.4253,lng:111.0158,r:26},"Kab. Kebumen":{lat:-7.6667,lng:109.6558,r:28},
  "Kab. Purworejo":{lat:-7.7194,lng:110.0142,r:26},"Kab. Wonosobo":{lat:-7.3597,lng:109.9058,r:24},
  "Kab. Banjarnegara":{lat:-7.3900,lng:109.6942,r:26},"Kab. Purbalingga":{lat:-7.3897,lng:109.3669,r:22},
  "Kab. Batang":{lat:-6.9083,lng:109.7319,r:20},"Kab. Kendal":{lat:-6.9214,lng:110.2003,r:24},
  "Kab. Temanggung":{lat:-7.3167,lng:110.1733,r:22},"Kab. Pemalang":{lat:-6.8903,lng:109.3792,r:24},
  "Kab. Magelang":{lat:-7.5167,lng:110.2167,r:28},"Kab. Pekalongan":{lat:-7.0292,lng:109.6333,r:24},
  "Kab. Tegal":{lat:-7.0667,lng:109.1500,r:26}
};

const WILAYAH_MAXR = (()=>{
  function hav(a,b){
    const R=6371000,dLat=(b.lat-a.lat)*Math.PI/180,dLng=(b.lng-a.lng)*Math.PI/180;
    const s=Math.sin(dLat/2)**2+Math.cos(a.lat*Math.PI/180)*Math.cos(b.lat*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(s),Math.sqrt(1-s));
  }
  const entries=Object.entries(WILAYAH),result={};
  entries.forEach(([n,a])=>{
    let minD=Infinity;
    entries.forEach(([n2,b])=>{ if(n!==n2){const d=hav(a,b);if(d<minD)minD=d;} });
    result[n]=minD*0.46;
  });
  return result;
})();

const WILAYAH_ALIAS = {
  "semarang":"Kota Semarang","kota semarang":"Kota Semarang",
  "solo":"Kota Solo","surakarta":"Kota Solo","kota solo":"Kota Solo","kota surakarta":"Kota Solo",
  "magelang":"Kota Magelang","pekalongan":"Kota Pekalongan","tegal":"Kota Tegal","salatiga":"Kota Salatiga",
  "purwokerto":"Kab. Banyumas","banyumas":"Kab. Banyumas","cilacap":"Kab. Cilacap",
  "kudus":"Kab. Kudus","brebes":"Kab. Brebes","pati":"Kab. Pati","demak":"Kab. Demak",
  "jepara":"Kab. Jepara","blora":"Kab. Blora","rembang":"Kab. Rembang","grobogan":"Kab. Grobogan",
  "boyolali":"Kab. Boyolali","klaten":"Kab. Klaten","sukoharjo":"Kab. Sukoharjo",
  "wonogiri":"Kab. Wonogiri","karanganyar":"Kab. Karanganyar","sragen":"Kab. Sragen",
  "kebumen":"Kab. Kebumen","purworejo":"Kab. Purworejo","wonosobo":"Kab. Wonosobo",
  "banjarnegara":"Kab. Banjarnegara","purbalingga":"Kab. Purbalingga","batang":"Kab. Batang",
  "kendal":"Kab. Kendal","temanggung":"Kab. Temanggung","pemalang":"Kab. Pemalang",
  "kab. semarang":"Kab. Semarang","kab. magelang":"Kab. Magelang",
  "kab. pekalongan":"Kab. Pekalongan","kab. tegal":"Kab. Tegal"
};

const SAMPLE_DATA = [
  {tanggal:"15/01/2024",wilayah:"Kota Semarang",aksi:"Demo Buruh",massa:1500,leader:"Agus Priyanto"},
  {tanggal:"20/01/2024",wilayah:"Kota Solo",aksi:"Aksi Damai Mahasiswa",massa:800,leader:"Budi Santoso"},
  {tanggal:"03/02/2024",wilayah:"Kota Semarang",aksi:"Unjuk Rasa Tolak UU",massa:2200,leader:"Agus Priyanto"},
  {tanggal:"14/02/2024",wilayah:"Kab. Banyumas",aksi:"Demo Petani",massa:600,leader:"Hendra W"},
  {tanggal:"22/04/2024",wilayah:"Kota Semarang",aksi:"Aksi May Day",massa:5000,leader:"Agus Priyanto"},
  {tanggal:"01/05/2024",wilayah:"Kota Solo",aksi:"May Day",massa:2500,leader:"Budi Santoso"},
];

let allData=[], filteredData=[];
let map, markerLayer, heatLayer, alertLayer=null, currentTile=null;
let showHeat=true, showMarker=false;

function resolveWilayah(raw){
  if(!raw) return null;
  const key=raw.toString().trim().toLowerCase();
  if(WILAYAH_ALIAS[key]) return WILAYAH_ALIAS[key];
  for(const w of Object.keys(WILAYAH)){ if(w.toLowerCase()===key) return w; }
  for(const w of Object.keys(WILAYAH)){ if(w.toLowerCase().includes(key)||key.includes(w.toLowerCase().replace(/kab\.|kota /g,'').trim())) return w; }
  return raw.trim();
}
function parseDate(val){
  if(!val) return null;
  if(typeof val==='number'){ const d=new Date(Math.round((val-25569)*86400*1000)); return isNaN(d)?null:d; }
  const s=val.toString().trim();
  if(/^\d{4}-\d{2}-\d{2}/.test(s)) return new Date(s);
  const m=s.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/);
  if(m) return new Date(+m[3],+m[2]-1,+m[1]);
  return null;
}
function fmtDMY(val){ const d=val instanceof Date?val:parseDate(val); if(!d||isNaN(d)) return val||'—'; return String(d.getDate()).padStart(2,'0')+'/'+String(d.getMonth()+1).padStart(2,'0')+'/'+d.getFullYear(); }
function fmtISO(val){ const d=val instanceof Date?val:parseDate(val); if(!d||isNaN(d)) return ''; return d.toISOString().slice(0,10); }
function fmtNum(n){ if(n>=1e6) return (n/1e6).toFixed(1)+' Jt'; if(n>=1e3) return (n/1e3).toFixed(1)+' Rb'; return n.toLocaleString('id-ID'); }
function showToast(msg){ const t=document.getElementById('toast'); t.textContent=msg; t.style.display='block'; clearTimeout(t._t); t._t=setTimeout(()=>t.style.display='none',3200); }

function processRawRows(rows){
  return rows.map(r=>{
    const wRaw=r.wilayah||r.Wilayah||r.kota||r.WILAYAH||'';
    const w=resolveWilayah(wRaw); if(!w) return null;
    const tRaw=r.tanggal||r.Tanggal||r.date||r.TANGGAL||'';
    const dObj=parseDate(tRaw);
    const c=WILAYAH[w]||null;
    return{tanggal:dObj?fmtDMY(dObj):(tRaw||'—'),tanggalISO:dObj?fmtISO(dObj):'',wilayah:w,
           aksi:r.aksi||r.Aksi||r.nama_aksi||r.AKSI||'',
           massa:parseInt(r.massa||r.Massa||0)||0,
           leader:r.leader||r.Leader||r.LEADER||'',
           lat:c?c.lat:null,lng:c?c.lng:null};
  }).filter(r=>r&&r.wilayah);
}

function downloadTemplate(){
  const csv='tanggal,wilayah,aksi,massa,leader\n15/01/2024,Kota Semarang,Demo Buruh,1500,Agus Priyanto\n20/01/2024,Kota Solo,Aksi Mahasiswa,800,Budi Santoso';
  const a=document.createElement('a'); a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv'}));
  a.download='template_sigmap.csv'; a.click();
}

async function loadFromDB(){
  try{
    const res=await fetch(API_AKSI+'?limit=500');
    const json=await res.json();
    if(json.status!=='ok') throw new Error(json.message);
    allData=json.data.map(r=>({
      id:r.id, tanggal:r.tanggal_fmt, tanggalISO:r.tanggal,
      wilayah:r.wilayah, aksi:r.nama_aksi, massa:parseInt(r.massa)||0,
      leader:r.leader||'', lat:WILAYAH[r.wilayah]?.lat||null, lng:WILAYAH[r.wilayah]?.lng||null,
      akun_sosmed:r.akun_sosmed||'', link_postingan:r.link_postingan||'',
      sosmed_gambar:r.sosmed_gambar||'', sosmed_caption:r.sosmed_caption||''
    }));
    filteredData=[...allData]; populateFilters(); updateAll();
    showToast('DB: '+allData.length+' aksi dimuat');
  }catch(e){
    console.warn('[SIGMAP] DB load failed, using sample:', e.message);
    loadSampleData();
  }
}

function loadSampleData(){
  allData=SAMPLE_DATA.map(r=>{const c=WILAYAH[r.wilayah]||{}; return{...r,tanggalISO:fmtISO(parseDate(r.tanggal)),lat:c.lat||null,lng:c.lng||null};});
  filteredData=[...allData]; populateFilters(); updateAll();
  showToast('Mode offline — data sampel');
}

document.getElementById('file-input').addEventListener('change',function(e){
  const file=e.target.files[0]; if(!file) return;
  const ext=file.name.split('.').pop().toLowerCase();
  if(ext==='csv'){ Papa.parse(file,{header:true,skipEmptyLines:true,complete:r=>bulkInsert(r.data,file.name)}); }
  else{ const rd=new FileReader(); rd.onload=ev=>{const wb=XLSX.read(ev.target.result,{type:'binary'}); bulkInsert(XLSX.utils.sheet_to_json(wb.Sheets[wb.SheetNames[0]],{defval:''}),file.name);}; rd.readAsBinaryString(file); }
  e.target.value='';
});

async function bulkInsert(rows,filename){
  const processed=processRawRows(rows);
  if(!processed.length){showToast('Tidak ada baris valid');return;}
  showToast('Mengupload '+processed.length+' baris...');
  try{
    const res=await fetch(API_AKSI+'/bulk',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF_TOKEN},body:JSON.stringify({rows:processed})});
    const json=await res.json();
    showToast('Tersimpan: '+json.inserted+' aksi dari '+filename);
    loadFromDB();
  }catch(e){ showToast('Upload gagal: '+e.message); }
}

function populateFilters(){
  const wL=[...new Set(allData.map(d=>d.wilayah))].sort();
  const lL=[...new Set(allData.map(d=>d.leader).filter(Boolean))].sort();
  const wS=document.getElementById('f-wilayah'); wS.innerHTML='<option value="">Semua Wilayah</option>'; wL.forEach(w=>wS.innerHTML+=`<option value="${w}">${w}</option>`);
  const lS=document.getElementById('f-leader');  lS.innerHTML='<option value="">Semua Leader</option>';  lL.forEach(l=>lS.innerHTML+=`<option value="${l}">${l}</option>`);
  const isos=allData.map(d=>d.tanggalISO).filter(Boolean).sort();
  if(isos.length){ document.getElementById('f-start').value=isos[0]; document.getElementById('f-end').value=isos[isos.length-1]; }
}

function applyFilter(){
  const start=document.getElementById('f-start').value, end=document.getElementById('f-end').value;
  const w=document.getElementById('f-wilayah').value, l=document.getElementById('f-leader').value;
  filteredData=allData.filter(d=>{
    if(start&&d.tanggalISO&&d.tanggalISO<start) return false;
    if(end&&d.tanggalISO&&d.tanggalISO>end)     return false;
    if(w&&d.wilayah!==w)  return false;
    if(l&&d.leader!==l)   return false;
    return true;
  });
  updateAll(); showToast('Filter: '+filteredData.length+' aksi');
}

function filterByWilayah(name){ document.getElementById('f-wilayah').value=name; applyFilter(); }

function updateAll(){ updateStats(); updateMapHeat(); updateMarkers(); updateRanking(); updateEventLog(); }

function updateStats(){
  const wSet=new Set(filteredData.map(d=>d.wilayah));
  const lSet=new Set(filteredData.map(d=>d.leader).filter(Boolean));
  const totalM=filteredData.reduce((s,d)=>s+(d.massa||0),0);
  document.getElementById('stat-aksi').textContent=filteredData.length.toLocaleString('id-ID');
  document.getElementById('stat-kota').textContent=wSet.size;
  document.getElementById('stat-massa').textContent=fmtNum(totalM);
  document.getElementById('stat-leader').textContent=lSet.size;
  const isos=filteredData.map(d=>d.tanggalISO).filter(Boolean).sort();
  if(isos.length){ const ym=i=>i.substring(0,7).replace('-','/'); const s=ym(isos[0]),e=ym(isos[isos.length-1]); document.getElementById('stat-period').textContent=s===e?s:`${s}–${e}`; }
  else document.getElementById('stat-period').textContent='—';
}

function updateRanking(){
  const cm={}; filteredData.forEach(d=>cm[d.wilayah]=(cm[d.wilayah]||0)+1);
  const sorted=Object.entries(cm).sort((a,b)=>b[1]-a[1]).slice(0,8); const max=sorted[0]?.[1]||1;
  const el=document.getElementById('rank-list');
  if(!sorted.length){el.innerHTML='<div style="font-size:11px;color:var(--text3);text-align:center;padding:12px 0">Tidak ada data</div>';return;}
  el.innerHTML=sorted.map(([name,count],i)=>`
    <div class="rank-item" onclick="filterByWilayah('${name}')">
      <span class="rank-num">${i+1}</span>
      <div class="rank-bar-wrap"><div class="rank-bar" style="width:${Math.round(count/max*100)}%"></div></div>
      <span class="rank-name">${name.length>12?name.substring(0,12)+'…':name}</span>
      <span class="rank-count">${count}</span>
    </div>`).join('');
}

function updateEventLog(){
  const sorted=[...filteredData].sort((a,b)=>(b.tanggalISO||'').localeCompare(a.tanggalISO||'')).slice(0,10);
  const el=document.getElementById('event-list');
  if(!sorted.length){el.innerHTML='<div style="font-size:11px;color:var(--text3);text-align:center;padding:12px 0">Belum ada data</div>';return;}
  el.innerHTML=sorted.map(d=>`
    <div class="event-item" onclick='showEventModal(${JSON.stringify(d)})'>
      <div class="event-name">${d.aksi||'—'}</div>
      <div class="event-meta"><span>${d.wilayah}</span><span>${d.tanggal}</span><span>${(d.massa||0).toLocaleString('id-ID')} massa</span></div>
    </div>`).join('');
}

function initMap(){
  const jBounds=L.latLngBounds(L.latLng(-8.20,108.20),L.latLng(-6.25,111.80));
  map=L.map('map',{center:JATENG_CENTER,zoom:JATENG_ZOOM,minZoom:7,maxZoom:12,maxBounds:jBounds,maxBoundsViscosity:1.0,zoomControl:true});
  map.fitBounds(jBounds);
  setTile('dark');
  const outer=[[-90,-180],[-90,360],[90,360],[90,-180],[-90,-180]];
  const inner=[[-8.20,108.20],[-8.20,111.80],[-6.25,111.80],[-6.25,108.20],[-8.20,108.20]];
  L.polygon([outer,inner],{color:'none',fillColor:'#0a0c10',fillOpacity:0.75,interactive:false,pane:'overlayPane'}).addTo(map);
  L.rectangle([[-8.15,108.25],[-6.30,111.75]],{color:'rgba(232,93,47,0.3)',weight:1.5,dashArray:'4,4',fill:false,interactive:false}).addTo(map);
  markerLayer=L.layerGroup().addTo(map);
}

function setTile(mode){
  if(currentTile) map.removeLayer(currentTile);
  const url=mode==='dark'?'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png':'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png';
  currentTile=L.tileLayer(url,{attribution:'&copy; OpenStreetMap &copy; CARTO',subdomains:'abcd',maxZoom:19}).addTo(map);
}

function toggleTheme(){
  const isLight=document.body.classList.toggle('light-mode');
  document.getElementById('btn-theme').textContent=isLight?'🌙 Dark':'☀ Light';
  setTile(isLight?'light':'dark'); updateMapHeat();
}

function updateMapHeat(){
  if(heatLayer){map.removeLayer(heatLayer);heatLayer=null;}
  const cM={},mM={};
  filteredData.forEach(d=>{cM[d.wilayah]=(cM[d.wilayah]||0)+1;mM[d.wilayah]=(mM[d.wilayah]||0)+(d.massa||0);});
  const maxM=Math.max(...Object.values(mM),1);
  const isLight=document.body.classList.contains('light-mode');
  function getColor(c,m){
    if(!c) return isLight?'rgba(37,99,235,.06)':'rgba(255,255,255,.04)';
    const r=m/maxM;
    if(isLight){ if(r>=.75) return '#1d4ed8'; if(r>=.50) return '#3b82f6'; if(r>=.25) return '#93c5fd'; return '#bfdbfe'; }
    else{ if(r>=.75) return '#e85d2f'; if(r>=.50) return '#f28c5a'; if(r>=.25) return '#f5c179'; return '#4a6fa5'; }
  }
  const g=L.layerGroup();
  Object.entries(WILAYAH).forEach(([name,info])=>{
    const c=cM[name]||0, m=mM[name]||0, col=getColor(c,m);
    let radius=5000;
    if(m>0){ const r=m/maxM; radius=Math.round(5000+r*40000); }
    radius=Math.min(radius, WILAYAH_MAXR[name]||radius);
    const circle=L.circle([info.lat,info.lng],{radius,color:c>0?col:(isLight?'rgba(37,99,235,.15)':'rgba(255,255,255,.1)'),fillColor:col,fillOpacity:c>0?.55:.07,weight:c>0?1.5:.5});
    circle.bindTooltip(`<div style="font-family:'IBM Plex Mono',monospace;min-width:150px"><div style="color:var(--accent);font-weight:500;margin-bottom:5px">${name}</div><div style="display:flex;justify-content:space-between;gap:16px"><span style="color:var(--text2)">Aksi</span><span>${c}</span></div><div style="display:flex;justify-content:space-between;gap:16px"><span style="color:var(--text2)">Massa</span><span>${m.toLocaleString('id-ID')}</span></div></div>`,{className:'leaflet-tooltip-custom',sticky:true,opacity:1});
    circle.on('click',()=>showRegionModal(name,cM,mM));
    g.addLayer(circle);
  });
  heatLayer=g; if(showHeat) heatLayer.addTo(map);
}

function updateMarkers(){
  markerLayer.clearLayers();
  const byWilayah = {};
  filteredData.forEach((d, i) => {
    if (!d.lat || !d.lng) return;
    if (!byWilayah[d.wilayah]) byWilayah[d.wilayah] = [];
    byWilayah[d.wilayah].push(i);
  });
  const mLat = {}, mLng = {};
  Object.values(byWilayah).forEach(indices => {
    const n = indices.length;
    const d0 = filteredData[indices[0]];
    if (n === 1) { mLat[indices[0]] = d0.lat; mLng[indices[0]] = d0.lng; return; }
    const r = Math.min(0.014, 0.003 + n * 0.0018);
    indices.forEach((idx, k) => {
      const angle = (2 * Math.PI * k) / n - Math.PI / 2;
      mLat[idx] = d0.lat + r * Math.sin(angle);
      mLng[idx] = d0.lng + r * Math.cos(angle);
    });
  });
  filteredData.forEach((d, i) => {
    if(!d.lat||!d.lng) return;
    const lat = mLat[i] ?? d.lat, lng = mLng[i] ?? d.lng;
    const icon=L.divIcon({html:`<div style="width:10px;height:10px;border-radius:50%;background:#e85d2f;border:2px solid rgba(232,93,47,.4);box-shadow:0 0 8px rgba(232,93,47,.6)"></div>`,iconSize:[10,10],iconAnchor:[5,5],className:''});
    const m=L.marker([lat,lng],{icon});
    m.bindTooltip(`<div style="font-family:'IBM Plex Mono',monospace"><div style="color:#e85d2f;font-weight:500">${d.aksi}</div><div style="color:#8b90a0;font-size:10px;margin-top:3px">${d.wilayah} — ${d.tanggal}</div><div style="color:#e8eaf0;font-size:10px">Massa: ${(d.massa||0).toLocaleString('id-ID')}</div></div>`,{className:'leaflet-tooltip-custom',sticky:true,opacity:1});
    m.on('click',()=>showEventModal(d)); markerLayer.addLayer(m);
  });
  if(showMarker) markerLayer.addTo(map);
}

function toggleLayer(type){
  if(type==='heat'){ showHeat=!showHeat; document.getElementById('btn-heat').classList.toggle('active',showHeat); if(showHeat&&heatLayer)heatLayer.addTo(map); else if(heatLayer)map.removeLayer(heatLayer); }
  else{ showMarker=!showMarker; document.getElementById('btn-marker').classList.toggle('active',showMarker); if(showMarker)markerLayer.addTo(map); else map.removeLayer(markerLayer); }
}

function showRegionModal(name,cM,mM){
  const events=filteredData.filter(d=>d.wilayah===name).sort((a,b)=>(b.tanggalISO||'').localeCompare(a.tanggalISO||''));
  const lC={}; events.forEach(e=>{if(e.leader)lC[e.leader]=(lC[e.leader]||0)+1;});
  const topL=Object.entries(lC).sort((a,b)=>b[1]-a[1])[0];
  document.getElementById('modal-title').textContent='📍 '+name;
  document.getElementById('modal-body').innerHTML=`
    <table><tr><td>Total Aksi</td><td>${cM[name]||0}</td></tr>
    <tr><td>Total Massa</td><td>${(mM[name]||0).toLocaleString('id-ID')}</td></tr>
    <tr><td>Key Leader</td><td>${topL?topL[0]:'—'}</td></tr></table>
    <div style="margin-top:12px;font-size:10px;color:var(--text3);font-family:'IBM Plex Mono',monospace;margin-bottom:6px;text-transform:uppercase;letter-spacing:.08em">Riwayat Aksi</div>
    ${events.slice(0,8).map(e=>`<div style="display:flex;gap:8px;align-items:flex-start;padding:6px 0;border-bottom:1px solid var(--border)">
      <span style="font-size:10px;color:var(--text3);font-family:'IBM Plex Mono',monospace;min-width:86px;flex-shrink:0">${e.tanggal}</span>
      <div><div style="font-size:12px;color:var(--text)">${e.aksi}</div>
      <div style="font-size:10px;color:var(--text2);font-family:'IBM Plex Mono',monospace">${e.leader||'—'} · ${(e.massa||0).toLocaleString('id-ID')} massa</div></div></div>`).join('')}`;
  document.getElementById('modal-bg').classList.add('open');
}

function showEventModal(d){
  function esc(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
  const sosmedRows = d.link_postingan ? `
    <tr style="border-top:1px solid var(--border)"><td colspan="2" style="padding:10px 4px 4px;font-size:9px;text-transform:uppercase;letter-spacing:.08em;color:var(--accent)">Sosial Media</td></tr>
    <tr><td>Akun</td><td style="color:var(--accent2)">${esc(d.akun_sosmed)||'—'}</td></tr>
    <tr><td>Link</td><td><a href="${esc(d.link_postingan)}" target="_blank" rel="noopener" style="color:var(--blue);word-break:break-all;font-size:10px">${esc(d.link_postingan.length>50?d.link_postingan.slice(0,50)+'…':d.link_postingan)}</a></td></tr>
    ${d.sosmed_gambar?`<tr><td colspan="2" style="padding:8px 4px"><img src="${esc(d.sosmed_gambar)}" alt="" style="max-width:100%;border-radius:4px;object-fit:cover;max-height:220px" onerror="this.style.display='none'"></td></tr>`:''}
    ${d.sosmed_caption?`<tr><td style="vertical-align:top">Caption</td><td style="font-size:10px;line-height:1.6;white-space:pre-wrap">${esc(d.sosmed_caption)}</td></tr>`:''}
  ` : '';
  document.getElementById('modal-title').textContent='⚡ '+(d.aksi||'Detail Aksi');
  document.getElementById('modal-body').innerHTML=`<table>
    <tr><td>Tanggal</td><td>${d.tanggal||'—'}</td></tr>
    <tr><td>Wilayah</td><td>${d.wilayah||'—'}</td></tr>
    <tr><td>Jumlah Massa</td><td>${(d.massa||0).toLocaleString('id-ID')} orang</td></tr>
    <tr><td>Key Leader</td><td>${d.leader||'—'}</td></tr>
    ${sosmedRows}</table>`;
  document.getElementById('modal-bg').classList.add('open');
}

function closeModal(){ document.getElementById('modal-bg').classList.remove('open'); }
document.addEventListener('DOMContentLoaded',()=>{ document.getElementById('modal-bg').addEventListener('click',function(e){if(e.target===this)closeModal();}); });

async function loadAlertMarkers() {
  try {
    const res  = await fetch(API_ALERT+'?days=7&warn=3&kritis=5');
    const json = await res.json();
    if (json.status !== 'ok' || !json.alerts.length) return;
    if (alertLayer) map.removeLayer(alertLayer);
    alertLayer = L.layerGroup();
    json.alerts.forEach(a => {
      if (!a.lat || !a.lng) return;
      const icon = L.divIcon({
        html: `<div class="alert-pulse ${a.level}" title="${a.wilayah}: ${a.count} aksi dalam 7 hari"></div>`,
        className: 'alert-pulse-wrap',
        iconSize: [60, 60], iconAnchor: [30, 30],
      });
      const m = L.marker([parseFloat(a.lat), parseFloat(a.lng)], { icon, interactive: true, zIndexOffset: -10 });
      m.bindTooltip(`<div style="font-family:'IBM Plex Mono',monospace;min-width:160px">
        <div style="color:${a.level==='KRITIS'?'#f87171':'#fbbf24'};font-weight:700;margin-bottom:4px">⚠ ${a.level}: ${a.wilayah}</div>
        <div style="color:#8b90a0;font-size:10px">${a.count} aksi dalam 7 hari · ${(a.massa_total||0).toLocaleString('id-ID')} massa</div>
        ${a.aksi_terbaru ? `<div style="color:#8b90a0;font-size:10px;margin-top:2px">"${a.aksi_terbaru}"</div>` : ''}
      </div>`, { className:'leaflet-tooltip-custom', sticky:true, opacity:1 });
      alertLayer.addLayer(m);
    });
    alertLayer.addTo(map);
  } catch(e) { console.warn('[SIGMAP] Alert markers:', e.message); }
}

window.addEventListener('load',()=>{ initMap(); loadFromDB(); loadAlertMarkers(); });
</script>
@endsection
