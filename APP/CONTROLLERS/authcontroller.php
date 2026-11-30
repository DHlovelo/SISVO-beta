<?php

require_once __DIR__ . '/../MODELS/usuario.php';
require_once __DIR__ . '/../HELPERS/mailer.php';
require_once __DIR__ . '/../HELPERS/bitacora.php';

class AuthController
{
    private function enviarVerificacion($ci, $nombre, $email): bool
    {
        $token = bin2hex(random_bytes(32)); // 64 caracteres hex
        Usuario::guardarTokenVerificacion($ci, hash('sha256', $token));

        $cfg    = configCorreo();
        $enlace = rtrim($cfg['base_url'], '/') . '/verificar_correo?token=' . $token;

        $cuerpo = renderizarCorreo('verificacion', [
            'nombre' => $nombre,
            'enlace' => $enlace,
            'horas'  => 24,
        ]);

        return enviarCorreo($email, $nombre, 'Verifica tu correo en SISVO', $cuerpo);
    }

    // ---- Pantalla "revisa tu correo"
    public function verificacionPendiente()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $estado = 'pendiente';
        $correo = $_SESSION['verificacion_correo'] ?? '';
        $aviso  = '';

        if (isset($_GET['reenviado'])) {
            $aviso = 'Si el correo existe y falta verificarlo, te enviamos un nuevo enlace.';
        } elseif (($_GET['error'] ?? '') === 'espera') {
            $aviso = 'Espera un minuto antes de pedir otro correo.';
        } elseif (($_GET['error'] ?? '') === 'correo_no_verificado') {
            $aviso = 'Primero debes verificar tu correo para iniciar sesión.';
        }

        require_once __DIR__ . '/../../VIEWS/AUTH/verificacion.php';
    }

    public function verificarCorreo()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $token  = $_GET['token'] ?? '';
        $correo = '';
        $aviso  = '';

        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            $estado = 'invalido';
            require_once __DIR__ . '/../../VIEWS/AUTH/verificacion.php';
            return;
        }

        $usuario = Usuario::buscarPorTokenVerificacion(hash('sha256', $token));

        if (!$usuario) {
            $estado = 'invalido';
        } elseif (!(int) $usuario['vigente']) {
            $estado = 'expirado';
            $correo = $usuario['correo'];
        } else {
            Usuario::marcarCorreoVerificado($usuario['CI_usu']);
            $estado = 'exito';

            $nombreCompleto = $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '';

            bitacora_registrar_seguro('correo_verificado', 'usuarios', $usuario['CI_usu'], null, null, null, [
                'ci'     => $usuario['CI_usu'],
                'nombre' => $nombreCompleto,
                'rol'    => $usuario['rol'] ?? 'usuario',
            ]);

            $cfg    = configCorreo();
            $cuerpo = renderizarCorreo('bienvenida', [
                'nombre'   => $nombreCompleto,
                'urlLogin' => rtrim($cfg['base_url'], '/') . '/login',
            ]);
            enviarCorreo($usuario['correo'], $nombreCompleto, '¡Bienvenido a SISVO!', $cuerpo);
        }

        require_once __DIR__ . '/../../VIEWS/AUTH/verificacion.php';
    }

    // ---- Botón de reenviar correo
    public function reenviarVerificacion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /SISVOX/login");
            exit();
        }

        // Freno anti-spam: máximo 1 reenvío por minuto por sesión
        if (time() - ($_SESSION['ultimo_reenvio'] ?? 0) < 60) {
            header("Location: /SISVOX/verificacion_pendiente?error=espera");
            exit();
        }

        $email   = trim($_POST['correo'] ?? '');
        $usuario = $email !== '' ? Usuario::buscarPorEmail($email) : false;

        if ($usuario && (int) ($usuario['email_verificado'] ?? 0) !== 1) {
            $this->enviarVerificacion($usuario['CI_usu'], $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', $usuario['correo']);
        }

        $_SESSION['ultimo_reenvio']      = time();
        $_SESSION['verificacion_correo'] = $email;

        header("Location: /SISVOX/verificacion_pendiente?reenviado=1");
        exit();
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $tipoAcceso = $_GET['tipo'] ?? 'usuario';
        if (!in_array($tipoAcceso, ['usuario', 'institucion'])) {
            $tipoAcceso = 'usuario';
        }

        require_once __DIR__ . '/../../VIEWS/AUTH/login.php';
    }
    public function seleccionarRol()
        {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            require_once __DIR__ . '/../../VIEWS/AUTH/seleccionar_rol.php';
        }

    public function authenticate()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email      = trim($_POST['correo'] ?? $_POST['email'] ?? '');
        $password   = trim($_POST['password'] ?? '');
        $tipoAcceso = trim($_POST['tipo_acceso'] ?? 'usuario');

        if (empty($email) || empty($password)) {
            header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=campos_vacios");
            exit();
        }

        $usuario = Usuario::buscarPorEmail($email);

        if ($usuario && password_verify($password, $usuario['contrasena'])) {
            $rolReal = $usuario['rol'] ?? 'usuario';

            if ($tipoAcceso === 'institucion' && $rolReal !== 'institucion') {
                header("Location: /SISVOX/login?tipo=institucion&error=no_es_institucion");
                exit();
            }

            if ($tipoAcceso === 'usuario' && $rolReal === 'institucion') {
                header("Location: /SISVOX/login?tipo=usuario&error=usar_portal_institucion");
                exit();
            }

            // No dejar entrar si no verificó el correo
            if ((int) ($usuario['email_verificado'] ?? 0) !== 1) {
                $_SESSION['verificacion_correo'] = $usuario['correo'];
                header("Location: /SISVOX/verificacion_pendiente?error=correo_no_verificado");
                exit();
            }

            // Verificar suspensión temporal (con auto-reactivación al expirar)
            $suspHasta = $usuario['suspendido_hasta'] ?? null;
            if ($suspHasta !== null) {
                try {
                    $fin = new DateTime($suspHasta, new DateTimeZone('America/La_Paz'));
                    $now = new DateTime('now', new DateTimeZone('America/La_Paz'));
                    if ($fin > $now) {
                        bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                            'Cuenta suspendida hasta ' . $suspHasta, ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => $rolReal]);
                        $_SESSION['suspension_hasta'] = $fin->format('d/m/Y H:i');
                        $_SESSION['suspension_ci']    = $usuario['CI_usu'];
                        header("Location: /SISVOX/cuenta-suspendida");
                        exit();
                    }
                    // Si ya expiró el temporizador, reactivar automáticamente
                    $pdo->prepare('UPDATE nuevo_usu SET activo = 1, suspendido_hasta = NULL, motivo_suspension = NULL, fecha_suspension = NULL WHERE CI_usu = ?')
                        ->execute([$usuario['CI_usu']]);
                    $usuario['activo'] = 1;
                } catch (Throwable $ex) {
                    // Si falla el parseo de fecha, continuar verificación
                }
            }

            // No dejar entrar si la cuenta está desactivada indefinidamente
            if ((int) ($usuario['activo'] ?? 1) !== 1) {
                bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                    'Cuenta desactivada', ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => $rolReal]);
                header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=cuenta_inactiva");
                exit();
            }

            $nombreSesion = $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '';
            session_regenerate_id(true);
            $_SESSION['CI_usu']   = $usuario['CI_usu'];
            $_SESSION['nombre']   = $nombreSesion;
            $_SESSION['user_rol'] = $rolReal;
            $_SESSION['usuario']  = [
                'ci'     => $usuario['CI_usu'] ?? null,
                'nombre' => $nombreSesion,
                'email'  => $usuario['correo'] ?? '',
                'rol'    => $rolReal,
            ];

            bitacora_registrar_seguro('login_ok', 'usuarios', $usuario['CI_usu']);
            $this->redirigirSegunRol($rolReal);
        } else {
            bitacora_registrar_seguro('login_fallido', 'usuarios', $usuario['CI_usu'] ?? null, null, null,
                'Correo intentado: ' . mb_substr($email, 0, 100), ['ci' => $usuario['CI_usu'] ?? null, 'nombre' => null, 'rol' => null]);
            header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=credenciales_incorrectas");
            exit();
        }
    }

    public function registro()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../../VIEWS/AUTH/registro.php';
    }

    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $ci               = trim($_POST['CI_usu'] ?? '');
        $nombre           = trim($_POST['nombre'] ?? $_POST['nombre_c_usu'] ?? '');
        $apellidoPaterno  = trim($_POST['apellido_paterno'] ?? '');
        $apellidoMaterno  = trim($_POST['apellido_materno'] ?? '');
        $telefono         = trim($_POST['telefono'] ?? '');
        $email            = trim($_POST['correo'] ?? '');
        $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        $password         = $_POST['password'] ?? '';
        $rol              = 'usuario';
        $nombreCompleto   = trim(implode(' ', array_filter([$nombre, $apellidoPaterno, $apellidoMaterno])));

        if (empty($ci) || empty($nombre) || empty($email) || empty($password) || empty($telefono) || empty($fecha_nacimiento)) {
            header("Location: /SISVOX/registro?error=campos_vacios");
            exit();
        }

        if (!preg_match('/^[0-9]{1,10}$/', $telefono)) {
            header("Location: /SISVOX/registro?error=telefono_invalido");
            exit();
        }

        $dtNac = DateTime::createFromFormat('Y-m-d', $fecha_nacimiento);
        $limiteEdad = new DateTime('-17 years');
        if (!$dtNac || $dtNac->format('Y-m-d') !== $fecha_nacimiento || $dtNac > $limiteEdad) {
            header("Location: /SISVOX/registro?error=edad_minima");
            exit();
        }

        if (Usuario::buscarPorEmail($email)) {
            header("Location: /SISVOX/registro?error=email_duplicado");
            exit();
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $creado = Usuario::crear($ci, $nombre, $apellidoPaterno, $apellidoMaterno, $telefono, $email, $fecha_nacimiento, $passwordHash, $rol);

            if ($creado) {
                bitacora_registrar_seguro('registro_usuario', 'usuarios', $ci, null, null, null, [
                    'ci'     => $ci,
                    'nombre' => $nombreCompleto,
                    'rol'    => $rol,
                ]);

                if (!$this->enviarVerificacion($ci, $nombre, $email)) {
                    error_log("Usuario registrado pero falló el correo de verificación: " . $email);
                }
                $_SESSION['verificacion_correo'] = $email;
                header("Location: /SISVOX/verificacion_pendiente");
                exit();
            } else {
                header("Location: /SISVOX/registro?error=fallo_registro");
                exit();
            }
        } catch (PDOException $e) {
            error_log('[SISVO AuthController::store] ' . $e->getMessage());
            header("Location: /SISVOX/registro?error=fallo_registro");
            exit();
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['CI_usu'])) {
            bitacora_registrar_seguro('logout', 'usuarios', $_SESSION['CI_usu']);
        }

        session_unset();
        session_destroy();

        header("Location: /SISVOX/home?mensaje=sesion_cerrada");
        exit();
    }

    // --- ROLES ---

    private function redirigirSegunRol($rol)
    {
        switch ($rol) {
            case 'admin':
                header("Location: /SISVOX/admin/dashboard");
                break;
            case 'institucion':
                header("Location: /SISVOX/institucion/dashboard");
                break;
            case 'usuario':
            default:
                header("Location: /SISVOX/inicio_estudiante");
                break;
        }
        exit();
    }

    // --- PARA INSTITUCIONES ---

    public function loginInstitucion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        require_once __DIR__ . '/../../VIEWS/AUTH/login_instituciones.php';
    }

    public function authenticateInstitucion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email    = trim($_POST['correo'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            header("Location: /SISVOX/login_institucion?error=campos_vacios");
            exit();
        }

        $usuario = Usuario::buscarPorEmail($email);

        if ($usuario && password_verify($password, $usuario['contrasena'])) {
            if (($usuario['rol'] ?? '') !== 'institucion') {
                header("Location: /SISVOX/login_institucion?error=no_es_institucion");
                exit();
            }

            if ((int) ($usuario['email_verificado'] ?? 0) !== 1) {
                $_SESSION['verificacion_correo'] = $usuario['correo'];
                header("Location: /SISVOX/verificacion_pendiente?error=correo_no_verificado");
                exit();
            }

            // Verificar suspensión temporal (instituciones, con auto-reactivación al expirar)
            $suspHastaInst = $usuario['suspendido_hasta'] ?? null;
            if ($suspHastaInst !== null) {
                try {
                    $fin = new DateTime($suspHastaInst, new DateTimeZone('America/La_Paz'));
                    $now = new DateTime('now', new DateTimeZone('America/La_Paz'));
                    if ($fin > $now) {
                        bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                            'Cuenta suspendida hasta ' . $suspHastaInst,
                            ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => 'institucion']);
                        $_SESSION['suspension_hasta'] = $fin->format('d/m/Y H:i');
                        $_SESSION['suspension_ci']    = $usuario['CI_usu'];
                        header("Location: /SISVOX/cuenta-suspendida");
                        exit();
                    }
                    $pdo->prepare('UPDATE nuevo_usu SET activo = 1, suspendido_hasta = NULL, motivo_suspension = NULL, fecha_suspension = NULL WHERE CI_usu = ?')
                        ->execute([$usuario['CI_usu']]);
                    $usuario['activo'] = 1;
                } catch (Throwable $ex) { /* ignorar */ }
            }

            if ((int) ($usuario['activo'] ?? 1) !== 1) {
                bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                    'Cuenta desactivada', ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => 'institucion']);
                header("Location: /SISVOX/login_institucion?error=cuenta_inactiva");
                exit();
            }

            $nombreSesionInst = $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '';
            session_regenerate_id(true);
            $_SESSION['CI_usu']   = $usuario['CI_usu'];
            $_SESSION['nombre']   = $nombreSesionInst;
            $_SESSION['user_rol'] = 'institucion';
            $_SESSION['usuario']  = [
                'ci'     => $usuario['CI_usu'] ?? null,
                'nombre' => $nombreSesionInst,
                'email'  => $usuario['correo'] ?? '',
                'rol'    => 'institucion',
            ];

            bitacora_registrar_seguro('login_ok', 'usuarios', $usuario['CI_usu']);
            header("Location: /SISVOX/institucion/dashboard");
            exit();
        } else {
            bitacora_registrar_seguro('login_fallido', 'usuarios', $usuario['CI_usu'] ?? null, null, null,
                'Correo intentado: ' . mb_substr($email, 0, 100), ['ci' => $usuario['CI_usu'] ?? null, 'nombre' => null, 'rol' => null]);
            header("Location: /SISVOX/login_institucion?error=credenciales_incorrectas");
            exit();
        }
    }

    public function procesarRegistroInstitucion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /SISVOX/login_institucion");
            exit();
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $tipoInstitucion  = trim($_POST['tipo_institucion'] ?? '');
        $nombreInstitucion = trim($_POST['nombre_institucion'] ?? '');
        $correo           = trim($_POST['correo'] ?? '');
        $password         = trim($_POST['password'] ?? '');
        $infoVerificacion = trim($_POST['info_verificacion'] ?? '');

        if (empty($nombreInstitucion) || empty($correo) || empty($password)) {
            header("Location: /SISVOX/login_institucion?error=campos_vacios");
            exit();
        }

        if (Usuario::buscarPorEmail($correo)) {
            header("Location: /SISVOX/login_institucion?error=email_duplicado");
            exit();
        }

        // Generamos un identificador único temporal para la institución
        $ciUsu          = 'INS' . rand(10000, 99999);
        $telefono       = '';
        $contrasenaHash = password_hash($password, PASSWORD_DEFAULT);
        $rol            = 'institucion';

        require_once __DIR__ . '/../../config/sisvo_conexion.php';

        global $pdo;
        $db = $pdo;

        try {
            $db->beginTransaction();

            // 1. Insertar en la tabla nuevo_usu
            $stmtUsuario = $db->prepare("INSERT INTO nuevo_usu (CI_usu, nombre, telefono, correo, fecha_nacimiento, contrasena, rol) VALUES (?, ?, ?, ?, CURDATE(), ?, ?)");
            $stmtUsuario->execute([$ciUsu, $nombreInstitucion, $telefono, $correo, $contrasenaHash, $rol]);

            // 2. Insertar en la tabla instituciones (con verificado = 0 por defecto)
            $stmtInst = $db->prepare("INSERT INTO instituciones (CI_usu, nombre_institucion, nit, info_verificacion, verificado) VALUES (?, ?, ?, ?, 0)");
            $stmtInst->execute([$ciUsu, $nombreInstitucion, $infoVerificacion, $infoVerificacion]);

            $db->commit();

            bitacora_registrar_seguro('registro_institucion', 'instituciones', $ciUsu, null, null, null, [
                'ci'               => $ciUsu,
                'nombre'           => $nombreInstitucion,
                'tipo_institucion' => $tipoInstitucion,
                'rol'              => $rol,
            ]);

            if (!$this->enviarVerificacion($ciUsu, $nombreInstitucion, $correo)) {
                error_log("Institución registrada pero falló el correo de verificación: " . $correo);
            }
            $_SESSION['verificacion_correo'] = $correo;
            header("Location: /SISVOX/verificacion_pendiente");
            exit();
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[SISVO AuthController::procesarRegistroInstitucion] ' . $e->getMessage());
            header("Location: /SISVOX/login_institucion?error=fallo_registro");
            exit();
        }
    }
}