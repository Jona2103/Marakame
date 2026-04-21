# Plan: Completar la sección "Agendar Citas" — Módulo ADS

## Contexto y estado actual

La vista `index.blade.php` de Citas ya está casi completa a nivel de UI:  
- Mini-calendario reactivo (Alpine.js) ✅  
- Timeline del día con chips de citas ✅  
- Panel de detalle lateral ✅  
- Modal "Nueva Cita" con form HTML ✅  
- KPIs en tarjetas ✅  

Sin embargo hay **4 problemas bloqueantes** y **2 mejoras necesarias** para que la sección funcione de punta a punta y aparezca en el panel.

---

## Problemas encontrados

### 🔴 Bloqueante 1 — Migración sin ejecutar
El archivo `2026_04_20_000001_add_campos_to_citas_table.php` agrega campos críticos (`tipo`, `hora_fin`, `id_profesional`, `sala`, `unidad`) a la tabla `citas`. Si no se corre, el controlador y la vista fallarán con errores de columna.

### 🔴 Bloqueante 2 — Citas no aparece en el Sidebar
`config/roles.php` → sección `sidebar_menu` > grupo `admisiones` solo tiene `Pacientes` y `Admisiones`. **Falta el ítem de Citas**. Sin él, los roles `director`, `social_worker` y `receptionist` no pueden navegar a la página (aunque la ruta exista).

### 🔴 Bloqueante 3 — Bug en el form del modal: campo `hora` vs `fecha_hora`
El input `<input type="time" name="hora">` en la vista envía el field como `hora`, pero el hidden field construye `fecha_hora` concatenando `selectedDate + nuevaCita.hora`. El modelo `store()` del controlador espera solo `fecha_hora`.  
➡️ Al enviar el form, `request->hora` llega vacío a `fecha_hora` porque el binding Alpine (`x-model="nuevaCita.hora"`) está correcto, pero el `name` del input de tiempo no debe ser `fecha_hora` — necesita solo ser `hora` y el hidden se ocupa de componer el datetime. Esto está bien en la vista, pero hay que verificar que el `name="hora"` del `<input type="time">` **no** choque con el `<input type="hidden" name="fecha_hora">` que pasa el campo correcto.

> **Diagnóstico preciso:** El form tiene `<input type="hidden" name="fecha_hora" :value="selectedDate + ' ' + (nuevaCita.hora || '08:00') + ':00'">`. El `<input type="time" name="hora">` es solo un control de UI; el binding Alpine lo conecta a `nuevaCita.hora`. Esto está bien conceptualmente, pero el controlador valida `'hora_fin' => 'nullable|date_format:H:i'` esperando el campo como `hora_fin`, mientras el form usa `name="hora_fin"`. **Esto sí coincide correctamente.** Riesgo real: verificar que Alpine actualiza el hidden antes del submit.

### 🔴 Bloqueante 4 — Botones de acción sin rutas (PATCH/DELETE)
Los botones en el panel de detalle (`Marcar asistida`, `Cancelar cita`, `Reprogramar`, `Reagendar`, `Contactar paciente`) no tienen `action` ni endpoint. Solo el modal de nueva cita tiene form real.

Actualmente en `routes/modulos/ads.php` **no existen rutas** para:  
- `PATCH ADS/Citas/{cita}/status` — cambiar estatus de una cita  
- (Opcional) `DELETE ADS/Citas/{cita}` — cancelar/eliminar

---

## Cambios propuestos

---

### 1. Base de datos

#### Ejecutar la migración pendiente

```bash
php artisan migrate
```

No requiere cambios de código.

---

### 2. `config/roles.php` — Agregar Citas al sidebar

#### [MODIFY] [roles.php](file:///c:/Marakame/Marakame/config/roles.php)

En la sección `sidebar_menu` > grupo `admisiones`, agregar un ítem nuevo para Citas:

```php
// ANTES (líneas 162–167):
[
    'key'   => 'admisiones',
    'items' => [
        ['label' => 'Pacientes',  'route' => 'ADS.Pacientes.index',  'icon' => 'icon-pacientes.png',  'prefix' => 'ADS.Pacientes'],
        ['label' => 'Admisiones', 'route' => 'ADS.Admisiones.index', 'icon' => 'icon-admisiones.png', 'prefix' => 'ADS.Admisiones'],
    ],
],

// DESPUÉS:
[
    'key'   => 'admisiones',
    'items' => [
        ['label' => 'Pacientes',  'route' => 'ADS.Pacientes.index',  'icon' => 'icon-pacientes.png',   'prefix' => 'ADS.Pacientes'],
        ['label' => 'Admisiones', 'route' => 'ADS.Admisiones.index', 'icon' => 'icon-admisiones.png',  'prefix' => 'ADS.Admisiones'],
        ['label' => 'Citas',      'route' => 'ADS.Citas.index',      'icon' => 'icon-citas.png',       'prefix' => 'ADS.Citas'],
    ],
],
```

> [!NOTE]
> Se necesita un ícono `icon-citas.png` en `public/images/sidebar/`. Si no existe, el `onerror` del sidebar lo oculta silenciosamente. Se puede reutilizar otro ícono existente o crear uno nuevo.

---

### 3. `routes/modulos/ads.php` — Agregar ruta PATCH para cambio de status

#### [MODIFY] [ads.php](file:///c:/Marakame/Marakame/routes/modulos/ads.php)

Agregar las rutas de actualización de estado dentro del grupo de admisiones:

```php
// Agregar dentro del grupo middleware('module:admissions,read'):
Route::patch('Citas/{cita}/status', [CitasController::class, 'updateStatus'])
     ->name('Citas.updateStatus');
```

---

### 4. `CitasController.php` — Agregar método `updateStatus`

#### [MODIFY] [CitasController.php](file:///c:/Marakame/Marakame/app/Http/Controllers/Modulos/ADS/CitasController.php)

Agregar el método que cambia el estado de una cita:

```php
public function updateStatus(Request $request, string $id)
{
    $validated = $request->validate([
        'status' => 'required|integer|in:1,2,3,4,5',
    ]);

    $cita = Cita::findOrFail($id);
    $cita->update(['status' => $validated['status']]);

    return redirect()->route('ADS.Citas.index')
        ->with('success', 'Estatus de cita actualizado.');
}
```

---

### 5. `index.blade.php` — Conectar botones de acción a rutas reales

#### [MODIFY] [index.blade.php](file:///c:/Marakame/Marakame/resources\views\modulos\ads\citas\index.blade.php)

Los botones del panel de detalle deben enviar forms PATCH al nuevo endpoint. Se generan dinámicamente con Alpine.js usando el `id` de la cita seleccionada.

Cambios en los 5 bloques de template x-if del status:

| Botón | Acción | Status destino |
|---|---|---|
| Marcar asistida | `PATCH Citas/{id}/status` | `status=2` (TERMINADA) |
| Cancelar cita | `PATCH Citas/{id}/status` | `status=3` (CANCELADA) |
| Reprogramar / Reagendar | `PATCH Citas/{id}/status` | `status=4` (REPROGRAMADA) |
| No asistió → Contactar | Sin endpoint aún | — |
| Confirmar (reprogramada) | `PATCH Citas/{id}/status` | `status=1` (AGENDADA) |

Se implementará usando formularios hidden en la vista con `@foreach` a los posibles IDs, pero dado que el ID es dinámico (Alpine), la solución más limpia es un **mini-form oculto** controlado por Alpine, o usar `fetch` con el CSRF token.

> [!IMPORTANT]
> Se usará un form oculto con `x-ref` + `@submit` controlado por Alpine para evitar recargas innecesarias. Se enviará el form con los campos `_method=PATCH` y `status`.

---

### 6. Icono de Citas en el sidebar (asset)

#### [NEW] `public/images/sidebar/icon-citas.png`

Se debe crear o copiar un ícono apropiado. Se puede duplicar `icon-admisiones.png` temporalmente o usar el generador de imágenes para crear uno.

> [!NOTE]
> Si el archivo no existe, el sidebar simplemente no muestra imagen (el `onerror` oculta el `<img>`). El ítem **sí aparecerá** en el menú con icono vacío.

---

## Orden de ejecución recomendado

1. `php artisan migrate` — habilitar los nuevos campos en BD
2. Modificar `config/roles.php` — Citas en sidebar
3. Modificar `routes/modulos/ads.php` — ruta PATCH status
4. Modificar `CitasController.php` — método `updateStatus`
5. Modificar `index.blade.php` — conectar botones de acción
6. (Opcional) Agregar ícono `icon-citas.png`

---

## Plan de verificación

### Pruebas automáticas
- Correr `php artisan migrate --pretend` para validar la migración  
- Correr `php artisan route:list --name=ADS.Citas` para confirmar las rutas

### Verificación manual
1. Iniciar sesión como `receptionist` o `social_worker` → verificar que "Citas" aparece en el sidebar
2. Navegar a `/ADS/Citas` → la página debe cargar sin errores
3. Hacer clic en "Nueva cita" → llenar el modal y guardar → cita debe aparecer en el timeline
4. Hacer clic en una cita existente → panel de detalle debe abrirse
5. Hacer clic en "Marcar asistida" → status debe cambiar y verse reflejado en el chip del timeline
6. Navegar mes anterior/siguiente → citas deben filtrarse correctamente
