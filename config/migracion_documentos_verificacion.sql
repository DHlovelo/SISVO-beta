-- =====================================================================
-- SISVOX - Migración para documentos de verificación de usuarios e instituciones
-- Base de datos: sisvo
-- =====================================================================

USE sisvo;

ALTER TABLE `nuevo_usu`
    ADD COLUMN IF NOT EXISTS `doc_rostro_ci` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `doc_ci_anverso_reverso` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `estado_documentos` ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'aprobado';

ALTER TABLE `instituciones`
    ADD COLUMN IF NOT EXISTS `doc_seprec` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `doc_nit` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `doc_licencia_funcionamiento` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `doc_testimonio_constitucion` VARCHAR(255) DEFAULT NULL;
