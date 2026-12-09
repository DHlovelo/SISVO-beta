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

    private function enviarNotificacionDocumentosRevision(string $email, string $nombre, array $documentosLista): bool
    {
        $cuerpo = renderizarCorreo('documentos_revision', [
            'nombre'          => $nombre,
            'documentosLista' => $documentosLista,
        ]);

        return enviarCorreo($email, $nombre, 'Documentos recibidos - En revisión por un administrador (SISVO)', $cuerpo);
    }

    private function procesarDocumentosSubidos(array $campos, string $subcarpeta, string $prefijo): array
    {
        $dirBase = __DIR__ . '/../../PUBLIC/UPLOADS/documentos/' . $subcarpeta;
        if (!is_dir($dirBase) && !mkdir($dirBase, 0775, true)) {
            return ['ok' => false, 'error' => 'fallo_registro'];
        }

        $maxBytes    = 5 * 1024 * 1024; // 5 MB
        $extPermitidas = ['jpg', 'jpeg', 'pdf'];
        $mimesPermitidos = ['image/jpeg', 'application/pdf'];
        $finfo = class_exists('finfo') ? new finfo(FILEINFO_MIME_TYPE) : null;

        $rutasGuardadas = [];
        $archivosFisicos = [];

        foreach ($campos as $campo) {
            if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
                foreach ($archivosFisicos as $f) {
                    @unlink($f);
                }
                return ['ok' => false, 'error' => 'documentos_faltantes'];
            }

            $file = $_FILES[$campo];
            if ($file['error'] !== UPLOAD_ERR_OK || (int) $file['size'] <= 0 || (int) $file['size'] > $maxBytes) {
                foreach ($archivosFisicos as $f) {
                    @unlink($f);
                }
                return ['ok' => false, 'error' => 'documento_invalido'];
            }

            $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
            if (!in_array($ext, $extPermitidas, true)) {
                foreach ($archivosFisicos as $f) {
                    @unlink($f);
                }
                return ['ok' => false, 'error' => 'documento_invalido'];
            }

            if ($finfo !== null) {
                $mime = $finfo->file($file['tmp_name']);
                if ($mime === false || !in_array($mime, $mimesPermitidos, true)) {
                    foreach ($archivosFisicos as $f) {
                        @unlink($f);
                    }
                    return ['ok' => false, 'error' => 'documento_invalido'];
                }
            }

            $prefijoLimpio = preg_replace('/[^a-zA-Z0-9_-]/', '_', $prefijo);
            $nombreArchivo = $prefijoLimpio . '_' . $campo . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $rutaFisica    = $dirBase . '/' . $nombreArchivo;

            if (!move_uploaded_file($file['tmp_name'], $rutaFisica)) {
                foreach ($archivosFisicos as $f) {
                    @unlink($f);
                }
                return ['ok' => false, 'error' => 'fallo_registro'];
            }

            $archivosFisicos[]      = $rutaFisica;
            $rutasGuardadas[$campo] = 'UPLOADS/documentos/' . $subcarpeta . '/' . $nombreArchivo;
        }

        return ['ok' => true, 'rutas' => $rutasGuardadas, 'fisicos' => $archivosFisicos];
    }

    // ---- Pantalla "revisa tu correo"
    public function verificacionPendiente()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $estado         = 'pendiente';
        $correo         = $_SESSION['verificacion_correo'] ?? '';
        $docsPendientes = !empty($_SESSION['verificacion_docs_pendiente']);
        $docsTipo       = $_SESSION['verificacion_docs_tipo'] ?? 'usuario';
        $aviso          = '';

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

    private function obtenerIpCliente(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    private function obtenerSegundosBloqueoActivo(): int
    {
        $ip = $this->obtenerIpCliente();
        $correoBloqueado = $_SESSION['login_bloqueo_correo'] ?? '';
        if ($correoBloqueado !== '') {
            $seg = Usuario::obtenerBloqueoLogin($correoBloqueado, $ip);
            if ($seg > 0) {
                $_SESSION['login_bloqueo_hasta'] = time() + $seg;
                return $seg;
            }
            unset($_SESSION['login_bloqueo_hasta'], $_SESSION['login_bloqueo_correo']);
        }
        $hasta = (int) ($_SESSION['login_bloqueo_hasta'] ?? 0);
        if ($hasta > time()) {
            return $hasta - time();
        }
        unset($_SESSION['login_bloqueo_hasta'], $_SESSION['login_bloqueo_correo']);
        return 0;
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

        $bloqueoSegundos = $this->obtenerSegundosBloqueoActivo();
        $intentosRestantes = $_SESSION['login_intentos_restantes'] ?? null;
        unset($_SESSION['login_intentos_restantes']);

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
        $ip         = $this->obtenerIpCliente();

        if (empty($email) || empty($password)) {
            header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=campos_vacios");
            exit();
        }

        $segundosBloqueo = Usuario::obtenerBloqueoLogin($email, $ip);
        if ($segundosBloqueo > 0) {
            $_SESSION['login_bloqueo_hasta']  = time() + $segundosBloqueo;
            $_SESSION['login_bloqueo_correo'] = $email;
            header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=bloqueado_24h");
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

            // No dejar entrar si sus documentos aún no fueron aprobados por un administrador
            if ($rolReal !== 'admin') {
                $estadoDocs = $usuario['estado_documentos'] ?? 'aprobado';
                if ($estadoDocs === 'pendiente') {
                    bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                        'Cuenta pendiente de aprobación de documentos', ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => $rolReal]);
                    header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=pendiente_aprobacion");
                    exit();
                }
                if ($estadoDocs === 'rechazado') {
                    bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                        'Documentos rechazados por administración', ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => $rolReal]);
                    header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=documentos_rechazados");
                    exit();
                }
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

            Usuario::limpiarIntentosLogin($email, $ip);
            unset($_SESSION['login_bloqueo_hasta'], $_SESSION['login_bloqueo_correo'], $_SESSION['login_intentos_restantes']);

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
            $resultadoIntento = Usuario::registrarIntentoFallido($email, $ip, 3, 24);
            if ($resultadoIntento['bloqueado']) {
                $_SESSION['login_bloqueo_hasta']  = time() + $resultadoIntento['segundos_restantes'];
                $_SESSION['login_bloqueo_correo'] = $email;
                unset($_SESSION['login_intentos_restantes']);
                bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'] ?? null, null, null,
                    'Bloqueo 24h por 3 intentos fallidos. Correo: ' . mb_substr($email, 0, 100), ['ci' => $usuario['CI_usu'] ?? null, 'nombre' => null, 'rol' => null]);
                header("Location: /SISVOX/login?tipo=" . urlencode($tipoAcceso) . "&error=bloqueado_24h");
                exit();
            }

            $_SESSION['login_intentos_restantes'] = $resultadoIntento['restantes'];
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

        $ciNumero         = trim($_POST['ci_numero'] ?? $_POST['CI_usu'] ?? '');
        $ciExtension      = trim($_POST['ci_extension'] ?? '');

        // Formar el CI combinando número y extensión (ej: 1234567 LP)
        if ($ciExtension !== '' && $ciExtension !== 'S/E') {
            $ci = $ciNumero . ' ' . $ciExtension;
        } else {
            $ci = $ciNumero;
        }

        $nombre           = trim($_POST['nombre'] ?? $_POST['nombre_c_usu'] ?? '');
        $apellidoPaterno  = trim($_POST['apellido_paterno'] ?? '');
        $apellidoMaterno  = trim($_POST['apellido_materno'] ?? '');
        $telefono         = trim($_POST['telefono'] ?? '');
        $email            = trim($_POST['correo'] ?? '');
        $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        $password         = $_POST['password'] ?? '';
        $rol              = 'usuario';
        $nombreCompleto   = trim(implode(' ', array_filter([$nombre, $apellidoPaterno, $apellidoMaterno])));

        if (empty($ciNumero) || empty($nombre) || empty($email) || empty($password) || empty($telefono) || empty($fecha_nacimiento)) {
            header("Location: /SISVOX/registro?error=campos_vacios");
            exit();
        }

        if (!preg_match('/^[0-9]{4,10}$/', $ciNumero)) {
            header("Location: /SISVOX/registro?error=ci_invalido");
            exit();
        }

        if (!preg_match('/^[0-9]{8}$/', $telefono)) {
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

        if (Usuario::buscarPorCI($ci)) {
            header("Location: /SISVOX/registro?error=ci_duplicado");
            exit();
        }

        $subida = $this->procesarDocumentosSubidos(['doc_rostro_ci', 'doc_ci_anverso_reverso'], 'usuarios', $ciNumero);
        if (!$subida['ok']) {
            header("Location: /SISVOX/registro?error=" . urlencode($subida['error']));
            exit();
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $creado = Usuario::crear($ci, $nombre, $apellidoPaterno, $apellidoMaterno, $telefono, $email, $fecha_nacimiento, $passwordHash, $rol);

            if ($creado) {
                Usuario::guardarDocumentosUsuario(
                    $ci,
                    $subida['rutas']['doc_rostro_ci'],
                    $subida['rutas']['doc_ci_anverso_reverso']
                );

                bitacora_registrar_seguro('registro_usuario', 'usuarios', $ci, null, null, null, [
                    'ci'     => $ci,
                    'nombre' => $nombreCompleto,
                    'rol'    => $rol,
                ]);

                if (!$this->enviarVerificacion($ci, $nombre, $email)) {
                    error_log("Usuario registrado pero falló el correo de verificación: " . $email);
                }
                if (!$this->enviarNotificacionDocumentosRevision($email, $nombreCompleto !== '' ? $nombreCompleto : $nombre, [
                    'Foto de rostro sosteniendo su CI',
                    'Carnet de Identidad (Anverso y Reverso)',
                ])) {
                    error_log("Usuario registrado pero falló el correo de documentos en revisión: " . $email);
                }
                $_SESSION['verificacion_correo']         = $email;
                $_SESSION['verificacion_docs_pendiente'] = true;
                $_SESSION['verificacion_docs_tipo']      = 'usuario';
                header("Location: /SISVOX/verificacion_pendiente");
                exit();
            } else {
                foreach ($subida['fisicos'] ?? [] as $f) {
                    @unlink($f);
                }
                header("Location: /SISVOX/registro?error=fallo_registro");
                exit();
            }
        } catch (PDOException $e) {
            foreach ($subida['fisicos'] ?? [] as $f) {
                @unlink($f);
            }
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
        $bloqueoSegundos = $this->obtenerSegundosBloqueoActivo();
        $intentosRestantes = $_SESSION['login_intentos_restantes'] ?? null;
        unset($_SESSION['login_intentos_restantes']);
        require_once __DIR__ . '/../../VIEWS/AUTH/login_instituciones.php';
    }

    public function authenticateInstitucion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email    = trim($_POST['correo'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $ip       = $this->obtenerIpCliente();

        if (empty($email) || empty($password)) {
            header("Location: /SISVOX/login_institucion?error=campos_vacios");
            exit();
        }

        $segundosBloqueo = Usuario::obtenerBloqueoLogin($email, $ip);
        if ($segundosBloqueo > 0) {
            $_SESSION['login_bloqueo_hasta']  = time() + $segundosBloqueo;
            $_SESSION['login_bloqueo_correo'] = $email;
            header("Location: /SISVOX/login_institucion?error=bloqueado_24h");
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

            // No dejar entrar si los documentos institucionales aún no fueron aprobados
            $estadoDocsInst = $usuario['estado_documentos'] ?? 'aprobado';
            if ($estadoDocsInst === 'pendiente') {
                bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                    'Institución pendiente de aprobación de documentos', ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => 'institucion']);
                header("Location: /SISVOX/login_institucion?error=pendiente_aprobacion");
                exit();
            }
            if ($estadoDocsInst === 'rechazado') {
                bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'], null, null,
                    'Documentos institucionales rechazados', ['ci' => $usuario['CI_usu'], 'nombre' => $usuario['nombre_completo'] ?? $usuario['nombre'] ?? '', 'rol' => 'institucion']);
                header("Location: /SISVOX/login_institucion?error=documentos_rechazados");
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

            Usuario::limpiarIntentosLogin($email, $ip);
            unset($_SESSION['login_bloqueo_hasta'], $_SESSION['login_bloqueo_correo'], $_SESSION['login_intentos_restantes']);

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
            $resultadoIntento = Usuario::registrarIntentoFallido($email, $ip, 3, 24);
            if ($resultadoIntento['bloqueado']) {
                $_SESSION['login_bloqueo_hasta']  = time() + $resultadoIntento['segundos_restantes'];
                $_SESSION['login_bloqueo_correo'] = $email;
                unset($_SESSION['login_intentos_restantes']);
                bitacora_registrar_seguro('login_bloqueado', 'usuarios', $usuario['CI_usu'] ?? null, null, null,
                    'Bloqueo 24h por 3 intentos fallidos. Correo: ' . mb_substr($email, 0, 100), ['ci' => $usuario['CI_usu'] ?? null, 'nombre' => null, 'rol' => null]);
                header("Location: /SISVOX/login_institucion?error=bloqueado_24h");
                exit();
            }

            $_SESSION['login_intentos_restantes'] = $resultadoIntento['restantes'];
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
            header("Location: /SISVOX/registro_instituciones?tipo=" . urlencode($tipoInstitucion) . "&error=campos_vacios");
            exit();
        }

        if (Usuario::buscarPorEmail($correo)) {
            header("Location: /SISVOX/registro_instituciones?tipo=" . urlencode($tipoInstitucion) . "&error=email_duplicado");
            exit();
        }

        // Generamos un identificador único temporal para la institución
        $ciUsu          = 'INS' . rand(10000, 99999);
        $subidaInst     = $this->procesarDocumentosSubidos(
            ['doc_seprec', 'doc_nit', 'doc_licencia_funcionamiento', 'doc_testimonio_constitucion'],
            'instituciones',
            $ciUsu
        );
        if (!$subidaInst['ok']) {
            header("Location: /SISVOX/registro_instituciones?tipo=" . urlencode($tipoInstitucion) . "&error=" . urlencode($subidaInst['error']));
            exit();
        }

        $telefono       = '';
        $contrasenaHash = password_hash($password, PASSWORD_DEFAULT);
        $rol            = 'institucion';

        require_once __DIR__ . '/../../config/sisvo_conexion.php';

        global $pdo;
        $db = $pdo;

        try {
            $db->beginTransaction();

            // 1. Insertar en la tabla nuevo_usu (pendiente de aprobación de documentos)
            $stmtUsuario = $db->prepare("INSERT INTO nuevo_usu (CI_usu, nombre, telefono, correo, fecha_nacimiento, contrasena, rol, estado_documentos) VALUES (?, ?, ?, ?, CURDATE(), ?, ?, 'pendiente')");
            $stmtUsuario->execute([$ciUsu, $nombreInstitucion, $telefono, $correo, $contrasenaHash, $rol]);

            // 2. Insertar en la tabla instituciones (con verificado = 0 por defecto) y sus documentos
            $stmtInst = $db->prepare(
                "INSERT INTO instituciones (CI_usu, nombre_institucion, nit, info_verificacion, verificado, doc_seprec, doc_nit, doc_licencia_funcionamiento, doc_testimonio_constitucion)
                 VALUES (?, ?, ?, ?, 0, ?, ?, ?, ?)"
            );
            $stmtInst->execute([
                $ciUsu,
                $nombreInstitucion,
                $infoVerificacion,
                $infoVerificacion,
                $subidaInst['rutas']['doc_seprec'],
                $subidaInst['rutas']['doc_nit'],
                $subidaInst['rutas']['doc_licencia_funcionamiento'],
                $subidaInst['rutas']['doc_testimonio_constitucion'],
            ]);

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
            if (!$this->enviarNotificacionDocumentosRevision($correo, $nombreInstitucion, [
                'Matrícula de Comercio (SEPREC)',
                'NIT',
                'Licencia de Funcionamiento',
                'Testimonio de Constitución',
            ])) {
                error_log("Institución registrada pero falló el correo de documentos en revisión: " . $correo);
            }
            $_SESSION['verificacion_correo']         = $correo;
            $_SESSION['verificacion_docs_pendiente'] = true;
            $_SESSION['verificacion_docs_tipo']      = 'institucion';
            header("Location: /SISVOX/verificacion_pendiente");
            exit();
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            foreach ($subidaInst['fisicos'] ?? [] as $f) {
                @unlink($f);
            }
            error_log('[SISVO AuthController::procesarRegistroInstitucion] ' . $e->getMessage());
            header("Location: /SISVOX/registro_instituciones?tipo=" . urlencode($tipoInstitucion) . "&error=fallo_registro");
            exit();
        }
    }
}