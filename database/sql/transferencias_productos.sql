-- Feature/RM-TransferenciaProductos
-- Ejecutar manualmente en DBeaver

-- Ampliar enum de movimientos_inventario para incluir 'transferencia'
ALTER TABLE movimientos_inventario
    MODIFY COLUMN tipo_movimiento ENUM('entrada','salida','ajuste','transferencia') NOT NULL;

-- Tabla de transferencias de productos entre áreas
CREATE TABLE IF NOT EXISTS transferencias_productos (
    id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    folio         VARCHAR(20)     NOT NULL,
    inventario_id BIGINT UNSIGNED NOT NULL,
    area_origen   VARCHAR(100)    NOT NULL,
    area_destino  VARCHAR(100)    NOT NULL,
    cantidad      INT UNSIGNED    NOT NULL,
    motivo        TEXT            NOT NULL,
    estatus       ENUM('pendiente','completada','rechazada') NOT NULL DEFAULT 'pendiente',
    solicitado_por BIGINT UNSIGNED NOT NULL,
    atendido_por   BIGINT UNSIGNED NULL,
    notas_respuesta TEXT          NULL,
    created_at    TIMESTAMP       NULL,
    updated_at    TIMESTAMP       NULL,
    PRIMARY KEY (id),
    UNIQUE KEY transferencias_productos_folio_unique (folio),
    KEY idx_tp_inventario (inventario_id),
    KEY idx_tp_estatus    (estatus),
    CONSTRAINT fk_tp_inventario FOREIGN KEY (inventario_id) REFERENCES inventario(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
