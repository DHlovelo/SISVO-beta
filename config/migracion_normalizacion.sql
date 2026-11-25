-- =====================================================================
-- SISVOX - Script de Normalización y Optimización de Base de Datos
-- Base de datos: `sisvo`
-- Estándar: Cumplimiento de 1FN, 2FN, 3FN e Integridad Referencial
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. NORMALIZACIÓN DE DOMINIO Y TIPOS DE DATOS
-- ---------------------------------------------------------------------

-- Homogeneizar longitud de CI_usu en bitacora para compatibilidad con nuevo_usu (VARCHAR 20)
ALTER TABLE `bitacora` 
  MODIFY `CI_usu` VARCHAR(20) DEFAULT NULL;

-- Ampliar contrasena a VARCHAR(255) para soportar hashes seguros modernos (bcrypt/argon2) sin riesgo de truncamiento
ALTER TABLE `nuevo_usu` 
  MODIFY `contrasena` VARCHAR(255) NOT NULL;

-- Sincronizar estado_verificacion con email_verificado para consistencia de datos
UPDATE `nuevo_usu` 
  SET `estado_verificacion` = `email_verificado` 
  WHERE `estado_verificacion` != `email_verificado`;

-- ---------------------------------------------------------------------
-- 2. INTEGRIDAD REFERENCIAL Y CLAVES FORÁNEAS (3FN)
-- ---------------------------------------------------------------------

-- Vincular formalmente carreras con sedes (carreras.id_sede -> sedes.id_sede)
-- Con eliminación en cascada a NULL para no perder carreras si se retira una sede física
ALTER TABLE `carreras` 
  ADD CONSTRAINT `fk_carreras_sedes` 
  FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id_sede`) 
  ON DELETE SET NULL ON UPDATE CASCADE;

-- ---------------------------------------------------------------------
-- 3. ÍNDICES DE RENDIMIENTO Y OPTIMIZACIÓN DE CONSULTAS
-- ---------------------------------------------------------------------

-- Índices en instituciones (búsquedas por verificación, nombre y tipo de institución)
ALTER TABLE `instituciones`
  ADD INDEX `idx_inst_verificado` (`verificado`),
  ADD INDEX `idx_inst_nombre` (`nombre_institucion`),
  ADD INDEX `idx_inst_tipo` (`tipo_institucion`);

-- Índices en nuevo_usu (búsquedas frecuentes por rol y estado activo)
ALTER TABLE `nuevo_usu`
  ADD INDEX `idx_usu_rol` (`rol`),
  ADD INDEX `idx_usu_activo` (`activo`);

-- Índices en carreras (búsquedas por nombre de carrera y nivel académico)
ALTER TABLE `carreras`
  ADD INDEX `idx_carreras_nombre` (`nombre_carrera`),
  ADD INDEX `idx_carreras_nivel` (`nivel`);

-- Índices en becas (orden cronológico y filtrado de convocatorias vigentes)
ALTER TABLE `becas`
  ADD INDEX `idx_becas_fecha_cierre` (`fecha_cierre`),
  ADD INDEX `idx_becas_created_at` (`created_at`);

-- Índices en convocatorias (filtrado por categoría y vigencia)
ALTER TABLE `convocatorias`
  ADD INDEX `idx_convocatorias_categoria` (`categoria`),
  ADD INDEX `idx_convocatorias_fecha_cierre` (`fecha_cierre`),
  ADD INDEX `idx_convocatorias_created_at` (`created_at`);

-- Índices en sedes (búsqueda geográfica por ciudad)
ALTER TABLE `sedes`
  ADD INDEX `idx_sedes_ciudad` (`ciudad`);

-- Índices en directorio_instituciones (búsquedas en catálogo general)
ALTER TABLE `directorio_instituciones`
  ADD INDEX `idx_dir_categoria` (`categoria`),
  ADD INDEX `idx_dir_nombre` (`nombre`),
  ADD INDEX `idx_dir_sigla` (`sigla`);

-- Índice en institucion_anuncios (orden cronológico de publicaciones)
ALTER TABLE `institucion_anuncios`
  ADD INDEX `idx_anuncio_fecha` (`fecha`);
