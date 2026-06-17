@extends('layouts.app')

@section('title', 'Mis Compras · CaféTrace')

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
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MOBILE NAV */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--c950);border-top:1px solid rgba(255,255,255,0.08);padding:8px 0 max(8px,env(safe-area-inset-bottom));z-index:200}
.mobile-nav-inner{display:flex;justify-content:space-around}
.mobile-link{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,0.45);font-size:10.5px;text-decoration:none;padding:4px 10px;transition:color 0.15s;font-weight:500}
.mobile-link i{font-size:19px}
.mobile-link.active{color:var(--c300)}

/* BANNER */
.banner{background:linear-gradient(135deg,var(--c950) 0%,var(--c800) 40%,var(--c700) 80%,var(--c600) 100%);padding:22px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,0.05)}
.banner::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.04);top:-160px;right:-60px;pointer-events:none}
.banner-title{font-size:19px;font-weight:800;color:#fff;letter-spacing:-0.3px;position:relative;z-index:1}
.banner-sub{font-size:13px;color:rgba(255,255,255,0.5);font-weight:500;margin-top:2px;position:relative;z-index:1}

/* MAIN */
.main{padding:24px}

/* COMPRA CARD */
.compra-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:16px;transition:border-color 0.2s}
.compra-card:hover{border-color:var(--border2)}
.compra-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:10px}
.compra-codigo{font-size:14px;font-weight:800;color:var(--txt);letter-spacing:-0.2px}
.compra-fecha{font-size:12px;color:var(--hint);margin-top:3px;display:flex;align-items:center;gap:4px;font-weight:500}
.estado-badge{font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;letter-spacing:0.2px}
.est-pendiente{background:#fef3c7;color:var(--c600)}
.est-confirmada{background:#e6f1fb;color:#185fa5}
.est-en_proceso{background:#eeedfe;color:#534ab7}
.est-completada{background:#faeeda;color:var(--c600)}
.est-cancelada{background:#fef2f2;color:#991b1b}

.compra-body{padding:18px 20px}
.compra-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px}
.compra-box{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:14px 16px}
.compra-box-title{font-size:10px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;margin-bottom:8px}
.compra-box-name{font-size:14px;font-weight:700;color:var(--txt);margin-bottom:4px}
.compra-box-sub{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:5px;margin-top:3px;font-weight:500}
.compra-box-sub i{font-size:11px;color:var(--c400)}

/* FINANCIERO */
.fin-row{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;padding:14px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);margin-bottom:18px}
.fin-label{font-size:10px;color:var(--hint);margin-bottom:4px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px}
.fin-val{font-size:14px;font-weight:700;color:var(--txt)}
.fin-val.highlight{font-size:17px;color:var(--c500)}

/* NOTAS / COMPROBANTE */
.notas{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:14px 16px;margin-bottom:14px}
.notas-label{font-size:10px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;margin-bottom:8px;display:flex;align-items:center;gap:6px}
.notas-label i{font-size:13px;color:var(--c500)}
.notas-text{font-size:12.5px;color:var(--muted);line-height:1.6}
.btn-comp{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;border-radius:9px;font-size:12px;font-weight:700;text-decoration:none;transition:all 0.15s;margin-top:8px}
.btn-comp:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* TIMELINE */
.timeline{display:flex;align-items:flex-start;margin-bottom:16px}
.tl-step{flex:1;display:flex;flex-direction:column;align-items:center;position:relative;text-align:center}
.tl-step:not(:last-child)::after{content:'';position:absolute;top:10px;left:50%;width:100%;height:2px;background:var(--border);z-index:0}
.tl-step.done:not(:last-child)::after{background:linear-gradient(90deg,var(--c500),var(--c300))}
.tl-dot{width:22px;height:22px;border-radius:50%;border:2px solid var(--border);background:var(--surface);z-index:1;position:relative;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.2s}
.tl-step.done .tl-dot{background:linear-gradient(135deg,var(--c600),var(--c400));border-color:transparent;color:#fff}
.tl-step.current .tl-dot{border-color:var(--c500);background:var(--c100);box-shadow:0 0 0 4px rgba(180,83,9,0.15)}
.tl-dot i{font-size:9px}
.tl-label{font-size:10px;color:var(--hint);margin-top:5px;line-height:1.3;max-width:72px;font-weight:500}
.tl-step.done .tl-label{color:var(--c600);font-weight:700}
.tl-step.current .tl-label{color:var(--txt);font-weight:700}
.tl-cancelled{padding:11px 14px;background:#fef2f2;border-radius:10px;font-size:12px;color:#991b1b;border:1px solid #fecaca;display:flex;align-items:center;gap:7px;font-weight:600;margin-bottom:14px}
.tl-hint{font-size:11.5px;color:var(--hint);font-style:italic;margin-top:6px;font-weight:500}

/* EMPTY */
.empty{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:56px 20px;text-align:center}
.empty-icon{width:72px;height:72px;border-radius:50%;background:var(--c50);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:30px;color:var(--c400)}
.empty-title{font-size:17px;font-weight:800;color:var(--txt);margin-bottom:6px}
.empty-sub{font-size:13px;color:var(--muted);margin-bottom:22px;line-height:1.6}
.btn-mkt{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.18s}
.btn-mkt:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}
.pagination-wrap{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:14px 20px}

/* CALIFICACIÓN */
.rating-box{background:#fffbf5;border:1.5px solid #fde68a;border-radius:14px;padding:16px 18px;margin-top:14px}
.rating-title{font-size:11px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;margin-bottom:10px;display:flex;align-items:center;gap:6px}
.stars-row{display:flex;gap:2px;margin-bottom:12px;align-items:center}
.star-btn{background:none;border:none;cursor:pointer;padding:4px 3px;line-height:0;transition:transform 0.1s}
.star-btn i{font-size:28px;color:#e0d4c8;transition:color 0.12s,text-shadow 0.12s}
.star-btn.active i,.star-btn.hover i{color:#d97706;text-shadow:0 2px 10px rgba(217,119,6,0.4)}
.star-btn:hover{transform:scale(1.12)}
.stars-display{display:flex;gap:3px;align-items:center}
.stars-display .s-on{font-size:20px;color:#d97706}
.stars-display .s-off{font-size:20px;color:#e0d4c8}
.rating-score{font-size:13px;font-weight:800;color:var(--c600);margin-left:6px;letter-spacing:-0.2px}
.rating-comment{width:100%;padding:9px 12px;border:1.5px solid #ede8e0;border-radius:10px;font-size:13px;font-family:inherit;color:var(--txt);resize:vertical;min-height:64px;outline:none;transition:border-color 0.2s}
.rating-comment:focus{border-color:var(--c400)}
.btn-rate{display:inline-flex;align-items:center;gap:6px;padding:9px 20px;background:linear-gradient(135deg,var(--c700),var(--c400));color:#fff;border:none;border-radius:9px;font-size:12.5px;font-weight:700;cursor:pointer;margin-top:10px;transition:all 0.15s;font-family:inherit;box-shadow:0 3px 10px rgba(107,47,6,0.25)}
.btn-rate:hover{transform:translateY(-1px);box-shadow:0 5px 16px rgba(107,47,6,0.35)}

@media(max-width:700px){.compra-grid{grid-template-columns:1fr}.fin-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){
  .nav-links,.nav-username{display:none}
  .mobile-nav{display:block}
  .main{padding:16px;padding-bottom:80px}
  .banner{padding:18px 16px}
}
</style>

<div>
<nav class="nav">
  <a href="{{ route('comprador.dashboard') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Panel comprador</div></div>
  </a>
  <div class="nav-links">
    <a href="{{ route('comprador.dashboard') }}" class="nav-link"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="{{ route('comprador.marketplace') }}" class="nav-link"><i class="fas fa-store"></i> Marketplace</a>
    <a href="{{ route('comprador.mis-compras') }}" class="nav-link active"><i class="fas fa-shopping-bag"></i> Mis compras</a>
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
  <div>
    <div class="banner-title">Mis compras</div>
    <div class="banner-sub">{{ $compras->total() }} {{ $compras->total() == 1 ? 'transacción registrada' : 'transacciones registradas' }}</div>
  </div>
</div>

<div class="mobile-nav"><div class="mobile-nav-inner">
  <a href="{{ route('comprador.dashboard') }}" class="mobile-link"><i class="fas fa-th-large"></i><span>Inicio</span></a>
  <a href="{{ route('comprador.marketplace') }}" class="mobile-link"><i class="fas fa-store"></i><span>Marketplace</span></a>
  <a href="{{ route('comprador.mis-compras') }}" class="mobile-link active"><i class="fas fa-shopping-bag"></i><span>Compras</span></a>
  <a href="{{ route('comprador.carrito') }}" class="mobile-link"><i class="fas fa-shopping-cart"></i><span>Carrito</span></a>
</div></div>

<div class="main">

  @if($compras->count() > 0)
    @foreach($compras as $compra)
    <div class="compra-card">

      <div class="compra-head">
        <div>
          <div class="compra-codigo">{{ $compra->codigo_transaccion }}</div>
          <div class="compra-fecha"><i class="fas fa-clock" style="font-size:10px"></i> {{ $compra->created_at->format('d/m/Y H:i') }} · {{ $compra->created_at->diffForHumans() }}</div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <span class="estado-badge est-{{ $compra->estado }}">{{ ucfirst(str_replace('_',' ',$compra->estado)) }}</span>
          <a href="{{ route('comprador.comprobante', $compra->id) }}"
             style="display:inline-flex;align-items:center;gap:6px;padding:6px 13px;border-radius:8px;background:#f5f0ea;border:1.5px solid #e8ddd0;color:#6b2f06;font-size:12px;font-weight:700;text-decoration:none;transition:all 0.15s"
             onmouseover="this.style.background='#ede4d8';this.style.borderColor='#c4a882'"
             onmouseout="this.style.background='#f5f0ea';this.style.borderColor='#e8ddd0'">
            <i class="fas fa-file-pdf" style="color:#b45309"></i> Comprobante
          </a>
        </div>
      </div>

      <div class="compra-body">
        <div class="compra-grid">
          <div class="compra-box">
            <div class="compra-box-title"><i class="fas fa-coffee"></i> Producto</div>
            <div class="compra-box-name">{{ optional($compra->lote)->variedad ?? 'Lote eliminado' }}</div>
            <div class="compra-box-sub">{{ optional($compra->lote)->codigo_lote ?? '—' }}</div>
            <div class="compra-box-sub"><i class="fas fa-weight-hanging"></i> {{ number_format($compra->cantidad_kg, 2) }} kg</div>
          </div>
          <div class="compra-box">
            <div class="compra-box-title"><i class="fas fa-user"></i> Vendedor</div>
            <div class="compra-box-name">{{ $compra->caficultor->name }}</div>
            @if($compra->caficultor->telefono)<div class="compra-box-sub"><i class="fas fa-phone"></i> {{ $compra->caficultor->telefono }}</div>@endif
            @if($compra->caficultor->email)<div class="compra-box-sub"><i class="fas fa-envelope"></i> {{ $compra->caficultor->email }}</div>@endif
          </div>
        </div>

        <div class="fin-row">
          <div><div class="fin-label">Precio/kg</div><div class="fin-val">${{ number_format($compra->precio_por_kg, 0) }}</div></div>
          <div><div class="fin-label">Cantidad</div><div class="fin-val">{{ number_format($compra->cantidad_kg, 2) }} kg</div></div>
          <div><div class="fin-label">Comisión</div><div class="fin-val">${{ number_format($compra->comision_plataforma, 0) }}</div></div>
          <div><div class="fin-label">Total pagado</div><div class="fin-val highlight">${{ number_format($compra->precio_total, 0) }}</div></div>
        </div>

        {{-- TIMELINE --}}
        @php
          $pasos = ['pendiente'=>'Pedido realizado','confirmada'=>'Pago confirmado','en_proceso'=>'En preparación','completada'=>'Entregado'];
          $orden = array_keys($pasos);
          $idxActual = array_search($compra->estado, $orden);
        @endphp
        @if($compra->estado !== 'cancelada')
        <div class="timeline">
          @foreach($pasos as $key => $etiqueta)
            @php $i = array_search($key, $orden); @endphp
            <div class="tl-step {{ $i <= $idxActual ? 'done' : '' }} {{ $i === $idxActual ? 'current' : '' }}">
              <div class="tl-dot">@if($i < $idxActual)<i class="fas fa-check"></i>@endif</div>
              <div class="tl-label">{{ $etiqueta }}</div>
            </div>
          @endforeach
        </div>
        @if($compra->estado !== 'completada')
          <div class="tl-hint">El caficultor actualiza el estado a medida que avanza tu pedido</div>
        @endif
        @else
          <div class="tl-cancelled"><i class="fas fa-times-circle"></i> Compra cancelada</div>
        @endif

        {{-- COMPROBANTE --}}
        @if($compra->comprobante_pago || $compra->referencia_pago)
        <div class="notas" style="margin-top:14px">
          <div class="notas-label"><i class="fas fa-receipt"></i> Tu comprobante de pago</div>
          @if($compra->metodo_pago)<div class="notas-text"><strong>Método:</strong> {{ ucfirst($compra->metodo_pago) }}</div>@endif
          @if($compra->referencia_pago)<div class="notas-text"><strong>Referencia:</strong> {{ $compra->referencia_pago }}</div>@endif
          @if($compra->comprobante_pago)
            <a href="{{ asset('storage/'.$compra->comprobante_pago) }}" target="_blank" class="btn-comp">
              <i class="fas fa-file-alt"></i> Ver comprobante
            </a>
          @endif
        </div>
        @endif

        {{-- NOTAS --}}
        @if($compra->notas_comprador)
          <div class="notas">
            <div class="notas-label"><i class="fas fa-comment-alt"></i> Tus notas</div>
            <div class="notas-text">{{ $compra->notas_comprador }}</div>
          </div>
        @endif

        {{-- CALIFICACIÓN --}}
        @if($compra->estado === 'completada')
          <div class="rating-box">
            @if($compra->calificacion)
              <div class="rating-title"><i class="fas fa-star" style="color:var(--c400)"></i> Tu calificación</div>
              <div class="stars-display">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fas fa-star {{ $i <= $compra->calificacion ? 's-on' : 's-off' }}"></i>
                @endfor
                <span class="rating-score">{{ $compra->calificacion }}/5</span>
              </div>
              @if($compra->comentario_calificacion)
                <p style="font-size:12.5px;color:var(--muted);margin-top:10px;line-height:1.55;font-style:italic;padding:10px 12px;background:#fff;border-radius:8px;border:1px solid #f0e6d8">"{{ $compra->comentario_calificacion }}"</p>
              @endif
            @else
              <div class="rating-title"><i class="fas fa-star" style="color:var(--c400)"></i> ¿Cómo fue tu experiencia?</div>
              <form method="POST" action="{{ route('comprador.calificar', $compra->id) }}" id="form-rate-{{ $compra->id }}">
                @csrf
                <input type="hidden" name="calificacion" id="val-{{ $compra->id }}" value="">
                <div class="stars-row" id="stars-{{ $compra->id }}">
                  @for($i = 1; $i <= 5; $i++)
                    <button type="button" class="star-btn" data-val="{{ $i }}"
                            onclick="setRating({{ $compra->id }}, {{ $i }})">
                      <i class="fas fa-star"></i>
                    </button>
                  @endfor
                </div>
                <textarea name="comentario_calificacion" class="rating-comment"
                          placeholder="Cuéntanos qué te pareció el café (opcional)..." maxlength="500"></textarea>
                <button type="submit" class="btn-rate">
                  <i class="fas fa-paper-plane"></i> Enviar calificación
                </button>
              </form>
            @endif
          </div>
        @endif

      </div>
    </div>
    @endforeach

    {{ $compras->links() }}

  @else
    <div class="empty">
      <div class="empty-icon"><i class="fas fa-shopping-bag"></i></div>
      <div class="empty-title">Aún no tienes compras</div>
      <div class="empty-sub">Explora el marketplace y encuentra el café colombiano perfecto. Tu historial de compras aparecerá aquí.</div>
      <a href="{{ route('comprador.marketplace') }}" class="btn-mkt"><i class="fas fa-store"></i> Ir al marketplace</a>
    </div>
  @endif

</div>
</div>
<script>
function setRating(formId, val) {
  document.getElementById('val-' + formId).value = val;
  const btns = document.querySelectorAll('#stars-' + formId + ' .star-btn');
  btns.forEach((b, i) => b.classList.toggle('active', i < val));
}

// Hover progresivo en cada fila de estrellas
document.querySelectorAll('.stars-row').forEach(function(row) {
  const btns = row.querySelectorAll('.star-btn');
  btns.forEach(function(btn, idx) {
    btn.addEventListener('mouseenter', function() {
      btns.forEach(function(b, i) { b.classList.toggle('hover', i <= idx); });
    });
    btn.addEventListener('mouseleave', function() {
      btns.forEach(function(b) { b.classList.remove('hover'); });
    });
  });
});
</script>
@endsection
