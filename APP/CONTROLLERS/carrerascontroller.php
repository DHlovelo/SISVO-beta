<?php
class CarrerasController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
        global $pdo;

        if (!isset($pdo) || $pdo === null) {
            $host = 'localhost';
            $dbname = 'sisvo';
            $username = 'root';
            $password = '';
            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión a la Base de Datos: " . $e->getMessage());
            }
        }

        $carrerasPublicas = [];
        try {
            $sql = "SELECT c.*, 
                           s.nombre_sede, s.ciudad, s.direccion, s.telefono_sede, s.url_maps,
                           COALESCE(i.nombre_institucion, u.nombre_c_usu, 'Institución') AS nombre_institucion,
                           COALESCE(i.telefono, u.telefono, '') AS telefono_institucion
                    FROM carreras c 
                    LEFT JOIN sedes s ON c.id_sede = s.id_sede 
                    LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
                    LEFT JOIN nuevo_usu u ON c.CI_usu = u.CI_usu
                    ORDER BY c.id_carrera DESC";
            
            $stmt = $pdo->query($sql);
            $carrerasPublicas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('[CarrerasController] ' . $e->getMessage());
            $carrerasPublicas = [];
        }

        $GLOBALS['carrerasPublicas'] = $carrerasPublicas;
        $_GET['route'] = 'carreras';

        $layoutPath = __DIR__ . '/../../VIEWS/layouts/app_layout.php';
        $layoutMin = __DIR__ . '/../../views/layouts/app_layout.php';

        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } elseif (file_exists($layoutMin)) {
            require_once $layoutMin;
        } else {
            require_once __DIR__ . '/../../VIEWS/CARRERAS/index.php';
        }
    }
}