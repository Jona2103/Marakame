-- ============================================================
-- Valoración Médica — Departamento Médico (MED)
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE valoraciones_medicas (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id              BIGINT UNSIGNED NOT NULL,
    id_aspirante            CHAR(36)        NULL,
    medico_id               CHAR(36)        NOT NULL,
    cedula_profesional      VARCHAR(30)     NULL,

    -- Datos del registro
    fecha_hora              DATETIME        NOT NULL,
    tipo_valoracion         ENUM('presencial','telefonica') NOT NULL DEFAULT 'presencial',

    -- Datos demográficos en el momento de la valoración
    edad                    TINYINT UNSIGNED NULL,
    sexo                    ENUM('Masculino','Femenino','Otro') NULL,
    originario              VARCHAR(100)    NULL,
    residente               VARCHAR(100)    NULL,
    escolaridad             VARCHAR(80)     NULL,
    ocupacion               VARCHAR(100)    NULL,
    estado_civil            VARCHAR(40)     NULL,

    -- Motivo y padecimiento
    motivo_consulta         TEXT            NULL,
    padecimiento_actual     TEXT            NULL,
    sintomas_generales      TEXT            NULL,
    tratamientos_previos    TEXT            NULL,

    -- Signos vitales (snapshot de la valoración inicial)
    ta_sistolica            SMALLINT UNSIGNED NULL,
    ta_diastolica           SMALLINT UNSIGNED NULL,
    frecuencia_cardiaca     SMALLINT UNSIGNED NULL,
    frecuencia_respiratoria TINYINT UNSIGNED  NULL,
    temperatura             DECIMAL(4,1)    NULL,
    peso                    DECIMAL(5,1)    NULL,
    talla                   DECIMAL(3,2)    NULL,

    -- Exploración física y examen mental
    exploracion_fisica      TEXT            NULL,
    examen_mental           TEXT            NULL,   -- JSON: {orientacion, lenguaje, afecto, pensamiento, ...}

    -- Diagnóstico y resolución
    diagnostico             TEXT            NULL,
    pronostico              TEXT            NULL,
    tratamiento_sugerido    TEXT            NULL,
    observaciones           TEXT            NULL,
    apto                    TINYINT(1)      NULL,   -- 1=apto, 0=no apto, NULL=pendiente

    created_at              TIMESTAMP       NULL,
    updated_at              TIMESTAMP       NULL,

    CONSTRAINT fk_valmed_patient FOREIGN KEY (patient_id) REFERENCES patients(id),
    CONSTRAINT fk_valmed_medico  FOREIGN KEY (medico_id)  REFERENCES usuarios(id_usuario),

    INDEX idx_valmed_patient (patient_id),
    INDEX idx_valmed_medico  (medico_id),
    INDEX idx_valmed_fecha   (fecha_hora)
);

-- Seguimientos médicos posteriores (bloques iterativos del formato)
CREATE TABLE seguimientos_valoracion (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    valoracion_id   BIGINT UNSIGNED NOT NULL,
    medico_id       CHAR(36)        NOT NULL,
    fecha           DATETIME        NOT NULL,
    observaciones   TEXT            NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_segval_valoracion FOREIGN KEY (valoracion_id) REFERENCES valoraciones_medicas(id) ON DELETE CASCADE,
    CONSTRAINT fk_segval_medico     FOREIGN KEY (medico_id)     REFERENCES usuarios(id_usuario),

    INDEX idx_segval_valoracion (valoracion_id)
);
