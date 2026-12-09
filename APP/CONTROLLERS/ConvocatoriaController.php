<?php
class ConvocatoriaController {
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
                error_log('[SISVO ConvocatoriaController] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio de convocatorias no está disponible en este momento.');
            }
        }

        $convocatorias = [];
        $becas = [];
        try {
            $stmtConv = $pdo->query("SELECT c.*, COALESCE(i.nombre_institucion, 'Institución Aliada') AS nombre_institucion 
                                     FROM convocatorias c 
                                     LEFT JOIN instituciones i ON c.ci_usu = i.CI_usu 
                                     WHERE c.activo = 1 AND (i.activo IS NULL OR i.activo = 1)
                                     ORDER BY c.created_at DESC");
            $convocatorias = $stmtConv->fetchAll(PDO::FETCH_ASSOC);

            $stmtBecas = $pdo->query("SELECT b.*, COALESCE(i.nombre_institucion, 'Institución Aliada') AS nombre_institucion 
                                      FROM becas b 
                                      LEFT JOIN instituciones i ON b.CI_usu = i.CI_usu 
                                      WHERE b.activo = 1 AND (i.activo IS NULL OR i.activo = 1)
                                      ORDER BY b.created_at DESC");
            $becas = $stmtBecas->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $convocatorias = [];
            $becas = [];
        }

        $GLOBALS['convocatorias'] = $convocatorias;
        $GLOBALS['becas'] = $becas;

        $_GET['route'] = 'convocatorias';

        $layoutPath = __DIR__ . '/../../VIEWS/layouts/app_layout.php';
        
        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } else {
            $layoutPathAlt = __DIR__ . '/../../views/layouts/app_layout.php';
            if (file_exists($layoutPathAlt)) {
                require_once $layoutPathAlt;
            } else {
                error_log('[SISVO ConvocatoriaController] Layout principal no disponible.');
                http_response_code(500);
                echo 'No se pudo mostrar esta sección en este momento.';
            }
        }
    }
}