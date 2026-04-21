# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**MK-Clinical** — Clinical management system for Instituto Marakame, a Mexican health clinic. Must comply with NOM-028-SSA2, NOM-031-SSA3, and NOM-004-SSA3 (Mexican healthcare regulations).

Stack: **Laravel 13** / PHP 8.3+, MariaDB on AWS RDS, TailwindCSS 3, AlpineJS 3, Vite 8.

## Commands

```bash
# First-time setup
composer setup          # install deps, copy .env, generate key, migrate, build assets

# Development (runs server + queue + log viewer + vite concurrently)
composer dev

# Run tests
composer test

# Run a single test file
php artisan test --filter=PatientTest

# Lint (Laravel Pint)
./vendor/bin/pint

# Migrations
php artisan migrate
php artisan migrate:fresh --seed
```

## Architecture

### RBAC — `config/roles.php`

All access control is driven by `config/roles.php` — **no third-party package** (no Spatie, etc.). This file is the single source of truth for roles and per-module permissions. Access levels are `full`, `read`, or `none`.

Roles: `director`, `doctor`, `psychologist`, `nurse`, `social_worker`, `nutritionist`, `receptionist`, `finance`, `legal`, `admin`.

Modules: `admissions`, `clinical`, `medical`, `warehouse`, `finance`, `legal`, `management`, `docs`, `purchases`, `treasury`, `hr`.

When adding a new module, update `config/roles.php` for every role.

### User Model

There is a single user model `User.php` — standard Laravel Breeze auth model with RBAC role field. The `Personal.php` model extends user HR data (salary, RFC, IMSS, etc.) via FK to `users`.

### Financial Models (Apr 20)

The financial module uses Spanish-named models matching the manual de procedimientos:
- `Receipt` (extends existing) — Recibos de pago
- `FacturaGlobal` — Facturación mensual
- `Requisicion` / `ArticuloRequisicion` — Solicitudes de compra
- `OrdenCompra` / `ArticuloOrdenCompra` / `Cotizacion` — Órdenes de compra + cotizaciones
- `RecepcionAlmacen` / `ArticuloRecepcion` — Recepción en almacén + contra-recibos
- `Inventario` / `MovimientoInventario` — Inventario digital (Kardex)
- `TransferenciaBancaria` — Transferencias bancarias
- `Nomina` — Nómina quincenal

### Migration Sets

Four distinct migration cohorts exist:
1. **Apr 5 (English)** — core clinical tables: `patients`, `admissions`, `vital_signs`, `therapy_sessions`, `receipts`, `treatment_plans`, `evolution_notes`, `clinical_documents`, `audit_logs`
2. **Apr 14 (Spanish)** — occupancy/socioeconomic subsystem: `usuarios`, `dormitorios`, `camas`, `cita_status`, `ocupacion`, `registro_llamada`, `persona`, `solicitante`, `aspirante`, `pacientes`, `citas`, `visitas`
3. **Apr 18** — `socioeconomicos`, `familias`, `vehiculos`, `referencias`, `alimentaciones`, `personal`
4. **Apr 20 (Financial)** — `alter_receipts`, `facturas_globales`, `requisiciones`, `articulos_requisicion`, `ordenes_compra`, `articulos_orden_compra`, `cotizaciones`, `recepciones_almacen`, `articulos_recepcion`, `inventario`, `movimientos_inventario`, `transferencias_bancarias`, `nomina`

The Apr 14 set has duplicate migration files (two timestamps for the same tables). The Apr 20 set has corresponding SQL in `database/sql/financial_tables.sql` for manual execution via DBeaver.

### Routes

- `routes/web.php` — rutas globales (dashboard, perfil, auth)
- `routes/auth.php` — Breeze-generated auth routes
- `routes/console.php` — Artisan commands
- `routes/modulos/` — rutas por módulo departamental

#### Convención de Rutas Modulares

Todos los prefijos URL y nombres de rutas usan **MAYÚSCULAS**. Cada módulo corresponde a un departamento del instituto:

| Abreviación | Departamento | Prefijo URL | Nombre base | Recursos |
|-------------|-------------|------------|-------------|----------|
| **ADS** | Departamento de Admisiones | `/ADS/...` | `ADS.*` | `Pacientes`, `Admisiones` |
| **CLI** | Departamento Clínico | `/CLI/...` | `CLI.*` | `Sesiones`, `Planes`, `Notas` |
| **MED** | Departamento Médico | `/MED/...` | `MED.*` | `SignosVitales` |
| **ADM** | Departamento de Administración | `/ADM/...` | `ADM.*` | `Recibos`, `FacturasGlobales`, `Requisiciones`, `OrdenesCompra`, `RecepcionesAlmacen`, `Inventario`, `TransferenciasBancarias`, `Nomina` |
| **DIR** | Dirección General | `/DIR/...` | `DIR.*` | `Usuarios` |

**Ejemplos de uso:**
```php
// En vistas blade
route('ADS.Pacientes.index')
route('ADS.Admisiones.show', $admision)
route('CLI.Sesiones.create')
route('CLI.Planes.show', $plan)
route('CLI.Notas.index')
route('MED.SignosVitales.create')
route('ADM.Recibos.index')
route('ADM.Requisiciones.index')
route('ADM.OrdenesCompra.show', $orden)
route('ADM.RecepcionesAlmacen.index')
route('ADM.Inventario.index')
route('ADM.TransferenciasBancarias.index')
route('ADM.Nomina.index')
route('DIR.Usuarios.edit', $usuario)

// En controllers (redirect)
return redirect()->route('ADS.Pacientes.show', $patient);
```

**Ubicación de controladores:** `app/Http/Controllers/Modulos/{MÓDULO}/`
**Ubicación de vistas:** `resources/views/modulos/{módulo en minúsculas}/`

> ⚠️ Nunca usar rutas en minúsculas (ej. `ads.pacientes.index`). La convención es siempre `MÓDULO.Recurso.acción`.


### Infrastructure

- **Database**: AWS RDS (`nubemarakame.c566g60ki2ad.us-east-2.rds.amazonaws.com`)
- **Sessions, Queue, Cache**: all use the `database` driver — no Redis required
- **SSL certs** for DB connection stored at `storage/certs/`

## Branch Convention

`main` → `develop` → `feat/*` / `fix/*`

## Institutional Domain Context

Source documents: `catalogo_puestos.json`, `manual_procedimientos.json`, `organizacion.json`.

### Mission & Vision

- **Misión**: Ofrecer tratamiento digno y profesional que mejore la calidad de vida de las personas y familias que presenten una adicción.
- **Visión**: Mantener liderazgo en tratamiento de adicciones implementando estándares de calidad internacionales.

### Regulatory Framework

The system must comply with:

- **NOM-028-SSA2-2009** — Prevención, Tratamiento y Control de las Adicciones
- **NOM-004-SSA3-2012** — Del Expediente Clínico
- **NOM-168-SSA1-1998** — Del Expediente Clínico (complementaria)
- Ley General de Salud
- Código de Ética institucional

### Organizational Structure (Organigrama)

```
Junta de Gobierno
    └── Dirección General
        ├── Unidad de Transparencia
        ├── Departamento Clínico
        │   ├── Terapeutas de campo
        │   ├── Encargado de post-tratamiento
        │   ├── Encargado de familia
        │   ├── Terapeutas de grupo
        │   ├── Terapeuta espiritual
        │   ├── Terapeuta de fin de semana
        │   ├── Psicómetra
        │   └── Tallerista
        ├── Departamento Médico
        │   ├── Enfermera
        │   ├── Nutrióloga
        │   └── Médico
        ├── Departamento de Admisiones
        │   ├── Asesor
        │   ├── Trabajo Social
        │   └── Recepcionista
        └── Departamento de Administración
            └── Oficina de Recursos Materiales
```

### Positions Catalog (7 puestos)

| # | Puesto | Reporta a | Escolaridad mínima |
|---|--------|-----------|-------------------|
| 1 | Director General | Junta de Gobierno | Psicología o Salud, pref. especialidad Adicciones |
| 2 | Unidad de Transparencia | Director General | Lic. Derecho y/o Administración |
| 3 | Jefe Depto. Clínico | Director General | Psicología o Salud, pref. Adicciones |
| 4 | Jefe Depto. Médico | Director General | Psicología o Salud, pref. Adicciones |
| 5 | Jefe Depto. Admisiones | Director General | Psicología o Salud, pref. Adicciones |
| 6 | Jefe Depto. Administración | Director General | Contaduría, Administración o afín |
| 7 | Oficina Recursos Materiales | Depto. Administración | Administración |

### Operational Procedures (7 procedimientos)

#### 1. Ingreso de paciente a tratamiento residencial
- **Área responsable**: Departamento de Admisiones → Médico → Clínico
- **Horario**: L–V, 8:00–17:00
- **Flujo**: Contacto (tel/presencial) → Agendar cita → Valoración diagnóstica inicial → ¿Apto? → Estudio socioeconómico → Valoración médica → ¿Cumple? → Ingreso → Revisión de pertenencias → Destrucción de sustancias → Inventario → Desintoxicación (24h signos vitales) → Valoración integral → Asignación de tratamiento
- **Criterio de inclusión**: Dependencia a sustancias, trastorno de conducta, alimentario o ludopatía
- **Criterio de exclusión**: Solo admite trastornos por sustancias psicoactivas; acepta comorbilidad controlada (NOM-028, 9.2.2.3.8)

#### 2. Registro y control de ingresos propios
- **Área**: Recursos Financieros (Depto. Administración)
- **Horario**: Diario 8:00–16:00
- **Flujo**: Recibe efectivo + recibos foliados de Admisiones → Verifica montos → Depósito bancario → Registro en sistema contable → Archivo → Factura electrónica mensual

#### 3. Transferencias bancarias
- **Área**: Recursos Financieros
- **Horario**: L–V, 8:00–16:00
- **Flujo**: Recibe comprobantes fiscales de Recursos Materiales → Verifica requisitos fiscales → Registra en SAACG.net → Archiva → Programa pagos → Ejecuta transferencia → 2 copias de comprobante

#### 4. Elaboración de nómina (Confianza y Lista de Raya)
- **Área**: Recursos Humanos (Depto. Administración)
- **Sistema**: Nomipaq
- **Pago**: Quincenal
- **Regímenes**: Confianza, Lista de Raya
- **Flujo**: Captura en Nomipaq → Pre-nómina → Solicitud de subsidio → Autorización Dirección → Oficio a Tesorería estatal → Descarga reloj checador → Verifica incidencias → Nómina definitiva → Firmas → Transferencia de pago

#### 5. Compras ordinarias (alimentos, papelería, insumos de aseo)
- **Área**: Recursos Materiales
- **Recepción de requisiciones**: Solo martes, 9:00–15:00
- **Flujo**: Almacén genera requisición → Sella y firma → Solicita cotizaciones de proveedores autorizados → Revisión Administración → Autorización Dirección → Orden de compra → Recibe factura → Si es compra mayor: anexar 3 cotizaciones → Reporte a Recursos Financieros

#### 6. Compras extraordinarias (literatura, medallas, reactivos antidoping)
- Mismo flujo que ordinarias, con negociación de crédito y forma de pago adicional.

#### 7. Entradas y salidas de almacén
- **Recepción**: Jueves, 9:00–14:00
- **Flujo**: Recibe consumibles + factura → Verifica vs requisición → Sella factura y expide contra-recibo → Registro en inventario digital → Almacena → Baja conforme solicitan las áreas

### Key Forms / Templates (Formatos del sistema)

These are the official forms that the digital system should replicate:

| Formato | Datos clave |
|---------|------------|
| **Registro de Llamada/Visita/Pre-Dx** | Fuente de referencia, datos solicitante, datos prospecto (parentesco, nombre, edad, edo. civil, hijos, dirección, escolaridad, ocupación), sustancias de consumo (alcohol, cocaína, marihuana, base, éxtasis, cristal, tabaco, BZD, inhalantes, TCA, ludopatía, ácidos), disposición a internarse, intervención previa, posibilidades económicas, médico que valoró |
| **Estudio Socioeconómico** | Foto, datos solicitante, datos beneficiario (paciente), estructura familiar, ingresos/egresos familiares, ocupación (0=desempleado, 1=obrero, 2=profesional, 3=empresario), transporte/vehículos, asistencia médica (ISSSTE/IMSS/Seg.Popular/particular), adicciones familiares, vivienda (régimen, tipo, habitaciones, materiales, características), alimentación (frecuencia por tipo), referencias personales, diagnóstico por puntaje, observaciones, visita domiciliaria |
| **Inventario de Pertenencias** | Nombre, clave, unidad (Dtox/Unidad 1 hombres/Unidad 2 mujeres), cama, fecha ingreso, ropa de uso diario (cantidades fijas), calzado, artículos personales permitidos |
| **Historia Médica** | Datos generales, historia de consumo (cronológica), antecedentes personales (alergias, quirúrgicos, transfusiones, sexuales, suicidas), historia familiar con patologías, interrogatorio por aparatos y sistemas (cabeza, cardiorrespiratorio, gastrointestinal, genitourinario, endocrino, neuropsiquiátrico), exploración física, examen del estado mental (orientación, lenguaje, afecto, pensamiento, alteraciones sensoperceptivas, juicio, memoria, cognición), diagnósticos (hasta 11), recomendaciones |
| **Recibo de pago** | Nombre pagador, fecha, dirección, RFC, paciente, clave, concepto, desglose (tratamiento + programa familiar), total |
| **Factura electrónica mensual** | Folio, fecha, importe mensual, rango de recibos |
| **Requisición** | Fecha, área solicitante, artículos, unidad, cantidades, justificación, firmas (solicitante, responsable, recursos materiales, administración, dirección) |
| **Orden de compra** | Fecha, folio, proveedor, productos, unidad, cantidad, justificación |
| **Formato de transferencia bancaria** | Cuenta origen, razón social, RFC, moneda, beneficiario (nombre, cuenta/CLABE, RFC), importe, IVA, fecha, referencia, concepto, comisión, firmas |
| **Nómina** | Sistema Nomipaq — código empleado, departamento, sueldo, compensación, percepciones, deducciones, neto, 2% impuesto estatal, firmas (Dirección, Administración, RH, Finanzas) |
| **Contra-recibo** | Proveedor, factura, importe (número y letra), fecha recepción, fecha programada pago, firma |

### Clinical Glossary

- **Paciente**: Persona que asiste a recibir atención
- **Paciente dual**: Persona con más de un padecimiento
- **Modelo mixto**: Tratamiento por ayuda mutua + modelo profesional
- **Criterio de inclusión**: Dependencia a sustancias, trastorno de conducta, alimentario o ludopatía
- **Criterio de exclusión**: Solo trastornos por sustancias psicoactivas; acepta comorbilidad controlada
- **Intervención**: Entrevista por profesional para convencer al paciente de internarse
- **Estudio socioeconómico**: Entrevista presencial + validación de referencias para determinar costo de tratamiento
- **Recuperación**: Estado de abstinencia con mejoramiento en todas las áreas de vida
- **Referencia**: Enviar a otro nivel de cuidado
- **Grupo de ayuda mutua**: Agrupación de adictos en recuperación (ej. A.A., 12 pasos)
- **Contra-recibo**: Documento que se expide al proveedor al recibir factura para trámite de pago
- **Póliza**: Documento de registro contable de ingreso o egreso
