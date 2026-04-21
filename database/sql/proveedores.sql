-- ============================================================================
-- MK-Clinical — Catálogo de Proveedores
-- Script SQL para ejecutar en DBeaver
-- Fecha: 2026-04-21
-- ============================================================================
-- IMPORTANTE: Ejecutar directamente en DBeaver. No usar migraciones.
-- Base de datos: MariaDB (AWS RDS)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `proveedores` (
  `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre`             VARCHAR(255) NOT NULL,
  `nombre_comercial`   VARCHAR(255) NULL,
  `rfc`                VARCHAR(13) NOT NULL,
  `telefono`           VARCHAR(15) NULL,
  `email`              VARCHAR(255) NULL,
  `direccion`          VARCHAR(255) NULL,
  `ciudad`             VARCHAR(100) NULL,
  `estado`             VARCHAR(100) NULL,
  `cp`                 VARCHAR(5) NULL,
  `contacto_nombre`    VARCHAR(255) NULL,
  `contacto_telefono`  VARCHAR(15) NULL,
  `banco`              VARCHAR(100) NULL COMMENT 'Nombre del banco',
  `clabe`              VARCHAR(18) NULL COMMENT 'CLABE interbancaria',
  `cuenta_bancaria`    VARCHAR(20) NULL,
  `activo`             TINYINT(1) NOT NULL DEFAULT 1,
  `notas`              TEXT NULL,
  `creado_por`         BIGINT UNSIGNED NOT NULL,
  `deleted_at`         TIMESTAMP NULL DEFAULT NULL,
  `created_at`         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `proveedores_rfc_unique` (`rfc`),
  INDEX `proveedores_activo_index` (`activo`),
  INDEX `proveedores_nombre_index` (`nombre`),
  CONSTRAINT `proveedores_creado_por_foreign`
    FOREIGN KEY (`creado_por`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Opcional: agregar columna proveedor_id a ordenes_compra para vincular
-- (solo si se quiere mantener compatibilidad con datos existentes)
-- ============================================================================
-- ALTER TABLE `ordenes_compra`
--   ADD COLUMN `proveedor_id` BIGINT UNSIGNED NULL AFTER `requisicion_id`,
--   ADD CONSTRAINT `ordenes_compra_proveedor_id_foreign`
--     FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL;

-- ALTER TABLE `transferencias_bancarias`
--   ADD COLUMN `proveedor_id` BIGINT UNSIGNED NULL AFTER `requisicion_id`,
--   ADD CONSTRAINT `transferencias_proveedor_id_foreign`
--     FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL;
