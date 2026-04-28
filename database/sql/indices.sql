-- =============================================================
-- MK-Clinical — Script de Índices
-- Ejecutar en DBeaver contra la base de datos de producción.
-- Las tablas del subsistema inglés (Apr 5) ya tienen buenos
-- índices; este script cubre los huecos detectados.
-- =============================================================


-- -------------------------------------------------------------
-- MÓDULO FINANCIERO (Alta prioridad — rutas activas)
-- -------------------------------------------------------------

-- articulos_requisicion: sin índice en FK principal
CREATE INDEX idx_art_req_requisicion ON articulos_requisicion (requisicion_id);

-- articulos_orden_compra: sin índices en FKs
CREATE INDEX idx_art_oc_orden       ON articulos_orden_compra (orden_compra_id);
CREATE INDEX idx_art_oc_articulo_req ON articulos_orden_compra (articulo_requisicion_id);

-- cotizaciones: sin índices
CREATE INDEX idx_cotiz_orden        ON cotizaciones (orden_compra_id);
CREATE INDEX idx_cotiz_seleccionada ON cotizaciones (es_seleccionada);

-- articulos_recepcion: sin índices en FKs
CREATE INDEX idx_art_rec_recepcion  ON articulos_recepcion (recepcion_almacen_id);
CREATE INDEX idx_art_rec_articulo_oc ON articulos_recepcion (articulo_orden_compra_id);

-- transferencias_bancarias: solo tiene estatus, faltan FKs y fecha
CREATE INDEX idx_transf_fecha       ON transferencias_bancarias (fecha_transferencia);
CREATE INDEX idx_transf_recepcion   ON transferencias_bancarias (recepcion_almacen_id);
CREATE INDEX idx_transf_orden       ON transferencias_bancarias (orden_compra_id);
CREATE INDEX idx_transf_requisicion ON transferencias_bancarias (requisicion_id);

-- facturas_globales: falta estatus y fecha
CREATE INDEX idx_facturas_estatus   ON facturas_globales (estatus);
CREATE INDEX idx_facturas_fecha     ON facturas_globales (fecha_emision);

-- nomina: falta índice en empleado
CREATE INDEX idx_nomina_empleado    ON nomina (empleado_id);


-- -------------------------------------------------------------
-- SUBSISTEMA ESPAÑOL — ADMISIONES (Media prioridad)
-- -------------------------------------------------------------

-- citas: sin ningún índice (tabla de agenda, consultas frecuentes)
CREATE INDEX idx_citas_paciente     ON citas (id_paciente);
CREATE INDEX idx_citas_profesional  ON citas (id_profesional);
CREATE INDEX idx_citas_fecha        ON citas (fecha_hora);
CREATE INDEX idx_citas_status       ON citas (status);

-- registro_llamada: sin ningún índice
CREATE INDEX idx_llamada_fecha      ON registro_llamada (fecha);
CREATE INDEX idx_llamada_status     ON registro_llamada (status);
CREATE INDEX idx_llamada_solicitante ON registro_llamada (id_solicitante);
CREATE INDEX idx_llamada_aspirante  ON registro_llamada (id_aspirante);
CREATE INDEX idx_llamada_ingreso    ON registro_llamada (posible_ingreso);

-- persona: sin ningún índice (búsquedas por nombre)
CREATE INDEX idx_persona_llamada    ON persona (id_llamada);
CREATE INDEX idx_persona_nombre     ON persona (nombre);

-- solicitante: FK sin índice
CREATE INDEX idx_solicitante_persona ON solicitante (id_persona);

-- aspirante: FKs sin índice
CREATE INDEX idx_aspirante_persona     ON aspirante (id_persona);
CREATE INDEX idx_aspirante_solicitante ON aspirante (id_solicitante);

-- pacientes (español): sin ningún índice
CREATE INDEX idx_pacientes_aspirante ON pacientes (id_aspirante);
CREATE INDEX idx_pacientes_status    ON pacientes (status);
CREATE INDEX idx_pacientes_ingreso   ON pacientes (fecha_de_ingreso);

-- ocupacion: FKs sin índice
CREATE INDEX idx_ocupacion_paciente  ON ocupacion (id_paciente);
CREATE INDEX idx_ocupacion_cama      ON ocupacion (id_cama);

-- camas: FK sin índice
CREATE INDEX idx_camas_dormitorio    ON camas (id_dormitorio);

-- visitas: FK sin índice
CREATE INDEX idx_visitas_paciente    ON visitas (id_paciente);


-- -------------------------------------------------------------
-- SUBSISTEMA SOCIOECONÓMICO (Media prioridad)
-- -------------------------------------------------------------

-- socioeconomico: tabla grande, sin ningún índice
CREATE INDEX idx_socio_solicitante  ON socioeconomico (id_solicitante);
CREATE INDEX idx_socio_paciente     ON socioeconomico (id_paciente);

-- familia: FK sin índice
CREATE INDEX idx_familia_socio      ON familia (id_socioeconomico);

-- vehiculos: FK sin índice
CREATE INDEX idx_vehiculos_socio    ON vehiculos (id_socioeconomico);

-- referencias: FK sin índice
CREATE INDEX idx_referencias_socio  ON referencias (id_socioeconomico);


-- -------------------------------------------------------------
-- PERSONAL / RH (Baja prioridad — tabla pequeña)
-- -------------------------------------------------------------

-- personal: FK sin índice, búsquedas por área/puesto
CREATE INDEX idx_personal_usuario   ON personal (id_usuario);
CREATE INDEX idx_personal_puesto    ON personal (puesto);

-- usuarios (español): búsquedas por correo en login
CREATE UNIQUE INDEX idx_usuarios_correo ON usuarios (correo);
