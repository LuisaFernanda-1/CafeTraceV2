@extends('layouts.app')

@section('title', 'Dashboard Comprador')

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
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 0 rgba(255,255,255,0.05),0 2px 12px rgba(0,0,0,0.3)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase;font-weight:500}
.nav-links{display:flex;gap:2px}
.nav-link{display:flex;align-items:center;gap:7px;padding:8px 14px;border-radius:9px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;font-weight:500}
.nav-link:hover{background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.9)}
.nav-link.active{background:rgba(217,119,6,0.15);color:var(--c300)}
.nav-link i{font-size:14px}
.nav-right{display:flex;align-items:center;gap:10px}
.nav-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;border:2px solid rgba(245,158,11,0.25)}
.nav-username{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500}
.nav-cart{position:relative;display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;background:rgba(217,119,6,0.18);border:1px solid rgba(217,119,6,0.3);color:var(--c300);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.nav-cart:hover{background:rgba(217,119,6,0.28)}
.cart-badge{position:absolute;top:-7px;right:-7px;background:#dc2626;color:#fff;font-size:10px;font-weight:700;width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid var(--c950)}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.55);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit;font-weight:500}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.3)}

/* ── MOBILE NAV ── */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--c950);border-top:1px solid rgba(255,255,255,0.08);padding:8px 0 max(8px,env(safe-area-inset-bottom));z-index:200}
.mobile-nav-inner{display:flex;justify-content:space-around}
.mobile-link{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,0.45);font-size:10.5px;text-decoration:none;padding:4px 10px;border-radius:8px;transition:color 0.15s;font-weight:500;position:relative}
.mobile-link i{font-size:19px}
.mobile-link.active{color:var(--c300)}
.mobile-badge{position:absolute;top:-2px;right:2px;background:#dc2626;color:#fff;font-size:9px;font-weight:700;width:15px;height:15px;border-radius:50%;display:flex;align-items:center;justify-content:center}

/* ── BANNER ── */
.banner{background:linear-gradient(135deg,var(--c800) 0%,var(--c700) 45%,var(--c500) 100%);padding:22px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,0.06)}
.banner::before{content:'';position:absolute;width:350px;height:350px;border-radius:50%;background:rgba(255,255,255,0.04);top:-170px;right:-70px;pointer-events:none}
.banner::after{content:'';position:absolute;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,0.03);bottom:-80px;left:180px;pointer-events:none}
.banner-left{position:relative;z-index:1}
.banner-greeting{font-size:19px;font-weight:700;color:#fff;margin-bottom:3px;letter-spacing:-0.2px}
.banner-greeting span{color:var(--c200)}
.banner-sub{font-size:13px;color:rgba(255,255,255,0.5)}
.banner-btn{position:relative;z-index:1;display:flex;align-items:center;gap:8px;padding:10px 20px;border-radius:10px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.18s;flex-shrink:0;backdrop-filter:blur(4px)}
.banner-btn:hover{background:rgba(255,255,255,0.22);transform:translateY(-1px)}

/* ── MAIN ── */
.main{padding:24px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:22px;display:flex;align-items:center;gap:9px}

/* ── STATS ── */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:20px;display:flex;flex-direction:column;gap:14px;transition:box-shadow 0.2s,transform 0.2s;position:relative;overflow:hidden}
.stat:hover{box-shadow:0 8px 28px rgba(45,27,14,0.1);transform:translateY(-2px)}
.stat::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:14px 14px 0 0}
.stat:nth-child(1)::before{background:linear-gradient(90deg,#166534,#4ade80)}
.stat:nth-child(2)::before{background:linear-gradient(90deg,#185fa5,#3b82f6)}
.stat:nth-child(3)::before{background:linear-gradient(90deg,#534ab7,#818cf8)}
.stat:nth-child(4)::before{background:linear-gradient(90deg,var(--c600),var(--c300))}
.stat-top{display:flex;align-items:flex-start;justify-content:space-between}
.stat-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:19px}
.si-green{background:#dcfce7;color:#166534}
.si-blue{background:#e6f1fb;color:#185fa5}
.si-purple{background:#eeedfe;color:#534ab7}
.si-amber{background:#fef3c7;color:var(--c500)}
.stat-num{font-size:28px;font-weight:700;color:var(--txt);line-height:1;letter-spacing:-0.5px}
.stat-label{font-size:12px;color:var(--muted);margin-top:2px;font-weight:500}

/* ── SECTION HEADER ── */
.section-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.section-title{font-size:15px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:9px}
.section-title i{font-size:16px;color:var(--c400)}
.section-link{font-size:12px;color:var(--c500);display:flex;align-items:center;gap:4px;text-decoration:none;font-weight:600;transition:color 0.15s}
.section-link:hover{color:var(--c700)}

/* ── LOTES GRID ── */
.lotes-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px}
.lote-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all 0.2s}
.lote-card:hover{box-shadow:0 8px 32px rgba(45,27,14,0.12);transform:translateY(-3px)}
.lote-img{height:148px;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--c700),var(--c900));display:flex;align-items:center;justify-content:center}
.lote-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;transition:transform 0.3s}
.lote-card:hover .lote-img img{transform:scale(1.04)}
.lote-img i{font-size:42px;color:rgba(255,255,255,0.15)}
.badge-org{position:absolute;top:10px;left:10px;background:rgba(5,46,22,0.85);color:#86efac;font-size:10px;font-weight:600;padding:4px 10px;border-radius:20px;display:flex;align-items:center;gap:4px;backdrop-filter:blur(4px)}
.lote-body{padding:14px 16px}
.lote-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.lote-code{font-size:10px;color:var(--hint);text-transform:uppercase;letter-spacing:0.8px;font-weight:600}
.lote-score{font-size:11px;color:var(--c400);display:flex;align-items:center;gap:3px;font-weight:600}
.lote-variedad{font-size:14px;font-weight:700;color:var(--txt);margin-bottom:4px}
.lote-producer{font-size:11.5px;color:var(--muted);display:flex;align-items:center;gap:4px;margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid var(--border);font-weight:500}
.lote-producer i{font-size:11px;color:var(--c400)}
.lote-details{display:flex;flex-direction:column;gap:4px;margin-bottom:12px}
.lote-detail{display:flex;align-items:center;gap:7px;font-size:11.5px;color:var(--muted)}
.lote-detail i{font-size:12px;color:var(--c300);width:13px;text-align:center}
.lote-footer{display:flex;align-items:center;justify-content:space-between;padding-top:11px;border-top:1px solid var(--border)}
.price-lbl{font-size:10px;color:var(--hint);font-weight:600;text-transform:uppercase;letter-spacing:0.5px}
.price-val{font-size:18px;font-weight:700;color:var(--c500);letter-spacing:-0.3px}
.btn-ver{display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:12px;font-weight:600;text-decoration:none;transition:all 0.15s}
.btn-ver:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* ── EMPTY ── */
.empty-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:44px 20px;text-align:center;margin-bottom:24px}
.empty-card i{font-size:44px;color:var(--c200);display:block;margin-bottom:12px}
.empty-card p{font-size:13px;color:var(--muted)}

/* ── VENTAJAS ── */
.ventajas{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:22px 24px}
.ventajas-title{font-size:15px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:9px;margin-bottom:20px}
.ventajas-title i{color:var(--c400)}
.ventajas-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.ventaja{display:flex;gap:13px;align-items:flex-start}
.ventaja-num{width:36px;height:36px;border-radius:12px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:17px}
.vn1{background:#fef3c7;color:var(--c600)}
.vn2{background:#dcfce7;color:#166534}
.vn3{background:#eeedfe;color:#534ab7}
.ventaja-title{font-size:13px;font-weight:700;color:var(--txt);margin-bottom:4px}
.ventaja-desc{font-size:12px;color:var(--muted);line-height:1.6}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .stats{grid-template-columns:repeat(2,1fr)}
  .lotes-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:760px){
  .ventajas-grid{grid-template-columns:1fr}
}
@media(max-width:640px){
  .nav-links,.nav-username,.nav-cart{display:none}
  .mobile-nav{display:block}
  .main{padding:16px;padding-bottom:80px}
  .banner{padding:18px 16px}
  .stats{grid-template-columns:repeat(2,1fr);gap:10px}
  .stat-num{font-size:22px}
  .lotes-grid{grid-template-columns:1fr}
}
</style>

<div>
<nav class="nav">
  <a href="{{ route('comprador.dashboard') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Panel comprador</div></div>
  </a>
  <div class="nav-links">
    <a href="{{ route('comprador.dashboard') }}" class="nav-link active"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="{{ route('comprador.marketplace') }}" class="nav-link"><i class="fas fa-store"></i> Marketplace</a>
    <a href="{{ route('comprador.mis-compras') }}" class="nav-link"><i class="fas fa-shopping-bag"></i> Mis compras</a>
  </div>
  <div class="nav-right">
    <a href="{{ route('comprador.carrito') }}" class="nav-cart">
      <i class="fas fa-shopping-cart"></i> Carrito
      @if($itemsCarrito > 0)<span class="cart-badge">{{ $itemsCarrito }}</span>@endif
    </a>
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
    <div class="banner-greeting">Buenos días, <span>{{ auth()->user()->name }}</span></div>
    <div class="banner-sub">Encuentra el mejor café colombiano con trazabilidad verificada</div>
  </div>
  <a href="{{ route('comprador.marketplace') }}" class="banner-btn"><i class="fas fa-store"></i> Explorar marketplace</a>
</div>

<div class="mobile-nav"><div class="mobile-nav-inner">
  <a href="{{ route('comprador.dashboard') }}" class="mobile-link active"><i class="fas fa-th-large"></i><span>Inicio</span></a>
  <a href="{{ route('comprador.marketplace') }}" class="mobile-link"><i class="fas fa-store"></i><span>Marketplace</span></a>
  <a href="{{ route('comprador.mis-compras') }}" class="mobile-link"><i class="fas fa-shopping-bag"></i><span>Compras</span></a>
  <a href="{{ route('comprador.carrito') }}" class="mobile-link">
    <i class="fas fa-shopping-cart"></i><span>Carrito</span>
    @if($itemsCarrito > 0)<span class="mobile-badge">{{ $itemsCarrito }}</span>@endif
  </a>
</div></div>

<div class="main">
  @if(session('success'))<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif

  <div class="stats">
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-green"><i class="fas fa-shopping-bag"></i></div></div>
      <div><div class="stat-num">{{ $totalCompras }}</div><div class="stat-label">Total compras</div></div>
    </div>
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-blue"><i class="fas fa-weight-hanging"></i></div></div>
      <div><div class="stat-num">{{ number_format($kgComprados, 0) }}</div><div class="stat-label">Kg comprados</div></div>
    </div>
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-purple"><i class="fas fa-dollar-sign"></i></div></div>
      <div><div class="stat-num" style="font-size:20px">${{ number_format($totalGastado, 0) }}</div><div class="stat-label">Total gastado</div></div>
    </div>
    <div class="stat">
      <div class="stat-top"><div class="stat-icon si-amber"><i class="fas fa-shopping-cart"></i></div></div>
      <div><div class="stat-num">{{ $itemsCarrito }}</div><div class="stat-label">En carrito</div></div>
    </div>
  </div>

  <div class="section-hdr">
    <div class="section-title"><i class="fas fa-star"></i> Lotes destacados</div>
    <a href="{{ route('comprador.marketplace') }}" class="section-link">Ver todos <i class="fas fa-arrow-right" style="font-size:11px"></i></a>
  </div>

  @if($lotesDestacados->count() > 0)
    <div class="lotes-grid">
      @foreach($lotesDestacados as $lote)
      <div class="lote-card">
        <div class="lote-img">
          @if($lote->imagenes->first())
            <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="{{ $lote->codigo_lote }}">
          @else
            <i class="fas fa-coffee"></i>
          @endif
          @if($lote->es_organico)<span class="badge-org"><i class="fas fa-leaf"></i> Orgánico</span>@endif
        </div>
        <div class="lote-body">
          <div class="lote-meta">
            <span class="lote-code">{{ $lote->codigo_lote }}</span>
            @if($lote->puntaje_calidad)<span class="lote-score"><i class="fas fa-star"></i> {{ $lote->puntaje_calidad }}/100</span>@endif
          </div>
          <div class="lote-variedad">{{ $lote->variedad }}</div>
          <div class="lote-producer"><i class="fas fa-user-circle"></i> {{ $lote->caficultor->name }}</div>
          <div class="lote-details">
            <div class="lote-detail"><i class="fas fa-weight-hanging"></i> {{ number_format($lote->peso_disponible, 0) }} kg disponibles</div>
            <div class="lote-detail"><i class="fas fa-mountain"></i> {{ number_format($lote->altura_msnm, 0) }} msnm</div>
          </div>
          <div class="lote-footer">
            <div><div class="price-lbl">Precio por kg</div><div class="price-val">${{ number_format($lote->precio_por_kg, 0) }}</div></div>
            <a href="{{ route('comprador.lote.ver', $lote->id) }}" class="btn-ver"><i class="fas fa-eye"></i> Ver lote</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  @else
    <div class="empty-card">
      <i class="fas fa-coffee"></i>
      <p>No hay lotes disponibles por ahora. Revisa más tarde.</p>
    </div>
  @endif

  <div class="ventajas">
    <div class="ventajas-title"><i class="fas fa-shield-alt"></i> ¿Por qué comprar en CaféTrace?</div>
    <div class="ventajas-grid">
      <div class="ventaja">
        <div class="ventaja-num vn1"><i class="fas fa-route"></i></div>
        <div><div class="ventaja-title">Trazabilidad 100%</div><div class="ventaja-desc">Conoce el origen exacto de tu café, desde la finca hasta tu taza.</div></div>
      </div>
      <div class="ventaja">
        <div class="ventaja-num vn2"><i class="fas fa-user-tie"></i></div>
        <div><div class="ventaja-title">Directo del productor</div><div class="ventaja-desc">Compra directamente a caficultores colombianos sin intermediarios.</div></div>
      </div>
      <div class="ventaja">
        <div class="ventaja-num vn3"><i class="fas fa-award"></i></div>
        <div><div class="ventaja-title">Calidad verificada</div><div class="ventaja-desc">Café de alta calidad con información completa del proceso productivo.</div></div>
      </div>
    </div>
  </div>
</div>
</div>

@endsection
