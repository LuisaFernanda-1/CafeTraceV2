<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comprobante {{ $transaccion->codigo_transaccion }}</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: Arial, Helvetica, sans-serif; background:#fff; color:#1a0a00; font-size:13px; }
.page { width:100%; max-width:720px; margin:0 auto; }

/* CABECERA */
.header { background:#1e0e05; padding:0; }
.header-top { padding:20px 30px 16px; display:table; width:100%; }
.header-brand { display:table-cell; vertical-align:middle; }
.brand-name { font-size:22px; font-weight:bold; color:#fde68a; letter-spacing:0.5px; }
.brand-sub  { font-size:9px; color:rgba(255,255,255,0.38); letter-spacing:2px; text-transform:uppercase; margin-top:3px; }
.header-doc { display:table-cell; vertical-align:middle; text-align:right; }
.doc-title  { font-size:11px; font-weight:bold; color:rgba(255,255,255,0.55); text-transform:uppercase; letter-spacing:1.5px; }
.doc-code   { font-size:15px; font-weight:bold; color:#fde68a; font-family:Courier,monospace; margin-top:5px; letter-spacing:0.5px; }
.header-strip { background:#d97706; height:4px; }

/* ESTADO */
.estado-row { background:#f5f0ea; border-bottom:1px solid #e8ddd0; padding:10px 30px; display:table; width:100%; }
.estado-left  { display:table-cell; vertical-align:middle; }
.estado-right { display:table-cell; vertical-align:middle; text-align:right; font-size:11px; color:#8c6a4a; }
.estado-pill  { display:inline-block; padding:4px 14px; border-radius:20px; font-size:11px; font-weight:bold; background:#1e0e05; color:#fde68a; border:1px solid #d97706; letter-spacing:0.3px; }

/* CUERPO */
.body { padding:24px 30px; }

.section-title { font-size:9px; font-weight:bold; text-transform:uppercase; letter-spacing:1.5px; color:#b45309; margin-bottom:10px; padding-bottom:5px; border-bottom:1.5px solid #f0e6d8; }

/* DOS COLUMNAS */
.two-col { display:table; width:100%; margin-bottom:22px; }
.col-a { display:table-cell; width:50%; vertical-align:top; padding-right:18px; }
.col-b { display:table-cell; width:50%; vertical-align:top; padding-left:18px; border-left:1px solid #f0e6d8; }
.info-row   { margin-bottom:7px; }
.info-label { font-size:10.5px; color:#8c6a4a; display:block; margin-bottom:1px; }
.info-val   { font-size:12.5px; font-weight:bold; color:#1a0a00; }
.info-val-sm{ font-size:11px; color:#4b3420; }

/* TABLA PRODUCTO */
.prod-table { width:100%; border-collapse:collapse; margin-bottom:22px; }
.prod-table th { background:#1e0e05; color:#fde68a; padding:9px 12px; font-size:10px; text-transform:uppercase; letter-spacing:0.8px; text-align:left; }
.prod-table th.r { text-align:right; }
.prod-table td { padding:12px 12px; border-bottom:1px solid #f0e6d8; font-size:12.5px; vertical-align:middle; }
.prod-table td.r { text-align:right; font-weight:bold; }
.prod-table tr:last-child td { border-bottom:none; }
.lote-sub { font-size:10px; color:#8c6a4a; font-family:Courier,monospace; margin-top:3px; }
.lote-origin { font-size:10px; color:#b8967a; margin-top:2px; }

/* TOTALES */
.totals-wrap { display:table; width:100%; margin-bottom:22px; }
.totals-sp  { display:table-cell; width:52%; }
.totals-box { display:table-cell; width:48%; vertical-align:top; }
.t-row { display:table; width:100%; padding:6px 0; border-bottom:1px solid #f0e6d8; }
.t-row:last-child { border-bottom:none; }
.t-lbl { display:table-cell; font-size:11.5px; color:#6b4c30; }
.t-val { display:table-cell; font-size:12px; font-weight:bold; color:#1a0a00; text-align:right; }
.t-total { background:#1e0e05; border-radius:6px; padding:11px 14px; margin-top:10px; display:table; width:100%; }
.t-total-lbl { display:table-cell; font-size:12px; font-weight:bold; color:#fde68a; }
.t-total-val { display:table-cell; font-size:18px; font-weight:bold; color:#fde68a; text-align:right; letter-spacing:-0.5px; }

/* PAGO */
.pago-box { background:#faf6f0; border:1px solid #e8ddd0; border-left:4px solid #d97706; border-radius:6px; padding:14px 16px; margin-bottom:20px; display:table; width:100%; }
.pago-col  { display:table-cell; width:50%; vertical-align:top; }
.pago-col + .pago-col { padding-left:16px; border-left:1px solid #e8ddd0; }
.pago-lbl  { font-size:9px; text-transform:uppercase; letter-spacing:1px; color:#b45309; font-weight:bold; margin-bottom:5px; }
.pago-val  { font-size:13px; font-weight:bold; color:#1a0a00; }
.pago-ref  { font-size:11px; color:#4b3420; font-family:Courier,monospace; margin-top:3px; word-break:break-all; }

/* NOTAS */
.notas-box { background:#faf6f0; border:1px solid #e8ddd0; border-radius:6px; padding:11px 14px; margin-bottom:20px; font-size:12px; color:#6b4c30; line-height:1.6; }

/* AVISO */
.aviso { border:1px solid #e8ddd0; border-radius:6px; padding:12px 14px; margin-bottom:0; }
.aviso p { font-size:11px; color:#8c6a4a; line-height:1.65; }

/* FOOTER */
.footer { background:#1e0e05; border-top:4px solid #d97706; padding:11px 30px; display:table; width:100%; margin-top:24px; }
.footer-l { display:table-cell; font-size:9.5px; color:rgba(255,255,255,0.32); vertical-align:middle; }
.footer-r { display:table-cell; font-size:9px; color:rgba(255,255,255,0.2); text-align:right; vertical-align:middle; font-family:Courier,monospace; }

@php
  $estadoLabels = [
    'pendiente'  => 'Pendiente de confirmacion',
    'confirmada' => 'Pago confirmado',
    'en_proceso' => 'En proceso de envio',
    'completada' => 'Entregado',
    'cancelada'  => 'Cancelada',
  ];
  $metodosLabel = [
    'nequi'       => 'Nequi',
    'bancolombia' => 'Bancolombia',
    'davivienda'  => 'Davivienda',
    'pse'         => 'PSE',
    'efectivo'    => 'Efectivo',
  ];
@endphp
</style>
</head>
<body>
<div class="page">

  {{-- CABECERA --}}
  <div class="header">
    <div class="header-top">
      <div class="header-brand">
        <div class="brand-name">CafeTrace</div>
        <div class="brand-sub">Plataforma de cafe colombiano · Norte de Santander</div>
      </div>
      <div class="header-doc">
        <div class="doc-title">Comprobante de compra</div>
        <div class="doc-code">{{ $transaccion->codigo_transaccion }}</div>
      </div>
    </div>
    <div class="header-strip"></div>
  </div>

  {{-- ESTADO --}}
  <div class="estado-row">
    <div class="estado-left">
      <span class="estado-pill">{{ $estadoLabels[$transaccion->estado] ?? ucfirst($transaccion->estado) }}</span>
    </div>
    <div class="estado-right">
      Emitido el {{ now()->isoFormat('D [de] MMMM [de] YYYY') }} &nbsp;·&nbsp; {{ now()->format('H:i') }}
    </div>
  </div>

  <div class="body">

    {{-- PARTES --}}
    <div class="two-col">
      <div class="col-a">
        <div class="section-title">Comprador</div>
        <div class="info-row">
          <span class="info-label">Nombre completo</span>
          <span class="info-val">{{ $transaccion->comprador->name }}</span>
        </div>
        <div class="info-row">
          <span class="info-label">Correo electronico</span>
          <span class="info-val-sm">{{ $transaccion->comprador->email }}</span>
        </div>
        @if($transaccion->comprador->telefono)
        <div class="info-row">
          <span class="info-label">Telefono</span>
          <span class="info-val">{{ $transaccion->comprador->telefono }}</span>
        </div>
        @endif
        @if($transaccion->comprador->nombre_empresa)
        <div class="info-row">
          <span class="info-label">Empresa</span>
          <span class="info-val">{{ $transaccion->comprador->nombre_empresa }}</span>
        </div>
        @endif
      </div>
      <div class="col-b">
        <div class="section-title">Caficultor</div>
        <div class="info-row">
          <span class="info-label">Nombre</span>
          <span class="info-val">{{ $transaccion->caficultor->name }}</span>
        </div>
        @if($transaccion->caficultor->nombre_finca)
        <div class="info-row">
          <span class="info-label">Finca</span>
          <span class="info-val">{{ $transaccion->caficultor->nombre_finca }}</span>
        </div>
        @endif
        @if($transaccion->caficultor->municipio)
        <div class="info-row">
          <span class="info-label">Municipio</span>
          <span class="info-val">{{ $transaccion->caficultor->municipio }}, Norte de Santander</span>
        </div>
        @endif
        <div class="info-row">
          <span class="info-label">Fecha de compra</span>
          <span class="info-val">{{ ($transaccion->fecha_confirmacion ?? $transaccion->created_at)->format('d/m/Y H:i') }}</span>
        </div>
      </div>
    </div>

    {{-- PRODUCTO --}}
    <div class="section-title">Detalle del producto</div>
    <table class="prod-table">
      <thead>
        <tr>
          <th>Producto</th>
          <th class="r">Cantidad</th>
          <th class="r">Precio / kg</th>
          <th class="r">Total</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <strong>Cafe {{ optional($transaccion->lote)->variedad ?? 'N/A' }}</strong>
            <div class="lote-sub">{{ optional($transaccion->lote)->codigo_lote ?? '—' }}</div>
            @if(optional($transaccion->lote)->altura_msnm)
              <div class="lote-origin">
                {{ number_format($transaccion->lote->altura_msnm, 0) }} msnm
                @if($transaccion->caficultor->municipio) &nbsp;·&nbsp; {{ $transaccion->caficultor->municipio }}@endif
              </div>
            @endif
          </td>
          <td class="r">{{ number_format($transaccion->cantidad_kg, 2) }} kg</td>
          <td class="r">${{ number_format($transaccion->precio_por_kg, 0) }} COP</td>
          <td class="r">${{ number_format($transaccion->precio_total, 0) }} COP</td>
        </tr>
      </tbody>
    </table>

    {{-- TOTALES --}}
    <div class="totals-wrap">
      <div class="totals-sp"></div>
      <div class="totals-box">
        <div class="t-row">
          <span class="t-lbl">Subtotal</span>
          <span class="t-val">${{ number_format($transaccion->precio_total, 0) }} COP</span>
        </div>
        <div class="t-row">
          <span class="t-lbl">Comision plataforma (5%)</span>
          <span class="t-val">${{ number_format($transaccion->comision_plataforma, 0) }} COP</span>
        </div>
        <div class="t-total">
          <span class="t-total-lbl">Total pagado</span>
          <span class="t-total-val">${{ number_format($transaccion->precio_total, 0) }} COP</span>
        </div>
      </div>
    </div>

    {{-- PAGO --}}
    <div class="section-title">Informacion de pago</div>
    <div class="pago-box">
      <div class="pago-col">
        <div class="pago-lbl">Metodo de pago</div>
        <div class="pago-val">{{ $metodosLabel[$transaccion->metodo_pago] ?? ucfirst($transaccion->metodo_pago) }}</div>
      </div>
      <div class="pago-col">
        <div class="pago-lbl">Referencia / No. de transaccion</div>
        <div class="pago-ref">{{ $transaccion->referencia_pago }}</div>
      </div>
    </div>

    @if($transaccion->notas_comprador)
    <div class="section-title">Notas del comprador</div>
    <div class="notas-box">{{ $transaccion->notas_comprador }}</div>
    @endif

    {{-- AVISO --}}
    <div class="aviso">
      <p>
        Este documento es el comprobante oficial de la transaccion realizada a traves de CafeTrace.
        El pago esta sujeto a verificacion por parte del caficultor y del administrador de la plataforma.
        Una vez verificado, el estado cambiara a "Pago confirmado". Conserva este comprobante como
        respaldo oficial de tu compra.
      </p>
    </div>

  </div>

  {{-- FOOTER --}}
  <div class="footer">
    <div class="footer-l">CafeTrace &mdash; Trazabilidad de cafe colombiano &copy; {{ date('Y') }}</div>
    <div class="footer-r">{{ $transaccion->codigo_transaccion }}</div>
  </div>

</div>
</body>
</html>
