-- Feature/RH-IncidenciasPermisos
-- Ejecutar manualmente en DBeaver

CREATE TABLE incidencias (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  personal_id VARCHAR(36) NOT NULL,
  tipo ENUM('retardo','falta_justificada','falta_injustificada','ausencia_temporal') NOT NULL,
  fecha DATE NOT NULL,
  descripcion TEXT NULL,
  registrado_por VARCHAR(36) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_inc_personal (personal_id),
  KEY idx_inc_fecha (fecha),
  CONSTRAINT fk_inc_personal FOREIGN KEY (personal_id) REFERENCES personal(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permisos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  personal_id VARCHAR(36) NOT NULL,
  tipo ENUM('permiso_economico','permiso_medico','vacaciones','licencia_sin_goce','otro') NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NOT NULL,
  dias_solicitados INT UNSIGNED NOT NULL,
  motivo TEXT NOT NULL,
  estatus ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
  aprobado_por VARCHAR(36) NULL,
  aprobado_en TIMESTAMP NULL,
  nota_rechazo TEXT NULL,
  solicitado_por VARCHAR(36) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_perm_personal (personal_id),
  KEY idx_perm_estatus (estatus),
  CONSTRAINT fk_perm_personal FOREIGN KEY (personal_id) REFERENCES personal(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
