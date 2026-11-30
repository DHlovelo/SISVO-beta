-- Enlaza `chatbot_conocimiento` y `chatbot_consultas` al diagrama relacional completo de `sisvo`
SET NAMES utf8mb4;
USE `sisvo`;

-- 1. Asegurar clave primaria, índices y relación con `directorio_instituciones` en `chatbot_conocimiento`
ALTER TABLE `chatbot_conocimiento`
    ADD PRIMARY KEY IF NOT EXISTS (`id`),
    ADD UNIQUE KEY IF NOT EXISTS `codigo` (`codigo`);

ALTER TABLE `chatbot_conocimiento`
    MODIFY COLUMN `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    MODIFY COLUMN `id_directorio` INT(10) UNSIGNED NULL DEFAULT NULL;

ALTER TABLE `chatbot_conocimiento`
    ADD KEY IF NOT EXISTS `idx_conocimiento_directorio` (`id_directorio`),
    ADD KEY IF NOT EXISTS `idx_conocimiento_audiencia` (`audiencia`),
    ADD KEY IF NOT EXISTS `idx_conocimiento_activo_prioridad` (`activo`, `prioridad`);

UPDATE `chatbot_conocimiento` SET `id_directorio` = 1  WHERE `codigo` = 'lp26_0001';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 2  WHERE `codigo` = 'lp26_0002';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 3  WHERE `codigo` = 'lp26_0003';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 4  WHERE `codigo` = 'lp26_0004';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 5  WHERE `codigo` = 'lp26_0005';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 6  WHERE `codigo` = 'lp26_0006';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 7  WHERE `codigo` = 'lp26_0007';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 8  WHERE `codigo` = 'lp26_0008';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 9  WHERE `codigo` = 'lp26_0009';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 10 WHERE `codigo` = 'lp26_0010';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 11 WHERE `codigo` = 'lp26_0011';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 12 WHERE `codigo` = 'lp26_0012';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 13 WHERE `codigo` = 'lp26_0013';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 14 WHERE `codigo` = 'lp26_0014';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 15 WHERE `codigo` = 'lp26_0015';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 16 WHERE `codigo` = 'lp26_0016';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 17 WHERE `codigo` = 'lp26_0017';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 18 WHERE `codigo` = 'lp26_0018';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 19 WHERE `codigo` = 'lp26_0019';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 20 WHERE `codigo` = 'lp26_0020';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 21 WHERE `codigo` = 'lp26_0021';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 22 WHERE `codigo` = 'lp26_0022';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 23 WHERE `codigo` = 'lp26_0023';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 24 WHERE `codigo` = 'lp26_0024';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 25 WHERE `codigo` = 'lp26_0025';
UPDATE `chatbot_conocimiento` SET `id_directorio` = 26 WHERE `codigo` = 'lp26_0026';

ALTER TABLE `chatbot_conocimiento`
    DROP FOREIGN KEY IF EXISTS `fk_chatbot_directorio`;

ALTER TABLE `chatbot_conocimiento`
    ADD CONSTRAINT `fk_chatbot_directorio`
    FOREIGN KEY (`id_directorio`) REFERENCES `directorio_instituciones` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- 2. Enlazar `chatbot_consultas` con `nuevo_usu` y con `chatbot_conocimiento`
ALTER TABLE `chatbot_consultas`
    DROP FOREIGN KEY IF EXISTS `fk_chatbot_consultas_usuario`,
    DROP FOREIGN KEY IF EXISTS `fk_chatbot_consultas_conocimiento`;

ALTER TABLE `chatbot_consultas`
    ADD PRIMARY KEY IF NOT EXISTS (`id`);

ALTER TABLE `chatbot_consultas`
    MODIFY COLUMN `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    MODIFY COLUMN `ci_usuario` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
    MODIFY COLUMN `rol_usuario` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `id_conocimiento` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `ci_usuario`;

UPDATE `chatbot_consultas` cc
LEFT JOIN `nuevo_usu` u ON u.`CI_usu` = cc.`ci_usuario`
SET cc.`ci_usuario` = NULL
WHERE cc.`ci_usuario` IS NOT NULL AND u.`CI_usu` IS NULL;

UPDATE `chatbot_consultas` cc
LEFT JOIN `chatbot_conocimiento` ck ON ck.`id` = cc.`id_conocimiento`
SET cc.`id_conocimiento` = NULL
WHERE cc.`id_conocimiento` IS NOT NULL AND ck.`id` IS NULL;

ALTER TABLE `chatbot_consultas`
    ADD KEY IF NOT EXISTS `idx_chatbot_ci` (`ci_usuario`),
    ADD KEY IF NOT EXISTS `idx_chatbot_conocimiento` (`id_conocimiento`),
    ADD KEY IF NOT EXISTS `idx_chatbot_fecha` (`fecha`),
    ADD KEY IF NOT EXISTS `idx_chatbot_fuente` (`fuente`);

ALTER TABLE `chatbot_consultas`
    ADD CONSTRAINT `fk_chatbot_consultas_usuario`
    FOREIGN KEY (`ci_usuario`) REFERENCES `nuevo_usu` (`CI_usu`)
    ON DELETE SET NULL ON UPDATE CASCADE,
    ADD CONSTRAINT `fk_chatbot_consultas_conocimiento`
    FOREIGN KEY (`id_conocimiento`) REFERENCES `chatbot_conocimiento` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE;
