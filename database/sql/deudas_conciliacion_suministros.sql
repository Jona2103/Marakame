-- ============================================================================
-- MK-Clinical — Deudas, Conciliación Bancaria y Catálogo de Suministros
-- Script SQL para ejecutar en DBeaver
-- Fecha: 2026-04-21
-- ============================================================================
-- IMPORTANTE: Ejecutar en orden. Cada bloque depende del anterior.
-- Base de datos: MariaDB (AWS RDS)
-- ============================================================================

-- ============================================================================
-- 1. ALTER TABLE receipts — Agregar FK a deudas (ejecutar DESPUÉS del bloque 2)
-- ============================================================================
-- NOTA: Este ALTER debe ejecutarse DESPUÉS de crear la tabla deudas.
-- Ver sección 2 abajo.

-- ============================================================================
-- 2. CREATE TABLE deudas — Cuentas por Cobrar (Pagos de Pacientes)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `deudas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `folio_deuda` VARCHAR(20) NOT NULL,
  `patient_id` BIGINT UNSIGNED NOT NULL,
  `admission_id` BIGINT UNSIGNED NULL,
  `concepto` VARCHAR(255) NOT NULL,
  `tipo` ENUM('tratamiento','programa_familiar','ambos','otro') NOT NULL DEFAULT 'tratamiento',
  `monto_total` DECIMAL(12,2) NOT NULL,
  `monto_pagado` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `fecha_acuerdo` DATE NOT NULL,
  `fecha_vencimiento` DATE NULL,
  `estatus` ENUM('pendiente','parcial','liquidada','vencida') NOT NULL DEFAULT 'pendiente',
  `notas` TEXT NULL,
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  UNIQUE KEY `deudas_folio_deuda_unique` (`folio_deuda`),
  KEY `deudas_patient_id_index` (`patient_id`),
  KEY `deudas_estatus_index` (`estatus`),
  KEY `deudas_fecha_vencimiento_index` (`fecha_vencimiento`),
  CONSTRAINT `deudas_patient_id_foreign`
    FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `deudas_admission_id_foreign`
    FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `deudas_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Vincular receipts a deudas (ejecutar DESPUÉS de crear la tabla deudas)
ALTER TABLE `receipts`
  ADD COLUMN `deuda_id` BIGINT UNSIGNED NULL AFTER `admission_id`;

ALTER TABLE `receipts`
  ADD CONSTRAINT `receipts_deuda_id_foreign`
    FOREIGN KEY (`deuda_id`) REFERENCES `deudas` (`id`) ON DELETE SET NULL;

-- ============================================================================
-- 3. CREATE TABLE movimientos_bancarios — Para Conciliación Bancaria
-- ============================================================================
CREATE TABLE IF NOT EXISTS `movimientos_bancarios` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `fecha_movimiento` DATE NOT NULL,
  `descripcion` VARCHAR(255) NOT NULL,
  `referencia` VARCHAR(100) NULL,
  `tipo` ENUM('deposito','retiro','comision','otro') NOT NULL DEFAULT 'deposito',
  `monto` DECIMAL(12,2) NOT NULL,
  `mes` TINYINT UNSIGNED NOT NULL,
  `anio` SMALLINT UNSIGNED NOT NULL,
  `receipt_id` BIGINT UNSIGNED NULL,
  `conciliado` TINYINT(1) NOT NULL DEFAULT 0,
  `conciliado_en` DATETIME NULL,
  `conciliado_por` BIGINT UNSIGNED NULL,
  `notas` VARCHAR(500) NULL,
  `creado_por` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  KEY `movimientos_bancarios_fecha_index` (`fecha_movimiento`),
  KEY `movimientos_bancarios_mes_anio_index` (`mes`, `anio`),
  KEY `movimientos_bancarios_conciliado_index` (`conciliado`),
  CONSTRAINT `movimientos_bancarios_receipt_id_foreign`
    FOREIGN KEY (`receipt_id`) REFERENCES `receipts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `movimientos_bancarios_conciliado_por_foreign`
    FOREIGN KEY (`conciliado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `movimientos_bancarios_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. CREATE TABLE suministros — Catálogo de Artículos para Requisiciones
-- ============================================================================
CREATE TABLE IF NOT EXISTS `suministros` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `clave` VARCHAR(30) NOT NULL,
  `nombre` VARCHAR(255) NOT NULL,
  `descripcion` TEXT NULL,
  `categoria` VARCHAR(100) NOT NULL,
  `unidad` VARCHAR(50) NOT NULL,
  `precio_referencia` DECIMAL(10,2) NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  UNIQUE KEY `suministros_clave_unique` (`clave`),
  KEY `suministros_categoria_index` (`categoria`),
  KEY `suministros_activo_index` (`activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Vincular artículos de requisición al catálogo (nullable — permite libre captura)
ALTER TABLE `articulos_requisicion`
  ADD COLUMN `suministro_id` BIGINT UNSIGNED NULL AFTER `id`;

ALTER TABLE `articulos_requisicion`
  ADD CONSTRAINT `articulos_requisicion_suministro_id_foreign`
    FOREIGN KEY (`suministro_id`) REFERENCES `suministros` (`id`) ON DELETE SET NULL;

-- ============================================================================
-- FIN DEL SCRIPT
-- ============================================================================
