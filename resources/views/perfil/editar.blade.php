@extends('layouts.app')

@section('title', 'Mi Perfil · CaféTrace')

@section('content')
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
  --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
  --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
  --bg:#faf6f0;--surface:#fff;--border:#ede8e0;--txt:#2d1b0e;--muted:#7c5a3c;--hint:#b8967a;
}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--txt)}

/* NAV */
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 14px rgba(0,0,0,0.35)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase;font-weight:500}
.nav-right{display:flex;align-items:center;gap:10px}
.nav-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--c600),var(--c800));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;border:2px solid rgba(245,158,11,0.2)}
.nav-username{font-size:13px;color:rgba(255,255,255,0.7);font-weight:500}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.55);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit;font-weight:500}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}
.btn-back{display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.7);font-size:12px;text-decoration:none;transition:all 0.15s;font-weight:500}
.btn-back:hover{background:rgba(255,255,255,0.08);color:#fff}

/* BANNER */
.banner{background:linear-gradient(135deg,var(--c950) 0%,var(--c800) 40%,var(--c700) 100%);padding:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,0.05)}
.banner::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.04);top:-150px;right:-60px;pointer-events:none}
.banner-left{display:flex;align-items:center;gap:18px;position:relative;z-index:1}
.banner-avatar{width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--c500),var(--c700));display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;color:#fff;border:3px solid rgba(255,255,255,0.2);flex-shrink:0}
.banner-name{font-size:20px;font-weight:800;color:#fff;letter-spacing:-0.3px}
.banner-email{font-size:13px;color:rgba(255,255,255,0.5);margin-top:2px}
.banner-role{display:inline-flex;align-items:center;gap:5px;padding:3px 11px;border-radius:20px;font-size:11px;font-weight:700;margin-top:6px;text-transform:uppercase;letter-spacing:0.5px}
.role-caficultor{background:rgba(134,239,172,0.15);color:#86efac;border:1px solid rgba(134,239,172,0.2)}
.role-comprador{background:rgba(253,186,116,0.15);color:#fdba74;border:1px solid rgba(253,186,116,0.2)}
.role-administrador{background:rgba(147,197,253,0.15);color:#93c5fd;border:1px solid rgba(147,197,253,0.2)}
.banner-right{position:relative;z-index:1}
.btn-edit-toggle{display:flex;align-items:center;gap:8px;padding:10px 20px;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;transition:all 0.15s;font-family:inherit;border:none}
.btn-edit-toggle.mode-ver{background:rgba(255,255,255,0.12);border:1.5px solid rgba(255,255,255,0.2);color:#fff}
.btn-edit-toggle.mode-ver:hover{background:rgba(255,255,255,0.2)}
.btn-edit-toggle.mode-edit{background:rgba(255,255,255,0.08);border:1.5px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.7)}
.btn-edit-toggle.mode-edit:hover{background:rgba(255,255,255,0.14);color:#fff}

/* MAIN */
.main{max-width:760px;margin:0 auto;padding:28px 24px}

/* ALERTS */
.alert{padding:12px 16px;border-radius:12px;font-size:13.5px;margin-bottom:20px;display:flex;align-items:center;gap:9px;font-weight:500}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}

/* SECTION CARDS */
.section-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:16px}
.section-head{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px}
.section-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.section-head-info{flex:1}
.section-head-title{font-size:14px;font-weight:800;color:var(--txt)}
.section-head-sub{font-size:12px;color:var(--hint);margin-top:1px}
.section-body{padding:20px}

/* ── VIEW MODE ── */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0}
.info-row{padding:12px 0;border-bottom:1px solid #f5f0ea;display:flex;flex-direction:column;gap:3px}
.info-row:last-child{border-bottom:none}
.info-label{font-size:11px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.5px}
.info-value{font-size:14px;font-weight:600;color:var(--txt);line-height:1.4}
.info-value.empty{color:var(--hint);font-style:italic;font-weight:400}
.info-value.pw{letter-spacing:3px;font-size:16px;color:var(--hint)}
.info-col{padding:0 16px}
.info-col:first-child{padding-left:0;border-right:1px solid #f5f0ea}
.info-col:last-child{padding-right:0;padding-left:20px}

/* ── EDIT MODE (FIELDS) ── */
.fields-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.field{display:flex;flex-direction:column}
.field-label{font-size:12px;font-weight:700;color:var(--muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.4px}
.field-label .req{color:#ef4444;margin-left:2px}
.field-input{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;color:var(--txt);background:#fff;outline:none;transition:border-color 0.2s,box-shadow 0.2s;font-family:inherit}
.field-input:focus{border-color:var(--c500);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.field-input::placeholder{color:#c4b09a}
.field-input:disabled{background:#faf6f0;cursor:not-allowed;color:var(--hint)}
.field-wrap{position:relative}
.toggle-pw{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#c4b09a;font-size:13px;padding:4px}
.toggle-pw:hover{color:var(--c600)}
.field-hint{font-size:11.5px;color:var(--hint);margin-top:5px;line-height:1.4}

/* PASSWORD STRENGTH */
.strength-wrap{display:flex;align-items:center;gap:8px;margin-top:6px}
.strength-track{flex:1;height:4px;background:#f0ebe3;border-radius:999px;overflow:hidden}
.strength-fill{height:100%;border-radius:999px;transition:width 0.3s,background-color 0.3s;width:0%}
.strength-label{font-size:10.5px;font-weight:700;min-width:55px;text-align:right;color:#c4b09a}
.match-msg{font-size:11.5px;font-weight:600;margin-top:5px;min-height:16px}

/* FORM ACTIONS */
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid var(--border)}
.btn-save{display:flex;align-items:center;gap:7px;padding:11px 26px;border:none;border-radius:12px;font-size:14px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--c700),var(--c500));cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-save:hover{opacity:0.9;transform:translateY(-1px)}
.btn-cancel{display:flex;align-items:center;gap:7px;padding:11px 20px;border:1.5px solid var(--border);border-radius:12px;font-size:14px;font-weight:700;color:var(--muted);background:#fff;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-cancel:hover{background:var(--bg);border-color:#d6c9bb}

/* DOC LOCKED NOTE */
.locked-note{display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--hint);margin-top:5px}
.locked-note i{font-size:10px}

@media(max-width:640px){
  .info-grid{grid-template-columns:1fr}
  .info-col{padding:0!important;border-right:none!important}
  .fields-grid{grid-template-columns:1fr}
  .banner{flex-direction:column;align-items:flex-start}
}
</style>

@php
  $user = auth()->user()->load('role');
  $roleNombre = optional($user->role)->nombre ?? '';
@endphp

<nav class="nav">
  <a href="@if($roleNombre === 'administrador'){{ route('admin.dashboard') }}@elseif($roleNombre === 'caficultor'){{ route('caficultor.dashboard') }}@else{{ route('comprador.dashboard') }}@endif" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Mi perfil</div></div>
  </a>
  <div class="nav-right">
    <a href="@if($roleNombre === 'administrador'){{ route('admin.dashboard') }}@elseif($roleNombre === 'caficultor'){{ route('caficultor.dashboard') }}@else{{ route('comprador.dashboard') }}@endif" class="btn-back">
      <i class="fas fa-arrow-left"></i> Volver
    </a>
    <div class="nav-avatar">{{ substr($user->name, 0, 1) }}</div>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="banner">
  <div class="banner-left">
    <div class="banner-avatar">{{ substr($user->name, 0, 1) }}</div>
    <div>
      <div class="banner-name">{{ $user->name }}</div>
      <div class="banner-email">{{ $user->email }}</div>
      <div class="banner-role role-{{ $user->role->nombre }}">
        @if($roleNombre === 'administrador') ⚙ Administrador
        @elseif($roleNombre === 'caficultor') 🌱 Caficultor
        @else ☕ Comprador
        @endif
      </div>
    </div>
  </div>
  <div class="banner-right">
    <button type="button" id="btn-toggle" class="btn-edit-toggle mode-ver" onclick="toggleMode()">
      <i class="fas fa-pencil-alt" id="toggle-icon"></i>
      <span id="toggle-label">Editar perfil</span>
    </button>
  </div>
</div>

<div class="main">

  @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}</div>
  @endif

  {{-- ══════════════════════════════════════
       MODO VER — lectura de datos actuales
  ══════════════════════════════════════ --}}
  <div id="view-mode">

    {{-- Datos personales --}}
    <div class="section-card">
      <div class="section-head">
        <div class="section-icon" style="background:#fef3c7;color:#92400e;">👤</div>
        <div class="section-head-info">
          <div class="section-head-title">Datos personales</div>
          <div class="section-head-sub">Tu información de contacto y acceso</div>
        </div>
      </div>
      <div class="section-body">
        <div class="info-grid">
          <div class="info-col">
            <div class="info-row">
              <span class="info-label">Nombre completo</span>
              <span class="info-value">{{ $user->name }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Correo electrónico</span>
              <span class="info-value">{{ $user->email }}</span>
            </div>
          </div>
          <div class="info-col">
            <div class="info-row">
              <span class="info-label">Documento de identidad</span>
              <span class="info-value">{{ $user->documento ?? '—' }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Teléfono</span>
              <span class="info-value {{ !$user->telefono ? 'empty' : '' }}">{{ $user->telefono ?? 'Sin registrar' }}</span>
            </div>
          </div>
        </div>
        <div class="info-row" style="border-top:1px solid #f5f0ea;padding-top:12px;margin-top:4px">
          <span class="info-label">Contraseña</span>
          <span class="info-value pw">••••••••</span>
        </div>
      </div>
    </div>

    {{-- Datos caficultor --}}
    @if($roleNombre === 'caficultor')
    <div class="section-card">
      <div class="section-head">
        <div class="section-icon" style="background:#dcfce7;color:#14532d;">🌿</div>
        <div class="section-head-info">
          <div class="section-head-title">Datos de tu finca</div>
          <div class="section-head-sub">Información productiva y bancaria</div>
        </div>
      </div>
      <div class="section-body">
        <div class="info-grid">
          <div class="info-col">
            <div class="info-row">
              <span class="info-label">Nombre de la finca</span>
              <span class="info-value {{ !$user->nombre_finca ? 'empty' : '' }}">{{ $user->nombre_finca ?? 'Sin registrar' }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Departamento</span>
              <span class="info-value {{ !$user->departamento ? 'empty' : '' }}">{{ $user->departamento ?? 'Sin registrar' }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Dirección</span>
              <span class="info-value {{ !$user->direccion ? 'empty' : '' }}">{{ $user->direccion ?? 'Sin registrar' }}</span>
            </div>
          </div>
          <div class="info-col">
            <div class="info-row">
              <span class="info-label">Cuenta bancaria</span>
              <span class="info-value {{ !$user->cuenta_bancaria ? 'empty' : '' }}">{{ $user->cuenta_bancaria ?? 'Sin registrar' }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Municipio</span>
              <span class="info-value {{ !$user->municipio ? 'empty' : '' }}">{{ $user->municipio ?? 'Sin registrar' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endif

    {{-- Datos comprador --}}
    @if($roleNombre === 'comprador')
    <div class="section-card">
      <div class="section-head">
        <div class="section-icon" style="background:#ffedd5;color:#9a3412;">🏢</div>
        <div class="section-head-info">
          <div class="section-head-title">Datos de empresa</div>
          <div class="section-head-sub">Información comercial registrada</div>
        </div>
      </div>
      <div class="section-body">
        <div class="info-grid">
          <div class="info-col">
            <div class="info-row">
              <span class="info-label">Nombre de la empresa</span>
              <span class="info-value {{ !$user->nombre_empresa ? 'empty' : '' }}">{{ $user->nombre_empresa ?? 'No registrado' }}</span>
            </div>
          </div>
          <div class="info-col">
            <div class="info-row">
              <span class="info-label">NIT</span>
              <span class="info-value {{ !$user->nit ? 'empty' : '' }}">{{ $user->nit ?? 'No registrado' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endif

  </div>{{-- /view-mode --}}


  {{-- ══════════════════════════════════════
       MODO EDITAR — formulario
  ══════════════════════════════════════ --}}
  <div id="edit-mode" style="display:none;">

    <form method="POST" action="{{ route('perfil.actualizar') }}">
      @csrf
      @method('PUT')

      {{-- Datos personales --}}
      <div class="section-card">
        <div class="section-head">
          <div class="section-icon" style="background:#fef3c7;color:#92400e;">👤</div>
          <div class="section-head-info">
            <div class="section-head-title">Datos personales</div>
            <div class="section-head-sub">Modifica tu información de contacto</div>
          </div>
        </div>
        <div class="section-body">
          <div class="fields-grid">
            <div class="field">
              <label class="field-label">Nombre completo <span class="req">*</span></label>
              <input type="text" name="name" value="{{ old('name', $user->name) }}"
                     class="field-input" placeholder="Tu nombre completo" required>
            </div>
            <div class="field">
              <label class="field-label">Documento de identidad</label>
              <input type="text" value="{{ $user->documento }}" class="field-input" disabled>
              <span class="locked-note"><i class="fas fa-lock"></i> No modificable. Contacta al administrador si necesitas cambiarlo.</span>
            </div>
            <div class="field">
              <label class="field-label">Correo electrónico <span class="req">*</span></label>
              <input type="email" name="email" value="{{ old('email', $user->email) }}"
                     class="field-input" placeholder="tu@correo.com" required>
            </div>
            <div class="field">
              <label class="field-label">Teléfono <span class="req">*</span></label>
              <input type="tel" name="telefono" value="{{ old('telefono', $user->telefono) }}"
                     class="field-input" placeholder="300 123 4567" required>
            </div>
          </div>
        </div>
      </div>

      {{-- Datos caficultor --}}
      @if($roleNombre === 'caficultor')
      <div class="section-card">
        <div class="section-head">
          <div class="section-icon" style="background:#dcfce7;color:#14532d;">🌿</div>
          <div class="section-head-info">
            <div class="section-head-title">Datos de tu finca</div>
            <div class="section-head-sub">Actualiza la información productiva y bancaria</div>
          </div>
        </div>
        <div class="section-body">
          <div class="fields-grid">
            <div class="field">
              <label class="field-label">Nombre de la finca <span class="req">*</span></label>
              <input type="text" name="nombre_finca" value="{{ old('nombre_finca', $user->nombre_finca) }}"
                     class="field-input" placeholder="Finca El Paraíso" required>
            </div>
            <div class="field">
              <label class="field-label">Cuenta bancaria <span class="req">*</span></label>
              <input type="text" name="cuenta_bancaria" value="{{ old('cuenta_bancaria', $user->cuenta_bancaria) }}"
                     class="field-input" placeholder="Banco · No. cuenta" required>
            </div>
            <div class="field">
              <label class="field-label">Departamento</label>
              <input type="text" name="departamento" value="Norte de Santander"
                     class="field-input" readonly
                     style="background:#f5f0ea;color:#8c6a4a;cursor:not-allowed">
            </div>
            <div class="field">
              <label class="field-label">Municipio</label>
              <select name="municipio" class="field-input">
                <option value="">Selecciona un municipio</option>
                @foreach(['Abrego','Bochalema','Cácota','Chinácota','Chitagá','Convención','Cucutilla','Durania','El Carmen','El Tarra','Gramalote','Hacarí','Herrán','La Playa','Labateca','Los Patios','Mutiscua','Ocaña','Pamplona','Pamplonita','Ragonvalia','San Calixto','Sardinata','Silos','Teorama','Tibú','Toledo','Villa del Rosario'] as $mun)
                  <option value="{{ $mun }}" {{ old('municipio', $user->municipio) == $mun ? 'selected' : '' }}>{{ $mun }}</option>
                @endforeach
              </select>
            </div>
            <div class="field" style="grid-column:1/-1;">
              <label class="field-label">Dirección de la finca</label>
              <input type="text" name="direccion" value="{{ old('direccion', $user->direccion) }}"
                     class="field-input" placeholder="Vereda Las Palmas, km 3">
            </div>
          </div>
        </div>
      </div>
      @endif

      {{-- Datos comprador --}}
      @if($roleNombre === 'comprador')
      <div class="section-card">
        <div class="section-head">
          <div class="section-icon" style="background:#ffedd5;color:#9a3412;">🏢</div>
          <div class="section-head-info">
            <div class="section-head-title">Datos de empresa</div>
            <div class="section-head-sub">Opcionales si eres persona natural</div>
          </div>
        </div>
        <div class="section-body">
          <div class="fields-grid">
            <div class="field">
              <label class="field-label">Nombre de la empresa</label>
              <input type="text" name="nombre_empresa" value="{{ old('nombre_empresa', $user->nombre_empresa) }}"
                     class="field-input" placeholder="Mi Empresa S.A.S">
            </div>
            <div class="field">
              <label class="field-label">NIT</label>
              <input type="text" name="nit" value="{{ old('nit', $user->nit) }}"
                     class="field-input" placeholder="900.123.456-7">
            </div>
          </div>
        </div>
      </div>
      @endif

      {{-- Contraseña --}}
      <div class="section-card">
        <div class="section-head">
          <div class="section-icon" style="background:#ede9fe;color:#4c1d95;">🔐</div>
          <div class="section-head-info">
            <div class="section-head-title">Cambiar contraseña</div>
            <div class="section-head-sub">Deja en blanco si no quieres cambiarla</div>
          </div>
        </div>
        <div class="section-body">
          <div class="fields-grid">
            <div class="field">
              <label class="field-label">Nueva contraseña</label>
              <div class="field-wrap">
                <input type="password" id="pw-new" name="password"
                       class="field-input" placeholder="Mínimo 8 caracteres"
                       autocomplete="new-password">
                <button type="button" class="toggle-pw" onclick="togglePw('pw-new','eye-new')">
                  <span id="eye-new">👁</span>
                </button>
              </div>
              <div class="strength-wrap">
                <div class="strength-track"><div class="strength-fill" id="sbar"></div></div>
                <span class="strength-label" id="slabel">—</span>
              </div>
            </div>
            <div class="field">
              <label class="field-label">Confirmar nueva contraseña</label>
              <div class="field-wrap">
                <input type="password" id="pw-conf" name="password_confirmation"
                       class="field-input" placeholder="Repite la contraseña"
                       autocomplete="new-password">
                <button type="button" class="toggle-pw" onclick="togglePw('pw-conf','eye-conf')">
                  <span id="eye-conf">👁</span>
                </button>
              </div>
              <div class="match-msg" id="match-msg"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="button" class="btn-cancel" onclick="toggleMode()">
          <i class="fas fa-times"></i> Cancelar
        </button>
        <button type="submit" class="btn-save">
          <i class="fas fa-save"></i> Guardar cambios
        </button>
      </div>

    </form>
  </div>{{-- /edit-mode --}}

</div>

<script>
let editando = {{ $errors->any() ? 'true' : 'false' }};

function toggleMode() {
  editando = !editando;
  document.getElementById('view-mode').style.display = editando ? 'none' : 'block';
  document.getElementById('edit-mode').style.display  = editando ? 'block' : 'none';

  const btn   = document.getElementById('btn-toggle');
  const icon  = document.getElementById('toggle-icon');
  const label = document.getElementById('toggle-label');

  if (editando) {
    btn.className   = 'btn-edit-toggle mode-edit';
    icon.className  = 'fas fa-eye';
    label.textContent = 'Ver mis datos';
  } else {
    btn.className   = 'btn-edit-toggle mode-ver';
    icon.className  = 'fas fa-pencil-alt';
    label.textContent = 'Editar perfil';
  }
}

// Si hay errores de validación, abrir el modo edición automáticamente
if (editando) toggleMode();

// ── CONTRASEÑA ──
function togglePw(id, eyeId) {
  const i = document.getElementById(id), e = document.getElementById(eyeId);
  i.type = i.type === 'password' ? 'text' : 'password';
  e.textContent = i.type === 'password' ? '👁' : '🙈';
}

const pw = document.getElementById('pw-new');
const conf = document.getElementById('pw-conf');
const sbar = document.getElementById('sbar');
const slabel = document.getElementById('slabel');
const matchMsg = document.getElementById('match-msg');
const levels = [
  {l:'Muy débil',c:'#ef4444',w:'20%'},
  {l:'Débil',    c:'#f97316',w:'40%'},
  {l:'Media',    c:'#f59e0b',w:'60%'},
  {l:'Fuerte',   c:'#22c55e',w:'80%'},
  {l:'Muy fuerte',c:'#15803d',w:'100%'}
];

pw.addEventListener('input', () => {
  const v = pw.value; let s = 0;
  if (v.length >= 8) s++;
  if (v.match(/[a-z]/) && v.match(/[A-Z]/)) s++;
  if (v.match(/[0-9]/)) s++;
  if (v.match(/[^a-zA-Z0-9]/)) s++;
  const idx = v.length === 0 ? -1 : Math.min(s, 4);
  if (idx < 0) {
    sbar.style.width = '0%'; slabel.textContent = '—'; slabel.style.color = '#c4b09a';
  } else {
    sbar.style.width = levels[idx].w;
    sbar.style.backgroundColor = levels[idx].c;
    slabel.textContent = levels[idx].l;
    slabel.style.color = levels[idx].c;
  }
  checkMatch();
});

conf.addEventListener('input', checkMatch);

function checkMatch() {
  if (!conf.value) { matchMsg.textContent = ''; return; }
  if (pw.value === conf.value) { matchMsg.textContent = '✓ Coinciden'; matchMsg.style.color = '#15803d'; }
  else { matchMsg.textContent = '✗ No coinciden'; matchMsg.style.color = '#ef4444'; }
}
</script>
@endsection
