<?php
require_once __DIR__ . '/../../config/sisvo_conexion.php';

class Usuario {
    public static function buscarPorCorreo($correo) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT *, TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo FROM nuevo_usu WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function registrar($ci, $nombre, $telefono, $correo, $fecha_nac, $contrasena, $rol = 'usuario', $apellidoPaterno = null, $apellidoMaterno = null) {
        global $pdo;
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO nuevo_usu (CI_usu, nombre, apellido_paterno, apellido_materno, telefono, correo, fecha_nacimiento, contrasena, rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$ci, $nombre, $apellidoPaterno, $apellidoMaterno, $telefono, $correo, $fecha_nac, $hash, $rol]);
    }
}