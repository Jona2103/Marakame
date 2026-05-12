-- ============================================================================
-- MK-Clinical — Catálogo Proveedor-Suministro y vínculo a Órdenes de Compra
-- Script SQL para ejecutar en DBeaver
-- Fecha: 2026-05-10
-- ============================================================================
-- IMPORTANTE: Ejecutar directamente en DBeaver. No usar migraciones.
-- Base de datos: MariaDB (AWS RDS)
-- ============================================================================

-- 1. Tabla pivote: relaciona proveedores con suministros y define el precio
--    que cobra cada proveedor por cada suministro.
CREATE TABLE IF NOT EXISTS `proveedor_suministro` (
  `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `proveedor_id`  BIGINT UNSIGNED NOT NULL,
  `suministro_id` BIGINT UNSIGNED NOT NULL,
  `precio`        DECIMAL(10,2)   NOT NULL DEFAULT 0.00
                    COMMENT 'Precio unitario que cobra este proveedor',
  `created_at`    TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unq_proveedor_suministro` (`proveedor_id`, `suministro_id`),
  INDEX `ps_suministro_id_index` (`suministro_id`),
  CONSTRAINT `ps_proveedor_id_foreign`
    FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ps_suministro_id_foreign`
    FOREIGN KEY (`suministro_id`) REFERENCES `suministros` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Agregar FK de proveedor a ordenes_compra (permite vincular la orden al
--    proveedor del catálogo; nullable para compatibilidad con registros previos).
ALTER TABLE `ordenes_compra`
  ADD COLUMN IF NOT EXISTS `proveedor_id` BIGINT UNSIGNED NULL
    COMMENT 'FK al catálogo de proveedores'
    AFTER `requisicion_id`;

ALTER TABLE `ordenes_compra`
  ADD CONSTRAINT `ordenes_compra_proveedor_id_foreign`
    FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL;
