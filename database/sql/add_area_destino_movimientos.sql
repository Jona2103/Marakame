-- Fix/RM-AreaDestinoMovimiento
-- Agrega área de destino a movimientos de salida en el Kardex
-- Ejecutar manualmente en DBeaver

ALTER TABLE movimientos_inventario
    ADD COLUMN area_destino VARCHAR(100) NULL COMMENT 'Área que recibe el producto (solo aplica para salidas directas)'
    AFTER notas;
