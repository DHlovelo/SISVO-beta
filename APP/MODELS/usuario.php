<?php

require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';

class Usuario {
    
    public static function buscarPorEmail($correo) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT *, TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo FROM nuevo_usu WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function buscarPorCI($ci) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT CI_usu FROM nuevo_usu WHERE CI_usu = ?");
        $stmt->execute([$ci]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function crear($ci, $nombre, $apellidoPaterno, $apellidoMaterno, $telefono, $correo, $fecha_nacimiento, $passwordHash, $rol = 'usuario') {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO nuevo_usu (CI_usu, nombre, apellido_paterno, apellido_materno, telefono, correo, fecha_nacimiento, contrasena, rol, estado_documentos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')");
        return $stmt->execute([
            $ci,
            $nombre,
            $apellidoPaterno !== '' ? $apellidoPaterno : null,
            $apellidoMaterno !== '' ? $apellidoMaterno : null,
            $telefono,
            $correo,
            $fecha_nacimiento,
            $passwordHash,
            $rol
        ]);
    }

    public static function guardarTokenVerificacion($ci, $tokenHash) {
        global $pdo;
        $stmt = $pdo->prepare(
            "UPDATE nuevo_usu
                SET token_verificacion = ?,
                    token_expira = DATE_ADD(NOW(), INTERVAL 24 HOUR),
                    email_verificado = 0
              WHERE CI_usu = ?"
        );
        return $stmt->execute([$tokenHash, $ci]);
    }

    public static function buscarPorTokenVerificacion($tokenHash) {
        global $pdo;
        $stmt = $pdo->prepare(
            "SELECT *, (token_expira > NOW()) AS vigente
               FROM nuevo_usu
              WHERE token_verificacion = ?
              LIMIT 1"
        );
        $stmt->execute([$tokenHash]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function marcarCorreoVerificado($ci) {
        global $pdo;
        $stmt = $pdo->prepare(
            "UPDATE nuevo_usu
                SET email_verificado = 1,
                    token_verificacion = NULL,
                    token_expira = NULL
              WHERE CI_usu = ?"
        );
        return $stmt->execute([$ci]);
    }

    public static function obtenerBloqueoLogin($correo, $ip) {
        global $pdo;
        $identificador = mb_strtolower(trim($correo));
        if ($identificador === '') {
            return 0;
        }
        $stmt = $pdo->prepare(
            "SELECT intentos, bloqueado_hasta, TIMESTAMPDIFF(SECOND, NOW(), bloqueado_hasta) AS segundos_restantes
               FROM login_intentos
              WHERE identificador = ? AND ip = ?
              LIMIT 1"
        );
        $stmt->execute([$identificador, $ip]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || empty($row['bloqueado_hasta'])) {
            return 0;
        }
        $segundos = (int) $row['segundos_restantes'];
        if ($segundos > 0) {
            return $segundos;
        }
        // El bloqueo ya expiró: reiniciar contador
        self::limpiarIntentosLogin($identificador, $ip);
        return 0;
    }

    public static function registrarIntentoFallido($correo, $ip, $maxIntentos = 3, $horasBloqueo = 24) {
        global $pdo;
        $identificador = mb_strtolower(trim($correo));
        $stmt = $pdo->prepare(
            "SELECT id, intentos, TIMESTAMPDIFF(SECOND, NOW(), bloqueado_hasta) AS segundos_restantes
               FROM login_intentos
              WHERE identificador = ? AND ip = ?
              LIMIT 1"
        );
        $stmt->execute([$identificador, $ip]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && (int) ($row['segundos_restantes'] ?? 0) > 0) {
            return [
                'intentos' => (int) $row['intentos'],
                'restantes' => 0,
                'bloqueado' => true,
                'segundos_restantes' => (int) $row['segundos_restantes'],
            ];
        }

        $nuevosIntentos = ($row && (int) ($row['segundos_restantes'] ?? 0) <= 0 && (int) $row['intentos'] < $maxIntentos)
            ? ((int) $row['intentos'] + 1)
            : 1;

        if ($row) {
            if ($nuevosIntentos >= $maxIntentos) {
                $upd = $pdo->prepare(
                    "UPDATE login_intentos
                        SET intentos = ?,
                            bloqueado_hasta = DATE_ADD(NOW(), INTERVAL ? HOUR),
                            ultimo_intento = NOW()
                      WHERE id = ?"
                );
                $upd->execute([$nuevosIntentos, (int) $horasBloqueo, $row['id']]);
            } else {
                $upd = $pdo->prepare(
                    "UPDATE login_intentos
                        SET intentos = ?,
                            bloqueado_hasta = NULL,
                            ultimo_intento = NOW()
                      WHERE id = ?"
                );
                $upd->execute([$nuevosIntentos, $row['id']]);
            }
        } else {
            $ins = $pdo->prepare(
                "INSERT INTO login_intentos (identificador, ip, intentos, bloqueado_hasta, ultimo_intento)
                 VALUES (?, ?, ?, NULL, NOW())"
            );
            $ins->execute([$identificador, $ip, $nuevosIntentos]);
        }

        $bloqueado = $nuevosIntentos >= $maxIntentos;
        return [
            'intentos' => $nuevosIntentos,
            'restantes' => max(0, $maxIntentos - $nuevosIntentos),
            'bloqueado' => $bloqueado,
            'segundos_restantes' => $bloqueado ? ((int) $horasBloqueo * 3600) : 0,
        ];
    }

    public static function limpiarIntentosLogin($correo, $ip) {
        global $pdo;
        $identificador = mb_strtolower(trim($correo));
        if ($identificador === '') {
            return false;
        }
        $stmt = $pdo->prepare("DELETE FROM login_intentos WHERE identificador = ? AND ip = ?");
        return $stmt->execute([$identificador, $ip]);
    }

    public static function guardarDocumentosUsuario($ci, $docRostroCi, $docCiAnversoReverso) {
        global $pdo;
        $stmt = $pdo->prepare(
            "UPDATE nuevo_usu
                SET doc_rostro_ci = ?,
                    doc_ci_anverso_reverso = ?
              WHERE CI_usu = ?"
        );
        return $stmt->execute([$docRostroCi, $docCiAnversoReverso, $ci]);
    }
}
