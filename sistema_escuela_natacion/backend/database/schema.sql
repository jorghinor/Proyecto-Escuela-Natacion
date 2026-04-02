SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS roles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS usuarios (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verificado_en TIMESTAMP NULL,
  telefono VARCHAR(30) NULL,
  password VARCHAR(255) NOT NULL,
  rol_id BIGINT UNSIGNED NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  ultimo_acceso TIMESTAMP NULL,
  remember_token VARCHAR(100) NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
  email VARCHAR(255) NOT NULL PRIMARY KEY,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sessions (
  id VARCHAR(255) NOT NULL PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  KEY sessions_user_id_index (user_id),
  KEY sessions_last_activity_index (last_activity)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cache (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` BIGINT NOT NULL,
  KEY cache_expiration_index (`expiration`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cache_locks (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` BIGINT NOT NULL,
  KEY cache_locks_expiration_index (`expiration`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  queue VARCHAR(255) NOT NULL,
  payload LONGTEXT NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL,
  reserved_at INT UNSIGNED NULL,
  available_at INT UNSIGNED NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  KEY jobs_queue_index (queue)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS job_batches (
  id VARCHAR(255) NOT NULL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  total_jobs INT NOT NULL,
  pending_jobs INT NOT NULL,
  failed_jobs INT NOT NULL,
  failed_job_ids LONGTEXT NOT NULL,
  options MEDIUMTEXT NULL,
  cancelled_at INT NULL,
  created_at INT NOT NULL,
  finished_at INT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS failed_jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  uuid VARCHAR(255) NOT NULL UNIQUE,
  `connection` TEXT NOT NULL,
  queue TEXT NOT NULL,
  payload LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  failed_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alumnos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nombres VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  documento_identidad VARCHAR(30) NULL,
  fecha_nacimiento DATE NULL,
  edad TINYINT UNSIGNED NULL,
  sexo ENUM('Masculino','Femenino','Otro') NULL,
  nivel ENUM('Inicial','Intermedio','Avanzado') NOT NULL DEFAULT 'Inicial',
  telefono VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  direccion VARCHAR(255) NULL,
  nombre_padre VARCHAR(150) NULL,
  telefono_padre VARCHAR(30) NULL,
  email_padre VARCHAR(150) NULL,
  observaciones TEXT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY alumnos_documento_identidad_index (documento_identidad),
  KEY alumnos_email_index (email),
  KEY alumnos_email_padre_index (email_padre)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS profesores (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nombres VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  telefono VARCHAR(30) NULL,
  email VARCHAR(150) NULL UNIQUE,
  especialidad VARCHAR(120) NULL,
  fecha_ingreso DATE NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  observaciones TEXT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ayudantes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nombres VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  telefono VARCHAR(30) NULL,
  email VARCHAR(150) NULL UNIQUE,
  fecha_ingreso DATE NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  observaciones TEXT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS modulos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT NULL,
  total_clases SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  clases_por_semana TINYINT UNSIGNED NOT NULL DEFAULT 5,
  semanas TINYINT UNSIGNED NOT NULL DEFAULT 4,
  duracion_minutos SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY modulos_nombre_index (nombre)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS horarios (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  dia_semana ENUM('Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo') NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fin TIME NOT NULL,
  cupo_maximo SMALLINT UNSIGNED NOT NULL DEFAULT 25,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  observaciones TEXT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY horarios_dia_semana_index (dia_semana),
  KEY horarios_dia_semana_hora_inicio_index (dia_semana, hora_inicio)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS horario_ayudante (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  horario_id BIGINT UNSIGNED NOT NULL,
  ayudante_id BIGINT UNSIGNED NOT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY horario_ayudante_unique (horario_id, ayudante_id),
  CONSTRAINT fk_horario_ayudante_horario FOREIGN KEY (horario_id) REFERENCES horarios(id) ON DELETE RESTRICT,
  CONSTRAINT fk_horario_ayudante_ayudante FOREIGN KEY (ayudante_id) REFERENCES ayudantes(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inscripciones (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  alumno_id BIGINT UNSIGNED NOT NULL,
  modulo_id BIGINT UNSIGNED NOT NULL,
  horario_id BIGINT UNSIGNED NOT NULL,
  profesor_id BIGINT UNSIGNED NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NOT NULL,
  clases_totales SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  clases_restantes SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  estado ENUM('Activo','Finalizado','Cancelado') NOT NULL DEFAULT 'Activo',
  recepcionista_id BIGINT UNSIGNED NOT NULL,
  observacion TEXT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY inscripciones_estado_fecha_inicio_index (estado, fecha_inicio),
  CONSTRAINT fk_inscripciones_alumno FOREIGN KEY (alumno_id) REFERENCES alumnos(id) ON DELETE RESTRICT,
  CONSTRAINT fk_inscripciones_modulo FOREIGN KEY (modulo_id) REFERENCES modulos(id) ON DELETE RESTRICT,
  CONSTRAINT fk_inscripciones_horario FOREIGN KEY (horario_id) REFERENCES horarios(id) ON DELETE RESTRICT,
  CONSTRAINT fk_inscripciones_profesor FOREIGN KEY (profesor_id) REFERENCES profesores(id) ON DELETE RESTRICT,
  CONSTRAINT fk_inscripciones_recepcionista FOREIGN KEY (recepcionista_id) REFERENCES usuarios(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS asistencias (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  inscripcion_id BIGINT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  asistio TINYINT(1) NOT NULL DEFAULT 0,
  observacion TEXT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY asistencias_inscripcion_fecha_unique (inscripcion_id, fecha),
  CONSTRAINT fk_asistencias_inscripcion FOREIGN KEY (inscripcion_id) REFERENCES inscripciones(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS calendario_clases (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  inscripcion_id BIGINT UNSIGNED NOT NULL,
  fecha_clase DATE NOT NULL,
  estado ENUM('Programada','Dictada','Cancelada') NOT NULL DEFAULT 'Programada',
  asistencia_id BIGINT UNSIGNED NULL,
  observacion TEXT NULL,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY calendario_clases_unique (inscripcion_id, fecha_clase),
  CONSTRAINT fk_calendario_inscripcion FOREIGN KEY (inscripcion_id) REFERENCES inscripciones(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pagos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  inscripcion_id BIGINT UNSIGNED NOT NULL,
  recepcionista_id BIGINT UNSIGNED NOT NULL,
  monto_total DECIMAL(10,2) NOT NULL,
  monto_pagado DECIMAL(10,2) NOT NULL,
  fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  metodo_pago ENUM('Efectivo','Tarjeta','Transferencia') NOT NULL,
  estado_pago ENUM('Completado','Pendiente','Parcial') NOT NULL,
  numero_recibo VARCHAR(20) NULL UNIQUE,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  KEY pagos_fecha_pago_index (fecha_pago),
  CONSTRAINT fk_pagos_inscripcion FOREIGN KEY (inscripcion_id) REFERENCES inscripciones(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pagos_recepcionista FOREIGN KEY (recepcionista_id) REFERENCES usuarios(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS auditoria (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  usuario_id BIGINT UNSIGNED NOT NULL,
  accion VARCHAR(255) NOT NULL,
  tabla_afectada VARCHAR(50) NULL,
  registro_id BIGINT UNSIGNED NULL,
  fecha_hora TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  ip_address VARCHAR(45) NULL,
  KEY auditoria_tabla_registro_index (tabla_afectada, registro_id),
  CONSTRAINT fk_auditoria_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alertas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  tipo ENUM('CargaHorario','Faltas','Pago','Modulo') NOT NULL,
  severidad ENUM('Baja','Media','Alta') NOT NULL DEFAULT 'Media',
  mensaje VARCHAR(255) NOT NULL,
  alumno_id BIGINT UNSIGNED NULL,
  inscripcion_id BIGINT UNSIGNED NULL,
  resuelta TINYINT(1) NOT NULL DEFAULT 0,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY alertas_tipo_resuelta_index (tipo, resuelta),
  CONSTRAINT fk_alertas_alumno FOREIGN KEY (alumno_id) REFERENCES alumnos(id) ON DELETE RESTRICT,
  CONSTRAINT fk_alertas_inscripcion FOREIGN KEY (inscripcion_id) REFERENCES inscripciones(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS migrations (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  migration VARCHAR(255) NOT NULL,
  batch INT NOT NULL
) ENGINE=InnoDB;

INSERT INTO migrations (migration, batch) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2026_03_26_035827_create_alumnos_table', 1),
  ('2026_03_26_035827_create_profesores_table', 1),
  ('2026_03_26_035827_create_modulos_table', 1),
  ('2026_03_26_035834_create_horarios_table', 1),
  ('2026_03_26_035834_create_inscripciones_table', 1),
  ('2026_03_26_035834_create_asistencias_table', 1),
  ('2026_03_26_035834_create_pagos_table', 1),
  ('2026_03_26_035840_create_auditoria_table', 1),
  ('2026_03_26_035841_create_alertas_table', 1),
  ('2026_03_26_035841_create_calendario_clases_table', 1),
  ('2026_03_26_035841_create_vista_ocupacion_horarios', 1),
  ('2026_03_26_035843_create_tr_descontar_clase_trigger', 1),
  ('2026_03_26_040245_create_ayudantes_table', 1),
  ('2026_03_26_040245_create_horario_ayudante_table', 1);

INSERT INTO roles (nombre, descripcion, creado_en, actualizado_en) VALUES
  ('Administrador', 'Acceso completo al sistema', NOW(), NOW()),
  ('Recepcionista', 'Gestion de inscripciones, asistencia y pagos', NOW(), NOW());

DROP VIEW IF EXISTS vista_ocupacion_horarios;
CREATE VIEW vista_ocupacion_horarios AS
SELECT
  h.id AS horario_id,
  h.hora_inicio,
  h.dia_semana,
  COUNT(i.id) AS total_alumnos,
  CASE
    WHEN COUNT(i.id) <= 18 THEN 'Normal'
    WHEN COUNT(i.id) BETWEEN 19 AND 24 THEN 'Alto'
    ELSE 'Saturado'
  END AS estado_carga
FROM horarios h
LEFT JOIN inscripciones i ON h.id = i.horario_id AND i.estado = 'Activo'
GROUP BY h.id;

DROP TRIGGER IF EXISTS tr_descontar_clase;
DELIMITER //
CREATE TRIGGER tr_descontar_clase
AFTER INSERT ON asistencias
FOR EACH ROW
BEGIN
  IF NEW.asistio = TRUE THEN
    UPDATE inscripciones
    SET clases_restantes = clases_restantes - 1
    WHERE id = NEW.inscripcion_id AND clases_restantes > 0;
  END IF;
END //
DELIMITER ;

SET FOREIGN_KEY_CHECKS=1;
