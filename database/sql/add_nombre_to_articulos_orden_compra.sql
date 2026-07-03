-- Agrega la columna nombre a articulos_orden_compra para conservar el nombre_producto
-- de la requisicion origen. Ejecutar via DBeaver contra la BD de produccion.

ALTER TABLE articulos_orden_compra
    ADD COLUMN nombre VARCHAR(255) NULL AFTER descripcion;

