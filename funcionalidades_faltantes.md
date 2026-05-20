# Funcionalidades Faltantes

> Comparación funcional por módulo: `mk/marakame` (referencia) vs `Marakame` (nuestro proyecto)
> Fecha: 2026-05-19
>
> **Nota:** Se ignoran diferencias de arquitectura (React vs Blade). Solo se comparan funcionalidades de usuario: pantallas, operaciones, flujos, formularios.

---

## Resumen ejecutivo

Las brechas más críticas están en:

1. **Egreso de paciente** — el flujo completo de alta/egreso no existe en nuestro proyecto.
2. **Módulo Financiero** — faltan conciliación de ingresos, validación CFDI, autorización de compras, reportes POA.
3. **Recursos Materiales** — faltan despacho de medicamento, flujo "solicitud de paso", cotizaciones, liberación de recursos al egreso.
4. **Recursos Humanos** — faltan permisos laborales, incidencias de personal.
5. **Admisiones** — faltan consentimiento informado, notificación de llegada, alternativa de atención por no aptitud.
6. **Área Médica** — faltan bitácora médica, citas de especialidad post-admisión, dispensación de medicamento.

---

## ADS — Departamento de Admisiones

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Registrar llegada del paciente** | Marcar hora de llegada al centro; notifica al personal de turno. |
| **Registrar consentimiento informado** | Capturar firma de consentimiento durante admisión (CU-04b). |
| **Dashboard de pipeline de admisión** | Vista tipo embudo con estado de cada prospecto en el proceso (CU-08). |
| **Transiciones de estado de cita** | Ciclo completo: Pendiente → Confirmada → Atendida → No-show / Completada / Cancelada. |
| **Reagendar cita** | Workflow de reagendamiento con validación de disponibilidad. |
| **Generar recibo de pago desde admisión** | Crear recibo ligado al flujo de ingreso (CU-07). |

### Funcionalidades que tenemos y la referencia no tiene

- Estudio socioeconómico con CRUD completo (la referencia solo tiene lectura).
- Redireccionar aspirante a programas alternativos.
- Historial de avisos/llamadas pasadas.

### Ambos tienen

- Registro de paciente/aspirante.
- Registro de llamadas y visitas.
- Agendar cita (básico).
- Estudio socioeconómico (lectura).
- Expediente — creación inicial.
- Subida de documentos del paciente.

---

## MED — Departamento Médico

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Bitácora médica** | Notas de bitácora específicas del área médica, separadas de las notas de evolución (CU-18). |
| **Citas de especialidad post-admisión** | Agendar valoraciones de seguimiento: psiquiatría, nutrición, evaluación integral. |
| **Dashboard médico** | Vista de valoraciones pendientes y pacientes listos para evaluación integral (CU-57). |
| **Iniciar valoración desde cita** | Botón en la cita para pasar estado a "en proceso" y abrir el formulario de valoración. |
| **Sistema de notificaciones de valoración** | Campana de notificaciones; marcar notificación como atendida. |
| **Dispensación de medicamento** | Despachar medicamentos del inventario médico a pacientes, con trazabilidad. |
| **Inventario médico con ajustes** | Gestión de insumos médicos: entradas, salidas, ajustes de stock. |
| **Cargar documento médico** | Adjuntar documentos al expediente médico (escritura, no solo lectura). |
| **Alternativa de atención médica** | Documentar cuando paciente no es apto médicamente y ofrecer atención alternativa. |

### Funcionalidades que tenemos y la referencia no tiene

- Avisos médicos (alertas para personal clínico).
- Notificaciones específicas para enfermero.
- Atención personal (registro de atención individualizada).
- Dispensación de material (diferente a medicamentos).

### Ambos tienen

- Registro de signos vitales.
- Valoración psiquiátrica.
- Valoración nutricional.
- Historia médica.
- Notas de evolución.
- Autorización/prescripción de medicamentos.
- Protocolo de desintoxicación.
- Referencia médica a otro nivel.

---

## CLI — Departamento Clínico

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Bitácora clínica editable** | La bitácora de sesión clínica permite edición posterior (ruta `update` existe en referencia). |
| **Dashboard clínico con permiso** | Vista de acceso restringido por middleware de permiso, no solo por rol (CU-58). |
| **Transición de cita desde clínico** | Marcar cita como completada al iniciar evaluación clínica. |
| **Pertenencias del expediente — CRUD completo** | Crear, actualizar y eliminar inventario de pertenencias del paciente (nosotros solo tenemos lectura). |

### Funcionalidades que tenemos y la referencia no tiene

- Notificaciones de nuevo ingreso para personal clínico.
- Pendientes por jefe/consejero (gestión de tareas).
- Asignar consejero a paciente.
- Calendario con flujo de aprobación/rechazo y solicitudes de eliminación.
- Extender período de tratamiento.
- Avisos clínicos.

### Ambos tienen

- Expediente clínico (vista).
- Plan de tratamiento (crear, ver, aprobar, PDF).
- Notas de evolución.
- Sesiones de terapia.
- Inventario de pertenencias (lectura).

---

## EGRESO — Alta / Egreso de Paciente

> **Módulo completo ausente en nuestro proyecto.** La referencia lo maneja en `AreaClinica/EgresoController`.

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Registrar egreso** | Alta formal del paciente con tipo: alta médica, voluntario, transferencia, defunción, deserción, fuga (CU-13). |
| **Re-admitir paciente** | Reingresar a un paciente que ya egresó al pipeline de admisión. |
| **Búsqueda AJAX de pacientes para egreso** | Buscar pacientes elegibles para dar de alta. |
| **Mapa de camas** | Vista de ocupación de camas: libre, ocupada, en limpieza, reservada. |
| **Notificación de egreso a almacén** | Alertar a Recursos Materiales sobre el egreso para liberar cama y recursos. |
| **Liberación de recursos al egreso** | Dashboard de recursos disponibles y mapa de ocupación de camas post-egreso. |

---

## ADM — Administración / Recursos Materiales

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Despacho de medicamento** | Despachar medicamentos controlados del almacén al área médica; requiere contraseña de jefe médico (CU-22). |
| **Flujo "Solicitud de Paso"** | Proceso multi-paso: Auxiliar crea solicitud → Rec. Materiales firma → Dirección autoriza (CU-26). |
| **Firmar solicitud de paso** | Checkpoints de firma del personal en el flujo de paso. |
| **Notificar paso** | Notificar a stakeholders del cambio de estado en el flujo de paso. |
| **Cotizaciones de proveedores** | Solicitar cotizaciones a múltiples proveedores, aprobar cotización, generar PDF (CU-27). |
| **Catálogo de insumos/productos** | CRUD de catálogo de productos con precios y proveedor vinculado. |
| **CRUD de proveedores** | Gestión completa de proveedores con asociación de productos y precios. |
| **Entradas y salidas de almacén detalladas** | Trazabilidad de movimientos de almacén contra requisición (CU-20, CU-21). |

### Funcionalidades que tenemos y la referencia no tiene

- Recepciones de almacén con aceptar/rechazar por partida.
- Transferencias de producto entre ubicaciones con completar/rechazar.
- Suministros: catálogo centralizado con toggle activo/inactivo.

### Ambos tienen

- Requisiciones (crear, sellar, imprimir, eliminar línea, eliminar requisición).
- Dashboard de materiales.

---

## ADM — Administración / Recursos Financieros

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Cuadre de ingresos** | Conciliación/cuadre de ingresos del período (CU-28). |
| **Registro de ingreso propio** | Registrar ingresos propios con verificación de recibo y vista de comprobante en PDF (CU-29). |
| **Validación de CFDI** | Validar facturas fiscales con descarga de XML/PDF, flujo de aprobación/rechazo (CU-30). |
| **Transferencia bancaria con CFDI** | Registrar transferencias bancarias vinculadas a CFDI y metadatos bancarios (CU-31). |
| **Paquete documental / Exportación SAACG** | Generar paquete de documentos para transferencias con flujo de confirmación en SAACG.net (CU-32). |
| **Registrar factura de proveedor** | Alta de facturas de proveedor por Auxiliar Contable (CU-34). |
| **Bitácora de compras** | Log de auditoría de compras con exportación PDF y descarga de CFDI (CU-35). |
| **Avance del POA** | Reporte de ejecución presupuestal (Plan Operativo Anual) por partida (CU-36). |
| **Reporte de compras** | Generación de reporte de compras con exportación Excel (CU-37). |
| **Partidas presupuestarias** | CRUD de líneas presupuestales (solo Director General). |
| **Autorizar compras** | Flujo de autorización de compras por oficial financiero con aprobación/rechazo (CU-45). |
| **Gestión de adeudos** | Administrar cuentas por cobrar y adeudos de pacientes (CU-42). |
| **Registrar pagaré** | Crear pagaré con vista previa y búsqueda de paciente (CU-39). |
| **Consultar y abonar pagaré** | Buscar pagaré por egreso y registrar abonos (CU-41). |
| **Convenio de costos** | Registrar convenio de pago con búsqueda de paciente (CU-38). |

### Funcionalidades que tenemos y la referencia no tiene

- Conciliación bancaria (matching/unmatching de movimientos).
- Facturas globales (facturación mensual consolidada).
- Recibos de pago con lookup de datos socioeconómicos.

### Ambos tienen

- Nómina (con diferencias de flujo — ver HR).

---

## ADM — Administración / Recursos Humanos

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Permisos laborales** | Solicitar y aprobar/rechazar permisos de ausencia del personal. |
| **Incidencias del personal** | Registrar incidencias laborales con posibilidad de justificación. |
| **CRUD de personal RRHH** | Gestión completa de empleados: crear, editar, activar/desactivar. |
| **Nómina con flujo de autorización** | Flujo completo: captura → pre-nómina → solicitud subsidio → autorización Dirección → pago. |

### Funcionalidades que tenemos y la referencia no tiene

- Baja de personal.
- Validación de horas trabajadas en nómina.
- Autorizar pago de nómina.
- Firma digital de nómina.
- Solicitud y confirmación de subsidio.

### Ambos tienen

- Vista de personal (empleados).
- Nómina básica.

---

## ESTADÍSTICA / REPORTES

> **Módulo completo ausente en nuestro proyecto.**

### Funcionalidades en referencia que NO tenemos

| Funcionalidad | Descripción |
|---|---|
| **Bitácora de accesos y cambios** | Log de quién accedió y qué cambió en el sistema. |
| **Tablero de control institucional** | Dashboard de métricas globales del instituto (CU-44). |
| **Reporte para auditoría** | Generación de reporte de auditoría exportable (CU-47). |
| **Reporte financiero consolidado** | Reporte financiero de período con desglose por concepto. |

---

## Priorización sugerida

### Alta (funcionalidad clínica regulatoria — NOM-028/NOM-004)

1. **Egreso de paciente** — flujo completo: registrar alta, tipos de egreso, mapa de camas, notificación a almacén.
2. **Consentimiento informado** — requerido por NOM-004.
3. **Bitácora médica editable** — trazabilidad clínica.
4. **Dispensación de medicamento** — con trazabilidad de inventario médico.

### Media (operación diaria del instituto)

5. **Flujo "Solicitud de Paso"** — materiales y compras.
6. **Cotizaciones de proveedores**.
7. **Validación de CFDI y transferencias bancarias**.
8. **Permisos laborales e incidencias**.
9. **Despacho de medicamento desde almacén**.

### Baja (reportes y auditoría)

10. **Módulo de Estadística** — tablero institucional, reportes de auditoría.
11. **Avance del POA** — seguimiento presupuestal.
12. **Reporte de compras con Excel**.
