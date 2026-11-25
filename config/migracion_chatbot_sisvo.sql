-- Migración de tablas para Chatbot, Mantenimiento y Estadísticas de SISVO
CREATE DATABASE IF NOT EXISTS `sisvov_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sisvov_db`;

-- Tabla de seguimiento de consultas al chatbot (para estadísticas en Admin)
CREATE TABLE IF NOT EXISTS `chatbot_consultas` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `session_id` VARCHAR(64) NOT NULL,
    `ci_usuario` VARCHAR(30) NULL DEFAULT NULL,
    `mensaje` VARCHAR(500) NOT NULL,
    `respuesta` TEXT NOT NULL,
    `fuente` VARCHAR(40) NOT NULL DEFAULT 'n8n',
    `motor` VARCHAR(30) NOT NULL DEFAULT 'n8n',
    `fecha` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_chatbot_fecha` (`fecha`),
    KEY `idx_chatbot_fuente` (`fuente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ampliar reportes_mantenimiento con referencia opcional al usuario autenticado
ALTER TABLE `reportes_mantenimiento`
    ADD COLUMN IF NOT EXISTS `ci_usuario` VARCHAR(30) NULL DEFAULT NULL AFTER `id_reporte`,
    ADD COLUMN IF NOT EXISTS `nombre_usuario` VARCHAR(150) NULL DEFAULT NULL AFTER `ci_usuario`;

-- Actualizar marca visible en respuestas del chatbot a SISVO y añadir palabras clave con "sisvo"
UPDATE `chatbot_conocimiento`
SET
    `pregunta` = REPLACE(`pregunta`, 'SISVOV', 'SISVO'),
    `respuesta` = REPLACE(REPLACE(`respuesta`, 'SISVOV Assistant', 'Asistente SISVO'), 'SISVOV', 'SISVO'),
    `palabras_clave` = TRIM(BOTH ',' FROM CONCAT_WS(',', NULLIF(`palabras_clave`, ''),
        CASE
            WHEN LOWER(`palabras_clave`) LIKE '%sisvov%' AND LOWER(`palabras_clave`) NOT LIKE '%sisvo,%'
            THEN REPLACE(LOWER(`palabras_clave`), 'sisvov', 'sisvo')
            ELSE NULL
        END
    ))
WHERE `pregunta` LIKE '%SISVOV%' OR `respuesta` LIKE '%SISVOV%' OR `palabras_clave` LIKE '%sisvov%';
