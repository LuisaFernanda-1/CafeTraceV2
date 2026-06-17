@extends('layouts.app')

@section('title', 'Lote · ' . $lote->codigo_lote)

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
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 14px rgba(0,0,0,0.35);flex-wrap:wrap;gap:8px}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.5px;text-transform:uppercase}
.nav-actions{display:flex;align-items:center;gap:7px;flex-wrap:wrap}
.btn-nav{display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;font-size:12.5px;font-weight:600;text-decoration:none;transition:all 0.15s;border:1px solid transparent;cursor:pointer;font-family:inherit}
.btn-back{color:rgba(255,255,255,0.7);background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.1)}
.btn-back:hover{background:rgba(255,255,255,0.14);color:#fff}
.btn-edit{background:rgba(245,158,11,0.15);color:var(--c300);border-color:rgba(245,158,11,0.2)}
.btn-edit:hover{background:rgba(245,158,11,0.25);color:#fde68a}
.btn-del{background:rgba(220,38,38,0.14);color:#fca5a5;border-color:rgba(220,38,38,0.2)}
.btn-del:hover{background:rgba(220,38,38,0.24)}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MAIN */
.main{padding:24px}
.layout{display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:16px}
.card:last-child{margin-bottom:0}
.card-body{padding:20px}
.card-title{font-size:14px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:9px;margin-bottom:16px}
.card-title i{font-size:16px;color:var(--c500)}

/* GALERÍA */
.gallery-main{height:320px;background:linear-gradient(135deg,var(--c800),var(--c950));position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center}
.gallery-main img{width:100%;height:100%;object-fit:contain}
.gallery-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;gap:8px;color:rgba(255,255,255,0.15)}
.gallery-empty i{font-size:48px}
.img-badge{position:absolute;bottom:12px;left:12px;background:rgba(30,14,5,0.75);color:#fde68a;font-size:11px;padding:4px 10px;border-radius:8px;backdrop-filter:blur(4px);font-weight:600}
.gallery-thumbs{padding:12px;background:#f5f0ea;border-top:1px solid var(--border);display:flex;gap:8px;flex-wrap:wrap}
.thumb{width:56px;height:56px;border-radius:9px;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:all 0.15s}
.thumb.active{border-color:var(--c500);box-shadow:0 0 0 1px var(--c500)}
.thumb img{width:100%;height:100%;object-fit:cover}

/* INFO GRID */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px}
.info-item{padding:13px 15px;border-radius:12px;background:var(--bg);border:1px solid var(--border)}
.info-label{font-size:10.5px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:5px}
.info-val{font-size:18px;font-weight:700;color:var(--txt);line-height:1}
.info-val.price{color:var(--c600)}

/* PROCESO */
.proceso-row{display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border);font-size:13px}
.proceso-row:last-child{border-bottom:none}
.proceso-label{color:var(--muted);font-weight:500}
.proceso-val{font-weight:700;color:var(--txt)}

/* SIDEBAR CARDS */
.side-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:18px;margin-bottom:14px}
.side-title{font-size:13.5px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:8px;margin-bottom:14px}
.side-title i{font-size:15px;color:var(--c500)}

/* ESTADO */
.estado-badge{display:inline-flex;align-items:center;gap:7px;padding:8px 18px;border-radius:20px;font-size:13px;font-weight:700;margin-bottom:14px}
.est-disponible{background:#fef3c7;color:var(--c600)}
.est-vendido{background:#f5f0ea;color:var(--muted)}
.est-reservado{background:#faeeda;color:var(--c600)}
.est-en_proceso{background:#e6f1fb;color:#185fa5}

/* CERTIFICACIONES */
.cert-item{display:flex;align-items:center;gap:11px;padding:11px 13px;border-radius:12px;margin-bottom:8px;border:1px solid}
.cert-item:last-child{margin-bottom:0}
.cert-organico{background:var(--c50);border-color:var(--c100)}
.cert-justo{background:#eff6ff;border-color:#bfdbfe}
.cert-icon{font-size:19px;flex-shrink:0}
.cert-name{font-size:13px;font-weight:700;color:var(--txt)}
.cert-desc{font-size:11px;color:var(--muted);margin-top:1px}

/* QR */
.qr-img{width:100%;border-radius:12px;border:2px solid var(--border2);background:#fff;padding:10px;display:block;margin-bottom:12px}
.btn-qr{display:flex;align-items:center;justify-content:center;gap:7px;padding:11px;border-radius:11px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.18s;box-shadow:0 2px 10px rgba(107,47,6,0.3)}
.btn-qr:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}

/* BLOCKCHAIN */
.blockchain-card{background:linear-gradient(145deg,var(--c950) 0%,var(--c900) 100%);border:1px solid rgba(253,230,138,0.15);border-radius:16px;padding:18px;margin-bottom:14px}
.blockchain-title{font-size:13.5px;font-weight:700;color:var(--c200);display:flex;align-items:center;gap:8px;margin-bottom:14px}
.blockchain-label{font-size:10px;color:rgba(255,255,255,0.35);font-weight:700;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:4px}
.blockchain-hash{font-family:monospace;font-size:10px;color:rgba(255,255,255,0.55);background:rgba(255,255,255,0.05);padding:9px;border-radius:8px;word-break:break-all;margin-bottom:12px;border:1px solid rgba(255,255,255,0.06)}
.blockchain-val{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500;margin-bottom:3px}
.blockchain-ok{display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--c300);margin-top:10px;font-weight:600}

/* PRODUCTOR */
.producer-avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:17px;color:rgba(255,255,255,0.8);flex-shrink:0}
.producer-name{font-size:14px;font-weight:700;color:var(--txt)}
.producer-role{font-size:11px;color:var(--hint);font-weight:500}
.producer-detail{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px;margin-top:7px;font-weight:500}
.producer-detail i{font-size:12px;color:var(--c500)}

@media(max-width:900px){.layout{grid-template-columns:1fr}}
@media(max-width:600px){.main{padding:16px}.info-grid{grid-template-columns:1fr}.nav{height:auto;padding:12px 16px}}
</style>

<div>
<nav class="nav">
  <a href="{{ route('caficultor.lotes.index') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">{{ $lote->codigo_lote }}</div><div class="nav-sub">{{ $lote->variedad }}</div></div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('caficultor.lotes.index') }}" class="btn-nav btn-back"><i class="fas fa-arrow-left"></i> Mis lotes</a>
    <a href="{{ route('caficultor.lotes.editar', $lote->id) }}" class="btn-nav btn-edit"><i class="fas fa-pen"></i> Editar</a>
    @if($lote->transacciones()->exists())
      <span class="btn-nav btn-del" style="opacity:0.45;cursor:not-allowed"
            title="No se puede eliminar — tiene compras registradas">
        <i class="fas fa-lock"></i> Protegido
      </span>
    @else
      <form method="POST" action="{{ route('caficultor.lotes.eliminar', $lote->id) }}"
            data-confirm="Esta acción no se puede deshacer. El lote, sus imágenes y datos serán eliminados permanentemente."
            data-confirm-title="Eliminar lote"
            data-confirm-type="danger"
            data-confirm-btn="Sí, eliminar">
        @csrf @method('DELETE')
        <button type="submit" class="btn-nav btn-del"><i class="fas fa-trash"></i> Eliminar</button>
      </form>
    @endif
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
            <img id="main-img" src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="Lote">
            <span class="img-badge" id="img-type">{{ ucfirst($lote->imagenes->first()->tipo) }}</span>
          </div>
          @if($lote->imagenes->count() > 1)
            <div class="gallery-thumbs">
              @foreach($lote->imagenes as $i => $img)
                <div class="thumb {{ $i === 0 ? 'active' : '' }}"
                     onclick="changeImg('{{ asset('storage/' . $img->ruta_imagen) }}', '{{ ucfirst($img->tipo) }}', this)">
                  <img src="{{ asset('storage/' . $img->ruta_imagen) }}" alt="">
                </div>
              @endforeach
            </div>
          @endif
        @else
          <div class="gallery-main">
            <div class="gallery-empty"><i class="fas fa-coffee"></i><span style="font-size:13px;font-weight:500">Sin imágenes</span></div>
          </div>
        @endif
      </div>

      {{-- INFO DETALLADA --}}
      <div class="card">
        <div class="card-body">
          <div class="card-title"><i class="fas fa-chart-bar"></i> Información del lote</div>
          <div class="info-grid">
            <div class="info-item"><div class="info-label">Peso total</div><div class="info-val">{{ number_format($lote->peso_kg, 2) }} kg</div></div>
            <div class="info-item"><div class="info-label">Disponible</div><div class="info-val">{{ number_format($lote->peso_disponible, 2) }} kg</div></div>
            <div class="info-item"><div class="info-label">Variedad</div><div class="info-val" style="font-size:15px">{{ $lote->variedad }}</div></div>
            <div class="info-item"><div class="info-label">Altitud</div><div class="info-val">{{ number_format($lote->altura_msnm, 0) }} <span style="font-size:12px;color:var(--hint)">msnm</span></div></div>
            <div class="info-item"><div class="info-label">Precio por kg</div><div class="info-val price">${{ number_format($lote->precio_por_kg, 0) }}</div></div>
            <div class="info-item"><div class="info-label">Valor disponible</div><div class="info-val price">${{ number_format($lote->peso_disponible * $lote->precio_por_kg, 0) }}</div></div>
          </div>

          @if($lote->puntaje_calidad !== null)
          @php
            $puntaje = $lote->puntaje_calidad;
            if ($puntaje >= 90)       { $scaNivel = 'Outstanding'; $scaColor = '#7c3aed'; $scaBg = '#ede9fe'; }
            elseif ($puntaje >= 85)   { $scaNivel = 'Excelente';   $scaColor = '#b45309'; $scaBg = '#fef3c7'; }
            elseif ($puntaje >= 80)   { $scaNivel = 'Specialty';   $scaColor = '#166534'; $scaBg = '#dcfce7'; }
            else                      { $scaNivel = 'No Specialty'; $scaColor = '#6b7280'; $scaBg = '#f3f4f6'; }
          @endphp
          <div style="margin-top:18px;padding:16px;background:var(--bg);border:1px solid var(--border);border-radius:13px;display:flex;align-items:center;gap:16px">
            <div style="font-size:36px;font-weight:800;color:var(--c500);line-height:1">{{ $puntaje }}</div>
            <div>
              <div style="font-size:10px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.7px">Puntaje SCA</div>
              <div style="font-size:13px;font-weight:700;margin-top:4px">
                <span style="background:{{ $scaBg }};color:{{ $scaColor }};padding:3px 10px;border-radius:999px;font-size:12px">
                  <i class="fas fa-star" style="font-size:10px"></i> {{ $scaNivel }}
                </span>
              </div>
              <div style="font-size:11px;color:var(--hint);margin-top:5px">Escala 0–100 · ≥80 pts. = Café Specialty</div>
            </div>
          </div>
          @endif

          <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
            <div style="font-size:13px;font-weight:700;color:var(--txt);margin-bottom:13px;display:flex;align-items:center;gap:7px"><i class="fas fa-cogs" style="color:var(--c500)"></i> Proceso de producción</div>
            <div class="proceso-row"><span class="proceso-label">Cosecha</span><span class="proceso-val">{{ $lote->fecha_cosecha->format('d/m/Y') }}</span></div>
            @if($lote->fecha_despulpado)<div class="proceso-row"><span class="proceso-label">Despulpado</span><span class="proceso-val">{{ $lote->fecha_despulpado->format('d/m/Y') }}</span></div>@endif
            @if($lote->fecha_fermentacion)<div class="proceso-row"><span class="proceso-label">Fermentación</span><span class="proceso-val">{{ $lote->fecha_fermentacion->format('d/m/Y') }}</span></div>@endif
            @if($lote->fecha_lavado)<div class="proceso-row"><span class="proceso-label">Lavado</span><span class="proceso-val">{{ $lote->fecha_lavado->format('d/m/Y') }}</span></div>@endif
            @if($lote->fecha_secado)<div class="proceso-row"><span class="proceso-label">Secado</span><span class="proceso-val">{{ $lote->fecha_secado->format('d/m/Y') }}</span></div>@endif
          </div>

          @if($lote->descripcion)
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
              <div style="font-size:13px;font-weight:700;color:var(--txt);margin-bottom:8px;display:flex;align-items:center;gap:7px"><i class="fas fa-align-left" style="color:var(--c500)"></i> Descripción</div>
              <p style="font-size:13px;color:var(--muted);line-height:1.7">{{ $lote->descripcion }}</p>
            </div>
          @endif
        </div>
      </div>

    </div>

    {{-- SIDEBAR --}}
    <div>

      {{-- ESTADO --}}
      <div class="side-card">
        <div class="side-title"><i class="fas fa-circle-notch"></i> Estado del lote</div>
        <span class="estado-badge est-{{ $lote->estado }}">
          <i class="fas fa-circle" style="font-size:8px"></i> {{ ucfirst($lote->estado) }}
        </span>
        @if($lote->es_organico || $lote->comercio_justo)
          @if($lote->es_organico)
            <div class="cert-item cert-organico">
              <i class="fas fa-leaf cert-icon" style="color:var(--c500)"></i>
              <div><div class="cert-name">Café Orgánico</div><div class="cert-desc">Sin químicos ni pesticidas</div></div>
            </div>
          @endif
          @if($lote->comercio_justo)
            <div class="cert-item cert-justo">
              <i class="fas fa-handshake cert-icon" style="color:#185fa5"></i>
              <div><div class="cert-name">Comercio Justo</div><div class="cert-desc">Prácticas sostenibles</div></div>
            </div>
          @endif
        @else
          <p style="font-size:12px;color:var(--hint);font-weight:500">Sin certificaciones registradas</p>
        @endif
      </div>

      {{-- QR --}}
      <div class="side-card">
        <div class="side-title"><i class="fas fa-qrcode"></i> Código QR</div>
        @php $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode(route('trazabilidad.lote', $lote->codigo_lote)); @endphp
        <img src="{{ $qrUrl }}" alt="QR" class="qr-img">
        <a href="{{ route('caficultor.lotes.qr', $lote->id) }}" class="btn-qr">
          <i class="fas fa-qrcode"></i> Ver QR completo
        </a>
      </div>

      {{-- BLOCKCHAIN --}}
      <div class="blockchain-card">
        <div class="blockchain-title"><i class="fas fa-link"></i> Registro Blockchain</div>
        <div class="blockchain-label">Hash de verificación</div>
        <div class="blockchain-hash">{{ substr($lote->hash_blockchain, 0, 32) }}...</div>
        <div class="blockchain-label">Fecha de registro</div>
        <div class="blockchain-val">{{ $lote->fecha_registro_blockchain->format('d/m/Y H:i') }}</div>
        <div class="blockchain-ok"><i class="fas fa-shield-alt"></i> Verificado en blockchain</div>
      </div>

      {{-- PRODUCTOR --}}
      <div class="side-card">
        <div class="side-title"><i class="fas fa-user-circle"></i> Productor</div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
          <div class="producer-avatar"><i class="fas fa-user"></i></div>
          <div>
            <div class="producer-name">{{ $lote->caficultor->name }}</div>
            <div class="producer-role">Caficultor certificado</div>
          </div>
        </div>
        @if($lote->caficultor->nombre_finca)
          <div class="producer-detail"><i class="fas fa-home"></i> {{ $lote->caficultor->nombre_finca }}</div>
        @endif
        @if($lote->caficultor->departamento)
          <div class="producer-detail"><i class="fas fa-map-marker-alt"></i> {{ $lote->caficultor->municipio ? $lote->caficultor->municipio . ', ' : '' }}{{ $lote->caficultor->departamento }}</div>
        @endif
      </div>

    </div>
  </div>
</div>
</div>

<script>
function changeImg(src, type, el) {
  document.getElementById('main-img').src = src;
  document.getElementById('img-type').textContent = type;
  document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}
</script>
@endsection
