-- Feature/RH-NominaArchivo
-- Reemplaza captura manual por carga de archivo generado por Nomipaq
-- Ejecutar manualmente en DBeaver

ALTER TABLE nomina
  ADD COLUMN archivo_nomina VARCHAR(500) NULL AFTER folio_nomina,
  ADD COLUMN nombre_archivo VARCHAR(255) NULL AFTER archivo_nomina;
