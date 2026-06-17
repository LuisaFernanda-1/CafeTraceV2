@extends('layouts.app')

@section('title', 'Recuperar Contraseña - CaféTrace')

@section('content')
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #fffbf5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }

.fp-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem 1rem;
}

.fp-card {
  background: #fff;
  border: 1px solid #ede8e0;
  border-radius: 20px;
  padding: 2.5rem;
  width: 100%;
  max-width: 440px;
  box-shadow: 0 8px 40px rgba(45,27,14,0.08);
}

.fp-logo {
  display: flex; align-items: center; gap: 10px;
  margin-bottom: 1.75rem;
}
.fp-logo-circle {
  width: 44px; height: 44px; border-radius: 50%;
  overflow: hidden; border: 2px solid #ede8e0;
  background: #faf6f0; flex-shrink: 0;
}
.fp-logo-circle img { width: 100%; height: 100%; object-fit: cover; }
.fp-logo-name { font-size: 1.1rem; font-weight: 800; color: #2d1b0e; }
.fp-logo-sub  { font-size: 0.6rem; color: #b8967a; letter-spacing: 1.5px; text-transform: uppercase; }

.fp-icon {
  width: 58px; height: 58px; border-radius: 16px;
  background: #fef3c7; border: 1.5px solid #fde68a;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.6rem; margin-bottom: 1.1rem;
}

.fp-title { font-size: 1.4rem; font-weight: 900; color: #2d1b0e; margin-bottom: 0.4rem; }
.fp-sub   { font-size: 0.88rem; color: #9a7a5e; line-height: 1.6; margin-bottom: 1.75rem; }

.field        { display: flex; flex-direction: column; margin-bottom: 1.25rem; }
.field-label  { font-size: 0.8rem; font-weight: 700; color: #4a3020; margin-bottom: 6px; }
.field-input  {
  width: 100%; padding: 11px 14px;
  border: 1.5px solid #ede8e0; border-radius: 12px;
  font-size: 0.88rem; color: #2d1b0e;
  background: #fff; outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.field-input:focus {
  border-color: #92400e;
  box-shadow: 0 0 0 3px rgba(146,64,14,0.1);
}

.btn-submit {
  width: 100%; padding: 13px;
  border: none; border-radius: 14px;
  font-size: 0.93rem; font-weight: 800; color: #fff;
  background: linear-gradient(135deg, #6b2f06, #92400e);
  cursor: pointer; transition: transform 0.15s, opacity 0.2s;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  margin-bottom: 1.1rem;
}
.btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }

.back-link {
  display: flex; align-items: center; justify-content: center; gap: 6px;
  color: #9a7a5e; font-size: 0.83rem; font-weight: 600;
  text-decoration: none;
}
.back-link:hover { color: #6b2f06; }

.alert { padding: 12px 16px; border-radius: 12px; font-size: 0.85rem; margin-bottom: 1.25rem; }
.alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #14532d; }
.alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
</style>

<div class="fp-page">
  <div class="fp-card">

    <div class="fp-logo">
      <div class="fp-logo-circle">
        <img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace">
      </div>
      <div>
        <div class="fp-logo-name">CaféTrace</div>
        <div class="fp-logo-sub">Del campesino al consumidor</div>
      </div>
    </div>

    <div class="fp-icon">🔑</div>
    <h1 class="fp-title">Recupera tu acceso</h1>
    <p class="fp-sub">Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>

    @if(session('success'))
      <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->has('email'))
      <div class="alert alert-error">⚠ {{ $errors->first('email') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="field">
        <label class="field-label" for="email">Correo electrónico</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}"
               class="field-input" placeholder="tu@ejemplo.com"
               autocomplete="email" required>
      </div>

      <button type="submit" class="btn-submit">
        ✉ Enviar enlace de recuperación
      </button>
    </form>

    <a href="{{ url()->previous() }}" class="back-link">
      ← Volver al inicio de sesión
    </a>

  </div>
</div>
@endsection
