@extends('layouts.sigmap')

@section('title', 'SIGMAP — Manajemen Data')

@section('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;700&family=Syne:wght@400;600;700;800&display=swap">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --bg:#080a0d;--bg2:#0d1017;--surface:#111520;--surface2:#181d2a;--surface3:#1e2435;
  --border:rgba(255,255,255,0.06);--border2:rgba(255,255,255,0.11);--border3:rgba(255,255,255,0.18);
  --accent:#e85d2f;--accent2:#ff7847;--accent3:rgba(232,93,47,0.15);
  --text:#dde1ea;--text2:#7c8499;--text3:#3f4556;
  --green:#34d399;--red:#f87171;--yellow:#fbbf24;--blue:#60a5fa;
  --mono:'JetBrains Mono',monospace;--sans:'Syne',sans-serif;--radius:6px;--sh:0 4px 24px rgba(0,0,0,0.5);
}
body.light-mode {
  --bg:#f0f4fa;--bg2:#e8edf5;--surface:#ffffff;--surface2:#f1f4fb;--surface3:#e4eaf5;
  --border:rgba(37,99,235,0.10);--border2:rgba(37,99,235,0.18);--border3:rgba(37,99,235,0.30);
  --accent:#1d4ed8;--accent2:#2563eb;--accent3:rgba(29,78,216,0.10);
  --text:#0f172a;--text2:#334155;--text3:#64748b;
  --green:#16a34a;--red:#dc2626;--yellow:#ca8a04;--blue:#2563eb;
}
body{font-family:var(--mono);background:var(--bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column;overflow-x:hidden;}
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:9999;background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.03) 2px,rgba(0,0,0,0.03) 4px);}
header{display:flex;align-items:center;justify-content:space-between;padding:0 28px;height:52px;background:var(--surface);border-bottom:1px solid var(--border2);position:sticky;top:0;z-index:100;}
.hd-left{display:flex;align-items:center;gap:20px;}
.hd-logo{display:flex;align-items:center;gap:10px;}
.hd-hex{width:26px;height:26px;background:var(--accent);clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);}
.hd-title{font-family:var(--sans);font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;}
.hd-divider{width:1px;height:20px;background:var(--border2);}
.hd-path{font-size:11px;color:var(--text2);letter-spacing:.06em;}
.hd-path span{color:var(--accent);}
.hd-right{display:flex;align-items:center;gap:10px;}
.btn-link{display:flex;align-items:center;gap:6px;font-family:var(--mono);font-size:11px;color:var(--text2);text-decoration:none;padding:5px 12px;border:1px solid var(--border2);border-radius:var(--radius);transition:all .15s;letter-spacing:.04em;background:none;cursor:pointer;}
.btn-link:hover{border-color:var(--accent);color:var(--accent);}
.hd-user{font-size:11px;color:var(--text3);letter-spacing:.04em;}
.pulse-dot{width:6px;height:6px;border-radius:50%;background:var(--green);box-shadow:0 0 6px var(--green);animation:blink 2s infinite;}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
.tabs-bar{display:flex;gap:0;padding:0 28px;background:var(--surface);border-bottom:1px solid var(--border);}
.tab-btn{font-family:var(--mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;padding:12px 18px;color:var(--text2);border:none;border-bottom:2px solid transparent;background:none;cursor:pointer;transition:all .15s;}
.tab-btn:hover{color:var(--text);}
.tab-btn.active{color:var(--accent);border-bottom-color:var(--accent);}
.tab-count{display:inline-flex;align-items:center;justify-content:center;background:var(--surface3);border-radius:3px;font-size:9px;padding:1px 5px;margin-left:6px;color:var(--text3);transition:all .2s;}
.tab-btn.active .tab-count{background:var(--accent3);color:var(--accent);}
.page-content{flex:1;padding:24px 28px;}
.tab-panel{display:none;}
.tab-panel.active{display:block;}
.section-grid{display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start;}
@media(max-width:1100px){.section-grid{grid-template-columns:1fr;}}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;}
.card-header{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border);background:var(--surface2);}
.card-title{font-family:var(--mono);font-size:10px;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:var(--text2);display:flex;align-items:center;gap:8px;}
.card-title::before{content:'//';color:var(--accent);}
.card-body{padding:18px;}
.form-grid{display:flex;flex-direction:column;gap:14px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.form-group{display:flex;flex-direction:column;gap:6px;}
.form-group.full{grid-column:1/-1;}
label{font-size:10px;font-weight:500;letter-spacing:.1em;text-transform:uppercase;color:var(--text2);}
label .req{color:var(--accent);margin-left:2px;}
input,select,textarea{background:var(--bg2);border:1px solid var(--border2);border-radius:var(--radius);color:var(--text);font-family:var(--mono);font-size:12px;padding:9px 12px;outline:none;transition:border-color .15s,background .15s;width:100%;-webkit-appearance:none;appearance:none;}
input:focus,select:focus,textarea:focus{border-color:var(--accent);background:var(--surface3);}
input::placeholder,textarea::placeholder{color:var(--text3);}
textarea{resize:vertical;min-height:72px;line-height:1.5;}
select{cursor:pointer;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23555a6a'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:32px;}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;font-family:var(--mono);font-size:11px;letter-spacing:.06em;font-weight:500;border-radius:var(--radius);cursor:pointer;transition:all .15s;padding:9px 18px;border:none;white-space:nowrap;}
.btn-primary{background:var(--accent);color:#fff;}
.btn-primary:hover{background:var(--accent2);}
.btn-secondary{background:var(--surface3);border:1px solid var(--border2);color:var(--text2);}
.btn-secondary:hover{border-color:var(--border3);color:var(--text);}
.btn-danger{background:rgba(248,113,113,0.12);border:1px solid rgba(248,113,113,0.25);color:var(--red);}
.btn-danger:hover{background:rgba(248,113,113,0.22);}
.btn-success{background:rgba(52,211,153,0.12);border:1px solid rgba(52,211,153,0.25);color:var(--green);}
.btn-success:hover{background:rgba(52,211,153,0.22);}
.btn-sm{padding:5px 10px;font-size:10px;}
.btn-full{width:100%;}
.btn:disabled{opacity:.4;cursor:not-allowed;}
.filter-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;padding:14px 18px;border-bottom:1px solid var(--border);background:var(--surface2);}
.filter-group{display:flex;flex-direction:column;gap:5px;}
.filter-group label{font-size:9px;letter-spacing:.1em;color:var(--text3);text-transform:uppercase;}
.filter-group input,.filter-group select{width:auto;padding:6px 10px;font-size:11px;min-width:140px;}
.filter-group select{min-width:160px;}
.filter-actions{display:flex;gap:8px;align-items:flex-end;margin-left:auto;}
.sort-row{display:flex;align-items:center;gap:6px;flex-wrap:wrap;padding:10px 18px;border-bottom:1px solid var(--border);}
.sort-label{font-size:9px;color:var(--text3);letter-spacing:.1em;text-transform:uppercase;margin-right:4px;}
.sort-btn{font-family:var(--mono);font-size:10px;padding:4px 10px;border:1px solid var(--border2);border-radius:4px;background:none;color:var(--text2);cursor:pointer;transition:all .15s;display:flex;align-items:center;gap:4px;}
.sort-btn:hover{border-color:var(--border3);color:var(--text);}
.sort-btn.active{border-color:var(--accent);color:var(--accent);background:var(--accent3);}
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:15px;}
thead tr{background:var(--surface3);}
th{padding:10px 14px;text-align:left;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--text3);font-weight:500;white-space:nowrap;border-bottom:1px solid var(--border2);user-select:none;}
td{padding:11px 14px;border-bottom:1px solid var(--border);vertical-align:middle;color:var(--text2);font-size:18px;}
tr:last-child td{border-bottom:none;}
tbody tr{transition:background .1s;}
tbody tr:hover{background:rgba(255,255,255,0.025);}
tbody tr.highlight{background:rgba(232,93,47,0.06);}
.td-id{color:var(--text3);font-size:15px;}
.td-date{color:var(--text);white-space:nowrap;font-size:17px;}
.td-aksi{color:var(--text);font-weight:500;max-width:240px;}
.td-aksi .aksi-text{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;}
.td-aksi .aksi-link{color:var(--text);text-decoration:none;}
.td-aksi .aksi-link:hover{color:var(--accent2);text-decoration:underline;}
.td-massa{text-align:right;color:var(--accent);font-weight:500;}
.td-actions{white-space:nowrap;text-align:right;}
.td-actions{display:flex;gap:6px;justify-content:flex-end;}
.badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:3px;font-size:12px;letter-spacing:.05em;font-weight:500;}
.badge-wilayah{background:rgba(96,165,250,.1);color:var(--blue);border:1px solid rgba(96,165,250,.2);}
.badge-leader{background:rgba(52,211,153,.1);color:var(--green);border:1px solid rgba(52,211,153,.2);}
.pagination{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;border-top:1px solid var(--border);font-size:10px;color:var(--text2);}
.page-btns{display:flex;gap:4px;}
.page-btn{font-family:var(--mono);font-size:10px;padding:4px 9px;border:1px solid var(--border2);border-radius:4px;background:none;color:var(--text2);cursor:pointer;transition:all .15s;}
.page-btn:hover{border-color:var(--border3);color:var(--text);}
.page-btn.active{background:var(--accent3);border-color:var(--accent);color:var(--accent);}
.page-btn:disabled{opacity:.3;cursor:not-allowed;}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.75);backdrop-filter:blur(4px);z-index:200;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .2s;}
.modal-overlay.open{opacity:1;pointer-events:all;}
.modal{background:var(--surface);border:1px solid var(--border2);border-radius:var(--radius);width:520px;max-width:94vw;max-height:85vh;overflow-y:auto;box-shadow:var(--sh);transform:translateY(10px);transition:transform .2s;}
.modal-overlay.open .modal{transform:translateY(0);}
.modal-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border);background:var(--surface2);position:sticky;top:0;}
.modal-title{font-family:var(--sans);font-size:13px;font-weight:700;letter-spacing:.06em;color:var(--accent);}
.modal-close{background:none;border:none;color:var(--text2);font-size:18px;cursor:pointer;line-height:1;}
.modal-close:hover{color:var(--text);}
.modal-body{padding:20px;}
.modal-footer{display:flex;gap:10px;justify-content:flex-end;padding:14px 20px;border-top:1px solid var(--border);}
.confirm-overlay{position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:300;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .15s;}
.confirm-overlay.open{opacity:1;pointer-events:all;}
.confirm-box{background:var(--surface);border:1px solid rgba(248,113,113,.3);border-radius:var(--radius);width:360px;padding:24px;box-shadow:0 0 40px rgba(248,113,113,.1);transform:scale(.96);transition:transform .15s;}
.confirm-overlay.open .confirm-box{transform:scale(1);}
.confirm-icon{font-size:28px;margin-bottom:12px;}
.confirm-title{font-family:var(--sans);font-size:15px;font-weight:700;margin-bottom:8px;color:var(--red);}
.confirm-msg{font-size:11px;color:var(--text2);line-height:1.6;margin-bottom:20px;}
.confirm-btns{display:flex;gap:10px;justify-content:flex-end;}
.toast-stack{position:fixed;bottom:24px;right:24px;z-index:500;display:flex;flex-direction:column;gap:8px;}
.toast{display:flex;align-items:center;gap:10px;background:var(--surface);border:1px solid var(--border2);border-radius:var(--radius);padding:12px 16px;font-size:11px;color:var(--text);box-shadow:var(--sh);min-width:240px;max-width:340px;animation:slideUp .25s ease both;}
.toast.success{border-color:rgba(52,211,153,.3);}
.toast.error{border-color:rgba(248,113,113,.3);}
.toast.info{border-color:rgba(96,165,250,.3);}
.toast-icon{font-size:14px;flex-shrink:0;}
@keyframes slideUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.empty{text-align:center;padding:48px 20px;color:var(--text3);font-size:11px;letter-spacing:.06em;}
.empty-icon{font-size:32px;margin-bottom:12px;opacity:.4;}
.empty-msg{text-transform:uppercase;}
.mini-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:18px;}
.mini-stat{background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius);padding:12px 14px;}
.mini-val{font-family:var(--sans);font-size:22px;font-weight:800;color:var(--text);line-height:1;margin-bottom:4px;}
.mini-val.accent{color:var(--accent);}
.mini-val.green{color:var(--green);}
.mini-val.blue{color:var(--blue);}
.mini-val.yellow{color:var(--yellow);}
.mini-lbl{font-size:9px;color:var(--text3);text-transform:uppercase;letter-spacing:.1em;}
.master-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
@media(max-width:900px){.master-grid{grid-template-columns:1fr;}}
.badge-kategori{display:inline-flex;align-items:center;padding:2px 8px;border-radius:3px;font-size:12px;letter-spacing:.04em;font-weight:500;margin-top:3px;border:1px solid;}
.row-incomplete>td:first-child{border-left:2px solid var(--yellow);padding-left:12px;}
.warn-icon{color:var(--yellow);font-size:12px;margin-right:3px;vertical-align:middle;}
.chart-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px;}
@media(max-width:900px){.chart-grid-2{grid-template-columns:1fr;}}
.chart-wrap{position:relative;width:100%;}
.prog-track{height:8px;background:var(--surface3);border-radius:4px;overflow:hidden;margin:8px 0 4px;}
.prog-fill{height:100%;border-radius:4px;transition:width .6s ease;}
.alert-bell{position:relative;display:flex;align-items:center;gap:6px;font-family:var(--mono);font-size:11px;color:var(--text2);padding:5px 12px;border:1px solid var(--border2);border-radius:var(--radius);background:none;cursor:pointer;transition:all .15s;letter-spacing:.04em;}
.alert-bell:hover{border-color:var(--accent);color:var(--accent);}
.alert-bell.has-kritis{border-color:rgba(248,113,113,.5);color:var(--red);animation:bellShake .5s ease;}
.alert-bell.has-warn{border-color:rgba(251,191,36,.5);color:var(--yellow);}
@keyframes bellShake{0%,100%{transform:rotate(0)}20%{transform:rotate(-10deg)}60%{transform:rotate(10deg)}}
.alert-count-badge{display:inline-flex;align-items:center;justify-content:center;min-width:16px;height:16px;border-radius:8px;font-size:9px;font-weight:700;padding:0 4px;line-height:1;}
.alert-count-badge.kritis{background:var(--red);color:#fff;}
.alert-count-badge.warn{background:var(--yellow);color:#000;}
.alert-count-badge.none{display:none;}
.alert-panel{position:fixed;top:100px;right:20px;z-index:600;width:360px;background:var(--surface);border:1px solid var(--border2);border-radius:var(--radius);box-shadow:0 8px 32px rgba(0,0,0,.5);display:none;flex-direction:column;max-height:70vh;overflow:hidden;}
.alert-panel.open{display:flex;}
.alert-panel-hd{padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;background:var(--surface2);}
.alert-panel-title{font-size:10px;font-weight:500;letter-spacing:.1em;text-transform:uppercase;color:var(--text2);}
.alert-config{display:flex;align-items:center;gap:6px;font-size:10px;color:var(--text3);}
.alert-config input{width:36px;padding:2px 5px;font-size:10px;font-family:var(--mono);text-align:center;}
.alert-list{overflow-y:auto;flex:1;}
.alert-item{padding:12px 16px;border-bottom:1px solid var(--border);cursor:pointer;transition:background .1s;}
.alert-item:hover{background:var(--surface2);}
.alert-item:last-child{border-bottom:none;}
.alert-level-badge{display:inline-flex;align-items:center;padding:1px 7px;border-radius:3px;font-size:9px;font-weight:700;letter-spacing:.08em;margin-bottom:5px;}
.alert-level-badge.KRITIS{background:rgba(248,113,113,.15);border:1px solid rgba(248,113,113,.3);color:var(--red);}
.alert-level-badge.WARNING{background:rgba(251,191,36,.12);border:1px solid rgba(251,191,36,.3);color:var(--yellow);}
.alert-wilayah-name{font-size:12px;color:var(--text);font-weight:500;margin-bottom:3px;}
.alert-meta{font-size:10px;color:var(--text3);font-family:var(--mono);display:flex;gap:10px;flex-wrap:wrap;}
.alert-empty{padding:24px;text-align:center;color:var(--green);font-size:11px;}
.leader-profile-grid{display:grid;grid-template-columns:140px 1fr;gap:20px;margin-bottom:20px;}
@media(max-width:600px){.leader-profile-grid{grid-template-columns:1fr;}}
.leader-foto{width:140px;height:140px;border-radius:8px;object-fit:cover;background:var(--surface3);border:1px solid var(--border2);display:flex;align-items:center;justify-content:center;font-size:40px;color:var(--text3);overflow:hidden;flex-shrink:0;}
.leader-stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px;}
.leader-stat{background:var(--surface3);border-radius:4px;padding:8px 10px;}
.leader-stat-val{font-family:var(--sans);font-size:18px;font-weight:800;color:var(--text);line-height:1;}
.leader-stat-lbl{font-size:9px;color:var(--text3);text-transform:uppercase;letter-spacing:.08em;margin-top:3px;}
.kl-table{width:100%;border-collapse:collapse;font-size:11px;margin-top:10px;}
.kl-table td{padding:7px 10px;border-bottom:1px solid var(--border);color:var(--text2);}
.kl-table tr:last-child td{border-bottom:none;}
.kl-bar-wrap{width:120px;}
.kl-bar{height:4px;background:var(--surface3);border-radius:2px;overflow:hidden;}
.kl-bar-fill{height:100%;background:var(--yellow);border-radius:2px;}
.badge-sosmed{display:inline-flex;align-items:center;gap:4px;margin-top:4px;font-size:14px;color:var(--accent2);font-family:var(--mono);letter-spacing:.02em;}
.sosmed-dot{width:6px;height:6px;border-radius:50%;background:var(--accent);flex-shrink:0;opacity:.7;}
.sosmed-dot.has-img{background:var(--green);opacity:1;box-shadow:0 0 5px var(--green);}
.thumb-sosmed{width:38px;height:38px;object-fit:cover;border-radius:4px;cursor:pointer;border:1px solid var(--border2);transition:transform .15s,border-color .15s;display:block;margin:0 auto;}
.thumb-sosmed:hover{transform:scale(1.08);border-color:var(--accent);}
.lightbox-overlay{position:fixed;inset:0;background:rgba(0,0,0,.88);backdrop-filter:blur(6px);z-index:400;display:flex;flex-direction:column;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .2s;padding:20px;}
.lightbox-overlay.open{opacity:1;pointer-events:all;}
.lightbox-img{max-width:min(640px,90vw);max-height:60vh;border-radius:8px;object-fit:contain;box-shadow:0 8px 40px rgba(0,0,0,.6);}
.lightbox-caption{margin-top:14px;max-width:min(640px,90vw);font-size:11px;color:var(--text2);line-height:1.6;white-space:pre-wrap;text-align:center;max-height:120px;overflow-y:auto;}
.lightbox-akun{font-size:11px;color:var(--accent2);margin-bottom:8px;}
.lightbox-close{position:absolute;top:16px;right:20px;background:none;border:none;color:var(--text2);font-size:24px;cursor:pointer;line-height:1;}
.lightbox-close:hover{color:var(--text);}
::-webkit-scrollbar{width:6px;height:6px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--surface3);border-radius:3px;}
</style>
@endsection

@section('body-class', '')

@section('content')
<header>
  <div class="hd-left">
    <div class="hd-logo">
      <div class="hd-hex"></div>
      <span class="hd-title">SIGMAP</span>
    </div>
    <div class="hd-divider"></div>
    <span class="hd-path">/ <span>admin</span> / manajemen-data</span>
  </div>
  <div class="hd-right">
    <div class="pulse-dot"></div>
    <button class="alert-bell" id="btn-alert" onclick="toggleAlertPanel()">&#9888; Peringatan
      <span class="alert-count-badge none" id="alert-badge">0</span>
    </button>
    <button class="btn-link" id="btn-theme" onclick="toggleTheme()">&#9728; Light</button>
    <span class="hd-user">{{ auth()->user()->name }}</span>
    <a href="{{ route('map') }}" class="btn-link">&#8592; Peta</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
      @csrf
      <button type="submit" class="btn-link">&#x23FB; Logout</button>
    </form>
  </div>
</header>

<div class="tabs-bar">
  <button class="tab-btn active" data-tab="aksi" onclick="switchTab('aksi')">
    Data Aksi <span class="tab-count" id="tc-aksi">—</span>
  </button>
  <button class="tab-btn" data-tab="leader" onclick="switchTab('leader')">
    Master Leader <span class="tab-count" id="tc-leader">—</span>
  </button>
  <button class="tab-btn" data-tab="wilayah" onclick="switchTab('wilayah')">
    Master Wilayah <span class="tab-count" id="tc-wilayah">—</span>
  </button>
  <button class="tab-btn" data-tab="grafik" onclick="switchTab('grafik')">
    Grafik &amp; Statistik
  </button>
  <button class="tab-btn" data-tab="users" onclick="switchTab('users')">
    Users <span class="tab-count" id="tc-users">—</span>
  </button>
</div>

<div class="page-content">

  <!-- TAB: AKSI -->
  <div class="tab-panel active" id="tab-aksi">
    <div class="section-grid">
      <div>
        <div class="card" id="form-card">
          <div class="card-header">
            <span class="card-title" id="form-mode-label">Input Aksi Baru</span>
            <button class="btn btn-sm btn-secondary" id="btn-cancel-edit" style="display:none" onclick="cancelEdit()">✕ Batal Edit</button>
          </div>
          <div class="card-body">
            <div class="form-grid">
              <div class="form-row">
                <div class="form-group"><label>Tanggal <span class="req">*</span></label><input type="date" id="f-tanggal" required></div>
                <div class="form-group"><label>Jumlah Massa <span class="req">*</span></label><input type="number" id="f-massa" placeholder="0" min="0"></div>
              </div>
              <div class="form-group full"><label>Nama Aksi <span class="req">*</span></label><input type="text" id="f-nama-aksi" placeholder="Demo Buruh, Aksi Mahasiswa..."></div>
              <div class="form-row">
                <div class="form-group"><label>Wilayah <span class="req">*</span></label><select id="f-wilayah-id"><option value="">— Pilih Wilayah —</option></select></div>
                <div class="form-group"><label>Key Leader</label><select id="f-leader-id"><option value="">— Pilih Leader —</option></select></div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label>Kategori Aksi</label>
                  <select id="f-kategori">
                    <option value="">— Pilih Kategori —</option>
                    <option>Buruh</option><option>Mahasiswa</option><option>Petani</option>
                    <option>Nelayan</option><option>Lingkungan</option><option>Politik</option>
                    <option>Agama</option><option>Konsumen</option><option>Lainnya</option>
                  </select>
                </div>
                <div class="form-group"><label>Keterangan</label><input type="text" id="f-keterangan" placeholder="Catatan singkat..."></div>
              </div>
              <div style="border-top:1px solid var(--border);padding-top:14px;display:flex;flex-direction:column;gap:14px">
                <div style="font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);font-weight:500">// Sosial Media</div>
                <div class="form-row">
                  <div class="form-group"><label>Akun Sosial Media</label><input type="text" id="f-akun-sosmed" placeholder="@namaakun"></div>
                  <div class="form-group">
                    <label>Link Postingan</label>
                    <div style="display:flex;gap:6px">
                      <input type="url" id="f-link-postingan" placeholder="https://instagram.com/p/..." style="flex:1;min-width:0">
                      <button type="button" class="btn btn-secondary btn-sm" id="btn-fetch-sosmed" onclick="fetchSosmed()" style="flex-shrink:0">&#8635;</button>
                    </div>
                  </div>
                </div>
                <div class="form-group full">
                  <label>URL Gambar <span style="font-weight:400;color:var(--text3);font-size:9px;text-transform:none;letter-spacing:0"> — klik kanan gambar → "Copy image address"</span></label>
                  <input type="url" id="f-sosmed-gambar" placeholder="https://cdninstagram.com/..." oninput="updateImgPreview(this.value)">
                </div>
                <div class="form-group full">
                  <label>Caption / Deskripsi <span style="font-weight:400;color:var(--text3);font-size:9px;text-transform:none;letter-spacing:0"> — copy-paste dari postingan</span></label>
                  <textarea id="f-sosmed-caption" placeholder="Tempel caption postingan di sini..." style="min-height:80px" oninput="updateCapPreview(this.value)"></textarea>
                </div>
                <div id="sosmed-preview" style="display:none;flex-direction:column;gap:8px;background:var(--bg2);border:1px solid var(--border2);border-radius:var(--radius);padding:12px">
                  <div style="font-size:9px;color:var(--text3);letter-spacing:.08em;text-transform:uppercase;margin-bottom:2px">Preview</div>
                  <img id="sosmed-prev-img" src="" alt="" style="max-width:100%;border-radius:4px;display:none;object-fit:cover;max-height:220px" onerror="this.style.display='none'">
                  <div id="sosmed-prev-caption" style="font-size:11px;color:var(--text2);line-height:1.6;white-space:pre-wrap"></div>
                </div>
              </div>
              <input type="hidden" id="f-edit-id">
              <button class="btn btn-primary btn-full" id="btn-submit" onclick="submitAksi()">＋ Simpan Aksi</button>
            </div>
          </div>
        </div>
      </div>

      <div>
        <div class="mini-stats">
          <div class="mini-stat"><div class="mini-val accent" id="s-total">0</div><div class="mini-lbl">Total Aksi</div></div>
          <div class="mini-stat"><div class="mini-val green"  id="s-massa">0</div><div class="mini-lbl">Total Massa</div></div>
          <div class="mini-stat"><div class="mini-val blue"   id="s-wilayah">0</div><div class="mini-lbl">Wilayah Aktif</div></div>
          <div class="mini-stat" style="cursor:pointer" onclick="toggleBelumLengkap()">
            <div class="mini-val yellow" id="s-belum">0</div>
            <div class="mini-lbl">Belum Terdok. ⚡</div>
          </div>
        </div>
        <div class="card">
          <div class="filter-bar">
            <div class="filter-group"><label>Wilayah</label><select id="ft-wilayah" onchange="loadAksi()"><option value="">Semua</option></select></div>
            <div class="filter-group"><label>Leader</label><select id="ft-leader" onchange="loadAksi()"><option value="">Semua</option></select></div>
            <div class="filter-group"><label>Dari Tanggal</label><input type="date" id="ft-start" onchange="loadAksi()"></div>
            <div class="filter-group"><label>Sampai</label><input type="date" id="ft-end" onchange="loadAksi()"></div>
            <div class="filter-group">
              <label>Kategori</label>
              <select id="ft-kategori" onchange="loadAksi()">
                <option value="">Semua</option>
                <option>Buruh</option><option>Mahasiswa</option><option>Petani</option>
                <option>Nelayan</option><option>Lingkungan</option><option>Politik</option>
                <option>Agama</option><option>Konsumen</option><option>Lainnya</option>
              </select>
            </div>
            <div class="filter-group"><label>Cari Aksi</label><input type="text" id="ft-q" placeholder="Ketik nama aksi..." oninput="debounceSearch()" style="min-width:140px"></div>
            <div class="filter-actions">
              <button class="btn btn-secondary btn-sm" id="btn-belum" onclick="toggleBelumLengkap()">⚠ Belum Terdok.</button>
              <button class="btn btn-secondary btn-sm" onclick="resetFilter()">↺ Reset</button>
            </div>
          </div>
          <div class="sort-row">
            <span class="sort-label">Urutkan:</span>
            <button class="sort-btn active" data-col="tanggal" onclick="setSort('tanggal')">Tanggal <span class="sort-arrow" id="arr-tanggal">↓</span></button>
            <button class="sort-btn" data-col="massa"    onclick="setSort('massa')">Massa <span class="sort-arrow" id="arr-massa"></span></button>
            <button class="sort-btn" data-col="wilayah"  onclick="setSort('wilayah')">Wilayah <span class="sort-arrow" id="arr-wilayah"></span></button>
            <button class="sort-btn" data-col="leader"   onclick="setSort('leader')">Leader <span class="sort-arrow" id="arr-leader"></span></button>
            <button class="sort-btn" data-col="nama_aksi" onclick="setSort('nama_aksi')">Nama Aksi <span class="sort-arrow" id="arr-nama_aksi"></span></button>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>#</th><th>Tanggal</th><th>Nama Aksi / Akun Sosmed</th><th>Wilayah</th><th>Leader</th><th style="text-align:right">Massa</th><th style="text-align:center">Foto</th><th style="text-align:right">Aksi</th></tr></thead>
              <tbody id="aksi-tbody"><tr><td colspan="8"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Memuat data...</div></div></td></tr></tbody>
            </table>
          </div>
          <div class="pagination" id="aksi-pagination"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB: GRAFIK -->
  <div class="tab-panel" id="tab-grafik">
    <div class="mini-stats" style="margin-bottom:20px">
      <div class="mini-stat"><div class="mini-val accent" id="g-total">0</div><div class="mini-lbl">Total Aksi</div></div>
      <div class="mini-stat"><div class="mini-val green"  id="g-massa">0</div><div class="mini-lbl">Total Massa</div></div>
      <div class="mini-stat"><div class="mini-val blue"   id="g-lengkap">0</div><div class="mini-lbl">Terdokumentasi</div></div>
      <div class="mini-stat"><div class="mini-val yellow" id="g-belum">0</div><div class="mini-lbl">Belum Terdok.</div></div>
    </div>
    <div class="card" style="margin-bottom:16px">
      <div class="card-header">
        <span class="card-title">Tren Aksi per Bulan</span>
        <span style="font-size:10px;color:var(--text3)">■ Aksi &nbsp; ● Massa</span>
      </div>
      <div class="card-body"><div class="chart-wrap"><canvas id="chart-tren" height="100"></canvas></div></div>
    </div>
    <div class="chart-grid-2">
      <div class="card">
        <div class="card-header"><span class="card-title">Distribusi Kategori</span></div>
        <div class="card-body"><div class="chart-wrap"><canvas id="chart-kategori" height="220"></canvas></div></div>
      </div>
      <div class="card">
        <div class="card-header"><span class="card-title">Top 10 Wilayah</span></div>
        <div class="card-body"><div class="chart-wrap"><canvas id="chart-wilayah" height="220"></canvas></div></div>
      </div>
    </div>
    <div class="card" style="margin-top:16px">
      <div class="card-header"><span class="card-title">Kelengkapan Dokumentasi Sosmed</span></div>
      <div class="card-body">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
          <span style="font-size:11px;color:var(--text2)">Terdokumentasi</span>
          <span style="font-size:11px;color:var(--text)" id="kl-pct">—</span>
        </div>
        <div class="prog-track"><div class="prog-fill" id="kl-bar" style="width:0%;background:var(--green)"></div></div>
        <div style="display:flex;justify-content:space-between;font-size:10px;color:var(--text3);margin-bottom:16px">
          <span><span style="color:var(--green)">■</span> Lengkap: <span id="kl-lengkap">0</span></span>
          <span><span style="color:var(--yellow)">■</span> Belum: <span id="kl-belum">0</span></span>
          <span>Total: <span id="kl-total">0</span></span>
        </div>
        <div style="font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:var(--text3);margin-bottom:6px">Wilayah dengan aksi belum terdokumentasi</div>
        <table class="kl-table" id="kl-wilayah-tbl">
          <tbody><tr><td colspan="3" style="text-align:center;color:var(--text3)">Memuat...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TAB: LEADER -->
  <div class="tab-panel" id="tab-leader">
    <div class="master-grid">
      <div class="card">
        <div class="card-header">
          <span class="card-title" id="lform-label">Tambah Leader</span>
          <button class="btn btn-sm btn-secondary" id="btn-cancel-leader" style="display:none" onclick="cancelLeader()">✕ Batal</button>
        </div>
        <div class="card-body">
          <div class="form-grid">
            <div class="form-row">
              <div class="form-group"><label>Nama Leader <span class="req">*</span></label><input type="text" id="l-nama" placeholder="Nama lengkap..."></div>
              <div class="form-group"><label>Jabatan / Posisi</label><input type="text" id="l-jabatan" placeholder="Koordinator, Ketua..."></div>
            </div>
            <div class="form-group full"><label>Organisasi / Serikat</label><input type="text" id="l-organisasi" placeholder="SBSI, BEM, SPSI..."></div>
            <div class="form-row">
              <div class="form-group"><label>Kontak</label><input type="text" id="l-kontak" placeholder="No. HP / media sosial..."></div>
              <div class="form-group"><label>URL Foto</label><input type="url" id="l-foto" placeholder="https://..." oninput="updateFotoPreview(this.value)"></div>
            </div>
            <div id="l-foto-preview" style="display:none;margin-bottom:4px">
              <img id="l-foto-img" src="" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--border2)" onerror="this.style.display='none'">
            </div>
            <input type="hidden" id="l-edit-id">
            <button class="btn btn-primary btn-full" onclick="submitLeader()">＋ Simpan Leader</button>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><span class="card-title">Daftar Leader</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th></th><th>Nama / Organisasi</th><th>Kontak</th><th style="text-align:right">Aksi</th><th style="text-align:right">Massa</th><th></th></tr></thead>
            <tbody id="leader-tbody"><tr><td colspan="6"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Memuat...</div></div></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB: WILAYAH -->
  <div class="tab-panel" id="tab-wilayah">
    <div class="master-grid">
      <div class="card">
        <div class="card-header">
          <span class="card-title" id="wform-label">Tambah Wilayah</span>
          <button class="btn btn-sm btn-secondary" id="btn-cancel-wilayah" style="display:none" onclick="cancelWilayah()">✕ Batal</button>
        </div>
        <div class="card-body">
          <div class="form-grid">
            <div class="form-group full"><label>Nama Wilayah <span class="req">*</span></label><input type="text" id="w-nama" placeholder="Kota/Kab..."></div>
            <div class="form-row">
              <div class="form-group"><label>Latitude <span class="req">*</span></label><input type="number" step="0.0001" id="w-lat" placeholder="-7.0000"></div>
              <div class="form-group"><label>Longitude <span class="req">*</span></label><input type="number" step="0.0001" id="w-lng" placeholder="110.0000"></div>
            </div>
            <div class="form-group full"><label>Radius (km)</label><input type="number" id="w-radius" value="20" min="5" max="60"></div>
            <input type="hidden" id="w-edit-id">
            <button class="btn btn-primary btn-full" onclick="submitWilayah()">＋ Simpan Wilayah</button>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><span class="card-title">Daftar Wilayah</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Nama</th><th>Lat</th><th>Lng</th><th style="text-align:right">Radius</th><th></th></tr></thead>
            <tbody id="wilayah-tbody"><tr><td colspan="6"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Memuat...</div></div></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB: USERS -->
  <div class="tab-panel" id="tab-users">
    <div class="master-grid">
      <div class="card">
        <div class="card-header">
          <span class="card-title" id="uform-label">Tambah User</span>
          <button class="btn btn-sm btn-secondary" id="btn-cancel-user" style="display:none" onclick="cancelUser()">✕ Batal</button>
        </div>
        <div class="card-body">
          <div class="form-grid">
            <div class="form-group full"><label>Nama <span class="req">*</span></label><input type="text" id="u-name" placeholder="Nama lengkap..."></div>
            <div class="form-group full"><label>Email <span class="req">*</span></label><input type="email" id="u-email" placeholder="user@example.com"></div>
            <div class="form-group full">
              <label>Role <span class="req">*</span></label>
              <select id="u-role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div class="form-group full">
              <label>Password <span id="u-pass-hint" style="font-weight:400;color:var(--text3);font-size:9px;text-transform:none;letter-spacing:0"> — wajib saat buat baru</span></label>
              <input type="password" id="u-password" placeholder="Min. 6 karakter...">
            </div>
            <input type="hidden" id="u-edit-id">
            <button class="btn btn-primary btn-full" onclick="submitUser()">＋ Simpan User</button>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><span class="card-title">Daftar User</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th></th></tr></thead>
            <tbody id="user-tbody"><tr><td colspan="6"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Memuat...</div></div></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div><!-- /page-content -->

<!-- MODAL DETAIL -->
<div class="modal-overlay" id="modal-detail">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title" id="detail-title">Detail Aksi</span>
      <button class="modal-close" onclick="closeModal('modal-detail')">✕</button>
    </div>
    <div class="modal-body" id="detail-body"></div>
    <div class="modal-footer"><button class="btn btn-secondary" onclick="closeModal('modal-detail')">Tutup</button></div>
  </div>
</div>

<!-- ALERT PANEL -->
<div class="alert-panel" id="alert-panel">
  <div class="alert-panel-hd">
    <span class="alert-panel-title">&#9888; Peringatan Dini</span>
    <div class="alert-config">
      <span>Periode:</span><input type="number" id="cfg-days" value="7" min="1" max="90" onchange="loadAlerts()">
      <span>hari | Warn:</span><input type="number" id="cfg-warn" value="3" min="1" max="20" onchange="loadAlerts()">
      <span>| Kritis:</span><input type="number" id="cfg-kritis" value="5" min="2" max="20" onchange="loadAlerts()">
    </div>
  </div>
  <div class="alert-list" id="alert-list"><div class="alert-empty">Memuat...</div></div>
</div>

<!-- LEADER PROFILE MODAL -->
<div class="modal-overlay" id="modal-leader-profile">
  <div class="modal" style="width:680px;max-width:96vw">
    <div class="modal-header">
      <span class="modal-title" id="lp-title">Profil Leader</span>
      <button class="modal-close" onclick="closeModal('modal-leader-profile')">✕</button>
    </div>
    <div class="modal-body" id="lp-body" style="padding:20px">
      <div style="text-align:center;color:var(--text3);padding:24px">Memuat profil...</div>
    </div>
  </div>
</div>

<!-- LIGHTBOX -->
<div class="lightbox-overlay" id="lightbox" onclick="if(event.target===this)closeLightbox()">
  <button class="lightbox-close" onclick="closeLightbox()">✕</button>
  <div class="lightbox-akun" id="lb-akun"></div>
  <img class="lightbox-img" id="lb-img" src="" alt="" onerror="this.style.display='none'">
  <div class="lightbox-caption" id="lb-caption"></div>
</div>

<!-- CONFIRM DELETE -->
<div class="confirm-overlay" id="confirm-overlay">
  <div class="confirm-box">
    <div class="confirm-icon">⚠</div>
    <div class="confirm-title">Konfirmasi Hapus</div>
    <div class="confirm-msg" id="confirm-msg">Data ini akan dihapus permanen.</div>
    <div class="confirm-btns">
      <button class="btn btn-secondary" onclick="closeConfirm()">Batal</button>
      <button class="btn btn-danger" id="confirm-ok">Hapus</button>
    </div>
  </div>
</div>

<div class="toast-stack" id="toast-stack"></div>
@endsection

@section('scripts')
<script>
const BASE       = '{{ url("/api") }}';
const ALERT_URL  = '{{ url("/api/alert") }}';
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

const KATEGORI_LIST = ['Buruh','Mahasiswa','Petani','Nelayan','Lingkungan','Politik','Agama','Konsumen','Lainnya'];
const KATEGORI_COLOR = {
  'Buruh':'#e85d2f','Mahasiswa':'#60a5fa','Petani':'#34d399','Nelayan':'#3b82f6',
  'Lingkungan':'#4ade80','Politik':'#f87171','Agama':'#fbbf24','Konsumen':'#a78bfa','Lainnya':'#94a3b8',
};

let sortCol = 'tanggal', sortDir = 'DESC';
let currentPage = 1, totalPages = 1;
let wilayahList = [], leaderList = [];
let searchTimer = null;
let filterBelum = false;
let chartTren = null, chartKategori = null, chartWilayah = null;

window.addEventListener('load', async () => {
  await Promise.all([loadMasterWilayah(), loadMasterLeader()]);
  loadAksi();
  loadAlerts();
});

function switchTab(name) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.toggle('active', b.dataset.tab === name));
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.toggle('active', p.id === 'tab-'+name));
  if (name === 'leader')  loadLeaderTable();
  if (name === 'wilayah') loadWilayahTable();
  if (name === 'grafik')  loadStats();
  if (name === 'users')   loadUserTable();
}

/* ── MASTER DATA ── */
async function loadMasterWilayah() {
  const r = await api('GET', BASE + '/wilayah');
  wilayahList = r?.data || [];
  const tc = document.getElementById('tc-wilayah');
  if (tc) tc.textContent = wilayahList.length;
  ['f-wilayah-id','ft-wilayah'].forEach(id => {
    const el = document.getElementById(id); if (!el) return;
    const isFilter = id.startsWith('ft');
    el.innerHTML = isFilter ? '<option value="">Semua</option>' : '<option value="">— Pilih Wilayah —</option>';
    wilayahList.forEach(w => el.innerHTML += `<option value="${w.id}">${w.nama}</option>`);
  });
}

async function loadMasterLeader() {
  const r = await api('GET', BASE + '/leader');
  leaderList = r?.data || [];
  const tc = document.getElementById('tc-leader');
  if (tc) tc.textContent = leaderList.length;
  ['f-leader-id','ft-leader'].forEach(id => {
    const el = document.getElementById(id); if (!el) return;
    const isFilter = id.startsWith('ft');
    el.innerHTML = isFilter ? '<option value="">Semua</option>' : '<option value="">— Pilih Leader —</option>';
    leaderList.forEach(l => el.innerHTML += `<option value="${l.id}">${l.nama}</option>`);
  });
}

/* ── AKSI TABLE ── */
async function loadAksi(page = currentPage) {
  currentPage = page;
  const params = new URLSearchParams({ sort: sortCol, order: sortDir, page: currentPage, limit: 20 });
  const w = document.getElementById('ft-wilayah')?.value;  if(w) params.set('wilayah_id',w);
  const l = document.getElementById('ft-leader')?.value;   if(l) params.set('leader_id',l);
  const k = document.getElementById('ft-kategori')?.value; if(k) params.set('kategori',k);
  const s = document.getElementById('ft-start')?.value;    if(s) params.set('start',s);
  const e = document.getElementById('ft-end')?.value;      if(e) params.set('end',e);
  const q = document.getElementById('ft-q')?.value.trim(); if(q) params.set('q',q);
  if (filterBelum) params.set('belum_lengkap','1');

  const r = await api('GET', BASE + '/aksi?' + params);
  if (!r) return;
  totalPages = r.pages || 1;
  renderAksiTable(r.data || [], r.total || 0);
  renderPagination('aksi-pagination', r.total, r.page, r.pages, r.limit);
  document.getElementById('tc-aksi').textContent = r.total;
  const rows = r.data || [];
  const totalMassa = rows.reduce((s,d)=>s+(d.massa||0),0);
  const uniqueW = new Set(rows.map(d=>d.wilayah_id)).size;
  document.getElementById('s-total').textContent   = r.total.toLocaleString('id-ID');
  document.getElementById('s-massa').textContent   = fmtNum(totalMassa);
  document.getElementById('s-wilayah').textContent = uniqueW;
  if (r.belum_total !== undefined) document.getElementById('s-belum').textContent = r.belum_total.toLocaleString('id-ID');
}

function renderAksiTable(rows, total) {
  const tbody = document.getElementById('aksi-tbody');
  if (!rows.length) {
    tbody.innerHTML = `<tr><td colspan="8"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Tidak ada data ditemukan</div></div></td></tr>`;
    return;
  }
  tbody.innerHTML = rows.map((r) => {
    const hasSosmed  = r.link_postingan || r.akun_sosmed;
    const hasGambar  = r.sosmed_gambar;
    const incomplete = !r.akun_sosmed && !r.link_postingan;
    const katColor   = KATEGORI_COLOR[r.kategori] || '#94a3b8';
    const katBadge   = r.kategori ? `<span class="badge-kategori" style="color:${katColor};border-color:${katColor}40;background:${katColor}15">${esc(r.kategori)}</span>` : '';
    const sosmedBadge = r.akun_sosmed
      ? `<span class="badge-sosmed"><span class="sosmed-dot ${hasGambar?'has-img':''}"></span>${esc(r.akun_sosmed)}</span>`
      : (hasSosmed ? `<span class="badge-sosmed" style="color:var(--text3);font-style:italic">link ada</span>` : '');
    const aksiDisplay = r.link_postingan
      ? `<a href="${esc(r.link_postingan)}" target="_blank" rel="noopener" class="aksi-text aksi-link" title="${esc(r.nama_aksi)}">${esc(r.nama_aksi)}</a>`
      : `<span class="aksi-text" title="${esc(r.nama_aksi)}">${esc(r.nama_aksi)}</span>`;
    return `<tr id="row-${r.id}" class="${incomplete?'row-incomplete':''}">
      <td class="td-id">${incomplete?'<span class="warn-icon">⚠</span>':''}${r.id}</td>
      <td class="td-date">${r.tanggal_fmt||r.tanggal}</td>
      <td class="td-aksi">${aksiDisplay}<div style="display:flex;gap:5px;align-items:center;flex-wrap:wrap">${katBadge}${sosmedBadge}</div></td>
      <td><span class="badge badge-wilayah">${esc(r.wilayah||'—')}</span></td>
      <td>${r.leader?`<span class="badge badge-leader">${esc(r.leader)}</span>`:'<span style="color:var(--text3)">—</span>'}</td>
      <td class="td-massa">${(r.massa||0).toLocaleString('id-ID')}</td>
      <td style="text-align:center">${hasGambar?`<img src="${esc(r.sosmed_gambar)}" alt="" class="thumb-sosmed" onclick="showDetail(${r.id})" onerror="this.style.display='none'">` : '<span style="color:var(--text3);font-size:10px">—</span>'}</td>
      <td><div class="td-actions">
        <button class="btn btn-sm btn-success" onclick="editAksi(${r.id})">✎</button>
        <button class="btn btn-sm btn-danger"  onclick="confirmDelete(${r.id},'aksi',${JSON.stringify(r.nama_aksi)})">✕</button>
      </div></td>
    </tr>`;
  }).join('');
}

/* ── AKSI SUBMIT ── */
async function submitAksi() {
  const id     = document.getElementById('f-edit-id').value;
  const tgl    = document.getElementById('f-tanggal').value;
  const wid    = document.getElementById('f-wilayah-id').value;
  const nama   = document.getElementById('f-nama-aksi').value.trim();
  const massa  = document.getElementById('f-massa').value;
  const lid    = document.getElementById('f-leader-id').value || null;
  const kat    = document.getElementById('f-kategori').value || null;
  const ket    = document.getElementById('f-keterangan').value.trim();
  const akun   = document.getElementById('f-akun-sosmed').value.trim();
  const link   = document.getElementById('f-link-postingan').value.trim();
  const gambar = document.getElementById('f-sosmed-gambar').value.trim();
  const cap    = document.getElementById('f-sosmed-caption').value.trim();
  if (!tgl || !wid || !nama) { toast('Tanggal, Wilayah, dan Nama Aksi wajib diisi', 'error'); return; }
  const body = { tanggal:tgl, wilayah_id:+wid, nama_aksi:nama, massa:+massa||0, leader_id:lid?+lid:null, kategori:kat, keterangan:ket, akun_sosmed:akun||null, link_postingan:link||null, sosmed_gambar:gambar||null, sosmed_caption:cap||null };
  const btn = document.getElementById('btn-submit');
  btn.disabled = true;
  if (id) {
    await api('PUT', BASE + '/aksi/' + id, body);
    toast('Aksi berhasil diperbarui', 'success'); cancelEdit();
  } else {
    await api('POST', BASE + '/aksi', body);
    toast('Aksi baru tersimpan', 'success'); resetForm();
  }
  btn.disabled = false;
  loadAksi();
}

function editAksi(id) {
  const row = document.querySelector(`#row-${id}`);
  api('GET', BASE + '/aksi?page=1&limit=200').then(r => {
    const d = (r?.data||[]).find(x=>x.id==id); if (!d) return;
    document.getElementById('f-edit-id').value        = d.id;
    document.getElementById('f-tanggal').value        = d.tanggal;
    document.getElementById('f-nama-aksi').value      = d.nama_aksi;
    document.getElementById('f-massa').value          = d.massa;
    document.getElementById('f-wilayah-id').value     = d.wilayah_id;
    document.getElementById('f-leader-id').value      = d.leader_id || '';
    document.getElementById('f-kategori').value       = d.kategori || '';
    document.getElementById('f-keterangan').value     = d.keterangan || '';
    document.getElementById('f-akun-sosmed').value    = d.akun_sosmed || '';
    document.getElementById('f-link-postingan').value = d.link_postingan || '';
    document.getElementById('f-sosmed-gambar').value  = d.sosmed_gambar || '';
    document.getElementById('f-sosmed-caption').value = d.sosmed_caption || '';
    if (d.sosmed_gambar || d.sosmed_caption) {
      const prev = document.getElementById('sosmed-preview');
      const img  = document.getElementById('sosmed-prev-img');
      const cap  = document.getElementById('sosmed-prev-caption');
      if (d.sosmed_gambar) { img.src = d.sosmed_gambar; img.style.display = 'block'; } else { img.style.display = 'none'; }
      cap.textContent = d.sosmed_caption || '';
      prev.style.display = 'flex';
    } else { hideSosmedPreview(); }
    document.getElementById('form-mode-label').textContent = '✎ Edit Aksi #' + d.id;
    document.getElementById('btn-submit').textContent = '✓ Update Aksi';
    document.getElementById('btn-cancel-edit').style.display = '';
    document.getElementById('form-card').scrollIntoView({ behavior:'smooth', block:'start' });
    document.querySelectorAll('tr.highlight').forEach(r=>r.classList.remove('highlight'));
    row?.classList.add('highlight');
  });
}

function cancelEdit() {
  resetForm();
  document.getElementById('form-mode-label').textContent = 'Input Aksi Baru';
  document.getElementById('btn-submit').textContent = '＋ Simpan Aksi';
  document.getElementById('btn-cancel-edit').style.display = 'none';
  document.querySelectorAll('tr.highlight').forEach(r=>r.classList.remove('highlight'));
}

function resetForm() {
  ['f-edit-id','f-tanggal','f-massa','f-nama-aksi','f-keterangan','f-akun-sosmed','f-link-postingan','f-sosmed-gambar','f-sosmed-caption']
    .forEach(id => document.getElementById(id).value = '');
  document.getElementById('f-wilayah-id').value = '';
  document.getElementById('f-leader-id').value  = '';
  document.getElementById('f-kategori').value   = '';
  hideSosmedPreview();
}

function hideSosmedPreview() {
  document.getElementById('sosmed-preview').style.display = 'none';
  const img = document.getElementById('sosmed-prev-img');
  img.src = ''; img.style.display = 'none';
  document.getElementById('sosmed-prev-caption').textContent = '';
}

function updateImgPreview(url) {
  const img  = document.getElementById('sosmed-prev-img');
  const prev = document.getElementById('sosmed-preview');
  if (url.trim()) { img.src = url.trim(); img.style.display = 'block'; prev.style.display = 'flex'; }
  else { img.style.display = 'none'; if (!document.getElementById('f-sosmed-caption').value.trim()) prev.style.display = 'none'; }
}

function updateCapPreview(text) {
  const cap  = document.getElementById('sosmed-prev-caption');
  const prev = document.getElementById('sosmed-preview');
  cap.textContent = text;
  if (text.trim() || document.getElementById('f-sosmed-gambar').value.trim()) prev.style.display = 'flex';
  else if (!document.getElementById('sosmed-prev-img').src) prev.style.display = 'none';
}

/* ── DETAIL MODAL ── */
async function showDetail(id) {
  const r = await api('GET', BASE + '/aksi?page=1&limit=200');
  const d = (r?.data||[]).find(x=>x.id==id); if (!d) return;
  document.getElementById('detail-title').textContent = '⚡ ' + d.nama_aksi;
  const sosmedBlock = d.link_postingan ? `
    <tr><td colspan="2" style="padding:12px 4px 4px;font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:var(--accent);font-weight:500">Sosial Media</td></tr>
    ${row('Akun', d.akun_sosmed?`<span style="color:var(--accent2)">${esc(d.akun_sosmed)}</span>`:'—')}
    ${row('Link', `<a href="${esc(d.link_postingan)}" target="_blank" rel="noopener" style="color:var(--blue);word-break:break-all;font-size:10px">${esc(d.link_postingan)}</a>`)}
    ${d.sosmed_gambar?`<tr><td colspan="2" style="padding:8px 4px"><img src="${esc(d.sosmed_gambar)}" alt="" style="max-width:100%;border-radius:4px;object-fit:cover;max-height:240px" onerror="this.style.display='none'"></td></tr>`:''}
    ${d.sosmed_caption?row('Caption',`<span style="font-size:10px;line-height:1.6;white-space:pre-wrap;color:var(--text)">${esc(d.sosmed_caption)}</span>`):''}
  ` : '';
  document.getElementById('detail-body').innerHTML = `
    <table style="width:100%;border-collapse:collapse;font-size:12px">
      ${row('ID', d.id)}
      ${row('Tanggal', d.tanggal_fmt||d.tanggal)}
      ${row('Wilayah', `<span class="badge badge-wilayah">${esc(d.wilayah)}</span>`)}
      ${d.kategori?row('Kategori',`<span class="badge-kategori" style="color:${KATEGORI_COLOR[d.kategori]||'#94a3b8'};border-color:${KATEGORI_COLOR[d.kategori]||'#94a3b8'}40;background:${KATEGORI_COLOR[d.kategori]||'#94a3b8'}15">${esc(d.kategori)}</span>`):''}
      ${row('Leader', d.leader?`<span class="badge badge-leader">${esc(d.leader)}</span>`:'—')}
      ${row('Kontak Leader', d.kontak||'—')}
      ${row('Massa', (d.massa||0).toLocaleString('id-ID')+' orang')}
      ${row('Keterangan', d.keterangan||'—')}
      ${sosmedBlock}
      ${row('Dibuat', fmtDT(d.created_at))}
      ${row('Diperbarui', fmtDT(d.updated_at))}
    </table>`;
  openModal('modal-detail');
}
function row(label,val){return`<tr style="border-bottom:1px solid var(--border)"><td style="padding:8px 4px;color:var(--text3);width:38%;font-size:10px;text-transform:uppercase;letter-spacing:.08em">${label}</td><td style="padding:8px 4px;color:var(--text2)">${val}</td></tr>`;}

/* ── SORT + FILTER ── */
function setSort(col) {
  if (sortCol === col) sortDir = sortDir === 'DESC' ? 'ASC' : 'DESC';
  else { sortCol = col; sortDir = 'DESC'; }
  document.querySelectorAll('.sort-btn').forEach(b => {
    const active = b.dataset.col === sortCol;
    b.classList.toggle('active', active);
    const arr = document.getElementById('arr-'+b.dataset.col);
    if (arr) arr.textContent = active ? (sortDir==='DESC'?'↓':'↑') : '';
  });
  loadAksi(1);
}

function resetFilter() {
  ['ft-wilayah','ft-leader','ft-kategori','ft-start','ft-end','ft-q'].forEach(id => { const el = document.getElementById(id); if(el) el.value=''; });
  filterBelum = false;
  document.getElementById('btn-belum')?.classList.remove('btn-primary');
  document.getElementById('btn-belum')?.classList.add('btn-secondary');
  loadAksi(1);
}

function toggleBelumLengkap() {
  filterBelum = !filterBelum;
  const btn = document.getElementById('btn-belum');
  btn?.classList.toggle('btn-primary', filterBelum);
  btn?.classList.toggle('btn-secondary', !filterBelum);
  loadAksi(1);
}

function debounceSearch() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => loadAksi(1), 350);
}

/* ── SOSMED FETCH ── */
async function fetchSosmed() {
  const link = document.getElementById('f-link-postingan').value.trim();
  if (!link) { toast('Masukkan link postingan terlebih dahulu', 'error'); return; }
  const btn = document.getElementById('btn-fetch-sosmed');
  btn.disabled = true; btn.textContent = '...';
  try {
    const res  = await fetch(BASE + '/sosmed?url=' + encodeURIComponent(link));
    const json = await res.json();
    if (json.status !== 'ok') { toast(json.message||'Gagal mengambil data sosmed', 'error'); return; }
    const preview = document.getElementById('sosmed-preview');
    const img     = document.getElementById('sosmed-prev-img');
    const cap     = document.getElementById('sosmed-prev-caption');
    if (json.gambar) { document.getElementById('f-sosmed-gambar').value = json.gambar; img.src = json.gambar; img.style.display = 'block'; } else { img.style.display = 'none'; }
    if (json.caption) { document.getElementById('f-sosmed-caption').value = json.caption; cap.textContent = json.caption; } else { cap.textContent = ''; }
    preview.style.display = (json.gambar||json.caption) ? 'flex' : 'none';
    if (json.gambar||json.caption) toast('Data berhasil diambil otomatis','success');
    else toast('Tidak ada gambar/caption — isi manual','info');
  } catch(e) { toast('Gagal terhubung ke server','error'); }
  finally { btn.disabled = false; btn.textContent = '↺'; }
}

/* ── PAGINATION ── */
function renderPagination(containerId, total, page, pages, limit) {
  const el = document.getElementById(containerId); if (!el) return;
  const start = (page-1)*limit+1, end = Math.min(page*limit, total);
  el.innerHTML = `<span>Menampilkan ${start}–${end} dari ${total} data</span>
    <div class="page-btns">
      <button class="page-btn" onclick="loadAksi(1)" ${page<=1?'disabled':''}>«</button>
      <button class="page-btn" onclick="loadAksi(${page-1})" ${page<=1?'disabled':''}>‹</button>
      ${Array.from({length:Math.min(5,pages)},(_,i)=>{const p=Math.max(1,Math.min(pages-4,page-2))+i;return`<button class="page-btn ${p===page?'active':''}" onclick="loadAksi(${p})">${p}</button>`;}).join('')}
      <button class="page-btn" onclick="loadAksi(${page+1})" ${page>=pages?'disabled':''}>›</button>
      <button class="page-btn" onclick="loadAksi(${pages})" ${page>=pages?'disabled':''}>»</button>
    </div>`;
}

/* ── MASTER LEADER ── */
async function loadLeaderTable() {
  const r = await api('GET', BASE + '/leader');
  const rows = r?.data || [];
  document.getElementById('tc-leader').textContent = rows.length;
  const tbody = document.getElementById('leader-tbody');
  if (!rows.length) { tbody.innerHTML = `<tr><td colspan="6"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Belum ada leader</div></div></td></tr>`; return; }
  tbody.innerHTML = rows.map(l => {
    const fotoEl = l.foto
      ? `<img src="${esc(l.foto)}" alt="" style="width:30px;height:30px;border-radius:50%;object-fit:cover;border:1px solid var(--border2)" onerror="this.style.display='none'">`
      : `<div style="width:30px;height:30px;border-radius:50%;background:var(--surface3);border:1px solid var(--border2);display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--text3)">◉</div>`;
    return `<tr>
      <td style="padding:8px 10px">${fotoEl}</td>
      <td><div style="color:var(--text);font-weight:500">${esc(l.nama)}</div>${l.jabatan||l.organisasi?`<div style="font-size:9px;color:var(--text3);margin-top:2px">${esc(l.jabatan||'')}${l.jabatan&&l.organisasi?' · ':''}${esc(l.organisasi||'')}</div>`:''}</td>
      <td style="color:var(--text2);font-size:11px">${esc(l.kontak||'—')}</td>
      <td style="text-align:right"><span class="badge badge-wilayah">${l.total_aksi||0}</span></td>
      <td style="text-align:right;color:var(--accent);font-size:11px">${fmtNum(l.total_massa||0)}</td>
      <td><div class="td-actions">
        <button class="btn btn-sm btn-secondary" onclick="showLeaderProfile(${l.id})">&#9432;</button>
        <button class="btn btn-sm btn-success"   onclick="editLeader(${l.id})">✎</button>
        <button class="btn btn-sm btn-danger"    onclick="confirmDelete(${l.id},'leader','${esc(l.nama)}')">✕</button>
      </div></td>
    </tr>`;
  }).join('');
}

async function submitLeader() {
  const id  = document.getElementById('l-edit-id').value;
  const nm  = document.getElementById('l-nama').value.trim();
  const knt = document.getElementById('l-kontak').value.trim();
  const foto = document.getElementById('l-foto').value.trim();
  const jbt  = document.getElementById('l-jabatan').value.trim();
  const org  = document.getElementById('l-organisasi').value.trim();
  if (!nm) { toast('Nama leader wajib diisi','error'); return; }
  const body = { nama:nm, kontak:knt, foto:foto||null, jabatan:jbt||null, organisasi:org||null };
  if (id) {
    await api('PUT', BASE + '/leader/' + id, body);
    toast('Leader diperbarui','success'); cancelLeader();
  } else {
    await api('POST', BASE + '/leader', body);
    toast('Leader baru tersimpan','success');
    ['l-nama','l-kontak','l-foto','l-jabatan','l-organisasi'].forEach(x => document.getElementById(x).value = '');
    document.getElementById('l-foto-preview').style.display = 'none';
  }
  loadLeaderTable(); loadMasterLeader();
}

async function editLeader(id) {
  const r = await api('GET', BASE + '/leader');
  const l = (r?.data||[]).find(x => x.id == id); if (!l) return;
  document.getElementById('l-edit-id').value    = l.id;
  document.getElementById('l-nama').value       = l.nama;
  document.getElementById('l-kontak').value     = l.kontak || '';
  document.getElementById('l-foto').value       = l.foto || '';
  document.getElementById('l-jabatan').value    = l.jabatan || '';
  document.getElementById('l-organisasi').value = l.organisasi || '';
  updateFotoPreview(l.foto || '');
  document.getElementById('lform-label').textContent = '✎ Edit Leader #' + l.id;
  document.getElementById('btn-cancel-leader').style.display = '';
}

function cancelLeader() {
  ['l-edit-id','l-nama','l-kontak','l-foto','l-jabatan','l-organisasi'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('l-foto-preview').style.display = 'none';
  document.getElementById('lform-label').textContent = 'Tambah Leader';
  document.getElementById('btn-cancel-leader').style.display = 'none';
}

function updateFotoPreview(url) {
  const prev = document.getElementById('l-foto-preview');
  const img  = document.getElementById('l-foto-img');
  if (url.trim()) { img.src = url.trim(); img.style.display = 'block'; prev.style.display = 'block'; }
  else { prev.style.display = 'none'; }
}

/* ── LEADER PROFILE ── */
async function showLeaderProfile(id) {
  document.getElementById('lp-title').textContent = 'Memuat profil...';
  document.getElementById('lp-body').innerHTML = '<div style="text-align:center;padding:40px;color:var(--text3)">◌ Memuat...</div>';
  openModal('modal-leader-profile');
  const r = await api('GET', BASE + '/leader/profile/' + id);
  if (!r) return;
  const l = r.leader||{}, s = r.stats||{}, bln = r.per_bulan||[], rw = r.riwayat||[];
  document.getElementById('lp-title').textContent = l.nama || 'Profil Leader';
  const fotoHtml = l.foto ? `<img src="${esc(l.foto)}" alt="" style="width:100%;height:100%;object-fit:cover" onerror="this.parentElement.textContent='◉'">` : '◉';
  const KCAT = {'Buruh':'#e85d2f','Mahasiswa':'#60a5fa','Petani':'#34d399','Nelayan':'#3b82f6','Lingkungan':'#4ade80','Politik':'#f87171','Agama':'#fbbf24','Konsumen':'#a78bfa','Lainnya':'#94a3b8'};
  const riwayatRows = rw.map(a => `<tr style="border-bottom:1px solid var(--border)">
    <td style="padding:6px 8px;color:var(--text3);font-size:10px;white-space:nowrap">${a.tanggal_fmt}</td>
    <td style="padding:6px 8px;color:var(--text);font-size:11px">${esc(a.nama_aksi)}</td>
    <td style="padding:6px 8px"><span class="badge badge-wilayah" style="font-size:9px">${esc(a.wilayah)}</span></td>
    <td style="padding:6px 8px">${a.kategori?`<span style="font-size:9px;color:${KCAT[a.kategori]||'#94a3b8'}">${esc(a.kategori)}</span>`:'—'}</td>
    <td style="padding:6px 8px;text-align:right;color:var(--accent);font-size:11px">${(a.massa||0).toLocaleString('id-ID')}</td>
  </tr>`).join('');
  document.getElementById('lp-body').innerHTML = `
    <div class="leader-profile-grid">
      <div class="leader-foto" style="display:flex;align-items:center;justify-content:center">${fotoHtml}</div>
      <div>
        <div style="font-family:var(--sans);font-size:18px;font-weight:700;color:var(--text);margin-bottom:4px">${esc(l.nama)}</div>
        ${l.jabatan?`<div style="font-size:11px;color:var(--accent2);margin-bottom:2px">${esc(l.jabatan)}</div>`:''}
        ${l.organisasi?`<div style="font-size:11px;color:var(--text2);margin-bottom:6px">${esc(l.organisasi)}</div>`:''}
        ${l.kontak?`<div style="font-size:10px;color:var(--text3);margin-bottom:10px">📞 ${esc(l.kontak)}</div>`:''}
        <div class="leader-stats-grid">
          <div class="leader-stat"><div class="leader-stat-val" style="color:var(--accent)">${(s.total_aksi||0).toLocaleString('id-ID')}</div><div class="leader-stat-lbl">Total Aksi</div></div>
          <div class="leader-stat"><div class="leader-stat-val" style="color:var(--green)">${fmtNum(s.total_massa||0)}</div><div class="leader-stat-lbl">Total Massa</div></div>
          <div class="leader-stat"><div class="leader-stat-val" style="font-size:12px;color:var(--blue)">${esc(s.wilayah_utama||'—')}</div><div class="leader-stat-lbl">Wilayah Utama</div></div>
          <div class="leader-stat"><div class="leader-stat-val" style="font-size:12px;color:var(--yellow)">${esc(s.kategori_utama||'—')}</div><div class="leader-stat-lbl">Kategori Utama</div></div>
        </div>
      </div>
    </div>
    ${bln.length?`<div style="margin-bottom:16px"><div style="font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:var(--text3);margin-bottom:8px">Tren Massa (12 Bulan Terakhir)</div><canvas id="lp-chart" height="60"></canvas></div>`:''}
    <div style="font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:var(--text3);margin-bottom:8px">Riwayat Aksi Terbaru</div>
    ${riwayatRows?`<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;font-size:11px"><thead><tr style="background:var(--surface3)"><th style="padding:6px 8px;text-align:left;font-size:9px;color:var(--text3)">Tanggal</th><th style="padding:6px 8px;text-align:left;font-size:9px;color:var(--text3)">Aksi</th><th style="padding:6px 8px;text-align:left;font-size:9px;color:var(--text3)">Wilayah</th><th style="padding:6px 8px;text-align:left;font-size:9px;color:var(--text3)">Kategori</th><th style="padding:6px 8px;text-align:right;font-size:9px;color:var(--text3)">Massa</th></tr></thead><tbody>${riwayatRows}</tbody></table></div>`:'<div style="color:var(--text3);text-align:center;padding:20px;font-size:11px">Belum ada riwayat aksi</div>'}
    <div class="modal-footer" style="margin-top:16px">
      <button class="btn btn-secondary" onclick="closeModal('modal-leader-profile')">Tutup</button>
      <button class="btn btn-success" onclick="closeModal('modal-leader-profile');editLeader(${l.id})">✎ Edit Profil</button>
    </div>`;
  if (bln.length) {
    setTimeout(() => {
      const cv = document.getElementById('lp-chart'); if (!cv) return;
      const isLight = document.body.classList.contains('light-mode');
      new Chart(cv, { type:'bar', data:{ labels:bln.map(b=>b.bulan), datasets:[
        {type:'bar',label:'Aksi',data:bln.map(b=>parseInt(b.count)||0),backgroundColor:'rgba(232,93,47,0.7)',yAxisID:'y'},
        {type:'line',label:'Massa',data:bln.map(b=>parseInt(b.massa)||0),borderColor:'#60a5fa',backgroundColor:'rgba(96,165,250,0.1)',fill:true,tension:0.4,pointRadius:3,yAxisID:'y1'},
      ]}, options:{responsive:true,interaction:{mode:'index',intersect:false},plugins:{legend:{labels:{boxWidth:10,font:{size:10}}}},scales:{x:{ticks:{font:{size:9}},grid:{color:isLight?'rgba(0,0,0,0.06)':'rgba(255,255,255,0.05)'}},y:{position:'left',ticks:{stepSize:1,font:{size:9}},grid:{color:isLight?'rgba(0,0,0,0.06)':'rgba(255,255,255,0.05)'}},y1:{position:'right',grid:{drawOnChartArea:false},ticks:{font:{size:9}}}}}});
    }, 50);
  }
}

/* ── ALERTS ── */
async function loadAlerts() {
  const days   = document.getElementById('cfg-days')?.value   || 7;
  const warn   = document.getElementById('cfg-warn')?.value   || 3;
  const kritis = document.getElementById('cfg-kritis')?.value || 5;
  const r = await api('GET', ALERT_URL + `?days=${days}&warn=${warn}&kritis=${kritis}`);
  if (!r) return;
  const alerts = r.alerts || [];
  const badge  = document.getElementById('alert-badge');
  const bell   = document.getElementById('btn-alert');
  badge.textContent = r.kritis_count || alerts.length;
  badge.className   = `alert-count-badge ${r.kritis_count>0?'kritis':(r.warn_count>0?'warn':'none')}`;
  bell.className    = `alert-bell ${r.kritis_count>0?'has-kritis':(r.warn_count>0?'has-warn':'')}`;
  const list = document.getElementById('alert-list');
  if (!alerts.length) { list.innerHTML = `<div class="alert-empty">✓ Tidak ada wilayah yang melebihi batas<br><span style="font-size:9px;color:var(--text3)">${days} hari terakhir · min ${warn} aksi</span></div>`; return; }
  list.innerHTML = alerts.map(a => `<div class="alert-item" onclick="filterByAlertWilayah(${a.wilayah_id})">
    <div><span class="alert-level-badge ${a.level}">${a.level}</span></div>
    <div class="alert-wilayah-name">${esc(a.wilayah)}</div>
    <div class="alert-meta"><span>⚡ ${a.count} aksi</span><span>👥 ${(a.massa_total||0).toLocaleString('id-ID')} massa</span><span>📅 ${a.tanggal_terbaru?new Date(a.tanggal_terbaru).toLocaleDateString('id-ID',{day:'2-digit',month:'short'}):'—'}</span></div>
    ${a.aksi_terbaru?`<div style="font-size:10px;color:var(--text3);margin-top:3px;font-style:italic">"${esc(a.aksi_terbaru)}"</div>`:''}
  </div>`).join('');
}

function toggleAlertPanel() { document.getElementById('alert-panel').classList.toggle('open'); }

function filterByAlertWilayah(wilayahId) {
  document.getElementById('alert-panel').classList.remove('open');
  switchTab('aksi');
  document.getElementById('ft-wilayah').value = wilayahId;
  loadAksi(1);
}

/* ── MASTER WILAYAH ── */
async function loadWilayahTable() {
  const r = await api('GET', BASE + '/wilayah');
  const rows = r?.data || [];
  document.getElementById('tc-wilayah').textContent = rows.length;
  const tbody = document.getElementById('wilayah-tbody');
  if (!rows.length) { tbody.innerHTML = `<tr><td colspan="6"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Belum ada wilayah</div></div></td></tr>`; return; }
  tbody.innerHTML = rows.map(w => `<tr>
    <td class="td-id">${w.id}</td>
    <td style="color:var(--text)">${esc(w.nama)}</td>
    <td style="color:var(--text2);font-size:10px">${parseFloat(w.lat).toFixed(4)}</td>
    <td style="color:var(--text2);font-size:10px">${parseFloat(w.lng).toFixed(4)}</td>
    <td style="text-align:right"><span class="badge badge-wilayah">${w.radius} km</span></td>
    <td><div class="td-actions">
      <button class="btn btn-sm btn-success" onclick="editWilayah(${w.id},'${esc(w.nama)}',${w.lat},${w.lng},${w.radius})">✎</button>
      <button class="btn btn-sm btn-danger"  onclick="confirmDelete(${w.id},'wilayah','${esc(w.nama)}')">✕</button>
    </div></td>
  </tr>`).join('');
}

async function submitWilayah() {
  const id  = document.getElementById('w-edit-id').value;
  const nm  = document.getElementById('w-nama').value.trim();
  const lat = document.getElementById('w-lat').value;
  const lng = document.getElementById('w-lng').value;
  const r   = document.getElementById('w-radius').value;
  if (!nm||!lat||!lng) { toast('Nama, Lat, Lng wajib diisi','error'); return; }
  if (id) {
    await api('PUT', BASE + '/wilayah/' + id, {nama:nm,lat:+lat,lng:+lng,radius:+r||20});
    toast('Wilayah diperbarui','success'); cancelWilayah();
  } else {
    await api('POST', BASE + '/wilayah', {nama:nm,lat:+lat,lng:+lng,radius:+r||20});
    toast('Wilayah tersimpan','success');
    ['w-nama','w-lat','w-lng'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('w-radius').value='20';
  }
  loadWilayahTable(); loadMasterWilayah();
}

function editWilayah(id,nama,lat,lng,radius) {
  document.getElementById('w-edit-id').value = id;
  document.getElementById('w-nama').value    = nama;
  document.getElementById('w-lat').value     = lat;
  document.getElementById('w-lng').value     = lng;
  document.getElementById('w-radius').value  = radius;
  document.getElementById('wform-label').textContent = '✎ Edit Wilayah #' + id;
  document.getElementById('btn-cancel-wilayah').style.display = '';
}

function cancelWilayah() {
  ['w-edit-id','w-nama','w-lat','w-lng'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('w-radius').value='20';
  document.getElementById('wform-label').textContent='Tambah Wilayah';
  document.getElementById('btn-cancel-wilayah').style.display='none';
}

/* ── DELETE ── */
let pendingDelete = null;
function confirmDelete(id, type, label) {
  document.getElementById('confirm-msg').innerHTML = `<b style="color:var(--text)">${esc(label)}</b> akan dihapus permanen.<br>Tindakan ini tidak dapat dibatalkan.`;
  pendingDelete = {id, type};
  document.getElementById('confirm-overlay').classList.add('open');
}
function closeConfirm() { document.getElementById('confirm-overlay').classList.remove('open'); pendingDelete = null; }
document.getElementById('confirm-ok').addEventListener('click', async () => {
  if (!pendingDelete) return;
  const {id, type} = pendingDelete;
  closeConfirm();
  if (type === 'aksi') {
    await api('DELETE', BASE + '/aksi/' + id);
    toast('Aksi dihapus','success'); loadAksi();
  } else if (type === 'leader') {
    const r = await api('DELETE', BASE + '/leader/' + id);
    if (r?.status==='error') { toast(r.message,'error'); return; }
    toast('Leader dihapus','success'); loadLeaderTable(); loadMasterLeader();
  } else if (type === 'wilayah') {
    const r = await api('DELETE', BASE + '/wilayah/' + id);
    if (r?.status==='error') { toast(r.message,'error'); return; }
    toast('Wilayah dihapus','success'); loadWilayahTable(); loadMasterWilayah();
  } else if (type === 'user') {
    const r = await api('DELETE', BASE + '/users/' + id);
    if (r?.status==='error') { toast(r.message,'error'); return; }
    toast('User dihapus','success'); loadUserTable();
  }
});

/* ── USERS ── */
async function loadUserTable() {
  const r = await api('GET', BASE + '/users');
  const rows = r?.data || [];
  document.getElementById('tc-users').textContent = rows.length;
  const tbody = document.getElementById('user-tbody');
  if (!rows.length) { tbody.innerHTML = `<tr><td colspan="6"><div class="empty"><div class="empty-icon">◌</div><div class="empty-msg">Belum ada user</div></div></td></tr>`; return; }
  tbody.innerHTML = rows.map(u => `<tr>
    <td class="td-id">${u.id}</td>
    <td style="color:var(--text);font-weight:500">${esc(u.name)}</td>
    <td style="color:var(--text2);font-size:11px">${esc(u.email)}</td>
    <td><span class="badge ${u.role==='admin'?'badge-wilayah':'badge-leader'}">${u.role}</span></td>
    <td style="color:var(--text3);font-size:10px">${fmtDT(u.created_at)}</td>
    <td><div class="td-actions">
      <button class="btn btn-sm btn-success" onclick="editUser(${u.id})">✎</button>
      <button class="btn btn-sm btn-danger"  onclick="confirmDelete(${u.id},'user','${esc(u.name)}')">✕</button>
    </div></td>
  </tr>`).join('');
}

async function submitUser() {
  const id   = document.getElementById('u-edit-id').value;
  const name = document.getElementById('u-name').value.trim();
  const email= document.getElementById('u-email').value.trim();
  const role = document.getElementById('u-role').value;
  const pass = document.getElementById('u-password').value;
  if (!name||!email) { toast('Nama dan Email wajib diisi','error'); return; }
  if (!id && !pass) { toast('Password wajib diisi untuk user baru','error'); return; }
  const body = { name, email, role };
  if (pass) body.password = pass;
  if (id) {
    await api('PUT', BASE + '/users/' + id, body);
    toast('User diperbarui','success'); cancelUser();
  } else {
    await api('POST', BASE + '/users', body);
    toast('User baru tersimpan','success');
    ['u-name','u-email','u-password'].forEach(x=>document.getElementById(x).value='');
    document.getElementById('u-role').value='user';
  }
  loadUserTable();
}

async function editUser(id) {
  const r = await api('GET', BASE + '/users');
  const u = (r?.data||[]).find(x=>x.id==id); if (!u) return;
  document.getElementById('u-edit-id').value = u.id;
  document.getElementById('u-name').value    = u.name;
  document.getElementById('u-email').value   = u.email;
  document.getElementById('u-role').value    = u.role;
  document.getElementById('u-password').value = '';
  document.getElementById('u-pass-hint').textContent = ' — kosongkan jika tidak diubah';
  document.getElementById('uform-label').textContent = '✎ Edit User #' + u.id;
  document.getElementById('btn-cancel-user').style.display = '';
}

function cancelUser() {
  ['u-edit-id','u-name','u-email','u-password'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('u-role').value='user';
  document.getElementById('u-pass-hint').textContent = ' — wajib saat buat baru';
  document.getElementById('uform-label').textContent='Tambah User';
  document.getElementById('btn-cancel-user').style.display='none';
}

/* ── GRAFIK ── */
async function loadStats() {
  const r = await api('GET', BASE + '/stats');
  if (!r) return;
  const kl = r.kelengkapan || {};
  const tot = parseInt(kl.total)||0;
  document.getElementById('g-total').textContent   = tot.toLocaleString('id-ID');
  document.getElementById('g-massa').textContent   = fmtNum(parseInt(kl.massa)||0);
  document.getElementById('g-lengkap').textContent = (parseInt(kl.lengkap)||0).toLocaleString('id-ID');
  document.getElementById('g-belum').textContent   = (parseInt(kl.belum)||0).toLocaleString('id-ID');
  const pct = tot > 0 ? Math.round((parseInt(kl.lengkap)||0)/tot*100) : 0;
  document.getElementById('kl-pct').textContent     = pct + '%';
  document.getElementById('kl-bar').style.width     = pct + '%';
  document.getElementById('kl-lengkap').textContent = (parseInt(kl.lengkap)||0).toLocaleString('id-ID');
  document.getElementById('kl-belum').textContent   = (parseInt(kl.belum)||0).toLocaleString('id-ID');
  document.getElementById('kl-total').textContent   = tot.toLocaleString('id-ID');
  const bpw = r.belum_per_wilayah || [];
  const maxBelum = bpw[0] ? parseInt(bpw[0].belum) : 1;
  const klTbl = document.getElementById('kl-wilayah-tbl').querySelector('tbody');
  klTbl.innerHTML = bpw.length
    ? bpw.map(w=>`<tr><td style="color:var(--text)">${esc(w.wilayah)}</td><td class="kl-bar-wrap"><div class="kl-bar"><div class="kl-bar-fill" style="width:${Math.round(parseInt(w.belum)/maxBelum*100)}%"></div></div></td><td style="text-align:right;color:var(--yellow);font-weight:500">${w.belum} aksi</td></tr>`).join('')
    : '<tr><td colspan="3" style="text-align:center;color:var(--green)">✓ Semua aksi sudah terdokumentasi</td></tr>';
  requestAnimationFrame(() => renderCharts(r));
}

function renderCharts(r) {
  const isLight   = document.body.classList.contains('light-mode');
  const gridColor = isLight ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.06)';
  const textColor = isLight ? '#334155' : '#7c8499';
  Chart.defaults.color = textColor;
  const bulan  = (r.per_bulan||[]).map(b=>b.bulan);
  const counts = (r.per_bulan||[]).map(b=>parseInt(b.count)||0);
  const massas = (r.per_bulan||[]).map(b=>parseInt(b.massa)||0);
  if (chartTren) chartTren.destroy();
  chartTren = new Chart(document.getElementById('chart-tren'), { data:{ labels:bulan, datasets:[
    {type:'bar',label:'Jumlah Aksi',data:counts,backgroundColor:'rgba(232,93,47,0.75)',borderColor:'#e85d2f',borderWidth:1,yAxisID:'y'},
    {type:'line',label:'Total Massa',data:massas,borderColor:'#60a5fa',backgroundColor:'rgba(96,165,250,0.1)',pointBackgroundColor:'#60a5fa',pointRadius:4,yAxisID:'y1',tension:0.4,fill:true},
  ]}, options:{responsive:true,interaction:{mode:'index',intersect:false},plugins:{legend:{labels:{boxWidth:12,font:{size:11}}}},scales:{x:{grid:{color:gridColor},ticks:{font:{size:10}}},y:{position:'left',grid:{color:gridColor},ticks:{stepSize:1,font:{size:10}},title:{display:true,text:'Aksi',font:{size:10}}},y1:{position:'right',grid:{drawOnChartArea:false},ticks:{font:{size:10}},title:{display:true,text:'Massa',font:{size:10}}}}}});
  const katData = r.per_kategori||[];
  const katLabels = katData.map(k=>k.kategori);
  const katCounts = katData.map(k=>parseInt(k.count)||0);
  const katColors = katLabels.map(k=>KATEGORI_COLOR[k]||'#94a3b8');
  if (chartKategori) chartKategori.destroy();
  chartKategori = new Chart(document.getElementById('chart-kategori'), {type:'doughnut',data:{labels:katLabels,datasets:[{data:katCounts,backgroundColor:katColors,borderColor:isLight?'#fff':'#111520',borderWidth:2}]},options:{responsive:true,cutout:'60%',plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:10},padding:10}},tooltip:{callbacks:{label:ctx=>` ${ctx.label}: ${ctx.parsed} aksi`}}}}});
  const wData   = (r.per_wilayah||[]).slice(0,10);
  const wLabels = wData.map(w=>w.wilayah.replace(/Kab\. |Kota /g,''));
  const wCounts = wData.map(w=>parseInt(w.count)||0);
  const wColors = wCounts.map((c)=>{const max=wCounts[0]||1,ratio=c/max;return`rgba(232,93,47,${0.35+ratio*0.65})`;});
  if (chartWilayah) chartWilayah.destroy();
  chartWilayah = new Chart(document.getElementById('chart-wilayah'), {type:'bar',data:{labels:wLabels,datasets:[{label:'Aksi',data:wCounts,backgroundColor:wColors,borderRadius:4}]},options:{indexAxis:'y',responsive:true,plugins:{legend:{display:false}},scales:{x:{grid:{color:gridColor},ticks:{stepSize:1,font:{size:10}}},y:{grid:{display:false},ticks:{font:{size:10}}}}}});
}

/* ── UTILS ── */
async function api(method, url, body) {
  try {
    const opts = { method, headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN } };
    if (body) opts.body = JSON.stringify(body);
    const res  = await fetch(url, opts);
    const json = await res.json();
    if (json.status === 'error') { toast(json.message, 'error'); return null; }
    return json;
  } catch(e) { toast('Koneksi ke server gagal','error'); console.error(e); return null; }
}

function toast(msg, type='info') {
  const icons = {success:'✓',error:'✕',info:'ℹ'};
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<span class="toast-icon">${icons[type]||'•'}</span><span>${esc(msg)}</span>`;
  document.getElementById('toast-stack').appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function showThumb(imgUrl, akun, caption) {
  document.getElementById('lb-img').src             = imgUrl;
  document.getElementById('lb-img').style.display   = 'block';
  document.getElementById('lb-akun').textContent    = akun ? '@'+akun.replace(/^@/,'') : '';
  document.getElementById('lb-caption').textContent = caption || '';
  document.getElementById('lightbox').classList.add('open');
}
function closeLightbox() { document.getElementById('lightbox').classList.remove('open'); }

function toggleTheme() {
  const isLight = document.body.classList.toggle('light-mode');
  document.getElementById('btn-theme').textContent = isLight ? '🌙 Dark' : '☀ Light';
}

function esc(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function fmtNum(n){ if(n>=1e6) return (n/1e6).toFixed(1)+'Jt'; if(n>=1e3) return (n/1e3).toFixed(1)+'Rb'; return n.toLocaleString('id-ID'); }
function fmtDT(s){ if(!s) return '—'; const d=new Date(s); return d.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})+' '+d.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}); }

document.addEventListener('keydown', e => { if(e.key==='Escape'){ closeLightbox(); document.getElementById('alert-panel').classList.remove('open'); } });
document.addEventListener('click', e => {
  const panel = document.getElementById('alert-panel');
  const bell  = document.getElementById('btn-alert');
  if (panel.classList.contains('open') && !panel.contains(e.target) && !bell.contains(e.target)) panel.classList.remove('open');
});
document.getElementById('modal-detail').addEventListener('click', e => { if(e.target===e.currentTarget) closeModal('modal-detail'); });
document.getElementById('confirm-overlay').addEventListener('click', e => { if(e.target===e.currentTarget) closeConfirm(); });
</script>
@endsection
