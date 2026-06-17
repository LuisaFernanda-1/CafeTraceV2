@extends('layouts.app')

@section('title', 'Mis Lotes de Café')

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

/* NAV */
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 0 rgba(255,255,255,0.05),0 2px 14px rgba(0,0,0,0.35)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase;font-weight:500}
.nav-links{display:flex;gap:2px}
.nav-link{display:flex;align-items:center;gap:7px;padding:8px 14px;border-radius:9px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;font-weight:500;position:relative}
.nav-link:hover{background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.9)}
.nav-link.active{background:rgba(245,158,11,0.15);color:var(--c300)}
.nav-right{display:flex;align-items:center;gap:10px}
.nav-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;border:2px solid rgba(245,158,11,0.2)}
.nav-username{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500}
.nav-cta{display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;background:linear-gradient(135deg,var(--c600),var(--c500));color:#fff;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.nav-cta:hover{background:linear-gradient(135deg,var(--c700),var(--c600));transform:translateY(-1px)}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.55);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit;font-weight:500}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MOBILE NAV */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--c950);border-top:1px solid rgba(255,255,255,0.08);padding:8px 0 max(8px,env(safe-area-inset-bottom));z-index:200}
.mobile-nav-inner{display:flex;justify-content:space-around}
.mobile-link{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,0.45);font-size:10.5px;text-decoration:none;padding:4px 10px;transition:color 0.15s;font-weight:500;position:relative}
.mobile-link i{font-size:19px}
.mobile-link.active{color:var(--c300)}

/* BANNER */
.banner{background:linear-gradient(135deg,var(--c950) 0%,var(--c800) 40%,var(--c700) 80%,var(--c600) 100%);padding:22px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,0.05)}
.banner::before{content:'';position:absolute;width:320px;height:320px;border-radius:50%;background:rgba(255,255,255,0.04);top:-170px;right:-50px;pointer-events:none}
.banner-left{position:relative;z-index:1}
.banner-title{font-size:19px;font-weight:800;color:#fff;margin-bottom:3px;letter-spacing:-0.3px}
.banner-sub{font-size:13px;color:rgba(255,255,255,0.5)}
.banner-btn{position:relative;z-index:1;display:flex;align-items:center;gap:9px;padding:10px 20px;border-radius:11px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.22);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.2s;flex-shrink:0}
.banner-btn:hover{background:rgba(255,255,255,0.2);transform:translateY(-1px)}

/* MAIN */
.main{padding:24px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:9px}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:9px}

/* GRID */
.lotes-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:24px}
.lote-card{background:var(--surface);border:1px solid var(--border);border-radius:18px;overflow:hidden;transition:all 0.22s;display:flex;flex-direction:column}
.lote-card:hover{box-shadow:0 12px 40px rgba(45,27,14,0.14);transform:translateY(-4px);border-color:var(--c200)}

.lote-img{height:155px;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--c800) 0%,var(--c700) 50%,var(--c500) 100%);flex-shrink:0}
.lote-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;transition:transform 0.35s}
.lote-card:hover .lote-img img{transform:scale(1.06)}
.lote-img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center}
.lote-img-ph i{font-size:42px;color:rgba(255,255,255,0.12)}
.lote-img::after{content:'';position:absolute;bottom:0;left:0;right:0;height:50px;background:linear-gradient(to top,rgba(30,14,5,0.5),transparent);pointer-events:none}

.badge-estado{position:absolute;top:11px;right:11px;font-size:10px;font-weight:700;padding:4px 11px;border-radius:20px;backdrop-filter:blur(6px);z-index:1}
.est-disponible{background:rgba(30,14,5,0.75);color:#fde68a;border:1px solid rgba(253,230,138,0.3)}
.est-vendido{background:rgba(30,14,5,0.75);color:#fca5a5;border:1px solid rgba(252,165,165,0.3)}
.est-reservado{background:rgba(30,14,5,0.75);color:#fed7aa;border:1px solid rgba(254,215,170,0.3)}
.est-en_proceso{background:rgba(30,14,5,0.75);color:#bae6fd;border:1px solid rgba(186,230,253,0.3)}
.badge-org{position:absolute;top:11px;left:11px;background:rgba(30,14,5,0.75);color:#fde68a;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;display:flex;align-items:center;gap:4px;backdrop-filter:blur(6px);z-index:1;border:1px solid rgba(253,230,138,0.25)}

.lote-body{padding:15px 16px;display:flex;flex-direction:column;flex:1}
.lote-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.lote-code{font-size:10px;color:var(--hint);text-transform:uppercase;letter-spacing:1px;font-weight:700}
.lote-score{font-size:11px;color:var(--c400);display:flex;align-items:center;gap:3px;font-weight:700}
.lote-variedad{font-size:14px;font-weight:800;color:var(--txt);margin-bottom:11px;letter-spacing:-0.2px}
.lote-details{display:flex;flex-direction:column;gap:5px;padding-bottom:11px;border-bottom:1px solid var(--border);margin-bottom:11px}
.lote-detail{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--muted);font-weight:500}
.lote-detail i{font-size:12px;color:var(--c500);width:14px;text-align:center;flex-shrink:0}
.lote-footer{display:flex;align-items:center;justify-content:space-between;margin-top:auto}
.price-lbl{font-size:10px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px}
.price-val{font-size:18px;font-weight:800;color:var(--c600);letter-spacing:-0.3px}
.btn-ver{display:flex;align-items:center;gap:6px;padding:9px 16px;border-radius:10px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:12px;font-weight:700;text-decoration:none;transition:all 0.18s;box-shadow:0 2px 8px rgba(107,47,6,0.25)}
.btn-ver:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 4px 14px rgba(107,47,6,0.35)}

/* EMPTY */
.empty{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:56px 20px;text-align:center}
.empty-icon{width:72px;height:72px;border-radius:50%;background:var(--c50);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 18px}
.empty-icon i{font-size:32px;color:var(--c400)}
.empty-title{font-size:17px;font-weight:800;color:var(--txt);margin-bottom:6px}
.empty-sub{font-size:13px;color:var(--muted);margin-bottom:22px;line-height:1.6}
.btn-empty{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.18s}
.btn-empty:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* PAGINACIÓN */
.pagination-wrap{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:14px 20px}

/* RESPONSIVE */
@media(max-width:1024px){.lotes-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){
  .nav-links,.nav-username,.nav-cta{display:none}
  .mobile-nav{display:block}
  .main{padding:16px;padding-bottom:80px}
  .banner{padding:18px 16px}
  .lotes-grid{grid-template-columns:1fr}
}
</style>

<div>
<nav class="nav">
  <a href="{{ route('caficultor.dashboard') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Panel caficultor</div></div>
  </a>
  <div class="nav-links">
    <a href="{{ route('caficultor.dashboard') }}" class="nav-link"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="{{ route('caficultor.lotes.index') }}" class="nav-link active"><i class="fas fa-coffee"></i> Mis lotes</a>
    <a href="{{ route('caficultor.mis-ventas') }}" class="nav-link" style="position:relative">
      <i class="fas fa-chart-bar"></i> Mis ventas
      @if($ventasPendientes > 0)
        <span style="position:absolute;top:-4px;right:-4px;background:#dc2626;color:#fff;font-size:9px;font-weight:800;width:17px;height:17px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid var(--c950)">{{ $ventasPendientes }}</span>
      @endif
    </a>
  </div>
  <div class="nav-right">
    <a href="{{ route('caficultor.lotes.crear') }}" class="nav-cta"><i class="fas fa-plus"></i> Nuevo lote</a>
    <div class="nav-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
    <span class="nav-username">{{ auth()->user()->name }}</span>
    <a href="{{ route('perfil') }}" title="Mi perfil" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.6);text-decoration:none;font-size:13px;flex-shrink:0;" onmouseover="this.style.background='rgba(255,255,255,0.08)';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='rgba(255,255,255,0.6)'"><i class="fas fa-user-cog"></i></a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="banner">
  <div class="banner-left">
    <div class="banner-title">Mis lotes de café</div>
    <div class="banner-sub">{{ $lotes->total() }} {{ $lotes->total() == 1 ? 'lote registrado' : 'lotes registrados' }}</div>
  </div>
  <a href="{{ route('caficultor.lotes.crear') }}" class="banner-btn"><i class="fas fa-plus-circle"></i> Registrar nuevo lote</a>
</div>

<div class="mobile-nav"><div class="mobile-nav-inner">
  <a href="{{ route('caficultor.dashboard') }}" class="mobile-link"><i class="fas fa-th-large"></i><span>Inicio</span></a>
  <a href="{{ route('caficultor.lotes.index') }}" class="mobile-link active"><i class="fas fa-coffee"></i><span>Mis lotes</span></a>
  <a href="{{ route('caficultor.mis-ventas') }}" class="mobile-link" style="position:relative">
    <i class="fas fa-chart-bar"></i><span>Ventas</span>
    @if($ventasPendientes > 0)
      <span style="position:absolute;top:0;right:4px;background:#dc2626;color:#fff;font-size:8px;font-weight:800;width:14px;height:14px;border-radius:50%;display:flex;align-items:center;justify-content:center">{{ $ventasPendientes }}</span>
    @endif
  </a>
  <a href="{{ route('caficultor.lotes.crear') }}" class="mobile-link"><i class="fas fa-plus-circle"></i><span>Nuevo</span></a>
</div></div>

<div class="main">
  @if(session('success'))<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

  @if($lotes->count() > 0)
    <div class="lotes-grid">
      @foreach($lotes as $lote)
      <div class="lote-card">
        <div class="lote-img">
          @if($lote->imagenes->first())
            <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="{{ $lote->codigo_lote }}">
          @else
            <div class="lote-img-ph"><i class="fas fa-coffee"></i></div>
          @endif
          <span class="badge-estado est-{{ $lote->estado }}">{{ ucfirst($lote->estado) }}</span>
          @if($lote->es_organico)<span class="badge-org"><i class="fas fa-leaf"></i> Orgánico</span>@endif
        </div>
        <div class="lote-body">
          <div class="lote-meta">
            <span class="lote-code">{{ $lote->codigo_lote }}</span>
            @if($lote->puntaje_calidad)<span class="lote-score"><i class="fas fa-star"></i> {{ $lote->puntaje_calidad }}/100</span>@endif
          </div>
          <div class="lote-variedad">{{ $lote->variedad }}</div>
          <div class="lote-details">
            <div class="lote-detail"><i class="fas fa-weight-hanging"></i> {{ number_format($lote->peso_disponible, 0) }} kg disponibles</div>
            <div class="lote-detail"><i class="fas fa-mountain"></i> {{ number_format($lote->altura_msnm, 0) }} msnm</div>
            <div class="lote-detail"><i class="fas fa-calendar-alt"></i> {{ $lote->fecha_cosecha->format('d/m/Y') }}</div>
          </div>
          <div class="lote-footer">
            <div>
              <div class="price-lbl">Precio por kg</div>
              <div class="price-val">${{ number_format($lote->precio_por_kg, 0) }}</div>
            </div>
            <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="btn-ver"><i class="fas fa-eye"></i> Ver</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <div class="pagination-wrap">{{ $lotes->links() }}</div>
  @else
    <div class="empty">
      <div class="empty-icon"><i class="fas fa-coffee"></i></div>
      <div class="empty-title">No hay lotes registrados</div>
      <div class="empty-sub">Comienza registrando tu primer lote de café para conectar con compradores.</div>
      <a href="{{ route('caficultor.lotes.crear') }}" class="btn-empty"><i class="fas fa-plus"></i> Registrar primer lote</a>
    </div>
  @endif
</div>
</div>
@endsection
