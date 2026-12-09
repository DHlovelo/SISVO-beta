<?php
// Controlador frontal de SISVO

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper de URLs amigables
if (!function_exists('url')) {
    function url(string $ruta = '', array $params = []): string {
        $base = '/SISVOX';
        $ruta = ltrim($ruta, '/');
        $url = $ruta === '' ? $base : "$base/$ruta";
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        return $url;
    }
}

if (!function_exists('sisvo_render_status_page')) {
    function sisvo_render_status_page(int $code, string $icon, string $titulo, string $mensaje): never {
        if (!headers_sent()) {
            http_response_code($code);
            header('Content-Type: text/html; charset=utf-8');
        }
        $homeUrl = !empty($_SESSION['CI_usu']) ? '/SISVOX/inicio_estudiante' : '/SISVOX/home';
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> - SISVO</title>
            <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
            <style>
                body { background: #090d1a; color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
                .box { background: #131b2e; border: 1px solid rgba(56, 189, 248, 0.22); border-radius: 22px; padding: 44px 34px; text-align: center; max-width: 480px; width: 100%; box-shadow: 0 24px 48px rgba(0,0,0,0.55); }
                .code-pill { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: 0.8px; color: #38bdf8; background: rgba(56, 189, 248, 0.12); border: 1px solid rgba(56, 189, 248, 0.25); margin-bottom: 14px; }
                .shield { font-size: 46px; margin-bottom: 12px; display: block; }
                h1 { font-size: 23px; color: #f8fafc; margin: 0 0 10px 0; font-weight: 800; }
                p { color: #94a3b8; font-size: 14.5px; line-height: 1.6; margin: 0 0 28px 0; }
                .actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
                .btn { display: inline-block; background: linear-gradient(135deg, #2563eb, #06b6d4); color: #fff; text-decoration: none; padding: 12px 26px; border-radius: 9999px; font-weight: 700; font-size: 14px; transition: transform 0.15s, filter 0.2s; }
                .btn:hover { filter: brightness(1.08); transform: translateY(-1px); }
                .btn-sec { background: transparent; color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.3); }
            </style>
        </head>
        <body>
            <div class="box">
                <span class="code-pill">SISVO · <?= $code ?></span>
                <span class="shield"><?= $icon ?></span>
                <h1><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h1>
                <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
                <div class="actions">
                    <a href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn">Ir al Inicio</a>
                    <a href="javascript:history.back()" class="btn btn-sec">Volver atrás</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}

// Obtener y normalizar la ruta
$route = $_GET['route'] ?? '';
$route = trim((string) $route, '/');

// Limpiar prefijos si llegaran por reescritura
if (str_starts_with($route, 'PUBLIC/index.php')) {
    $route = ltrim(substr($route, strlen('PUBLIC/index.php')), '?&=/');
} elseif (str_starts_with($route, 'index.php')) {
    $route = ltrim(substr($route, strlen('index.php')), '?&=/');
} elseif ($route === 'PUBLIC') {
    $route = '';
}

if ($route === '' || $route === 'index.php') {
    $route = 'home';
}

// Redirigir URLs con index.php o PUBLIC/ hacia su ruta limpia amigable (sin exponer archivos)
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$requestPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
if ($route !== 'error_acceso' && $requestMethod === 'GET' && (stripos($requestPath, 'index.php') !== false || preg_match('#^/SISVOX/PUBLIC/?$#i', $requestPath))) {
    $cleanQuery = $_GET;
    unset($cleanQuery['route']);
    $destinoLimpio = url($route === 'error_acceso' ? 'home' : $route, $cleanQuery);
    header('Location: ' . $destinoLimpio, true, 302);
    exit();
}

$esRutaApi = str_starts_with($route, 'api/') || $route === 'guardar_test' || $route === 'guardar-test';

set_exception_handler(function (Throwable $e) use ($esRutaApi): void {
    error_log('[SISVO Uncaught] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if ($esRutaApi) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['status' => 'error', 'success' => false, 'message' => 'No se pudo procesar tu solicitud en este momento.'], JSON_UNESCAPED_UNICODE);
        exit();
    }
    sisvo_render_status_page(500, '⚠️', 'Servicio temporalmente no disponible', 'Ocurrió un inconveniente al procesar tu solicitud. Por favor, intenta nuevamente.');
});

register_shutdown_function(function () use ($esRutaApi): void {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        error_log('[SISVO Fatal] ' . $err['message'] . ' in ' . $err['file'] . ':' . $err['line']);
        if ($esRutaApi) {
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode(['status' => 'error', 'success' => false, 'message' => 'No se pudo completar la operación en este momento.'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        sisvo_render_status_page(500, '⚠️', 'Algo salió mal', 'El módulo solicitado no pudo cargarse en este momento. Intenta regresar al inicio.');
    }
});

// Rutas limpias del asistente virtual y reportes (evitan exponer archivos .php al navegador)
if ($route === 'api/chatbot/mensaje') {
    define('SISVO_INTERNAL_DISPATCH', true);
    require_once __DIR__ . '/chatbot/api/chat.php';
    exit();
}
if ($route === 'api/chatbot/reporte') {
    define('SISVO_INTERNAL_DISPATCH', true);
    require_once __DIR__ . '/chatbot/guardar_reporte.php';
    exit();
}

require_once __DIR__ . '/../config/sisvo_conexion.php';

if (!$esRutaApi && $requestMethod === 'GET' && isset($pdo) && $pdo instanceof PDO) {
    require_once __DIR__ . '/../APP/HELPERS/notificador.php';
    sisvo_disparar_caducidad_automatica($pdo);
}

if ($route === 'registro_instituciones' || $route === 'registro_institucion' || $route === 'registro-institucion' || $route === 'institucion/registro') {
    $rutaMin = __DIR__ . '/../views/auth/registro_instituciones.php';
    $rutaMay = __DIR__ . '/../VIEWS/auth/registro_instituciones.php';

    if (file_exists($rutaMin)) {
        require_once $rutaMin;
        exit();
    } elseif (file_exists($rutaMay)) {
        require_once $rutaMay;
        exit();
    } else {
        error_log('[SISVO] Vista de registro institucional no disponible.');
        sisvo_render_status_page(500, '⚠️', 'Módulo no disponible', 'El formulario de registro institucional no está disponible en este momento.');
    }
}

switch ($route) {
    // --- ACCESO Y GENERAL ---
    case 'home':
    case 'inicio':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->seleccionarRol();
        break;

    case 'login':
    case 'iniciar-sesion':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'authenticate':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->authenticate();
        break;

    case 'registro':
    case 'registrarse':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->registro();
        break;

    case 'store_register':
    case 'guardar-registro':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->store();
        break;

    case 'logout':
    case 'cerrar-sesion':
    case 'salir':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    // --- VERIFICACIÓN DE CORREO ---
    case 'verificacion_pendiente':
    case 'verificacion-pendiente':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->verificacionPendiente();
        break;

    case 'verificar_correo':
    case 'verificar-correo':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->verificarCorreo();
        break;

    case 'reenviar_verificacion':
    case 'reenviar-verificacion':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->reenviarVerificacion();
        break;

    // --- SELECCIONAR EL ROL DE USUARIO ---
    case 'seleccionar_rol':
    case 'seleccionar-rol':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->seleccionarRol();
        break;

    // --- ROL: ESTUDIANTE / PÚBLICO ---
    case 'inicio_estudiante':
    case 'estudiante':
        require_once __DIR__ . '/../APP/Controllers/HomeController.php';
        (new HomeController())->index();
        break;

    case 'mi_cuenta':
    case 'mi-cuenta':
    case 'perfil':
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $rolActual = $_SESSION['user_rol'] ?? $_SESSION['rol'] ?? ($_SESSION['usuario']['rol'] ?? '');
        if ($rolActual === 'institucion') {
            require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
            (new PanelInstitucionController())->cuenta();
            break;
        }
        require_once __DIR__ . '/../APP/Controllers/PerfilController.php';
        (new PerfilController())->index();
        break;

    case 'carreras':
        require_once __DIR__ . '/../APP/Controllers/CarrerasController.php';
        (new CarrerasController())->index();
        break;

    case 'mis_carreras':
    case 'mis-carreras':
        require_once __DIR__ . '/../APP/Controllers/CarrerasController.php';
        (new CarrerasController())->misCarreras();
        break;

    case 'instituciones':
        require_once __DIR__ . '/../APP/Controllers/InstitucionController.php';
        (new InstitucionController())->index();
        break;

    case 'ver_institucion':
    case 'institucion':
        require_once __DIR__ . '/../APP/Controllers/InstitucionController.php';
        (new InstitucionController())->verPerfil();
        break;

    case 'convocatorias':
        require_once __DIR__ . '/../APP/Controllers/ConvocatoriaController.php';
        (new ConvocatoriaController())->index();
        break;

    case 'becas':
        require_once __DIR__ . '/../APP/Controllers/BecaController.php';
        (new BecaController())->index();
        break;

    case 'chatbot':
    case 'asistente':
        require_once __DIR__ . '/../app/Controllers/ChatbotController.php';
        (new ChatbotController())->index();
        break;

    case 'test':
    case 'test-vocacional':
        require_once __DIR__ . '/../APP/Controllers/TestController.php';
        (new TestController())->index();
        break;

    case 'guardar_test':
    case 'guardar-test':
        require_once __DIR__ . '/../APP/Controllers/TestController.php';
        (new TestController())->guardar();
        break;

    case 'acerca':
    case 'nosotros':
        require_once __DIR__ . '/../app/Controllers/AcercaController.php';
        (new AcercaController())->index();
        break;

    // --- ROL: INSTITUCIÓN (AUTENTICACIÓN Y REGISTRO) ---
    case 'login_institucion':
    case 'login-institucion':
    case 'institucion/login':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->loginInstitucion();
        break;

    case 'authenticate_institucion':
        require_once __DIR__ . '/../APP/Controllers/AuthController.php';
        (new AuthController())->authenticateInstitucion();
        break;

    case 'procesar_registro_institucion':
        require_once __DIR__ . '/../app/Controllers/AuthController.php';
        (new AuthController())->procesarRegistroInstitucion();
        exit();
        break;

    // --- ROL: PANEL DE INSTITUCIONES ---
    case 'panel_institucion':
    case 'panel-institucion':
    case 'institucion/dashboard':
    case 'institucion/panel':
    case 'institucion':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->index();
        break;

    case 'institucion_becas':
    case 'institucion/becas':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->becas();
        break;

    case 'guardar_beca':
    case 'institucion_guardar_beca':
    case 'institucion/guardar_beca':
    case 'institucion/guardar-beca':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->storeBeca();
        break;

    case 'institucion_eliminar_beca':
    case 'institucion/eliminar_beca':
    case 'institucion/eliminar-beca':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->deleteBeca();
        break;

    case 'institucion_convocatorias':
    case 'institucion/convocatorias':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->convocatorias();
        break;

    case 'guardar_convocatoria':
    case 'institucion_guardar_convocatoria':
    case 'institucion/guardar_convocatoria':
    case 'institucion/guardar-convocatoria':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->storeConvocatoria();
        break;

    case 'institucion_eliminar_convocatoria':
    case 'institucion/eliminar_convocatoria':
    case 'institucion/eliminar-convocatoria':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->deleteConvocatoria();
        break;

    case 'institucion_sedes':
    case 'institucion/sedes':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->sedes();
        break;

    case 'institucion_guardar_sede':
    case 'institucion/guardar_sede':
    case 'institucion/guardar-sede':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->storeSede();
        break;

    case 'institucion_eliminar_sede':
    case 'institucion/eliminar_sede':
    case 'institucion/eliminar-sede':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->deleteSede();
        break;

    case 'institucion_carreras':
    case 'institucion/carreras':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->carreras();
        break;

    case 'guardar_carrera':
    case 'institucion_guardar_carrera':
    case 'institucion/guardar_carrera':
    case 'institucion/guardar-carrera':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->storeCarrera();
        break;

    case 'institucion_eliminar_carrera':
    case 'institucion/eliminar_carrera':
    case 'institucion/eliminar-carrera':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->deleteCarrera();
        break;

    case 'institucion_cuenta':
    case 'institucion/cuenta':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->cuenta();
        break;

    case 'institucion_actualizar_cuenta':
    case 'institucion/actualizar_cuenta':
    case 'institucion/actualizar-cuenta':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->actualizarCuenta();
        break;

    case 'institucion_guardar_anuncio':
    case 'institucion/guardar_anuncio':
    case 'institucion/guardar-anuncio':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->guardarAnuncio();
        break;

    case 'institucion_eliminar_anuncio':
    case 'institucion/eliminar_anuncio':
    case 'institucion/eliminar-anuncio':
        require_once __DIR__ . '/../APP/Controllers/PanelInstitucionController.php';
        (new PanelInstitucionController())->eliminarAnuncio();
        break;

    // --- ROL: PANEL DE ADMINISTRACIÓN ---
    case 'admin':
    case 'admin_dashboard':
    case 'admin/dashboard':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->index();
        break;

    case 'admin/usuarios':
        $_GET['e'] = 'usuarios';
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin/directorio':
    case 'admin/universidades':
        $_GET['e'] = 'directorio';
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin/instituciones':
        $_GET['e'] = 'instituciones';
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin/becas':
        $_GET['e'] = 'becas';
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin/convocatorias':
        $_GET['e'] = 'convocatorias';
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin/anuncios':
        $_GET['e'] = 'anuncios';
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin_listado':
    case 'admin/listado':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->listado();
        break;

    case 'admin_crear':
    case 'admin/crear':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->crear();
        break;

    case 'admin_guardar_nuevo':
    case 'admin/guardar_nuevo':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->guardarNuevo();
        break;

    case 'admin_editar':
    case 'admin/editar':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->editar();
        break;

    case 'admin_guardar':
    case 'admin/guardar':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->guardar();
        break;

    case 'admin_eliminar':
    case 'admin/eliminar':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->eliminar();
        break;

    case 'admin_bitacora':
    case 'admin/bitacora':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->bitacora();
        break;

    case 'admin_bitacora_csv':
    case 'admin/bitacora/csv':
    case 'admin/bitacora-csv':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->bitacoraCsv();
        break;

    case 'admin_estadisticas':
    case 'admin/estadisticas':
    case 'admin/reportes':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->estadisticas();
        break;

    case 'admin/moderar':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->moderar();
        break;

    case 'admin/verificaciones':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->verificaciones();
        break;

    case 'admin/resolver_verificacion':
    case 'admin/resolver-verificacion':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->resolverVerificacion();
        break;

    case 'admin/resolver-apelacion':
    case 'admin/resolver_apelacion':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->resolverApelacion();
        break;

    case 'admin/reportes/excel':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->exportarExcel();
        break;

    case 'admin/reportes/datos':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->reporteJson();
        break;

    case 'admin/reportes/estado':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/AdminController.php';
        (new AdminController())->actualizarEstadoReporte();
        break;

    // --- SUSPENSIÓN DE CUENTAS ---
    case 'cuenta-suspendida':
    case 'cuenta_suspendida':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/SuspensionController.php';
        (new SuspensionController())->index();
        break;

    case 'enviar-apelacion':
    case 'enviar_apelacion':
        require_once __DIR__ . '/../config/sisvo_conexion.php';
        require_once __DIR__ . '/../APP/Controllers/SuspensionController.php';
        (new SuspensionController())->enviarApelacion();
        break;

    // --- PROTECCIÓN DE RECURSOS Y RUTAS NO ENCONTRADAS ---
    case 'error_acceso':
        sisvo_render_status_page(
            403,
            '🛡️',
            'Acceso Restringido',
            'Esta sección es de uso interno de la plataforma. Utiliza los enlaces del menú principal de SISVO para navegar.'
        );

    default:
        sisvo_render_status_page(
            404,
            '🧭',
            'Sección no encontrada',
            'La dirección solicitada no está disponible o cambió de ubicación dentro de SISVO.'
        );
}
