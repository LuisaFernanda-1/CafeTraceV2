@extends('layouts.app')

@section('title', 'Checkout · CaféTrace')

@section('content')
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
  --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
  --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
  --bg:#f5f0ea;--surface:#fff;--border:#e8e0d6;--border2:#d6cab8;
  --txt:#1e130a;--muted:#7c5a3c;--hint:#b8967a;
  --ok:#16a34a;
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

/* MAIN */
.main{padding:28px;max-width:1080px;margin:0 auto}
.page-header{margin-bottom:24px}
.page-title{font-size:22px;font-weight:800;color:var(--txt);letter-spacing:-0.4px}
.page-sub{font-size:13px;color:var(--muted);margin-top:3px}

/* STEPPER */
.stepper{background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:20px 32px;margin-bottom:24px;display:flex;align-items:center;justify-content:center;gap:0;box-shadow:0 2px 12px rgba(0,0,0,0.05)}
.step{display:flex;align-items:center;gap:10px}
.step-bubble{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;flex-shrink:0;transition:all 0.2s}
.sb-done{background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;box-shadow:0 3px 10px rgba(107,47,6,0.3)}
.sb-active{background:linear-gradient(135deg,var(--c800),var(--c600));color:#fff;box-shadow:0 3px 14px rgba(107,47,6,0.4)}
.sb-pending{background:var(--bg);border:2px solid var(--border);color:var(--hint)}
.step-text{}
.step-num{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--hint)}
.step-lbl{font-size:13px;font-weight:800;letter-spacing:-0.1px}
.lbl-done{color:var(--c600)}
.lbl-active{color:var(--txt)}
.lbl-pending{color:var(--hint)}
.step-line{flex:1;max-width:80px;height:2px;background:var(--border);margin:0 10px;border-radius:2px}
.step-line.done{background:linear-gradient(90deg,var(--c600),var(--c400))}

/* LAYOUT */
.layout{display:grid;grid-template-columns:1fr 296px;gap:22px;align-items:start}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:20px;overflow:hidden;margin-bottom:18px;box-shadow:0 2px 12px rgba(0,0,0,0.05)}
.card:last-child{margin-bottom:0}
.card-header{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px}
.card-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
.ci-brown{background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff}
.ci-amber{background:linear-gradient(135deg,var(--c400),var(--c300));color:#fff}
.ci-slate{background:linear-gradient(135deg,#475569,#334155);color:#fff}
.ci-green{background:linear-gradient(135deg,#16a34a,#15803d);color:#fff}
.card-title{font-size:14px;font-weight:800;color:var(--txt);letter-spacing:-0.1px}
.card-sub{font-size:11.5px;color:var(--muted);margin-top:1px;font-weight:500}
.card-body{padding:20px 22px}

/* PRODUCTOS */
.checkout-item{display:grid;grid-template-columns:62px 1fr;gap:14px;align-items:center;padding:14px;border-radius:14px;border:1px solid var(--border);margin-bottom:10px;transition:border-color 0.15s,background 0.15s}
.checkout-item:last-child{margin-bottom:0}
.checkout-item:hover{border-color:var(--c200);background:#fdf9f5}
.ci-thumb{width:62px;height:62px;border-radius:12px;overflow:hidden;background:linear-gradient(145deg,var(--c700),var(--c950));display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(107,47,6,0.2)}
.ci-thumb img{width:100%;height:100%;object-fit:cover}
.ci-thumb i{font-size:20px;color:rgba(255,255,255,0.2)}
.ci-variedad{font-size:14px;font-weight:800;color:var(--txt);letter-spacing:-0.1px}
.ci-meta{display:flex;align-items:center;gap:8px;margin-top:4px;flex-wrap:wrap}
.badge-code{display:inline-flex;align-items:center;gap:3px;padding:2px 7px;border-radius:5px;background:var(--c50);border:1px solid var(--c100);font-size:9.5px;font-weight:700;color:var(--c600);letter-spacing:0.5px;text-transform:uppercase}
.ci-producer{font-size:11.5px;color:var(--muted);display:flex;align-items:center;gap:4px;font-weight:500}
.ci-producer i{font-size:10px;color:var(--c400)}
.ci-price-row{display:flex;align-items:center;justify-content:space-between;margin-top:8px}
.ci-qty{font-size:12px;color:var(--hint);font-weight:500}
.ci-subtotal{font-size:15px;font-weight:800;color:var(--c600)}

/* INSTRUCCIONES DE PAGO */
.pago-steps{display:flex;flex-direction:column;gap:0}
.pago-step{display:flex;gap:16px;align-items:flex-start;padding:18px 0;border-bottom:1px solid var(--border)}
.pago-step:last-child{border-bottom:none;padding-bottom:0}
.pago-num{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(107,47,6,0.25)}
.pago-content{flex:1;min-width:0}
.pago-title{font-size:13.5px;font-weight:800;color:var(--txt);margin-bottom:4px;letter-spacing:-0.1px}
.pago-desc{font-size:12px;color:var(--muted);line-height:1.65;margin-bottom:0}

/* BANCO CARD */
.banco-card{background:var(--bg);border:1.5px solid var(--border);border-radius:14px;padding:16px;margin-top:13px}
.banco-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid var(--border)}
.banco-row:last-child{border-bottom:none;padding-bottom:0}
.banco-lbl{font-size:10.5px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.6px}
.banco-val{font-weight:700;color:var(--txt);font-size:13px}
.banco-total-row{margin-top:12px;padding-top:12px;border-top:2px solid var(--border2);display:flex;justify-content:space-between;align-items:center}
.banco-total-lbl{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.6px}
.banco-total-val{font-size:22px;font-weight:900;color:var(--c600);letter-spacing:-0.5px}

/* MÉTODO PAGO */
.metodo-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-top:14px}
.metodo-opt{display:none}
.metodo-lbl{display:flex;flex-direction:column;align-items:center;gap:6px;padding:12px 6px 10px;border:1.5px solid var(--border);border-radius:14px;cursor:pointer;transition:all 0.18s;text-align:center;background:var(--surface)}
.metodo-lbl:hover{border-color:var(--c300);background:var(--c50)}
.metodo-opt:checked+.metodo-lbl{border-color:var(--c500);background:linear-gradient(135deg,var(--c50),#fff8ed);box-shadow:0 0 0 3px rgba(180,83,9,0.12)}
.metodo-emoji{font-size:24px;line-height:1}
.metodo-name{font-size:10.5px;font-weight:700;color:var(--muted);letter-spacing:0.1px}
.metodo-opt:checked+.metodo-lbl .metodo-name{color:var(--c700)}

/* INPUTS */
.field{margin-top:14px}
.field-label{font-size:11.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:6px;display:block}
.field-input{width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:12px;font-size:13.5px;color:var(--txt);font-family:inherit;outline:none;transition:border-color 0.15s,box-shadow 0.15s;background:var(--surface)}
.field-input:focus{border-color:var(--c400);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.field-textarea{width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:12px;font-size:13px;color:var(--txt);font-family:inherit;outline:none;transition:border-color 0.15s,box-shadow 0.15s;background:var(--surface);resize:vertical;min-height:100px;line-height:1.6}
.field-textarea:focus{border-color:var(--c400);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.field-error{font-size:11.5px;color:#dc2626;margin-top:5px;font-weight:600;display:flex;align-items:center;gap:4px}

/* DATOS DEL COMPRADOR */
.buyer-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.buyer-field{display:flex;flex-direction:column;gap:5px}
.buyer-field--full{grid-column:1/-1}
.buyer-field-label{font-size:10.5px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.6px}
.req{color:#dc2626}
.buyer-field-value{font-size:13.5px;font-weight:600;color:var(--txt);padding:9px 12px;background:var(--bg);border:1.5px solid var(--border);border-radius:10px}
.buyer-field--editable .field-input{margin-top:0}
.buyer-notice{display:flex;align-items:flex-start;gap:9px;margin-top:16px;padding:12px 14px;background:#fffbeb;border:1.5px solid var(--c200);border-radius:12px;font-size:12px;color:var(--muted);line-height:1.6;font-weight:500}
.buyer-notice i{color:var(--c400);font-size:13px;flex-shrink:0;margin-top:1px}

/* ALERTAS DE VALIDACIÓN */
.checkout-alert{display:flex;align-items:center;gap:8px;margin-top:10px;padding:11px 14px;border-radius:11px;font-size:12.5px;font-weight:600;line-height:1.4}
.checkout-alert--error{background:#fef2f2;border:1.5px solid #fecaca;color:#dc2626}
.checkout-alert--warning{background:#fffbeb;border:1.5px solid #fde68a;color:#92400e}
.badge-opcional{display:inline-block;padding:2px 8px;border-radius:20px;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;font-size:10px;font-weight:700;letter-spacing:0.3px;vertical-align:middle;margin-left:6px}
.checkout-alert i{flex-shrink:0;font-size:13px}

/* METODO INFO */
.metodo-info-badge{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:30px;color:#fff;font-size:13px;font-weight:800;margin-bottom:14px;letter-spacing:-0.1px}
.metodo-pasos{display:flex;flex-direction:column;gap:8px;margin-top:14px}
.m-paso{display:flex;align-items:flex-start;gap:10px;font-size:12.5px;color:var(--muted);line-height:1.5;font-weight:500}
.m-paso span{width:22px;height:22px;border-radius:50%;background:var(--c100);border:1.5px solid var(--c200);color:var(--c700);font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
.m-paso strong{color:var(--txt)}
.copy-btn{background:none;border:none;cursor:pointer;color:var(--hint);font-size:12px;padding:0 0 0 6px;transition:color 0.15s;vertical-align:middle}
.copy-btn:hover{color:var(--c600)}
.copy-btn.copied{color:var(--ok)}

/* UPLOAD */
.upload-area{border:2px dashed var(--border2);border-radius:16px;padding:28px 20px;text-align:center;cursor:pointer;transition:all 0.2s;margin-top:14px;position:relative;background:var(--bg)}
.upload-area:hover{border-color:var(--c400);background:var(--c50)}
.upload-area.has-file{border-color:var(--ok);background:#f0fdf4;border-style:solid}
.upload-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.upload-icon{font-size:32px;color:var(--c400);margin-bottom:10px;line-height:1}
.upload-area.has-file .upload-icon{color:var(--ok)}
.upload-text{font-size:13.5px;font-weight:700;color:var(--muted)}
.upload-hint{font-size:11px;color:var(--hint);margin-top:4px}
.upload-filename{font-size:13px;font-weight:700;color:var(--ok);margin-top:4px;display:none}
.upload-area.has-file .upload-filename{display:block}
.upload-area.has-file .upload-hint{display:none}

/* BOTONES */
.form-btns{display:flex;gap:12px;margin-bottom:0;padding-top:4px}
.btn-cancel{flex:1;display:flex;align-items:center;justify-content:center;gap:7px;padding:14px;border-radius:13px;background:var(--surface);border:1.5px solid var(--border);color:var(--muted);font-size:13px;font-weight:700;text-decoration:none;transition:all 0.15s}
.btn-cancel:hover{background:var(--bg);border-color:var(--border2);color:var(--txt)}
.btn-confirmar{flex:2;display:flex;align-items:center;justify-content:center;gap:9px;padding:14px;border-radius:13px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:14px;font-weight:700;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;box-shadow:0 4px 18px rgba(107,47,6,0.35);letter-spacing:-0.1px}
.btn-confirmar:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 6px 24px rgba(107,47,6,0.45)}

/* RESUMEN CARD */
.resumen-card{background:var(--surface);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.05);position:sticky;top:16px}
.resumen-head{padding:18px 22px;background:linear-gradient(135deg,var(--c950),var(--c800));border-bottom:1px solid rgba(255,255,255,0.08)}
.resumen-head-title{font-size:14px;font-weight:800;color:#fff;letter-spacing:-0.1px}
.resumen-head-sub{font-size:11px;color:rgba(255,255,255,0.4);margin-top:2px}
.resumen-body{padding:20px 22px}
.res-row{display:flex;justify-content:space-between;align-items:center;font-size:12.5px;margin-bottom:10px}
.res-lbl{color:var(--muted);font-weight:500}
.res-val{font-weight:700;color:var(--txt)}
.res-divider{height:1px;background:var(--border);margin:14px 0}
.res-total{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:6px}
.res-total-lbl{font-size:13px;font-weight:700;color:var(--txt)}
.res-total-note{font-size:10px;color:var(--hint);margin-top:2px}
.res-total-val{font-size:28px;font-weight:900;color:var(--c700);letter-spacing:-0.8px;line-height:1}
.res-divider2{height:1px;background:var(--border);margin:16px 0}
.dist-label{font-size:10px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px}
.dist-item{display:flex;justify-content:space-between;align-items:center;padding:9px 12px;border-radius:10px;border:1px solid var(--border);background:var(--bg);margin-bottom:8px}
.dist-item:last-child{margin-bottom:0}
.dist-item-left{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--muted);font-weight:600}
.dist-item-left i{font-size:11px;color:var(--c400)}
.dist-item-val{font-size:13px;font-weight:800;color:var(--c600)}
.dist-item-val.soft{color:var(--muted)}
.garantia{background:var(--c50);border:1px solid var(--c100);border-radius:14px;padding:14px;margin-top:16px}
.garantia-title{font-size:12px;font-weight:800;color:var(--c700);display:flex;align-items:center;gap:6px;margin-bottom:10px}
.garantia-row{display:flex;align-items:center;gap:7px;font-size:11.5px;color:var(--muted);margin-bottom:7px;font-weight:500}
.garantia-row:last-child{margin-bottom:0}
.garantia-row i{color:var(--ok);font-size:11px}

@media(max-width:780px){
  .layout{grid-template-columns:1fr}
  .main{padding:16px}
  .metodo-grid{grid-template-columns:repeat(3,1fr)}
  .form-btns{flex-direction:column-reverse}
  .resumen-card{position:static}
  .stepper{padding:16px 20px}
  .step-line{max-width:40px}
}
</style>

<div>
<nav class="nav">
  <a href="{{ route('comprador.carrito') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div>
      <div class="nav-name">CaféTrace</div>
      <div class="nav-sub">Finalizar compra</div>
    </div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('comprador.carrito') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Volver al carrito</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="main">

  {{-- STEPPER --}}
  <div class="stepper">
    <div class="step">
      <div class="step-bubble sb-done"><i class="fas fa-check"></i></div>
      <div class="step-text">
        <div class="step-num">Paso 1</div>
        <div class="step-lbl lbl-done">Carrito</div>
      </div>
    </div>
    <div class="step-line done"></div>
    <div class="step">
      <div class="step-bubble sb-active">2</div>
      <div class="step-text">
        <div class="step-num">Paso 2</div>
        <div class="step-lbl lbl-active">Checkout</div>
      </div>
    </div>
    <div class="step-line"></div>
    <div class="step">
      <div class="step-bubble sb-pending">3</div>
      <div class="step-text">
        <div class="step-num">Paso 3</div>
        <div class="step-lbl lbl-pending">Confirmación</div>
      </div>
    </div>
  </div>

  <div class="page-header">
    <div class="page-title">Finalizar compra</div>
    <div class="page-sub">{{ $items->count() }} {{ $items->count() == 1 ? 'lote' : 'lotes' }} · {{ number_format($items->sum('cantidad_kg'), 2) }} kg · Total ${{ number_format($total, 0) }} COP</div>
  </div>

  <div class="layout">
    <div>
      <form method="POST" action="{{ route('comprador.confirmar-compra') }}" enctype="multipart/form-data" id="checkout-form" novalidate>
        @csrf

        {{-- PRODUCTOS --}}
        <div class="card">
          <div class="card-header">
            <div class="card-icon ci-brown"><i class="fas fa-box"></i></div>
            <div>
              <div class="card-title">Productos a comprar</div>
              <div class="card-sub">{{ $items->count() }} {{ $items->count() == 1 ? 'lote seleccionado' : 'lotes seleccionados' }}</div>
            </div>
          </div>
          <div class="card-body">
            @foreach($items as $item)
            <div class="checkout-item">
              <div class="ci-thumb">
                @if($item->lote->imagenes->first())
                  <img src="{{ asset('storage/'.$item->lote->imagenes->first()->ruta_imagen) }}" alt="{{ $item->lote->variedad }}">
                @else
                  <i class="fas fa-coffee"></i>
                @endif
              </div>
              <div>
                <div class="ci-variedad">{{ $item->lote->variedad }}</div>
                <div class="ci-meta">
                  <span class="badge-code"><i class="fas fa-tag"></i> {{ $item->lote->codigo_lote }}</span>
                  <span class="ci-producer"><i class="fas fa-user-circle"></i> {{ $item->lote->caficultor->name }}</span>
                </div>
                <div class="ci-price-row">
                  <span class="ci-qty">{{ number_format($item->cantidad_kg, 2) }} kg × ${{ number_format($item->lote->precio_por_kg, 0) }}/kg</span>
                  <span class="ci-subtotal">${{ number_format($item->subtotal, 0) }}</span>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        {{-- DATOS DEL COMPRADOR --}}
        @php $buyer = auth()->user(); @endphp
        <div class="card">
          <div class="card-header">
            <div class="card-icon ci-slate"><i class="fas fa-user-circle"></i></div>
            <div>
              <div class="card-title">Datos del comprador</div>
              <div class="card-sub">Se usarán para contacto y entrega · los campos vacíos son editables</div>
            </div>
          </div>
          <div class="card-body">
            <div class="buyer-grid">

              {{-- Nombre --}}
              <div class="buyer-field">
                <div class="buyer-field-label">Nombre completo</div>
                <div class="buyer-field-value">{{ $buyer->name }}</div>
              </div>

              {{-- Email --}}
              <div class="buyer-field">
                <div class="buyer-field-label">Correo electrónico</div>
                <div class="buyer-field-value">{{ $buyer->email }}</div>
              </div>

              {{-- Teléfono --}}
              <div class="buyer-field {{ $buyer->telefono ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">Teléfono <span class="req">*</span></div>
                @if($buyer->telefono)
                  <div class="buyer-field-value">{{ $buyer->telefono }}</div>
                  <input type="hidden" name="telefono" value="{{ $buyer->telefono }}">
                @else
                  <input type="text" name="telefono" class="field-input" placeholder="Ej: 300 123 4567" required>
                  @error('telefono')<p class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>@enderror
                @endif
              </div>

              {{-- Documento --}}
              <div class="buyer-field {{ $buyer->documento ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">Documento de identidad <span class="req">*</span></div>
                @if($buyer->documento)
                  <div class="buyer-field-value">{{ $buyer->documento }}</div>
                  <input type="hidden" name="documento" value="{{ $buyer->documento }}">
                @else
                  <input type="text" name="documento" class="field-input" placeholder="Cédula o NIT" required>
                  @error('documento')<p class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>@enderror
                @endif
              </div>

              {{-- Departamento --}}
              <div class="buyer-field {{ $buyer->departamento ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">Departamento</div>
                @if($buyer->departamento)
                  <div class="buyer-field-value">{{ $buyer->departamento }}</div>
                  <input type="hidden" name="departamento" value="{{ $buyer->departamento }}">
                @else
                  <input type="text" name="departamento" class="field-input" placeholder="Ej: Huila">
                @endif
              </div>

              {{-- Municipio --}}
              <div class="buyer-field {{ $buyer->municipio ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">Municipio</div>
                @if($buyer->municipio)
                  <div class="buyer-field-value">{{ $buyer->municipio }}</div>
                  <input type="hidden" name="municipio" value="{{ $buyer->municipio }}">
                @else
                  <input type="text" name="municipio" class="field-input" placeholder="Ej: Pitalito">
                @endif
              </div>

              {{-- Dirección --}}
              <div class="buyer-field buyer-field--full {{ $buyer->direccion ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">Dirección de entrega <span class="req">*</span></div>
                @if($buyer->direccion)
                  <div class="buyer-field-value">{{ $buyer->direccion }}</div>
                  <input type="hidden" name="direccion" value="{{ $buyer->direccion }}">
                @else
                  <input type="text" name="direccion" class="field-input" placeholder="Calle, barrio, ciudad" required>
                  @error('direccion')<p class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>@enderror
                @endif
              </div>

              {{-- Empresa / NIT (solo si aplica) --}}
              @if($buyer->tipo_comprador === 'empresa' || $buyer->nombre_empresa)
              <div class="buyer-field {{ $buyer->nombre_empresa ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">Nombre de empresa</div>
                @if($buyer->nombre_empresa)
                  <div class="buyer-field-value">{{ $buyer->nombre_empresa }}</div>
                @else
                  <input type="text" name="nombre_empresa" class="field-input" placeholder="Razón social">
                @endif
              </div>
              <div class="buyer-field {{ $buyer->nit ? '' : 'buyer-field--editable' }}">
                <div class="buyer-field-label">NIT</div>
                @if($buyer->nit)
                  <div class="buyer-field-value">{{ $buyer->nit }}</div>
                @else
                  <input type="text" name="nit" class="field-input" placeholder="900.000.000-0">
                @endif
              </div>
              @endif

            </div>

            @if(!$buyer->telefono || !$buyer->direccion || !$buyer->documento)
            <div class="buyer-notice">
              <i class="fas fa-exclamation-triangle"></i>
              Los campos marcados con <strong>*</strong> son obligatorios para completar la compra. Puedes actualizarlos en tu <a href="#" style="color:var(--c600);font-weight:700">perfil</a> para no tener que ingresarlos cada vez.
            </div>
            @endif
          </div>
        </div>

        {{-- INSTRUCCIONES DE PAGO --}}
        <div class="card">
          <div class="card-header">
            <div class="card-icon ci-amber"><i class="fas fa-university"></i></div>
            <div>
              <div class="card-title">Información de pago</div>
              <div class="card-sub">Selecciona cómo vas a pagar y sigue las instrucciones</div>
            </div>
          </div>
          <div class="card-body">
            <div class="pago-steps">

              {{-- PASO 1: Selección del método --}}
              <div class="pago-step">
                <div class="pago-num">1</div>
                <div class="pago-content">
                  <div class="pago-title">¿Cómo vas a pagar?</div>
                  <div class="pago-desc">Elige el método y te mostramos los datos exactos para transferir.</div>
                  <div class="metodo-grid">
                    <div>
                      <input type="radio" name="metodo_pago" id="mp_nequi" value="nequi" class="metodo-opt" required {{ old('metodo_pago') === 'nequi' ? 'checked' : '' }}>
                      <label for="mp_nequi" class="metodo-lbl">
                        <span class="metodo-emoji">📱</span>
                        <span class="metodo-name">Nequi</span>
                      </label>
                    </div>
                    <div>
                      <input type="radio" name="metodo_pago" id="mp_bancolombia" value="bancolombia" class="metodo-opt" {{ old('metodo_pago') === 'bancolombia' ? 'checked' : '' }}>
                      <label for="mp_bancolombia" class="metodo-lbl">
                        <span class="metodo-emoji">🏦</span>
                        <span class="metodo-name">Bancolombia</span>
                      </label>
                    </div>
                    <div>
                      <input type="radio" name="metodo_pago" id="mp_davivienda" value="davivienda" class="metodo-opt" {{ old('metodo_pago') === 'davivienda' ? 'checked' : '' }}>
                      <label for="mp_davivienda" class="metodo-lbl">
                        <span class="metodo-emoji">🏛️</span>
                        <span class="metodo-name">Davivienda</span>
                      </label>
                    </div>
                    <div>
                      <input type="radio" name="metodo_pago" id="mp_pse" value="pse" class="metodo-opt" {{ old('metodo_pago') === 'pse' ? 'checked' : '' }}>
                      <label for="mp_pse" class="metodo-lbl">
                        <span class="metodo-emoji">💻</span>
                        <span class="metodo-name">PSE</span>
                      </label>
                    </div>
                    <div>
                      <input type="radio" name="metodo_pago" id="mp_efectivo" value="efectivo" class="metodo-opt" {{ old('metodo_pago') === 'efectivo' ? 'checked' : '' }}>
                      <label for="mp_efectivo" class="metodo-lbl">
                        <span class="metodo-emoji">💵</span>
                        <span class="metodo-name">Efectivo</span>
                      </label>
                    </div>
                  </div>
                  <div id="metodo-error" class="checkout-alert checkout-alert--error" style="display:none">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Debes seleccionar un método de pago para continuar.</span>
                  </div>
                  @error('metodo_pago')
                    <div class="checkout-alert checkout-alert--error">
                      <i class="fas fa-exclamation-circle"></i>
                      <span>{{ $message }}</span>
                    </div>
                  @enderror
                </div>
              </div>

              {{-- PASO 2: Info dinámica según método --}}
              <div class="pago-step" id="info-pago-wrap" style="display:none">
                <div class="pago-num">2</div>
                <div class="pago-content">
                  <div class="pago-title">Realiza la transferencia</div>
                  <div class="pago-desc">Usa los datos exactos según el método seleccionado.</div>

                  {{-- NEQUI --}}
                  <div class="metodo-info" id="info-nequi" style="display:none">
                    <div class="metodo-info-badge" style="background:#6C31A3">
                      <span>📱</span> Nequi
                    </div>
                    <div class="banco-card">
                      <div class="banco-row">
                        <span class="banco-lbl">Número Nequi</span>
                        <span class="banco-val copy-val" data-copy="3012345678">301 234 5678 <button type="button" class="copy-btn" onclick="copyVal(this)"><i class="fas fa-copy"></i></button></span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Titular</span>
                        <span class="banco-val">CaféTrace S.A.S.</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Concepto</span>
                        <span class="banco-val">Pedido CaféTrace</span>
                      </div>
                      <div class="banco-total-row">
                        <span class="banco-total-lbl">Valor a enviar</span>
                        <span class="banco-total-val">${{ number_format($total, 0) }} COP</span>
                      </div>
                    </div>
                    <div class="metodo-pasos">
                      <div class="m-paso"><span>1</span> Abre la app Nequi</div>
                      <div class="m-paso"><span>2</span> Toca <strong>Pagar</strong> → <strong>A una persona</strong></div>
                      <div class="m-paso"><span>3</span> Ingresa el número <strong>301 234 5678</strong></div>
                      <div class="m-paso"><span>4</span> Ingresa el valor exacto y confirma</div>
                    </div>
                  </div>

                  {{-- BANCOLOMBIA --}}
                  <div class="metodo-info" id="info-bancolombia" style="display:none">
                    <div class="metodo-info-badge" style="background:#FDB813;color:#1a1a1a">
                      <span>🏦</span> Bancolombia
                    </div>
                    <div class="banco-card">
                      <div class="banco-row">
                        <span class="banco-lbl">Tipo de cuenta</span>
                        <span class="banco-val">Cuenta Corriente</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Número de cuenta</span>
                        <span class="banco-val copy-val">200-123456-78 <button type="button" class="copy-btn" onclick="copyVal(this)" data-copy="20012345678"><i class="fas fa-copy"></i></button></span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Titular</span>
                        <span class="banco-val">CaféTrace S.A.S.</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">NIT</span>
                        <span class="banco-val">900.123.456-7</span>
                      </div>
                      <div class="banco-total-row">
                        <span class="banco-total-lbl">Valor a transferir</span>
                        <span class="banco-total-val">${{ number_format($total, 0) }} COP</span>
                      </div>
                    </div>
                    <div class="metodo-pasos">
                      <div class="m-paso"><span>1</span> Ingresa a tu banca en línea o app Bancolombia</div>
                      <div class="m-paso"><span>2</span> Selecciona <strong>Transferencias → A otras cuentas</strong></div>
                      <div class="m-paso"><span>3</span> Banco destino: <strong>Bancolombia</strong> · Tipo: <strong>Corriente</strong></div>
                      <div class="m-paso"><span>4</span> Cuenta: <strong>200-123456-78</strong> · Titular: <strong>CaféTrace S.A.S.</strong></div>
                    </div>
                  </div>

                  {{-- DAVIVIENDA --}}
                  <div class="metodo-info" id="info-davivienda" style="display:none">
                    <div class="metodo-info-badge" style="background:#E30613">
                      <span>🏛️</span> Davivienda
                    </div>
                    <div class="banco-card">
                      <div class="banco-row">
                        <span class="banco-lbl">Tipo de cuenta</span>
                        <span class="banco-val">Cuenta de Ahorros</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Número de cuenta</span>
                        <span class="banco-val copy-val">400-123456-78 <button type="button" class="copy-btn" onclick="copyVal(this)" data-copy="40012345678"><i class="fas fa-copy"></i></button></span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Titular</span>
                        <span class="banco-val">CaféTrace S.A.S.</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">NIT</span>
                        <span class="banco-val">900.123.456-7</span>
                      </div>
                      <div class="banco-total-row">
                        <span class="banco-total-lbl">Valor a transferir</span>
                        <span class="banco-total-val">${{ number_format($total, 0) }} COP</span>
                      </div>
                    </div>
                    <div class="metodo-pasos">
                      <div class="m-paso"><span>1</span> Ingresa a la app o banca web Davivienda</div>
                      <div class="m-paso"><span>2</span> Selecciona <strong>Pagos y transferencias</strong></div>
                      <div class="m-paso"><span>3</span> Banco destino: <strong>Davivienda</strong> · Tipo: <strong>Ahorros</strong></div>
                      <div class="m-paso"><span>4</span> Cuenta: <strong>400-123456-78</strong> · Titular: <strong>CaféTrace S.A.S.</strong></div>
                    </div>
                  </div>

                  {{-- PSE --}}
                  <div class="metodo-info" id="info-pse" style="display:none">
                    <div class="metodo-info-badge" style="background:#003DA5">
                      <span>💻</span> PSE
                    </div>
                    <div class="banco-card">
                      <div class="banco-row">
                        <span class="banco-lbl">Plataforma</span>
                        <span class="banco-val">PSE – Pagos Seguros en Línea</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Empresa</span>
                        <span class="banco-val">CaféTrace S.A.S.</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">NIT</span>
                        <span class="banco-val">900.123.456-7</span>
                      </div>
                      <div class="banco-total-row">
                        <span class="banco-total-lbl">Valor a pagar</span>
                        <span class="banco-total-val">${{ number_format($total, 0) }} COP</span>
                      </div>
                    </div>
                    <div class="metodo-pasos">
                      <div class="m-paso"><span>1</span> Accede al portal PSE desde tu banco</div>
                      <div class="m-paso"><span>2</span> Busca <strong>CaféTrace S.A.S.</strong> en el listado de empresas</div>
                      <div class="m-paso"><span>3</span> Ingresa el valor exacto y tu tipo de persona</div>
                      <div class="m-paso"><span>4</span> Guarda el número de aprobación que te genera PSE</div>
                    </div>
                  </div>

                  {{-- EFECTIVO --}}
                  <div class="metodo-info" id="info-efectivo" style="display:none">
                    <div class="metodo-info-badge" style="background:#16a34a">
                      <span>💵</span> Efectivo
                    </div>
                    <div class="banco-card">
                      <div class="banco-row">
                        <span class="banco-lbl">Modalidad</span>
                        <span class="banco-val">Pago en punto de entrega</span>
                      </div>
                      <div class="banco-row">
                        <span class="banco-lbl">Contacto</span>
                        <span class="banco-val">cafetrace@correo.com · 301 234 5678</span>
                      </div>
                      <div class="banco-total-row">
                        <span class="banco-total-lbl">Valor a entregar</span>
                        <span class="banco-total-val">${{ number_format($total, 0) }} COP</span>
                      </div>
                    </div>
                    <div class="metodo-pasos">
                      <div class="m-paso"><span>1</span> Coordina la entrega con CaféTrace por WhatsApp o correo</div>
                      <div class="m-paso"><span>2</span> El pago se realiza al recibir el lote de café</div>
                      <div class="m-paso"><span>3</span> Solicita un recibo físico como comprobante</div>
                      <div class="m-paso"><span>4</span> Sube una foto del recibo en el paso de comprobante</div>
                    </div>
                  </div>

                </div>
              </div>

            </div>
          </div>
        </div>

        {{-- REFERENCIA DE PAGO --}}
        <div class="card">
          <div class="card-header">
            <div class="card-icon ci-amber"><i class="fas fa-hashtag"></i></div>
            <div>
              <div class="card-title" id="ref-title">Número de referencia o aprobación</div>
              <div class="card-sub" id="ref-desc">El código que te dio la app o el banco al confirmar el pago.</div>
            </div>
          </div>
          <div class="card-body">
            <input type="text" name="referencia_pago" id="referencia_pago" class="field-input" placeholder="Ej: 987654321 o TXN-20240531" value="{{ old('referencia_pago') }}">
            <div id="ref-error" class="checkout-alert checkout-alert--error" style="display:none">
              <i class="fas fa-exclamation-circle"></i>
              <span>Ingresa el número de referencia o aprobación del pago.</span>
            </div>
            @error('referencia_pago')
              <div class="checkout-alert checkout-alert--error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ $message }}</span>
              </div>
            @enderror
          </div>
        </div>

        {{-- COMPROBANTE DE PAGO --}}
        <div class="card">
          <div class="card-header">
            <div class="card-icon ci-green"><i class="fas fa-file-image"></i></div>
            <div>
              <div class="card-title">Comprobante de pago <span class="badge-opcional">Opcional</span></div>
              <div class="card-sub">Foto o captura del recibo · JPG, PNG o PDF · Máx. 5 MB · El caficultor y el admin podrán verlo</div>
            </div>
          </div>
          <div class="card-body">
            <div class="upload-area" id="uploadArea">
              <input type="file" name="comprobante" id="comprobanteInput" accept=".jpg,.jpeg,.png,.pdf">
              <div class="upload-icon"><i class="fas fa-cloud-upload-alt" id="uploadIcon"></i></div>
              <div class="upload-text" id="uploadText">Arrastra aquí o haz clic para subir</div>
              <div class="upload-hint">JPG · PNG · PDF · Máx 5 MB</div>
              <div class="upload-filename" id="uploadFilename"></div>
            </div>
            <div id="comp-warning" class="checkout-alert checkout-alert--warning" style="display:none">
              <i class="fas fa-exclamation-triangle"></i>
              <span>No subiste comprobante. Puedes continuar, pero el caficultor y el administrador no podrán verificar tu pago hasta que lo envíes.</span>
            </div>
            @error('comprobante')
              <div class="checkout-alert checkout-alert--error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ $message }}</span>
              </div>
            @enderror
          </div>
        </div>

        {{-- NOTAS --}}
        <div class="card">
          <div class="card-header">
            <div class="card-icon ci-slate"><i class="fas fa-comment-alt"></i></div>
            <div>
              <div class="card-title">Notas adicionales</div>
              <div class="card-sub">Opcional · instrucciones especiales o dirección</div>
            </div>
          </div>
          <div class="card-body">
            <textarea name="notas" class="field-textarea" placeholder="Instrucciones especiales, dirección de entrega, horarios de recepción, etc.">{{ old('notas') }}</textarea>
          </div>
        </div>

        {{-- BOTONES --}}
        <div class="form-btns">
          <a href="{{ route('comprador.carrito') }}" class="btn-cancel"><i class="fas fa-arrow-left"></i> Volver</a>
          <button type="submit" class="btn-confirmar"><i class="fas fa-lock"></i> Confirmar y enviar comprobante</button>
        </div>

      </form>
    </div>

    {{-- RESUMEN LATERAL --}}
    <div class="resumen-card">
      <div class="resumen-head">
        <div class="resumen-head-title">Resumen del pedido</div>
        <div class="resumen-head-sub">{{ $items->count() }} {{ $items->count() == 1 ? 'lote' : 'lotes' }} · {{ number_format($items->sum('cantidad_kg'), 2) }} kg</div>
      </div>
      <div class="resumen-body">
        <div class="res-row">
          <span class="res-lbl">Subtotal</span>
          <span class="res-val">${{ number_format($subtotal, 0) }}</span>
        </div>
        <div class="res-row">
          <span class="res-lbl">Total kg</span>
          <span class="res-val" style="color:var(--c500)">{{ number_format($items->sum('cantidad_kg'), 2) }} kg</span>
        </div>
        <div class="res-row">
          <span class="res-lbl">Envío</span>
          <span class="res-val" style="color:var(--ok)">A coordinar</span>
        </div>
        <div class="res-divider"></div>
        <div class="res-total">
          <div>
            <div class="res-total-lbl">Tú pagas</div>
            <div class="res-total-note">Impuestos incluidos</div>
          </div>
          <div class="res-total-val">${{ number_format($total, 0) }}</div>
        </div>

        <div class="res-divider2"></div>
        <div class="dist-label">Distribución del pago</div>
        <div class="dist-item">
          <div class="dist-item-left"><i class="fas fa-user"></i> Caficultor (95%)</div>
          <div class="dist-item-val">${{ number_format($subtotal - $comision, 0) }}</div>
        </div>
        <div class="dist-item">
          <div class="dist-item-left"><i class="fas fa-landmark"></i> Plataforma (5%)</div>
          <div class="dist-item-val soft">${{ number_format($comision, 0) }}</div>
        </div>

        <div class="garantia">
          <div class="garantia-title"><i class="fas fa-shield-alt"></i> Pago seguro</div>
          <div class="garantia-row"><i class="fas fa-check-circle"></i> 95% va directo al caficultor</div>
          <div class="garantia-row"><i class="fas fa-check-circle"></i> Trazabilidad verificada</div>
          <div class="garantia-row"><i class="fas fa-check-circle"></i> Sin intermediarios extra</div>
          <div class="garantia-row"><i class="fas fa-check-circle"></i> Comprobante descargable</div>
        </div>
      </div>
    </div>

  </div>
</div>
</div>

<script>
// ── Validación del formulario ─────────────────────────────────
document.getElementById('checkout-form').addEventListener('submit', function (e) {
  let valid = true;

  // 1. Método seleccionado
  const metodo = document.querySelector('input[name="metodo_pago"]:checked');
  const metodoErr = document.getElementById('metodo-error');
  if (!metodo) {
    metodoErr.style.display = 'flex';
    metodoErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    valid = false;
  } else {
    metodoErr.style.display = 'none';
  }

  // 2. Referencia de pago
  const ref = document.getElementById('referencia_pago');
  const refErr = document.getElementById('ref-error');
  if (ref && !ref.value.trim()) {
    refErr.style.display = 'flex';
    if (valid) refErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    valid = false;
  } else if (refErr) {
    refErr.style.display = 'none';
  }

  // 3. Comprobante — opcional, solo muestra advertencia sin bloquear
  const comp = document.getElementById('comprobanteInput');
  const compWarn = document.getElementById('comp-warning');
  if (comp && comp.files.length === 0) {
    if (compWarn) compWarn.style.display = 'flex';
  } else {
    if (compWarn) compWarn.style.display = 'none';
  }

  if (!valid) e.preventDefault();
});

// ── Selección de método de pago ──────────────────────────────
const refTitles = {
  nequi:       'Número de aprobación Nequi',
  bancolombia: 'Número de transacción Bancolombia',
  davivienda:  'Número de transacción Davivienda',
  pse:         'Número de aprobación PSE',
  efectivo:    'Número de recibo o comprobante físico',
};
const refDescs = {
  nequi:       'El código de 10 dígitos que aparece en la notificación de la app Nequi.',
  bancolombia: 'El número de confirmación que Bancolombia muestra al completar la transferencia.',
  davivienda:  'El número de confirmación que Davivienda muestra al completar la operación.',
  pse:         'El número de aprobación CUS que genera PSE al finalizar el pago.',
  efectivo:    'Número del recibo físico o código de confirmación acordado con CaféTrace.',
};

document.querySelectorAll('input[name="metodo_pago"]').forEach(radio => {
  radio.addEventListener('change', function () {
    const val = this.value;

    // Mostrar panel de datos bancarios del método seleccionado
    document.getElementById('info-pago-wrap').style.display = 'flex';

    // Ocultar todos los bloques de info y mostrar el correcto
    document.querySelectorAll('.metodo-info').forEach(el => el.style.display = 'none');
    const target = document.getElementById('info-' + val);
    if (target) target.style.display = 'block';

    // Actualizar textos del paso de referencia
    document.getElementById('ref-title').textContent = refTitles[val] || 'Número de referencia';
    document.getElementById('ref-desc').textContent  = refDescs[val]  || 'Código de confirmación del pago.';
    const refInput = document.getElementById('referencia_pago');
    refInput.placeholder = val === 'efectivo' ? 'Ej: REC-20240531' : 'Ej: 987654321';
  });
});

// Restaurar estado si hay old() value (validación fallida)
(function () {
  const checked = document.querySelector('input[name="metodo_pago"]:checked');
  if (checked) checked.dispatchEvent(new Event('change'));
})();

// ── Comprobante ───────────────────────────────────────────────
document.getElementById('comprobanteInput').addEventListener('change', function () {
  const area     = document.getElementById('uploadArea');
  const icon     = document.getElementById('uploadIcon');
  const text     = document.getElementById('uploadText');
  const filename = document.getElementById('uploadFilename');

  if (this.files[0]) {
    area.classList.add('has-file');
    icon.className = 'fas fa-check-circle';
    text.textContent = 'Archivo listo';
    filename.textContent = this.files[0].name;
  } else {
    area.classList.remove('has-file');
    icon.className = 'fas fa-cloud-upload-alt';
    text.textContent = 'Arrastra aquí o haz clic para subir';
    filename.textContent = '';
  }
});

// ── Copiar al portapapeles ────────────────────────────────────
function copyVal(btn) {
  const text = btn.dataset.copy || btn.closest('.copy-val')?.dataset.copy;
  if (!text) return;
  navigator.clipboard.writeText(text).then(() => {
    btn.classList.add('copied');
    btn.innerHTML = '<i class="fas fa-check"></i>';
    setTimeout(() => {
      btn.classList.remove('copied');
      btn.innerHTML = '<i class="fas fa-copy"></i>';
    }, 2000);
  });
}
</script>
@endsection
