-- Interconexión de las tablas del chatbot dentro de la base de datos `sisvo`
USE `sisvo`;

-- 1. Alinear `chatbot_consultas` y enlazar con `nuevo_usu`
ALTER TABLE `chatbot_consultas`
    MODIFY COLUMN `ci_usuario` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;

ALTER TABLE `chatbot_consultas`
    ADD COLUMN IF NOT EXISTS `rol_usuario` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL AFTER `ci_usuario`;

UPDATE `chatbot_consultas` cc
LEFT JOIN `nuevo_usu` u ON u.`CI_usu` = cc.`ci_usuario`
SET cc.`ci_usuario` = NULL
WHERE cc.`ci_usuario` IS NOT NULL AND u.`CI_usu` IS NULL;

ALTER TABLE `chatbot_consultas`
    ADD KEY IF NOT EXISTS `idx_chatbot_ci` (`ci_usuario`);

ALTER TABLE `chatbot_consultas`
    ADD CONSTRAINT `fk_chatbot_consultas_usuario`
    FOREIGN KEY (`ci_usuario`) REFERENCES `nuevo_usu` (`CI_usu`)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- 2. Alinear `reportes_mantenimiento` y enlazar con `nuevo_usu`
ALTER TABLE `reportes_mantenimiento`
    MODIFY COLUMN `ci_usuario` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;

UPDATE `reportes_mantenimiento` rm
LEFT JOIN `nuevo_usu` u ON u.`CI_usu` = rm.`ci_usuario`
SET rm.`ci_usuario` = NULL
WHERE rm.`ci_usuario` IS NOT NULL AND u.`CI_usu` IS NULL;

ALTER TABLE `reportes_mantenimiento`
    ADD KEY IF NOT EXISTS `idx_reportes_ci` (`ci_usuario`),
    ADD KEY IF NOT EXISTS `idx_reportes_estado` (`estado_revision`);

ALTER TABLE `reportes_mantenimiento`
    ADD CONSTRAINT `fk_reportes_usuario`
    FOREIGN KEY (`ci_usuario`) REFERENCES `nuevo_usu` (`CI_usu`)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- 3. Ampliar `chatbot_conocimiento` con audiencia y enlace a `directorio_instituciones`
ALTER TABLE `chatbot_conocimiento`
    ADD COLUMN IF NOT EXISTS `id_directorio` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `id`,
    ADD COLUMN IF NOT EXISTS `audiencia` ENUM('todos', 'estudiante', 'institucion') NOT NULL DEFAULT 'todos' AFTER `categoria`;

ALTER TABLE `chatbot_conocimiento`
    ADD KEY IF NOT EXISTS `idx_conocimiento_directorio` (`id_directorio`),
    ADD KEY IF NOT EXISTS `idx_conocimiento_audiencia` (`audiencia`);

ALTER TABLE `chatbot_conocimiento`
    ADD CONSTRAINT `fk_chatbot_directorio`
    FOREIGN KEY (`id_directorio`) REFERENCES `directorio_instituciones` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- Vincular registros institucionales conocidos del directorio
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

-- 4. FAQs personalizadas para cuentas de Institución
INSERT INTO `chatbot_conocimiento` (`codigo`, `categoria`, `audiencia`, `pregunta`, `respuesta`, `palabras_clave`, `prioridad`, `activo`) VALUES
('inst_saludo', 'Institución Panel', 'institucion', 'Hola asistente institucional', '¡Hola! Soy el Asistente Institucional de SISVO. Puedo orientarte sobre cómo publicar carreras, administrar sedes, lanzar becas, crear convocatorias, subir anuncios y verificar tu cuenta institucional.', 'hola institucion,asistente institucional,ayuda panel institucion', 12, 1),
('inst_carreras', 'Institución Panel', 'institucion', '¿Cómo publico o gestiono carreras en SISVO?', 'Ingresa a la pestaña Carreras en tu Panel Institucional. Antes de registrar una carrera asegúrate de tener al menos una Sede creada, luego completa el nombre, nivel académico, duración y descripción para que aparezca en el catálogo público de estudiantes.', 'publicar carrera,agregar carrera,gestionar carreras institucion,registrar carrera', 12, 1),
('inst_sedes', 'Institución Panel', 'institucion', '¿Cómo registro o administro las sedes de mi institución?', 'Ve al apartado Sedes de tu panel institucional. Allí puedes añadir el nombre del campus, ciudad, dirección, teléfono y el enlace de Google Maps para que los estudiantes ubiquen cada sede fácilmente.', 'gestionar sedes,agregar sede,registrar campus,crear sede institucion', 12, 1),
('inst_becas', 'Institución Panel', 'institucion', '¿Cómo publico una beca para estudiantes?', 'Entra en la sección Becas de tu Panel Institucional. Ingresa el título de la beca, los beneficios, los requisitos detallados y la fecha de cierre. Una vez guardada será visible en el portal público de becas de SISVO.', 'publicar beca,crear beca institucion,gestionar becas,registrar beca', 12, 1),
('inst_convocatorias', 'Institución Panel', 'institucion', '¿Cómo publico una convocatoria de admisión?', 'Accede al módulo Convocatorias desde tu panel superior. Completa el título, categoría (Admisión, Preuniversitario, Beca, etc.), descripción y fecha límite para difundirla a los postulantes.', 'publicar convocatoria,crear convocatoria,gestionar convocatorias,admisiones institucion', 12, 1),
('inst_cuenta', 'Institución Panel', 'institucion', '¿Cómo actualizo mi perfil, logo o publico anuncios y afiches?', 'En el botón Mi Cuenta del panel institucional puedes actualizar la descripción, teléfono, sitio web, foto de perfil/logo de tu institución y publicar anuncios o afiches publicitarios que se mostrarán en el directorio oficial.', 'mi cuenta y anuncios,subir afiche,publicar anuncio,logo institucion,editar perfil institucion', 12, 1),
('inst_verificacion', 'Institución Panel', 'institucion', '¿Cómo obtengo el sello de institución verificada en SISVO?', 'Al registrarte envías la información legal y oficial de acreditación. Un administrador de SISVO revisará tus datos para activar el sello de Institución Verificada. Si necesitas actualizar documentación, puedes escribir por el Buzón de Mantenimiento.', 'verificacion institucion,sello verificado,acreditar cuenta institucion', 12, 1)
ON DUPLICATE KEY UPDATE
    `categoria` = VALUES(`categoria`),
    `audiencia` = VALUES(`audiencia`),
    `pregunta` = VALUES(`pregunta`),
    `respuesta` = VALUES(`respuesta`),
    `palabras_clave` = VALUES(`palabras_clave`),
    `prioridad` = VALUES(`prioridad`),
    `activo` = VALUES(`activo`);
