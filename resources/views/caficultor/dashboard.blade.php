@extends('layouts.app')

@section('title', 'Dashboard Caficultor')

@section('content')
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
  --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
  --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
  --bg:#faf6f0;--surface:#fff;--border:#ede8e0;--border2:#e0d6cc;
  --txt:#2d1b0e;--muted:#7c5a3c;--hint:#b8967a;
}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--txt)}

/* ── NAV ── */
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 0 rgba(255,255,255,0.05),0 2px 14px rgba(0,0,0,0.35)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase;font-weight:500}
.nav-links{display:flex;gap:2px}
.nav-link{display:flex;align-items:center;gap:7px;padding:8px 14px;border-radius:9px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;font-weight:500}
.nav-link:hover{background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.9)}
.nav-link.active{background:rgba(245,158,11,0.15);color:var(--c300)}
.nav-link i{font-size:14px}
.nav-right{display:flex;align-items:center;gap:10px}
.nav-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;border:2px solid rgba(245,158,11,0.2)}
.nav-username{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500}
.nav-cta{display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;background:linear-gradient(135deg,var(--c600),var(--c500));color:#fff;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s;border:1px solid rgba(255,255,255,0.1)}
.nav-cta:hover{background:linear-gradient(135deg,var(--c700),var(--c600));transform:translateY(-1px)}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.55);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit;font-weight:500}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.3)}

/* ── MOBILE NAV ── */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--c950);border-top:1px solid rgba(255,255,255,0.08);padding:8px 0 max(8px,env(safe-area-inset-bottom));z-index:200}
.mobile-nav-inner{display:flex;justify-content:space-around}
.mobile-link{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,0.45);font-size:10.5px;text-decoration:none;padding:4px 10px;border-radius:8px;transition:color 0.15s;font-weight:500}
.mobile-link i{font-size:19px}
.mobile-link.active{color:var(--c300)}

/* ── BANNER ── */
.banner{background:linear-gradient(135deg,var(--c950) 0%,var(--c800) 40%,var(--c700) 80%,var(--c600) 100%);padding:26px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,0.05)}
.banner::before{content:'';position:absolute;width:380px;height:380px;border-radius:50%;background:rgba(255,255,255,0.04);top:-200px;right:-60px;pointer-events:none}
.banner::after{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.03);bottom:-100px;left:120px;pointer-events:none}
.banner-left{position:relative;z-index:1}
.banner-greeting{font-size:20px;font-weight:800;color:#fff;margin-bottom:4px;letter-spacing:-0.3px}
.banner-greeting span{color:var(--c200)}
.banner-sub{font-size:13px;color:rgba(255,255,255,0.5)}
.banner-btn{position:relative;z-index:1;display:flex;align-items:center;gap:9px;padding:11px 22px;border-radius:12px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.22);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.2s;flex-shrink:0;backdrop-filter:blur(6px)}
.banner-btn i{font-size:14px}
.banner-btn:hover{background:rgba(255,255,255,0.2);border-color:rgba(255,255,255,0.35);transform:translateY(-1px)}

/* ── MAIN ── */
.main{padding:24px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:22px;display:flex;align-items:center;gap:9px}

/* ── STATS ── */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:26px}
.stat{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px;display:flex;flex-direction:column;gap:14px;transition:box-shadow 0.2s,transform 0.2s;position:relative;overflow:hidden}
.stat:hover{box-shadow:0 8px 32px rgba(45,27,14,0.12);transform:translateY(-2px)}
.stat::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:16px 16px 0 0}
.stat:nth-child(1)::before{background:linear-gradient(90deg,var(--c700),var(--c400))}
.stat:nth-child(2)::before{background:linear-gradient(90deg,var(--c800),var(--c500))}
.stat:nth-child(3)::before{background:linear-gradient(90deg,var(--c600),var(--c300))}
.stat:nth-child(4)::before{background:linear-gradient(90deg,var(--c900),var(--c600))}
.stat-top{display:flex;align-items:flex-start;justify-content:space-between}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:20px}
.si-1{background:#faeeda;color:var(--c600)}
.si-2{background:#f5e8d8;color:var(--c700)}
.si-3{background:#fef3c7;color:var(--c500)}
.si-4{background:#f0e0cc;color:var(--c800)}
.stat-num{font-size:30px;font-weight:800;color:var(--txt);line-height:1;letter-spacing:-0.8px}
.stat-label{font-size:12px;color:var(--muted);margin-top:3px;font-weight:600}

/* ── SECTION HEADER ── */
.section-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
.section-title{font-size:16px;font-weight:800;color:var(--txt);display:flex;align-items:center;gap:10px;letter-spacing:-0.2px}
.section-title i{font-size:17px;color:var(--c500)}
.section-link{display:flex;align-items:center;gap:5px;font-size:12.5px;color:var(--c500);text-decoration:none;font-weight:700;padding:6px 14px;border-radius:8px;border:1px solid var(--border);transition:all 0.15s;background:var(--surface)}
.section-link:hover{background:var(--c50);border-color:var(--c200);color:var(--c700)}
.section-link i{font-size:11px}

/* ── LOTES GRID ── */
.lotes-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:26px}
.lote-card{background:var(--surface);border:1px solid var(--border);border-radius:18px;overflow:hidden;transition:all 0.22s;display:flex;flex-direction:column}
.lote-card:hover{box-shadow:0 12px 40px rgba(45,27,14,0.14);transform:translateY(-4px);border-color:var(--c200)}

/* Imagen del lote */
.lote-img{height:160px;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--c800) 0%,var(--c700) 50%,var(--c500) 100%);flex-shrink:0}
.lote-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;transition:transform 0.35s}
.lote-card:hover .lote-img img{transform:scale(1.06)}
.lote-img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px}
.lote-img-ph i{font-size:44px;color:rgba(255,255,255,0.12)}
.lote-img-ph span{font-size:10px;color:rgba(255,255,255,0.25);font-weight:600;letter-spacing:1px;text-transform:uppercase}

/* Badges sobre la imagen */
.badge-estado{position:absolute;top:11px;right:11px;font-size:10px;font-weight:700;padding:4px 11px;border-radius:20px;backdrop-filter:blur(6px);letter-spacing:0.3px}
.est-disponible{background:rgba(30,14,5,0.75);color:#fde68a;border:1px solid rgba(253,230,138,0.3)}
.est-vendido{background:rgba(30,14,5,0.75);color:#fca5a5;border:1px solid rgba(252,165,165,0.3)}
.est-reservado{background:rgba(30,14,5,0.75);color:#fed7aa;border:1px solid rgba(254,215,170,0.3)}
.est-en_proceso{background:rgba(30,14,5,0.75);color:#bae6fd;border:1px solid rgba(186,230,253,0.3)}
.badge-organico{position:absolute;top:11px;left:11px;background:rgba(30,14,5,0.75);color:#fde68a;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;display:flex;align-items:center;gap:4px;backdrop-filter:blur(6px);border:1px solid rgba(253,230,138,0.25)}

/* Degradado inferior de la imagen */
.lote-img::after{content:'';position:absolute;bottom:0;left:0;right:0;height:50px;background:linear-gradient(to top,rgba(30,14,5,0.5),transparent);pointer-events:none}

/* Cuerpo de la tarjeta */
.lote-body{padding:16px;display:flex;flex-direction:column;flex:1}
.lote-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px}
.lote-code{font-size:10px;color:var(--hint);text-transform:uppercase;letter-spacing:1px;font-weight:700}
.lote-score{font-size:11px;color:var(--c400);display:flex;align-items:center;gap:3px;font-weight:700}
.lote-variedad{font-size:15px;font-weight:800;color:var(--txt);margin-bottom:12px;line-height:1.3;letter-spacing:-0.2px}

.lote-details{display:flex;flex-direction:column;gap:6px;padding:12px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);margin-bottom:12px}
.lote-detail{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted);font-weight:500}
.lote-detail i{font-size:12px;color:var(--c500);width:14px;text-align:center;flex-shrink:0}

/* Precio y acciones */
.lote-price-row{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:14px}
.price-lbl{font-size:10px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px}
.price-val{font-size:22px;font-weight:800;color:var(--c600);line-height:1;letter-spacing:-0.5px}
.price-unit{font-size:10px;color:var(--hint);font-weight:700;margin-left:1px}

.lote-actions{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:auto}
.btn-act{display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 4px;border-radius:10px;font-size:12px;font-weight:700;text-decoration:none;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;letter-spacing:0.1px}
.btn-act i{font-size:12px}
.btn-qr{background:var(--c50);color:var(--c700);border:1.5px solid var(--border2)}
.btn-qr:hover{background:var(--c100);border-color:var(--c300);color:var(--c700)}
.btn-edit{background:#fef9ec;color:var(--c600);border:1.5px solid #fde68a}
.btn-edit:hover{background:#fef3c7;border-color:var(--c300);color:var(--c700)}
.btn-see{background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;border:none;box-shadow:0 2px 8px rgba(107,47,6,0.3)}
.btn-see:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 4px 14px rgba(107,47,6,0.4)}

/* ── EMPTY STATE ── */
.empty{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:56px 20px;text-align:center;margin-bottom:26px}
.empty-icon{width:72px;height:72px;border-radius:50%;background:var(--c50);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 18px}
.empty-icon i{font-size:32px;color:var(--c400)}
.empty-title{font-size:17px;font-weight:800;color:var(--txt);margin-bottom:6px;letter-spacing:-0.2px}
.empty-sub{font-size:13px;color:var(--muted);margin-bottom:22px;line-height:1.6;max-width:300px;margin-left:auto;margin-right:auto}
.btn-empty{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.18s;box-shadow:0 3px 14px rgba(107,47,6,0.3)}
.btn-empty:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 6px 20px rgba(107,47,6,0.4)}

/* ── GUÍA ── */
.guide{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:24px;overflow:hidden;position:relative}
.guide::before{content:'';position:absolute;top:-40px;right:-40px;width:160px;height:160px;border-radius:50%;background:linear-gradient(135deg,var(--c50),var(--c100));opacity:0.6;pointer-events:none}
.guide-title{font-size:16px;font-weight:800;color:var(--txt);display:flex;align-items:center;gap:10px;margin-bottom:22px;position:relative;z-index:1;letter-spacing:-0.2px}
.guide-title i{font-size:17px;color:var(--c400)}
.guide-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;position:relative;z-index:1}
.guide-step{background:var(--bg);border:1px solid var(--border);border-radius:14px;padding:16px;transition:border-color 0.2s,box-shadow 0.2s}
.guide-step:hover{border-color:var(--c300);box-shadow:0 4px 16px rgba(107,47,6,0.08)}
.step-badge{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:800;margin-bottom:12px;flex-shrink:0}
.sb1{background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff}
.sb2{background:linear-gradient(135deg,var(--c800),var(--c600));color:#fff}
.sb3{background:linear-gradient(135deg,var(--c600),var(--c400));color:#fff}
.step-title{font-size:13px;font-weight:800;color:var(--txt);margin-bottom:5px}
.step-desc{font-size:12px;color:var(--muted);line-height:1.65}

/* ── RESPONSIVE ── */
@media(max-width:1100px){
  .stats{grid-template-columns:repeat(2,1fr)}
  .lotes-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:760px){
  .guide-steps{grid-template-columns:1fr 1fr}
}
@media(max-width:640px){
  .nav-links,.nav-username,.nav-cta{display:none}
  .mobile-nav{display:block}
  .main{padding:16px;padding-bottom:80px}
  .banner{padding:20px 16px}
  .stats{grid-template-columns:repeat(2,1fr);gap:10px}
  .stat-num{font-size:24px}
  .lotes-grid{grid-template-columns:1fr}
  .guide-steps{grid-template-columns:1fr}
}
</style>

<div>

{{-- NAV --}}
<nav class="nav">
  <a href="{{ route('caficultor.dashboard') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div>
      <div class="nav-name">CaféTrace</div>
      <div class="nav-sub">Panel caficultor</div>
    </div>
  </a>

  <div class="nav-links">
    <a href="{{ route('caficultor.dashboard') }}" class="nav-link active">
      <i class="fas fa-th-large"></i> Inicio
    </a>
    <a href="{{ route('caficultor.lotes.index') }}" class="nav-link">
      <i class="fas fa-coffee"></i> Mis lotes
    </a>
    <a href="{{ route('caficultor.mis-ventas') }}" class="nav-link" style="position:relative">
      <i class="fas fa-chart-bar"></i> Mis ventas
      @if($ventasPendientes > 0)
        <span style="position:absolute;top:-4px;right:-4px;background:#dc2626;color:#fff;font-size:9px;font-weight:800;width:17px;height:17px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid var(--c950)">{{ $ventasPendientes }}</span>
      @endif
    </a>
  </div>

  <div class="nav-right">
    <a href="{{ route('caficultor.lotes.crear') }}" class="nav-cta">
      <i class="fas fa-plus"></i> Nuevo lote
    </a>
    <div class="nav-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
    <span class="nav-username">{{ auth()->user()->name }}</span>
    <a href="{{ route('perfil') }}" title="Mi perfil" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.6);text-decoration:none;font-size:13px;flex-shrink:0;" onmouseover="this.style.background='rgba(255,255,255,0.08)';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='rgba(255,255,255,0.6)'"><i class="fas fa-user-cog"></i></a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

{{-- BANNER --}}
<div class="banner">
  <div class="banner-left">
    <div class="banner-greeting">Bienvenido, <span>{{ auth()->user()->name }}</span></div>
    <div class="banner-sub">Gestiona tus lotes de café y conecta con compradores</div>
  </div>
  <a href="{{ route('caficultor.lotes.crear') }}" class="banner-btn">
    <i class="fas fa-plus-circle"></i> Registrar nuevo lote
  </a>
</div>

{{-- MOBILE NAV --}}
<div class="mobile-nav">
  <div class="mobile-nav-inner">
    <a href="{{ route('caficultor.dashboard') }}" class="mobile-link active">
      <i class="fas fa-th-large"></i><span>Inicio</span>
    </a>
    <a href="{{ route('caficultor.lotes.index') }}" class="mobile-link">
      <i class="fas fa-coffee"></i><span>Mis lotes</span>
    </a>
    <a href="{{ route('caficultor.mis-ventas') }}" class="mobile-link" style="position:relative">
      <i class="fas fa-chart-bar"></i><span>Ventas</span>
      @if($ventasPendientes > 0)
        <span style="position:absolute;top:0;right:4px;background:#dc2626;color:#fff;font-size:8px;font-weight:800;width:14px;height:14px;border-radius:50%;display:flex;align-items:center;justify-content:center">{{ $ventasPendientes }}</span>
      @endif
    </a>
    <a href="{{ route('caficultor.lotes.crear') }}" class="mobile-link">
      <i class="fas fa-plus-circle"></i><span>Nuevo</span>
    </a>
  </div>
</div>

<div class="main">

  @if(session('success'))
    <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
  @endif

  {{-- NOTIFICACIÓN DE VENTAS PENDIENTES --}}
  @if($ventasPendientes > 0)
  <div style="background:linear-gradient(135deg,#3b1a08,#6b2f06);border-radius:14px;padding:16px 20px;margin-bottom:22px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;box-shadow:0 4px 20px rgba(59,26,8,0.25)">
    <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="fas fa-bell" style="font-size:20px;color:#fde68a"></i>
    </div>
    <div style="flex:1;min-width:0">
      <div style="font-size:15px;font-weight:800;color:#fff;margin-bottom:2px">
        {{ $ventasPendientes == 1 ? '¡Tienes 1 venta nueva!' : "¡Tienes $ventasPendientes ventas nuevas!" }}
      </div>
      @foreach($ventasRecientes as $vr)
        <div style="font-size:12px;color:rgba(255,255,255,0.65);margin-top:2px">
          <i class="fas fa-circle" style="font-size:5px;vertical-align:middle;margin-right:4px"></i>
          <strong style="color:rgba(255,255,255,0.85)">{{ $vr->comprador->name }}</strong> compró {{ number_format($vr->cantidad_kg,1) }} kg de <em>{{ $vr->lote->variedad }}</em>
          <span style="color:rgba(255,255,255,0.4);margin-left:4px">· {{ $vr->created_at->diffForHumans() }}</span>
        </div>
      @endforeach
    </div>
    <a href="{{ route('caficultor.mis-ventas') }}" style="display:flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:background 0.15s;flex-shrink:0;white-space:nowrap"
       onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
      <i class="fas fa-arrow-right"></i> Ver ventas
    </a>
  </div>
  @endif

  {{-- STATS --}}
  <div class="stats">
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-1"><i class="fas fa-coffee"></i></div></div>
      <div>
        <div class="stat-num">{{ $totalLotes }}</div>
        <div class="stat-label">Total lotes</div>
      </div>
    </div>
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-2"><i class="fas fa-weight-hanging"></i></div></div>
      <div>
        <div class="stat-num">{{ number_format($kgDisponibles, 0) }}</div>
        <div class="stat-label">Kg disponibles</div>
      </div>
    </div>
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-3"><i class="fas fa-handshake"></i></div></div>
      <div>
        <div class="stat-num">{{ $totalVentas }}</div>
        <div class="stat-label">Total ventas</div>
      </div>
    </div>
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-4"><i class="fas fa-dollar-sign"></i></div></div>
      <div>
        <div class="stat-num" style="font-size:22px">${{ number_format($ingresosNetos, 0) }}</div>
        <div class="stat-label">Ingresos netos</div>
      </div>
    </div>
  </div>

  {{-- LOTES RECIENTES --}}
  <div class="section-hdr">
    <div class="section-title">
      <i class="fas fa-coffee"></i> Mis lotes recientes
    </div>
    <a href="{{ route('caficultor.dashboard') }}" class="section-link">
      Ver todos <i class="fas fa-arrow-right"></i>
    </a>
  </div>

  @if($lotesRecientes->count() > 0)
    <div class="lotes-grid">
      @foreach($lotesRecientes as $lote)
        <div class="lote-card">

          {{-- IMAGEN --}}
          <div class="lote-img">
            @if($lote->imagenes->first())
              <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="{{ $lote->codigo_lote }}">
            @else
              <div class="lote-img-ph">
                <i class="fas fa-coffee"></i>
                <span>Sin imagen</span>
              </div>
            @endif

            <span class="badge-estado est-{{ $lote->estado }}">
              {{ ucfirst($lote->estado) }}
            </span>

            @if($lote->es_organico)
              <span class="badge-organico">
                <i class="fas fa-leaf"></i> Orgánico
              </span>
            @endif
          </div>

          {{-- BODY --}}
          <div class="lote-body">
            <div class="lote-meta">
              <span class="lote-code">{{ $lote->codigo_lote }}</span>
              @if($lote->puntaje_calidad)
                <span class="lote-score"><i class="fas fa-star"></i> {{ $lote->puntaje_calidad }}/100</span>
              @endif
            </div>

            <div class="lote-variedad">{{ $lote->variedad }}</div>

            <div class="lote-details">
              <div class="lote-detail">
                <i class="fas fa-weight-hanging"></i>
                {{ number_format($lote->peso_disponible, 0) }} kg disponibles
              </div>
              <div class="lote-detail">
                <i class="fas fa-mountain"></i>
                {{ number_format($lote->altura_msnm, 0) }} msnm
              </div>
              <div class="lote-detail">
                <i class="fas fa-calendar-alt"></i>
                Cosecha {{ $lote->fecha_cosecha->format('d/m/Y') }}
              </div>
            </div>

            <div class="lote-price-row">
              <div>
                <div class="price-lbl">Precio por kg</div>
                <div class="price-val">
                  ${{ number_format($lote->precio_por_kg, 0) }}<span class="price-unit"> COP</span>
                </div>
              </div>
            </div>

            <div class="lote-actions">
              <a href="{{ route('caficultor.lotes.qr', $lote->id) }}" class="btn-act btn-qr">
                <i class="fas fa-qrcode"></i> QR
              </a>
              <a href="{{ route('caficultor.lotes.editar', $lote->id) }}" class="btn-act btn-edit">
                <i class="fas fa-pen"></i> Editar
              </a>
              <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="btn-act btn-see">
                <i class="fas fa-eye"></i> Ver
              </a>
            </div>
          </div>

        </div>
      @endforeach
    </div>

  @else
    <div class="empty">
      <div class="empty-icon"><i class="fas fa-coffee"></i></div>
      <div class="empty-title">Aún no tienes lotes registrados</div>
      <div class="empty-sub">Comienza registrando tu primer lote de café para conectar con compradores en todo el país.</div>
      <a href="{{ route('caficultor.lotes.crear') }}" class="btn-empty">
        <i class="fas fa-plus"></i> Registrar primer lote
      </a>
    </div>
  @endif

  {{-- GUÍA --}}
  <div class="guide">
    <div class="guide-title">
      <i class="fas fa-route"></i> ¿Cómo funciona?
    </div>
    <div class="guide-steps">
      <div class="guide-step">
        <div class="step-badge sb1">1</div>
        <div class="step-title">Registra tu lote</div>
        <div class="step-desc">Ingresa el peso, variedad, altura y sube fotos del proceso de beneficio de tu café.</div>
      </div>
      <div class="guide-step">
        <div class="step-badge sb2">2</div>
        <div class="step-title">Código QR automático</div>
        <div class="step-desc">El sistema genera un QR único con trazabilidad completa registrada en blockchain.</div>
      </div>
      <div class="guide-step">
        <div class="step-badge sb3">3</div>
        <div class="step-title">Recibe pedidos</div>
        <div class="step-desc">Los compradores verán tu lote en el marketplace y realizarán pedidos directamente.</div>
      </div>
    </div>
  </div>

</div>
</div>

@endsection
