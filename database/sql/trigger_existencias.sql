-- Feature/RM-FormulaExistencias
-- Fórmula: Existencias = Existencias + Compras + Entradas - Salidas
-- Ejecutar manualmente en DBeaver

DELIMITER $$

DROP TRIGGER IF EXISTS trg_inventario_stock_update$$

CREATE TRIGGER trg_inventario_stock_update
AFTER INSERT ON movimientos_inventario
FOR EACH ROW
BEGIN
    IF NEW.tipo_movimiento = 'entrada' THEN
        UPDATE inventario
           SET stock_actual = stock_actual + NEW.cantidad
         WHERE id = NEW.inventario_id;
    ELSEIF NEW.tipo_movimiento = 'salida' THEN
        UPDATE inventario
           SET stock_actual = stock_actual - NEW.cantidad
         WHERE id = NEW.inventario_id;
    ELSEIF NEW.tipo_movimiento = 'ajuste' THEN
        -- cantidad almacena el nivel absoluto deseado
        UPDATE inventario
           SET stock_actual = NEW.cantidad
         WHERE id = NEW.inventario_id;
    END IF;
    -- 'transferencia' no altera stock_actual (movimiento interno entre áreas)
END$$

DELIMITER ;
