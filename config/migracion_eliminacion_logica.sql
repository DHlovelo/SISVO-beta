-- =====================================================================
-- SISVOX - Migración para Eliminación Lógica (activo / inactivo)
-- Base de datos: sisvo
-- =====================================================================

USE sisvo;

ALTER TABLE `instituciones`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE `becas`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE `convocatorias`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE `institucion_anuncios`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE `carreras`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE `directorio_instituciones`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1;
