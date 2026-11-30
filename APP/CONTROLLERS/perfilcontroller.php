<?php
class PerfilController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
        global $pdo;

        if (!isset($pdo)) {
            $host = 'localhost';
            $dbname = 'sisvo';
            $username = 'root';
            $password = '';
            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                error_log('[SISVO PerfilController] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio de perfil no está disponible en este momento.');
            }
        }

        $ci_usu = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? $_SESSION['usuario']['ci'] ?? null;

        $mensaje = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ci_usu) {
            $nuevoNombre          = trim($_POST['nombre'] ?? '');
            $nuevoApellidoPaterno = trim($_POST['apellido_paterno'] ?? '');
            $nuevoApellidoMaterno = trim($_POST['apellido_materno'] ?? '');
            $nuevoPassword        = $_POST['password'] ?? '';
            $has_pwd              = password_hash($nuevoPassword, PASSWORD_DEFAULT);
            try {
                if (!empty($nuevoPassword)) {
                    $stmtUpdate = $pdo->prepare("UPDATE nuevo_usu SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, contrasena = ? WHERE CI_usu = ?");
                    $stmtUpdate->execute([
                        $nuevoNombre,
                        $nuevoApellidoPaterno !== '' ? $nuevoApellidoPaterno : null,
                        $nuevoApellidoMaterno !== '' ? $nuevoApellidoMaterno : null,
                        $has_pwd,
                        $ci_usu
                    ]);
                } else {
                    $stmtUpdate = $pdo->prepare("UPDATE nuevo_usu SET nombre = ?, apellido_paterno = ?, apellido_materno = ? WHERE CI_usu = ?");
                    $stmtUpdate->execute([
                        $nuevoNombre,
                        $nuevoApellidoPaterno !== '' ? $nuevoApellidoPaterno : null,
                        $nuevoApellidoMaterno !== '' ? $nuevoApellidoMaterno : null,
                        $ci_usu
                    ]);
                }

                $nombreCompleto = trim(implode(' ', array_filter([$nuevoNombre, $nuevoApellidoPaterno, $nuevoApellidoMaterno])));
                $_SESSION['nombre'] = $nombreCompleto;
                if (isset($_SESSION['usuario'])) {
                    $_SESSION['usuario']['nombre'] = $nombreCompleto;
                }

                $mensaje = "¡Perfil y contraseña actualizados con éxito!";
            } catch (Exception $e) {
                error_log('[SISVO PerfilController::update] ' . $e->getMessage());
                $mensaje = "No se pudieron actualizar los datos en este momento. Intenta nuevamente.";
            }
        }

        $usuario = [];
        $testResultado = null;
        if ($ci_usu) {
            $stmt = $pdo->prepare("SELECT *, TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo FROM nuevo_usu WHERE CI_usu = ?");
            $stmt->execute([$ci_usu]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmtTest = $pdo->prepare("SELECT * FROM test_resultados WHERE CI_usu = ?");
            $stmtTest->execute([$ci_usu]);
            $testResultado = $stmtTest->fetch(PDO::FETCH_ASSOC);
        }

        $GLOBALS['usuario'] = $usuario;
        $GLOBALS['test_resultado'] = $testResultado;
        $GLOBALS['mensaje_perfil'] = $mensaje;
        $_GET['route'] = 'mi_cuenta';

        $layoutPath = __DIR__ . '/../../VIEWS/layouts/app_layout.php';
        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } else {
            require_once __DIR__ . '/../../views/layouts/app_layout.php';
        }
    }
}