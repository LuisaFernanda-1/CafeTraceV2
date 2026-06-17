@extends('layouts.app')

@section('title', 'Mi Carrito · CaféTrace')

@section('content')
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
  --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
  --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
  --bg:#f5f0ea;--surface:#fff;--border:#e8e0d6;--border2:#d6cab8;
  --txt:#1e130a;--muted:#7c5a3c;--hint:#b8967a;
}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--txt)}

/* NAV */
.nav{background:var(--c950);height:62px;padding:0 28px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 20px rgba(0,0,0,0.4)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9px;color:rgba(255,255,255,0.35);letter-spacing:2px;text-transform:uppercase;margin-top:1px}
.nav-actions{display:flex;align-items:center;gap:8px}
.btn-back{display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:600;color:rgba(255,255,255,0.75);background:rgba(255,255,255,0.08);text-decoration:none;transition:all 0.15s;border:1px solid rgba(255,255,255,0.12)}
.btn-back:hover{background:rgba(255,255,255,0.15);color:#fff}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.12);background:transparent;color:rgba(255,255,255,0.45);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* LAYOUT */
.main{padding:28px;max-width:1080px;margin:0 auto}
.page-header{margin-bottom:24px}
.page-title{font-size:22px;font-weight:800;color:var(--txt);letter-spacing:-0.4px}
.page-sub{font-size:13px;color:var(--muted);margin-top:3px}
.layout{display:grid;grid-template-columns:1fr 300px;gap:22px;align-items:start}

/* ITEMS */
.items-card{background:var(--surface);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.05)}
.items-header{padding:18px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.items-header-left{display:flex;align-items:center;gap:10px}
.cart-icon-wrap{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--c700),var(--c500));display:flex;align-items:center;justify-content:center}
.cart-icon-wrap i{color:#fff;font-size:14px}
.items-title{font-size:15px;font-weight:800;color:var(--txt);letter-spacing:-0.2px}
.items-count{font-size:12px;color:var(--muted);margin-top:1px;font-weight:500}

.item{padding:20px 24px;border-bottom:1px solid var(--border);display:grid;grid-template-columns:80px 1fr auto;gap:18px;align-items:start;transition:background 0.15s}
.item:last-child{border-bottom:none}
.item:hover{background:#fdf9f5}

.item-thumb{width:80px;height:80px;border-radius:14px;overflow:hidden;flex-shrink:0;background:linear-gradient(145deg,var(--c700),var(--c950));display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(107,47,6,0.2)}
.item-thumb img{width:100%;height:100%;object-fit:cover}
.item-thumb i{font-size:26px;color:rgba(255,255,255,0.2)}

.item-body{}
.item-top{display:flex;flex-direction:column;gap:2px;margin-bottom:12px}
.item-variedad{font-size:15px;font-weight:800;color:var(--txt);letter-spacing:-0.2px}
.item-meta{display:flex;align-items:center;gap:10px;margin-top:4px;flex-wrap:wrap}
.badge-code{display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:6px;background:var(--c50);border:1px solid var(--c100);font-size:10px;font-weight:700;color:var(--c600);letter-spacing:0.5px;text-transform:uppercase}
.badge-producer{display:inline-flex;align-items:center;gap:4px;font-size:11.5px;color:var(--muted);font-weight:500}
.badge-producer i{font-size:10.5px;color:var(--c400)}

.qty-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.qty-label{font-size:11.5px;font-weight:600;color:var(--muted)}
.qty-controls{display:flex;align-items:center;border:1.5px solid var(--border);border-radius:10px;overflow:hidden;background:var(--bg)}
.qty-btn{width:32px;height:32px;border:none;background:transparent;cursor:pointer;font-size:14px;color:var(--muted);display:flex;align-items:center;justify-content:center;transition:all 0.12s;font-family:inherit}
.qty-btn:hover{background:var(--c100);color:var(--c700)}
.qty-input{width:58px;height:32px;border:none;border-left:1.5px solid var(--border);border-right:1.5px solid var(--border);background:var(--surface);text-align:center;font-size:13px;font-weight:700;color:var(--txt);font-family:inherit;outline:none}
.qty-input::-webkit-inner-spin-button,.qty-input::-webkit-outer-spin-button{-webkit-appearance:none}
.qty-disponible{font-size:11px;color:var(--hint);margin-top:6px;display:flex;align-items:center;gap:4px;font-weight:500}
.qty-disponible i{font-size:10px;color:var(--c400)}
.qty-disponible strong{color:var(--c600);font-weight:700}
.qty-unit{font-size:11.5px;color:var(--hint);font-weight:600}
.btn-update{display:flex;align-items:center;gap:5px;padding:0 12px;height:32px;border-radius:9px;background:var(--c50);border:1.5px solid var(--c200);color:var(--c600);font-size:11.5px;font-weight:700;cursor:pointer;font-family:inherit;transition:all 0.15s;white-space:nowrap}
.btn-update:hover{background:var(--c100);border-color:var(--c300);color:var(--c700)}

.item-price-row{display:flex;align-items:center;gap:12px;margin-top:10px}
.unit-price{font-size:11.5px;color:var(--hint);font-weight:500}
.unit-price strong{color:var(--muted);font-weight:700}
.subtotal{font-size:18px;font-weight:800;color:var(--c600);letter-spacing:-0.3px}

.btn-del{background:none;border:none;cursor:pointer;padding:8px;transition:all 0.15s;border-radius:9px;color:var(--hint);font-size:14px;flex-shrink:0;margin-top:2px}
.btn-del:hover{color:#dc2626;background:#fff0f0}

/* RESUMEN */
.resumen-card{background:var(--surface);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.05);position:sticky;top:16px}
.resumen-header{padding:18px 22px;border-bottom:1px solid var(--border);background:linear-gradient(135deg,var(--c950),var(--c800))}
.resumen-header-title{font-size:14px;font-weight:800;color:#fff;letter-spacing:-0.2px}
.resumen-header-sub{font-size:11px;color:rgba(255,255,255,0.45);margin-top:2px}
.resumen-body{padding:20px 22px}
.resumen-row{display:flex;justify-content:space-between;align-items:center;font-size:13px;margin-bottom:11px}
.resumen-row-label{color:var(--muted);font-weight:500}
.resumen-row-val{font-weight:700;color:var(--txt)}
.resumen-row-val.accent{color:var(--c500)}
.resumen-divider{height:1px;background:var(--border);margin:14px 0}
.resumen-total{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:22px}
.resumen-total-label{font-size:13px;font-weight:700;color:var(--txt)}
.resumen-total-note{font-size:10.5px;color:var(--hint);margin-top:2px}
.resumen-total-val{font-size:28px;font-weight:900;color:var(--c700);letter-spacing:-0.8px;line-height:1}

.btn-checkout{display:flex;align-items:center;justify-content:center;gap:9px;width:100%;padding:15px;border-radius:13px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:14px;font-weight:700;text-decoration:none;transition:all 0.18s;margin-bottom:10px;box-shadow:0 4px 18px rgba(107,47,6,0.35);letter-spacing:-0.1px}
.btn-checkout:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 6px 24px rgba(107,47,6,0.45);color:#fff}
.btn-seguir{display:flex;align-items:center;justify-content:center;gap:7px;width:100%;padding:12px;border-radius:12px;background:transparent;border:1.5px solid var(--border);color:var(--muted);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.btn-seguir:hover{background:var(--bg);border-color:var(--border2);color:var(--txt)}

.trust-row{display:flex;align-items:center;justify-content:center;gap:5px;margin-top:14px;font-size:11px;color:var(--hint);font-weight:500}
.trust-row i{font-size:10px;color:var(--c400)}

/* EMPTY */
.empty-wrap{display:flex;align-items:center;justify-content:center;min-height:60vh}
.empty{background:var(--surface);border:1px solid var(--border);border-radius:24px;padding:60px 32px;text-align:center;max-width:420px;width:100%;box-shadow:0 2px 12px rgba(0,0,0,0.05)}
.empty-icon{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--c100),var(--c50));border:2px solid var(--c200);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;color:var(--c400)}
.empty-title{font-size:19px;font-weight:800;color:var(--txt);margin-bottom:8px;letter-spacing:-0.3px}
.empty-sub{font-size:13px;color:var(--muted);margin-bottom:28px;line-height:1.7}
.btn-mkt{display:inline-flex;align-items:center;gap:8px;padding:13px 28px;border-radius:13px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13.5px;font-weight:700;text-decoration:none;transition:all 0.18s;box-shadow:0 4px 18px rgba(107,47,6,0.3)}
.btn-mkt:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

@media(max-width:760px){
  .layout{grid-template-columns:1fr}
  .main{padding:16px}
  .item{grid-template-columns:68px 1fr auto;gap:14px;padding:16px}
  .item-thumb{width:68px;height:68px}
  .resumen-card{position:static}
}
</style>

<div>
<nav class="nav">
  <a href="{{ route('comprador.marketplace') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div>
      <div class="nav-name">CaféTrace</div>
      <div class="nav-sub">Carrito de compras</div>
    </div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('comprador.marketplace') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Marketplace</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="main">
  @if($items->count() > 0)

    <div class="page-header">
      <div class="page-title">Mi carrito</div>
      <div class="page-sub">{{ $items->count() }} {{ $items->count() == 1 ? 'lote seleccionado' : 'lotes seleccionados' }} · {{ number_format($items->sum('cantidad_kg'), 2) }} kg en total</div>
    </div>

    <div class="layout">

      {{-- LISTA DE ITEMS --}}
      <div class="items-card">
        <div class="items-header">
          <div class="items-header-left">
            <div class="cart-icon-wrap"><i class="fas fa-shopping-cart"></i></div>
            <div>
              <div class="items-title">Productos seleccionados</div>
              <div class="items-count">{{ $items->count() }} {{ $items->count() == 1 ? 'lote' : 'lotes' }}</div>
            </div>
          </div>
        </div>

        @foreach($items as $item)
        <div class="item">
          {{-- Imagen --}}
          <div class="item-thumb">
            @if($item->lote->imagenes->first())
              <img src="{{ asset('storage/'.$item->lote->imagenes->first()->ruta_imagen) }}" alt="{{ $item->lote->variedad }}">
            @else
              <i class="fas fa-coffee"></i>
            @endif
          </div>

          {{-- Info --}}
          <div class="item-body">
            <div class="item-top">
              <div class="item-variedad">{{ $item->lote->variedad }}</div>
              <div class="item-meta">
                <span class="badge-code"><i class="fas fa-tag"></i> {{ $item->lote->codigo_lote }}</span>
                <span class="badge-producer"><i class="fas fa-user-circle"></i> {{ $item->lote->caficultor->name }}</span>
              </div>
            </div>

            <form method="POST" action="{{ route('comprador.carrito.actualizar', $item->id) }}">
              @csrf @method('PUT')
              @php $maxKg = $item->lote->peso_disponible + $item->cantidad_kg; @endphp
              <div class="qty-row">
                <span class="qty-label">Cantidad:</span>
                <div class="qty-controls">
                  <button type="button" class="qty-btn" onclick="adjustQty(this,-1)"><i class="fas fa-minus"></i></button>
                  <input type="number" name="cantidad_kg" value="{{ $item->cantidad_kg }}"
                         min="0.01" max="{{ $maxKg }}" step="0.01"
                         class="qty-input" oninput="updateDisponible(this)">
                  <button type="button" class="qty-btn" onclick="adjustQty(this,1)"><i class="fas fa-plus"></i></button>
                </div>
                <span class="qty-unit">kg</span>
                <button type="submit" class="btn-update"><i class="fas fa-check"></i> Actualizar</button>
              </div>
              <div class="qty-disponible">
                <i class="fas fa-info-circle"></i>
                Disponible: <strong class="qty-disp-val">{{ number_format($item->lote->peso_disponible, 2) }}</strong> kg
              </div>
            </form>

            <div class="item-price-row">
              <span class="unit-price">Precio: <strong>${{ number_format($item->lote->precio_por_kg, 0) }} / kg</strong></span>
              <span class="subtotal">${{ number_format($item->subtotal, 0) }}</span>
            </div>
          </div>

          {{-- Eliminar --}}
          <form method="POST" action="{{ route('comprador.carrito.eliminar', $item->id) }}">@csrf @method('DELETE')
            <button type="submit" class="btn-del" title="Quitar del carrito"><i class="fas fa-trash-alt"></i></button>
          </form>
        </div>
        @endforeach
      </div>

      {{-- RESUMEN --}}
      <div class="resumen-card">
        <div class="resumen-header">
          <div class="resumen-header-title">Resumen del pedido</div>
          <div class="resumen-header-sub">{{ $items->count() }} {{ $items->count() == 1 ? 'lote' : 'lotes' }} · {{ number_format($items->sum('cantidad_kg'), 2) }} kg</div>
        </div>
        <div class="resumen-body">
          <div class="resumen-row">
            <span class="resumen-row-label">Subtotal</span>
            <span class="resumen-row-val">${{ number_format($total, 0) }}</span>
          </div>
          <div class="resumen-row">
            <span class="resumen-row-label">Total kg</span>
            <span class="resumen-row-val accent">{{ number_format($items->sum('cantidad_kg'), 2) }} kg</span>
          </div>
          <div class="resumen-row">
            <span class="resumen-row-label">Envío</span>
            <span class="resumen-row-val" style="color:#16a34a;font-weight:700">A coordinar</span>
          </div>

          <div class="resumen-divider"></div>

          <div class="resumen-total">
            <div>
              <div class="resumen-total-label">Total a pagar</div>
              <div class="resumen-total-note">Impuestos incluidos</div>
            </div>
            <div class="resumen-total-val">${{ number_format($total, 0) }}</div>
          </div>

          <a href="{{ route('comprador.checkout') }}" class="btn-checkout">
            <i class="fas fa-lock"></i> Proceder al pago
          </a>
          <a href="{{ route('comprador.marketplace') }}" class="btn-seguir">
            <i class="fas fa-store"></i> Seguir comprando
          </a>

          <div class="trust-row">
            <i class="fas fa-shield-alt"></i> Pago seguro y protegido
          </div>
        </div>
      </div>

    </div>

  @else
    <div class="empty-wrap">
      <div class="empty">
        <div class="empty-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="empty-title">Tu carrito está vacío</div>
        <div class="empty-sub">Explora el marketplace y encuentra el café colombiano perfecto para ti. Cada lote tiene su historia.</div>
        <a href="{{ route('comprador.marketplace') }}" class="btn-mkt"><i class="fas fa-store"></i> Explorar marketplace</a>
      </div>
    </div>
  @endif
</div>
</div>

<script>
function adjustQty(btn, delta) {
  const input = btn.closest('.qty-controls').querySelector('.qty-input');
  const min   = parseFloat(input.min) || 0.01;
  const max   = parseFloat(input.max) || Infinity;
  const cur   = parseFloat(input.value) || min;
  const next  = Math.min(max, Math.max(min, cur + delta * 0.5));
  input.value = parseFloat(next.toFixed(2));
  updateDisponible(input);
}

function updateDisponible(input) {
  const max  = parseFloat(input.max) || 0;
  const cur  = parseFloat(input.value) || 0;
  const left = Math.max(0, max - cur);
  const disp = input.closest('form').querySelector('.qty-disp-val');
  if (disp) disp.textContent = left.toFixed(2);
}
</script>
@endsection
