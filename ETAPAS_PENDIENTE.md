# Seguimiento de Etapas — Estado actual y pendientes

## Lo que se implementó

### 1. Sistema de 7 etapas para aspirantes

| # | Etapa | Cómo se llega |
|---|-------|--------------|
| 1 | Solicitar información | Registro de llamada creado |
| 2 | Cita de primera vez | Cita tipo `valoracion_primera_vez` agendada |
| 3 | Valoración médica | Cita tipo `valoracion_psicologica` agendada |
| 4 | Estudio socioeconómico | Aprobado por área médica (aviso) |
| 5 | Laboratoriales | Manual (botón confirmar en show) |
| 6 | Cita de ingreso | Cita tipo `cita_ingreso` agendada |
| 7 | Firma de documentos | Manual (botón confirmar en show) |

- `redireccionado = true` es un estado terminal (no es etapa numerada)

---

### 2. Migraciones creadas

**`2026_04_30_000001_add_seguimiento_aspirante.php`**
- Columnas añadidas a `aspirante`: `redireccionado` (bool), `etapa_actualizado_en` (timestamp), `etapa_actualizado_por` (char 36)
- Tabla `etapa_bitacora`: auditoría de todos los cambios de etapa

**`2026_04_30_000002_fix_etapa_bitacora_uuid_columns.php`**
- Hotfix: `etapa_actualizado_por` y `etapa_bitacora.id_user` a `CHAR(36)` (Auth::id() retorna UUID)

**`2026_04_30_000003_create_avisos_table.php`**
- Tabla `avisos`: `id_aviso`, `id_aspirante`, `id_llamada`, `tipo`, `status` (pendiente/aprobado/rechazado), `notas`, `id_user_creado`, `id_user_resuelto`, `resuelto_en`

---

### 3. Archivos modificados

**`app/Http/Controllers/Modulos/ADS/AdmisionController.php`**
- `index()` — incluye `redireccionado`, `etapa_actualizado_en` en SELECT; filtro por etapa/redireccionado
- `show()` — carga `etapa_bitacora` + `citasAspirante` y los pasa a la vista
- `createSocioeconomico()` / `storeSocioeconomico()` — bloqueado si `etapa < 4` o redireccionado
- `updateEtapa()` — max etapa 7, registra en `etapa_bitacora`
- `avanzarEtapa()` — avanza etapa+1, registra bitácora, **crea aviso médico si nueva etapa === 3**
- `redireccionarAspirante()` — marca `redireccionado = true`, registra bitácora
- `buscarPorNombre()` — búsqueda AJAX devuelve `id_aspirante`, `etapa`, `folio`, `redireccionado`
- `estadisticas()` — datos para dashboard de jefe: por etapa, redireccionados, estancados >30 días, admitidos por mes
- `crearAvisoMedico()` — helper público; crea aviso solo si no hay uno pendiente ya

**`app/Http/Controllers/Modulos/ADS/CitasController.php`**
- `TIPO_ETAPA` — mapeo tipo→etapa: `valoracion_primera_vez`→2, `valoracion_psicologica`→3, `estudio_socioeconomico`→4, `cita_ingreso`→6
- `store()` — acepta `id_aspirante` UUID; valida que el tipo no sea de etapa ya alcanzada (`<=`); auto-avanza etapa al agendar; **crea aviso médico si etapa destino === 3**

**`app/Http/Controllers/Modulos/MED/AvisosMedicosController.php`** _(nuevo)_
- `index()` — tabla paginada, pendientes primero
- `resolver()` — aprueba (avanza a etapa 4, registra bitácora) o rechaza (queda en etapa 3, guarda notas)

**`routes/modulos/ads.php`**
- `GET  ADS/Admisiones/estadisticas` → `estadisticas`
- `POST ADS/Admisiones/{idLlamada}/avanzar-etapa` → `avanzarEtapa`
- `PATCH ADS/Admisiones/{idLlamada}/redireccionar` → `redireccionarAspirante`

**`routes/modulos/med.php`**
- `GET  MED/AvisosMedicos` → `AvisosMedicos.index`
- `POST MED/AvisosMedicos/{idAviso}/resolver` → `AvisosMedicos.resolver`

**Vistas modificadas**
- `admisiones/index.blade.php` — badge de etapa estático (sin dropdown), botón estadísticas, socioec. disponible desde etapa 4
- `admisiones/show.blade.php` — pipeline visual de 7 etapas, botón avanzar/redireccionar, bitácora, citas relacionadas, socioec. desde etapa 4
- `citas/index.blade.php` — búsqueda AJAX de aspirante al agendar, filtro de tipos por etapa (solo etapas `>` a la actual)

**Vistas creadas**
- `admisiones/estadisticas.blade.php` — KPIs, distribución por etapa (barras), admitidos por mes, tabla de estancados
- `med/avisos/index.blade.php` — tabla de avisos con popovers de aprobar/rechazar

---

## Pendientes

### A. Etapas 5 y 6 sin trigger automático
- **Etapa 5 (Laboratoriales)** — actualmente solo avanza con el botón manual en `show`. Falta definir: ¿quién confirma que los laboratoriales están listos? ¿El médico, admisiones? Posiblemente un segundo aviso hacia el área médica similar al de valoración.
- **Etapa 6 (Cita de ingreso)** — avanza al agendar cita tipo `cita_ingreso`. Revisar si el médico también debe aprobar antes de agendar esta cita.

### B. Aviso de rechazo — reintento
- Cuando un aviso es rechazado, el aspirante queda en etapa 3. Para generar un nuevo aviso se debe:
  - Agendar otra cita de valoración médica (trigger ya existe en CitasController)
  - O agregar un botón "Volver a notificar" en `admisiones/show.blade.php`
- **Pendiente**: añadir ese botón en la vista show cuando `etapa === 3` y el último aviso está `rechazado`

### C. Indicador visual en admisiones/show
- En el pipeline de `show.blade.php`, cuando el aspirante está en etapa 3 (Valoración médica), mostrar el estado del aviso actual (pendiente / rechazado) directamente en el pipeline, para que admisiones sepa que está esperando respuesta médica.

### D. Acceso de roles al módulo de avisos
- Verificar en `config/roles.php` que los roles `doctor` y `jefe` del depto médico tengan acceso `read`/`full` al módulo `medical`.
- Considerar si el rol `recepcionista` o `trabajador_social` de admisiones debe ver los avisos en modo lectura.

### E. Etapa 7 (Firma de documentos) — cierre del proceso
- Definir qué pasa cuando se confirma etapa 7: ¿se convierte en paciente? ¿Se crea un registro en `pacientes`/`ocupacion`?
- Actualmente el botón "Confirmar y avanzar" simplemente incrementa la etapa pero no dispara ninguna acción posterior.

### F. Notificación en el dashboard MED
- Agregar un contador de avisos pendientes en el dashboard del módulo médico (`ModuleDashboardController@med`) para que el médico vea de inmediato si hay aspirantes esperando.
