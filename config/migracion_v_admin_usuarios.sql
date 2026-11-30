-- ============================================================
-- Migración: Crear TABLA v_admin_usuarios enlazada a nuevo_usu
-- ============================================================

USE sisvo;

-- 1. Eliminar vista o tabla previa
DROP VIEW IF EXISTS `v_admin_usuarios`;
DROP TABLE IF EXISTS `v_admin_usuarios`;

-- 2. Crear la tabla con FK hacia nuevo_usu
CREATE TABLE `v_admin_usuarios` (
    `CI_usu`            VARCHAR(20)     NOT NULL,
    `nombre`            VARCHAR(100)    NOT NULL,
    `apellido_paterno`  VARCHAR(60)     DEFAULT NULL,
    `apellido_materno`  VARCHAR(60)     DEFAULT NULL,
    `nombre_completo`   VARCHAR(222)    DEFAULT NULL,
    `correo`            VARCHAR(100)    NOT NULL,
    `rol`               ENUM('admin','institucion','usuario') NOT NULL,
    `telefono`          BIGINT(20)      DEFAULT NULL,
    `fecha_nacimiento`  DATE            DEFAULT NULL,
    `email_verificado`  TINYINT(1)      NOT NULL DEFAULT 0,
    `activo`            TINYINT(1)      NOT NULL DEFAULT 1,
    `estado_cuenta`     VARCHAR(10)     NOT NULL DEFAULT 'Activa',
    `motivo_suspension` VARCHAR(500)    DEFAULT NULL,
    `fecha_suspension`  DATETIME        DEFAULT NULL,
    `suspendido_hasta`  DATETIME        DEFAULT NULL,
    `tiene_test`        TINYINT(1)      NOT NULL DEFAULT 0,
    `mbti_tipo`         VARCHAR(10)     DEFAULT NULL,
    `mbti_nombre`       VARCHAR(100)    DEFAULT NULL,
    `fecha_test`        TIMESTAMP       NULL DEFAULT NULL,

    PRIMARY KEY (`CI_usu`),

    CONSTRAINT `fk_vadmin_nuevo_usu`
        FOREIGN KEY (`CI_usu`) REFERENCES `nuevo_usu`(`CI_usu`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Poblar la tabla con los datos actuales
INSERT INTO `v_admin_usuarios` (
    `CI_usu`, `nombre`, `apellido_paterno`, `apellido_materno`,
    `nombre_completo`, `correo`, `rol`, `telefono`,
    `fecha_nacimiento`, `email_verificado`, `activo`,
    `estado_cuenta`, `motivo_suspension`, `fecha_suspension`,
    `suspendido_hasta`, `tiene_test`, `mbti_tipo`,
    `mbti_nombre`, `fecha_test`
)
SELECT
    u.CI_usu,
    u.nombre,
    u.apellido_paterno,
    u.apellido_materno,
    TRIM(CONCAT_WS(' ',
        u.nombre,
        NULLIF(u.apellido_paterno, ''),
        NULLIF(u.apellido_materno, '')
    )),
    u.correo,
    u.rol,
    u.telefono,
    u.fecha_nacimiento,
    u.email_verificado,
    u.activo,
    CASE u.activo WHEN 1 THEN 'Activa' ELSE 'Suspendida' END,
    u.motivo_suspension,
    u.fecha_suspension,
    u.suspendido_hasta,
    CASE WHEN t.CI_usu IS NOT NULL THEN 1 ELSE 0 END,
    t.mbti_tipo,
    t.mbti_nombre,
    t.fecha_realizado
FROM nuevo_usu u
LEFT JOIN test_resultados t ON t.CI_usu = u.CI_usu;
