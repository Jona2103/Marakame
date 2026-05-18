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


-- ── 3. VERIFICACIÓN: confirmar que ya tienen EXPEDIENTE ──
SELECT
    p.folio,
    CONCAT(p.first_name, ' ', p.last_name) AS nombre,
    pac.id_paciente,
    e.UUID                                 AS expediente_uuid,
    e.STATUS_ATENCION
FROM patients p
JOIN pacientes pac ON pac.id_aspirante = p.id_aspirante
JOIN EXPEDIENTE e  ON e.ID_PACIENTE_FK = pac.id_paciente
WHERE p.id_aspirante IS NOT NULL
ORDER BY p.created_at DESC;
