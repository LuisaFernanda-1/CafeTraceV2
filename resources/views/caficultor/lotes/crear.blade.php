@extends('layouts.app')

@section('title', 'Registrar Nuevo Lote')

@section('content')
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --c50:#fffbf5;--c100:#fef3c7;--c200:#fde68a;--c300:#f59e0b;
  --c400:#d97706;--c500:#b45309;--c600:#92400e;--c700:#6b2f06;
  --c800:#3b1a08;--c900:#2d1b0e;--c950:#1e0e05;
  --bg:#faf6f0;--surface:#fff;--border:#ede8e0;
  --txt:#2d1b0e;--muted:#7c5a3c;--hint:#b8967a;
}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--txt)}

/* NAV */
.nav{background:var(--c950);height:62px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 14px rgba(0,0,0,0.35)}
.nav-brand{display:flex;align-items:center;gap:11px;text-decoration:none}
.nav-logo{width:36px;height:36px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);overflow:hidden;flex-shrink:0}
.nav-logo img{width:100%;height:100%;object-fit:cover}
.nav-name{font-size:15px;font-weight:700;color:#fff;letter-spacing:-0.3px}
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.8px;text-transform:uppercase}
.nav-actions{display:flex;align-items:center;gap:8px}
.btn-back{display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:600;color:rgba(255,255,255,0.7);background:rgba(255,255,255,0.08);text-decoration:none;transition:all 0.15s;border:1px solid rgba(255,255,255,0.12)}
.btn-back:hover{background:rgba(255,255,255,0.14);color:#fff}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MAIN */
.main{padding:24px;max-width:820px;margin:0 auto}

/* PROGRESS */
.progress-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:16px 20px;margin-bottom:20px}
.progress-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;font-size:13px}
.progress-label{color:var(--muted);font-weight:500}
.progress-pct{font-weight:800;color:var(--c500)}
.progress-track{height:6px;background:var(--c100);border-radius:20px;overflow:hidden}
.progress-fill{height:100%;background:linear-gradient(90deg,var(--c600),var(--c400));border-radius:20px;transition:width 0.35s ease}

/* SECTION CARDS */
.section-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;margin-bottom:16px;overflow:hidden}
.section-header{display:flex;align-items:center;gap:14px;padding:18px 22px;border-bottom:1px solid var(--border)}
.section-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.section-icon i{font-size:19px}
.si-1{background:#faeeda;color:var(--c600)}
.si-2{background:#e6f1fb;color:#185fa5}
.si-3{background:#fef3c7;color:var(--c500)}
.si-4{background:#eeedfe;color:#534ab7}
.si-5{background:#fce7f3;color:#9d174d}
.section-title{font-size:15px;font-weight:700;color:var(--txt);letter-spacing:-0.1px}
.section-sub{font-size:12px;color:var(--muted);margin-top:2px}
.section-body{padding:20px 22px}

/* FIELDS */
.field-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.field-grid.full{grid-template-columns:1fr}
.field{display:flex;flex-direction:column;gap:6px}
.field-label{font-size:12.5px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:5px}
.field-label i{font-size:13px;color:var(--c500)}
.req{color:#dc2626}
.field-input{padding:11px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;color:var(--txt);background:#fff;outline:none;transition:border-color 0.15s,box-shadow 0.15s;font-family:inherit;width:100%}
.field-input:focus{border-color:var(--c500);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.field-input:hover:not(:focus){border-color:var(--c300)}
.field-input.has-prefix{padding-left:26px}
.field-prefix-wrap{position:relative}
.field-prefix{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--hint);pointer-events:none;font-weight:700}
.field-hint{font-size:11.5px;color:var(--hint)}
.field-error{font-size:11.5px;color:#dc2626;font-weight:600}
textarea.field-input{resize:vertical;min-height:100px}
select.field-input{cursor:pointer}

/* CHECKBOX */
.check-label{display:flex;align-items:flex-start;gap:13px;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;cursor:pointer;transition:all 0.18s;margin-bottom:10px;background:var(--surface)}
.check-label:last-child{margin-bottom:0}
.check-label:hover{border-color:var(--c300);background:var(--c50)}
.check-label input[type=checkbox]{width:17px;height:17px;accent-color:var(--c600);flex-shrink:0;margin-top:2px;cursor:pointer}
.check-title{font-size:13px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:6px;margin-bottom:3px}
.check-desc{font-size:12px;color:var(--muted);line-height:1.5}

/* DROPZONE */
.dropzone{border:2px dashed var(--border2,#e0d6cc);border-radius:14px;padding:32px 20px;text-align:center;cursor:pointer;transition:all 0.18s;background:var(--bg)}
.dropzone:hover,.dropzone.active{border-color:var(--c400);background:var(--c50)}
.dropzone i{font-size:40px;color:var(--c400);margin-bottom:12px;display:block}
.dropzone-title{font-size:14px;font-weight:600;color:var(--muted);margin-bottom:4px}
.dropzone-sub{font-size:12px;color:var(--hint)}
.img-preview{display:none;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:16px}
.img-preview.show{display:grid}
.img-thumb{position:relative}
.img-thumb img{width:100%;height:90px;object-fit:cover;border-radius:10px;border:1.5px solid var(--border)}
.img-remove{position:absolute;top:4px;right:4px;width:22px;height:22px;border-radius:50%;background:rgba(220,38,38,0.88);color:#fff;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:10px;opacity:0;transition:opacity 0.15s}
.img-thumb:hover .img-remove{opacity:1}
.img-type-sel{width:100%;font-size:10px;border:1px solid var(--border);border-radius:6px;padding:3px 6px;margin-top:4px;font-family:inherit;color:var(--txt)}
.tip-box{background:var(--c50);border:1px solid var(--c100);border-radius:12px;padding:13px 16px;font-size:12px;color:var(--muted);margin-top:14px;display:flex;gap:9px;align-items:flex-start}
.tip-box i{color:var(--c400);flex-shrink:0;margin-top:1px;font-size:14px}

/* BUTTONS */
.form-btns{display:flex;gap:12px;margin-top:6px;margin-bottom:24px}
.btn-cancel{flex:1;display:flex;align-items:center;justify-content:center;gap:7px;padding:13px;border-radius:12px;background:var(--surface);border:1.5px solid var(--border);color:var(--muted);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.btn-cancel:hover{background:var(--bg);border-color:#c4a882;color:var(--txt)}
.btn-submit{flex:2;display:flex;align-items:center;justify-content:center;gap:8px;padding:13px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;box-shadow:0 3px 14px rgba(107,47,6,0.3)}
.btn-submit:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 5px 20px rgba(107,47,6,0.4)}

@media(max-width:640px){
  .main{padding:16px}
  .field-grid{grid-template-columns:1fr}
  .form-btns{flex-direction:column}
  .img-preview{grid-template-columns:repeat(2,1fr)}
  .section-body{padding:16px}
  .section-header{padding:14px 16px}
}
</style>

<div>
<nav class="nav">
  <a href="{{ route('caficultor.lotes.index') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">CaféTrace</div><div class="nav-sub">Registrar nuevo lote</div></div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('caficultor.lotes.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Mis lotes</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="main">

  {{-- PROGRESS --}}
  <div class="progress-card">
    <div class="progress-top">
      <span class="progress-label">Progreso del formulario</span>
      <span class="progress-pct" id="progress-pct">0%</span>
    </div>
    <div class="progress-track"><div class="progress-fill" id="progress-fill" style="width:0%"></div></div>
  </div>

  @if($errors->any())
    <div class="alert-error keep-inline" style="margin-bottom:20px">
      <i class="fas fa-exclamation-circle"></i>
      <div><strong>Corrige los siguientes errores:</strong>
        <ul style="margin-top:6px;padding-left:16px">
          @foreach($errors->all() as $e)<li style="margin-top:3px">{{ $e }}</li>@endforeach
        </ul>
      </div>
    </div>
  @endif

  <form method="POST" action="{{ route('caficultor.lotes.guardar') }}" enctype="multipart/form-data" id="form-lote">
    @csrf

    {{-- INFORMACIÓN BÁSICA --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-1"><i class="fas fa-info-circle"></i></div>
        <div><div class="section-title">Información básica</div><div class="section-sub">Datos principales del lote de café</div></div>
      </div>
      <div class="section-body">
        <div class="field-grid">
          <div class="field">
            <label class="field-label" for="peso_kg"><i class="fas fa-weight-hanging"></i> Peso total (kg) <span class="req">*</span></label>
            <input type="number" id="peso_kg" name="peso_kg" value="{{ old('peso_kg') }}" required step="0.01" min="1" class="field-input" placeholder="50">
            @error('peso_kg')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="field-label" for="variedad"><i class="fas fa-coffee"></i> Variedad <span class="req">*</span></label>
            <select id="variedad" name="variedad" required class="field-input">
              <option value="">Selecciona una variedad</option>
              @foreach(['Caturra','Castillo','Colombia','Típica','Borbón','Geisha','Tabi','Otra'] as $v)
                <option value="{{ $v }}" {{ old('variedad') == $v ? 'selected' : '' }}>{{ $v }}</option>
              @endforeach
            </select>
            @error('variedad')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="field-label" for="altura_msnm"><i class="fas fa-mountain"></i> Altura (msnm) <span class="req">*</span></label>
            <input type="number" id="altura_msnm" name="altura_msnm" value="{{ old('altura_msnm') }}" required min="800" max="2500" class="field-input" placeholder="1850">
            @error('altura_msnm')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="field-label" for="fecha_cosecha"><i class="fas fa-calendar-alt"></i> Fecha de cosecha <span class="req">*</span></label>
            <input type="date" id="fecha_cosecha" name="fecha_cosecha" value="{{ old('fecha_cosecha') }}" required max="{{ date('Y-m-d') }}" class="field-input">
            @error('fecha_cosecha')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field field-grid full">
            <label class="field-label" for="precio_por_kg"><i class="fas fa-dollar-sign"></i> Precio por kg (COP) <span class="req">*</span></label>
            <div class="field-prefix-wrap">
              <span class="field-prefix">$</span>
              <input type="number" id="precio_por_kg" name="precio_por_kg" value="{{ old('precio_por_kg') }}" required min="1000" step="100" class="field-input has-prefix" placeholder="18000">
            </div>
            <span class="field-hint">Precio sugerido: $15.000 – $25.000 según calidad</span>
            @error('precio_por_kg')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- PROCESO --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-2"><i class="fas fa-cogs"></i></div>
        <div><div class="section-title">Proceso de producción</div><div class="section-sub">Fechas del proceso (opcionales)</div></div>
      </div>
      <div class="section-body">
        <div class="field-grid">
          @foreach([['fecha_despulpado','Despulpado','fa-calendar-day'],['fecha_fermentacion','Fermentación','fa-flask'],['fecha_lavado','Lavado','fa-tint'],['fecha_secado','Secado','fa-sun']] as [$name,$label,$icon])
          <div class="field">
            <label class="field-label" for="{{ $name }}"><i class="fas {{ $icon }}"></i> {{ $label }}</label>
            <input type="date" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" class="field-input">
          </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- CERTIFICACIONES --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-3"><i class="fas fa-certificate"></i></div>
        <div><div class="section-title">Certificaciones y calidad</div><div class="section-sub">Selecciona las que aplican</div></div>
      </div>
      <div class="section-body">
        <label class="check-label">
          <input type="checkbox" name="es_organico" value="1" {{ old('es_organico') ? 'checked' : '' }}>
          <div>
            <div class="check-title"><i class="fas fa-leaf" style="color:var(--c500)"></i> Café Orgánico</div>
            <div class="check-desc">Cultivado sin químicos ni pesticidas sintéticos</div>
          </div>
        </label>
        <label class="check-label">
          <input type="checkbox" name="comercio_justo" value="1" {{ old('comercio_justo') ? 'checked' : '' }}>
          <div>
            <div class="check-title"><i class="fas fa-handshake" style="color:#185fa5"></i> Comercio Justo</div>
            <div class="check-desc">Prácticas comerciales justas y sostenibles</div>
          </div>
        </label>
        <div class="field" style="margin-top:14px">
          <label class="field-label" for="puntaje_calidad"><i class="fas fa-star"></i> Puntaje de cata SCA</label>
          <input type="number" id="puntaje_calidad" name="puntaje_calidad" value="{{ old('puntaje_calidad') }}" min="0" max="100" step="0.1" class="field-input" placeholder="Ej: 84.5">
          <span class="field-hint">Opcional · Escala 0–100 según estándares SCA (≥80 = Specialty)</span>
          @error('puntaje_calidad')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    {{-- DESCRIPCIÓN --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-4"><i class="fas fa-align-left"></i></div>
        <div><div class="section-title">Descripción del lote</div><div class="section-sub">Cuéntale a los compradores sobre tu café</div></div>
      </div>
      <div class="section-body">
        <div class="field">
          <label class="field-label" for="descripcion"><i class="fas fa-file-alt"></i> Descripción</label>
          <textarea id="descripcion" name="descripcion" rows="5" maxlength="1000" class="field-input" placeholder="Describe las características especiales de tu café, notas de sabor, proceso especial...">{{ old('descripcion') }}</textarea>
          <div style="display:flex;justify-content:space-between">
            <span class="field-hint">Máximo 1000 caracteres</span>
            <span class="field-hint" id="char-count">0 / 1000</span>
          </div>
          @error('descripcion')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    {{-- IMÁGENES --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-5"><i class="fas fa-camera"></i></div>
        <div><div class="section-title">Fotografías</div><div class="section-sub">Sube hasta 8 fotos del proceso (máx 5MB c/u)</div></div>
      </div>
      <div class="section-body">
        <div class="dropzone" id="drop-zone">
          <input type="file" id="imagenes" name="imagenes[]" accept="image/jpeg,image/jpg,image/png" multiple class="hidden" onchange="handleFileSelect(event)">
          <label for="imagenes" style="cursor:pointer;display:block">
            <i class="fas fa-cloud-upload-alt"></i>
            <div class="dropzone-title">Arrastra imágenes aquí o haz click para seleccionar</div>
            <div class="dropzone-sub">PNG, JPG hasta 5MB cada una · Máximo 8 imágenes</div>
          </label>
        </div>
        <div id="image-preview" class="img-preview"></div>
        <div class="tip-box">
          <i class="fas fa-lightbulb"></i>
          <span>Sube fotos del cultivo, cosecha, despulpado, fermentación, lavado y secado para generar mayor confianza en los compradores.</span>
        </div>
      </div>
    </div>

    {{-- BOTONES --}}
    <div class="form-btns">
      <a href="{{ route('caficultor.lotes.index') }}" class="btn-cancel"><i class="fas fa-times"></i> Cancelar</a>
      <button type="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Registrar lote</button>
    </div>
  </form>
</div>
</div>

<script>
const desc = document.getElementById('descripcion');
const cc = document.getElementById('char-count');
desc.addEventListener('input', () => { cc.textContent = desc.value.length + ' / 1000'; });

const inputs = document.querySelectorAll('#form-lote input[required], #form-lote select[required]');
const fill = document.getElementById('progress-fill');
const pct = document.getElementById('progress-pct');
function updateProgress() {
  let filled = [...inputs].filter(i => i.value.trim() !== '').length;
  let p = Math.round((filled / inputs.length) * 100);
  fill.style.width = p + '%';
  pct.textContent = p + '%';
}
inputs.forEach(i => i.addEventListener('input', updateProgress));
inputs.forEach(i => i.addEventListener('change', updateProgress));

let selectedFiles = [];
const maxFiles = 8;
function handleFileSelect(event) {
  const files = Array.from(event.target.files);
  if (files.length + selectedFiles.length > maxFiles) { alert('Máximo ' + maxFiles + ' imágenes'); return; }
  files.forEach(f => { if (f.size > 5*1024*1024) { alert(f.name + ' excede 5MB'); return; } selectedFiles.push(f); });
  displayImages();
}
function displayImages() {
  const preview = document.getElementById('image-preview');
  preview.innerHTML = '';
  if (selectedFiles.length > 0) preview.classList.add('show'); else { preview.classList.remove('show'); return; }
  selectedFiles.forEach((file, index) => {
    const reader = new FileReader();
    reader.onload = e => {
      const div = document.createElement('div'); div.className = 'img-thumb';
      div.innerHTML = `<img src="${e.target.result}"><button type="button" class="img-remove" onclick="removeImage(${index})"><i class="fas fa-times"></i></button><select name="tipos_imagenes[]" class="img-type-sel"><option value="cultivo">Cultivo</option><option value="cosecha">Cosecha</option><option value="despulpado">Despulpado</option><option value="fermentacion">Fermentación</option><option value="lavado">Lavado</option><option value="secado">Secado</option><option value="general">General</option></select>`;
      preview.appendChild(div);
    };
    reader.readAsDataURL(file);
  });
  updateFileInput();
}
function removeImage(index) { selectedFiles.splice(index, 1); displayImages(); }
function updateFileInput() {
  const dt = new DataTransfer();
  selectedFiles.forEach(f => dt.items.add(f));
  document.getElementById('imagenes').files = dt.files;
}
const dz = document.getElementById('drop-zone');
['dragenter','dragover','dragleave','drop'].forEach(e => dz.addEventListener(e, ev => { ev.preventDefault(); ev.stopPropagation(); }));
['dragenter','dragover'].forEach(e => dz.addEventListener(e, () => dz.classList.add('active')));
['dragleave','drop'].forEach(e => dz.addEventListener(e, () => dz.classList.remove('active')));
dz.addEventListener('drop', e => { document.getElementById('imagenes').files = e.dataTransfer.files; handleFileSelect({target:{files:e.dataTransfer.files}}); });
</script>
@endsection
