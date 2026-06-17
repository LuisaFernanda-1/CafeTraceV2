@extends('layouts.app')

@section('title', 'Trazabilidad · ' . $lote->codigo_lote . ' · CaféTrace')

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
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--txt);min-height:100vh}

/* NAV */
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 2px 14px rgba(0,0,0,0.35)}
.nav-brand{display:flex;align-items:center;gap:12px}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);overflow:hidden;background:rgba(255,255,255,0.08)}
.nav-logo img{width:100%;height:100%;object-fit:cover;display:block}
.nav-title{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase}
.nav-right{display:flex;align-items:center;gap:10px}
.verified-badge{display:flex;align-items:center;gap:7px;background:rgba(253,230,138,0.12);border:1px solid rgba(253,230,138,0.25);padding:7px 16px;border-radius:999px}
.verified-dot{width:7px;height:7px;border-radius:50%;background:var(--c200);animation:dotPulse 1.8s infinite}
@keyframes dotPulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.7)}}
.verified-txt{font-size:11px;color:var(--c200);font-weight:700;letter-spacing:0.3px}
.btn-home{display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.7);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s;border:1px solid rgba(255,255,255,0.12)}
.btn-home:hover{background:rgba(255,255,255,0.14);color:#fff}

/* MAIN */
.main{max-width:1000px;margin:0 auto;padding:28px 20px 60px}

/* HERO */
.hero{background:linear-gradient(145deg,var(--c950) 0%,var(--c800) 45%,var(--c700) 75%,var(--c600) 100%);border-radius:20px;padding:26px 28px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;width:350px;height:350px;border-radius:50%;background:rgba(255,255,255,0.04);top:-180px;right:-80px;pointer-events:none}
.hero::after{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.03);bottom:-100px;left:140px;pointer-events:none}
.hero-left{display:flex;align-items:center;gap:18px;position:relative;z-index:1}
.hero-icon{width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.14);border:1.5px solid rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.hero-label{font-size:11px;color:rgba(255,255,255,0.55);letter-spacing:1.5px;text-transform:uppercase;font-weight:600;margin-bottom:5px}
.hero-code{font-size:21px;font-weight:800;color:#fff;letter-spacing:1.5px;font-family:monospace}
.hero-verified{position:relative;z-index:1;display:flex;align-items:center;gap:8px;background:rgba(253,230,138,0.1);border:1.5px solid rgba(253,230,138,0.2);padding:10px 18px;border-radius:999px}
.hero-check{font-size:16px;color:var(--c200)}
.hero-verified-txt{font-size:12px;font-weight:700;color:var(--c200)}

/* GRID */
.grid-2{display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:18px;overflow:hidden;margin-bottom:18px;transition:border-color 0.2s}
.card:last-child{margin-bottom:0}
.card-header{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;background:var(--bg)}
.card-header i{font-size:16px;color:var(--c500);flex-shrink:0}
.card-header-title{font-size:14px;font-weight:700;color:var(--txt);letter-spacing:-0.1px}
.card-body{padding:20px 22px}

/* GALLERY */
.gallery-main{width:100%;height:280px;object-fit:cover;display:block;background:linear-gradient(135deg,var(--c800),var(--c950));transition:opacity 0.2s}
.gallery-thumbs{display:flex;gap:8px;padding:12px 22px;overflow-x:auto;background:var(--bg);border-top:1px solid var(--border)}
.thumb{width:54px;height:54px;border-radius:9px;object-fit:cover;cursor:pointer;border:2px solid transparent;flex-shrink:0;transition:all 0.15s}
.thumb:hover{border-color:var(--c400);transform:scale(1.05)}

/* BADGES */
.badges{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
.badge{display:inline-flex;align-items:center;gap:6px;padding:5px 13px;border-radius:999px;font-size:11px;font-weight:700}
.badge-org{background:#fef3c7;color:var(--c600)}
.badge-justo{background:#eff6ff;color:#1d4ed8}
.badge-estado{background:var(--c50);color:var(--c700)}

/* STATS ROW */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px}
.stat{background:var(--bg);border:1px solid var(--border);border-radius:13px;padding:15px;text-align:center;transition:border-color 0.15s}
.stat:hover{border-color:var(--c300)}
.stat-val{font-size:18px;font-weight:800;color:var(--txt);line-height:1;letter-spacing:-0.3px}
.stat-lbl{font-size:10px;color:var(--hint);margin-top:4px;text-transform:uppercase;letter-spacing:0.8px;font-weight:700}
.stat-icon{font-size:18px;color:var(--c400);margin-bottom:7px;display:block}

/* DESCRIPCIÓN */
.desc{font-size:13.5px;color:var(--muted);line-height:1.8;margin-bottom:20px;padding:16px;background:var(--bg);border-radius:12px;border:1px solid var(--border)}

/* TIMELINE PRODUCCIÓN */
.tl-prod{position:relative;padding-left:36px}
.tl-prod::before{content:'';position:absolute;left:11px;top:12px;bottom:12px;width:2px;background:linear-gradient(to bottom,var(--c600),var(--c300))}
.tl-item{position:relative;margin-bottom:20px}
.tl-item:last-child{margin-bottom:0}
.tl-circle{position:absolute;left:-36px;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:2px solid rgba(255,255,255,0.3)}
.tl-circle i{font-size:10px;color:#fff}
.tl-c-harvest{background:var(--c700)}
.tl-c-depulp{background:#185fa5}
.tl-c-ferm{background:#534ab7}
.tl-c-wash{background:#0891b2}
.tl-c-dry{background:var(--c400)}
.tl-title{font-size:13.5px;font-weight:700;color:var(--txt)}
.tl-date{font-size:12px;color:var(--hint);margin-top:2px;font-weight:500}

/* CAFICULTOR CARD */
.caf-avatar{width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;margin:0 auto 12px;border:3px solid var(--c100);box-shadow:0 4px 16px rgba(107,47,6,0.2)}
.caf-avatar i{font-size:28px;color:rgba(255,255,255,0.8)}
.caf-name{font-size:16px;font-weight:800;color:var(--txt);text-align:center;letter-spacing:-0.2px}
.caf-role{font-size:11px;color:var(--hint);margin-top:3px;text-align:center;text-transform:uppercase;letter-spacing:1px;font-weight:700}
.caf-divider{height:1px;background:var(--border);margin:16px 0}
.caf-row{display:flex;align-items:flex-start;gap:11px;margin-bottom:13px}
.caf-row:last-child{margin-bottom:0}
.caf-row i{font-size:14px;color:var(--c500);flex-shrink:0;margin-top:2px;width:16px;text-align:center}
.caf-lbl{font-size:10px;color:var(--hint);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px}
.caf-val{font-size:13px;font-weight:600;color:var(--txt)}

/* VERIFICACIÓN */
.verif{background:linear-gradient(145deg,var(--c50),var(--c100));border:1.5px solid var(--c200);border-radius:18px;padding:20px}
.verif-title{font-size:14px;font-weight:800;color:var(--c700);display:flex;align-items:center;gap:9px;margin-bottom:16px;letter-spacing:-0.1px}
.verif-item{display:flex;align-items:center;gap:9px;margin-bottom:11px;font-size:13px;color:var(--muted);font-weight:500}
.verif-item:last-child{margin-bottom:0}
.verif-item i{font-size:14px;color:var(--c500);flex-shrink:0}

/* BLOCKCHAIN MEJORADO */
.bc-wrap{margin-top:4px;margin-bottom:0}
.bc-verified{background:linear-gradient(145deg,#050d14,#0a1a1a,#051408);border:1.5px solid rgba(34,197,94,0.22);border-radius:20px;padding:22px 24px;position:relative;overflow:hidden}
.bc-verified::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 20% 60%,rgba(34,197,94,0.07) 0%,transparent 65%);pointer-events:none}
.bc-pending{background:linear-gradient(145deg,var(--c950),var(--c900));border:1.5px solid rgba(253,230,138,0.18);border-radius:20px;padding:22px 24px;position:relative;overflow:hidden}
.bc-pending::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 80% 20%,rgba(253,230,138,0.05) 0%,transparent 65%);pointer-events:none}

.bc-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;position:relative;z-index:1}
.bc-title{font-size:15px;font-weight:800;color:#fff;display:flex;align-items:center;gap:9px;letter-spacing:-0.2px}
.bc-title i{font-size:16px}

.pill-ok{display:inline-flex;align-items:center;gap:7px;background:rgba(34,197,94,0.12);border:1.5px solid rgba(34,197,94,0.3);padding:6px 14px;border-radius:999px}
.pill-ok-dot{width:8px;height:8px;border-radius:50%;background:#22c55e;flex-shrink:0;animation:bcGlow 2s infinite}
@keyframes bcGlow{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,0.5)}50%{box-shadow:0 0 0 5px rgba(34,197,94,0)}}
.pill-ok-txt{font-size:11.5px;font-weight:700;color:#4ade80;letter-spacing:0.2px}

.pill-pending{display:inline-flex;align-items:center;gap:7px;background:rgba(253,230,138,0.08);border:1.5px solid rgba(253,230,138,0.22);padding:6px 14px;border-radius:999px}
.pill-pending-dot{width:8px;height:8px;border-radius:50%;background:var(--c200);flex-shrink:0;animation:dotPulse 1.8s infinite}
.pill-pending-txt{font-size:11.5px;font-weight:700;color:var(--c200);letter-spacing:0.2px}

.bc-body{position:relative;z-index:1}
.bc-hash-label{font-size:10px;color:rgba(255,255,255,0.32);font-weight:700;text-transform:uppercase;letter-spacing:0.9px;margin-bottom:7px;display:flex;align-items:center;gap:6px}
.bc-hash-label i{font-size:10px;color:rgba(34,197,94,0.55)}
.bc-hash-short{font-family:monospace;font-size:15px;font-weight:700;color:rgba(255,255,255,0.88);letter-spacing:1.5px;margin-bottom:10px}
.bc-hash-box{background:rgba(0,0,0,0.32);border:1px solid rgba(34,197,94,0.1);border-radius:10px;padding:11px 14px;font-family:monospace;font-size:10px;color:rgba(255,255,255,0.5);word-break:break-all;line-height:1.85;letter-spacing:0.3px;margin-bottom:12px}
.bc-hash-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.bc-copy-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;background:rgba(34,197,94,0.1);border:1.5px solid rgba(34,197,94,0.22);color:#4ade80;font-size:12px;font-weight:700;cursor:pointer;transition:all 0.2s;font-family:inherit}
.bc-copy-btn:hover{background:rgba(34,197,94,0.18);border-color:rgba(34,197,94,0.42)}
.bc-copy-btn.copied{background:rgba(34,197,94,0.25);border-color:#4ade80;color:#86efac}
.bc-immutable-note{font-size:11px;color:rgba(255,255,255,0.28);display:flex;align-items:center;gap:5px;font-weight:500}
.bc-immutable-note i{font-size:11px;color:rgba(34,197,94,0.45)}

.bc-meta{display:flex;gap:24px;flex-wrap:wrap;margin-top:16px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.06);position:relative;z-index:1}
.bc-meta-item{display:flex;flex-direction:column;gap:3px}
.bc-meta-lbl{font-size:10px;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:0.7px;font-weight:700;display:flex;align-items:center;gap:5px}
.bc-meta-lbl i{font-size:10px;color:rgba(34,197,94,0.45)}
.bc-meta-val{font-size:13px;color:rgba(255,255,255,0.65);font-weight:600}

.bc-pending-body{text-align:center;padding:8px 0 4px;position:relative;z-index:1}
.bc-pending-icon-wrap{width:64px;height:64px;border-radius:50%;background:rgba(253,230,138,0.08);border:1.5px solid rgba(253,230,138,0.18);display:flex;align-items:center;justify-content:center;margin:0 auto 14px}
.bc-pending-icon-wrap i{font-size:26px;color:var(--c300)}
.bc-pending-title{font-size:15px;font-weight:800;color:rgba(255,255,255,0.75);margin-bottom:8px}
.bc-pending-desc{font-size:12.5px;color:rgba(255,255,255,0.38);line-height:1.75;max-width:340px;margin:0 auto}

/* FOOTER */
.page-footer{text-align:center;padding:32px 20px;color:var(--hint);font-size:12px}
.page-footer a{color:var(--c500);text-decoration:none;font-weight:600}
.page-footer a:hover{color:var(--c700)}

@media(max-width:760px){.grid-2{grid-template-columns:1fr}.stats-row{grid-template-columns:repeat(3,1fr)}.hero{flex-direction:column}.main{padding:16px 14px 48px}}
@media(max-width:440px){.stats-row{grid-template-columns:1fr 1fr}.hero-code{font-size:16px}.verified-badge{display:none}}
</style>

<div>
{{-- NAV --}}
<nav class="nav">
  <div class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/CafeTrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-title">CaféTrace</div><div class="nav-sub">Trazabilidad pública</div></div>
  </div>
  <div class="nav-right">
    @if($lote->hash_blockchain)
    <div class="verified-badge">
      <span class="verified-dot"></span>
      <span class="verified-txt">Verificado en blockchain</span>
    </div>
    @endif
    <a href="/" class="btn-home"><i class="fas fa-home"></i> Inicio</a>
  </div>
</nav>

<div class="main">

  {{-- HERO --}}
  <div class="hero">
    <div class="hero-left">
      <div class="hero-icon">
        <i class="fas fa-coffee" style="font-size:22px;color:#fff"></i>
      </div>
      <div>
        <div class="hero-label">Código de trazabilidad</div>
        <div class="hero-code">{{ $lote->codigo_lote }}</div>
      </div>
    </div>
    @if($lote->hash_blockchain)
    <div class="hero-verified">
      <i class="fas fa-shield-alt hero-check"></i>
      <span class="hero-verified-txt">Trazabilidad verificada</span>
    </div>
    @else
    <div class="hero-verified" style="background:rgba(253,230,138,0.07);border-color:rgba(253,230,138,0.15)">
      <i class="fas fa-clock hero-check" style="color:var(--c200)"></i>
      <span class="hero-verified-txt" style="color:var(--c200)">Registro pendiente</span>
    </div>
    @endif
  </div>

  <div class="grid-2">

    {{-- COLUMNA PRINCIPAL --}}
    <div>

      {{-- GALERÍA --}}
      @if($lote->imagenes->count() > 0)
      <div class="card">
        <img id="imgMain" class="gallery-main" src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="{{ $lote->variedad }}">
        @if($lote->imagenes->count() > 1)
        <div class="gallery-thumbs">
          @foreach($lote->imagenes as $img)
          <img class="thumb" src="{{ asset('storage/' . $img->ruta_imagen) }}"
               onclick="document.getElementById('imgMain').src=this.src" alt="">
          @endforeach
        </div>
        @endif
      </div>
      @endif

      {{-- INFO LOTE --}}
      <div class="card">
        <div class="card-header">
          <i class="fas fa-info-circle"></i>
          <span class="card-header-title">Café {{ $lote->variedad }}</span>
        </div>
        <div class="card-body">

          <div class="badges">
            @if($lote->es_organico)
              <span class="badge badge-org"><i class="fas fa-leaf"></i> Orgánico</span>
            @endif
            @if($lote->comercio_justo)
              <span class="badge badge-justo"><i class="fas fa-handshake"></i> Comercio Justo</span>
            @endif
            <span class="badge badge-estado"><i class="fas fa-circle" style="font-size:8px"></i> {{ ucfirst($lote->estado) }}</span>
            @if($lote->puntaje_calidad)
              <span class="badge" style="background:#fef3c7;color:var(--c600)"><i class="fas fa-star"></i> {{ $lote->puntaje_calidad }}/100</span>
            @endif
          </div>

          <div class="stats-row">
            <div class="stat">
              <i class="fas fa-weight-hanging stat-icon"></i>
              <div class="stat-val">{{ number_format($lote->peso_kg, 0) }}<span style="font-size:12px;font-weight:500"> kg</span></div>
              <div class="stat-lbl">Peso total</div>
            </div>
            <div class="stat">
              <i class="fas fa-mountain stat-icon"></i>
              <div class="stat-val">{{ number_format($lote->altura_msnm, 0) }}</div>
              <div class="stat-lbl">msnm</div>
            </div>
            <div class="stat">
              <i class="fas fa-calendar-alt stat-icon"></i>
              <div class="stat-val" style="font-size:13px">{{ $lote->fecha_cosecha->format('d/m/Y') }}</div>
              <div class="stat-lbl">Cosecha</div>
            </div>
          </div>

          @if($lote->descripcion)
            <div class="desc">{{ $lote->descripcion }}</div>
          @endif

          {{-- PROCESO PRODUCTIVO --}}
          <div class="card-header" style="padding:0 0 13px;border-bottom:1px solid var(--border);margin-bottom:18px;background:transparent">
            <i class="fas fa-route"></i>
            <span class="card-header-title">Proceso de producción</span>
          </div>
          <div class="tl-prod">
            @if($lote->fecha_cosecha)
            <div class="tl-item">
              <div class="tl-circle tl-c-harvest"><i class="fas fa-seedling"></i></div>
              <div><div class="tl-title">Cosecha</div><div class="tl-date">{{ $lote->fecha_cosecha->isoFormat('D [de] MMMM [de] YYYY') }}</div></div>
            </div>
            @endif
            @if($lote->fecha_despulpado)
            <div class="tl-item">
              <div class="tl-circle tl-c-depulp"><i class="fas fa-tint"></i></div>
              <div><div class="tl-title">Despulpado</div><div class="tl-date">{{ $lote->fecha_despulpado->isoFormat('D [de] MMMM [de] YYYY') }}</div></div>
            </div>
            @endif
            @if($lote->fecha_fermentacion)
            <div class="tl-item">
              <div class="tl-circle tl-c-ferm"><i class="fas fa-flask"></i></div>
              <div><div class="tl-title">Fermentación</div><div class="tl-date">{{ $lote->fecha_fermentacion->isoFormat('D [de] MMMM [de] YYYY') }}</div></div>
            </div>
            @endif
            @if($lote->fecha_lavado)
            <div class="tl-item">
              <div class="tl-circle tl-c-wash"><i class="fas fa-water"></i></div>
              <div><div class="tl-title">Lavado</div><div class="tl-date">{{ $lote->fecha_lavado->isoFormat('D [de] MMMM [de] YYYY') }}</div></div>
            </div>
            @endif
            @if($lote->fecha_secado)
            <div class="tl-item">
              <div class="tl-circle tl-c-dry"><i class="fas fa-sun"></i></div>
              <div><div class="tl-title">Secado</div><div class="tl-date">{{ $lote->fecha_secado->isoFormat('D [de] MMMM [de] YYYY') }}</div></div>
            </div>
            @endif
          </div>
        </div>
      </div>

    </div>

    {{-- COLUMNA LATERAL --}}
    <div>

      {{-- CAFICULTOR --}}
      <div class="card">
        <div class="card-header">
          <i class="fas fa-user-circle"></i>
          <span class="card-header-title">Productor</span>
        </div>
        <div class="card-body">
          <div class="caf-avatar"><i class="fas fa-user"></i></div>
          <div class="caf-name">{{ $lote->caficultor->name }}</div>
          <div class="caf-role">Caficultor certificado</div>
          <div class="caf-divider"></div>
          @if($lote->caficultor->nombre_finca ?? null)
          <div class="caf-row">
            <i class="fas fa-home"></i>
            <div><div class="caf-lbl">Finca</div><div class="caf-val">{{ $lote->caficultor->nombre_finca }}</div></div>
          </div>
          @endif
          @if($lote->caficultor->departamento ?? null)
          <div class="caf-row">
            <i class="fas fa-map-marker-alt"></i>
            <div><div class="caf-lbl">Ubicación</div><div class="caf-val">{{ $lote->caficultor->municipio ? $lote->caficultor->municipio . ', ' : '' }}{{ $lote->caficultor->departamento }}</div></div>
          </div>
          @endif
          @if($lote->caficultor->hectareas ?? null)
          <div class="caf-row">
            <i class="fas fa-expand-arrows-alt"></i>
            <div><div class="caf-lbl">Extensión</div><div class="caf-val">{{ $lote->caficultor->hectareas }} hectáreas</div></div>
          </div>
          @endif
        </div>
      </div>

      {{-- VERIFICACIÓN --}}
      <div class="verif">
        <div class="verif-title">
          <i class="fas fa-shield-alt" style="font-size:16px"></i> Verificación CaféTrace
        </div>
        <div class="verif-item"><i class="fas fa-check-circle"></i> Trazabilidad 100% verificada</div>
        <div class="verif-item"><i class="fas fa-check-circle"></i> Información auténtica del productor</div>
        <div class="verif-item"><i class="fas fa-check-circle"></i> Proceso documentado paso a paso</div>
        <div class="verif-item"><i class="fas fa-check-circle"></i> Sin intermediarios · Directo del campo</div>
      </div>

    </div>
  </div>

  {{-- BLOCKCHAIN VERIFICACIÓN --}}
  <div class="bc-wrap">
    @if($lote->hash_blockchain)
    <div class="bc-verified">
      <div class="bc-header">
        <div class="bc-title">
          <i class="fas fa-link" style="color:#4ade80"></i>
          Registro en Blockchain
        </div>
        <div class="pill-ok">
          <span class="pill-ok-dot"></span>
          <span class="pill-ok-txt">Verificado · Inmutable</span>
        </div>
      </div>

      <div class="bc-body">
        <div class="bc-hash-label"><i class="fas fa-fingerprint"></i> Hash de verificación SHA-256</div>
        <div class="bc-hash-short">
          {{ strtoupper(substr($lote->hash_blockchain, 0, 8)) }}…{{ strtoupper(substr($lote->hash_blockchain, -8)) }}
        </div>
        <div class="bc-hash-box">{{ $lote->hash_blockchain }}</div>
        <div class="bc-hash-actions">
          <button class="bc-copy-btn" id="bc-copy-btn" onclick="copyHash()">
            <i class="fas fa-copy" id="bc-copy-icon"></i>
            <span id="bc-copy-label">Copiar hash</span>
          </button>
          <span class="bc-immutable-note">
            <i class="fas fa-lock"></i>
            Este hash no puede ser modificado. Cualquier cambio en los datos produciría un hash diferente.
          </span>
        </div>
      </div>

      <div class="bc-meta">
        @if($lote->fecha_registro_blockchain)
        <div class="bc-meta-item">
          <span class="bc-meta-lbl"><i class="fas fa-calendar-check"></i> Fecha de registro</span>
          <span class="bc-meta-val">{{ $lote->fecha_registro_blockchain->isoFormat('D [de] MMMM [de] YYYY') }}</span>
        </div>
        <div class="bc-meta-item">
          <span class="bc-meta-lbl"><i class="fas fa-clock"></i> Hora (UTC-5)</span>
          <span class="bc-meta-val">{{ $lote->fecha_registro_blockchain->format('H:i:s') }}</span>
        </div>
        <div class="bc-meta-item">
          <span class="bc-meta-lbl"><i class="fas fa-hourglass-half"></i> Antigüedad</span>
          <span class="bc-meta-val">{{ $lote->fecha_registro_blockchain->diffForHumans() }}</span>
        </div>
        @endif
        <div class="bc-meta-item">
          <span class="bc-meta-lbl"><i class="fas fa-code-branch"></i> Lote</span>
          <span class="bc-meta-val" style="font-family:monospace;letter-spacing:0.5px">{{ $lote->codigo_lote }}</span>
        </div>
      </div>
    </div>

    @else
    <div class="bc-pending">
      <div class="bc-header">
        <div class="bc-title">
          <i class="fas fa-link" style="color:var(--c300)"></i>
          Registro en Blockchain
        </div>
        <div class="pill-pending">
          <span class="pill-pending-dot"></span>
          <span class="pill-pending-txt">En proceso</span>
        </div>
      </div>
      <div class="bc-pending-body">
        <div class="bc-pending-icon-wrap">
          <i class="fas fa-hourglass-half"></i>
        </div>
        <div class="bc-pending-title">Registro en curso</div>
        <div class="bc-pending-desc">
          La información de este lote está siendo registrada en la cadena de bloques.
          Una vez completado, aparecerá aquí el hash de verificación y la marca de tiempo inmutable.
        </div>
      </div>
    </div>
    @endif
  </div>

  <div class="page-footer">
    <strong>CaféTrace</strong> — Trazabilidad del café colombiano ·
    <a href="/">cafetrace.co</a>
  </div>

</div>
</div>
<script>
function copyHash() {
  const hash = @json($lote->hash_blockchain ?? '');
  if (!hash) return;
  navigator.clipboard.writeText(hash).then(() => {
    const btn   = document.getElementById('bc-copy-btn');
    const icon  = document.getElementById('bc-copy-icon');
    const label = document.getElementById('bc-copy-label');
    btn.classList.add('copied');
    icon.className  = 'fas fa-check';
    label.textContent = '¡Copiado!';
    setTimeout(() => {
      btn.classList.remove('copied');
      icon.className  = 'fas fa-copy';
      label.textContent = 'Copiar hash';
    }, 2500);
  });
}
</script>
@endsection
