<?php
// APP/CONTROLLERS/SuspensionController.php
// Gestiona la página de cuenta suspendida y el envío de apelaciones.

require_once __DIR__ . '/../HELPERS/auth.php';
require_once __DIR__ . '/../HELPERS/bitacora.php';

class SuspensionController
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /** Muestra la página de suspensión (con temporizador y botón de apelación). */
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        // Si el usuario no tiene datos de suspensión en sesión, verificar en la BD
        // (puede llegar aquí tras navegar manualmente)
        $ci = $_SESSION['suspension_ci'] ?? ($_SESSION['CI_usu'] ?? null);

        if ($ci && empty($_SESSION['suspension_hasta'])) {
            try {
                $stmt = $this->pdo->prepare('SELECT suspendido_hasta FROM nuevo_usu WHERE CI_usu = ? LIMIT 1');
                $stmt->execute([$ci]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row && $row['suspendido_hasta']) {
                    $fin = new DateTime($row['suspendido_hasta'], new DateTimeZone('America/La_Paz'));
                    $now = new DateTime('now', new DateTimeZone('America/La_Paz'));
                    if ($fin > $now) {
                        $_SESSION['suspension_hasta'] = $fin->format('d/m/Y H:i');
                        $_SESSION['suspension_ci']    = $ci;
                    } else {
                        // La suspensión ya expiró → reactivar automáticamente y redirigir al login normal
                        $this->pdo->prepare('UPDATE nuevo_usu SET activo = 1, suspendido_hasta = NULL, motivo_suspension = NULL, fecha_suspension = NULL WHERE CI_usu = ?')
                            ->execute([$ci]);
                        unset($_SESSION['suspension_hasta'], $_SESSION['suspension_ci']);
                        header('Location: /SISVOX/login');
                        exit;
                    }
                } else {
                    header('Location: /SISVOX/login');
                    exit;
                }
            } catch (Throwable $ex) {
                header('Location: /SISVOX/login');
                exit;
            }
        }

        if (empty($_SESSION['suspension_hasta'])) {
            header('Location: /SISVOX/login');
            exit;
        }

        require __DIR__ . '/../../VIEWS/SUSPENSION/index.php';
    }

    /** Recibe el formulario de apelación enviado por el usuario suspendido. */
    public function enviarApelacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /SISVOX/cuenta-suspendida');
            exit;
        }

        $ci     = trim($_POST['ci'] ?? '');
        $motivo = trim($_POST['motivo'] ?? '');

        if ($ci === '' || $motivo === '') {
            $_SESSION['apelacion_msg'] = ['tipo' => 'error', 'msg' => 'Debes escribir el motivo de la apelación.'];
            header('Location: /SISVOX/cuenta-suspendida');
            exit;
        }

        // Límite: máximo 3 apelaciones pendientes por usuario
        try {
            $countStmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM suspension_apelaciones WHERE usuario_ci = ? AND estado = 'pendiente'"
            );
            $countStmt->execute([$ci]);
            if ((int) $countStmt->fetchColumn() >= 3) {
                $_SESSION['apelacion_msg'] = [
                    'tipo' => 'error',
                    'msg'  => 'Ya tienes 3 apelaciones pendientes. Espera a que un administrador las revise.',
                ];
                header('Location: /SISVOX/cuenta-suspendida');
                exit;
            }

            $this->pdo->prepare(
                'INSERT INTO suspension_apelaciones (usuario_ci, motivo) VALUES (?, ?)'
            )->execute([$ci, mb_substr($motivo, 0, 1000)]);

            bitacora_registrar_seguro('apelacion_enviada', 'usuarios', $ci, null, null,
                'Apelación de suspensión enviada', ['ci' => $ci, 'nombre' => null, 'rol' => null]);

            $_SESSION['apelacion_msg'] = [
                'tipo' => 'ok',
                'msg'  => 'Tu apelación fue enviada. Un administrador la revisará pronto.',
            ];
        } catch (Throwable $ex) {
            error_log('[SuspensionController::enviarApelacion] ' . $ex->getMessage());
            $_SESSION['apelacion_msg'] = [
                'tipo' => 'error',
                'msg'  => 'No se pudo enviar la apelación. Inténtalo de nuevo más tarde.',
            ];
        }

        header('Location: /SISVOX/cuenta-suspendida');
        exit;
    }
}
