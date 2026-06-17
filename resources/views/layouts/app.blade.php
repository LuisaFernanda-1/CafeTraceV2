<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CaféTrace - Trazabilidad del Café Colombiano')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/CafeTrace.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/CafeTrace.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/CafeTrace.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    /* ─── PAGINACIÓN GLOBAL ─── */
    .ct-pagination{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:14px 20px;background:#fff;border:1px solid #e8e0d6;border-radius:14px}
    .ct-pag-info{font-size:12.5px;color:#7c5a3c;font-weight:500}
    .ct-pag-info strong{color:#1e130a;font-weight:700}
    .ct-pag-pages{display:flex;align-items:center;gap:4px}
    .ct-pag-btn{display:flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 8px;border-radius:9px;font-size:13px;font-weight:600;color:#7c5a3c;background:#f5f0ea;border:1.5px solid #e8e0d6;text-decoration:none;transition:all 0.15s;cursor:pointer}
    .ct-pag-btn:hover{background:#fef3c7;border-color:#f59e0b;color:#6b2f06}
    .ct-pag-active{background:linear-gradient(135deg,#6b2f06,#b45309)!important;color:#fff!important;border-color:transparent!important;box-shadow:0 2px 8px rgba(107,47,6,0.3)}
    .ct-pag-disabled{opacity:0.4;cursor:not-allowed;pointer-events:none}
    .ct-pag-dots{background:transparent;border-color:transparent;cursor:default;letter-spacing:1px}
    @media(max-width:500px){.ct-pag-info{width:100%;text-align:center}.ct-pag-pages{justify-content:center;width:100%}}

    /* ─── SISTEMA DE TOASTS GLOBAL ─── */
    #cft-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 999999;
      display: flex;
      flex-direction: column;
      gap: 10px;
      pointer-events: none;
      max-width: 370px;
      width: calc(100% - 40px);
    }
    .cft {
      display: flex;
      align-items: flex-start;
      gap: 13px;
      padding: 15px 16px;
      border-radius: 18px;
      pointer-events: all;
      position: relative;
      overflow: hidden;
      animation: cftIn 0.38s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      box-shadow: 0 10px 40px rgba(0,0,0,0.22), 0 2px 8px rgba(0,0,0,0.14);
    }
    .cft-success { background: linear-gradient(145deg, #1e0e05 0%, #3b1a08 55%, #6b2f06 100%); border: 1px solid rgba(253,230,138,0.18); }
    .cft-error   { background: linear-gradient(145deg, #3b0a0a 0%, #7f1d1d 100%); border: 1px solid rgba(252,165,165,0.18); }
    .cft-warning { background: linear-gradient(145deg, #451a03 0%, #92400e 100%); border: 1px solid rgba(253,230,138,0.18); }
    .cft-info    { background: linear-gradient(145deg, #0f172a 0%, #1e3a5f 100%); border: 1px solid rgba(147,197,253,0.18); }

    @keyframes cftIn  { from { opacity:0; transform:translateX(28px) scale(.94); } to { opacity:1; transform:translateX(0) scale(1); } }
    @keyframes cftOut { from { opacity:1; transform:translateX(0) scale(1); }       to { opacity:0; transform:translateX(28px) scale(.9); } }

    .cft-icon {
      width: 36px; height: 36px; border-radius: 11px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0; font-size: 15px;
    }
    .cft-success .cft-icon { background: rgba(253,230,138,.12); color: #fde68a; }
    .cft-error   .cft-icon { background: rgba(252,165,165,.12); color: #fca5a5; }
    .cft-warning .cft-icon { background: rgba(253,230,138,.12); color: #fde68a; }
    .cft-info    .cft-icon { background: rgba(147,197,253,.12); color: #93c5fd; }

    .cft-body    { flex:1; min-width:0; }
    .cft-title   { font-size:13px; font-weight:800; color:#fff; margin-bottom:3px; letter-spacing:-.1px; }
    .cft-msg     { font-size:12.5px; color:rgba(255,255,255,.72); line-height:1.55; }

    .cft-close {
      width:26px; height:26px; border-radius:8px; border:none;
      background:rgba(255,255,255,.1); color:rgba(255,255,255,.5);
      cursor:pointer; display:flex; align-items:center; justify-content:center;
      font-size:10px; flex-shrink:0; transition:all .15s; margin-top:1px;
    }
    .cft-close:hover { background:rgba(255,255,255,.2); color:#fff; }

    .cft-bar {
      position:absolute; bottom:0; left:0; height:3px;
      border-radius:0 0 18px 18px;
      animation: cftBar 4.5s linear forwards;
    }
    .cft-success .cft-bar { background: rgba(253,230,138,.4); }
    .cft-error   .cft-bar { background: rgba(252,165,165,.4); }
    .cft-warning .cft-bar { background: rgba(253,230,138,.4); }
    .cft-info    .cft-bar { background: rgba(147,197,253,.4); }
    @keyframes cftBar { from { width:100%; } to { width:0%; } }

    /* ─── ALERTAS INLINE GLOBALES (fallback / validación) ─── */
    .alert-success, .alert-info, .alert-warning, .alert-error,
    .alert-error-inline {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 14px 18px;
      border-radius: 14px;
      font-size: 13.5px;
      font-weight: 500;
      margin-bottom: 20px;
      line-height: 1.5;
      border: 1.5px solid;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      animation: alertSlide .3s ease;
    }
    @keyframes alertSlide { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
    .alert-success  { background:#f0fdf4; border-color:#bbf7d0; color:#14532d; }
    .alert-error    { background:#fef2f2; border-color:#fecaca; color:#991b1b; }
    .alert-warning  { background:#fffbeb; border-color:#fde68a; color:#92400e; }
    .alert-info     { background:#eff6ff; border-color:#bfdbfe; color:#1e40af; }
    .alert-error-inline { background:#fef2f2; border-color:#fecaca; color:#991b1b; }
    .alert-success i, .alert-error i, .alert-warning i, .alert-info i, .alert-error-inline i {
      font-size: 17px; flex-shrink: 0; margin-top: 1px;
    }

    /* ─── MODAL DE CONFIRMACIÓN GLOBAL ─── */
    #cf-modal {
      display: none; position: fixed; inset: 0;
      z-index: 999998; align-items: center; justify-content: center;
    }
    #cf-modal.open { display: flex; }

    .cf-overlay {
      position: absolute; inset: 0;
      background: rgba(10,4,2,0.55);
      backdrop-filter: blur(7px);
      -webkit-backdrop-filter: blur(7px);
    }
    .cf-box {
      position: relative; z-index: 1;
      background: #fff;
      border-radius: 22px;
      padding: 30px 26px 24px;
      max-width: 380px;
      width: calc(100% - 32px);
      box-shadow: 0 24px 64px rgba(0,0,0,0.22), 0 4px 16px rgba(0,0,0,0.1);
      animation: cfBoxIn 0.32s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
      text-align: center;
    }
    @keyframes cfBoxIn {
      from { opacity:0; transform:scale(.88) translateY(12px); }
      to   { opacity:1; transform:scale(1) translateY(0); }
    }
    .cf-icon-wrap {
      width: 58px; height: 58px; border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px; font-size: 22px;
    }
    .cf-icon-danger  { background: #fef2f2; color: #dc2626; }
    .cf-icon-warning { background: #fef3c7; color: #d97706; }
    .cf-icon-success { background: #f0fdf4; color: #16a34a; }
    .cf-title {
      font-size: 17px; font-weight: 800; color: #2d1b0e;
      margin-bottom: 8px; letter-spacing: -0.2px;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .cf-msg {
      font-size: 13.5px; color: #7c5a3c; line-height: 1.6;
      margin-bottom: 24px;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .cf-btns { display: flex; gap: 10px; }
    .cf-btn-cancel {
      flex: 1; padding: 13px; border-radius: 12px;
      border: 1.5px solid #ede8e0; background: #fff;
      color: #7c5a3c; font-size: 14px; font-weight: 700;
      cursor: pointer; transition: all 0.15s;
      font-family: inherit;
    }
    .cf-btn-cancel:hover { background: #faf6f0; border-color: #c4a882; color: #2d1b0e; }
    .cf-btn-ok {
      flex: 1.6; padding: 13px; border-radius: 12px;
      border: none; color: #fff;
      font-size: 14px; font-weight: 700;
      cursor: pointer; transition: all 0.15s;
      font-family: inherit;
    }
    .cf-ok-danger  { background: linear-gradient(135deg,#b91c1c,#dc2626); box-shadow:0 3px 14px rgba(220,38,38,.35); }
    .cf-ok-danger:hover  { background: linear-gradient(135deg,#991b1b,#b91c1c); transform:translateY(-1px); }
    .cf-ok-warning { background: linear-gradient(135deg,#3b1a08,#92400e); box-shadow:0 3px 14px rgba(107,47,6,.35); }
    .cf-ok-warning:hover { background: linear-gradient(135deg,#2d1b0e,#6b2f06); transform:translateY(-1px); }
    .cf-ok-success { background: linear-gradient(135deg,#14532d,#16a34a); box-shadow:0 3px 14px rgba(22,101,52,.35); }
    .cf-ok-success:hover { background: linear-gradient(135deg,#052e16,#15803d); transform:translateY(-1px); }
    </style>
</head>
<body class="bg-gradient-to-br from-amber-50 to-orange-100 min-h-screen">

    {{-- Contenedor de toasts --}}
    <div id="cft-container" role="status" aria-live="polite"></div>

    {{-- Modal de confirmación global --}}
    <div id="cf-modal" role="dialog" aria-modal="true" aria-labelledby="cf-modal-title">
      <div class="cf-overlay" onclick="cfClose()"></div>
      <div class="cf-box">
        <div class="cf-icon-wrap" id="cf-icon-wrap">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="cf-title" id="cf-modal-title">¿Estás seguro?</div>
        <div class="cf-msg" id="cf-modal-msg"></div>
        <div class="cf-btns">
          <button class="cf-btn-cancel" onclick="cfClose()">Cancelar</button>
          <button class="cf-btn-ok" id="cf-btn-ok">Confirmar</button>
        </div>
      </div>
    </div>

    @yield('content')

    @auth
    @php
        $cbUser    = auth()->user();
        $cbContext = $cbUser->isCaficultor() ? 'caficultor' : ($cbUser->isComprador() ? 'comprador' : null);
        $cbName    = e($cbUser->name);
        $cbRolLabel = $cbUser->isCaficultor() ? 'caficultor' : ($cbUser->isComprador() ? 'comprador' : null);
        $cbGreeting = $cbContext === 'caficultor'
            ? "¡Hola, {$cbName}! Soy CaféBot. Te ayudo con precios de mercado, técnicas de cultivo, proceso de beneficio, certificaciones y cómo usar CaféTrace. ¿En qué te ayudo?"
            : "¡Hola, {$cbName}! Soy CaféBot. Te ayudo a entender los atributos del café, variedades, puntajes SCA, trazabilidad y cómo comprar en CaféTrace. ¿Qué quieres saber?";
    @endphp
    @if($cbContext)
    {{-- ─── CAFÉBOT GLOBAL ─── --}}
    <style>
    .cb-fab{position:fixed;bottom:28px;right:28px;width:54px;height:54px;border-radius:50%;background:linear-gradient(135deg,#c9a27a,#e2c4a0);color:#fff;border:none;cursor:pointer;box-shadow:0 4px 20px rgba(180,140,100,0.45);z-index:9000;display:flex;align-items:center;justify-content:center;transition:transform 0.2s,box-shadow 0.2s}
    .cb-fab::before{content:'';position:absolute;inset:-5px;border-radius:50%;border:2px solid rgba(226,196,160,0.6);animation:cbRing 2.5s ease-out infinite;pointer-events:none}
    @keyframes cbRing{0%{opacity:.9;transform:scale(1)}65%{opacity:0;transform:scale(1.2)}100%{opacity:0;transform:scale(1.2)}}
    .cb-fab:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(180,140,100,0.6)}
    .cb-panel{position:fixed;bottom:94px;right:28px;width:340px;max-height:460px;background:#fff;border-radius:18px;box-shadow:0 12px 44px rgba(0,0,0,0.18);z-index:9000;flex-direction:column;overflow:hidden;animation:cbSlide 0.25s ease;display:none}
    @keyframes cbSlide{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
    .cb-header{background:linear-gradient(135deg,#c9a27a,#e2c4a0);padding:14px 16px;display:flex;justify-content:space-between;align-items:center;flex-shrink:0}
    .cb-hinfo{display:flex;align-items:center;gap:10px}
    .cb-avatar{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1.5px solid rgba(255,255,255,0.25)}
    .cb-name{color:#fff;font-size:14px;font-weight:700}
    .cb-status{font-size:10px;color:rgba(255,255,255,0.75);display:flex;align-items:center;gap:4px;margin-top:2px}
    .cb-dot{width:6px;height:6px;border-radius:50%;background:#f5e0c8;animation:cbPulse 2s infinite}
    @keyframes cbPulse{0%,100%{opacity:1}50%{opacity:.3}}
    .cb-close{background:rgba(255,255,255,0.15);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;transition:background 0.15s}
    .cb-close:hover{background:rgba(255,255,255,0.3)}
    .cb-msgs{flex:1;padding:14px;overflow-y:auto;display:flex;flex-direction:column;gap:9px;background:#fffbf5}
    .cb-msg{display:flex}
    .cb-msg.bot{justify-content:flex-start}
    .cb-msg.user{justify-content:flex-end}
    .cb-bubble{max-width:84%;padding:10px 13px;border-radius:14px;font-size:13px;line-height:1.55}
    .cb-msg.bot .cb-bubble{background:#fff;color:#2d1b0e;border:1px solid #ede8e0;border-bottom-left-radius:4px;box-shadow:0 1px 4px rgba(0,0,0,0.06)}
    .cb-msg.user .cb-bubble{background:linear-gradient(135deg,#c9a27a,#e2c4a0);color:#fff;border-bottom-right-radius:4px}
    .cb-typing .cb-bubble{display:flex;gap:4px;align-items:center;padding:12px 14px}
    .cb-typing span{width:6px;height:6px;border-radius:50%;background:#b8967a;animation:cbT 1.2s infinite}
    .cb-typing span:nth-child(2){animation-delay:.2s}
    .cb-typing span:nth-child(3){animation-delay:.4s}
    @keyframes cbT{0%,80%,100%{transform:scale(.8);opacity:.5}40%{transform:scale(1.2);opacity:1}}
    .cb-footer{display:flex;gap:8px;padding:11px 13px;border-top:1px solid #ede8e0;background:#fff;flex-shrink:0}
    .cb-input{flex:1;padding:9px 12px;border:1.5px solid #ede8e0;border-radius:10px;font-size:13px;outline:none;font-family:inherit;color:#2d1b0e;transition:border-color 0.15s}
    .cb-input:focus{border-color:#e2c4a0}
    .cb-send{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#c9a27a,#e2c4a0);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:opacity 0.15s}
    .cb-send:hover{opacity:.85}
    @media(max-width:640px){
      .cb-fab{bottom:76px;right:16px;width:50px;height:50px}
      .cb-panel{left:0;right:0;bottom:0;width:100%;max-height:72vh;border-radius:20px 20px 0 0;box-shadow:0 -6px 32px rgba(0,0,0,0.18)}
    }
    </style>

    <button id="cbFab" class="cb-fab" aria-label="CaféBot - Asistente IA">
      <i class="fas fa-robot" style="font-size:22px"></i>
    </button>

    <div id="cbPanel" class="cb-panel">
      <div class="cb-header">
        <div class="cb-hinfo">
          <div class="cb-avatar"><i class="fas fa-robot" style="font-size:18px"></i></div>
          <div>
            <div class="cb-name">CaféBot</div>
            <div class="cb-status"><span class="cb-dot"></span> Asistente IA activo</div>
          </div>
        </div>
        <button id="cbClose" class="cb-close" aria-label="Cerrar">✕</button>
      </div>
      <div id="cbMsgs" class="cb-msgs">
        <div class="cb-msg bot"><div class="cb-bubble">{{ $cbGreeting }}</div></div>
      </div>
      <div class="cb-footer">
        <input id="cbInput" class="cb-input" type="text" placeholder="Pregunta sobre café o la plataforma..." maxlength="500" aria-label="Mensaje para CaféBot">
        <button id="cbSend" class="cb-send" aria-label="Enviar">
          <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
      </div>
    </div>

    <script>
    (function(){
      const fab   = document.getElementById('cbFab');
      const panel = document.getElementById('cbPanel');
      const close = document.getElementById('cbClose');
      const input = document.getElementById('cbInput');
      const send  = document.getElementById('cbSend');
      const msgs  = document.getElementById('cbMsgs');
      const CB_CONTEXT = '{{ $cbContext }}';
      const CB_ROUTE   = '{{ route("asistente.chat") }}';
      const CB_TOKEN   = '{{ csrf_token() }}';

      let open = false;
      let history = [];

      function toggle() {
        open = !open;
        panel.style.display = open ? 'flex' : 'none';
        if (open) { panel.style.flexDirection = 'column'; input.focus(); }
      }

      function addMsg(text, type) {
        const d = document.createElement('div');
        d.className = 'cb-msg ' + type;
        d.innerHTML = '<div class="cb-bubble">' + text.replace(/\n/g,'<br>') + '</div>';
        msgs.appendChild(d);
        msgs.scrollTop = msgs.scrollHeight;
        return d;
      }

      function addTyping() {
        const d = document.createElement('div');
        d.className = 'cb-msg bot cb-typing';
        d.innerHTML = '<div class="cb-bubble"><span></span><span></span><span></span></div>';
        msgs.appendChild(d);
        msgs.scrollTop = msgs.scrollHeight;
        return d;
      }

      async function sendMsg() {
        const text = input.value.trim();
        if (!text || input.disabled) return;
        input.value = '';
        input.disabled = true;
        send.disabled = true;
        addMsg(text, 'user');
        const typing = addTyping();
        try {
          const res = await fetch(CB_ROUTE, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CB_TOKEN },
            body: JSON.stringify({ message: text, context: CB_CONTEXT, history: history })
          });
          const data = await res.json();
          typing.remove();
          const reply = data.reply || 'Sin respuesta.';
          addMsg(reply, 'bot');
          history.push({ role: 'user', content: text });
          history.push({ role: 'assistant', content: reply });
          if (history.length > 20) history = history.slice(-20);
        } catch(e) {
          typing.remove();
          addMsg('Error de conexión. Intenta de nuevo.', 'bot');
        }
        input.disabled = false;
        send.disabled  = false;
        input.focus();
      }

      fab.addEventListener('click', toggle);
      close.addEventListener('click', toggle);
      send.addEventListener('click', sendMsg);
      input.addEventListener('keydown', function(e) { if (e.key === 'Enter') sendMsg(); });
      document.addEventListener('keydown', function(e) { if (e.key === 'Escape' && open) toggle(); });
    })();
    </script>
    @endif
    @endauth

    {{-- Ocultar alertas inline inmediatamente cuando hay mensajes de sesión (el toast los reemplaza) --}}
    @if(session('success'))
    <style>.alert-success{display:none!important}</style>
    @endif
    @if(session('error'))
    <style>.alert-error:not(.keep-inline){display:none!important}</style>
    @endif
    @if(session('warning'))
    <style>.alert-warning:not(.keep-inline){display:none!important}</style>
    @endif

    {{-- Sistema global de toasts --}}
    <script>
    (function () {
      var ICONS   = { success:'fas fa-check', error:'fas fa-times', warning:'fas fa-exclamation-triangle', info:'fas fa-info' };
      var TITLES  = { success:'¡Operación exitosa!', error:'Se produjo un error', warning:'Atención', info:'Información' };

      function cfToast(type, msg) {
        var box = document.getElementById('cft-container');
        if (!box) return;
        var t = document.createElement('div');
        t.className = 'cft cft-' + type;
        t.innerHTML =
          '<div class="cft-icon"><i class="' + ICONS[type] + '"></i></div>' +
          '<div class="cft-body"><div class="cft-title">' + TITLES[type] + '</div><div class="cft-msg">' + msg + '</div></div>' +
          '<button class="cft-close" onclick="this.closest(\'.cft\').remove()" aria-label="Cerrar"><i class="fas fa-times"></i></button>' +
          '<div class="cft-bar"></div>';
        box.appendChild(t);
        setTimeout(function () {
          if (t.parentNode) {
            t.style.animation = 'cftOut .3s ease forwards';
            setTimeout(function () { if (t.parentNode) t.remove(); }, 320);
          }
        }, 4500);
      }

      window.cfToast = cfToast;

      document.addEventListener('DOMContentLoaded', function () {

        @if(session('success'))
          cfToast('success', @json(session('success')));
          // Ocultar divs inline con el mismo mensaje (evita doble display)
          document.querySelectorAll('.alert-success').forEach(function (el) { el.remove(); });
        @endif

        @if(session('error'))
          cfToast('error', @json(session('error')));
          // Solo eliminar los que son alertas de sesión (no de validación)
          document.querySelectorAll('.alert-error:not(.keep-inline)').forEach(function (el) {
            if (!el.querySelector('ul')) el.remove();
          });
        @endif

        @if(session('warning'))
          cfToast('warning', @json(session('warning')));
          document.querySelectorAll('.alert-warning').forEach(function (el) { el.remove(); });
        @endif

        @if(session('info'))
          cfToast('info', @json(session('info')));
        @endif

      });
    })();

    // ─── MODAL DE CONFIRMACIÓN ───
    (function () {
      var pendingAction = null;
      var icons = {
        danger:  'fas fa-trash-alt',
        warning: 'fas fa-exclamation-triangle',
        success: 'fas fa-check-circle'
      };

      function cfOpen(opts) {
        var type  = opts.type  || 'danger';
        var title = opts.title || '¿Estás seguro?';
        var msg   = opts.msg   || '';
        var btnTxt= opts.btn   || 'Confirmar';

        document.getElementById('cf-modal-title').textContent = title;
        document.getElementById('cf-modal-msg').textContent   = msg;
        document.getElementById('cf-btn-ok').textContent      = btnTxt;
        document.getElementById('cf-btn-ok').className        = 'cf-btn-ok cf-ok-' + type;

        var iconWrap = document.getElementById('cf-icon-wrap');
        iconWrap.className = 'cf-icon-wrap cf-icon-' + type;
        iconWrap.innerHTML = '<i class="' + (icons[type] || icons.danger) + '"></i>';

        pendingAction = opts.action;
        document.getElementById('cf-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(function () { document.getElementById('cf-btn-ok').focus(); }, 60);
      }

      window.cfClose = function () {
        document.getElementById('cf-modal').classList.remove('open');
        document.body.style.overflow = '';
        pendingAction = null;
      };

      window.cfConfirm = cfOpen;

      document.getElementById('cf-btn-ok').addEventListener('click', function () {
        var action = pendingAction;
        cfClose();
        if (action) action();
      });

      document.addEventListener('keydown', function (e) {
        if (!document.getElementById('cf-modal').classList.contains('open')) return;
        if (e.key === 'Escape') cfClose();
      });

      // Auto-interceptar elementos con data-confirm
      document.addEventListener('DOMContentLoaded', function () {

        // Formularios con data-confirm
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
          form.addEventListener('submit', function (e) {
            e.preventDefault();
            cfOpen({
              type:   form.dataset.confirmType  || 'danger',
              title:  form.dataset.confirmTitle || '¿Estás seguro?',
              msg:    form.dataset.confirm,
              btn:    form.dataset.confirmBtn   || 'Sí, confirmar',
              action: function () { form.submit(); }
            });
          });
        });

        // Botones con data-confirm (dentro o fuera de form)
        document.querySelectorAll('[data-confirm]:not(form)').forEach(function (btn) {
          btn.addEventListener('click', function (e) {
            e.preventDefault();
            var form = btn.closest('form');
            cfOpen({
              type:   btn.dataset.confirmType  || 'danger',
              title:  btn.dataset.confirmTitle || '¿Estás seguro?',
              msg:    btn.dataset.confirm,
              btn:    btn.dataset.confirmBtn   || 'Sí, confirmar',
              action: function () {
                if (form) {
                  if (btn.name && btn.value) {
                    var h = document.createElement('input');
                    h.type = 'hidden'; h.name = btn.name; h.value = btn.value;
                    form.appendChild(h);
                  }
                  form.submit();
                }
              }
            });
          });
        });

      });
    })();
    </script>
</body>
</html>
