@extends('layouts.sigmap')

@section('title', 'SIGMAP — Login')

@section('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;700&family=Syne:wght@400;600;700;800&display=swap">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --bg:#080a0d;--bg2:#0d1017;--surface:#111520;--surface2:#181d2a;--surface3:#1e2435;
  --border:rgba(255,255,255,0.06);--border2:rgba(255,255,255,0.11);--border3:rgba(255,255,255,0.18);
  --accent:#e85d2f;--accent2:#ff7847;--accent3:rgba(232,93,47,0.15);
  --text:#dde1ea;--text2:#7c8499;--text3:#3f4556;
  --green:#34d399;--red:#f87171;
  --mono:'JetBrains Mono',monospace;--sans:'Syne',sans-serif;--radius:6px;
}
body{font-family:var(--mono);background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;overflow:hidden;}
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:0;background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.04) 2px,rgba(0,0,0,0.04) 4px);}
body::after{content:'';position:fixed;inset:0;pointer-events:none;z-index:0;background:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(232,93,47,0.08) 0%,transparent 70%);}
.login-wrap{position:relative;z-index:1;width:100%;max-width:380px;padding:24px 16px;}
.login-logo{display:flex;align-items:center;gap:12px;justify-content:center;margin-bottom:32px;}
.login-hex{width:36px;height:36px;background:var(--accent);clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);}
.login-brand{font-family:var(--sans);font-size:20px;font-weight:800;letter-spacing:.15em;text-transform:uppercase;}
.login-sub{font-size:10px;color:var(--text3);letter-spacing:.1em;text-transform:uppercase;text-align:center;margin-bottom:28px;}
.card{background:var(--surface);border:1px solid var(--border2);border-radius:var(--radius);padding:28px;}
.form-group{display:flex;flex-direction:column;gap:6px;margin-bottom:16px;}
label{font-size:10px;font-weight:500;letter-spacing:.1em;text-transform:uppercase;color:var(--text2);}
input{background:var(--bg2);border:1px solid var(--border2);border-radius:var(--radius);color:var(--text);font-family:var(--mono);font-size:13px;padding:10px 14px;outline:none;transition:border-color .15s,background .15s;width:100%;}
input:focus{border-color:var(--accent);background:var(--surface3);}
input::placeholder{color:var(--text3);}
.error-msg{font-size:10px;color:var(--red);margin-top:4px;}
.session-msg{font-size:11px;color:var(--green);background:rgba(52,211,153,0.08);border:1px solid rgba(52,211,153,0.2);border-radius:var(--radius);padding:10px 14px;margin-bottom:16px;}
.remember-row{display:flex;align-items:center;gap:8px;margin-bottom:20px;}
.remember-row input[type=checkbox]{width:auto;accent-color:var(--accent);cursor:pointer;}
.remember-row span{font-size:11px;color:var(--text2);}
.btn-login{width:100%;background:var(--accent);color:#fff;border:none;border-radius:var(--radius);font-family:var(--mono);font-size:12px;font-weight:500;letter-spacing:.08em;padding:11px;cursor:pointer;transition:background .15s;}
.btn-login:hover{background:var(--accent2);}
.login-footer{margin-top:20px;text-align:center;font-size:10px;color:var(--text3);letter-spacing:.06em;}
</style>
@endsection

@section('content')
<div class="login-wrap">
  <div class="login-logo">
    <div class="login-hex"></div>
    <span class="login-brand">SIGMAP</span>
  </div>
  <div class="login-sub">Sistem Informasi Gerakan Massa &amp; Aksi Publik</div>

  @if (session('status'))
    <div class="session-msg">{{ session('status') }}</div>
  @endif

  <div class="card">
    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="form-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@sigmap.id">
        @error('email')<div class="error-msg">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        @error('password')<div class="error-msg">{{ $message }}</div>@enderror
      </div>

      <div class="remember-row">
        <input id="remember_me" type="checkbox" name="remember">
        <span>Ingat saya</span>
      </div>

      <button type="submit" class="btn-login">&#8594; Masuk</button>
    </form>
  </div>

  <div class="login-footer">SIGMAP &copy; {{ date('Y') }} — Akses terbatas</div>
</div>
@endsection
