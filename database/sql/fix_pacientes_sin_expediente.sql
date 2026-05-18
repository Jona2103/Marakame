-- ============================================================
-- FIX: Crear pacientes + EXPEDIENTE para patients que fueron
--      marcados como aptos en valoración médica pero no tienen
--      registros en el sistema clínico español.
--
-- Ejecutar en DBeaver. Revisar el SELECT de diagnóstico primero
-- antes de correr el bloque de INSERT.
-- ============================================================

-- ── 1. DIAGNÓSTICO: ver qué patients no tienen pacientes español ──
SELECT
    p.id           AS patient_id,
    p.folio,
    p.first_name,
    p.last_name,
    p.id_aspirante,
    p.status,
    p.created_at
FROM patients p
LEFT JOIN pacientes pac ON pac.id_aspirante = p.id_aspirante
WHERE p.id_aspirante IS NOT NULL
  AND pac.id_paciente IS NULL
ORDER BY p.created_at DESC;


-- ── 2. FIX: Insertar pacientes + EXPEDIENTE para cada caso ──
--
-- Este bloque usa un procedimiento anónimo para iterar sobre
-- todos los patients que necesitan el registro español.
-- Si solo es uno o dos casos, puedes correr el INSERT directo
-- del bloque 3 abajo.

DELIMITER $$

BEGIN NOT ATOMIC
    DECLARE v_id_aspirante  CHAR(36);
    DECLARE v_id_paciente   CHAR(36);
    DECLARE v_exp_uuid      CHAR(36);
    DECLARE done            INT DEFAULT 0;

    DECLARE cur CURSOR FOR
        SELECT p.id_aspirante
        FROM patients p
        LEFT JOIN pacientes pac ON pac.id_aspirante = p.id_aspirante
        WHERE p.id_aspirante IS NOT NULL
          AND pac.id_paciente IS NULL;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    OPEN cur;
    read_loop: LOOP
        FETCH cur INTO v_id_aspirante;
        IF done THEN LEAVE read_loop; END IF;

        SET v_id_paciente = UUID();
        SET v_exp_uuid    = UUID();

        INSERT INTO pacientes (
            id_paciente, id_aspirante, fecha_de_ingreso,
            fecha_de_egreso, tipo_de_ingreso, status, created_at
        ) VALUES (
            v_id_paciente, v_id_aspirante, CURDATE(),
            NULL, 'Valoración Médica', 'activo', NOW()
        );

        INSERT INTO EXPEDIENTE (
            UUID, ID_PACIENTE_FK, FECHA_APERTURA,
            STATUS, STATUS_ATENCION, ORIGEN, TIEMPO_ESPERA_MIN
        ) VALUES (
            v_exp_uuid, v_id_paciente, NOW(),
            'abierto', 'en_espera', 'Admisiones', 0
        );

    END LOOP;
    CLOSE cur;
END$$

DELIMITER ;


-- ── 3. FIX: Crear Admission activa para patients que no tienen una ──
--
-- admitted_by es FK bigint a users.id, pero el sistema usa `usuarios` (UUID).
-- Se hace nullable primero para poder insertar; el valor real se asigna por app.

ALTER TABLE admissions MODIFY admitted_by BIGINT UNSIGNED NULL;

INSERT INTO admissions (patient_id, admitted_by, author_role, admission_date, admission_type, status, admission_reason, created_at, updated_at)
SELECT
    p.id                                        AS patient_id,
    NULL                                        AS admitted_by,
    'doctor'                                    AS author_role,
    COALESCE(vm.fecha_hora, NOW())              AS admission_date,
    'voluntary'                                 AS admission_type,
    'active'                                    AS status,
    COALESCE(vm.diagnostico, 'Ingreso por valoración médica') AS admission_reason,
    NOW()                                       AS created_at,
    NOW()                                       AS updated_at
FROM patients p
JOIN valoraciones_medicas vm ON vm.patient_id = p.id
                          AND vm.apto = 1
LEFT JOIN admissions a ON a.patient_id = p.id
                      AND a.status = 'active'
                      AND a.deleted_at IS NULL
WHERE a.id IS NULL
  AND vm.id = (
      SELECT MAX(vm2.id) FROM valoraciones_medicas vm2
      WHERE vm2.patient_id = p.id AND vm2.apto = 1
  );


-- ── 4. VERIFICACIÓN FINAL ──
SELECT
    p.folio,
    CONCAT(p.first_name, ' ', p.last_name)  AS nombre,
    pac.id_paciente                          AS paciente_es,
    e.UUID                                   AS expediente_uuid,
    e.STATUS_ATENCION,
    a.id                                     AS admission_id,
    a.status                                 AS admission_status
FROM patients p
LEFT JOIN pacientes pac ON pac.id_aspirante = p.id_aspirante
LEFT JOIN EXPEDIENTE e  ON e.ID_PACIENTE_FK = pac.id_paciente
LEFT JOIN admissions a  ON a.patient_id = p.id AND a.status = 'active' AND a.deleted_at IS NULL
WHERE p.id_aspirante IS NOT NULL
ORDER BY p.created_at DESC;
