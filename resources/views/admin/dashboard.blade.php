@extends('layouts.app')

@section('title', 'Dashboard Administrador')

@section('content')
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
  --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
  --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
  --bg:#faf6f0;--surface:#ffffff;--border:#ede8e0;--border2:#e0d6cc;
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
.nav-links{display:flex;gap:2px;align-items:center}
.nav-link{display:flex;align-items:center;gap:7px;padding:8px 14px;border-radius:9px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;font-weight:500}
.nav-link:hover{background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.9)}
.nav-link.active{background:rgba(212,167,90,0.15);color:var(--c300)}
.nav-link i{font-size:14px}
.nav-right{display:flex;align-items:center;gap:10px}
.nav-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;border:2px solid rgba(255,255,255,0.15)}
.nav-username{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.55);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit;font-weight:500}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.3)}

/* ── BANNER ALERT ── */
.banner-alert{background:linear-gradient(90deg,#78230a,#a33a10);padding:10px 24px;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(255,255,255,0.08)}
.banner-alert i{color:#fde68a;font-size:15px;flex-shrink:0}
.banner-text{font-size:13px;color:rgba(255,255,255,0.88);flex:1}
.banner-text strong{color:#fde68a}
.banner-cta{padding:6px 16px;border-radius:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;font-size:12px;font-weight:600;cursor:pointer;transition:background 0.15s;text-decoration:none;flex-shrink:0}
.banner-cta:hover{background:rgba(255,255,255,0.25)}

/* ── HERO ── */
.hero{background:linear-gradient(135deg,var(--c800) 0%,var(--c700) 50%,var(--c600) 100%);padding:26px 24px 28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,0.04);top:-200px;right:-100px;pointer-events:none}
.hero::after{content:'';position:absolute;width:250px;height:250px;border-radius:50%;background:rgba(255,255,255,0.03);bottom:-120px;left:100px;pointer-events:none}
.hero-left{position:relative;z-index:1}
.hero-greeting{font-size:21px;font-weight:700;color:#fff;margin-bottom:3px;letter-spacing:-0.3px}
.hero-greeting span{color:var(--c200)}
.hero-sub{font-size:13px;color:rgba(255,255,255,0.55)}
.hero-right{position:relative;z-index:1;display:flex;gap:20px;flex-wrap:wrap}
.hero-pill{background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);border-radius:12px;padding:10px 18px;text-align:center;backdrop-filter:blur(4px)}
.hero-pill-val{font-size:22px;font-weight:700;color:#fff;line-height:1}
.hero-pill-lbl{font-size:10px;color:rgba(255,255,255,0.55);margin-top:2px;text-transform:uppercase;letter-spacing:0.8px}

/* ── MOBILE NAV ── */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--c950);border-top:1px solid rgba(255,255,255,0.08);padding:8px 0 max(8px,env(safe-area-inset-bottom));z-index:200}
.mobile-nav-inner{display:flex;justify-content:space-around}
.mobile-link{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,0.45);font-size:10.5px;text-decoration:none;padding:4px 12px;border-radius:8px;transition:color 0.15s;font-weight:500}
.mobile-link i{font-size:19px}
.mobile-link.active{color:var(--c300)}

/* ── MAIN ── */
.main{padding:24px}

/* ── ALERT ── */
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:22px;display:flex;align-items:center;gap:9px}

/* ── STATS ── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:20px;display:flex;flex-direction:column;gap:14px;position:relative;overflow:hidden;transition:box-shadow 0.2s,transform 0.2s}
.stat-card:hover{box-shadow:0 8px 28px rgba(45,27,14,0.1);transform:translateY(-2px)}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:14px 14px 0 0}
.stat-card.s-blue::before{background:linear-gradient(90deg,#185fa5,#3b82f6)}
.stat-card.s-brown::before{background:linear-gradient(90deg,var(--c700),var(--c400))}
.stat-card.s-amber::before{background:linear-gradient(90deg,#c47c0a,#f59e0b)}
.stat-card.s-purple::before{background:linear-gradient(90deg,#534ab7,#818cf8)}
.stat-top{display:flex;align-items:flex-start;justify-content:space-between}
.stat-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:19px}
.si-blue{background:#e6f1fb;color:#185fa5}
.si-brown{background:#faeeda;color:var(--c600)}
.si-amber{background:#fef3c7;color:#c47c0a}
.si-purple{background:#eeedfe;color:#534ab7}
.stat-badge{font-size:11px;padding:3px 9px;border-radius:20px;font-weight:600}
.sb-red{background:#fef2f2;color:#dc2626}
.sb-green{background:#f0fdf4;color:#16a34a}
.sb-amber{background:#fef3c7;color:#c47c0a}
.stat-num{font-size:30px;font-weight:700;color:var(--txt);line-height:1;letter-spacing:-0.5px}
.stat-label{font-size:12px;color:var(--muted);margin-top:2px;font-weight:500}
.stat-sub{font-size:11px;color:var(--hint);margin-top:2px}

/* ── GRID DE CONTENIDO ── */
.content-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}

/* ── CARDS ── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden}
.card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:14px;font-weight:600;color:var(--txt);display:flex;align-items:center;gap:9px}
.card-title i{font-size:16px;color:var(--c500)}
.card-link{font-size:12px;color:var(--c500);display:flex;align-items:center;gap:4px;text-decoration:none;font-weight:600;transition:color 0.15s}
.card-link:hover{color:var(--c700)}
.card-body{padding:16px 20px}
.card-empty{text-align:center;padding:36px 0;color:var(--muted);font-size:13px}
.card-empty i{font-size:36px;color:var(--border2);display:block;margin-bottom:10px}

/* ── USUARIO ITEMS ── */
.user-item{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:10px;border:1px solid var(--border);margin-bottom:10px;transition:border-color 0.15s,background 0.15s}
.user-item:last-child{margin-bottom:0}
.user-item:hover{background:#faf6f0;border-color:var(--c200)}
.user-avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c900));display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#fff;flex-shrink:0}
.user-info{flex:1;min-width:0}
.user-name{font-size:13px;font-weight:600;color:var(--txt)}
.user-email{font-size:11px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:1px}
.user-meta{display:flex;align-items:center;gap:6px;margin-top:5px;flex-wrap:wrap}
.badge{font-size:10px;padding:2px 9px;border-radius:20px;font-weight:600}
.badge-green{background:#f0fdf4;color:#16a34a}
.badge-amber{background:#fef3c7;color:#c47c0a}
.badge-blue{background:#e6f1fb;color:#185fa5}
.badge-gray{background:#f5f3ef;color:#6b5a3e}
.time-lbl{font-size:10px;color:var(--hint);display:flex;align-items:center;gap:3px}
.user-actions{display:flex;gap:6px;flex-shrink:0}
.btn-approve{width:30px;height:30px;border-radius:8px;border:none;background:#f0fdf4;color:#16a34a;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.15s}
.btn-approve:hover{background:#dcfce7;transform:scale(1.05)}
.btn-reject{width:30px;height:30px;border-radius:8px;border:none;background:#fef2f2;color:#dc2626;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.15s}
.btn-reject:hover{background:#fee2e2;transform:scale(1.05)}
.btn-approve i,.btn-reject i{font-size:13px}

/* ── LOTE ITEMS ── */
.lote-item{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:10px;border:1px solid var(--border);margin-bottom:10px;transition:border-color 0.15s,background 0.15s}
.lote-item:last-child{margin-bottom:0}
.lote-item:hover{background:#faf6f0;border-color:var(--c200)}
.lote-thumb{width:46px;height:46px;border-radius:10px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,var(--c400),var(--c700));display:flex;align-items:center;justify-content:center}
.lote-thumb img{width:100%;height:100%;object-fit:cover}
.lote-thumb i{font-size:18px;color:rgba(255,255,255,0.85)}
.lote-info{flex:1;min-width:0}
.lote-name{font-size:13px;font-weight:600;color:var(--txt)}
.lote-code{font-size:10px;color:var(--hint);text-transform:uppercase;letter-spacing:0.5px;margin-top:1px}
.lote-grower{font-size:11px;color:var(--muted);display:flex;align-items:center;gap:3px;margin-top:3px}
.lote-price-wrap{text-align:right;flex-shrink:0}
.lote-price-val{font-size:13px;font-weight:700;color:var(--c500)}
.lote-price-kg{font-size:10px;color:var(--hint)}

/* ── BOTTOM GRID ── */
.bottom-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
.mini-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:18px 20px}
.mini-title{font-size:13px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:8px;margin-bottom:14px}
.mini-title i{font-size:15px;color:var(--c500)}
.mini-link{display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:10px;border:1px solid var(--border);font-size:12.5px;color:var(--c800);text-decoration:none;transition:all 0.15s;margin-bottom:8px;font-weight:500}
.mini-link:last-child{margin-bottom:0}
.mini-link:hover{background:var(--c50);border-color:var(--c200);transform:translateX(2px)}
.mini-link i{font-size:14px;color:var(--c500)}
.summary-row,.status-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid var(--border);font-size:12.5px}
.summary-row:last-child,.status-row:last-child{border-bottom:none}
.summary-label,.status-label{color:var(--muted)}
.summary-val{font-weight:700;color:var(--txt)}
.status-ok{display:flex;align-items:center;gap:5px;font-size:11px;font-weight:600;color:#16a34a}
.status-dot{width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 2px rgba(34,197,94,0.2);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
.status-time{font-size:11px;color:var(--hint)}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .bottom-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:760px){
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .content-grid{grid-template-columns:1fr}
  .bottom-grid{grid-template-columns:1fr}
}
@media(max-width:640px){
  .nav-links,.nav-username{display:none}
  .mobile-nav{display:block}
  .main{padding:16px;padding-bottom:80px}
  .hero{padding:20px 16px}
  .hero-right{display:none}
  .stats-grid{grid-template-columns:repeat(2,1fr);gap:10px}
  .stat-num{font-size:24px}
  .banner-alert{padding:10px 16px}
}
</style>

<div>

  {{-- NAVBAR --}}
  <nav class="nav">
    <a href="{{ route('admin.dashboard') }}" class="nav-brand">
      <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
      <div>
        <div class="nav-name">CaféTrace</div>
        <div class="nav-sub">Administración</div>
      </div>
    </a>

    <div class="nav-links">
      <a href="{{ route('admin.dashboard') }}" class="nav-link active">
        <i class="fas fa-th-large"></i> Dashboard
      </a>
      <a href="{{ route('admin.usuarios') }}" class="nav-link">
        <i class="fas fa-users"></i> Usuarios
      </a>
      <a href="{{ route('admin.lotes') }}" class="nav-link">
        <i class="fas fa-box"></i> Lotes
      </a>
      <a href="{{ route('admin.transacciones') }}" class="nav-link">
        <i class="fas fa-receipt"></i> Transacciones
      </a>
    </div>

    <div class="nav-right">
      <div class="nav-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
      <span class="nav-username">{{ auth()->user()->name }}</span>
    <a href="{{ route('perfil') }}" title="Mi perfil" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.6);text-decoration:none;font-size:13px;flex-shrink:0;" onmouseover="this.style.background='rgba(255,255,255,0.08)';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='rgba(255,255,255,0.6)'"><i class="fas fa-user-cog"></i></a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">
          <i class="fas fa-sign-out-alt"></i> Salir
        </button>
      </form>
    </div>
  </nav>

  {{-- BANNER PENDIENTES --}}
  @if($usuariosPendientes > 0)
    <div class="banner-alert">
      <i class="fas fa-bell"></i>
      <span class="banner-text">
        <strong>{{ $usuariosPendientes }} {{ $usuariosPendientes == 1 ? 'usuario pendiente' : 'usuarios pendientes' }}</strong>
        de aprobación esperan revisión
      </span>
      <a href="{{ route('admin.usuarios') }}" class="banner-cta">Revisar ahora</a>
    </div>
  @endif

  {{-- HERO --}}
  <div class="hero">
    <div class="hero-left">
      <div class="hero-greeting">Hola, <span>{{ auth()->user()->name }}</span></div>
      <div class="hero-sub">Panel de control · {{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</div>
    </div>
    <div class="hero-right">
      <div class="hero-pill">
        <div class="hero-pill-val">{{ $totalUsuarios }}</div>
        <div class="hero-pill-lbl">Usuarios</div>
      </div>
      <div class="hero-pill">
        <div class="hero-pill-val">{{ $totalLotes }}</div>
        <div class="hero-pill-lbl">Lotes</div>
      </div>
      <div class="hero-pill">
        <div class="hero-pill-val">{{ $totalTransacciones }}</div>
        <div class="hero-pill-lbl">Transacciones</div>
      </div>
    </div>
  </div>

  {{-- MOBILE NAV --}}
  <div class="mobile-nav">
    <div class="mobile-nav-inner">
      <a href="{{ route('admin.dashboard') }}" class="mobile-link active">
        <i class="fas fa-th-large"></i><span>Dashboard</span>
      </a>
      <a href="{{ route('admin.usuarios') }}" class="mobile-link">
        <i class="fas fa-users"></i><span>Usuarios</span>
      </a>
      <a href="{{ route('admin.lotes') }}" class="mobile-link">
        <i class="fas fa-box"></i><span>Lotes</span>
      </a>
      <a href="{{ route('admin.transacciones') }}" class="mobile-link">
        <i class="fas fa-receipt"></i><span>Transacciones</span>
      </a>
    </div>
  </div>

  <div class="main">

    @if(session('success'))
      <div class="alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
      </div>
    @endif

    {{-- STATS --}}
    <div class="stats-grid">

      <div class="stat-card s-blue">
        <div class="stat-top">
          <div class="stat-icon si-blue"><i class="fas fa-users"></i></div>
          @if($usuariosPendientes > 0)
            <span class="stat-badge sb-red">{{ $usuariosPendientes }} pendientes</span>
          @else
            <span class="stat-badge sb-green">Todos activos</span>
          @endif
        </div>
        <div>
          <div class="stat-num">{{ $totalUsuarios }}</div>
          <div class="stat-label">Total usuarios</div>
          <div class="stat-sub">{{ $totalCaficultores }} caficultores · {{ $totalCompradores }} compradores</div>
        </div>
      </div>

      <div class="stat-card s-brown">
        <div class="stat-top">
          <div class="stat-icon si-brown"><i class="fas fa-box-open"></i></div>
          <span class="stat-badge sb-green">{{ $lotesDisponibles }} activos</span>
        </div>
        <div>
          <div class="stat-num">{{ $totalLotes }}</div>
          <div class="stat-label">Total lotes</div>
          <div class="stat-sub">{{ $lotesDisponibles }} disponibles en mercado</div>
        </div>
      </div>

      <div class="stat-card s-amber">
        <div class="stat-top">
          <div class="stat-icon si-amber"><i class="fas fa-weight-hanging"></i></div>
          <span class="stat-badge sb-amber">
            @if($totalKgRegistrados > 0){{ round(($totalKgDisponibles / $totalKgRegistrados) * 100) }}%@else 0%@endif disp.
          </span>
        </div>
        <div>
          <div class="stat-num">{{ number_format($totalKgRegistrados, 0) }}</div>
          <div class="stat-label">Kg registrados</div>
          <div class="stat-sub">{{ number_format($totalKgDisponibles, 0) }} kg disponibles</div>
        </div>
      </div>

      <div class="stat-card s-purple">
        <div class="stat-top">
          <div class="stat-icon si-purple"><i class="fas fa-exchange-alt"></i></div>
        </div>
        <div>
          <div class="stat-num">{{ $totalTransacciones }}</div>
          <div class="stat-label">Transacciones</div>
          <div class="stat-sub">${{ number_format($comisionesTotales, 0) }} en comisiones</div>
        </div>
      </div>

    </div>

    {{-- USUARIOS PENDIENTES + ÚLTIMOS LOTES --}}
    <div class="content-grid">

      <div class="card">
        <div class="card-header">
          <span class="card-title"><i class="fas fa-user-check"></i> Usuarios pendientes</span>
          <a href="{{ route('admin.usuarios') }}" class="card-link">
            Ver todos <i class="fas fa-arrow-right" style="font-size:10px"></i>
          </a>
        </div>
        <div class="card-body">
          @if($usuariosPendientesLista->count() > 0)
            @foreach($usuariosPendientesLista as $usuario)
              <div class="user-item">
                <div class="user-avatar">{{ substr($usuario->name, 0, 1) }}</div>
                <div class="user-info">
                  <div class="user-name">{{ $usuario->name }}</div>
                  <div class="user-email">{{ $usuario->email }}</div>
                  <div class="user-meta">
                    @if($usuario->role)
                      @php $rol = strtolower($usuario->role->nombre); @endphp
                      <span class="badge {{ $rol === 'caficultor' ? 'badge-green' : ($rol === 'comprador' ? 'badge-amber' : 'badge-blue') }}">
                        {{ ucfirst($usuario->role->nombre) }}
                      </span>
                    @else
                      <span class="badge badge-gray">Sin rol</span>
                    @endif
                    <span class="time-lbl"><i class="fas fa-clock"></i> {{ $usuario->created_at->diffForHumans() }}</span>
                  </div>
                </div>
                <div class="user-actions">
                  <form method="POST" action="{{ route('admin.usuarios.aprobar', $usuario->id) }}"
                        data-confirm="¿Aprobar la cuenta de {{ $usuario->name }}? Tendrá acceso completo a la plataforma."
                        data-confirm-title="Aprobar usuario"
                        data-confirm-type="success"
                        data-confirm-btn="Sí, aprobar">
                    @csrf
                    <button type="submit" class="btn-approve" title="Aprobar">
                      <i class="fas fa-check"></i>
                    </button>
                  </form>
                  <form method="POST" action="{{ route('admin.usuarios.rechazar', $usuario->id) }}"
                        data-confirm="¿Rechazar la cuenta de {{ $usuario->name }}? No podrá acceder a la plataforma."
                        data-confirm-title="Rechazar usuario"
                        data-confirm-type="danger"
                        data-confirm-btn="Sí, rechazar">
                    @csrf
                    <button type="submit" class="btn-reject" title="Rechazar">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                </div>
              </div>
            @endforeach
          @else
            <div class="card-empty">
              <i class="fas fa-check-circle"></i>
              No hay usuarios pendientes
            </div>
          @endif
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <span class="card-title"><i class="fas fa-coffee"></i> Últimos lotes</span>
          <a href="{{ route('admin.lotes') }}" class="card-link">
            Ver todos <i class="fas fa-arrow-right" style="font-size:10px"></i>
          </a>
        </div>
        <div class="card-body">
          @if($ultimosLotes->count() > 0)
            @foreach($ultimosLotes as $lote)
              <div class="lote-item">
                <div class="lote-thumb">
                  @if($lote->imagenes->first())
                    <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="{{ $lote->codigo_lote }}">
                  @else
                    <i class="fas fa-coffee"></i>
                  @endif
                </div>
                <div class="lote-info">
                  <div class="lote-name">{{ $lote->variedad }}</div>
                  <div class="lote-code">{{ $lote->codigo_lote }}</div>
                  @if($lote->caficultor)
                    <div class="lote-grower"><i class="fas fa-user" style="font-size:10px"></i> {{ $lote->caficultor->name }}</div>
                  @endif
                </div>
                <div class="lote-price-wrap">
                  <div class="lote-price-val">${{ number_format($lote->precio_por_kg, 0) }}/kg</div>
                  <div class="lote-price-kg">{{ number_format($lote->peso_disponible, 0) }} kg disp.</div>
                </div>
              </div>
            @endforeach
          @else
            <div class="card-empty">
              <i class="fas fa-box-open"></i>
              No hay lotes registrados
            </div>
          @endif
        </div>
      </div>

    </div>

    {{-- ACCESO RÁPIDO + RESUMEN + ESTADO --}}
    <div class="bottom-grid">

      <div class="mini-card">
        <div class="mini-title"><i class="fas fa-bolt"></i> Acceso rápido</div>
        <a href="{{ route('admin.usuarios') }}" class="mini-link">
          <i class="fas fa-users"></i> Gestionar usuarios
        </a>
        <a href="{{ route('admin.lotes') }}" class="mini-link">
          <i class="fas fa-box"></i> Gestionar lotes
        </a>
        <a href="{{ route('admin.transacciones') }}" class="mini-link">
          <i class="fas fa-receipt"></i> Ver transacciones
        </a>
      </div>

      <div class="mini-card">
        <div class="mini-title"><i class="fas fa-chart-bar"></i> Resumen</div>
        <div class="summary-row">
          <span class="summary-label">Caficultores</span>
          <span class="summary-val">{{ $totalCaficultores }}</span>
        </div>
        <div class="summary-row">
          <span class="summary-label">Compradores</span>
          <span class="summary-val">{{ $totalCompradores }}</span>
        </div>
        <div class="summary-row">
          <span class="summary-label">Lotes disponibles</span>
          <span class="summary-val">{{ $lotesDisponibles }}</span>
        </div>
        <div class="summary-row">
          <span class="summary-label">Pendientes de aprobación</span>
          <span class="summary-val" style="{{ $usuariosPendientes > 0 ? 'color:#dc2626' : '' }}">{{ $usuariosPendientes }}</span>
        </div>
        <div class="summary-row">
          <span class="summary-label">Ingresos totales</span>
          <span class="summary-val">${{ number_format($ingresosTotales, 0) }}</span>
        </div>
      </div>

      <div class="mini-card">
        <div class="mini-title"><i class="fas fa-server"></i> Estado del sistema</div>
        <div class="status-row">
          <span class="status-label">Base de datos</span>
          <span class="status-ok"><span class="status-dot"></span> Activa</span>
        </div>
        <div class="status-row">
          <span class="status-label">Servidor</span>
          <span class="status-ok"><span class="status-dot"></span> Online</span>
        </div>
        <div class="status-row">
          <span class="status-label">Última actualización</span>
          <span class="status-time">{{ now()->format('d/m/Y H:i') }}</span>
        </div>
      </div>

    </div>

  </div>
</div>

@endsection
