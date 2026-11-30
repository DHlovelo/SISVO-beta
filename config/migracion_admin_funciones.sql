-- ============================================================
-- MIGRACIÓN: Columnas faltantes + Procedimientos almacenados
-- para las funciones de administración (suspender, reactivar,
-- eliminar test).
-- Ejecutar UNA SOLA VEZ en phpMyAdmin contra la BD: sisvo
-- ============================================================

USE sisvo;

-- 1. Agregar columnas faltantes en nuevo_usu (seguro si ya existen)
ALTER TABLE nuevo_usu
    ADD COLUMN IF NOT EXISTS motivo_suspension VARCHAR(500) NULL
        COMMENT 'Motivo de la suspensión registrado por el administrador',
    ADD COLUMN IF NOT EXISTS fecha_suspension DATETIME NULL
        COMMENT 'Fecha en que se aplicó la suspensión',
    ADD COLUMN IF NOT EXISTS suspendido_hasta DATETIME NULL
        COMMENT 'Fecha-hora hasta la cual la cuenta está suspendida. NULL = sin suspensión';

-- 2. Procedimiento: Suspender cuenta
DROP PROCEDURE IF EXISTS admin_suspender_cuenta;
DELIMITER //
CREATE PROCEDURE admin_suspender_cuenta(
    IN p_ci_objetivo     VARCHAR(20),
    IN p_nombre_check    VARCHAR(200),
    IN p_correo_check    VARCHAR(100),
    IN p_motivo          VARCHAR(500),
    IN p_suspendido_hasta DATETIME,
    IN p_admin_ci        VARCHAR(20),
    IN p_admin_nombre    VARCHAR(200),
    IN p_ip              VARCHAR(45),
    OUT p_resultado      VARCHAR(30)
)
BEGIN
    DECLARE v_nombre_real VARCHAR(222);
    DECLARE v_correo_real VARCHAR(100);
    DECLARE v_activo      TINYINT;

    -- Buscar usuario objetivo
    SELECT
        TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))),
        correo,
        activo
    INTO v_nombre_real, v_correo_real, v_activo
    FROM nuevo_usu
    WHERE CI_usu = p_ci_objetivo
    LIMIT 1;

    IF v_correo_real IS NULL THEN
        SET p_resultado = 'NO_ENCONTRADO';
    ELSEIF v_activo = 0 THEN
        SET p_resultado = 'YA_SUSPENDIDO';
    ELSEIF v_nombre_real != p_nombre_check OR v_correo_real != p_correo_check THEN
        SET p_resultado = 'DATOS_INVALIDOS';
    ELSE
        UPDATE nuevo_usu
        SET activo            = 0,
            motivo_suspension = p_motivo,
            fecha_suspension  = NOW(),
            suspendido_hasta  = p_suspendido_hasta
        WHERE CI_usu = p_ci_objetivo;

        INSERT INTO bitacora
            (CI_usu, nombre, rol, accion, entidad, entidad_id, detalle, ip)
        VALUES
            (p_admin_ci, p_admin_nombre, 'admin', 'suspender_cuenta', 'usuarios',
             p_ci_objetivo, CONCAT('Motivo: ', p_motivo), p_ip);

        SET p_resultado = 'OK';
    END IF;
END //
DELIMITER ;

-- 3. Procedimiento: Reactivar cuenta
DROP PROCEDURE IF EXISTS admin_reactivar_cuenta;
DELIMITER //
CREATE PROCEDURE admin_reactivar_cuenta(
    IN p_ci_objetivo     VARCHAR(20),
    IN p_nombre_check    VARCHAR(200),
    IN p_correo_check    VARCHAR(100),
    IN p_admin_ci        VARCHAR(20),
    IN p_admin_nombre    VARCHAR(200),
    IN p_ip              VARCHAR(45),
    OUT p_resultado      VARCHAR(30)
)
BEGIN
    DECLARE v_nombre_real VARCHAR(222);
    DECLARE v_correo_real VARCHAR(100);
    DECLARE v_activo      TINYINT;

    SELECT
        TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))),
        correo,
        activo
    INTO v_nombre_real, v_correo_real, v_activo
    FROM nuevo_usu
    WHERE CI_usu = p_ci_objetivo
    LIMIT 1;

    IF v_correo_real IS NULL THEN
        SET p_resultado = 'NO_ENCONTRADO';
    ELSEIF v_activo = 1 THEN
        SET p_resultado = 'YA_ACTIVO';
    ELSEIF v_nombre_real != p_nombre_check OR v_correo_real != p_correo_check THEN
        SET p_resultado = 'DATOS_INVALIDOS';
    ELSE
        UPDATE nuevo_usu
        SET activo            = 1,
            motivo_suspension = NULL,
            fecha_suspension  = NULL,
            suspendido_hasta  = NULL
        WHERE CI_usu = p_ci_objetivo;

        INSERT INTO bitacora
            (CI_usu, nombre, rol, accion, entidad, entidad_id, detalle, ip)
        VALUES
            (p_admin_ci, p_admin_nombre, 'admin', 'reactivar_cuenta', 'usuarios',
             p_ci_objetivo, 'Cuenta reactivada por el administrador', p_ip);

        SET p_resultado = 'OK';
    END IF;
END //
DELIMITER ;

-- 4. Procedimiento: Eliminar intento de test vocacional
DROP PROCEDURE IF EXISTS admin_eliminar_test;
DELIMITER //
CREATE PROCEDURE admin_eliminar_test(
    IN p_ci_objetivo     VARCHAR(20),
    IN p_nombre_check    VARCHAR(200),
    IN p_correo_check    VARCHAR(100),
    IN p_admin_ci        VARCHAR(20),
    IN p_admin_nombre    VARCHAR(200),
    IN p_ip              VARCHAR(45),
    OUT p_resultado      VARCHAR(30)
)
BEGIN
    DECLARE v_nombre_real VARCHAR(222);
    DECLARE v_correo_real VARCHAR(100);
    DECLARE v_tiene_test  INT;

    SELECT
        TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))),
        correo
    INTO v_nombre_real, v_correo_real
    FROM nuevo_usu
    WHERE CI_usu = p_ci_objetivo
    LIMIT 1;

    IF v_correo_real IS NULL THEN
        SET p_resultado = 'NO_ENCONTRADO';
    ELSEIF v_nombre_real != p_nombre_check OR v_correo_real != p_correo_check THEN
        SET p_resultado = 'DATOS_INVALIDOS';
    ELSE
        SELECT COUNT(*) INTO v_tiene_test
        FROM test_resultados
        WHERE CI_usu = p_ci_objetivo;

        IF v_tiene_test = 0 THEN
            SET p_resultado = 'SIN_TEST';
        ELSE
            DELETE FROM test_resultados WHERE CI_usu = p_ci_objetivo;

            INSERT INTO bitacora
                (CI_usu, nombre, rol, accion, entidad, entidad_id, detalle, ip)
            VALUES
                (p_admin_ci, p_admin_nombre, 'admin', 'eliminar_test', 'usuarios',
                 p_ci_objetivo, 'Intento de test vocacional eliminado', p_ip);

            SET p_resultado = 'OK';
        END IF;
    END IF;
END //
DELIMITER ;
