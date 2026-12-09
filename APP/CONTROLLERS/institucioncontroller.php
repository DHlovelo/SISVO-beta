<?php
class InstitucionController {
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
                error_log('[SISVO InstitucionController] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio de instituciones no está disponible en este momento.');
            }
        }

        // Asegurar columna tipo_institucion en instituciones
        try {
            $cols = $pdo->query("SHOW COLUMNS FROM instituciones")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('tipo_institucion', $cols)) {
                $pdo->exec("ALTER TABLE instituciones ADD COLUMN tipo_institucion VARCHAR(50) NOT NULL DEFAULT 'universidad_privada'");
            }
        } catch (Exception $e) {}

        // Obtener todas las instituciones
        $instituciones = [];
        try {
            $stmt = $pdo->query("SELECT i.*, 
                    COALESCE(i.nombre_institucion, u.nombre, 'Institución') AS nombre_institucion,
                    u.correo,
                    COALESCE(i.tipo_institucion, 'universidad_privada') AS tipo_institucion
                FROM instituciones i 
                LEFT JOIN nuevo_usu u ON i.CI_usu = u.CI_usu 
                WHERE i.activo = 1
                ORDER BY i.nombre_institucion ASC");
            $instituciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $instituciones = [];
        }

        // Obtener sedes agrupadas por CI_usu
        $sedesByCi = [];
        try {
            $stmtSedes = $pdo->query("SELECT * FROM sedes ORDER BY id_sede DESC");
            $sedesList = $stmtSedes->fetchAll(PDO::FETCH_ASSOC);
            foreach ($sedesList as $sede) {
                $ci = $sede['CI_usu'] ?? '';
                if (!isset($sedesByCi[$ci])) {
                    $sedesByCi[$ci] = [];
                }
                $sedesByCi[$ci][] = $sede;
            }
        } catch (Exception $e) {
            $sedesByCi = [];
        }

        // Obtener conteo de carreras por CI_usu
        $carrerasCountByCi = [];
        try {
            $stmtCount = $pdo->query("SELECT CI_usu, COUNT(*) as total FROM carreras GROUP BY CI_usu");
            $counts = $stmtCount->fetchAll(PDO::FETCH_ASSOC);
            foreach ($counts as $row) {
                $carrerasCountByCi[$row['CI_usu']] = (int) $row['total'];
            }
        } catch (Exception $e) {
            $carrerasCountByCi = [];
        }

        // Clasificar por catálogos
        $catalogos = [
            'publicas' => [],
            'privadas' => [],
            'tecnicos' => [],
            'especiales' => []
        ];

        foreach ($instituciones as $inst) {
            $tipo = $inst['tipo_institucion'] ?? 'universidad_privada';
            
            // Detección inteligente por nombre si no coincide
            $nombreLower = strtolower($inst['nombre_institucion'] ?? '');
            if ($tipo === 'universidad_publica' || strpos($nombreLower, 'umsa') !== false || strpos($nombreLower, 'upea') !== false || strpos($nombreLower, 'pública') !== false || strpos($nombreLower, 'publica') !== false) {
                $catalogos['publicas'][] = $inst;
            } elseif ($tipo === 'instituto_tecnico' || strpos($nombreLower, 'instituto') !== false || strpos($nombreLower, 'tecnológico') !== false || strpos($nombreLower, 'tecnologico') !== false || strpos($nombreLower, 'incos') !== false) {
                $catalogos['tecnicos'][] = $inst;
            } elseif ($tipo === 'especial' || strpos($nombreLower, 'cba') !== false || strpos($nombreLower, 'academia') !== false || strpos($nombreLower, 'idiomas') !== false || strpos($nombreLower, 'conservatorio') !== false) {
                $catalogos['especiales'][] = $inst;
            } else {
                $catalogos['privadas'][] = $inst;
            }
        }

        // Obtener todas las publicaciones (anuncios con fotos)
        $publicaciones = [];
        try {
            $stmtPub = $pdo->query("SELECT a.*, 
                    COALESCE(i.nombre_institucion, u.nombre, 'Institución') AS nombre_institucion,
                    i.foto_perfil,
                    i.telefono,
                    i.sitio_web,
                    i.tipo_institucion,
                    i.verificado
                FROM institucion_anuncios a
                LEFT JOIN instituciones i ON a.CI_usu = i.CI_usu
                LEFT JOIN nuevo_usu u ON a.CI_usu = u.CI_usu
                WHERE a.activo = 1 AND (i.activo IS NULL OR i.activo = 1)
                ORDER BY a.fecha DESC");
            $publicaciones = $stmtPub->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $publicaciones = [];
        }

        $GLOBALS['instituciones'] = $instituciones;
        $GLOBALS['catalogos'] = $catalogos;
        $GLOBALS['publicaciones'] = $publicaciones;
        $GLOBALS['sedesByCi'] = $sedesByCi;
        $GLOBALS['carrerasCountByCi'] = $carrerasCountByCi;

        $_GET['route'] = 'instituciones';

        $layoutPath = __DIR__ . '/../../VIEWS/layouts/app_layout.php';
        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } else {
            $layoutPathAlt = __DIR__ . '/../../views/layouts/app_layout.php';
            if (file_exists($layoutPathAlt)) {
                require_once $layoutPathAlt;
            } else {
                error_log('[SISVO InstitucionController] Layout principal no disponible.');
                http_response_code(500);
                echo 'No se pudo mostrar esta sección en este momento.';
            }
        }
    }

    public function verPerfil() {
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
                error_log('[SISVO InstitucionController] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio de instituciones no está disponible en este momento.');
            }
        }

        $ci = trim($_GET['ci'] ?? '');
        $id = (int) ($_GET['id'] ?? 0);

        $institucion = null;
        if (!empty($ci)) {
            $stmt = $pdo->prepare("SELECT i.*, u.correo, u.nombre AS nombre_usu FROM instituciones i LEFT JOIN nuevo_usu u ON i.CI_usu = u.CI_usu WHERE i.CI_usu = ? AND i.activo = 1 LIMIT 1");
            $stmt->execute([$ci]);
            $institucion = $stmt->fetch(PDO::FETCH_ASSOC);
        } elseif ($id > 0) {
            $stmt = $pdo->prepare("SELECT i.*, u.correo, u.nombre AS nombre_usu FROM instituciones i LEFT JOIN nuevo_usu u ON i.CI_usu = u.CI_usu WHERE i.id = ? AND i.activo = 1 LIMIT 1");
            $stmt->execute([$id]);
            $institucion = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($institucion) {
                $ci = $institucion['CI_usu'] ?? '';
            }
        }

        // Si no se encontró en la tabla instituciones pero tenemos ci, buscar en nuevo_usu
        if (!$institucion && !empty($ci)) {
            $stmtUsu = $pdo->prepare("SELECT * FROM nuevo_usu WHERE CI_usu = ? LIMIT 1");
            $stmtUsu->execute([$ci]);
            $u = $stmtUsu->fetch(PDO::FETCH_ASSOC);
            if ($u) {
                $institucion = [
                    'CI_usu' => $ci,
                    'nombre_institucion' => $u['nombre'] ?? 'Institución',
                    'telefono' => $u['telefono'] ?? '',
                    'correo' => $u['correo'] ?? '',
                    'descripcion' => '',
                    'foto_perfil' => null,
                    'sitio_web' => '',
                    'tipo_institucion' => 'universidad_privada',
                    'verificado' => 0
                ];
            }
        }

        // Anuncios
        $anuncios = [];
        if (!empty($ci)) {
            try {
                $stmtAnuncios = $pdo->prepare("SELECT * FROM institucion_anuncios WHERE CI_usu = ? AND activo = 1 ORDER BY fecha DESC");
                $stmtAnuncios->execute([$ci]);
                $anuncios = $stmtAnuncios->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                $anuncios = [];
            }
        }

        // Sedes
        $sedes = [];
        if (!empty($ci)) {
            try {
                $stmtSedes = $pdo->prepare("SELECT * FROM sedes WHERE CI_usu = ? ORDER BY id_sede DESC");
                $stmtSedes->execute([$ci]);
                $sedes = $stmtSedes->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                $sedes = [];
            }
        }

        // Carreras
        $carreras = [];
        if (!empty($ci)) {
            try {
                $stmtCarreras = $pdo->prepare("SELECT c.*, s.nombre_sede, s.ciudad 
                    FROM carreras c 
                    LEFT JOIN sedes s ON c.id_sede = s.id_sede 
                    WHERE c.CI_usu = ? AND c.activo = 1 
                    ORDER BY c.nombre_carrera ASC");
                $stmtCarreras->execute([$ci]);
                $carreras = $stmtCarreras->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                $carreras = [];
            }
        }

        $GLOBALS['perfilInstitucion'] = $institucion;
        $GLOBALS['anunciosInstitucion'] = $anuncios;
        $GLOBALS['sedesInstitucion'] = $sedes;
        $GLOBALS['carrerasInstitucion'] = $carreras;

        $_GET['route'] = 'ver_institucion';

        $layoutPath = __DIR__ . '/../../VIEWS/layouts/app_layout.php';
        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } else {
            require_once __DIR__ . '/../../views/layouts/app_layout.php';
        }
    }
}
