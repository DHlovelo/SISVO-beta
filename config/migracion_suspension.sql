-- =====================================================================
-- MIGRACION: Sistema de Suspension de Cuentas con Apelaciones
-- Ejecutar en phpMyAdmin contra la base de datos: sisvo
-- =====================================================================

-- 1. Agregar columna de suspensión a nuevo_usu (seguro si no existe)
ALTER TABLE nuevo_usu
    ADD COLUMN IF NOT EXISTS suspendido_hasta DATETIME NULL
        COMMENT 'Fecha-hora hasta la cual la cuenta está suspendida. NULL = sin suspensión.';

-- 2. Crear tabla de apelaciones
CREATE TABLE IF NOT EXISTS suspension_apelaciones (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    usuario_ci    VARCHAR(20) NOT NULL,
    motivo        TEXT NOT NULL,
    creado_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado        ENUM('pendiente','resuelta','rechazada') NOT NULL DEFAULT 'pendiente',
    respuesta_admin TEXT NULL COMMENT 'Respuesta del administrador a la apelación',
    revisado_en   DATETIME NULL,
    CONSTRAINT fk_apelacion_usuario
        FOREIGN KEY (usuario_ci) REFERENCES nuevo_usu(CI_usu)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Apelaciones enviadas por usuarios suspendidos';
