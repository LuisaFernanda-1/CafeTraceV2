<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Etiqueta · {{ $lote->codigo_lote }}</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: Arial, Helvetica, sans-serif;
    background: #fff;
    color: #1a0a00;
    font-size: 13px;
}

/* ── PÁGINA COMPLETA ── */
.page {
    width: 780px;
    margin: 0 auto;
    border: 2px solid #6b2f06;
}

/* ── CABECERA OSCURA ── */
.top-bar {
    background: #1e0e05;
    padding: 18px 28px;
    border-bottom: 4px solid #d97706;
}
.top-inner {
    display: table;
    width: 100%;
}
.top-brand {
    display: table-cell;
    vertical-align: middle;
    width: 60%;
}
.top-brand-name {
    font-size: 26px;
    font-weight: bold;
    color: #fde68a;
    letter-spacing: 1px;
}
.top-brand-sub {
    font-size: 10px;
    color: rgba(255,255,255,0.45);
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-top: 3px;
}
.top-code {
    display: table-cell;
    vertical-align: middle;
    text-align: right;
}
.top-code-label {
    font-size: 9px;
    color: rgba(255,255,255,0.35);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 4px;
}
.top-code-val {
    font-size: 13px;
    font-weight: bold;
    color: #fde68a;
    font-family: Courier, monospace;
    letter-spacing: 1px;
    background: rgba(255,255,255,0.07);
    padding: 4px 10px;
    border-radius: 4px;
    border: 1px solid rgba(253,230,138,0.2);
}

/* ── BANDA DE VARIEDAD ── */
.variedad-bar {
    background: #6b2f06;
    padding: 10px 28px;
    display: table;
    width: 100%;
}
.variedad-name {
    display: table-cell;
    font-size: 20px;
    font-weight: bold;
    color: #fff;
    letter-spacing: -0.3px;
    vertical-align: middle;
}
.variedad-badges {
    display: table-cell;
    text-align: right;
    vertical-align: middle;
}
.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: bold;
    margin-left: 6px;
}
.badge-org  { background: #d1fae5; color: #064e3b; border: 1px solid #059669; }
.badge-just { background: #dbeafe; color: #1e3a8a; border: 1px solid #3b82f6; }
.badge-score{ background: #fef3c7; color: #78350f; border: 1px solid #d97706; }

/* ── CUERPO PRINCIPAL ── */
.body-wrap {
    display: table;
    width: 100%;
}

/* ── COLUMNA IZQUIERDA ── */
.col-left {
    display: table-cell;
    width: 55%;
    padding: 22px 24px;
    vertical-align: top;
    border-right: 1px solid #e8ddd0;
}

/* Sección datos */
.section-title {
    font-size: 9px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #b45309;
    margin-bottom: 10px;
    padding-bottom: 5px;
    border-bottom: 1px solid #f0e6d8;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
}
.data-table td {
    padding: 7px 0;
    border-bottom: 1px solid #f0e6d8;
    vertical-align: middle;
}
.data-table tr:last-child td {
    border-bottom: none;
}
.data-label {
    color: #8c6a4a;
    font-size: 11px;
    width: 45%;
}
.data-val {
    font-weight: bold;
    font-size: 13px;
    color: #1a0a00;
    text-align: right;
}
.data-val-accent {
    font-weight: bold;
    font-size: 15px;
    color: #b45309;
    text-align: right;
}

/* Productor */
.productor-box {
    background: #faf6f0;
    border: 1px solid #e8ddd0;
    border-left: 3px solid #6b2f06;
    border-radius: 6px;
    padding: 12px 14px;
    margin-bottom: 18px;
}
.productor-label {
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #b45309;
    font-weight: bold;
    margin-bottom: 6px;
}
.productor-name {
    font-size: 14px;
    font-weight: bold;
    color: #1a0a00;
    margin-bottom: 4px;
}
.productor-detail {
    font-size: 11px;
    color: #6b4c30;
    margin-bottom: 3px;
}

/* Blockchain */
.blockchain-box {
    background: #0a1208;
    border-radius: 6px;
    padding: 11px 13px;
    border: 1px solid rgba(34,197,94,0.2);
}
.blockchain-label {
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #4ade80;
    font-weight: bold;
    margin-bottom: 6px;
}
.blockchain-hash {
    font-family: Courier, monospace;
    font-size: 8px;
    color: rgba(255,255,255,0.45);
    word-break: break-all;
    line-height: 1.7;
}
.blockchain-date {
    font-size: 10px;
    color: rgba(255,255,255,0.35);
    margin-top: 5px;
}

/* ── COLUMNA DERECHA (QR) ── */
.col-right {
    display: table-cell;
    width: 45%;
    padding: 22px 20px;
    vertical-align: top;
    text-align: center;
}

.qr-title {
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #b45309;
    font-weight: bold;
    margin-bottom: 14px;
}

.qr-wrap {
    background: #fff;
    border: 2px solid #6b2f06;
    border-radius: 10px;
    padding: 14px;
    display: inline-block;
    margin-bottom: 14px;
}
.qr-wrap img {
    width: 220px;
    height: 220px;
    display: block;
}

.qr-instruction {
    font-size: 11px;
    color: #6b4c30;
    line-height: 1.6;
    margin-bottom: 18px;
    padding: 0 6px;
}

/* Verificación */
.verif-box {
    background: #fef3c7;
    border: 1px solid #d97706;
    border-radius: 6px;
    padding: 10px 12px;
    margin-bottom: 14px;
}
.verif-item {
    font-size: 10px;
    color: #78350f;
    margin-bottom: 4px;
    font-weight: bold;
}
.verif-item:last-child { margin-bottom: 0; }

/* URL */
.url-box {
    background: #f5f0ea;
    border-radius: 5px;
    padding: 8px 10px;
    border: 1px solid #e8ddd0;
}
.url-label {
    font-size: 8.5px;
    color: #b8967a;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: bold;
    margin-bottom: 3px;
}
.url-val {
    font-size: 8px;
    color: #6b4c30;
    word-break: break-all;
    font-family: Courier, monospace;
    line-height: 1.5;
}

/* ── FOOTER ── */
.footer {
    background: #1e0e05;
    border-top: 3px solid #d97706;
    padding: 10px 28px;
    display: table;
    width: 100%;
}
.footer-left {
    display: table-cell;
    vertical-align: middle;
    font-size: 10px;
    color: rgba(255,255,255,0.35);
}
.footer-right {
    display: table-cell;
    vertical-align: middle;
    text-align: right;
    font-size: 10px;
    color: rgba(255,255,255,0.25);
    font-family: Courier, monospace;
    font-size: 9px;
}
</style>
</head>
<body>
<div class="page">

    {{-- CABECERA --}}
    <div class="top-bar">
        <div class="top-inner">
            <div class="top-brand">
                <div class="top-brand-name">CafeTrace</div>
                <div class="top-brand-sub">Trazabilidad de Cafe Colombiano</div>
            </div>
            <div class="top-code">
                <div class="top-code-label">Codigo de lote</div>
                <div class="top-code-val">{{ $lote->codigo_lote }}</div>
            </div>
        </div>
    </div>

    {{-- BANDA VARIEDAD --}}
    <div class="variedad-bar">
        <span class="variedad-name">Cafe {{ $lote->variedad }}</span>
        <span class="variedad-badges">
            @if($lote->es_organico)
                <span class="badge badge-org">Organico</span>
            @endif
            @if($lote->comercio_justo)
                <span class="badge badge-just">Comercio Justo</span>
            @endif
            @if($lote->puntaje_calidad)
                <span class="badge badge-score">{{ $lote->puntaje_calidad }}/100 SCA</span>
            @endif
        </span>
    </div>

    {{-- CUERPO --}}
    <div class="body-wrap">

        {{-- COLUMNA IZQUIERDA --}}
        <div class="col-left">

            <div class="section-title">Informacion del lote</div>
            <table class="data-table">
                <tr>
                    <td class="data-label">Peso total</td>
                    <td class="data-val">{{ number_format($lote->peso_kg, 0) }} kg</td>
                </tr>
                <tr>
                    <td class="data-label">Disponible</td>
                    <td class="data-val">{{ number_format($lote->peso_disponible, 0) }} kg</td>
                </tr>
                <tr>
                    <td class="data-label">Altitud</td>
                    <td class="data-val">{{ number_format($lote->altura_msnm, 0) }} msnm</td>
                </tr>
                <tr>
                    <td class="data-label">Fecha cosecha</td>
                    <td class="data-val">{{ $lote->fecha_cosecha->format('d/m/Y') }}</td>
                </tr>
                @if($lote->fecha_despulpado)
                <tr>
                    <td class="data-label">Despulpado</td>
                    <td class="data-val">{{ $lote->fecha_despulpado->format('d/m/Y') }}</td>
                </tr>
                @endif
                @if($lote->fecha_secado)
                <tr>
                    <td class="data-label">Secado</td>
                    <td class="data-val">{{ $lote->fecha_secado->format('d/m/Y') }}</td>
                </tr>
                @endif
                <tr>
                    <td class="data-label">Precio por kg</td>
                    <td class="data-val-accent">${{ number_format($lote->precio_por_kg, 0) }} COP</td>
                </tr>
            </table>

            {{-- PRODUCTOR --}}
            <div class="section-title">Productor</div>
            <div class="productor-box">
                <div class="productor-label">Caficultor certificado</div>
                <div class="productor-name">{{ $lote->caficultor->name }}</div>
                @if($lote->caficultor->nombre_finca)
                    <div class="productor-detail">Finca: {{ $lote->caficultor->nombre_finca }}</div>
                @endif
                @if($lote->caficultor->municipio || $lote->caficultor->departamento)
                    <div class="productor-detail">
                        {{ implode(', ', array_filter([$lote->caficultor->municipio ?? null, $lote->caficultor->departamento ?? null])) }}
                    </div>
                @endif
                @if($lote->caficultor->hectareas)
                    <div class="productor-detail">{{ $lote->caficultor->hectareas }} hectareas cultivadas</div>
                @endif
            </div>

            {{-- BLOCKCHAIN --}}
            @if($lote->hash_blockchain)
            <div class="blockchain-box">
                <div class="blockchain-label">Registro Blockchain verificado</div>
                <div class="blockchain-hash">{{ $lote->hash_blockchain }}</div>
                @if($lote->fecha_registro_blockchain)
                    <div class="blockchain-date">
                        Registrado: {{ $lote->fecha_registro_blockchain->format('d/m/Y H:i') }} UTC
                    </div>
                @endif
            </div>
            @endif

        </div>

        {{-- COLUMNA DERECHA --}}
        <div class="col-right">

            <div class="qr-title">Escanea para verificar trazabilidad</div>

            <div class="qr-wrap">
                @if(isset($useSvg) && $useSvg)
                    <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code">
                @else
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
                @endif
            </div>

            <div class="qr-instruction">
                Apunta la camara de tu celular al codigo QR para acceder a la pagina de trazabilidad completa de este lote.
            </div>

            <div class="verif-box">
                <div class="verif-item">Trazabilidad 100% verificada</div>
                <div class="verif-item">Informacion autentica del productor</div>
                <div class="verif-item">Proceso documentado paso a paso</div>
            </div>

            <div class="url-box">
                <div class="url-label">URL de verificacion</div>
                <div class="url-val">{{ $url }}</div>
            </div>

        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <div class="footer-left">
            CafeTrace &mdash; Sistema de Trazabilidad de Cafe &copy; {{ date('Y') }}
        </div>
        <div class="footer-right">
            {{ $lote->codigo_lote }}
        </div>
    </div>

</div>
</body>
</html>
