@extends('layouts.app')

@section('title', 'Editar Lote · ' . $lote->codigo_lote)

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
.nav-sub{font-size:9.5px;color:rgba(255,255,255,0.4);letter-spacing:1.5px;text-transform:uppercase}
.nav-actions{display:flex;align-items:center;gap:8px}
.btn-back{display:flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:600;color:rgba(255,255,255,0.7);background:rgba(255,255,255,0.08);text-decoration:none;transition:all 0.15s;border:1px solid rgba(255,255,255,0.12)}
.btn-back:hover{background:rgba(255,255,255,0.14);color:#fff}
.btn-logout{display:flex;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;transition:all 0.15s;font-family:inherit}
.btn-logout:hover{background:rgba(255,255,255,0.08);color:#fff}

/* MAIN */
.main{padding:24px;max-width:760px;margin:0 auto}

/* LOTE HEADER CARD */
.lote-header{background:linear-gradient(135deg,var(--c800),var(--c700),var(--c600));border-radius:16px;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;position:relative;overflow:hidden}
.lote-header::before{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.05);top:-100px;right:-60px;pointer-events:none}
.lote-thumb{width:56px;height:56px;border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;position:relative;z-index:1}
.lote-thumb img{width:100%;height:100%;object-fit:cover}
.lote-thumb i{font-size:24px;color:rgba(255,255,255,0.5)}
.lote-title{font-size:18px;font-weight:800;color:#fff;letter-spacing:-0.3px;position:relative;z-index:1}
.lote-code{font-size:12px;color:rgba(255,255,255,0.6);font-weight:600;margin-top:2px;position:relative;z-index:1}
.lote-badge{position:relative;z-index:1;padding:5px 14px;border-radius:20px;font-size:11px;font-weight:700;background:rgba(255,255,255,0.15);color:#fde68a;border:1px solid rgba(255,255,255,0.2);margin-top:auto}

/* INFO READONLY */
.info-row{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:14px 16px;margin-bottom:16px}
.info-row-title{font-size:11px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;margin-bottom:12px;display:flex;align-items:center;gap:6px}
.info-row-title i{font-size:12px;color:var(--c500)}
.info-chips{display:flex;flex-wrap:wrap;gap:8px}
.chip{padding:7px 14px;border-radius:9px;background:var(--surface);border:1px solid var(--border);font-size:12.5px;color:var(--txt);font-weight:500;display:flex;align-items:center;gap:6px}
.chip i{font-size:12px;color:var(--c400)}

/* SECTION CARDS */
.section-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;margin-bottom:16px;overflow:hidden}
.section-header{display:flex;align-items:center;gap:13px;padding:16px 20px;border-bottom:1px solid var(--border)}
.section-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.section-icon i{font-size:18px}
.si-1{background:#faeeda;color:var(--c600)}
.si-2{background:#eeedfe;color:#534ab7}
.si-3{background:#fef3c7;color:var(--c500)}
.section-title{font-size:14px;font-weight:700;color:var(--txt)}
.section-sub{font-size:12px;color:var(--muted);margin-top:1px}
.section-body{padding:18px 20px}

/* FIELDS */
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.field:last-child{margin-bottom:0}
.field-label{font-size:12.5px;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:5px}
.field-label i{font-size:13px;color:var(--c500)}
.req{color:#dc2626}
.field-input{padding:11px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;color:var(--txt);background:#fff;outline:none;transition:border-color 0.15s,box-shadow 0.15s;font-family:inherit;width:100%}
.field-input:focus{border-color:var(--c500);box-shadow:0 0 0 3px rgba(180,83,9,0.1)}
.field-input:hover:not(:focus){border-color:var(--c300)}
.field-prefix-wrap{position:relative}
.field-prefix{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--hint);pointer-events:none;font-weight:700}
.has-prefix{padding-left:26px}
.field-hint{font-size:11.5px;color:var(--hint)}
.field-error{font-size:11.5px;color:#dc2626;font-weight:600}
textarea.field-input{resize:vertical;min-height:110px}
select.field-input{cursor:pointer}

/* BUTTONS */
.form-btns{display:flex;gap:12px;margin-bottom:24px}
.btn-cancel{flex:1;display:flex;align-items:center;justify-content:center;gap:7px;padding:13px;border-radius:12px;background:var(--surface);border:1.5px solid var(--border);color:var(--muted);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s}
.btn-cancel:hover{background:var(--bg);border-color:#c4a882;color:var(--txt)}
.btn-submit{flex:2;display:flex;align-items:center;justify-content:center;gap:8px;padding:13px;border-radius:12px;background:linear-gradient(135deg,var(--c700),var(--c500));color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all 0.18s;font-family:inherit;box-shadow:0 3px 14px rgba(107,47,6,0.3)}
.btn-submit:hover{background:linear-gradient(135deg,var(--c800),var(--c600));transform:translateY(-1px);box-shadow:0 5px 20px rgba(107,47,6,0.4)}

/* IMAGES */
.si-4{background:#e8f5e9;color:#2e7d32}
.si-5{background:#fce4ec;color:#c62828}
.imgs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:12px}
.img-card{position:relative;border-radius:10px;overflow:hidden;border:1.5px solid var(--border);background:#f5f0ea}
.img-card img{width:100%;height:110px;object-fit:cover;display:block}
.img-card-label{padding:6px 8px;font-size:11px;color:var(--muted);font-weight:600;display:flex;align-items:center;gap:5px;border-top:1px solid var(--border)}
.img-delete-overlay{position:absolute;top:6px;right:6px}
.img-delete-check{display:none}
.img-delete-btn{width:28px;height:28px;border-radius:7px;background:rgba(220,38,38,0.85);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;transition:background 0.15s}
.img-delete-check:checked ~ .img-card-inner{opacity:0.4}
.img-delete-check:checked + .img-delete-btn{background:#dc2626;box-shadow:0 0 0 2px #fca5a5}
.img-card-inner{transition:opacity 0.2s}
.img-empty{text-align:center;padding:28px;color:var(--hint);font-size:13px}
.img-empty i{font-size:28px;margin-bottom:8px;display:block}
.upload-area{border:2px dashed var(--border);border-radius:12px;padding:24px;text-align:center;cursor:pointer;transition:border-color 0.2s,background 0.2s;position:relative}
.upload-area:hover,.upload-area.drag-over{border-color:var(--c400);background:#fef9f0}
.upload-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.upload-area i{font-size:26px;color:var(--c400);margin-bottom:8px;display:block}
.upload-area p{font-size:13px;color:var(--muted);margin-bottom:4px}
.upload-area small{font-size:11.5px;color:var(--hint)}
.preview-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;margin-top:14px}
.preview-item{border-radius:10px;overflow:hidden;border:1.5px solid var(--border);background:#f5f0ea}
.preview-item img{width:100%;height:100px;object-fit:cover;display:block}
.preview-item-foot{padding:6px 8px}
.preview-item-foot select{width:100%;font-size:11px;border:1px solid var(--border);border-radius:6px;padding:3px 6px;color:var(--txt);background:#fff;font-family:inherit}

/* ETAPAS */
.si-6{background:#e3f2fd;color:#1565c0}
.etapas-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:500px){.etapas-grid{grid-template-columns:1fr}}

@media(max-width:640px){.main{padding:16px}.form-btns{flex-direction:column}}
</style>

<div>
<nav class="nav">
  <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('images/logo-cafetrace.png') }}" alt="CaféTrace"></div>
    <div><div class="nav-name">Editar lote</div><div class="nav-sub">{{ $lote->codigo_lote }}</div></div>
  </a>
  <div class="nav-actions">
    <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="btn-back"><i class="fas fa-arrow-left"></i> Ver lote</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</button>
    </form>
  </div>
</nav>

<div class="main">

  {{-- CABECERA DEL LOTE --}}
  <div class="lote-header">
    <div class="lote-thumb">
      @if($lote->imagenes->first())
        <img src="{{ asset('storage/' . $lote->imagenes->first()->ruta_imagen) }}" alt="">
      @else
        <i class="fas fa-coffee"></i>
      @endif
    </div>
    <div style="flex:1;min-width:0">
      <div class="lote-title">{{ $lote->variedad }}</div>
      <div class="lote-code">{{ $lote->codigo_lote }}</div>
    </div>
    <div class="lote-badge">{{ number_format($lote->peso_disponible, 0) }} kg disponibles</div>
  </div>

  {{-- INFO NO EDITABLE --}}
  <div class="info-row">
    <div class="info-row-title"><i class="fas fa-lock"></i> Datos de registro (no editables)</div>
    <div class="info-chips">
      <div class="chip"><i class="fas fa-weight-hanging"></i> {{ number_format($lote->peso_kg, 0) }} kg totales</div>
      <div class="chip"><i class="fas fa-mountain"></i> {{ number_format($lote->altura_msnm, 0) }} msnm</div>
      <div class="chip"><i class="fas fa-calendar-alt"></i> Cosecha: {{ $lote->fecha_cosecha->format('d/m/Y') }}</div>
    </div>
  </div>

  {{-- FORMULARIO --}}
  <form method="POST" action="{{ route('caficultor.lotes.actualizar', $lote->id) }}"
        enctype="multipart/form-data">
    @csrf @method('PUT')

    {{-- PRECIO Y ESTADO --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-1"><i class="fas fa-tag"></i></div>
        <div><div class="section-title">Precio y disponibilidad</div><div class="section-sub">Actualiza el precio y el estado del lote</div></div>
      </div>
      <div class="section-body">
        <div class="field">
          <label class="field-label" for="precio_por_kg"><i class="fas fa-dollar-sign"></i> Precio por kg (COP) <span class="req">*</span></label>
          <div class="field-prefix-wrap">
            <span class="field-prefix">$</span>
            <input type="number" id="precio_por_kg" name="precio_por_kg"
                   value="{{ old('precio_por_kg', $lote->precio_por_kg) }}"
                   required min="1000" step="100" class="field-input has-prefix">
          </div>
          <span class="field-hint">Precio actual: ${{ number_format($lote->precio_por_kg, 0) }} COP</span>
          @error('precio_por_kg')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
          <label class="field-label" for="estado"><i class="fas fa-circle-notch"></i> Estado del lote <span class="req">*</span></label>
          <select id="estado" name="estado" required class="field-input">
            @foreach(['disponible'=>'Disponible — visible en marketplace','reservado'=>'Reservado — en negociación','en_proceso'=>'En proceso — preparando envío','vendido'=>'Vendido — transacción completada'] as $val => $label)
              <option value="{{ $val }}" {{ old('estado', $lote->estado) == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
          @error('estado')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    {{-- DESCRIPCIÓN --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-2"><i class="fas fa-align-left"></i></div>
        <div><div class="section-title">Descripción del lote</div><div class="section-sub">Cuéntale más a los compradores sobre tu café</div></div>
      </div>
      <div class="section-body">
        <div class="field">
          <label class="field-label" for="descripcion"><i class="fas fa-file-alt"></i> Descripción</label>
          <textarea id="descripcion" name="descripcion" rows="6" maxlength="1000" class="field-input"
                    placeholder="Describe las notas de sabor, proceso especial, características del cultivo...">{{ old('descripcion', $lote->descripcion) }}</textarea>
          <div style="display:flex;justify-content:space-between">
            <span class="field-hint">Máximo 1000 caracteres</span>
            <span class="field-hint" id="char-count">{{ strlen($lote->descripcion ?? '') }} / 1000</span>
          </div>
          @error('descripcion')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    {{-- PUNTAJE CALIDAD --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-3"><i class="fas fa-star"></i></div>
        <div><div class="section-title">Puntaje de cata SCA</div><div class="section-sub">Resultado de evaluación sensorial (opcional)</div></div>
      </div>
      <div class="section-body">
        <div class="field">
          <label class="field-label" for="puntaje_calidad"><i class="fas fa-star"></i> Puntaje de cata</label>
          <input type="number" id="puntaje_calidad" name="puntaje_calidad"
                 value="{{ old('puntaje_calidad', $lote->puntaje_calidad) }}"
                 min="0" max="100" step="0.1" class="field-input" placeholder="Ej: 84.5">
          <span class="field-hint">Opcional · Escala 0–100 según estándares SCA (≥80 = Specialty). Dejar vacío para no registrar.</span>
          @error('puntaje_calidad')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    {{-- ETAPAS DEL PROCESO --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-6"><i class="fas fa-tasks"></i></div>
        <div><div class="section-title">Etapas del proceso</div><div class="section-sub">Registra las fechas de cada etapa conforme avanza la cosecha</div></div>
      </div>
      <div class="section-body">
        <div class="etapas-grid">
          <div class="field">
            <label class="field-label" for="fecha_despulpado"><i class="fas fa-cog"></i> Despulpado</label>
            <input type="date" id="fecha_despulpado" name="fecha_despulpado"
                   value="{{ old('fecha_despulpado', optional($lote->fecha_despulpado)->format('Y-m-d')) }}"
                   class="field-input">
            @error('fecha_despulpado')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="field-label" for="fecha_fermentacion"><i class="fas fa-flask"></i> Fermentación</label>
            <input type="date" id="fecha_fermentacion" name="fecha_fermentacion"
                   value="{{ old('fecha_fermentacion', optional($lote->fecha_fermentacion)->format('Y-m-d')) }}"
                   class="field-input">
            @error('fecha_fermentacion')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="field-label" for="fecha_lavado"><i class="fas fa-tint"></i> Lavado</label>
            <input type="date" id="fecha_lavado" name="fecha_lavado"
                   value="{{ old('fecha_lavado', optional($lote->fecha_lavado)->format('Y-m-d')) }}"
                   class="field-input">
            @error('fecha_lavado')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="field-label" for="fecha_secado"><i class="fas fa-sun"></i> Secado</label>
            <input type="date" id="fecha_secado" name="fecha_secado"
                   value="{{ old('fecha_secado', optional($lote->fecha_secado)->format('Y-m-d')) }}"
                   class="field-input">
            @error('fecha_secado')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- IMÁGENES ACTUALES --}}
    <div class="section-card">
      <div class="section-header">
        <div class="section-icon si-4"><i class="fas fa-images"></i></div>
        <div><div class="section-title">Imágenes del lote</div><div class="section-sub">Marca las que quieres eliminar y/o sube nuevas fotos</div></div>
      </div>
      <div class="section-body">

        {{-- Imágenes existentes --}}
        @if($lote->imagenes->isNotEmpty())
          <p style="font-size:12px;color:var(--muted);margin-bottom:10px;font-weight:600;">
            <i class="fas fa-info-circle" style="color:var(--c400)"></i>
            Marca la "X" roja para eliminar una imagen al guardar
          </p>
          <div class="imgs-grid" style="margin-bottom:20px">
            @foreach($lote->imagenes as $img)
              <div class="img-card">
                <label style="cursor:pointer;display:block">
                  <input type="checkbox" name="eliminar_imagenes[]"
                         value="{{ $img->id }}"
                         class="img-delete-check"
                         id="del-img-{{ $img->id }}">
                  <div class="img-card-inner">
                    <img src="{{ asset('storage/' . $img->ruta_imagen) }}" alt="Imagen del lote">
                    <div class="img-card-label">
                      <i class="fas fa-tag"></i>
                      {{ ucfirst($img->tipo ?? 'general') }}
                    </div>
                  </div>
                  <div class="img-delete-overlay">
                    <div class="img-delete-btn" title="Marcar para eliminar">
                      <i class="fas fa-times"></i>
                    </div>
                  </div>
                </label>
              </div>
            @endforeach
          </div>
        @else
          <div class="img-empty" style="margin-bottom:16px">
            <i class="fas fa-camera"></i>
            Aún no hay imágenes para este lote
          </div>
        @endif

        {{-- Subir nuevas imágenes --}}
        <p style="font-size:12.5px;font-weight:700;color:var(--txt);margin-bottom:10px;display:flex;align-items:center;gap:6px">
          <i class="fas fa-plus-circle" style="color:var(--c500)"></i> Agregar nuevas imágenes
        </p>
        <div class="upload-area" id="upload-area">
          <input type="file" name="nuevas_imagenes[]" id="nuevas_imagenes"
                 accept="image/jpeg,image/jpg,image/png" multiple>
          <i class="fas fa-cloud-upload-alt"></i>
          <p>Arrastra fotos aquí o haz clic para seleccionar</p>
          <small>JPG o PNG · máx. 5 MB por imagen</small>
        </div>
        @error('nuevas_imagenes.*')<span class="field-error" style="margin-top:6px;display:block">{{ $message }}</span>@enderror

        {{-- Preview de imágenes seleccionadas --}}
        <div class="preview-list" id="preview-list"></div>

      </div>
    </div>

    {{-- BOTONES --}}
    <div class="form-btns">
      <a href="{{ route('caficultor.lotes.ver', $lote->id) }}" class="btn-cancel"><i class="fas fa-times"></i> Cancelar</a>
      <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Guardar cambios</button>
    </div>
  </form>

</div>
</div>

<script>
// Contador de caracteres
const desc = document.getElementById('descripcion');
const cc = document.getElementById('char-count');
if (desc && cc) {
  desc.addEventListener('input', () => { cc.textContent = desc.value.length + ' / 1000'; });
}

// Preview de nuevas imágenes
const tiposDisponibles = [
  { val: 'general',   label: 'General' },
  { val: 'cosecha',   label: 'Cosecha' },
  { val: 'proceso',   label: 'Proceso' },
  { val: 'secado',    label: 'Secado' },
  { val: 'producto',  label: 'Producto final' },
];

const inputImg   = document.getElementById('nuevas_imagenes');
const previewList = document.getElementById('preview-list');
const uploadArea  = document.getElementById('upload-area');

if (inputImg && previewList) {
  inputImg.addEventListener('change', renderPreviews);
}

// Drag & drop visual feedback
if (uploadArea) {
  uploadArea.addEventListener('dragover',  e => { e.preventDefault(); uploadArea.classList.add('drag-over'); });
  uploadArea.addEventListener('dragleave', ()  => uploadArea.classList.remove('drag-over'));
  uploadArea.addEventListener('drop',      e => { e.preventDefault(); uploadArea.classList.remove('drag-over'); });
}

function renderPreviews() {
  previewList.innerHTML = '';
  const files = Array.from(inputImg.files);
  files.forEach((file, i) => {
    if (!file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = ev => {
      const item = document.createElement('div');
      item.className = 'preview-item';
      const opts = tiposDisponibles.map(t =>
        `<option value="${t.val}">${t.label}</option>`
      ).join('');
      item.innerHTML = `
        <img src="${ev.target.result}" alt="preview">
        <div class="preview-item-foot">
          <select name="tipos_nuevas_imagenes[]">${opts}</select>
        </div>`;
      previewList.appendChild(item);
    };
    reader.readAsDataURL(file);
  });
}

// Resaltar imagen al marcar para eliminar
document.querySelectorAll('.img-delete-check').forEach(cb => {
  cb.addEventListener('change', function () {
    const card = this.closest('.img-card');
    if (this.checked) {
      card.style.outline = '2px solid #dc2626';
      card.style.opacity = '0.55';
    } else {
      card.style.outline = '';
      card.style.opacity = '';
    }
  });
});
</script>
@endsection
