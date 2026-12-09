<?php

class PanelInstitucionController
{
    private function verificarRolInstitucion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['CI_usu']) || ($_SESSION['user_rol'] ?? '') !== 'institucion') {
            header("Location: /SISVOX/login");
            exit();
        }
    }

    private function obtenerConexion()
    {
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
                error_log('[SISVO PanelInstitucion] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio no está disponible en este momento. Intenta más tarde.');
            }
        }
        return $pdo;
    }

    public function convocatorias()
    {
        $this->verificarRolInstitucion();
        $ciUsu = $_SESSION['CI_usu'] ?? '';
        $pdo = $this->obtenerConexion();

        $convocatorias = [];
        try {
            if (!empty($ciUsu)) {
                $stmtConv = $pdo->prepare("SELECT c.*, i.nombre_institucion FROM convocatorias c JOIN instituciones i ON c.CI_usu = i.CI_usu WHERE c.CI_usu = ? AND c.activo = 1 ORDER BY c.created_at DESC");
                $stmtConv->execute([$ciUsu]);
                $convocatorias = $stmtConv->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            $convocatorias = [];
        }

        $viewPath = __DIR__ . '/../../VIEWS/INSTITUCIONES_PANEL/convocatorias.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            error_log('[SISVO PanelInstitucion] Vista de convocatorias no disponible.');
            http_response_code(500);
            echo 'No se pudo mostrar la sección de convocatorias en este momento.';
        }
    }

    public function becas()
    {
        $this->verificarRolInstitucion();
        $ciUsu = $_SESSION['CI_usu'] ?? '';
        $pdo = $this->obtenerConexion();

        $becas = [];
        try {
            if (!empty($ciUsu)) {
                $stmtBecas = $pdo->prepare("SELECT b.*, i.nombre_institucion FROM becas b JOIN instituciones i ON b.CI_usu = i.CI_usu WHERE b.CI_usu = ? AND b.activo = 1 ORDER BY b.created_at DESC");
                $stmtBecas->execute([$ciUsu]);
                $becas = $stmtBecas->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            $becas = [];
        }

        require_once __DIR__ . '/../../VIEWS/INSTITUCIONES_PANEL/becas.php';
    }

    public function index()
    {
        $this->verificarRolInstitucion();
        $ciUsu = $_SESSION['CI_usu'] ?? '';
        $pdo = $this->obtenerConexion();

        $stats = [
            'carreras' => 0,
            'sedes' => 0,
            'convocatorias' => 0,
            'becas' => 0,
            'anuncios' => 0,
        ];
        $institucion = null;

        if (!empty($ciUsu)) {
            $stmtInst = $pdo->prepare("SELECT * FROM instituciones WHERE CI_usu = ?");
            $stmtInst->execute([$ciUsu]);
            $institucion = $stmtInst->fetch(PDO::FETCH_ASSOC);

            $stmtC = $pdo->prepare("SELECT count(*) FROM carreras WHERE CI_usu = ?");
            $stmtC->execute([$ciUsu]);
            $stats['carreras'] = (int) $stmtC->fetchColumn();

            $stmtS = $pdo->prepare("SELECT count(*) FROM sedes WHERE CI_usu = ?");
            $stmtS->execute([$ciUsu]);
            $stats['sedes'] = (int) $stmtS->fetchColumn();

            $stmtConv = $pdo->prepare("SELECT count(*) FROM convocatorias WHERE CI_usu = ?");
            $stmtConv->execute([$ciUsu]);
            $stats['convocatorias'] = (int) $stmtConv->fetchColumn();

            $stmtB = $pdo->prepare("SELECT count(*) FROM becas WHERE CI_usu = ?");
            $stmtB->execute([$ciUsu]);
            $stats['becas'] = (int) $stmtB->fetchColumn();

            $stmtA = $pdo->prepare("SELECT count(*) FROM institucion_anuncios WHERE CI_usu = ?");
            $stmtA->execute([$ciUsu]);
            $stats['anuncios'] = (int) $stmtA->fetchColumn();
        }

        require_once __DIR__ . '/../../VIEWS/INSTITUCIONES_PANEL/dashboard.php';
    }

    public function storeConvocatoria() 
    {
        $this->verificarRolInstitucion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ciUsu = $_SESSION['CI_usu'] ?? ''; 
            
            $titulo = trim($_POST['titulo'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $fechaCierre = $_POST['fecha_cierre'] ?? '';

            $pdo = $this->obtenerConexion();

            if (!empty($titulo) && !empty($categoria) && !empty($fechaCierre)) {
                $stmt = $pdo->prepare("INSERT INTO convocatorias (CI_usu, titulo, categoria, descripcion, fecha_cierre) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$ciUsu, $titulo, $categoria, $descripcion, $fechaCierre]);

                require_once __DIR__ . '/../HELPERS/notificador.php';
                notificarNuevaPublicacion($pdo, 'convocatoria', $ciUsu, $titulo, $descripcion, $fechaCierre);

                header("Location: /SISVOX/institucion/convocatorias?exito=creado");
                exit();
            } else {
                header("Location: /SISVOX/institucion/convocatorias?error=campos_vacios");
                exit();
            }
        }
    }

    public function deleteConvocatoria()
    {
        $this->verificarRolInstitucion();
        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci'] ?? '';
        $id = $_POST['id'] ?? $_GET['id'] ?? null;

        if ($ciUsu && $id) {
            $pdo = $this->obtenerConexion();
            $stmt = $pdo->prepare("UPDATE convocatorias SET activo = 0 WHERE id = ? AND CI_usu = ?");
            $stmt->execute([$id, $ciUsu]);
            header("Location: /SISVOX/institucion/convocatorias?exito=eliminado");
            exit();
        }

        header("Location: /SISVOX/institucion/convocatorias");
        exit();
    }

    public function storeBeca() 
    {
        $this->verificarRolInstitucion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ciUsu = $_SESSION['CI_usu'] ?? ''; 
            
            $titulo = trim($_POST['titulo'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $requisitos = trim($_POST['requisitos'] ?? '');
            $fechaCierre = $_POST['fecha_cierre'] ?? '';

            $pdo = $this->obtenerConexion();

            if (!empty($titulo) && !empty($fechaCierre)) {
                $stmt = $pdo->prepare("INSERT INTO becas (CI_usu, titulo, descripcion, requisitos, fecha_cierre) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$ciUsu, $titulo, $descripcion, $requisitos, $fechaCierre]);

                require_once __DIR__ . '/../HELPERS/notificador.php';
                $detalleBeca = trim($descripcion . ($requisitos !== '' ? "\n\nRequisitos: {$requisitos}" : ''));
                notificarNuevaPublicacion($pdo, 'beca', $ciUsu, $titulo, $detalleBeca, $fechaCierre);

                header("Location: /SISVOX/institucion/becas?exito=creado");
                exit();
            } else {
                header("Location: /SISVOX/institucion/becas?error=campos_vacios");
                exit();
            }
        }
    }

    public function deleteBeca()
    {
        $this->verificarRolInstitucion();
        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci'] ?? '';
        $id = $_POST['id'] ?? $_GET['id'] ?? null;

        if ($ciUsu && $id) {
            $pdo = $this->obtenerConexion();
            $stmt = $pdo->prepare("UPDATE becas SET activo = 0 WHERE id = ? AND CI_usu = ?");
            $stmt->execute([$id, $ciUsu]);
            header("Location: /SISVOX/institucion/becas?exito=eliminado");
            exit();
        }

        header("Location: /SISVOX/institucion/becas");
        exit();
    }
  public function sedes() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $ci_usu = $_SESSION['ci'] ?? $_SESSION['CI_usu'] ?? null;
        $nombreInstitucion = $_SESSION['nombre'] ?? $_SESSION['nombre_institucion'] ?? 'Institución';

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
                error_log('[SISVO PanelInstitucion] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio no está disponible en este momento. Intenta más tarde.');
            }
        }

        $stmt = $pdo->prepare("SELECT * FROM sedes WHERE CI_usu = ? ORDER BY id_sede DESC");
        $stmt->execute([$ci_usu]);
        $sedes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../VIEWS/INSTITUCIONES_PANEL/sedes.php';
    }
 public function storeSede() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $ci_usu = $_SESSION['ci'] ?? $_SESSION['CI_usu'] ?? null;

        $nombre_sede = $_POST['nombre_sede'] ?? '';
        $ciudad = $_POST['ciudad'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $telefono_sede = $_POST['telefono_sede'] ?? '';
        $url_maps = $_POST['url_maps'] ?? '';

        if (empty($nombre_sede) || empty($ciudad) || empty($direccion)) {
            header('Location: /SISVOX/institucion/sedes?error=campos_vacios');
            exit;
        }

        require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
        global $pdo;

        // 2. Si $pdo no está definido, lo inicializamos de forma segura
        if (!isset($pdo) || $pdo === null) {
            $host = 'localhost';
            $dbname = 'sisvo';
            $username = 'root';
            $password = '';
            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                error_log('[SISVO PanelInstitucion] ' . $e->getMessage());
                http_response_code(503);
                die('El servicio no está disponible en este momento. Intenta más tarde.');
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO sedes (CI_usu, nombre_sede, ciudad, direccion, telefono_sede, url_maps) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$ci_usu, $nombre_sede, $ciudad, $direccion, $telefono_sede, $url_maps]);

            require_once __DIR__ . '/../HELPERS/notificador.php';
            $detalleSede = trim("Ciudad: {$ciudad}\nDirección: {$direccion}" . ($telefono_sede !== '' ? "\nTeléfono: {$telefono_sede}" : ''));
            notificarNuevaPublicacion($pdo, 'sede', (string)$ci_usu, $nombre_sede, $detalleSede);

            header('Location: /SISVOX/institucion/sedes?exito=creado');
            exit;
        } catch (Exception $e) {
            error_log('[SISVO PanelInstitucion::storeSede] ' . $e->getMessage());
            header('Location: /SISVOX/institucion/sedes?error=no_guardado');
            exit;
        }
    }

    public function deleteSede()
    {
        $this->verificarRolInstitucion();
        $ci_usu = $_SESSION['ci'] ?? $_SESSION['CI_usu'] ?? null;
        $id_sede = $_POST['id_sede'] ?? $_GET['id'] ?? null;

        if ($ci_usu && $id_sede) {
            $pdo = $this->obtenerConexion();
            $stmt = $pdo->prepare("DELETE FROM sedes WHERE id_sede = ? AND CI_usu = ?");
            $stmt->execute([$id_sede, $ci_usu]);
            header("Location: /SISVOX/institucion/sedes?exito=eliminado");
            exit;
        }

        header("Location: /SISVOX/institucion/sedes");
        exit;
    }

    // Muestra el panel privado de la institución con el formulario y sus carreras
    public function carreras()
    {
        $this->verificarRolInstitucion();
        $ci_usu = $_SESSION['ci'] ?? $_SESSION['CI_usu'] ?? null;
        $nombreInstitucion = $_SESSION['nombre'] ?? $_SESSION['nombre_institucion'] ?? 'Institución';

        $pdo = $this->obtenerConexion();

        $stmtSedes = $pdo->prepare("SELECT * FROM sedes WHERE CI_usu = ? ORDER BY id_sede DESC");
        $stmtSedes->execute([$ci_usu]);
        $sedes = $stmtSedes->fetchAll(PDO::FETCH_ASSOC);

        $stmtCarreras = $pdo->prepare("
            SELECT c.*, s.nombre_sede, s.ciudad 
            FROM carreras c 
            LEFT JOIN sedes s ON c.id_sede = s.id_sede 
            WHERE c.CI_usu = ? 
            ORDER BY c.id_carrera DESC
        ");
        $stmtCarreras->execute([$ci_usu]);
        $carreras = $stmtCarreras->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../VIEWS/INSTITUCIONES_PANEL/carreras.php';
    }

    public function storeCarrera()
    {
        $this->verificarRolInstitucion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ci_usu = $_SESSION['ci'] ?? $_SESSION['CI_usu'] ?? null;

            $nombre_carrera = trim($_POST['nombre_carrera'] ?? '');
            $id_sede = !empty($_POST['id_sede']) ? (int) $_POST['id_sede'] : null;
            $nivel = trim($_POST['nivel'] ?? 'Licenciatura');
            $duracion = trim($_POST['duracion'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');

            if (empty($nombre_carrera)) {
                header("Location: /SISVOX/institucion/carreras?error=campos_vacios");
                exit;
            }

            $pdo = $this->obtenerConexion();
            $stmt = $pdo->prepare("INSERT INTO carreras (CI_usu, id_sede, nombre_carrera, nivel, duracion, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$ci_usu, $id_sede, $nombre_carrera, $nivel, $duracion, $descripcion]);

            require_once __DIR__ . '/../HELPERS/notificador.php';
            $detalleCarrera = trim(($nivel !== '' ? "Nivel: {$nivel}" : '') . ($duracion !== '' ? " · Duración: {$duracion}" : '') . ($descripcion !== '' ? "\n{$descripcion}" : ''));
            notificarNuevaPublicacion($pdo, 'carrera', (string)$ci_usu, $nombre_carrera, $detalleCarrera);

            header("Location: /SISVOX/institucion/carreras?exito=creado");
            exit;
        }
    }

    public function deleteCarrera()
    {
        $this->verificarRolInstitucion();
        $ci_usu = $_SESSION['ci'] ?? $_SESSION['CI_usu'] ?? null;
        $id_carrera = $_POST['id_carrera'] ?? $_GET['id'] ?? null;

        if ($ci_usu && $id_carrera) {
            $pdo = $this->obtenerConexion();
            $stmt = $pdo->prepare("DELETE FROM carreras WHERE id_carrera = ? AND CI_usu = ?");
            $stmt->execute([$id_carrera, $ci_usu]);
            header("Location: /SISVOX/institucion/carreras?exito=eliminado");
            exit;
        }

        header("Location: /SISVOX/institucion/carreras");
        exit;
    }

    private function verificarTablasPerfil()
    {
        $pdo = $this->obtenerConexion();
        try {
            $cols = $pdo->query("SHOW COLUMNS FROM instituciones")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('descripcion', $cols)) {
                $pdo->exec("ALTER TABLE instituciones ADD COLUMN descripcion TEXT NULL");
            }
            if (!in_array('foto_perfil', $cols)) {
                $pdo->exec("ALTER TABLE instituciones ADD COLUMN foto_perfil VARCHAR(255) NULL");
            }
            if (!in_array('sitio_web', $cols)) {
                $pdo->exec("ALTER TABLE instituciones ADD COLUMN sitio_web VARCHAR(150) NULL");
            }
            if (!in_array('tipo_institucion', $cols)) {
                $pdo->exec("ALTER TABLE instituciones ADD COLUMN tipo_institucion VARCHAR(50) NOT NULL DEFAULT 'universidad_privada'");
            }
        } catch (Exception $e) {
            // Continuar
        }

        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS institucion_anuncios (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                CI_usu VARCHAR(50) NOT NULL,
                titulo VARCHAR(200) NOT NULL,
                descripcion TEXT NULL,
                imagen VARCHAR(255) NULL,
                fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_anuncio_ci (CI_usu)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (Exception $e) {
            // Continuar
        }
    }

    public function cuenta()
    {
        $this->verificarRolInstitucion();
        $this->verificarTablasPerfil();

        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci'] ?? '';
        $pdo = $this->obtenerConexion();

        $stmtInst = $pdo->prepare("SELECT i.*, u.correo, u.nombre AS nombre_usu FROM instituciones i LEFT JOIN nuevo_usu u ON i.CI_usu = u.CI_usu WHERE i.CI_usu = ? LIMIT 1");
        $stmtInst->execute([$ciUsu]);
        $institucion = $stmtInst->fetch(PDO::FETCH_ASSOC);

        if (!$institucion) {
            $stmtUsu = $pdo->prepare("SELECT * FROM nuevo_usu WHERE CI_usu = ? LIMIT 1");
            $stmtUsu->execute([$ciUsu]);
            $u = $stmtUsu->fetch(PDO::FETCH_ASSOC);
            $nombre = $u['nombre'] ?? 'Institución';
            $pdo->prepare("INSERT INTO instituciones (CI_usu, nombre_institucion, telefono, verificado) VALUES (?, ?, ?, 0)")
                ->execute([$ciUsu, $nombre, $u['telefono'] ?? '']);
            
            $stmtInst->execute([$ciUsu]);
            $institucion = $stmtInst->fetch(PDO::FETCH_ASSOC);
        }

        $nombreInstitucion = $institucion['nombre_institucion'] ?? ($_SESSION['nombre'] ?? 'Institución');

        $stmtAnuncios = $pdo->prepare("SELECT * FROM institucion_anuncios WHERE CI_usu = ? AND activo = 1 ORDER BY fecha DESC");
        $stmtAnuncios->execute([$ciUsu]);
        $anuncios = $stmtAnuncios->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../VIEWS/INSTITUCIONES_PANEL/cuenta.php';
    }

    public function actualizarCuenta()
    {
        $this->verificarRolInstitucion();
        $this->verificarTablasPerfil();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /SISVOX/institucion/cuenta");
            exit;
        }

        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci'] ?? '';
        $pdo = $this->obtenerConexion();

        $nombreInstitucion = trim($_POST['nombre_institucion'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $sitioWeb = trim($_POST['sitio_web'] ?? '');
        $tipoInstitucion = trim($_POST['tipo_institucion'] ?? 'universidad_privada');
        $permitidosTipos = ['universidad_publica', 'universidad_privada', 'instituto_tecnico', 'especial'];
        if (!in_array($tipoInstitucion, $permitidosTipos)) {
            $tipoInstitucion = 'universidad_privada';
        }

        if (empty($nombreInstitucion)) {
            header("Location: /SISVOX/institucion/cuenta?error=nombre_vacio");
            exit;
        }

        $fotoPerfilPath = null;
        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
            $archivo = $_FILES['foto_perfil'];
            $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (in_array($ext, $permitidas)) {
                $uploadDir = __DIR__ . '/../../PUBLIC/IMGS/instituciones/';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
                $nombreArchivo = 'logo_' . preg_replace('/[^a-zA-Z0-9]/', '', $ciUsu) . '_' . time() . '.' . $ext;
                $destino = $uploadDir . $nombreArchivo;

                if (move_uploaded_file($archivo['tmp_name'], $destino)) {
                    $fotoPerfilPath = '/SISVOX/imgs/instituciones/' . $nombreArchivo;
                }
            }
        }

        if ($fotoPerfilPath !== null) {
            $stmt = $pdo->prepare("UPDATE instituciones SET nombre_institucion = ?, descripcion = ?, telefono = ?, sitio_web = ?, tipo_institucion = ?, foto_perfil = ? WHERE CI_usu = ?");
            $stmt->execute([$nombreInstitucion, $descripcion, $telefono, $sitioWeb, $tipoInstitucion, $fotoPerfilPath, $ciUsu]);
        } else {
            $stmt = $pdo->prepare("UPDATE instituciones SET nombre_institucion = ?, descripcion = ?, telefono = ?, sitio_web = ?, tipo_institucion = ? WHERE CI_usu = ?");
            $stmt->execute([$nombreInstitucion, $descripcion, $telefono, $sitioWeb, $tipoInstitucion, $ciUsu]);
        }

        try {
            $pdo->prepare("UPDATE nuevo_usu SET nombre = ?, telefono = ? WHERE CI_usu = ?")->execute([$nombreInstitucion, $telefono, $ciUsu]);
        } catch (Exception $e) {}

        $_SESSION['nombre'] = $nombreInstitucion;
        $_SESSION['nombre_institucion'] = $nombreInstitucion;
        if (isset($_SESSION['usuario'])) {
            $_SESSION['usuario']['nombre'] = $nombreInstitucion;
        }

        header("Location: /SISVOX/institucion/cuenta?exito=datos_actualizados");
        exit;
    }

    public function guardarAnuncio()
    {
        $this->verificarRolInstitucion();
        $this->verificarTablasPerfil();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /SISVOX/institucion/cuenta");
            exit;
        }

        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci'] ?? '';
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        if (empty($titulo)) {
            header("Location: /SISVOX/institucion/cuenta?error=titulo_anuncio_vacio");
            exit;
        }

        $imagenPath = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $archivo = $_FILES['imagen'];
            $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (in_array($ext, $permitidas)) {
                $uploadDir = __DIR__ . '/../../PUBLIC/IMGS/anuncios/';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
                $nombreArchivo = 'anuncio_' . preg_replace('/[^a-zA-Z0-9]/', '', $ciUsu) . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $destino = $uploadDir . $nombreArchivo;

                if (move_uploaded_file($archivo['tmp_name'], $destino)) {
                    $imagenPath = '/SISVOX/imgs/anuncios/' . $nombreArchivo;
                }
            }
        }

        $pdo = $this->obtenerConexion();
        $stmt = $pdo->prepare("INSERT INTO institucion_anuncios (CI_usu, titulo, descripcion, imagen) VALUES (?, ?, ?, ?)");
        $stmt->execute([$ciUsu, $titulo, $descripcion, $imagenPath]);

        require_once __DIR__ . '/../HELPERS/notificador.php';
        notificarNuevaPublicacion($pdo, 'anuncio', $ciUsu, $titulo, $descripcion);

        header("Location: /SISVOX/institucion/cuenta?exito=anuncio_creado");
        exit;
    }

    public function eliminarAnuncio()
    {
        $this->verificarRolInstitucion();
        $this->verificarTablasPerfil();

        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci'] ?? '';
        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($ciUsu && $id) {
            $pdo = $this->obtenerConexion();
            $stmt = $pdo->prepare("SELECT imagen FROM institucion_anuncios WHERE id = ? AND CI_usu = ?");
            $stmt->execute([$id, $ciUsu]);
            $anuncio = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($anuncio && !empty($anuncio['imagen'])) {
                $relPath = ltrim(str_replace('/SISVOX/', '', $anuncio['imagen']), '/');
                $filePath = __DIR__ . '/../../' . $relPath;
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }

            $stmtDel = $pdo->prepare("UPDATE institucion_anuncios SET activo = 0 WHERE id = ? AND CI_usu = ?");
            $stmtDel->execute([$id, $ciUsu]);

            header("Location: /SISVOX/institucion/cuenta?exito=anuncio_eliminado");
            exit;
        }

        header("Location: /SISVOX/institucion/cuenta");
        exit;
    }
}
