@extends('layouts.app')

@section('title', 'Mis Ventas')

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
.banner::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.04);top:-160px;right:-40px;pointer-events:none}
.banner-left{position:relative;z-index:1}
.banner-title{font-size:19px;font-weight:800;color:#fff;margin-bottom:3px;letter-spacing:-0.3px}
.banner-sub{font-size:13px;color:rgba(255,255,255,0.5)}

/* MAIN */
.main{padding:24px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:9px}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:center;gap:14px;transition:box-shadow 0.2s,transform 0.2s;position:relative;overflow:hidden}
.stat:hover{box-shadow:0 6px 24px rgba(45,27,14,0.1);transform:translateY(-2px)}
.stat::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:14px 14px 0 0}
.stat:nth-child(1)::before{background:linear-gradient(90deg,var(--c700),var(--c400))}
.stat:nth-child(2)::before{background:linear-gradient(90deg,var(--c800),var(--c500))}
.stat:nth-child(3)::before{background:linear-gradient(90deg,#dc2626,#f87171)}
.stat:nth-child(4)::before{background:linear-gradient(90deg,var(--c600),var(--c300))}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:20px}
.si-1{background:#faeeda;color:var(--c600)}
.si-2{background:#f5e8d8;color:var(--c700)}
.si-3{background:#fef2f2;color:#dc2626}
.si-4{background:#fef3c7;color:var(--c500)}
.stat-val{font-size:22px;font-weight:800;color:var(--txt);line-height:1;letter-spacing:-0.5px}
.stat-label{font-size:12px;color:var(--muted);margin-top:3px;font-weight:500}

/* SECCIÓN PENDIENTES */
.section-pendiente{background:linear-gradient(135deg,var(--c800),var(--c600));border-radius:14px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.sp-icon{width:42px;height:42px;border-radius:11px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.sp-icon i{font-size:18px;color:#fde68a}
.sp-title{font-size:14px;font-weight:800;color:#fff;margin-bottom:2px}
.sp-sub{font-size:12px;color:rgba(255,255,255,0.65)}

/* VENTA CARD */
.venta-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:14px;transition:border-color 0.2s}
.venta-card.is-pending{border-color:var(--c400);box-shadow:0 0 0 2px rgba(217,119,6,0.15)}
.venta-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:10px}
.venta-head.pending-head{background:linear-gradient(135deg,#fffbf0,#fef9e8)}
.venta-codigo{font-size:14px;font-weight:800;color:var(--txt);letter-spacing:-0.2px}
.venta-fecha{font-size:12px;color:var(--hint);margin-top:3px;display:flex;align-items:center;gap:4px}
.estado-badge{font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;letter-spacing:0.2px}
.est-pendiente{background:#fef3c7;color:var(--c600)}
.est-confirmada{background:#e6f1fb;color:#185fa5}
.est-en_proceso{background:#eeedfe;color:#534ab7}
.est-completada{background:#f0fdf4;color:#166534}
.est-cancelada{background:#fef2f2;color:#991b1b}

/* VENTA BODY */
.venta-body{padding:18px 20px}
.venta-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px}
.venta-box{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:14px 16px}
.vb-title{font-size:10px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px}
.vb-name{font-size:14px;font-weight:700;color:var(--txt);margin-bottom:4px}
.vb-sub{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:5px;margin-top:3px;font-weight:500}
.vb-sub i{font-size:11px;color:var(--c500)}

/* FINANCIERO */
.fin-row{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;padding:16px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);margin-bottom:18px}
.fin-item{}
.fin-label{font-size:10px;color:var(--hint);margin-bottom:4px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px}
.fin-val{font-size:14px;font-weight:700;color:var(--txt)}
.fin-val.red{color:#dc2626}
.fin-val.highlight{font-size:18px;color:var(--c600)}

/* COMPROBANTE */
.comprobante{background:#faf6f0;border:1px solid var(--border2);border-radius:12px;padding:14px 16px;margin-bottom:14px}
.comp-title{font-size:11px;font-weight:700;color:var(--c600);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px;display:flex;align-items:center;gap:6px}
.comp-data{font-size:12px;color:var(--muted);margin-bottom:4px;font-weight:500}
.btn-comp{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;border-radius:9px;font-size:12px;font-weight:700;text-decoration:none;margin-top:8px;transition:all 0.15s}
.btn-comp:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* NOTAS */
.notas{background:var(--c50);border:1px solid var(--border);border-radius:12px;padding:12px 16px;margin-bottom:14px}
.notas-label{font-size:10px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:6px}
.notas-text{font-size:12.5px;color:var(--muted);line-height:1.6}

/* TIMELINE */
.timeline{display:flex;align-items:flex-start;margin-bottom:16px}
.tl-step{flex:1;display:flex;flex-direction:column;align-items:center;position:relative;text-align:center}
.tl-step:not(:last-child)::after{content:'';position:absolute;top:10px;left:50%;width:100%;height:2px;background:var(--border);z-index:0}
.tl-step.done:not(:last-child)::after{background:linear-gradient(90deg,var(--c500),var(--c400))}
.tl-dot{width:22px;height:22px;border-radius:50%;border:2px solid var(--border);background:var(--surface);z-index:1;position:relative;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.2s}
.tl-step.done .tl-dot{background:linear-gradient(135deg,var(--c600),var(--c400));border-color:transparent;color:#fff}
.tl-step.current .tl-dot{border-color:var(--c500);background:var(--c100);box-shadow:0 0 0 4px rgba(180,83,9,0.15)}
.tl-dot i{font-size:9px}
.tl-label{font-size:10px;color:var(--hint);margin-top:5px;line-height:1.3;max-width:70px;font-weight:500}
.tl-step.done .tl-label{color:var(--c600);font-weight:700}
.tl-step.current .tl-label{color:var(--txt);font-weight:700}
.tl-cancelled{padding:10px 14px;background:#fef2f2;border-radius:10px;font-size:12px;color:#991b1b;border:1px solid #fecaca;display:flex;align-items:center;gap:7px;font-weight:600;margin-bottom:14px}

/* ACCIONES DE ESTADO */
.estado-form{padding-top:14px;border-top:1px solid var(--border);display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.estado-form-label{font-size:11px;color:var(--hint);width:100%;margin-bottom:4px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px}
.btn-advance{padding:9px 16px;border-radius:10px;border:none;cursor:pointer;font-size:12px;font-weight:700;font-family:inherit;transition:all 0.18s;display:inline-flex;align-items:center;gap:6px}
.btn-confirm{background:#e6f1fb;color:#185fa5}.btn-confirm:hover{background:#185fa5;color:#fff;transform:translateY(-1px)}
.btn-process{background:#eeedfe;color:#534ab7}.btn-process:hover{background:#534ab7;color:#fff;transform:translateY(-1px)}
.btn-complete{background:#fef3c7;color:var(--c600)}.btn-complete:hover{background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;transform:translateY(-1px)}
.btn-cancel-est{padding:9px 16px;border-radius:10px;border:none;cursor:pointer;font-size:12px;font-weight:700;font-family:inherit;background:#fef2f2;color:#991b1b;display:inline-flex;align-items:center;gap:6px;transition:all 0.18s}
.btn-cancel-est:hover{background:#dc2626;color:#fff;transform:translateY(-1px)}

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
@media(max-width:900px){.stats{grid-template-columns:repeat(2,1fr)}.fin-row{grid-template-columns:repeat(2,1fr)}.venta-grid{grid-template-columns:1fr}}
@media(max-width:640px){
  .nav-links,.nav-username{display:none}
  .mobile-nav{display:block}
  .main{padding:16px;padding-bottom:80px}
  .banner{padding:18px 16px}
  .stats{grid-template-columns:repeat(2,1fr);gap:10px}
  .fin-row{grid-template-columns:1fr 1fr}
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
    <a href="{{ route('caficultor.lotes.index') }}" class="nav-link"><i class="fas fa-coffee"></i> Mis lotes</a>
    <a href="{{ route('caficultor.mis-ventas') }}" class="nav-link active"><i class="fas fa-chart-bar"></i> Mis ventas</a>
  </div>
  <div class="nav-right">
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
    <div class="banner-title">Mis ventas</div>
    <div class="banner-sub">Historial completo de transacciones y pedidos</div>
  </div>
</div>

<div class="mobile-nav"><div class="mobile-nav-inner">
  <a href="{{ route('caficultor.dashboard') }}" class="mobile-link"><i class="fas fa-th-large"></i><span>Inicio</span></a>
  <a href="{{ route('caficultor.lotes.index') }}" class="mobile-link"><i class="fas fa-coffee"></i><span>Mis lotes</span></a>
  <a href="{{ route('caficultor.mis-ventas') }}" class="mobile-link active"><i class="fas fa-chart-bar"></i><span>Ventas</span></a>
</div></div>

<div class="main">
  @if(session('success'))<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif

  @if($ventas->count() > 0)
  {{-- STATS --}}
  <div class="stats">
    <div class="stat">
      <div class="stat-icon si-1"><i class="fas fa-weight-hanging"></i></div>
      <div><div class="stat-val">{{ number_format($ventas->sum('cantidad_kg'), 0) }} kg</div><div class="stat-label">Total vendido</div></div>
    </div>
    <div class="stat">
      <div class="stat-icon si-2"><i class="fas fa-dollar-sign"></i></div>
      <div><div class="stat-val">${{ number_format($ventas->sum('precio_total'), 0) }}</div><div class="stat-label">Ingresos brutos</div></div>
    </div>
    <div class="stat">
      <div class="stat-icon si-3"><i class="fas fa-percent"></i></div>
      <div><div class="stat-val">${{ number_format($ventas->sum('comision_plataforma'), 0) }}</div><div class="stat-label">Comisiones (5%)</div></div>
    </div>
    <div class="stat">
      <div class="stat-icon si-4"><i class="fas fa-wallet"></i></div>
      <div><div class="stat-val">${{ number_format($ventas->sum('total_caficultor'), 0) }}</div><div class="stat-label">Tu ingreso neto</div></div>
    </div>
  </div>

  {{-- NOTIFICACIÓN DE PENDIENTES --}}
  @php $pendientes = $ventas->where('estado', 'pendiente'); @endphp
  @if($pendientes->count() > 0)
  <div class="section-pendiente" style="margin-bottom:20px">
    <div class="sp-icon"><i class="fas fa-bell"></i></div>
    <div style="flex:1">
      <div class="sp-title">{{ $pendientes->count() == 1 ? '1 pedido nuevo esperando tu atención' : $pendientes->count().' pedidos nuevos esperando tu atención' }}</div>
      <div class="sp-sub">Confirma el pago recibido para iniciar el proceso de preparación</div>
    </div>
  </div>
  @endif

  {{-- LISTA DE VENTAS --}}
  @foreach($ventas as $venta)
  <div class="venta-card {{ $venta->estado === 'pendiente' ? 'is-pending' : '' }}">

    {{-- CABECERA --}}
    <div class="venta-head {{ $venta->estado === 'pendiente' ? 'pending-head' : '' }}">
      <div>
        <div class="venta-codigo">
          @if($venta->estado === 'pendiente')
            <i class="fas fa-circle" style="font-size:8px;color:var(--c400);margin-right:6px;vertical-align:middle"></i>
          @endif
          {{ $venta->codigo_transaccion }}
        </div>
        <div class="venta-fecha">
          <i class="fas fa-clock" style="font-size:10px"></i>
          {{ $venta->created_at->format('d/m/Y H:i') }} · {{ $venta->created_at->diffForHumans() }}
        </div>
      </div>
      <span class="estado-badge est-{{ $venta->estado }}">{{ ucfirst(str_replace('_',' ',$venta->estado)) }}</span>
    </div>

    <div class="venta-body">

      {{-- PRODUCTO + COMPRADOR --}}
      <div class="venta-grid">
        <div class="venta-box">
          <div class="vb-title"><i class="fas fa-coffee" style="color:var(--c500)"></i> Producto</div>
          <div class="vb-name">{{ optional($venta->lote)->variedad ?? 'Lote eliminado' }}</div>
          <div class="vb-sub"><i class="fas fa-barcode"></i> {{ optional($venta->lote)->codigo_lote ?? '—' }}</div>
          <div class="vb-sub"><i class="fas fa-weight-hanging"></i> {{ number_format($venta->cantidad_kg, 2) }} kg</div>
        </div>
        <div class="venta-box">
          <div class="vb-title"><i class="fas fa-user" style="color:var(--c500)"></i> Comprador</div>
          <div class="vb-name">{{ $venta->comprador->name }}</div>
          @if($venta->comprador->telefono)<div class="vb-sub"><i class="fas fa-phone"></i> {{ $venta->comprador->telefono }}</div>@endif
          @if($venta->comprador->email)<div class="vb-sub"><i class="fas fa-envelope"></i> {{ $venta->comprador->email }}</div>@endif
        </div>
      </div>

      {{-- FINANCIERO --}}
      <div class="fin-row">
        <div class="fin-item"><div class="fin-label">Precio/kg</div><div class="fin-val">${{ number_format($venta->precio_por_kg, 0) }}</div></div>
        <div class="fin-item"><div class="fin-label">Cantidad</div><div class="fin-val">{{ number_format($venta->cantidad_kg, 2) }} kg</div></div>
        <div class="fin-item"><div class="fin-label">Subtotal</div><div class="fin-val">${{ number_format($venta->precio_total, 0) }}</div></div>
        <div class="fin-item"><div class="fin-label">Comisión</div><div class="fin-val red">-${{ number_format($venta->comision_plataforma, 0) }}</div></div>
        <div class="fin-item"><div class="fin-label">Tu ingreso</div><div class="fin-val highlight">${{ number_format($venta->total_caficultor, 0) }}</div></div>
      </div>

      {{-- TIMELINE --}}
      @php
        $pasos = ['pendiente'=>'Pedido recibido','confirmada'=>'Pago confirmado','en_proceso'=>'En preparación','completada'=>'Entregado'];
        $orden = array_keys($pasos);
        $idxActual = array_search($venta->estado, $orden);
      @endphp
      @if($venta->estado !== 'cancelada')
      <div class="timeline">
        @foreach($pasos as $key => $etiqueta)
          @php $i = array_search($key, $orden); @endphp
          <div class="tl-step {{ $i <= $idxActual ? 'done' : '' }} {{ $i === $idxActual ? 'current' : '' }}">
            <div class="tl-dot">@if($i < $idxActual)<i class="fas fa-check"></i>@endif</div>
            <div class="tl-label">{{ $etiqueta }}</div>
          </div>
        @endforeach
      </div>
      @else
        <div class="tl-cancelled"><i class="fas fa-times-circle"></i> Venta cancelada</div>
      @endif

      {{-- COMPROBANTE --}}
      @if($venta->comprobante_pago || $venta->referencia_pago)
      <div class="comprobante">
        <div class="comp-title"><i class="fas fa-receipt"></i> Comprobante de pago</div>
        @if($venta->metodo_pago)<div class="comp-data"><strong>Método:</strong> {{ ucfirst($venta->metodo_pago) }}</div>@endif
        @if($venta->referencia_pago)<div class="comp-data"><strong>Referencia:</strong> {{ $venta->referencia_pago }}</div>@endif
        @if($venta->comprobante_pago)
          <a href="{{ asset('storage/'.$venta->comprobante_pago) }}" target="_blank" class="btn-comp">
            <i class="fas fa-file-alt"></i> Ver comprobante
          </a>
        @endif
      </div>
      @endif

      {{-- NOTAS --}}
      @if($venta->notas_comprador)
        <div class="notas">
          <div class="notas-label">Notas del comprador</div>
          <div class="notas-text">{{ $venta->notas_comprador }}</div>
        </div>
      @endif

      {{-- CALIFICACIÓN RECIBIDA --}}
      @if($venta->calificacion)
        <div class="notas" style="background:#fffbf5;border-color:#fde68a;">
          <div class="notas-label" style="color:var(--c600);">
            <i class="fas fa-star" style="color:var(--c400)"></i> Calificación del comprador
          </div>
          <div style="display:flex;align-items:center;gap:3px;margin-bottom:8px;">
            @for($i = 1; $i <= 5; $i++)
              <i class="fas fa-star" style="font-size:20px;color:{{ $i <= $venta->calificacion ? '#d97706' : '#e0d4c8' }}"></i>
            @endfor
            <span style="font-size:13px;font-weight:800;color:var(--c600);margin-left:7px;letter-spacing:-0.2px;">{{ $venta->calificacion }}/5</span>
          </div>
          @if($venta->comentario_calificacion)
            <div class="notas-text" style="font-style:italic;padding:9px 12px;background:#fff;border-radius:8px;border:1px solid #f0e6d8">"{{ $venta->comentario_calificacion }}"</div>
          @endif
        </div>
      @endif

      {{-- ACCIONES DE ESTADO --}}
      @if(!in_array($venta->estado, ['completada','cancelada']))
      <div class="estado-form">
        <div class="estado-form-label"><i class="fas fa-edit"></i> Actualizar estado del pedido</div>
        @if($venta->estado === 'pendiente')
          <form method="POST" action="{{ route('caficultor.ventas.actualizar-estado', $venta->id) }}">@csrf @method('PUT')
            <button name="estado" value="confirmada" class="btn-advance btn-confirm"><i class="fas fa-check"></i> Confirmar pago recibido</button>
          </form>
        @elseif($venta->estado === 'confirmada')
          <form method="POST" action="{{ route('caficultor.ventas.actualizar-estado', $venta->id) }}">@csrf @method('PUT')
            <button name="estado" value="en_proceso" class="btn-advance btn-process"><i class="fas fa-box"></i> Iniciar preparación</button>
          </form>
        @elseif($venta->estado === 'en_proceso')
          <form method="POST" action="{{ route('caficultor.ventas.actualizar-estado', $venta->id) }}">@csrf @method('PUT')
            <button name="estado" value="completada" class="btn-advance btn-complete"><i class="fas fa-check-double"></i> Marcar como entregado</button>
          </form>
        @endif
        <form method="POST" action="{{ route('caficultor.ventas.actualizar-estado', $venta->id) }}">@csrf @method('PUT')
          <button name="estado" value="cancelada" class="btn-cancel-est"
                  data-confirm="¿Deseas cancelar esta venta? El comprador será notificado."
                  data-confirm-title="Cancelar venta"
                  data-confirm-type="warning"
                  data-confirm-btn="Sí, cancelar venta"><i class="fas fa-times"></i> Cancelar</button>
        </form>
      </div>
      @endif

    </div>
  </div>
  @endforeach

  {{ $ventas->links() }}

  @else
    <div class="empty">
      <div class="empty-icon"><i class="fas fa-chart-bar"></i></div>
      <div class="empty-title">Aún no tienes ventas</div>
      <div class="empty-sub">Tus lotes están disponibles en el marketplace. Cuando un comprador realice un pedido, aparecerá aquí.</div>
      <a href="{{ route('caficultor.dashboard') }}" class="btn-empty"><i class="fas fa-th-large"></i> Ir al dashboard</a>
    </div>
  @endif
</div>
</div>

@endsection
