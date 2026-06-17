@extends('layouts.app')

@section('title', 'Marketplace · CaféTrace')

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
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 14px rgba(0,0,0,0.35)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase}
.nav-links{display:flex;gap:2px}
.nav-link{display:flex;align-items:center;gap:7px;padding:8px 14px;border-radius:9px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;font-weight:500}
.nav-link:hover{background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.9)}
.nav-link.active{background:rgba(217,119,6,0.15);color:var(--c300)}
.nav-right{display:flex;align-items:center;gap:10px}
.nav-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;border:2px solid rgba(245,158,11,0.2)}
.nav-username{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500}
.nav-cart{position:relative;display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;background:rgba(217,119,6,0.18);border:1px solid rgba(217,119,6,0.3);color:var(--c300);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.nav-cart:hover{background:rgba(217,119,6,0.28)}
.cart-badge{position:absolute;top:-7px;right:-7px;background:#dc2626;color:#fff;font-size:10px;font-weight:700;width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid var(--c950)}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MOBILE NAV */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--c950);border-top:1px solid rgba(255,255,255,0.08);padding:8px 0 max(8px,env(safe-area-inset-bottom));z-index:200}
.mobile-nav-inner{display:flex;justify-content:space-around}
.mobile-link{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,0.45);font-size:10.5px;text-decoration:none;padding:4px 10px;transition:color 0.15s;font-weight:500;position:relative}
.mobile-link i{font-size:19px}
.mobile-link.active{color:var(--c300)}
.mobile-badge{position:absolute;top:0;right:4px;background:#dc2626;color:#fff;font-size:8px;font-weight:700;width:14px;height:14px;border-radius:50%;display:flex;align-items:center;justify-content:center}

/* LAYOUT */
.layout{display:flex;gap:20px;padding:24px}

/* SIDEBAR */
.sidebar{width:250px;flex-shrink:0}
.filter-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px;position:sticky;top:16px}
.filter-title{font-size:14px;font-weight:800;color:var(--txt);display:flex;align-items:center;gap:9px;margin-bottom:18px;letter-spacing:-0.1px}
.filter-title i{color:var(--c500);font-size:15px}
.filter-group{margin-bottom:14px}
.filter-group:last-of-type{margin-bottom:18px}
.filter-label{font-size:11.5px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:5px;margin-bottom:7px}
.filter-label i{font-size:12px;color:var(--c500)}
.filter-input{width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:12.5px;color:var(--txt);background:#fff;outline:none;transition:border-color 0.15s,box-shadow 0.15s;font-family:inherit}
.filter-input:focus{border-color:var(--c400);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.filter-input:hover:not(:focus){border-color:var(--c300)}
.filter-row{display:flex;gap:7px}
.filter-row .filter-input{flex:1}
.check-item{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:9px;cursor:pointer;transition:background 0.12s;margin-bottom:4px;border:1.5px solid transparent}
.check-item:hover{background:var(--c50);border-color:var(--c100)}
.check-item input[type=checkbox]{accent-color:var(--c500);width:15px;height:15px;flex-shrink:0;cursor:pointer}
.check-item span{font-size:12.5px;color:var(--txt);font-weight:500}
.filter-divider{height:1px;background:var(--border);margin:16px 0}
.btn-buscar{width:100%;padding:11px;border-radius:10px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;margin-bottom:8px;box-shadow:0 2px 10px rgba(107,47,6,0.25)}
.btn-buscar:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}
.btn-limpiar{display:block;width:100%;padding:10px;border-radius:10px;background:var(--surface);border:1.5px solid var(--border);color:var(--muted);font-size:12.5px;font-weight:600;text-align:center;text-decoration:none;transition:all 0.15s}
.btn-limpiar:hover{background:var(--bg);border-color:var(--border2)}

/* CONTENT */
.content{flex:1;min-width:0}
.content-header{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:16px 20px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.content-title{font-size:16px;font-weight:800;color:var(--txt);letter-spacing:-0.2px}
.content-sub{font-size:12px;color:var(--hint);margin-top:2px;font-weight:500}
.sort-wrap{display:flex;align-items:center;gap:8px}
.sort-label{font-size:12px;color:var(--muted);font-weight:600}
.sort-select{padding:8px 12px;border:1.5px solid var(--border);border-radius:9px;font-size:12.5px;color:var(--txt);background:#fff;font-family:inherit;outline:none;cursor:pointer;transition:border-color 0.15s}
.sort-select:focus{border-color:var(--c400)}

/* LOTES GRID */
.lotes-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:18px}
.lote-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all 0.22s;display:flex;flex-direction:column}
.lote-card:hover{box-shadow:0 10px 36px rgba(45,27,14,0.12);transform:translateY(-4px);border-color:var(--c200)}
.lote-img{height:148px;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--c800),var(--c600));flex-shrink:0}
.lote-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;transition:transform 0.35s}
.lote-card:hover .lote-img img{transform:scale(1.06)}
.lote-img i{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:40px;color:rgba(255,255,255,0.12)}
.lote-img::after{content:'';position:absolute;bottom:0;left:0;right:0;height:40px;background:linear-gradient(to top,rgba(30,14,5,0.4),transparent);pointer-events:none}
.badge-org{position:absolute;top:9px;right:9px;background:rgba(30,14,5,0.78);color:#fde68a;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;backdrop-filter:blur(4px);z-index:1;border:1px solid rgba(253,230,138,0.25)}
.badge-justo{position:absolute;top:9px;left:9px;background:rgba(12,30,80,0.78);color:#bae6fd;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;backdrop-filter:blur(4px);z-index:1}
.lote-body{padding:14px 15px;display:flex;flex-direction:column;flex:1}
.lote-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.lote-code{font-size:10px;color:var(--hint);text-transform:uppercase;letter-spacing:1px;font-weight:700}
.lote-score{font-size:11px;color:var(--c400);display:flex;align-items:center;gap:3px;font-weight:700}
.lote-variedad{font-size:14px;font-weight:800;color:var(--txt);margin-bottom:4px;letter-spacing:-0.2px}
.lote-producer{font-size:11.5px;color:var(--muted);display:flex;align-items:center;gap:4px;margin-bottom:9px;padding-bottom:9px;border-bottom:1px solid var(--border);font-weight:500}
.lote-producer i{font-size:11px;color:var(--c400)}
.lote-detail{display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--muted);margin-bottom:4px;font-weight:500}
.lote-detail i{font-size:11px;color:var(--c400);width:12px;text-align:center;flex-shrink:0}
.lote-footer{display:flex;align-items:center;justify-content:space-between;padding-top:11px;border-top:1px solid var(--border);margin-top:auto}
.price-lbl{font-size:10px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px}
.price-val{font-size:18px;font-weight:800;color:var(--c500);letter-spacing:-0.3px}
.btn-ver{display:flex;align-items:center;gap:5px;padding:8px 14px;border-radius:9px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:12px;font-weight:700;text-decoration:none;transition:all 0.18s;box-shadow:0 2px 8px rgba(107,47,6,0.25)}
.btn-ver:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* EMPTY */
.empty-state{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:52px 20px;text-align:center}
.empty-state .ei{width:64px;height:64px;border-radius:50%;background:var(--c50);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;color:var(--c400)}
.empty-title{font-size:16px;font-weight:800;color:var(--txt);margin-bottom:6px}
.empty-sub{font-size:13px;color:var(--muted);margin-bottom:20px;line-height:1.6}
.btn-reset{display:inline-flex;align-items:center;gap:7px;padding:11px 22px;border-radius:11px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.18s}
.btn-reset:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* PAGINATION */
.pagination-wrap{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:14px 20px}

@media(max-width:1100px){.lotes-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:900px){.layout{flex-direction:column;padding:16px}.sidebar{width:100%;position:static}.filter-card{position:static}}
@media(max-width:640px){
  .nav-links,.nav-username{display:none}
  .mobile-nav{display:block}
  .layout{padding:16px;padding-bottom:80px}
  .lotes-grid{grid-template-columns:1fr 1fr;gap:12px}
}
@media(max-width:400px){.lotes-grid{grid-template-columns:1fr}}
</style>

<div>
<nav class="nav">
  <a href="{{ route('comprador.dashboard') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Marketplace</div></div>
  </a>
  <div class="nav-links">
    <a href="{{ route('comprador.dashboard') }}" class="nav-link"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="{{ route('comprador.marketplace') }}" class="nav-link active"><i class="fas fa-store"></i> Marketplace</a>
    <a href="{{ route('comprador.mis-compras') }}" class="nav-link"><i class="fas fa-shopping-bag"></i> Mis compras</a>
  </div>
  <div class="nav-right">
    <a href="{{ route('comprador.carrito') }}" class="nav-cart">
      <i class="fas fa-shopping-cart"></i> Carrito
    </a>
    <div class="nav-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
    <span class="nav-username">{{ auth()->user()->name }}</span>
    <a href="{{ route('perfil') }}" title="Mi perfil" style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.6);text-decoration:none;font-size:13px;flex-shrink:0;" onmouseover="this.style.background='rgba(255,255,255,0.08)';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='rgba(255,255,255,0.6)'"><i class="fas fa-user-cog"></i></a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="mobile-nav"><div class="mobile-nav-inner">
  <a href="{{ route('comprador.dashboard') }}" class="mobile-link"><i class="fas fa-th-large"></i><span>Inicio</span></a>
  <a href="{{ route('comprador.marketplace') }}" class="mobile-link active"><i class="fas fa-store"></i><span>Marketplace</span></a>
  <a href="{{ route('comprador.mis-compras') }}" class="mobile-link"><i class="fas fa-shopping-bag"></i><span>Compras</span></a>
  <a href="{{ route('comprador.carrito') }}" class="mobile-link"><i class="fas fa-shopping-cart"></i><span>Carrito</span></a>
</div></div>

<div class="layout">
  {{-- SIDEBAR FILTROS --}}
  <div class="sidebar">
    <div class="filter-card">
      <div class="filter-title"><i class="fas fa-filter"></i> Filtros</div>
      <form method="GET" action="{{ route('comprador.marketplace') }}">
        <div class="filter-group">
          <div class="filter-label"><i class="fas fa-search"></i> Buscar</div>
          <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Código, variedad..." class="filter-input">
        </div>
        <div class="filter-group">
          <div class="filter-label"><i class="fas fa-coffee"></i> Variedad</div>
          <select name="variedad" class="filter-input">
            <option value="">Todas las variedades</option>
            @foreach($variedades as $v)
              <option value="{{ $v }}" {{ request('variedad') == $v ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
          </select>
        </div>
        <div class="filter-group">
          <div class="filter-label"><i class="fas fa-dollar-sign"></i> Precio por kg</div>
          <div class="filter-row">
            <input type="number" name="precio_min" value="{{ request('precio_min') }}" placeholder="Mín" class="filter-input">
            <input type="number" name="precio_max" value="{{ request('precio_max') }}" placeholder="Máx" class="filter-input">
          </div>
        </div>
        <div class="filter-group">
          <div class="filter-label"><i class="fas fa-mountain"></i> Altura mínima</div>
          <input type="number" name="altura_min" value="{{ request('altura_min') }}" placeholder="Ej: 1500 msnm" class="filter-input">
        </div>
        <div class="filter-group">
          <div class="filter-label"><i class="fas fa-map-marker-alt"></i> Municipio (Nte. de Santander)</div>
          <select name="municipio" class="filter-input">
            <option value="">Todos los municipios</option>
            @foreach($municipios as $m)
              <option value="{{ $m }}" {{ request('municipio') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
          </select>
        </div>
        <div class="filter-group">
          <div class="filter-label"><i class="fas fa-certificate"></i> Certificaciones</div>
          <label class="check-item">
            <input type="checkbox" name="organico" value="1" {{ request('organico') ? 'checked' : '' }}>
            <span>Café Orgánico</span>
          </label>
          <label class="check-item">
            <input type="checkbox" name="comercio_justo" value="1" {{ request('comercio_justo') ? 'checked' : '' }}>
            <span>Comercio Justo</span>
          </label>
        </div>
        <div class="filter-divider"></div>
        <button type="submit" class="btn-buscar"><i class="fas fa-search"></i> Aplicar filtros</button>
        <a href="{{ route('comprador.marketplace') }}" class="btn-limpiar"><i class="fas fa-redo"></i> Limpiar todo</a>
      </form>
    </div>
  </div>

  {{-- CONTENIDO --}}
  <div class="content">
    <div class="content-header">
      <div>
        <div class="content-title">Lotes disponibles</div>
        <div class="content-sub">{{ $lotes->total() }} {{ $lotes->total() == 1 ? 'lote encontrado' : 'lotes encontrados' }}</div>
      </div>
      <div class="sort-wrap">
        <span class="sort-label">Ordenar:</span>
        <select class="sort-select" onchange="window.location.href=this.value">
          <option value="{{ route('comprador.marketplace', array_merge(request()->except('orden'), ['orden' => 'reciente'])) }}" {{ request('orden','reciente')=='reciente' ? 'selected' : '' }}>Más reciente</option>
          <option value="{{ route('comprador.marketplace', array_merge(request()->except('orden'), ['orden' => 'precio_asc'])) }}" {{ request('orden')=='precio_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
          <option value="{{ route('comprador.marketplace', array_merge(request()->except('orden'), ['orden' => 'precio_desc'])) }}" {{ request('orden')=='precio_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
          <option value="{{ route('comprador.marketplace', array_merge(request()->except('orden'), ['orden' => 'altura_desc'])) }}" {{ request('orden')=='altura_desc' ? 'selected' : '' }}>Mayor altitud</option>
        </select>
      </div>
    </div>

    @if($lotes->count() > 0)
      <div class="lotes-grid">
        @foreach($lotes as $lote)
        <div class="lote-card">
          <div class="lote-img">
            @if($lote->imagenes->first())
              <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="{{ $lote->codigo_lote }}">
            @else
              <i class="fas fa-coffee"></i>
            @endif
            @if($lote->es_organico)<span class="badge-org"><i class="fas fa-leaf"></i> Orgánico</span>@endif
            @if($lote->comercio_justo)<span class="badge-justo"><i class="fas fa-handshake"></i> C. Justo</span>@endif
          </div>
          <div class="lote-body">
            <div class="lote-meta">
              <span class="lote-code">{{ $lote->codigo_lote }}</span>
              @if($lote->puntaje_calidad)<span class="lote-score"><i class="fas fa-star"></i> {{ $lote->puntaje_calidad }}/100</span>@endif
            </div>
            <div class="lote-variedad">{{ $lote->variedad }}</div>
            <div class="lote-producer"><i class="fas fa-user-circle"></i> {{ $lote->caficultor->name }}</div>
            <div class="lote-detail" style="font-weight:600;color:var(--c700);">
              <i class="fas fa-home"></i>
              {{ $lote->caficultor->nombre_finca ?? 'Finca no especificada' }}
            </div>
            <div class="lote-detail">
              <i class="fas fa-map-marker-alt"></i>
              @if($lote->caficultor->municipio || $lote->caficultor->departamento)
                {{ implode(', ', array_filter([$lote->caficultor->municipio, $lote->caficultor->departamento])) }}
              @else
                Ubicación no especificada
              @endif
            </div>
            <div class="lote-detail"><i class="fas fa-weight-hanging"></i> {{ number_format($lote->peso_disponible, 0) }} kg disponibles</div>
            <div class="lote-detail"><i class="fas fa-mountain"></i> {{ number_format($lote->altura_msnm, 0) }} msnm</div>
            <div class="lote-footer">
              <div><div class="price-lbl">Precio/kg</div><div class="price-val">${{ number_format($lote->precio_por_kg, 0) }}</div></div>
              <a href="{{ route('comprador.lote.ver', $lote->id) }}" class="btn-ver"><i class="fas fa-eye"></i> Ver</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <div class="pagination-wrap">{{ $lotes->appends(request()->except('page'))->links() }}</div>
    @else
      <div class="empty-state">
        <div class="ei"><i class="fas fa-search"></i></div>
        <div class="empty-title">No se encontraron lotes</div>
        <div class="empty-sub">Intenta ajustar o limpiar los filtros de búsqueda para ver más resultados.</div>
        <a href="{{ route('comprador.marketplace') }}" class="btn-reset"><i class="fas fa-store"></i> Ver todos los lotes</a>
      </div>
    @endif
  </div>
</div>
</div>
@endsection
