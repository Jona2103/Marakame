-- ============================================================
-- Registro de Medicamento Controlado — Departamento Médico (MED)
-- Protocolo de desintoxicación — control estricto de suministro
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE medicamentos_controlados (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id          BIGINT UNSIGNED NOT NULL,
    admission_id        BIGINT UNSIGNED NULL,
    registrado_por      BIGINT UNSIGNED NOT NULL,   -- usuario que registra (auth)

    fecha               DATE            NOT NULL,
    hora                TIME            NOT NULL,

    medicamento         VARCHAR(150)    NOT NULL,
    clave               TINYINT UNSIGNED NOT NULL,
    -- 1 = PROTOCOLO (protocolo de desintoxicación)
    -- 2 = STOCK     (inventario del instituto)
    -- 3 = SSN       (Sistema de Salud Nacional)
    -- 4 = PACIENTE  (medicamento propio del paciente)
    -- 5 = DONADO

    presentacion        VARCHAR(100)    NULL,        -- tableta, ampolleta, jarabe, etc.
    cantidad            DECIMAL(8,2)    NOT NULL,
    unidad_cantidad     VARCHAR(30)     NULL,        -- mg, ml, tabletas, ampolletas
    via_administracion  VARCHAR(50)     NULL,        -- VO, IV, IM, SC, SL, INH, TPC

    nombre_autorizo     VARCHAR(150)    NULL,        -- quien autorizó (texto libre)
    nombre_administro   VARCHAR(150)    NULL,        -- quien administró (texto libre)
    observaciones       TEXT            NULL,

    created_at          TIMESTAMP       NULL,
    updated_at          TIMESTAMP       NULL,

    CONSTRAINT fk_mc_patient    FOREIGN KEY (patient_id)    REFERENCES patients(id),
    CONSTRAINT fk_mc_registrado FOREIGN KEY (registrado_por) REFERENCES users(id),
    CONSTRAINT fk_mc_admission  FOREIGN KEY (admission_id)  REFERENCES admissions(id) ON DELETE SET NULL,

    INDEX idx_mc_patient   (patient_id),
    INDEX idx_mc_fecha     (fecha),
    INDEX idx_mc_admission (admission_id)
);
