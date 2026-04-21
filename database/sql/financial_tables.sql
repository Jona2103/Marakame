-- ============================================================================
-- MK-Clinical — Módulos Financieros
-- Script SQL para ejecutar en DBeaver
-- Fecha: 2026-04-20
-- ============================================================================
-- IMPORTANTE: Ejecutar en orden. Cada bloque depende del anterior.
-- Base de datos: MariaDB (AWS RDS)
-- ============================================================================

-- ============================================================================
-- 1. ALTER TABLE receipts — Agregar campos del manual de procedimientos
-- ============================================================================
ALTER TABLE `receipts`
  ADD COLUMN `nombre_pagador` VARCHAR(255) NULL AFTER `notes`,
  ADD COLUMN `direccion_pagador` VARCHAR(255) NULL AFTER `nombre_pagador`,
  ADD COLUMN `cp_pagador` VARCHAR(5) NULL AFTER `direccion_pagador`,
  ADD COLUMN `rfc_pagador` VARCHAR(13) NULL AFTER `cp_pagador`,
  ADD COLUMN `telefono_pagador` VARCHAR(15) NULL AFTER `rfc_pagador`,
  ADD COLUMN `clave_paciente` VARCHAR(255) NULL AFTER `telefono_pagador`,
  ADD COLUMN `monto_tratamiento` DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER `clave_paciente`,
  ADD COLUMN `monto_programa_familiar` DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER `monto_tratamiento`,
  ADD COLUMN `tipo_pago` ENUM('tratamiento','programa_familiar','ambos') NOT NULL DEFAULT 'tratamiento' AFTER `monto_programa_familiar`,
  ADD COLUMN `importe_con_letra` VARCHAR(255) NULL AFTER `tipo_pago`,
  ADD COLUMN `firma_pagador` TINYINT(1) NOT NULL DEFAULT 0 AFTER `importe_con_letra`,
  ADD COLUMN `firma_receptor` TINYINT(1) NOT NULL DEFAULT 0 AFTER `firma_pagador`,
  ADD COLUMN `verificado_por` BIGINT UNSIGNED NULL AFTER `firma_receptor`,
  ADD COLUMN `verificado_en` DATETIME NULL AFTER `verificado_por`,
  ADD COLUMN `fecha_deposito_banco` DATE NULL AFTER `verificado_en`,
  ADD COLUMN `referencia_deposito_banco` VARCHAR(255) NULL AFTER `fecha_deposito_banco`;

ALTER TABLE `receipts`
  ADD CONSTRAINT `receipts_verificado_por_foreign`
    FOREIGN KEY (`verificado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- ============================================================================
-- 2. CREATE TABLE facturas_globales — Factura Global Mensual (Interfaz B)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `facturas_globales` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_factura` VARCHAR(20) NOT NULL,
  `fecha_emision` DATE NOT NULL,
  `mes_cubierto` TINYINT NOT NULL,
  `anio_cubierto` SMALLINT NOT NULL,
  `monto_total` DECIMAL(14,2) NOT NULL,
  `recibo_inicio_id` BIGINT UNSIGNED NOT NULL,
  `recibo_fin_id` BIGINT UNSIGNED NOT NULL,
  `cantidad_recibos` INT NOT NULL,
  `uuid_cfdi` VARCHAR(255) NULL,
  `ruta_xml` VARCHAR(255) NULL,
  `ruta_pdf` VARCHAR(255) NULL,
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `estatus` ENUM('borrador','emitida','cancelada') NOT NULL DEFAULT 'borrador',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `facturas_globales_folio_factura_unique` (`folio_factura`),
  KEY `facturas_globales_anio_mes_index` (`anio_cubierto`, `mes_cubierto`),
  CONSTRAINT `facturas_globales_recibo_inicio_id_foreign`
    FOREIGN KEY (`recibo_inicio_id`) REFERENCES `receipts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `facturas_globales_recibo_fin_id_foreign`
    FOREIGN KEY (`recibo_fin_id`) REFERENCES `receipts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `facturas_globales_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. CREATE TABLE requisiciones — Solicitud de Requisiciones (Interfaz C)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `requisiciones` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_requisicion` VARCHAR(20) NOT NULL,
  `fecha_solicitud` DATE NOT NULL,
  `area_solicitante` VARCHAR(255) NOT NULL,
  `numero_consecutivo` INT NOT NULL,
  `justificacion` TEXT NOT NULL,
  -- Aprobación Jefe de Área
  `aprobacion_jefe_area` TINYINT(1) NOT NULL DEFAULT 0,
  `jefe_area_usuario_id` BIGINT UNSIGNED NULL,
  `jefe_area_aprobado_en` DATETIME NULL,
  -- Aprobación Administración
  `aprobacion_administracion` TINYINT(1) NOT NULL DEFAULT 0,
  `administracion_usuario_id` BIGINT UNSIGNED NULL,
  `administracion_aprobado_en` DATETIME NULL,
  -- Aprobación Dirección
  `aprobacion_direccion` TINYINT(1) NOT NULL DEFAULT 0,
  `direccion_usuario_id` BIGINT UNSIGNED NULL,
  `direccion_aprobado_en` DATETIME NULL,
  `estatus` ENUM('borrador','pendiente_jefe','pendiente_administracion','pendiente_direccion','aprobada','rechazada') NOT NULL DEFAULT 'borrador',
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `requisiciones_folio_requisicion_unique` (`folio_requisicion`),
  KEY `requisiciones_estatus_index` (`estatus`),
  KEY `requisiciones_fecha_solicitud_index` (`fecha_solicitud`),
  CONSTRAINT `requisiciones_jefe_area_usuario_id_foreign`
    FOREIGN KEY (`jefe_area_usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `requisiciones_administracion_usuario_id_foreign`
    FOREIGN KEY (`administracion_usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `requisiciones_direccion_usuario_id_foreign`
    FOREIGN KEY (`direccion_usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `requisiciones_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. CREATE TABLE articulos_requisicion — Detalle de Requisiciones
-- ============================================================================
CREATE TABLE IF NOT EXISTS `articulos_requisicion` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `requisicion_id` BIGINT UNSIGNED NOT NULL,
  `descripcion` VARCHAR(255) NOT NULL,
  `unidad` VARCHAR(255) NOT NULL,
  `cantidad_solicitada` INT NOT NULL,
  `cantidad_aprobada` INT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `articulos_requisicion_requisicion_id_foreign`
    FOREIGN KEY (`requisicion_id`) REFERENCES `requisiciones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. CREATE TABLE ordenes_compra — Órdenes de Compra (Interfaz D)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `ordenes_compra` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_orden` VARCHAR(20) NOT NULL,
  `requisicion_id` BIGINT UNSIGNED NOT NULL,
  `proveedor_nombre` VARCHAR(255) NOT NULL,
  `proveedor_rfc` VARCHAR(13) NULL,
  `fecha_orden` DATE NOT NULL,
  `es_compra_mayor` TINYINT(1) NOT NULL DEFAULT 0,
  `justificacion` TEXT NOT NULL,
  `monto_total` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `estatus` ENUM('borrador','pendiente_cotizaciones','cotizada','autorizada','completada','cancelada') NOT NULL DEFAULT 'borrador',
  `autorizado_por` BIGINT UNSIGNED NULL,
  `autorizado_en` DATETIME NULL,
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `ordenes_compra_folio_orden_unique` (`folio_orden`),
  KEY `ordenes_compra_estatus_index` (`estatus`),
  CONSTRAINT `ordenes_compra_requisicion_id_foreign`
    FOREIGN KEY (`requisicion_id`) REFERENCES `requisiciones` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ordenes_compra_autorizado_por_foreign`
    FOREIGN KEY (`autorizado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ordenes_compra_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. CREATE TABLE articulos_orden_compra — Detalle de Órdenes de Compra
-- ============================================================================
CREATE TABLE IF NOT EXISTS `articulos_orden_compra` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `orden_compra_id` BIGINT UNSIGNED NOT NULL,
  `articulo_requisicion_id` BIGINT UNSIGNED NULL,
  `descripcion` VARCHAR(255) NOT NULL,
  `unidad` VARCHAR(255) NOT NULL,
  `cantidad` INT NOT NULL,
  `precio_unitario` DECIMAL(12,2) NOT NULL,
  `subtotal` DECIMAL(14,2) NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `articulos_orden_compra_orden_compra_id_foreign`
    FOREIGN KEY (`orden_compra_id`) REFERENCES `ordenes_compra` (`id`) ON DELETE CASCADE,
  CONSTRAINT `articulos_orden_compra_articulo_requisicion_id_foreign`
    FOREIGN KEY (`articulo_requisicion_id`) REFERENCES `articulos_requisicion` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. CREATE TABLE cotizaciones — Cotizaciones para compras mayores
-- ============================================================================
CREATE TABLE IF NOT EXISTS `cotizaciones` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `orden_compra_id` BIGINT UNSIGNED NOT NULL,
  `proveedor_nombre` VARCHAR(255) NOT NULL,
  `proveedor_rfc` VARCHAR(13) NULL,
  `monto_total` DECIMAL(14,2) NOT NULL,
  `fecha_cotizacion` DATE NOT NULL,
  `ruta_documento` VARCHAR(255) NULL,
  `es_seleccionada` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `cotizaciones_orden_compra_id_foreign`
    FOREIGN KEY (`orden_compra_id`) REFERENCES `ordenes_compra` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. CREATE TABLE recepciones_almacen — Recepción en Almacén (Interfaz E)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `recepciones_almacen` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_recepcion` VARCHAR(20) NOT NULL,
  `orden_compra_id` BIGINT UNSIGNED NOT NULL,
  `proveedor_nombre` VARCHAR(255) NOT NULL,
  `numero_factura_proveedor` VARCHAR(255) NOT NULL,
  `monto_factura` DECIMAL(14,2) NOT NULL,
  `fecha_recepcion` DATE NOT NULL,
  `fecha_pago_programada` DATE NOT NULL,
  `recibido_por` BIGINT UNSIGNED NOT NULL,
  `coincide_orden_compra` TINYINT(1) NOT NULL DEFAULT 1,
  `motivo_rechazo` TEXT NULL,
  -- Contra-recibo
  `folio_contra_recibo` VARCHAR(30) NULL,
  `contra_recibo_emitido_en` DATETIME NULL,
  `estatus` ENUM('pendiente','aceptada','rechazada','parcial') NOT NULL DEFAULT 'pendiente',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `recepciones_almacen_folio_recepcion_unique` (`folio_recepcion`),
  UNIQUE KEY `recepciones_almacen_folio_contra_recibo_unique` (`folio_contra_recibo`),
  KEY `recepciones_almacen_estatus_index` (`estatus`),
  KEY `recepciones_almacen_fecha_recepcion_index` (`fecha_recepcion`),
  CONSTRAINT `recepciones_almacen_orden_compra_id_foreign`
    FOREIGN KEY (`orden_compra_id`) REFERENCES `ordenes_compra` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `recepciones_almacen_recibido_por_foreign`
    FOREIGN KEY (`recibido_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. CREATE TABLE articulos_recepcion — Detalle de Recepción
-- ============================================================================
CREATE TABLE IF NOT EXISTS `articulos_recepcion` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `recepcion_almacen_id` BIGINT UNSIGNED NOT NULL,
  `articulo_orden_compra_id` BIGINT UNSIGNED NULL,
  `descripcion` VARCHAR(255) NOT NULL,
  `cantidad_ordenada` INT NOT NULL,
  `cantidad_recibida` INT NOT NULL,
  `unidad` VARCHAR(255) NOT NULL,
  `fecha_caducidad` DATE NULL,
  `aceptado` TINYINT(1) NOT NULL DEFAULT 1,
  `nota_rechazo` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `articulos_recepcion_recepcion_almacen_id_foreign`
    FOREIGN KEY (`recepcion_almacen_id`) REFERENCES `recepciones_almacen` (`id`) ON DELETE CASCADE,
  CONSTRAINT `articulos_recepcion_articulo_orden_compra_id_foreign`
    FOREIGN KEY (`articulo_orden_compra_id`) REFERENCES `articulos_orden_compra` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. CREATE TABLE inventario — Inventario Digital (Almacén)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `inventario` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `sku` VARCHAR(30) NOT NULL,
  `nombre` VARCHAR(255) NOT NULL,
  `descripcion` TEXT NULL,
  `categoria` VARCHAR(255) NOT NULL,
  `unidad` VARCHAR(255) NOT NULL,
  `stock_actual` INT NOT NULL DEFAULT 0,
  `stock_minimo` INT NOT NULL DEFAULT 0,
  `ubicacion` VARCHAR(255) NULL,
  `ultima_fecha_restock` DATE NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `inventario_sku_unique` (`sku`),
  KEY `inventario_categoria_index` (`categoria`),
  KEY `inventario_stock_actual_index` (`stock_actual`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 11. CREATE TABLE movimientos_inventario — Kardex / Movimientos
-- ============================================================================
CREATE TABLE IF NOT EXISTS `movimientos_inventario` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `inventario_id` BIGINT UNSIGNED NOT NULL,
  `tipo_movimiento` ENUM('entrada','salida','ajuste') NOT NULL,
  `cantidad` INT NOT NULL,
  `tipo_referencia` VARCHAR(255) NULL,
  `referencia_id` BIGINT UNSIGNED NULL,
  `notas` TEXT NULL,
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  KEY `movimientos_inventario_inventario_tipo_index` (`inventario_id`, `tipo_movimiento`),
  KEY `movimientos_inventario_created_at_index` (`created_at`),
  CONSTRAINT `movimientos_inventario_inventario_id_foreign`
    FOREIGN KEY (`inventario_id`) REFERENCES `inventario` (`id`) ON DELETE CASCADE,
  CONSTRAINT `movimientos_inventario_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 12. CREATE TABLE transferencias_bancarias — Transferencias (Interfaz F)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `transferencias_bancarias` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_transferencia` VARCHAR(20) NOT NULL,
  `recepcion_almacen_id` BIGINT UNSIGNED NOT NULL,
  `orden_compra_id` BIGINT UNSIGNED NOT NULL,
  `requisicion_id` BIGINT UNSIGNED NOT NULL,
  -- Datos bancarios
  `cuenta_ordenante` VARCHAR(255) NOT NULL,
  `razon_social_beneficiario` VARCHAR(255) NOT NULL,
  `cuenta_beneficiario` VARCHAR(255) NOT NULL,
  `clabe_beneficiario` VARCHAR(18) NOT NULL,
  `rfc_beneficiario` VARCHAR(13) NOT NULL,
  `moneda` VARCHAR(3) NOT NULL DEFAULT 'MXN',
  `monto_transferencia` DECIMAL(14,2) NOT NULL,
  `monto_iva` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `fecha_transferencia` DATE NOT NULL,
  `referencia` VARCHAR(255) NULL,
  `concepto_pago` VARCHAR(255) NOT NULL,
  `monto_comision` DECIMAL(10,2) NOT NULL DEFAULT 0,
  -- Validaciones del expediente
  `factura_validada` TINYINT(1) NOT NULL DEFAULT 0,
  `cumple_fiscal` TINYINT(1) NOT NULL DEFAULT 0,
  `clave_rastreo_banco` VARCHAR(255) NULL,
  `confirmacion_banco` VARCHAR(255) NULL,
  `estatus` ENUM('pendiente_validacion','validada','autorizada','transferida','rechazada') NOT NULL DEFAULT 'pendiente_validacion',
  `validado_por` BIGINT UNSIGNED NULL,
  `autorizado_por` BIGINT UNSIGNED NULL,
  `transferido_en` DATETIME NULL,
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `transferencias_bancarias_folio_transferencia_unique` (`folio_transferencia`),
  KEY `transferencias_bancarias_estatus_index` (`estatus`),
  CONSTRAINT `transferencias_bancarias_recepcion_almacen_id_foreign`
    FOREIGN KEY (`recepcion_almacen_id`) REFERENCES `recepciones_almacen` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transferencias_bancarias_orden_compra_id_foreign`
    FOREIGN KEY (`orden_compra_id`) REFERENCES `ordenes_compra` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transferencias_bancarias_requisicion_id_foreign`
    FOREIGN KEY (`requisicion_id`) REFERENCES `requisiciones` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transferencias_bancarias_validado_por_foreign`
    FOREIGN KEY (`validado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transferencias_bancarias_autorizado_por_foreign`
    FOREIGN KEY (`autorizado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transferencias_bancarias_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 13. CREATE TABLE nomina — Nómina Quincenal (Interfaz G)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `nomina` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_nomina` VARCHAR(20) NOT NULL,
  `tipo_periodo` ENUM('primera_quincena','segunda_quincena') NOT NULL,
  `periodo_inicio` DATE NOT NULL,
  `periodo_fin` DATE NOT NULL,
  `anio` SMALLINT NOT NULL,
  `mes` TINYINT NOT NULL,
  -- Empleado
  `empleado_id` BIGINT UNSIGNED NOT NULL,
  `codigo_empleado` VARCHAR(255) NOT NULL,
  `departamento` VARCHAR(255) NOT NULL,
  `regimen` VARCHAR(255) NOT NULL DEFAULT 'confianza',
  -- Percepciones
  `sueldo_bruto` DECIMAL(12,2) NOT NULL,
  `compensacion` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `total_percepciones` DECIMAL(12,2) NOT NULL,
  -- Deducciones
  `total_deducciones` DECIMAL(12,2) NOT NULL,
  `impuesto_estatal_2pct` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `isr` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `sueldo_neto` DECIMAL(12,2) NOT NULL,
  -- Incidencias
  `horas_validadas` TINYINT(1) NOT NULL DEFAULT 0,
  `retardos` INT NOT NULL DEFAULT 0,
  `faltas` INT NOT NULL DEFAULT 0,
  -- Subsidio
  `folio_solicitud_subsidio` VARCHAR(255) NULL,
  `solicitado_en` DATETIME NULL,
  `subsidio_recibido` TINYINT(1) NOT NULL DEFAULT 0,
  `subsidio_recibido_en` DATETIME NULL,
  `monto_subsidio` DECIMAL(12,2) NOT NULL DEFAULT 0,
  -- Autorización y firma
  `pago_autorizado` TINYINT(1) NOT NULL DEFAULT 0,
  `autorizado_por` BIGINT UNSIGNED NULL,
  `empleado_firmo` TINYINT(1) NOT NULL DEFAULT 0,
  `firmado_en` DATETIME NULL,
  `estatus` ENUM('borrador','horas_validadas','subsidio_solicitado','subsidio_recibido','autorizado','pagado','firmado') NOT NULL DEFAULT 'borrador',
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `nomina_folio_nomina_unique` (`folio_nomina`),
  KEY `nomina_anio_mes_periodo_index` (`anio`, `mes`, `tipo_periodo`),
  KEY `nomina_estatus_index` (`estatus`),
  CONSTRAINT `nomina_empleado_id_foreign`
    FOREIGN KEY (`empleado_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `nomina_autorizado_por_foreign`
    FOREIGN KEY (`autorizado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `nomina_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 14. Registrar migraciones en la tabla migrations (para que Laravel las reconozca)
-- ============================================================================
INSERT INTO `migrations` (`migration`, `batch`) VALUES
  ('2026_04_20_000001_alter_receipts_add_manual_fields', 99),
  ('2026_04_20_000002_create_facturas_globales_table', 99),
  ('2026_04_20_000003_create_requisiciones_table', 99),
  ('2026_04_20_000004_create_articulos_requisicion_table', 99),
  ('2026_04_20_000005_create_ordenes_compra_table', 99),
  ('2026_04_20_000006_create_articulos_orden_compra_table', 99),
  ('2026_04_20_000007_create_cotizaciones_table', 99),
  ('2026_04_20_000008_create_recepciones_almacen_table', 99),
  ('2026_04_20_000009_create_articulos_recepcion_table', 99),
  ('2026_04_20_000010_create_inventario_table', 99),
  ('2026_04_20_000011_create_movimientos_inventario_table', 99),
  ('2026_04_20_000012_create_transferencias_bancarias_table', 99),
  ('2026_04_20_000013_create_nomina_table', 99);

-- ============================================================================
-- VERIFICACIÓN: Después de ejecutar, correr estas consultas para validar:
-- ============================================================================
-- SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES
-- WHERE TABLE_SCHEMA = DATABASE()
-- AND TABLE_NAME IN (
--   'facturas_globales','requisiciones','articulos_requisicion',
--   'ordenes_compra','articulos_orden_compra','cotizaciones',
--   'recepciones_almacen','articulos_recepcion',
--   'inventario','movimientos_inventario',
--   'transferencias_bancarias','nomina'
-- );
--
-- SELECT migration, batch FROM migrations WHERE batch = 99;
