@extends('layouts.app')

@section('title', $lote->variedad . ' · ' . $lote->codigo_lote)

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
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.5px;text-transform:uppercase}
.nav-actions{display:flex;align-items:center;gap:8px}
.btn-back{display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:600;color:rgba(255,255,255,0.7);background:rgba(255,255,255,0.08);text-decoration:none;transition:all 0.15s;border:1px solid rgba(255,255,255,0.12)}
.btn-back:hover{background:rgba(255,255,255,0.14);color:#fff}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MAIN */
.main{padding:24px}
.layout{display:grid;grid-template-columns:1fr 300px;gap:22px;align-items:start}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:16px}
.card:last-child{margin-bottom:0}
.card-body{padding:22px}
.block-title{font-size:14px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:8px;margin-bottom:12px;letter-spacing:-0.1px}
.block-title i{color:var(--c500);font-size:15px}

/* GALERÍA */
.gallery-main{height:340px;background:linear-gradient(135deg,var(--c800),var(--c950));position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center}
.gallery-main img{width:100%;height:100%;object-fit:contain}
.gallery-empty{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:rgba(255,255,255,0.15)}
.gallery-empty i{font-size:56px}
.img-badges{position:absolute;top:12px;right:12px;display:flex;flex-direction:column;gap:6px;z-index:1}
.img-badge{font-size:10px;font-weight:700;padding:5px 11px;border-radius:20px;backdrop-filter:blur(4px)}
.ib-org{background:rgba(30,14,5,0.8);color:#fde68a;border:1px solid rgba(253,230,138,0.25)}
.ib-justo{background:rgba(12,30,80,0.8);color:#bae6fd;border:1px solid rgba(186,230,253,0.2)}
.ib-score{background:rgba(30,14,5,0.8);color:#fde68a;border:1px solid rgba(253,230,138,0.25)}
.gallery-thumbs{padding:12px;background:#f5f0ea;border-top:1px solid var(--border);display:flex;gap:8px;flex-wrap:wrap}
.thumb{width:54px;height:54px;border-radius:9px;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:all 0.15s;position:relative}
.thumb.active{border-color:var(--c500);box-shadow:0 0 0 1px var(--c500)}
.thumb img{width:100%;height:100%;object-fit:cover}
.thumb-type{position:absolute;bottom:0;left:0;right:0;background:rgba(30,14,5,0.7);color:#fff;font-size:8px;text-align:center;padding:2px;font-weight:600}

/* INFO LOTE */
.lote-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:18px;gap:12px}
.lote-code{font-size:11px;color:var(--hint);text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:5px}
.lote-name{font-size:22px;font-weight:800;color:var(--txt);letter-spacing:-0.4px;line-height:1.2}
.price-block{text-align:right;flex-shrink:0}
.price-lbl{font-size:10px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px}
.price-big{font-size:28px;font-weight:800;color:var(--c500);letter-spacing:-0.6px}

/* STATS ROW */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:18px}
.stat-box{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:13px;text-align:center;transition:border-color 0.15s}
.stat-box:hover{border-color:var(--c300)}
.stat-box i{font-size:20px;display:block;margin-bottom:7px;color:var(--c400)}
.stat-val{font-size:17px;font-weight:800;color:var(--txt);letter-spacing:-0.3px}
.stat-lbl{font-size:10px;color:var(--hint);margin-top:2px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px}

/* DESCRIPCIÓN */
.desc-block{padding:16px 0;border-bottom:1px solid var(--border);margin-bottom:16px}
.desc-text{font-size:13.5px;color:var(--muted);line-height:1.75}

/* TRAZABILIDAD */
.trace-line{display:flex;align-items:center;gap:13px;padding:9px 0;border-bottom:1px solid var(--border)}
.trace-line:last-child{border-bottom:none}
.trace-dot{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;color:#fff}
.trace-step{font-size:13px;font-weight:700;color:var(--txt)}
.trace-date{font-size:12px;color:var(--hint);margin-top:1px;font-weight:500}

/* SIDEBAR */
.side-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px;margin-bottom:14px}
.side-card:last-child{margin-bottom:0}
.side-title{font-size:14px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:8px;margin-bottom:16px;letter-spacing:-0.1px}
.side-title i{color:var(--c500)}

/* COMPRA */
.qty-label{font-size:12.5px;font-weight:700;color:var(--txt);margin-bottom:7px}
.qty-input{width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:11px;font-size:13.5px;color:var(--txt);outline:none;transition:border-color 0.15s,box-shadow 0.15s;font-family:inherit}
.qty-input:focus{border-color:var(--c400);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.qty-hint{font-size:11.5px;color:var(--hint);margin-top:5px;margin-bottom:16px;font-weight:500}
.precio-box{background:var(--c50);border:1.5px solid var(--c100);border-radius:12px;padding:14px 16px;margin-bottom:16px}
.precio-row{display:flex;justify-content:space-between;font-size:12.5px;color:var(--muted);margin-bottom:7px;font-weight:500}
.precio-total-row{display:flex;justify-content:space-between;align-items:center;padding-top:9px;border-top:1.5px solid var(--c100)}
.precio-total-lbl{font-size:13px;font-weight:700;color:var(--txt)}
.precio-total-val{font-size:22px;font-weight:800;color:var(--c500);letter-spacing:-0.4px}
.btn-carrito{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:13px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13.5px;font-weight:700;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;margin-bottom:9px;box-shadow:0 3px 14px rgba(107,47,6,0.3)}
.btn-carrito:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 5px 20px rgba(107,47,6,0.4)}
.btn-ver-carrito{display:flex;align-items:center;justify-content:center;gap:7px;width:100%;padding:12px;border-radius:12px;background:var(--surface);border:1.5px solid var(--border);color:var(--muted);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.btn-ver-carrito:hover{background:var(--bg);border-color:var(--border2);color:var(--txt)}

/* PRODUCTOR */
.producer-avatar{width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:18px;color:rgba(255,255,255,0.75);flex-shrink:0}
.producer-name{font-size:14px;font-weight:700;color:var(--txt)}
.producer-role{font-size:11px;color:var(--hint);font-weight:500}
.producer-detail{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px;margin-top:8px;font-weight:500}
.producer-detail i{font-size:12px;color:var(--c400)}

/* GARANTÍA */
.garantia-item{display:flex;align-items:center;gap:9px;font-size:12.5px;color:var(--muted);margin-bottom:8px;font-weight:500}
.garantia-item:last-child{margin-bottom:0}
.garantia-item i{font-size:14px;color:var(--c500)}

@media(max-width:900px){.layout{grid-template-columns:1fr}}
@media(max-width:600px){.main{padding:16px}.stats-row{grid-template-columns:1fr 1fr}.lote-name{font-size:18px}}
</style>

<div>
<nav class="nav">
  <a href="{{ route('comprador.marketplace') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">{{ $lote->codigo_lote }}</div><div class="nav-sub">{{ $lote->variedad }}</div></div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('comprador.marketplace') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Marketplace</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="main">
  <div class="layout">

    {{-- COLUMNA PRINCIPAL --}}
    <div>

      {{-- GALERÍA --}}
      <div class="card">
        @if($lote->imagenes->count() > 0)
          <div class="gallery-main">
            <img id="main-img" src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="">
            <div class="img-badges">
              @if($lote->es_organico)<span class="img-badge ib-org"><i class="fas fa-leaf"></i> Orgánico</span>@endif
              @if($lote->comercio_justo)<span class="img-badge ib-justo"><i class="fas fa-handshake"></i> C. Justo</span>@endif
              @if($lote->puntaje_calidad)<span class="img-badge ib-score"><i class="fas fa-star"></i> {{ $lote->puntaje_calidad }}/100</span>@endif
            </div>
          </div>
          @if($lote->imagenes->count() > 1)
            <div class="gallery-thumbs">
              @foreach($lote->imagenes as $i => $img)
                <div class="thumb {{ $i===0?'active':'' }}" onclick="changeImg('{{ asset('storage/'.$img->ruta_imagen) }}', this)">
                  <img src="{{ asset('storage/'.$img->ruta_imagen) }}" alt="">
                  @if($img->tipo)<div class="thumb-type">{{ ucfirst($img->tipo) }}</div>@endif
                </div>
              @endforeach
            </div>
          @endif
        @else
          <div class="gallery-main"><div class="gallery-empty"><i class="fas fa-coffee"></i><span style="font-size:13px;font-weight:600">Sin imágenes</span></div></div>
        @endif
      </div>

      {{-- INFO LOTE --}}
      <div class="card">
        <div class="card-body">
          <div class="lote-header">
            <div>
              <div class="lote-code">{{ $lote->codigo_lote }}</div>
              <div class="lote-name">Café {{ $lote->variedad }}</div>
            </div>
            <div class="price-block">
              <div class="price-lbl">Precio por kg</div>
              <div class="price-big">${{ number_format($lote->precio_por_kg, 0) }}</div>
            </div>
          </div>

          <div class="stats-row">
            <div class="stat-box"><i class="fas fa-weight-hanging"></i><div class="stat-val">{{ number_format($lote->peso_disponible, 0) }} kg</div><div class="stat-lbl">Disponible</div></div>
            <div class="stat-box"><i class="fas fa-mountain"></i><div class="stat-val">{{ number_format($lote->altura_msnm, 0) }}</div><div class="stat-lbl">msnm</div></div>
            <div class="stat-box"><i class="fas fa-calendar-alt"></i><div class="stat-val" style="font-size:13px">{{ $lote->fecha_cosecha->format('d/m/Y') }}</div><div class="stat-lbl">Cosecha</div></div>
          </div>

          @if($lote->descripcion)
            <div class="desc-block">
              <div class="block-title"><i class="fas fa-info-circle"></i> Descripción del lote</div>
              <div class="desc-text">{{ $lote->descripcion }}</div>
            </div>
          @endif

          <div class="block-title"><i class="fas fa-route"></i> Trazabilidad del proceso</div>
          @php
            $pasos = [
              ['icono'=>'fas fa-seedling','titulo'=>'Cosecha','fecha'=>$lote->fecha_cosecha,'color'=>'#6b2f06'],
              ['icono'=>'fas fa-tint','titulo'=>'Despulpado','fecha'=>$lote->fecha_despulpado,'color'=>'#185fa5'],
              ['icono'=>'fas fa-flask','titulo'=>'Fermentación','fecha'=>$lote->fecha_fermentacion,'color'=>'#534ab7'],
              ['icono'=>'fas fa-water','titulo'=>'Lavado','fecha'=>$lote->fecha_lavado,'color'=>'#0891b2'],
              ['icono'=>'fas fa-sun','titulo'=>'Secado','fecha'=>$lote->fecha_secado,'color'=>'#d97706'],
            ];
          @endphp
          @foreach($pasos as $p)
            @if($p['fecha'])
              <div class="trace-line">
                <div class="trace-dot" style="background:{{ $p['color'] }}"><i class="{{ $p['icono'] }}" style="font-size:11px"></i></div>
                <div><div class="trace-step">{{ $p['titulo'] }}</div><div class="trace-date">{{ $p['fecha']->format('d M Y') }}</div></div>
              </div>
            @endif
          @endforeach
        </div>
      </div>

    </div>

    {{-- SIDEBAR --}}
    <div>

      {{-- COMPRA --}}
      <div class="side-card">
        <div class="side-title"><i class="fas fa-shopping-cart"></i> Agregar al carrito</div>
        <form method="POST" action="{{ route('comprador.carrito.agregar', $lote->id) }}">
          @csrf
          <div class="qty-label">Cantidad en kilogramos</div>
          <input type="number" name="cantidad_kg" id="cantidad_kg" min="1" max="{{ $lote->peso_disponible }}" value="1" step="0.01" required class="qty-input">
          <div class="qty-hint"><i class="fas fa-info-circle"></i> Disponible: {{ number_format($lote->peso_disponible, 2) }} kg</div>
          <div class="precio-box">
            <div class="precio-row"><span>Precio por kg</span><span style="font-weight:700;color:var(--txt)">${{ number_format($lote->precio_por_kg, 0) }}</span></div>
            <div class="precio-total-row">
              <span class="precio-total-lbl">Subtotal estimado</span>
              <span class="precio-total-val" id="subtotal">${{ number_format($lote->precio_por_kg, 0) }}</span>
            </div>
          </div>
          <button type="submit" class="btn-carrito"><i class="fas fa-cart-plus"></i> Agregar al carrito</button>
        </form>
        <a href="{{ route('comprador.carrito') }}" class="btn-ver-carrito"><i class="fas fa-shopping-cart"></i> Ver mi carrito</a>
      </div>

      {{-- PRODUCTOR --}}
      <div class="side-card">
        <div class="side-title"><i class="fas fa-user-circle"></i> Vendedor</div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
          <div class="producer-avatar"><i class="fas fa-user"></i></div>
          <div>
            <div class="producer-name">{{ $lote->caficultor->name }}</div>
            <div class="producer-role">Caficultor certificado</div>
          </div>
        </div>
        @php $c = $lote->caficultor; @endphp
        <div class="producer-detail">
          <i class="fas fa-home"></i>
          <strong>Finca:</strong>&nbsp;{{ $c->nombre_finca ?? 'No especificada' }}
        </div>
        <div class="producer-detail">
          <i class="fas fa-map-marker-alt"></i>
          @if($c->municipio || $c->departamento)
            {{ implode(', ', array_filter([$c->municipio, $c->departamento])) }}
          @else
            Ubicación no especificada
          @endif
        </div>
        @if($c->hectareas)
          <div class="producer-detail"><i class="fas fa-expand-arrows-alt"></i> {{ $c->hectareas }} hectáreas</div>
        @endif
        <div class="producer-detail">
          <i class="fas fa-phone"></i>
          {{ $c->telefono ?? 'Teléfono no registrado' }}
        </div>
        <div class="producer-detail">
          <i class="fas fa-envelope"></i>
          {{ $c->email }}
        </div>
      </div>

      {{-- GARANTÍA --}}
      <div class="side-card">
        <div class="side-title"><i class="fas fa-shield-alt"></i> Garantía CaféTrace</div>
        <div class="garantia-item"><i class="fas fa-check-circle"></i> Trazabilidad 100% verificada</div>
        <div class="garantia-item"><i class="fas fa-check-circle"></i> Transacciones seguras</div>
        <div class="garantia-item"><i class="fas fa-check-circle"></i> Información auténtica</div>
        <div class="garantia-item"><i class="fas fa-check-circle"></i> Soporte directo disponible</div>
      </div>

      {{-- BLOCKCHAIN --}}
      <div class="side-card" style="background:linear-gradient(145deg,#070f0c,#0a1a10);border-color:rgba(34,197,94,0.18)">
        <div class="side-title" style="color:#4ade80">
          <i class="fas fa-link" style="color:#4ade80"></i> Verificación Blockchain
        </div>
        @if($lote->hash_blockchain)
          <div style="display:flex;align-items:center;gap:7px;margin-bottom:12px">
            <span style="width:8px;height:8px;border-radius:50%;background:#22c55e;display:inline-block;flex-shrink:0;animation:bcPulse 2s infinite"></span>
            <span style="font-size:12px;font-weight:700;color:#4ade80">Registro verificado</span>
          </div>
          <div style="font-size:9.5px;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:0.7px;font-weight:700;margin-bottom:5px">Hash SHA-256</div>
          <div style="font-family:monospace;font-size:9px;color:rgba(255,255,255,0.45);word-break:break-all;line-height:1.8;background:rgba(0,0,0,0.3);padding:9px;border-radius:8px;border:1px solid rgba(34,197,94,0.08);margin-bottom:12px">{{ $lote->hash_blockchain }}</div>
          @if($lote->fecha_registro_blockchain)
            <div style="font-size:11px;color:rgba(255,255,255,0.35);display:flex;align-items:center;gap:5px;margin-bottom:14px">
              <i class="fas fa-clock" style="color:rgba(34,197,94,0.4)"></i>
              Registrado {{ $lote->fecha_registro_blockchain->diffForHumans() }}
            </div>
          @endif
        @else
          <div style="display:flex;align-items:center;gap:7px;margin-bottom:12px">
            <span style="width:8px;height:8px;border-radius:50%;background:var(--c200);display:inline-block;flex-shrink:0;animation:dotPulse 1.8s infinite"></span>
            <span style="font-size:12px;font-weight:700;color:var(--c200)">Registro en proceso</span>
          </div>
          <p style="font-size:12px;color:rgba(255,255,255,0.35);line-height:1.6;margin-bottom:14px">El hash blockchain de este lote se generará próximamente.</p>
        @endif
        <a href="{{ route('trazabilidad.lote', $lote->codigo_lote) }}" target="_blank"
           style="display:flex;align-items:center;justify-content:center;gap:7px;padding:10px 14px;border-radius:10px;background:rgba(34,197,94,0.1);border:1.5px solid rgba(34,197,94,0.22);color:#4ade80;font-size:12.5px;font-weight:700;text-decoration:none;transition:all 0.15s"
           onmouseover="this.style.background='rgba(34,197,94,0.18)'"
           onmouseout="this.style.background='rgba(34,197,94,0.1)'">
          <i class="fas fa-external-link-alt"></i> Ver trazabilidad completa
        </a>
      </div>

      <style>
        @keyframes bcPulse{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,0.5)}50%{box-shadow:0 0 0 5px rgba(34,197,94,0)}}
        @keyframes dotPulse{0%,100%{opacity:1}50%{opacity:.4}}
      </style>

    </div>
  </div>
</div>
</div>

<script>
document.getElementById('cantidad_kg').addEventListener('input', function() {
  const c = parseFloat(this.value) || 0;
  const p = {{ $lote->precio_por_kg }};
  document.getElementById('subtotal').textContent = '$' + (c * p).toLocaleString('es-CO', {maximumFractionDigits:0});
});
function changeImg(src, el) {
  document.getElementById('main-img').src = src;
  document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}
</script>
@endsection
