<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Error del servidor · CaféTrace</title>
  <link rel="icon" type="image/png" href="/images/CafeTrace.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  *{box-sizing:border-box;margin:0;padding:0}
  :root{
    --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
    --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
    --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
    --bg:#faf6f0;--surface:#fff;--border:#ede8e0;
    --txt:#2d1b0e;--muted:#7c5a3c;--hint:#b8967a;
  }
  body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--txt);min-height:100vh;display:flex;flex-direction:column}
  .nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 14px rgba(0,0,0,0.35)}
  .nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
  .nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden}
  .nav-logo img{width:100%;height:100%;object-fit:cover}
  .nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
  .nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase}
  .main{flex:1;display:flex;align-items:center;justify-content:center;padding:48px 24px}
  .box{max-width:520px;width:100%;text-align:center}
  .error-num{font-size:120px;font-weight:900;line-height:1;letter-spacing:-6px;background:linear-gradient(135deg,var(--c800),var(--c600),var(--c400));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:8px;display:block}
  .error-icon{font-size:56px;margin-bottom:18px;display:block}
  .error-title{font-size:26px;font-weight:800;color:var(--txt);margin-bottom:10px;letter-spacing:-0.4px}
  .error-desc{font-size:15px;color:var(--muted);line-height:1.7;margin-bottom:32px;max-width:380px;margin-left:auto;margin-right:auto}
  .btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
  .btn-primary{display:inline-flex;align-items:center;gap:8px;padding:13px 26px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:14px;font-weight:700;text-decoration:none;transition:all 0.18s;box-shadow:0 3px 14px rgba(107,47,6,0.3)}
  .btn-primary:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px)}
  .btn-secondary{display:inline-flex;align-items:center;gap:8px;padding:13px 26px;border-radius:12px;background:var(--surface);border:1.5px solid var(--border);color:var(--muted);font-size:14px;font-weight:700;text-decoration:none;transition:all 0.15s}
  .btn-secondary:hover{background:var(--c50);border-color:var(--c200);color:var(--txt)}
  .card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:40px 36px;box-shadow:0 4px 24px rgba(45,27,14,0.08)}
  .ref{font-size:12px;color:var(--hint);margin-top:20px}
  </style>
</head>
<body>
  <nav class="nav">
    <a href="/" class="nav-brand">
      <div class="nav-logo"><img src="/images/CafeTrace.png" alt="CaféTrace"></div>
      <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Del campesino al consumidor</div></div>
    </a>
  </nav>
  <div class="main">
    <div class="box">
      <div class="card">
        <span class="error-num">500</span>
        <span class="error-icon">🔧</span>
        <div class="error-title">Algo salió mal en el molino</div>
        <div class="error-desc">Nuestro servidor encontró un problema inesperado. Ya estamos trabajando para resolverlo. Intenta de nuevo en unos minutos.</div>
        <div class="btns">
          <a href="/" class="btn-primary"><i class="fas fa-home"></i> Ir al inicio</a>
          <a href="javascript:location.reload()" class="btn-secondary"><i class="fas fa-redo"></i> Intentar de nuevo</a>
        </div>
        <div class="ref">Si el problema persiste, contacta a soporte · CaféTrace</div>
      </div>
    </div>
  </div>
</body>
</html>
