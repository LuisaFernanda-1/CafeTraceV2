@extends('layouts.app')

@section('title', 'QR · ' . $lote->codigo_lote)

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
.main{padding:24px;max-width:920px;margin:0 auto}

/* LOTE INFO CARD */
.lote-info{background:linear-gradient(135deg,var(--c800),var(--c700),var(--c500));border-radius:16px;padding:18px 22px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;overflow:hidden}
.lote-info::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,0.05);top:-110px;right:-50px}
.lote-info-left{display:flex;align-items:center;gap:14px;position:relative;z-index:1}
.lote-thumb{width:54px;height:54px;border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.lote-thumb img{width:100%;height:100%;object-fit:cover}
.lote-thumb i{font-size:22px;color:rgba(255,255,255,0.4)}
.lote-name{font-size:17px;font-weight:800;color:#fff;letter-spacing:-0.2px}
.lote-code{font-size:12px;color:rgba(255,255,255,0.6);font-weight:600;margin-top:2px}
.lote-stats{display:flex;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
.lote-stat{text-align:center;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);border-radius:10px;padding:8px 14px}
.lote-stat-val{font-size:15px;font-weight:800;color:#fff}
.lote-stat-lbl{font-size:10px;color:rgba(255,255,255,0.55);font-weight:600;margin-top:2px;text-transform:uppercase;letter-spacing:0.5px}

/* GRID */
.content-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:22px}
.card-title{font-size:14px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:9px;margin-bottom:18px}
.card-title i{font-size:16px;color:var(--c500)}

/* QR */
.qr-box{background:var(--bg);border:1px solid var(--border);border-radius:14px;padding:20px;display:flex;justify-content:center;align-items:center;margin-bottom:16px}
.qr-box svg,.qr-box img{max-width:220px;height:auto}

/* DOWNLOAD BUTTONS */
.btn-dl{display:flex;align-items:center;justify-content:center;gap:8px;padding:12px;border-radius:11px;font-size:13px;font-weight:700;text-decoration:none;margin-bottom:9px;transition:all 0.18s;border:none;cursor:pointer;font-family:inherit}
.btn-dl:last-child{margin-bottom:0}
.btn-primary{background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;box-shadow:0 2px 10px rgba(107,47,6,0.3)}
.btn-primary:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}
.btn-amber{background:linear-gradient(135deg,#92400e,#d97706);color:#fff;box-shadow:0 2px 10px rgba(146,64,14,0.3)}
.btn-amber:hover{background:linear-gradient(135deg,#6b2f06,#b45309);transform:translateY(-1px)}
.btn-blue{background:linear-gradient(135deg,#1e3a5f,#185fa5);color:#fff;box-shadow:0 2px 10px rgba(24,95,165,0.3)}
.btn-blue:hover{background:linear-gradient(135deg,#133057,#1349833);transform:translateY(-1px)}

/* STEPS */
.step{display:flex;gap:13px;align-items:flex-start;margin-bottom:16px}
.step:last-child{margin-bottom:0}
.step-num{width:32px;height:32px;border-radius:10px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.step-title{font-size:13px;font-weight:700;color:var(--txt);margin-bottom:3px}
.step-desc{font-size:12px;color:var(--muted);line-height:1.6}

/* TIP */
.tip{background:var(--c50);border:1px solid var(--c100);border-radius:12px;padding:13px 16px;font-size:12px;color:var(--muted);display:flex;gap:9px;align-items:flex-start;margin-top:18px}
.tip i{color:var(--c400);flex-shrink:0;margin-top:1px;font-size:14px}

/* URL CARD */
.url-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px 22px;margin-top:18px}
.url-row{display:flex;gap:9px;align-items:center}
.url-input{flex:1;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:12px;color:var(--muted);background:var(--bg);font-family:monospace;outline:none}
.btn-copy{display:flex;align-items:center;gap:6px;padding:10px 18px;border-radius:10px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;flex-shrink:0;box-shadow:0 2px 8px rgba(107,47,6,0.25)}
.btn-copy:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}
.url-hint{font-size:11.5px;color:var(--hint);margin-top:7px;display:flex;align-items:center;gap:5px;font-weight:500}

@media(max-width:700px){.content-grid{grid-template-columns:1fr}.main{padding:16px}.lote-stats{display:none}}
</style>

<div>
<nav class="nav">
  <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">QR · {{ $lote->codigo_lote }}</div><div class="nav-sub">Trazabilidad</div></div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="btn-back"><i class="fas fa-arrow-left"></i> Ver lote</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="main">

  {{-- CABECERA DEL LOTE --}}
  <div class="lote-info">
    <div class="lote-info-left">
      <div class="lote-thumb">
        @if($lote->imagenes->first())
          <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="">
        @else
          <i class="fas fa-coffee"></i>
        @endif
      </div>
      <div>
        <div class="lote-name">{{ $lote->variedad }}</div>
        <div class="lote-code">{{ $lote->codigo_lote }}</div>
      </div>
    </div>
    <div class="lote-stats">
      <div class="lote-stat"><div class="lote-stat-val">{{ number_format($lote->peso_kg, 0) }} kg</div><div class="lote-stat-lbl">Peso</div></div>
      <div class="lote-stat"><div class="lote-stat-val">{{ number_format($lote->altura_msnm, 0) }}</div><div class="lote-stat-lbl">msnm</div></div>
      <div class="lote-stat"><div class="lote-stat-val">{{ $lote->fecha_cosecha->format('d/m/Y') }}</div><div class="lote-stat-lbl">Cosecha</div></div>
    </div>
  </div>

  {{-- CONTENIDO --}}
  <div class="content-grid">

    {{-- QR --}}
    <div class="card">
      <div class="card-title"><i class="fas fa-qrcode"></i> Código QR del lote</div>
      <div class="qr-box">
        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(220)->margin(2)->errorCorrection('H')->generate(route('trazabilidad.lote', $lote->codigo_lote)) !!}
      </div>
      <a href="{{ route('caficultor.lotes.qr.descargar', $lote->id) }}" class="btn-dl btn-primary">
        <i class="fas fa-download"></i> Descargar QR (SVG)
      </a>
      <a href="{{ route('caficultor.lotes.qr.etiqueta', $lote->id) }}" class="btn-dl btn-amber">
        <i class="fas fa-file-pdf"></i> Descargar etiqueta (PDF)
      </a>
      <a href="{{ route('trazabilidad.lote', $lote->codigo_lote) }}" target="_blank" class="btn-dl btn-blue">
        <i class="fas fa-external-link-alt"></i> Ver trazabilidad pública
      </a>
    </div>

    {{-- INSTRUCCIONES --}}
    <div class="card">
      <div class="card-title"><i class="fas fa-info-circle"></i> ¿Cómo usar el QR?</div>
      <div class="step">
        <div class="step-num">1</div>
        <div><div class="step-title">Descarga el QR</div><div class="step-desc">Descarga el SVG o el PDF con la etiqueta completa lista para imprimir.</div></div>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <div><div class="step-title">Imprime</div><div class="step-desc">Imprime en etiquetas adhesivas o directamente en tus empaques de café.</div></div>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <div><div class="step-title">Pega en tus productos</div><div class="step-desc">Coloca el QR en las bolsas de café para verificar la trazabilidad al instante.</div></div>
      </div>
      <div class="step">
        <div class="step-num">4</div>
        <div><div class="step-title">Verificación instantánea</div><div class="step-desc">Cualquier persona puede escanear y ver toda la información del lote.</div></div>
      </div>
      <div class="tip">
        <i class="fas fa-lightbulb"></i>
        <span>El QR apunta directamente a la página de trazabilidad pública de este lote. No caduca y siempre estará disponible.</span>
      </div>
    </div>

  </div>

  {{-- URL --}}
  <div class="url-card">
    <div class="card-title" style="margin-bottom:12px">
      <i class="fas fa-link" style="color:var(--c500)"></i> URL de trazabilidad
    </div>
    <div class="url-row">
      <input type="text" id="urlTrazabilidad" value="{{ route('trazabilidad.lote', $lote->codigo_lote) }}" readonly class="url-input">
      <button onclick="copiarURL()" class="btn-copy" id="btn-copy-url">
        <i class="fas fa-copy"></i> Copiar
      </button>
    </div>
    <div class="url-hint"><i class="fas fa-info-circle"></i> Esta URL puede compartirse directamente sin necesidad del código QR.</div>
  </div>

</div>
</div>

<script>
function copiarURL() {
  const input = document.getElementById('urlTrazabilidad');
  const btn = document.getElementById('btn-copy-url');
  input.select();
  try {
    navigator.clipboard.writeText(input.value).then(() => {
      btn.innerHTML = '<i class="fas fa-check"></i> ¡Copiado!';
      setTimeout(() => { btn.innerHTML = '<i class="fas fa-copy"></i> Copiar'; }, 2000);
    });
  } catch(e) {
    document.execCommand('copy');
    btn.innerHTML = '<i class="fas fa-check"></i> ¡Copiado!';
    setTimeout(() => { btn.innerHTML = '<i class="fas fa-copy"></i> Copiar'; }, 2000);
  }
}
</script>
@endsection
