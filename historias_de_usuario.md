# Historias de Usuario — CaféTrace
> Plataforma de trazabilidad y comercio directo de café colombiano

---

## Épicas del Proyecto

| Código | Épica | Descripción |
|--------|-------|-------------|
| Ep-1 | Autenticación y Acceso | Todo lo relacionado con el ingreso, registro y control de acceso al sistema por rol |
| Ep-2 | Gestión de Perfil de Usuario | Visualización y edición de datos personales de caficultores y compradores |
| Ep-3 | Administración de Usuarios | Moderación, aprobación y control de cuentas por parte del administrador |
| Ep-4 | Gestión de Lotes de Café | Creación, edición, visualización y eliminación de lotes por parte del caficultor |
| Ep-5 | Imágenes y Documentación del Lote | Carga y organización de evidencias fotográficas por etapa de proceso |
| Ep-6 | Trazabilidad y Blockchain | Registro en cadena de bloques y consulta pública del historial del lote |
| Ep-7 | Código QR y Etiquetado | Generación, descarga e impresión de códigos QR para los lotes |
| Ep-8 | Marketplace y Catálogo | Búsqueda, filtrado y visualización de lotes disponibles para compra |
| Ep-9 | Carrito de Compras | Añadir, editar y eliminar productos del carrito antes de la compra |
| Ep-10 | Proceso de Compra y Pago | Checkout, métodos de pago, comprobante y confirmación de la transacción |
| Ep-11 | Historial de Transacciones | Consulta de ventas (caficultor) y compras (comprador) realizadas |
| Ep-12 | Panel de Administración | Monitoreo global de lotes, transacciones y estadísticas de la plataforma |
| Ep-13 | Asistente de IA | Chatbot contextual de apoyo para caficultores y compradores |
| Ep-14 | Accesibilidad | Funcionalidades de adaptación visual y auditiva de la interfaz |
| Ep-15 | Errores y Experiencia Pública | Páginas de error, navegación general y experiencia pública |

---

## Distribución por Sprints (13 Sprints)

| Sprint | Épicas incluidas | Enfoque |
|--------|-----------------|---------|
| Sprint 1 | Ep-1 | Autenticación: login y registro por rol |
| Sprint 2 | Ep-1, Ep-2 | Redirección por rol, cierre de sesión, perfil de usuario |
| Sprint 3 | Ep-3 | Administración de usuarios |
| Sprint 4 | Ep-4 | CRUD completo de lotes de café |
| Sprint 5 | Ep-5 | Imágenes y documentación del proceso |
| Sprint 6 | Ep-6 | Trazabilidad pública y blockchain |
| Sprint 7 | Ep-7 | Códigos QR y etiquetas PDF |
| Sprint 8 | Ep-8 | Marketplace: catálogo y filtros |
| Sprint 9 | Ep-9 | Carrito de compras |
| Sprint 10 | Ep-10 | Checkout y procesamiento de pagos |
| Sprint 11 | Ep-11, Ep-12 | Historial de transacciones y panel admin |
| Sprint 12 | Ep-13 | Asistente de inteligencia artificial |
| Sprint 13 | Ep-14, Ep-15 | Accesibilidad, errores y experiencia pública |

---

---

# Sprint 1 — Autenticación por Rol

## Épica Ep-1: Autenticación y Acceso

---

### CT-01 — Inicio de sesión como caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-01 |
| **Nombre** | Inicio de sesión como caficultor |
| **Como** | Caficultor registrado y aprobado |
| **Quiero** | Ingresar mis credenciales en el formulario de inicio de sesión con rol caficultor |
| **Para** | Acceder a mi panel de control y administrar mis lotes de café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra un formulario de login específico para el rol caficultor al acceder a `/login/caficultor` |
| 2 | Al ingresar email y contraseña correctos, el sistema redirige al dashboard del caficultor (`/caficultor/dashboard`) |
| 3 | Si el usuario tiene estado `pendiente` o `inactivo`, el sistema muestra un mensaje indicando que su cuenta no está activa |
| 4 | Si las credenciales son incorrectas, se muestra un mensaje de error sin revelar cuál campo es incorrecto |
| 5 | Si el usuario autenticado no tiene el rol caficultor, se le redirige a su propio dashboard |

---

### CT-02 — Inicio de sesión como comprador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-02 |
| **Nombre** | Inicio de sesión como comprador |
| **Como** | Comprador registrado y aprobado |
| **Quiero** | Ingresar mis credenciales en el formulario de inicio de sesión con rol comprador |
| **Para** | Acceder a mi panel y explorar el marketplace de café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra un formulario de login específico para el rol comprador al acceder a `/login/comprador` |
| 2 | Al ingresar credenciales correctas, el sistema redirige al dashboard del comprador (`/comprador/dashboard`) |
| 3 | Si la cuenta tiene estado `pendiente`, el sistema informa que la cuenta está en revisión |
| 4 | Si las credenciales son incorrectas, se muestra mensaje de error genérico |
| 5 | El sistema no permite al comprador acceder a rutas del caficultor o del administrador |

---

### CT-03 — Inicio de sesión como administrador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-03 |
| **Nombre** | Inicio de sesión como administrador |
| **Como** | Administrador de la plataforma |
| **Quiero** | Ingresar al sistema con mis credenciales de administrador |
| **Para** | Acceder al panel de control administrativo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra formulario de login para administrador en `/login/administrador` |
| 2 | Al autenticarse correctamente, se redirige al dashboard admin (`/admin/dashboard`) |
| 3 | El acceso admin no está condicionado al campo `estado` (siempre puede ingresar si tiene el rol) |
| 4 | Si las credenciales son incorrectas, se muestra mensaje de error |
| 5 | El administrador no puede acceder a rutas de caficultor o comprador |

---

### CT-04 — Registro de nuevo caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-04 |
| **Nombre** | Registro de nuevo caficultor |
| **Como** | Agricultor cafetero que desea vender en la plataforma |
| **Quiero** | Completar el formulario de registro con mis datos personales y de mi finca |
| **Para** | Crear una cuenta en CaféTrace y esperar aprobación para comenzar a vender |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario de registro en `/register/caficultor` solicita: nombre, email, contraseña, teléfono, documento, nombre de finca, hectáreas, municipio y departamento |
| 2 | El email y el número de documento deben ser únicos en el sistema |
| 3 | La contraseña debe tener mínimo 8 caracteres y requerir confirmación |
| 4 | Al registrarse, la cuenta queda en estado `pendiente` hasta aprobación del admin |
| 5 | El sistema muestra un mensaje de confirmación indicando que la cuenta está en revisión |
| 6 | No se puede registrar un caficultor con un email ya existente en la base de datos |

---

### CT-05 — Registro de nuevo comprador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-05 |
| **Nombre** | Registro de nuevo comprador |
| **Como** | Empresa o persona interesada en comprar café directamente |
| **Quiero** | Completar el formulario de registro con mis datos personales o empresariales |
| **Para** | Crear una cuenta en CaféTrace y acceder al marketplace una vez aprobado |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario en `/register/comprador` solicita: nombre, email, contraseña, teléfono, documento, nombre de empresa, NIT y tipo de comprador |
| 2 | El email y el documento deben ser únicos en el sistema |
| 3 | La contraseña debe tener mínimo 8 caracteres y requerir confirmación |
| 4 | Al registrarse, la cuenta queda en estado `pendiente` |
| 5 | El sistema muestra confirmación de que la solicitud está en revisión |
| 6 | El administrador no puede registrarse desde este formulario público |

---

---

# Sprint 2 — Sesión y Perfil de Usuario

## Épica Ep-1: Autenticación y Acceso (continuación)

---

### CT-06 — Cierre de sesión

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-06 |
| **Nombre** | Cierre de sesión |
| **Como** | Usuario autenticado (cualquier rol) |
| **Quiero** | Cerrar mi sesión activa en la plataforma |
| **Para** | Proteger mi cuenta cuando deje de usar la aplicación |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Al hacer clic en "Cerrar sesión", el sistema invalida la sesión actual |
| 2 | El usuario es redirigido a la página de inicio (`/`) después del logout |
| 3 | Después del cierre de sesión, intentar acceder a rutas protegidas redirige al login |
| 4 | No se puede reproducir la sesión usando el botón "atrás" del navegador |

---

### CT-07 — Redirección automática por rol tras autenticación

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-1 CT-07 |
| **Nombre** | Redirección automática por rol tras autenticación |
| **Como** | Usuario recién autenticado |
| **Quiero** | Ser dirigido automáticamente al panel correspondiente a mi rol |
| **Para** | No tener que navegar manualmente a mi área de trabajo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El caficultor autenticado es redirigido a `/caficultor/dashboard` |
| 2 | El comprador autenticado es redirigido a `/comprador/dashboard` |
| 3 | El administrador autenticado es redirigido a `/admin/dashboard` |
| 4 | Un usuario que intenta acceder a una ruta de otro rol es redirigido a su propio dashboard |

---

## Épica Ep-2: Gestión de Perfil de Usuario

---

### CT-08 — Visualización del perfil del caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-2 CT-08 |
| **Nombre** | Visualización del perfil del caficultor |
| **Como** | Caficultor autenticado |
| **Quiero** | Ver mis datos de perfil registrados en el sistema |
| **Para** | Verificar que mi información personal y de mi finca es correcta |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra: nombre, email, teléfono, documento, nombre de finca, hectáreas, municipio y departamento |
| 2 | Los datos mostrados corresponden exactamente a los registrados en la base de datos |
| 3 | La información es de solo lectura hasta que se active la edición |
| 4 | Solo el caficultor puede ver su propio perfil |

---

### CT-09 — Visualización del perfil del comprador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-2 CT-09 |
| **Nombre** | Visualización del perfil del comprador |
| **Como** | Comprador autenticado |
| **Quiero** | Ver mis datos de perfil empresariales registrados |
| **Para** | Confirmar que la información de mi cuenta es correcta |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra: nombre, email, teléfono, documento, nombre de empresa, NIT y tipo de comprador |
| 2 | Los datos corresponden a los almacenados en la base de datos |
| 3 | Solo el comprador propietario de la cuenta puede ver su perfil |

---

---

# Sprint 3 — Administración de Usuarios

## Épica Ep-3: Administración de Usuarios

---

### CT-10 — Listado de usuarios registrados

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-3 CT-10 |
| **Nombre** | Listado de usuarios registrados |
| **Como** | Administrador de la plataforma |
| **Quiero** | Ver el listado completo de todos los usuarios registrados en el sistema |
| **Para** | Tener una visión global de quiénes están en la plataforma |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El administrador ve la lista de usuarios en `/admin/usuarios` |
| 2 | La lista muestra: nombre, email, rol, estado y fecha de registro |
| 3 | La lista es accesible solo para el administrador |
| 4 | Se puede paginar o desplazar si hay muchos usuarios |

---

### CT-11 — Filtrado de usuarios por estado

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-3 CT-11 |
| **Nombre** | Filtrado de usuarios por estado |
| **Como** | Administrador |
| **Quiero** | Filtrar la lista de usuarios según su estado (pendiente, activo, inactivo) |
| **Para** | Identificar rápidamente quiénes requieren aprobación o están bloqueados |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Existe un control de filtro que permite seleccionar: todos, pendiente, activo, inactivo |
| 2 | Al aplicar el filtro, la lista se actualiza mostrando solo los usuarios con ese estado |
| 3 | El filtro por `pendiente` muestra los usuarios que requieren aprobación |
| 4 | El filtro por defecto muestra todos los usuarios |

---

### CT-12 — Aprobación de cuenta de usuario

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-3 CT-12 |
| **Nombre** | Aprobación de cuenta de usuario |
| **Como** | Administrador |
| **Quiero** | Aprobar la cuenta de un usuario registrado que está en estado pendiente |
| **Para** | Permitirle el acceso a la plataforma con su rol correspondiente |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El administrador puede hacer clic en "Aprobar" junto a un usuario pendiente |
| 2 | Al aprobar, el estado del usuario cambia a `activo` en la base de datos |
| 3 | El usuario puede autenticarse exitosamente después de ser aprobado |
| 4 | El sistema confirma la acción con un mensaje de éxito |
| 5 | No se puede aprobar un usuario que ya está activo |

---

### CT-13 — Rechazo de cuenta de usuario

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-3 CT-13 |
| **Nombre** | Rechazo de cuenta de usuario |
| **Como** | Administrador |
| **Quiero** | Rechazar o desactivar la cuenta de un usuario |
| **Para** | Impedir su acceso a la plataforma cuando no cumple los requisitos |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El administrador puede hacer clic en "Rechazar" junto a un usuario |
| 2 | Al rechazar, el estado del usuario cambia a `inactivo` |
| 3 | El usuario inactivo no puede iniciar sesión y ve un mensaje indicando su estado |
| 4 | El sistema muestra confirmación de la acción realizada |
| 5 | Un usuario inactivo puede ser reactivado posteriormente por el administrador |

---

---

# Sprint 4 — Gestión de Lotes de Café

## Épica Ep-4: Gestión de Lotes de Café

---

### CT-14 — Creación de un nuevo lote de café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-14 |
| **Nombre** | Creación de un nuevo lote de café |
| **Como** | Caficultor autenticado y aprobado |
| **Quiero** | Registrar un nuevo lote de café con todos sus datos de producción |
| **Para** | Publicarlo en el marketplace y ofrecer trazabilidad completa a los compradores |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario en `/caficultor/lotes/crear` solicita: variedad, peso en kg, altura en msnm, fecha de cosecha, descripción, precio por kg |
| 2 | El campo peso debe ser mayor a 0 |
| 3 | El campo altura debe estar entre 800 y 2500 msnm |
| 4 | La fecha de cosecha no puede ser futura |
| 5 | El sistema genera automáticamente un código único de lote |
| 6 | Al guardar exitosamente, el lote queda en estado `disponible` y se redirige al detalle del lote |
| 7 | Si la validación falla, se muestran los errores sin borrar los datos ingresados |

---

### CT-15 — Registro de fechas del proceso de beneficio

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-15 |
| **Nombre** | Registro de fechas del proceso de beneficio |
| **Como** | Caficultor |
| **Quiero** | Registrar las fechas de despulpado, fermentación, lavado y secado del lote |
| **Para** | Documentar el proceso completo de beneficio húmedo del café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario de creación incluye campos para: fecha_despulpado, fecha_fermentacion, fecha_lavado, fecha_secado |
| 2 | Todos estos campos son opcionales pero se almacenan si se diligencian |
| 3 | Las fechas de proceso se muestran en el detalle del lote y en la vista de trazabilidad |
| 4 | Los datos guardados son visibles en la ficha pública del lote |

---

### CT-16 — Registro de certificaciones del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-16 |
| **Nombre** | Registro de certificaciones del lote |
| **Como** | Caficultor |
| **Quiero** | Indicar si mi lote es orgánico y/o tiene certificación de comercio justo |
| **Para** | Atraer compradores interesados en cafés con certificaciones especiales |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario incluye checkboxes para `es_organico` y `comercio_justo` |
| 2 | Los valores se almacenan correctamente como booleanos |
| 3 | Las certificaciones se muestran visualmente en el marketplace con íconos o etiquetas |
| 4 | Los compradores pueden filtrar por estos atributos en el marketplace |

---

### CT-17 — Registro del puntaje de calidad del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-17 |
| **Nombre** | Registro del puntaje de calidad del lote |
| **Como** | Caficultor |
| **Quiero** | Registrar el puntaje de calidad de mi café obtenido en cata |
| **Para** | Mostrar a los compradores el nivel de calidad según estándares SCA |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario incluye un campo numérico para `puntaje_calidad` |
| 2 | El puntaje se almacena y se muestra en la ficha del lote |
| 3 | El campo es opcional |
| 4 | El puntaje es visible en el marketplace y en la vista de trazabilidad |

---

### CT-18 — Edición de un lote de café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-18 |
| **Nombre** | Edición de un lote de café |
| **Como** | Caficultor |
| **Quiero** | Editar la descripción, el precio y el estado de un lote ya registrado |
| **Para** | Mantener actualizada la información de mis lotes en el marketplace |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El caficultor puede acceder al formulario de edición en `/caficultor/lotes/{id}/editar` |
| 2 | Solo el dueño del lote puede editarlo (verificación por `caficultor_id`) |
| 3 | Se pueden editar: descripción, precio_por_kg, estado |
| 4 | Al guardar, los cambios se reflejan inmediatamente en el marketplace |
| 5 | El código del lote y el peso total original no son editables |
| 6 | Si la validación falla, se muestran errores y se conservan los datos |

---

### CT-19 — Visualización del detalle de un lote propio

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-19 |
| **Nombre** | Visualización del detalle de un lote propio |
| **Como** | Caficultor |
| **Quiero** | Ver todos los detalles de un lote que he registrado |
| **Para** | Revisar la información completa, el peso disponible y el historial del lote |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra la ficha completa del lote en `/caficultor/lotes/{id}` |
| 2 | Se muestran: código, variedad, peso total, peso disponible, precio, fechas de proceso, certificaciones, puntaje, estado |
| 3 | Solo el caficultor propietario puede ver esta vista |
| 4 | La vista incluye accesos directos a editar, ver QR y eliminar el lote |

---

### CT-20 — Listado de lotes propios del caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-20 |
| **Nombre** | Listado de lotes propios del caficultor |
| **Como** | Caficultor |
| **Quiero** | Ver un listado de todos mis lotes registrados en la plataforma |
| **Para** | Tener una vista general del inventario de mis cafés |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra la lista paginada en `/caficultor/lotes` |
| 2 | Cada fila muestra: código, variedad, peso disponible, precio, estado |
| 3 | Solo se muestran los lotes del caficultor autenticado |
| 4 | Los lotes eliminados (soft delete) no aparecen en la lista |

---

### CT-21 — Eliminación de un lote de café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-21 |
| **Nombre** | Eliminación de un lote de café |
| **Como** | Caficultor |
| **Quiero** | Eliminar un lote de café que ya no deseo publicar |
| **Para** | Mantener limpio mi inventario de lotes activos |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El caficultor puede eliminar un lote desde la lista o desde el detalle |
| 2 | La eliminación es lógica (soft delete), el registro persiste en la base de datos |
| 3 | El lote eliminado deja de aparecer en el marketplace |
| 4 | El sistema solicita confirmación antes de ejecutar la eliminación |
| 5 | Solo el propietario del lote puede eliminarlo |

---

### CT-22 — Cambio de estado de un lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-4 CT-22 |
| **Nombre** | Cambio de estado de un lote |
| **Como** | Caficultor |
| **Quiero** | Cambiar el estado de un lote entre disponible, reservado, en_proceso y vendido |
| **Para** | Reflejar con precisión la disponibilidad real de mi café en el marketplace |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El estado puede cambiarse desde el formulario de edición |
| 2 | Los estados válidos son: `disponible`, `reservado`, `en_proceso`, `vendido` |
| 3 | Solo los lotes en estado `disponible` aparecen en el marketplace para compra |
| 4 | El cambio de estado se refleja inmediatamente |

---

---

# Sprint 5 — Imágenes y Documentación del Lote

## Épica Ep-5: Imágenes y Documentación del Lote

---

### CT-23 — Carga de imagen de cosecha del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-5 CT-23 |
| **Nombre** | Carga de imagen de cosecha del lote |
| **Como** | Caficultor |
| **Quiero** | Subir una fotografía de la etapa de cosecha de mi café |
| **Para** | Brindar evidencia visual de la calidad del grano desde su recolección |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El formulario de creación/edición permite adjuntar imágenes de tipo `cosecha` |
| 2 | El archivo debe ser JPEG o PNG y no superar 5 MB |
| 3 | La imagen se almacena y se asocia al lote con el tipo `cosecha` |
| 4 | La imagen se muestra en la ficha del lote y en la vista pública de trazabilidad |
| 5 | Si el archivo no cumple los requisitos, se muestra un mensaje de error |

---

### CT-24 — Carga de imagen de despulpado del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-5 CT-24 |
| **Nombre** | Carga de imagen de despulpado del lote |
| **Como** | Caficultor |
| **Quiero** | Subir una fotografía de la etapa de despulpado de mi café |
| **Para** | Documentar visualmente el proceso de beneficio húmedo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Se permite adjuntar imagen de tipo `despulpado` al lote |
| 2 | El archivo debe ser JPEG o PNG y no superar 5 MB |
| 3 | La imagen se almacena correctamente asociada al lote |
| 4 | La imagen se muestra en la sección correspondiente de trazabilidad |

---

### CT-25 — Carga de imagen de fermentación del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-5 CT-25 |
| **Nombre** | Carga de imagen de fermentación del lote |
| **Como** | Caficultor |
| **Quiero** | Subir una fotografía de la etapa de fermentación de mi café |
| **Para** | Mostrar a los compradores el proceso de fermentación y su control |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Se permite adjuntar imagen de tipo `fermentacion` al lote |
| 2 | El archivo debe ser JPEG o PNG y no superar 5 MB |
| 3 | La imagen queda asociada al tipo correcto en `imagenes_lote` |
| 4 | La imagen aparece en la vista de trazabilidad pública |

---

### CT-26 — Carga de imagen de lavado del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-5 CT-26 |
| **Nombre** | Carga de imagen de lavado del lote |
| **Como** | Caficultor |
| **Quiero** | Subir una fotografía de la etapa de lavado de mi café |
| **Para** | Completar la documentación visual del proceso de beneficio |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Se permite adjuntar imagen de tipo `lavado` |
| 2 | El archivo debe ser JPEG o PNG, máximo 5 MB |
| 3 | La imagen se almacena y muestra en trazabilidad |

---

### CT-27 — Carga de imagen de secado del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-5 CT-27 |
| **Nombre** | Carga de imagen de secado del lote |
| **Como** | Caficultor |
| **Quiero** | Subir una fotografía de la etapa de secado de mi café |
| **Para** | Completar el registro fotográfico completo del proceso productivo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Se permite adjuntar imagen de tipo `secado` |
| 2 | El archivo debe ser JPEG o PNG, máximo 5 MB |
| 3 | La imagen se almacena y muestra en trazabilidad |

---

### CT-28 — Carga de imagen de cultivo del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-5 CT-28 |
| **Nombre** | Carga de imagen de cultivo o finca del lote |
| **Como** | Caficultor |
| **Quiero** | Subir una fotografía de mi finca o cultivo donde se produjo el café |
| **Para** | Mostrar el origen geográfico y las condiciones del cultivo a los compradores |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Se permite adjuntar imagen de tipo `cultivo` |
| 2 | El archivo debe ser JPEG o PNG, máximo 5 MB |
| 3 | La imagen se almacena y muestra en la ficha pública del lote |

---

---

# Sprint 6 — Trazabilidad y Blockchain

## Épica Ep-6: Trazabilidad y Blockchain

---

### CT-29 — Consulta pública de trazabilidad por código de lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-6 CT-29 |
| **Nombre** | Consulta pública de trazabilidad por código de lote |
| **Como** | Cualquier persona (con o sin cuenta) |
| **Quiero** | Acceder a la información completa de un lote de café usando su código |
| **Para** | Conocer el origen, el proceso y la historia del café que estoy consumiendo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | La ruta `/trazabilidad/{codigo_lote}` es pública y no requiere autenticación |
| 2 | La vista muestra: datos del caficultor, finca, variedad, fechas de proceso, certificaciones, puntaje de calidad |
| 3 | Se muestran todas las imágenes del proceso cargadas por el caficultor |
| 4 | Si el código no existe, se muestra un mensaje de error apropiado |
| 5 | La vista incluye el hash blockchain del lote como evidencia de inmutabilidad |

---

### CT-30 — Visualización del hash blockchain del lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-6 CT-30 |
| **Nombre** | Visualización del hash blockchain del lote |
| **Como** | Consumidor o comprador |
| **Quiero** | Ver el hash blockchain y la fecha de registro del lote en la cadena de bloques |
| **Para** | Verificar que la información del lote es auténtica e inmutable |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | La vista de trazabilidad muestra el `hash_blockchain` del lote |
| 2 | Se muestra la fecha y hora del registro en blockchain (`fecha_registro_blockchain`) |
| 3 | El hash se presenta de forma visible con un indicador de "verificado" |
| 4 | Si el lote aún no tiene hash registrado, se indica que está en proceso |

---

### CT-31 — Registro automático en blockchain al crear lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-6 CT-31 |
| **Nombre** | Registro automático en blockchain al crear lote |
| **Como** | Sistema |
| **Quiero** | Generar un hash blockchain automáticamente cuando se crea un lote |
| **Para** | Garantizar la trazabilidad inmutable desde el momento de registro |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Al guardar un nuevo lote, el sistema genera un `hash_blockchain` |
| 2 | La `fecha_registro_blockchain` se registra en el momento de creación |
| 3 | El hash es único para cada lote |
| 4 | El hash se calcula a partir de los datos del lote |

---

---

# Sprint 7 — Código QR y Etiquetado

## Épica Ep-7: Código QR y Etiquetado

---

### CT-32 — Visualización del código QR de un lote

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-7 CT-32 |
| **Nombre** | Visualización del código QR de un lote |
| **Como** | Caficultor |
| **Quiero** | Ver el código QR generado para mi lote de café |
| **Para** | Verificar que el QR apunta correctamente a la página de trazabilidad pública |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El caficultor puede acceder a la vista QR en `/caficultor/lotes/{id}/qr` |
| 2 | El QR se muestra como imagen SVG en pantalla |
| 3 | Al escanear el QR, se abre la URL de trazabilidad pública del lote |
| 4 | Solo el propietario del lote puede ver su QR |

---

### CT-33 — Descarga del código QR en formato SVG

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-7 CT-33 |
| **Nombre** | Descarga del código QR en formato SVG |
| **Como** | Caficultor |
| **Quiero** | Descargar el código QR de mi lote como archivo SVG |
| **Para** | Usarlo en materiales de marketing, empaque y documentación del café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Existe un botón de descarga en la vista QR |
| 2 | Al hacer clic, el navegador descarga el archivo SVG del código QR |
| 3 | El archivo descargado contiene el QR válido que apunta a la trazabilidad |
| 4 | El nombre del archivo incluye el código del lote |

---

### CT-34 — Descarga de etiqueta PDF con código QR

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-7 CT-34 |
| **Nombre** | Descarga de etiqueta PDF con código QR |
| **Como** | Caficultor |
| **Quiero** | Descargar una etiqueta en formato PDF que incluye el código QR y datos del lote |
| **Para** | Imprimirla y pegarla en los sacos o empaques de mi café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El caficultor puede descargar la etiqueta desde `/caficultor/lotes/{id}/qr/etiqueta` |
| 2 | El PDF incluye: código QR, código del lote, variedad, peso, nombre del caficultor y finca |
| 3 | El PDF se descarga automáticamente al hacer clic en el botón correspondiente |
| 4 | La etiqueta tiene un formato visual adecuado para impresión |

---

---

# Sprint 8 — Marketplace y Catálogo

## Épica Ep-8: Marketplace y Catálogo

---

### CT-35 — Listado de lotes disponibles en marketplace

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-35 |
| **Nombre** | Listado de lotes disponibles en marketplace |
| **Como** | Comprador autenticado |
| **Quiero** | Ver todos los lotes de café disponibles para compra |
| **Para** | Explorar la oferta de cafés y encontrar el que me interesa |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace en `/comprador/marketplace` muestra todos los lotes con estado `disponible` |
| 2 | Cada tarjeta de lote muestra: código, variedad, precio por kg, peso disponible, departamento, puntaje |
| 3 | Solo los lotes con `peso_disponible > 0` aparecen en el listado |
| 4 | La lista se pagina si hay muchos lotes |

---

### CT-36 — Búsqueda de lotes por texto en marketplace

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-36 |
| **Nombre** | Búsqueda de lotes por texto en marketplace |
| **Como** | Comprador |
| **Quiero** | Buscar lotes usando palabras clave |
| **Para** | Encontrar rápidamente cafés por variedad, región o caficultor |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Existe un campo de búsqueda en el marketplace |
| 2 | La búsqueda filtra por: código de lote, variedad, descripción, nombre del caficultor, municipio, departamento |
| 3 | La búsqueda es insensible a mayúsculas y minúsculas |
| 4 | Si no hay resultados, se muestra un mensaje informativo |

---

### CT-37 — Filtrado de lotes por rango de precio

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-37 |
| **Nombre** | Filtrado de lotes por rango de precio |
| **Como** | Comprador |
| **Quiero** | Filtrar los lotes disponibles según un rango de precio por kilogramo |
| **Para** | Encontrar cafés que se ajusten a mi presupuesto |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace incluye campos para precio mínimo y máximo |
| 2 | Al aplicar el filtro, solo se muestran lotes dentro del rango especificado |
| 3 | Se puede usar uno solo de los límites (solo precio mínimo o solo precio máximo) |
| 4 | Los filtros pueden combinarse con otros filtros activos |

---

### CT-38 — Filtrado de lotes por altitud de cultivo

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-38 |
| **Nombre** | Filtrado de lotes por altitud de cultivo |
| **Como** | Comprador |
| **Quiero** | Filtrar lotes según la altitud en metros sobre el nivel del mar |
| **Para** | Encontrar cafés de altura que ofrezcan perfiles de sabor específicos |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace permite filtrar por rango de altitud (msnm) |
| 2 | Al aplicar el filtro, solo aparecen lotes cuya `altura_msnm` está dentro del rango |
| 3 | El filtro puede combinarse con otros filtros |

---

### CT-39 — Filtrado de lotes por certificación orgánica

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-39 |
| **Nombre** | Filtrado de lotes por certificación orgánica |
| **Como** | Comprador |
| **Quiero** | Filtrar solo los lotes que tienen certificación orgánica |
| **Para** | Adquirir exclusivamente café producido sin agroquímicos |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace incluye un checkbox para filtrar por `es_organico = true` |
| 2 | Al activar, solo se muestran lotes con certificación orgánica |
| 3 | El filtro se combina con los demás filtros activos |

---

### CT-40 — Filtrado de lotes por certificación de comercio justo

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-40 |
| **Nombre** | Filtrado de lotes por certificación de comercio justo |
| **Como** | Comprador |
| **Quiero** | Filtrar solo los lotes que tienen certificación de comercio justo |
| **Para** | Priorizar compras que apoyen directamente a los caficultores |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace incluye un checkbox para filtrar por `comercio_justo = true` |
| 2 | Al activar, solo se muestran lotes con esa certificación |
| 3 | El filtro se combina con los demás filtros activos |

---

### CT-41 — Filtrado de lotes por departamento de origen

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-41 |
| **Nombre** | Filtrado de lotes por departamento de origen |
| **Como** | Comprador |
| **Quiero** | Filtrar lotes según el departamento de Colombia donde se produjo el café |
| **Para** | Preferir cafés de una región geográfica específica |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace incluye un selector de departamento |
| 2 | Al seleccionar un departamento, solo aparecen lotes de caficultores de esa región |
| 3 | El filtro puede combinarse con otros filtros |

---

### CT-42 — Ordenamiento de lotes en marketplace

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-42 |
| **Nombre** | Ordenamiento de lotes en marketplace |
| **Como** | Comprador |
| **Quiero** | Ordenar los lotes del marketplace por diferentes criterios |
| **Para** | Visualizar primero los lotes que más me interesan |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El marketplace ofrece opciones de ordenamiento: más recientes, precio ascendente, precio descendente, mayor peso, mayor altitud |
| 2 | Al seleccionar un criterio, la lista se reordena |
| 3 | El ordenamiento se combina con los filtros activos |

---

### CT-43 — Visualización del detalle de un lote en marketplace

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-8 CT-43 |
| **Nombre** | Visualización del detalle de un lote en marketplace |
| **Como** | Comprador |
| **Quiero** | Ver todos los detalles de un lote antes de comprarlo |
| **Para** | Tomar una decisión de compra informada |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Al hacer clic en un lote, se abre `/comprador/lote/{id}` con toda la información |
| 2 | La vista muestra: variedad, peso disponible, precio, altitud, fechas, certificaciones, puntaje, imágenes |
| 3 | Se muestra información del caficultor (nombre, finca, municipio, departamento) |
| 4 | Incluye un botón para agregar al carrito con campo de cantidad |
| 5 | Si el lote no está disponible, el botón de compra está deshabilitado |

---

---

# Sprint 9 — Carrito de Compras

## Épica Ep-9: Carrito de Compras

---

### CT-44 — Agregar un lote al carrito de compras

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-9 CT-44 |
| **Nombre** | Agregar un lote al carrito de compras |
| **Como** | Comprador |
| **Quiero** | Agregar una cantidad específica de kilogramos de un lote a mi carrito |
| **Para** | Reservar temporalmente el café que deseo comprar |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Desde la vista del lote, el comprador puede indicar la cantidad en kg y agregar al carrito |
| 2 | La cantidad solicitada no puede superar el `peso_disponible` del lote |
| 3 | La cantidad debe ser mayor a 0 |
| 4 | Si el lote ya está en el carrito, se actualiza la cantidad en lugar de duplicar el ítem |
| 5 | El sistema confirma con un mensaje de éxito al agregar |

---

### CT-45 — Visualización del carrito de compras

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-9 CT-45 |
| **Nombre** | Visualización del carrito de compras |
| **Como** | Comprador |
| **Quiero** | Ver todos los lotes que he agregado a mi carrito |
| **Para** | Revisar mi selección antes de proceder al pago |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El carrito en `/comprador/carrito` muestra todos los ítems agregados |
| 2 | Cada ítem muestra: código del lote, variedad, cantidad en kg, precio por kg, subtotal |
| 3 | Se muestra el total general de todos los ítems |
| 4 | Si el carrito está vacío, se muestra un mensaje y un enlace al marketplace |

---

### CT-46 — Actualización de cantidad de un ítem en el carrito

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-9 CT-46 |
| **Nombre** | Actualización de cantidad de un ítem en el carrito |
| **Como** | Comprador |
| **Quiero** | Modificar la cantidad de kilogramos de un lote en mi carrito |
| **Para** | Ajustar mi pedido sin tener que eliminarlo y agregarlo de nuevo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El comprador puede editar la cantidad de kg de cada ítem en el carrito |
| 2 | La nueva cantidad no puede superar el `peso_disponible` del lote |
| 3 | La cantidad debe ser mayor a 0 |
| 4 | El subtotal y el total se actualizan automáticamente tras el cambio |

---

### CT-47 — Eliminación de un ítem del carrito

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-9 CT-47 |
| **Nombre** | Eliminación de un ítem del carrito |
| **Como** | Comprador |
| **Quiero** | Eliminar un lote específico de mi carrito de compras |
| **Para** | Quitar un producto que ya no deseo adquirir en este pedido |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Cada ítem del carrito tiene un botón de eliminar |
| 2 | Al eliminar, el ítem desaparece del carrito |
| 3 | El total se actualiza inmediatamente después de la eliminación |
| 4 | Si se elimina el último ítem, el carrito queda vacío con el mensaje correspondiente |

---

---

# Sprint 10 — Proceso de Compra y Pago

## Épica Ep-10: Proceso de Compra y Pago

---

### CT-48 — Visualización del resumen de checkout

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-10 CT-48 |
| **Nombre** | Visualización del resumen de checkout |
| **Como** | Comprador |
| **Quiero** | Ver un resumen de mi pedido antes de confirmar la compra |
| **Para** | Verificar los montos, comisiones y datos antes de pagar |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | La página de checkout en `/comprador/checkout` muestra todos los ítems del carrito |
| 2 | Se muestra el subtotal por ítem, el total general y la comisión de la plataforma (5%) |
| 3 | Si el carrito está vacío, se redirige al marketplace |
| 4 | Se muestran los métodos de pago disponibles |

---

### CT-49 — Selección del método de pago

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-10 CT-49 |
| **Nombre** | Selección del método de pago |
| **Como** | Comprador |
| **Quiero** | Elegir el método de pago con el que realizaré la transacción |
| **Para** | Pagar de la forma que más me convenga |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El checkout permite seleccionar entre: Nequi, Bancolombia, Davivienda, PSE, Efectivo |
| 2 | Debe seleccionarse un método antes de confirmar la compra |
| 3 | Si no se selecciona método, el sistema muestra un mensaje de error de validación |

---

### CT-50 — Carga del comprobante de pago

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-10 CT-50 |
| **Nombre** | Carga del comprobante de pago |
| **Como** | Comprador |
| **Quiero** | Adjuntar el comprobante de mi pago al confirmar la compra |
| **Para** | Que el caficultor y el administrador puedan verificar que realicé el pago |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El checkout incluye un campo para cargar el comprobante de pago |
| 2 | Se aceptan formatos: JPG, PNG, PDF |
| 3 | El archivo se almacena y se asocia a la transacción |
| 4 | Si el archivo no cumple el formato, se muestra un mensaje de error |

---

### CT-51 — Registro del número de referencia de pago

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-10 CT-51 |
| **Nombre** | Registro del número de referencia de pago |
| **Como** | Comprador |
| **Quiero** | Ingresar el número de referencia o de transacción de mi pago |
| **Para** | Facilitar la verificación del pago por parte del caficultor |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El checkout incluye un campo de texto para ingresar la referencia de pago |
| 2 | La referencia se almacena en la transacción como `referencia_pago` |
| 3 | El campo es opcional pero recomendado |

---

### CT-52 — Confirmación y procesamiento de la compra

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-10 CT-52 |
| **Nombre** | Confirmación y procesamiento de la compra |
| **Como** | Comprador |
| **Quiero** | Confirmar mi compra y que el sistema procese la transacción |
| **Para** | Formalizar el pedido y notificar al caficultor |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Al confirmar, se crean registros de transacción para cada ítem del carrito |
| 2 | El `peso_disponible` de cada lote se reduce según la cantidad comprada |
| 3 | Si un lote queda con `peso_disponible = 0`, su estado cambia a `vendido` |
| 4 | El carrito se vacía completamente tras la compra exitosa |
| 5 | La operación completa se ejecuta en una transacción de base de datos (rollback si falla algún paso) |
| 6 | El sistema genera un código único de transacción para cada ítem |
| 7 | El comprador es redirigido a su historial de compras tras el éxito |

---

### CT-53 — Cálculo automático de comisión de plataforma

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-10 CT-53 |
| **Nombre** | Cálculo automático de comisión de plataforma |
| **Como** | Sistema |
| **Quiero** | Calcular automáticamente la comisión del 5% sobre el total de cada transacción |
| **Para** | Determinar el monto que recibe el caficultor y el que retiene la plataforma |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Al confirmar la compra, el sistema calcula: `comision_plataforma = precio_total * 0.05` |
| 2 | El `total_caficultor = precio_total - comision_plataforma` |
| 3 | Ambos valores se almacenan en la tabla de transacciones |
| 4 | Los montos se muestran desglosados en el historial de compras y ventas |

---

---

# Sprint 11 — Historial de Transacciones y Panel Admin

## Épica Ep-11: Historial de Transacciones

---

### CT-54 — Visualización del historial de compras del comprador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-11 CT-54 |
| **Nombre** | Visualización del historial de compras del comprador |
| **Como** | Comprador |
| **Quiero** | Ver el listado de todas mis compras realizadas en la plataforma |
| **Para** | Hacer seguimiento de mis pedidos y verificar su estado |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El historial en `/comprador/mis-compras` muestra todas las transacciones del comprador |
| 2 | Cada fila muestra: código de transacción, lote, caficultor, cantidad, precio total, estado, fecha |
| 3 | Solo se muestran las transacciones del comprador autenticado |
| 4 | Si no hay compras, se muestra un mensaje invitando a explorar el marketplace |

---

### CT-55 — Visualización del historial de ventas del caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-11 CT-55 |
| **Nombre** | Visualización del historial de ventas del caficultor |
| **Como** | Caficultor |
| **Quiero** | Ver el listado de todas las ventas realizadas de mis lotes |
| **Para** | Hacer seguimiento de los pedidos y saber cuánto he recibido |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El historial en `/caficultor/mis-ventas` muestra todas las transacciones donde el caficultor es vendedor |
| 2 | Cada fila muestra: código de transacción, lote, comprador, cantidad, precio total, comisión, monto neto, estado |
| 3 | Solo se muestran las ventas del caficultor autenticado |
| 4 | Si no hay ventas, se muestra un mensaje de estado vacío |

---

### CT-56 — Actualización del estado de una venta por el caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-11 CT-56 |
| **Nombre** | Actualización del estado de una venta por el caficultor |
| **Como** | Caficultor |
| **Quiero** | Actualizar el estado de una transacción de venta |
| **Para** | Informar al comprador sobre el progreso del despacho de su pedido |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El caficultor puede cambiar el estado de una venta desde su historial |
| 2 | Los estados disponibles son: `pendiente`, `confirmada`, `en_proceso`, `completada`, `cancelada` |
| 3 | El cambio se refleja inmediatamente en el historial del comprador |
| 4 | El sistema registra la fecha de confirmación o completado según el estado |

---

## Épica Ep-12: Panel de Administración

---

### CT-57 — Dashboard de estadísticas del administrador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-57 |
| **Nombre** | Dashboard de estadísticas del administrador |
| **Como** | Administrador |
| **Quiero** | Ver un resumen con las métricas clave de la plataforma |
| **Para** | Tener visibilidad del estado general del negocio |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El dashboard en `/admin/dashboard` muestra estadísticas de usuarios (total, pendientes, por rol) |
| 2 | Muestra estadísticas de lotes (total, disponibles, kg registrados, kg disponibles) |
| 3 | Muestra estadísticas de transacciones (total, ingresos, comisiones, pendientes) |
| 4 | Muestra la cola de usuarios pendientes de aprobación con acciones rápidas |
| 5 | Muestra los lotes más recientes registrados |

---

### CT-58 — Listado de todos los lotes por el administrador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-58 |
| **Nombre** | Listado de todos los lotes por el administrador |
| **Como** | Administrador |
| **Quiero** | Ver el listado completo de todos los lotes registrados en la plataforma |
| **Para** | Supervisar el inventario y detectar irregularidades |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El admin ve todos los lotes en `/admin/lotes` con paginación |
| 2 | Cada fila muestra: código, variedad, caficultor, peso, precio, estado, fecha |
| 3 | Se incluye la opción de eliminar permanentemente un lote |

---

### CT-59 — Eliminación permanente de un lote por el administrador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-59 |
| **Nombre** | Eliminación permanente de un lote por el administrador |
| **Como** | Administrador |
| **Quiero** | Eliminar permanentemente un lote de la plataforma |
| **Para** | Remover contenido inapropiado o fraudulento de forma definitiva |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El administrador puede eliminar cualquier lote desde `/admin/lotes` |
| 2 | La eliminación es permanente (hard delete) incluyendo imágenes asociadas |
| 3 | El sistema solicita confirmación antes de ejecutar |
| 4 | El lote desaparece del marketplace y de la trazabilidad pública |

---

### CT-60 — Listado de todas las transacciones por el administrador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-60 |
| **Nombre** | Listado de todas las transacciones por el administrador |
| **Como** | Administrador |
| **Quiero** | Ver el listado completo de todas las transacciones de la plataforma |
| **Para** | Monitorear el flujo de dinero y detectar operaciones sospechosas |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El admin ve todas las transacciones en `/admin/transacciones` |
| 2 | Cada fila muestra: código, comprador, caficultor, lote, monto, comisión, estado, fecha |
| 3 | Se muestran estadísticas resumen en la parte superior (total, ingresos, comisiones, pendientes) |

---

### CT-61 — Actualización del estado de una transacción por el administrador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-61 |
| **Nombre** | Actualización del estado de una transacción por el administrador |
| **Como** | Administrador |
| **Quiero** | Cambiar el estado de cualquier transacción en la plataforma |
| **Para** | Resolver disputas, confirmar pagos o cancelar operaciones problemáticas |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El admin puede actualizar el estado de una transacción desde el listado |
| 2 | Los estados disponibles son: `pendiente`, `confirmada`, `en_proceso`, `completada`, `cancelada` |
| 3 | El cambio se refleja inmediatamente en los paneles del comprador y caficultor |

---

### CT-62 — Dashboard de métricas del caficultor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-62 |
| **Nombre** | Dashboard de métricas del caficultor |
| **Como** | Caficultor |
| **Quiero** | Ver un resumen con mis métricas de producción y ventas |
| **Para** | Monitorear mi desempeño como productor en la plataforma |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El dashboard muestra: total de lotes, kg disponibles, kg vendidos |
| 2 | Muestra: total de ventas (número de transacciones) e ingreso neto después de comisión |
| 3 | Muestra la cola de ventas pendientes con acciones rápidas |
| 4 | Muestra las ventas recientes |

---

### CT-63 — Dashboard de métricas del comprador

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-12 CT-63 |
| **Nombre** | Dashboard de métricas del comprador |
| **Como** | Comprador |
| **Quiero** | Ver un resumen de mis actividades de compra en la plataforma |
| **Para** | Tener claridad sobre cuánto he comprado y gastado |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El dashboard muestra: total de compras realizadas, kg adquiridos, monto total gastado |
| 2 | Muestra el número de ítems en el carrito actual |
| 3 | Muestra lotes destacados disponibles para compra |

---

---

# Sprint 12 — Asistente de Inteligencia Artificial

## Épica Ep-13: Asistente de IA

---

### CT-64 — Inicio de conversación con el asistente de IA

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-64 |
| **Nombre** | Inicio de conversación con el asistente de IA |
| **Como** | Usuario autenticado (caficultor o comprador) |
| **Quiero** | Abrir el chat del asistente de inteligencia artificial |
| **Para** | Obtener ayuda y orientación sobre el uso de la plataforma y el café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente está accesible desde el panel del caficultor y del comprador |
| 2 | Al abrir el chat, el asistente saluda con un mensaje de bienvenida contextualizado al rol |
| 3 | El chat solo está disponible para usuarios autenticados |
| 4 | La interfaz muestra un historial de la conversación actual |

---

### CT-65 — Consulta al asistente sobre precios de mercado del café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-65 |
| **Nombre** | Consulta al asistente sobre precios de mercado del café |
| **Como** | Caficultor |
| **Quiero** | Preguntarle al asistente sobre los precios actuales del café |
| **Para** | Tomar decisiones informadas sobre el precio de mis lotes |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente responde preguntas sobre precios de mercado del café |
| 2 | Las respuestas están contextualizadas para el rol caficultor |
| 3 | El sistema envía la consulta al modelo LLM (Groq LLaMA 3.1) y retorna la respuesta |
| 4 | La respuesta se muestra en el chat con formato legible |

---

### CT-66 — Consulta al asistente sobre variedades de café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-66 |
| **Nombre** | Consulta al asistente sobre variedades de café |
| **Como** | Comprador |
| **Quiero** | Preguntarle al asistente sobre las diferentes variedades de café colombiano |
| **Para** | Informarme antes de realizar una compra |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente responde preguntas sobre características de variedades de café |
| 2 | Las respuestas están contextualizadas para el rol comprador |
| 3 | El asistente puede comparar variedades cuando se le pregunta |

---

### CT-67 — Consulta al asistente sobre certificaciones de café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-67 |
| **Nombre** | Consulta al asistente sobre certificaciones de café |
| **Como** | Usuario autenticado |
| **Quiero** | Preguntar al asistente qué significa una certificación orgánica o de comercio justo |
| **Para** | Entender el valor de las certificaciones al comprar o vender café |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente responde preguntas sobre certificaciones (orgánico, comercio justo) |
| 2 | La respuesta es clara, precisa y adaptada al contexto del usuario |

---

### CT-68 — Consulta al asistente sobre el proceso de beneficio del café

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-68 |
| **Nombre** | Consulta al asistente sobre el proceso de beneficio |
| **Como** | Usuario autenticado |
| **Quiero** | Preguntarle al asistente sobre las etapas del beneficio húmedo del café |
| **Para** | Mejorar mi comprensión del proceso productivo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente responde preguntas sobre despulpado, fermentación, lavado y secado |
| 2 | Las respuestas incluyen buenas prácticas de cada etapa |
| 3 | La respuesta es contextual según si el usuario es caficultor o comprador |

---

### CT-69 — Consulta al asistente sobre el uso de la plataforma

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-69 |
| **Nombre** | Consulta al asistente sobre el uso de la plataforma |
| **Como** | Usuario autenticado |
| **Quiero** | Preguntarle al asistente cómo usar funciones de CaféTrace |
| **Para** | Resolver dudas sin necesidad de buscar documentación externa |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente puede guiar sobre: cómo crear un lote, cómo realizar una compra, cómo ver la trazabilidad |
| 2 | Las respuestas son específicas según el rol del usuario |
| 3 | Si la pregunta no es relevante para la plataforma, el asistente lo indica amablemente |

---

### CT-70 — Consulta al asistente sobre calidad y puntaje SCA

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-70 |
| **Nombre** | Consulta al asistente sobre calidad y puntaje SCA |
| **Como** | Usuario autenticado |
| **Quiero** | Preguntarle al asistente qué significa el puntaje de calidad SCA de un café |
| **Para** | Entender cómo se evalúa la calidad del café de especialidad |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El asistente explica la escala SCA de calidad del café |
| 2 | El asistente puede interpretar puntajes específicos (por ejemplo qué significa un café de 85 puntos) |
| 3 | La respuesta es comprensible tanto para caficultores como para compradores |

---

### CT-71 — Envío de mensaje al asistente y recepción de respuesta

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-13 CT-71 |
| **Nombre** | Envío de mensaje al asistente y recepción de respuesta |
| **Como** | Usuario autenticado |
| **Quiero** | Escribir un mensaje en el chat y recibir una respuesta del asistente |
| **Para** | Interactuar de forma fluida con el sistema de IA |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El usuario puede escribir texto en el campo de chat y enviarlo |
| 2 | El sistema envía la consulta al endpoint `/asistente/chat` vía POST |
| 3 | La respuesta del LLM se muestra en el historial de conversación |
| 4 | Mientras se procesa la respuesta, se muestra un indicador de carga |
| 5 | Si el servicio LLM no está disponible, se muestra un mensaje de error amigable |

---

---

# Sprint 13 — Accesibilidad y Experiencia Pública

## Épica Ep-14: Accesibilidad

---

### CT-72 — Ajuste del tamaño de texto de la interfaz

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-14 CT-72 |
| **Nombre** | Ajuste del tamaño de texto de la interfaz |
| **Como** | Usuario con dificultades visuales |
| **Quiero** | Aumentar o disminuir el tamaño del texto en toda la plataforma |
| **Para** | Leer el contenido con mayor comodidad sin usar el zoom del navegador |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | Existe un panel de accesibilidad accesible desde todas las páginas |
| 2 | El panel permite ajustar el tamaño de texto entre 80% y 150% |
| 3 | El cambio se aplica inmediatamente a toda la página |
| 4 | La preferencia persiste durante la sesión de navegación |

---

### CT-73 — Activación del modo oscuro

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-14 CT-73 |
| **Nombre** | Activación del modo oscuro |
| **Como** | Usuario sensible a la luz o que trabaja en ambientes oscuros |
| **Quiero** | Cambiar la interfaz a un tema de colores oscuros |
| **Para** | Reducir la fatiga visual al usar la plataforma |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El panel de accesibilidad incluye un toggle de modo oscuro |
| 2 | Al activar, todos los fondos y textos cambian a la paleta oscura |
| 3 | El modo se puede desactivar volviendo al tema claro |
| 4 | La preferencia persiste durante la sesión |

---

### CT-74 — Activación del modo de alto contraste

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-14 CT-74 |
| **Nombre** | Activación del modo de alto contraste |
| **Como** | Usuario con baja visión |
| **Quiero** | Activar un modo de alto contraste en la interfaz |
| **Para** | Distinguir mejor los elementos visuales de la plataforma |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El panel de accesibilidad incluye un toggle de alto contraste |
| 2 | Al activar, los colores de la interfaz pasan a blanco/negro de alto contraste |
| 3 | El modo es compatible con el modo oscuro |
| 4 | La preferencia persiste durante la sesión |

---

### CT-75 — Activación de fuente amigable para dislexia

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-14 CT-75 |
| **Nombre** | Activación de fuente amigable para dislexia |
| **Como** | Usuario con dislexia |
| **Quiero** | Cambiar la fuente de la plataforma a OpenDyslexic |
| **Para** | Leer el contenido con mayor facilidad y menos esfuerzo |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El panel de accesibilidad incluye un toggle para la fuente OpenDyslexic |
| 2 | Al activar, todo el texto de la plataforma cambia a la fuente OpenDyslexic |
| 3 | La fuente se puede desactivar volviendo a la fuente predeterminada |
| 4 | La preferencia persiste durante la sesión |

---

### CT-76 — Activación de lectura en voz alta

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-14 CT-76 |
| **Nombre** | Activación de lectura en voz alta (text-to-speech) |
| **Como** | Usuario con discapacidad visual o que prefiere contenido auditivo |
| **Quiero** | Escuchar el contenido de la página leído en voz alta |
| **Para** | Acceder a la información sin necesidad de leer el texto visual |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El panel de accesibilidad incluye un botón para activar text-to-speech |
| 2 | Al activar, el sistema lee el contenido principal de la página en voz alta |
| 3 | El usuario puede detener la lectura desde el mismo panel |
| 4 | La función usa la API de síntesis de voz del navegador |

---

## Épica Ep-15: Errores y Experiencia Pública

---

### CT-77 — Página de bienvenida pública

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-15 CT-77 |
| **Nombre** | Página de bienvenida pública |
| **Como** | Visitante que llega por primera vez a CaféTrace |
| **Quiero** | Ver una página de inicio que explique qué es la plataforma |
| **Para** | Entender la propuesta de valor antes de registrarme |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | La ruta `/` muestra la página de bienvenida sin necesidad de autenticación |
| 2 | La página explica los tres roles: caficultor, comprador y administrador con sus beneficios |
| 3 | Incluye llamados a la acción para iniciar sesión o registrarse en cada rol |
| 4 | La página incluye una franja de confianza con elementos diferenciadores de la plataforma |
| 5 | El panel de accesibilidad está disponible en la página de bienvenida |

---

### CT-78 — Página de error 403 acceso no autorizado

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-15 CT-78 |
| **Nombre** | Página de error 403 acceso no autorizado |
| **Como** | Usuario que intenta acceder a un recurso sin permiso |
| **Quiero** | Ver una página de error clara que explique que no tengo acceso |
| **Para** | Entender qué ocurrió y cómo puedo navegar correctamente |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra la vista `errors/403.blade.php` cuando se deniega el acceso |
| 2 | La página muestra un mensaje claro de acceso denegado |
| 3 | La página incluye un enlace para volver al inicio o al dashboard correspondiente |

---

### CT-79 — Página de error 404 recurso no encontrado

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-15 CT-79 |
| **Nombre** | Página de error 404 recurso no encontrado |
| **Como** | Usuario que accede a una URL inexistente |
| **Quiero** | Ver una página de error amigable que me indique que el recurso no existe |
| **Para** | No quedarme en blanco y poder regresar a la plataforma |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra la vista `errors/404.blade.php` para rutas no encontradas |
| 2 | La página muestra un mensaje claro de "página no encontrada" |
| 3 | La página incluye un enlace para volver al inicio |

---

### CT-80 — Página de error 500 error interno del servidor

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-15 CT-80 |
| **Nombre** | Página de error 500 error interno del servidor |
| **Como** | Usuario que experimenta un error inesperado |
| **Quiero** | Ver una página de error informativa cuando algo falla en el servidor |
| **Para** | Saber que el problema es del sistema y no de mis acciones |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El sistema muestra la vista `errors/500.blade.php` ante errores de servidor |
| 2 | La página muestra un mensaje claro indicando que el error es temporal |
| 3 | La página incluye un enlace para volver al inicio |

---

### CT-81 — Protección de rutas por middleware de rol

| Campo | Detalle |
|-------|---------|
| **Código** | Ep-15 CT-81 |
| **Nombre** | Protección de rutas por middleware de rol |
| **Como** | Sistema |
| **Quiero** | Verificar automáticamente el rol del usuario antes de cada petición a una ruta protegida |
| **Para** | Garantizar que ningún usuario acceda a recursos de otro rol |

**Criterios de Aceptación:**

| # | Criterio |
|---|---------|
| 1 | El middleware `VerificarRol` se ejecuta en todas las rutas protegidas |
| 2 | Si el usuario no está autenticado, se redirige al login correspondiente |
| 3 | Si el usuario tiene un rol diferente al requerido, se redirige a su propio dashboard |
| 4 | Si el usuario está inactivo o pendiente, se deniega el acceso con mensaje informativo |
| 5 | Los administradores no están sujetos a la restricción de estado activo |

---

---

## Resumen General

| Épica | Nombre | Historias | Sprint |
|-------|--------|-----------|--------|
| Ep-1 | Autenticación y Acceso | CT-01 a CT-07 | 1 y 2 |
| Ep-2 | Gestión de Perfil de Usuario | CT-08 a CT-09 | 2 |
| Ep-3 | Administración de Usuarios | CT-10 a CT-13 | 3 |
| Ep-4 | Gestión de Lotes de Café | CT-14 a CT-22 | 4 |
| Ep-5 | Imágenes y Documentación del Lote | CT-23 a CT-28 | 5 |
| Ep-6 | Trazabilidad y Blockchain | CT-29 a CT-31 | 6 |
| Ep-7 | Código QR y Etiquetado | CT-32 a CT-34 | 7 |
| Ep-8 | Marketplace y Catálogo | CT-35 a CT-43 | 8 |
| Ep-9 | Carrito de Compras | CT-44 a CT-47 | 9 |
| Ep-10 | Proceso de Compra y Pago | CT-48 a CT-53 | 10 |
| Ep-11 | Historial de Transacciones | CT-54 a CT-56 | 11 |
| Ep-12 | Panel de Administración | CT-57 a CT-63 | 11 |
| Ep-13 | Asistente de IA | CT-64 a CT-71 | 12 |
| Ep-14 | Accesibilidad | CT-72 a CT-76 | 13 |
| Ep-15 | Errores y Experiencia Pública | CT-77 a CT-81 | 13 |
| **TOTAL** | — | **81 historias de usuario** | **13 sprints** |
