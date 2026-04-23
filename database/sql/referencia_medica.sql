-- ============================================================
-- Referencia / Contrarreferencia — Departamento Médico (MED)
-- Traslado a otro nivel de atención (urgencias / derivaciones)
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE referencias_medicas (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id              BIGINT UNSIGNED NOT NULL,
    admission_id            BIGINT UNSIGNED NULL,
    medico_id               BIGINT UNSIGNED NOT NULL,
    cedula_profesional      VARCHAR(30)     NULL,

    tipo                    ENUM('referencia','contrarreferencia') NOT NULL DEFAULT 'referencia',
    es_urgencia             TINYINT(1)      NOT NULL DEFAULT 0,
    fecha                   DATETIME        NOT NULL,

    -- Motivo y diagnóstico
    motivo_envio            TEXT            NOT NULL,
    diagnostico             TEXT            NULL,

    -- Establecimiento receptor / emisor
    establecimiento_nombre  VARCHAR(200)    NULL,
    establecimiento_domicilio TEXT          NULL,

    -- Personal que realiza el traslado
    nombre_traslado         VARCHAR(150)    NULL,
    cargo_traslado          VARCHAR(100)    NULL,

    -- Estado clínico e indicaciones
    condicion_paciente      TEXT            NULL,
    indicaciones            TEXT            NULL,
    observaciones           TEXT            NULL,

    created_at              TIMESTAMP       NULL,
    updated_at              TIMESTAMP       NULL,

    CONSTRAINT fk_ref_patient   FOREIGN KEY (patient_id)   REFERENCES patients(id),
    CONSTRAINT fk_ref_medico    FOREIGN KEY (medico_id)    REFERENCES users(id),
    CONSTRAINT fk_ref_admission FOREIGN KEY (admission_id) REFERENCES admissions(id) ON DELETE SET NULL,

    INDEX idx_ref_patient   (patient_id),
    INDEX idx_ref_fecha     (fecha)
);
