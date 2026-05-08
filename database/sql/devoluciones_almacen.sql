-- Feature/RM-Devoluciones
-- Ejecutar manualmente en DBeaver

-- Vincular artículo recibido con el registro de inventario (para trazabilidad de devoluciones)
ALTER TABLE articulos_recepcion
    ADD COLUMN inventario_id     BIGINT UNSIGNED NULL AFTER articulo_orden_compra_id,
    ADD COLUMN tipo_devolucion   ENUM('temporal','total') NULL AFTER nota_rechazo,
    ADD COLUMN devolucion_en     DATETIME NULL AFTER tipo_devolucion,
    ADD CONSTRAINT fk_art_rec_inventario
        FOREIGN KEY (inventario_id) REFERENCES inventario(id);

-- Monto real a pagar tras ajuste por artículos rechazados o devueltos
ALTER TABLE recepciones_almacen
    ADD COLUMN monto_ajustado DECIMAL(14,2) NULL AFTER monto_factura;
