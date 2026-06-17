@extends('layouts.app')

@section('title', 'Nueva Contraseña - CaféTrace')

@section('content')
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #fffbf5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }

.rp-page {
  min-height: 100vh;
  display: flex; align-items: center; justify-content: center;
  padding: 2rem 1rem;
}
.rp-card {
  background: #fff; border: 1px solid #ede8e0;
  border-radius: 20px; padding: 2.5rem;
  width: 100%; max-width: 440px;
  box-shadow: 0 8px 40px rgba(45,27,14,0.08);
}
.rp-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 1.75rem; }
.rp-logo-circle { width: 44px; height: 44px; border-radius: 50%; overflow: hidden; border: 2px solid #ede8e0; background: #faf6f0; flex-shrink: 0; }
.rp-logo-circle img { width: 100%; height: 100%; object-fit: cover; }
.rp-logo-name { font-size: 1.1rem; font-weight: 800; color: #2d1b0e; }
.rp-logo-sub  { font-size: 0.6rem; color: #b8967a; letter-spacing: 1.5px; text-transform: uppercase; }
.rp-icon { width: 58px; height: 58px; border-radius: 16px; background: #fef3c7; border: 1.5px solid #fde68a; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 1.1rem; }
.rp-title { font-size: 1.4rem; font-weight: 900; color: #2d1b0e; margin-bottom: 0.4rem; }
.rp-sub   { font-size: 0.88rem; color: #9a7a5e; line-height: 1.6; margin-bottom: 1.75rem; }

.field       { display: flex; flex-direction: column; margin-bottom: 1.1rem; }
.field-label { font-size: 0.8rem; font-weight: 700; color: #4a3020; margin-bottom: 6px; }
.field-wrap  { position: relative; }
.field-input {
  width: 100%; padding: 11px 42px 11px 14px;
  border: 1.5px solid #ede8e0; border-radius: 12px;
  font-size: 0.88rem; color: #2d1b0e; background: #fff; outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.field-input:focus { border-color: #92400e; box-shadow: 0 0 0 3px rgba(146,64,14,0.1); }
.toggle-pw {
  position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer; color: #c4b09a; font-size: 0.85rem; padding: 4px;
}
.toggle-pw:hover { color: #6b2f06; }

.strength-wrap  { display: flex; align-items: center; gap: 8px; margin-top: 6px; }
.strength-track { flex: 1; height: 4px; background: #f0ebe3; border-radius: 999px; overflow: hidden; }
.strength-fill  { height: 100%; border-radius: 999px; transition: width 0.3s, background-color 0.3s; width: 0%; }
.strength-label { font-size: 0.7rem; font-weight: 700; min-width: 60px; text-align: right; color: #c4b09a; }
.match-msg { font-size: 0.72rem; font-weight: 600; margin-top: 5px; min-height: 16px; }

.btn-submit {
  width: 100%; padding: 13px; border: none; border-radius: 14px;
  font-size: 0.93rem; font-weight: 800; color: #fff;
  background: linear-gradient(135deg, #6b2f06, #92400e);
  cursor: pointer; transition: transform 0.15s, opacity 0.2s;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  margin-top: 1rem;
}
.btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }

.alert { padding: 12px 16px; border-radius: 12px; font-size: 0.85rem; margin-bottom: 1.25rem; }
.alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
</style>

<div class="rp-page">
  <div class="rp-card">

    <div class="rp-logo">
      <div class="rp-logo-circle">
        <img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace">
      </div>
      <div>
        <div class="rp-logo-name">CaféTrace</div>
        <div class="rp-logo-sub">Del campesino al consumidor</div>
      </div>
    </div>

    <div class="rp-icon">🔐</div>
    <h1 class="rp-title">Nueva contraseña</h1>
    <p class="rp-sub">Elige una contraseña segura para tu cuenta.</p>

    @if($errors->any())
      <div class="alert alert-error">⚠ {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div class="field">
        <label class="field-label">Correo electrónico</label>
        <div class="field-wrap">
          <input type="email" name="email"
                 value="{{ old('email', $email) }}"
                 class="field-input" required readonly
                 style="background:#faf6f0;cursor:not-allowed;">
        </div>
      </div>

      <div class="field">
        <label class="field-label">Nueva contraseña</label>
        <div class="field-wrap">
          <input type="password" id="password" name="password"
                 class="field-input" placeholder="Mínimo 8 caracteres"
                 autocomplete="new-password" required>
          <button type="button" class="toggle-pw" onclick="togglePw('password','eye1')">
            <span id="eye1">👁</span>
          </button>
        </div>
        <div class="strength-wrap">
          <div class="strength-track"><div class="strength-fill" id="sbar"></div></div>
          <span class="strength-label" id="slabel">—</span>
        </div>
      </div>

      <div class="field">
        <label class="field-label">Confirmar contraseña</label>
        <div class="field-wrap">
          <input type="password" id="password_confirmation" name="password_confirmation"
                 class="field-input" placeholder="Repite la contraseña"
                 autocomplete="new-password" required>
          <button type="button" class="toggle-pw" onclick="togglePw('password_confirmation','eye2')">
            <span id="eye2">👁</span>
          </button>
        </div>
        <div class="match-msg" id="match-msg"></div>
      </div>

      <button type="submit" class="btn-submit">🔐 Restablecer contraseña</button>
    </form>

  </div>
</div>

<script>
function togglePw(id, eyeId) {
  const i = document.getElementById(id), e = document.getElementById(eyeId);
  i.type = i.type === 'password' ? 'text' : 'password';
  e.textContent = i.type === 'password' ? '👁' : '🙈';
}
const pw = document.getElementById('password'), conf = document.getElementById('password_confirmation');
const sbar = document.getElementById('sbar'), slabel = document.getElementById('slabel'), matchMsg = document.getElementById('match-msg');
const levels = [{l:'Muy débil',c:'#ef4444',w:'20%'},{l:'Débil',c:'#f97316',w:'40%'},{l:'Media',c:'#f59e0b',w:'60%'},{l:'Fuerte',c:'#22c55e',w:'80%'},{l:'Muy fuerte',c:'#15803d',w:'100%'}];
pw.addEventListener('input', () => {
  const v = pw.value; let s = 0;
  if (v.length >= 8) s++; if (v.match(/[a-z]/) && v.match(/[A-Z]/)) s++;
  if (v.match(/[0-9]/)) s++; if (v.match(/[^a-zA-Z0-9]/)) s++;
  const idx = v.length === 0 ? -1 : Math.min(s, 4);
  if (idx < 0) { sbar.style.width='0%'; slabel.textContent='—'; slabel.style.color='#c4b09a'; }
  else { sbar.style.width=levels[idx].w; sbar.style.backgroundColor=levels[idx].c; slabel.textContent=levels[idx].l; slabel.style.color=levels[idx].c; }
  checkMatch();
});
conf.addEventListener('input', checkMatch);
function checkMatch() {
  if (!conf.value) { matchMsg.textContent=''; return; }
  if (pw.value === conf.value) { matchMsg.textContent='✓ Coinciden'; matchMsg.style.color='#15803d'; }
  else { matchMsg.textContent='✗ No coinciden'; matchMsg.style.color='#ef4444'; }
}
</script>
@endsection
