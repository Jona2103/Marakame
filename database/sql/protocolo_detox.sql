-- ============================================================
-- Protocolo de Desintoxicación — Departamento Médico (MED)
-- NOM-028-SSA2: monitoreo de signos vitales durante las primeras 24 hrs
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE protocolos_desintoxicacion (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admission_id            BIGINT UNSIGNED NOT NULL,
    patient_id              BIGINT UNSIGNED NOT NULL,
    creado_por              VARCHAR(36)     NOT NULL,   -- id_usuario (UUID)

    unidad                  ENUM('dtox','unidad1_hombres','unidad2_mujeres')
                            NOT NULL DEFAULT 'dtox',
    cama                    VARCHAR(20)     NULL,

    inicio_detox            DATETIME        NOT NULL,
    fin_detox               DATETIME        NULL,

    estado                  ENUM('activo','completado','complicado','transferido')
                            NOT NULL DEFAULT 'activo',

    -- Sustancias de consumo activo (JSON array de claves)
    -- Ej: ["alcohol","cocaina","bzd"]
    sustancias              JSON            NULL,

    -- Protocolo de nicotina
    nicotina_contrato       TINYINT(1)      NOT NULL DEFAULT 0,
    nicotina_contrato_fecha DATE            NULL,

    observaciones_ingreso   TEXT            NULL,
    observaciones_egreso    TEXT            NULL,

    created_at              TIMESTAMP       NULL,
    updated_at              TIMESTAMP       NULL,

    CONSTRAINT fk_pdetox_admission FOREIGN KEY (admission_id) REFERENCES admissions(id),
    CONSTRAINT fk_pdetox_patient   FOREIGN KEY (patient_id)   REFERENCES patients(id),

    INDEX idx_pdetox_admission (admission_id),
    INDEX idx_pdetox_patient   (patient_id),
    INDEX idx_pdetox_estado    (estado),
    INDEX idx_pdetox_inicio    (inicio_detox)
);

-- Vincular signos vitales al protocolo de desintoxicación
ALTER TABLE vital_signs
    ADD COLUMN protocolo_detox_id BIGINT UNSIGNED NULL AFTER patient_id,
    ADD INDEX idx_vs_detox (protocolo_detox_id),
    ADD CONSTRAINT fk_vs_detox FOREIGN KEY (protocolo_detox_id)
        REFERENCES protocolos_desintoxicacion(id) ON DELETE SET NULL;

-- Vincular medicamentos al protocolo de desintoxicación
ALTER TABLE medicamentos_controlados
    ADD COLUMN protocolo_detox_id BIGINT UNSIGNED NULL AFTER admission_id,
    ADD INDEX idx_mc_detox (protocolo_detox_id),
    ADD CONSTRAINT fk_mc_detox FOREIGN KEY (protocolo_detox_id)
        REFERENCES protocolos_desintoxicacion(id) ON DELETE SET NULL;
