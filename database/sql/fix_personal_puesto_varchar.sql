-- Fix: convierte la columna `puesto` de ENUM a VARCHAR(60)
-- Ejecutar en DBeaver contra NubeMarakame
-- Fecha: 2026-04-30

ALTER TABLE `personal`
  MODIFY COLUMN `puesto` VARCHAR(60) NOT NULL;
