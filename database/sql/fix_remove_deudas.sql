-- ============================================================================
-- MK-Clinical — Reversar módulo Deudas y ajustar Conciliación
-- Script SQL para ejecutar en DBeaver
-- Fecha: 2026-04-22
-- ============================================================================
-- IMPORTANTE: Ejecutar en orden. Verificar que no existan registros en deudas
-- antes de eliminar la tabla. Si ya se ejecutó deudas_conciliacion_suministros.sql
-- correr este script completo. Si no, omitir los bloques marcados con (*).
-- ============================================================================

-- ============================================================================
-- 1. (*) Desactivar FK checks temporalmente para evitar errores de orden
-- ============================================================================
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================================
-- 2. (*) Quitar FK y columna deuda_id de receipts
--    (solo si se ejecutó el ALTER del script anterior)
-- ============================================================================
ALTER TABLE `receipts`
  DROP FOREIGN KEY IF EXISTS `receipts_deuda_id_foreign`;

ALTER TABLE `receipts`
  DROP COLUMN IF EXISTS `deuda_id`;

-- ============================================================================
-- 3. (*) Eliminar tabla deudas
-- ============================================================================
DROP TABLE IF EXISTS `deudas`;

-- ============================================================================
-- 4. Ajustar ENUM de movimientos_bancarios — quitar 'retiro'
--    Los retiros a proveedores se registran en transferencias_bancarias,
--    no en movimientos_bancarios. Solo se permiten depósitos, comisiones y otros.
-- ============================================================================
ALTER TABLE `movimientos_bancarios`
  MODIFY COLUMN `tipo` ENUM('deposito','comision','otro') NOT NULL DEFAULT 'deposito';

-- Limpiar cualquier registro tipo 'retiro' que haya sido creado antes del fix
-- (se convierte a 'otro' para no perder el registro histórico)
UPDATE `movimientos_bancarios`
  SET `tipo` = 'otro'
  WHERE `tipo` = 'retiro';

-- ============================================================================
-- 5. Restaurar FK checks
-- ============================================================================
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- FIN DEL SCRIPT
-- ============================================================================
