<?php

require_once __DIR__ . '/../HELPERS/auth.php';
require_once __DIR__ . '/../HELPERS/bitacora.php';
require_once __DIR__ . '/../HELPERS/mailer.php';

if (!function_exists('adm_h')) {
    function adm_h($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

class AdminController
{
    private const BASE = '/SISVOX';
    private const POR_PAGINA = 25;

    private const ENTIDADES = [
        'usuarios' => [
            'titulo'    => 'Usuarios',
            'singular'  => 'usuario',
            'tabla'     => 'nuevo_usu',
            'pk_col'    => 'CI_usu',
            'pk'        => 'CI_usu',
            'select'    => 'CI_usu, nombre, apellido_paterno, apellido_materno, telefono, correo, fecha_nacimiento, rol, activo, email_verificado',
            'from'      => 'nuevo_usu',
            'buscar'    => ['CI_usu', 'nombre', 'apellido_paterno', 'apellido_materno', 'correo'],
            'orden'     => 'nombre ASC, apellido_paterno ASC',
            'eliminable' => false,
            'columnas'  => ['CI_usu' => 'CI', 'nombre' => 'Nombre', 'apellido_paterno' => 'Ap. Paterno', 'apellido_materno' => 'Ap. Materno', 'correo' => 'Correo', 'rol' => 'Rol', 'activo' => 'Estado'],
            'campos'    => [
                'nombre'           => ['label' => 'Nombre(s)',        'tipo' => 'text',   'req' => true,  'max' => 100],
                'apellido_paterno' => ['label' => 'Apellido paterno', 'tipo' => 'text',   'req' => false, 'max' => 60,  'nullable' => true],
                'apellido_materno' => ['label' => 'Apellido materno', 'tipo' => 'text',   'req' => false, 'max' => 60,  'nullable' => true],
                'telefono'         => ['label' => 'Celular (8 dígitos)', 'tipo' => 'text', 'req' => true, 'max' => 8],
                'correo'           => ['label' => 'Correo',           'tipo' => 'email',  'req' => true,  'max' => 100],
                'fecha_nacimiento' => ['label' => 'Fecha de nacimiento', 'tipo' => 'date', 'req' => true],
                'rol'              => ['label' => 'Rol',              'tipo' => 'select', 'req' => true,
                                       'opciones' => ['usuario' => 'Estudiante', 'institucion' => 'Institución', 'admin' => 'Administrador']],
                'activo'           => ['label' => 'Cuenta',           'tipo' => 'select', 'req' => true,
                                       'opciones' => ['1' => 'Activa', '0' => 'Desactivada']],
                'email_verificado' => ['label' => 'Correo verificado', 'tipo' => 'select', 'req' => true,
                                       'opciones' => ['1' => 'Sí', '0' => 'No']],
            ],
        ],
        'becas' => [
            'titulo'    => 'Becas',
            'singular'  => 'beca',
            'tabla'     => 'becas',
            'pk_col'    => 'id',
            'pk'        => 'b.id',
            'select'    => 'b.id, b.CI_usu, b.titulo, b.descripcion, b.requisitos, b.fecha_cierre, b.created_at, b.activo, COALESCE(i.nombre_institucion, "Institución") AS nombre_institucion',
            'from'      => 'becas b LEFT JOIN instituciones i ON i.CI_usu = b.CI_usu',
            'buscar'    => ['b.titulo', 'i.nombre_institucion'],
            'orden'     => 'b.activo DESC, b.created_at DESC',
            'creable'   => true,
            'eliminable' => true,
            'columnas'  => ['titulo' => 'Título', 'nombre_institucion' => 'Institución', 'fecha_cierre' => 'Cierre', 'activo' => 'Estado'],
            'campos'    => [
                'titulo'       => ['label' => 'Título',       'tipo' => 'text',     'req' => true,  'max' => 200],
                'descripcion'  => ['label' => 'Descripción',  'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'requisitos'   => ['label' => 'Requisitos',   'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'fecha_cierre' => ['label' => 'Fecha de cierre', 'tipo' => 'date',  'req' => true],
                'activo'       => ['label' => 'Estado',       'tipo' => 'select',   'req' => true,
                                   'opciones' => ['1' => 'Activa', '0' => 'Inactiva']],
            ],
        ],
        'convocatorias' => [
            'titulo'    => 'Convocatorias',
            'singular'  => 'convocatoria',
            'tabla'     => 'convocatorias',
            'pk_col'    => 'id',
            'pk'        => 'c.id',
            'select'    => 'c.id, c.CI_usu, c.titulo, c.categoria, c.descripcion, c.fecha_cierre, c.created_at, c.activo, COALESCE(i.nombre_institucion, "Institución") AS nombre_institucion',
            'from'      => 'convocatorias c LEFT JOIN instituciones i ON i.CI_usu = c.CI_usu',
            'buscar'    => ['c.titulo', 'c.categoria', 'i.nombre_institucion'],
            'orden'     => 'c.activo DESC, c.created_at DESC',
            'creable'   => true,
            'eliminable' => true,
            'columnas'  => ['titulo' => 'Título', 'categoria' => 'Categoría', 'nombre_institucion' => 'Institución', 'fecha_cierre' => 'Cierre', 'activo' => 'Estado'],
            'campos'    => [
                'titulo'       => ['label' => 'Título',    'tipo' => 'text',     'req' => true,  'max' => 200],
                'categoria'    => ['label' => 'Categoría', 'tipo' => 'text',     'req' => true,  'max' => 100],
                'descripcion'  => ['label' => 'Descripción', 'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'fecha_cierre' => ['label' => 'Fecha de cierre', 'tipo' => 'date', 'req' => true],
                'activo'       => ['label' => 'Estado',    'tipo' => 'select',   'req' => true,
                                   'opciones' => ['1' => 'Activa', '0' => 'Inactiva']],
            ],
        ],
        'anuncios' => [
            'titulo'    => 'Publicaciones',
            'singular'  => 'publicación',
            'tabla'     => 'institucion_anuncios',
            'pk_col'    => 'id',
            'pk'        => 'a.id',
            'select'    => 'a.id, a.CI_usu, a.titulo, a.descripcion, a.imagen, a.fecha, a.activo, COALESCE(i.nombre_institucion, "Institución") AS nombre_institucion',
            'from'      => 'institucion_anuncios a LEFT JOIN instituciones i ON i.CI_usu = a.CI_usu',
            'buscar'    => ['a.titulo', 'a.descripcion', 'i.nombre_institucion'],
            'orden'     => 'a.activo DESC, a.fecha DESC',
            'creable'   => true,
            'eliminable' => true,
            'columnas'  => ['titulo' => 'Título', 'nombre_institucion' => 'Institución', 'fecha' => 'Fecha', 'activo' => 'Estado'],
            'campos'    => [
                'titulo'      => ['label' => 'Título',      'tipo' => 'text',     'req' => true,  'max' => 200],
                'descripcion' => ['label' => 'Descripción', 'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'activo'      => ['label' => 'Estado',      'tipo' => 'select',   'req' => true,
                                  'opciones' => ['1' => 'Activa', '0' => 'Inactiva']],
            ],
        ],
        'instituciones' => [
            'titulo'    => 'Instituciones',
            'singular'  => 'institución',
            'tabla'     => 'instituciones',
            'pk_col'    => 'id',
            'pk'        => 'i.id',
            'select'    => 'i.id, i.CI_usu, i.nombre_institucion, i.tipo_institucion, i.nit, i.telefono, i.sitio_web, i.descripcion, i.verificado, i.activo',
            'from'      => 'instituciones i',
            'buscar'    => ['i.nombre_institucion', 'i.nit', 'i.tipo_institucion'],
            'orden'     => 'i.activo DESC, i.verificado ASC, i.nombre_institucion ASC',
            'creable'   => true,
            'eliminable' => true,
            'columnas'  => ['nombre_institucion' => 'Nombre', 'tipo_institucion' => 'Tipo', 'nit' => 'NIT', 'telefono' => 'Teléfono', 'verificado' => 'Verificación', 'activo' => 'Estado'],
            'campos'    => [
                'nombre_institucion' => ['label' => 'Nombre', 'tipo' => 'text', 'req' => true,  'max' => 150],
                'tipo_institucion'   => ['label' => 'Tipo de institución', 'tipo' => 'select', 'req' => true,
                                         'opciones' => [
                                             'universidad_publica' => 'Universidad Pública',
                                             'universidad_privada' => 'Universidad Privada',
                                             'instituto_tecnico'   => 'Instituto Técnico',
                                             'especial'            => 'Escuela / Centro Especial',
                                         ]],
                'nit'                => ['label' => 'NIT',    'tipo' => 'text', 'req' => false, 'max' => 50],
                'telefono'           => ['label' => 'Teléfono', 'tipo' => 'text', 'req' => false, 'max' => 20],
                'sitio_web'          => ['label' => 'Sitio web', 'tipo' => 'text', 'req' => false, 'max' => 150],
                'descripcion'        => ['label' => 'Descripción', 'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'verificado'         => ['label' => 'Verificación', 'tipo' => 'select', 'req' => true,
                                         'opciones' => ['0' => 'Pendiente', '1' => 'Verificada']],
                'activo'             => ['label' => 'Estado', 'tipo' => 'select', 'req' => true,
                                         'opciones' => ['1' => 'Activa', '0' => 'Inactiva']],
            ],
        ],
        'directorio' => [
            'titulo'    => 'Directorio de universidades',
            'singular'  => 'universidad',
            'tabla'     => 'directorio_instituciones',
            'pk_col'    => 'id',
            'pk'        => 'd.id',
            'select'    => 'd.id, d.categoria, d.sigla, d.nombre, d.tipo, d.regimen, d.anio_creacion, d.sedes, d.direccion, d.telefono, d.sitio_web, d.observaciones, d.activo',
            'from'      => 'directorio_instituciones d',
            'buscar'    => ['d.nombre', 'd.sigla', 'd.sedes'],
            'orden'     => "d.activo DESC, d.categoria ASC, (d.tipo = 'Pública') DESC, (d.tipo = 'Privada') DESC, d.nombre ASC",
            'eliminable' => true,
            'columnas'  => ['sigla' => 'Sigla', 'nombre' => 'Nombre', 'tipo' => 'Tipo', 'categoria' => 'Categoría', 'telefono' => 'Teléfono', 'activo' => 'Estado'],
            'campos'    => [
                'categoria'     => ['label' => 'Categoría', 'tipo' => 'select', 'req' => true,
                                    'opciones' => ['universidad' => 'Universidad', 'instituto' => 'Instituto']],
                'sigla'         => ['label' => 'Sigla',            'tipo' => 'text',     'req' => false, 'max' => 30,  'nullable' => true],
                'nombre'        => ['label' => 'Nombre',           'tipo' => 'text',     'req' => true,  'max' => 200],
                'tipo'          => ['label' => 'Tipo (Pública, Privada, Especial…)', 'tipo' => 'text', 'req' => false, 'max' => 30, 'nullable' => true],
                'anio_creacion' => ['label' => 'Año de creación', 'tipo' => 'text',     'req' => false, 'max' => 80,  'nullable' => true],
                'telefono'      => ['label' => 'Teléfono',         'tipo' => 'text',     'req' => false, 'max' => 80,  'nullable' => true],
                'sitio_web'     => ['label' => 'Sitio web',        'tipo' => 'text',     'req' => false, 'max' => 150, 'nullable' => true],
                'regimen'       => ['label' => 'Régimen',          'tipo' => 'textarea', 'req' => false, 'max' => 5000, 'nullable' => true],
                'sedes'         => ['label' => 'Sedes',            'tipo' => 'textarea', 'req' => false, 'max' => 5000, 'nullable' => true],
                'direccion'     => ['label' => 'Dirección',        'tipo' => 'textarea', 'req' => false, 'max' => 5000, 'nullable' => true],
                'observaciones' => ['label' => 'Observaciones',    'tipo' => 'textarea', 'req' => false, 'max' => 5000, 'nullable' => true],
                'activo'        => ['label' => 'Estado',           'tipo' => 'select',   'req' => true,
                                    'opciones' => ['1' => 'Activo', '0' => 'Inactivo']],
            ],
        ],
    ];

    private PDO $pdo;
    private array $admin = [];

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
        $this->verificarAdmin();
    }

    /* ===================== Seguridad ===================== */

    /** Comprueba en la base de datos (no solo en la sesión) que sigue siendo un admin activo. */
    private function verificarAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $ci = $_SESSION['CI_usu'] ?? null;
        if ($ci === null || trim((string) $ci) === '') {
            $this->ir('login');
        }

        try {
            $stmt = $this->pdo->prepare("SELECT CI_usu, TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo, rol, activo FROM nuevo_usu WHERE CI_usu = ?");
            $stmt->execute([$ci]);
            $u = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('[admin] ' . $e->getMessage());
            http_response_code(500);
            exit('El panel administrativo no está disponible en este momento. Contacta al administrador del sistema.');
        }

        if (!$u || $u['rol'] !== 'admin' || (int) ($u['activo'] ?? 1) !== 1) {
            bitacora_registrar_seguro('acceso_denegado', 'ruta', $_GET['route'] ?? '', null, null,
                'Intento de acceso al panel de administración');
            $this->ir('home');
        }

        $this->admin = ['ci' => $u['CI_usu'], 'nombre' => $u['nombre_completo'], 'rol' => 'admin'];
    }

    private function exigirPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }
        if (!csrf_validar()) {
            bitacora_registrar_seguro('csrf_invalido', 'ruta', $_GET['route'] ?? '', null, null, 'Token CSRF inválido o ausente');
            http_response_code(403);
            exit('Solicitud no válida. Vuelve atrás, recarga la página e inténtalo de nuevo.');
        }
    }

    /* ===================== Utilidades ===================== */

    private function ir(string $route, array $query = []): void
    {
        $map = [
            'login'                => '/SISVOX/login',
            'home'                 => '/SISVOX/home',
            'admin_dashboard'      => '/SISVOX/admin/dashboard',
            'admin_estadisticas'   => '/SISVOX/admin/estadisticas',
            'admin_listado'        => '/SISVOX/admin/listado',
            'admin_editar'         => '/SISVOX/admin/editar',
            'admin_guardar'        => '/SISVOX/admin/guardar',
            'admin_eliminar'       => '/SISVOX/admin/eliminar',
            'admin_bitacora'       => '/SISVOX/admin/bitacora',
            'admin_bitacora_csv'   => '/SISVOX/admin/bitacora/csv',
            'admin_moderar'        => '/SISVOX/admin/moderar',
        ];

        $target = $map[$route] ?? (self::BASE . '/' . ltrim($route, '/'));
        if (!empty($query)) {
            $target .= (strpos($target, '?') === false ? '?' : '&') . http_build_query($query);
        }
        header('Location: ' . $target);
        exit;
    }

    private function flash(string $tipo, string $mensaje): void
    {
        $_SESSION['admin_flash'] = ['tipo' => $tipo, 'msg' => $mensaje];
    }

    private function entidad(?string $e): array
    {
        if ($e === null || !isset(self::ENTIDADES[$e])) {
            $this->flash('error', 'Sección no válida.');
            $this->ir('admin_dashboard');
        }
        return self::ENTIDADES[$e];
    }

    private function buscarFila(array $cfg, string $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT {$cfg['select']} FROM {$cfg['from']} WHERE {$cfg['pk']} = ? LIMIT 1");
        $stmt->execute([$id]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ?: null;
    }

    /** @return array{0: array, 1: array} [datos válidos, errores] */
    private function validar(array $cfg, array $entrada): array
    {
        $datos = [];
        $errores = [];

        foreach ($cfg['campos'] as $campo => $def) {
            $valor = $entrada[$campo] ?? '';
            $valor = is_string($valor) ? trim($valor) : '';
            $etq = $def['label'];

            if ($valor === '') {
                if (!empty($def['req'])) {
                    $errores[] = "«{$etq}» es obligatorio.";
                }
                $datos[$campo] = '';
                continue;
            }

            switch ($def['tipo']) {
                case 'email':
                    if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                        $errores[] = "«{$etq}» no es un correo válido.";
                    }
                    break;
                case 'date':
                    $p = explode('-', $valor);
                    if (count($p) !== 3 || !ctype_digit(implode('', $p)) || !checkdate((int) $p[1], (int) $p[2], (int) $p[0])) {
                        $errores[] = "«{$etq}» no es una fecha válida.";
                    }
                    break;
                case 'select':
                    if (!array_key_exists($valor, $def['opciones'])) {
                        $errores[] = "«{$etq}» tiene un valor no permitido.";
                    }
                    break;
            }

            if (isset($def['max']) && mb_strlen($valor) > $def['max']) {
                $errores[] = "«{$etq}» no puede superar {$def['max']} caracteres.";
            }

            $datos[$campo] = $valor;
        }

        return [$datos, $errores];
    }

    /* ===================== Páginas ===================== */

    public function index(): void
    {
        $conteo = function (string $sql): int {
            try {
                return (int) $this->pdo->query($sql)->fetchColumn();
            } catch (PDOException $e) {
                return 0;
            }
        };

        $stats = [
            'usuarios'        => $conteo("SELECT COUNT(*) FROM nuevo_usu WHERE activo = 1"),
            'admins'          => $conteo("SELECT COUNT(*) FROM nuevo_usu WHERE rol = 'admin' AND activo = 1"),
            'instituciones'   => $conteo("SELECT COUNT(*) FROM instituciones WHERE activo = 1"),
            'inst_pendientes' => $conteo("SELECT COUNT(*) FROM instituciones WHERE verificado = 0 AND activo = 1"),
            'becas'           => $conteo("SELECT COUNT(*) FROM becas WHERE activo = 1"),
            'convocatorias'   => $conteo("SELECT COUNT(*) FROM convocatorias WHERE activo = 1"),
            'anuncios'        => $conteo("SELECT COUNT(*) FROM institucion_anuncios WHERE activo = 1"),
            'directorio'      => $conteo("SELECT COUNT(*) FROM directorio_instituciones WHERE activo = 1"),
        ];

        $bitacoraLista = true;
        $ultimos = [];
        $fallidos24h = 0;
        try {
            $fallidos24h = $conteo("SELECT COUNT(*) FROM bitacora WHERE accion = 'login_fallido' AND fecha >= NOW() - INTERVAL 1 DAY");
            $ultimos = $this->pdo->query("SELECT * FROM bitacora ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $bitacoraLista = false;
        }

        $directorioListo = true;
        try {
            $this->pdo->query("SELECT 1 FROM directorio_instituciones LIMIT 1");
        } catch (PDOException $e) {
            $directorioListo = false;
        }

        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/dashboard.php';
    }

    public function listado(): void
    {
        $e = $_GET['e'] ?? null;
        $cfg = $this->entidad($e);

        $q = trim((string) ($_GET['q'] ?? ''));
        $pagina = max(1, (int) ($_GET['p'] ?? 1));

        $where = '';
        $params = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $partes = [];
            foreach ($cfg['buscar'] as $col) {
                $partes[] = "$col LIKE ?";
                $params[] = $like;
            }
            $where = 'WHERE (' . implode(' OR ', $partes) . ')';
        }

        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$cfg['from']} $where");
            $stmt->execute($params);
            $total = (int) $stmt->fetchColumn();
            $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
            $pagina = min($pagina, $paginas);
            $offset = ($pagina - 1) * self::POR_PAGINA;

            $stmt = $this->pdo->prepare(
                "SELECT {$cfg['select']} FROM {$cfg['from']} $where ORDER BY {$cfg['orden']} LIMIT " . self::POR_PAGINA . " OFFSET $offset"
            );
            $stmt->execute($params);
            $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->flash('error', "No se pudo consultar «{$cfg['titulo']}». Asegúrate de haber ejecutado las migraciones SQL correspondientes en phpMyAdmin.");
            $this->ir('admin_dashboard');
        }

        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/listado.php';
    }

    public function editar(): void
    {
        $e = $_GET['e'] ?? null;
        if ($e === 'usuarios') {
            $this->ir('admin_moderar', ['id' => (string) ($_GET['id'] ?? '')]);
        }
        $cfg = $this->entidad($e);

        $fila = $this->buscarFila($cfg, (string) ($_GET['id'] ?? ''));
        if (!$fila) {
            $this->flash('error', 'Registro no encontrado.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $errores = [];
        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/editar.php';
    }

    public function guardar(): void
    {
        $this->exigirPost();

        $e = $_POST['e'] ?? null;
        $cfg = $this->entidad($e);
        $id = (string) ($_POST['id'] ?? '');

        $actual = $this->buscarFila($cfg, $id);
        if (!$actual) {
            $this->flash('error', 'Registro no encontrado.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        [$datos, $errores] = $this->validar($cfg, $_POST);
        $nuevaClave = null;

        if ($e === 'directorio' && !$errores && $datos['telefono'] !== '') {
            if (!preg_match('/^[0-9]{1,15}$/', $datos['telefono'])) {
                $errores[] = '«Teléfono» en el directorio debe contener solo números (sin espacios, guiones ni paréntesis).';
            }
        }

        if ($e === 'usuarios' && !$errores) {
            // No dejar el sistema sin administradores ni bloquearse a uno mismo
            if ($id === (string) $this->admin['ci'] && ($datos['rol'] !== 'admin' || $datos['activo'] !== '1')) {
                $errores[] = 'No puedes quitarte el rol de administrador ni desactivar tu propia cuenta.';
            }

            $dup = $this->pdo->prepare('SELECT COUNT(*) FROM nuevo_usu WHERE correo = ? AND CI_usu <> ?');
            $dup->execute([$datos['correo'], $id]);
            if ((int) $dup->fetchColumn() > 0) {
                $errores[] = 'Ese correo ya pertenece a otra cuenta.';
            }

            $clave = (string) ($_POST['nueva_contrasena'] ?? '');
            if ($clave !== '') {
                if (mb_strlen($clave) < 8) {
                    $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
                } else {
                    $nuevaClave = password_hash($clave, PASSWORD_DEFAULT);
                }
            }
        }

        if ($errores) {
            $fila = array_merge($actual, $datos);
            $admin = $this->admin;
            require __DIR__ . '/../../VIEWS/ADMIN/editar.php';
            return;
        }

        // Solo los campos que realmente cambiaron
        $antes = [];
        $despues = [];
        foreach ($datos as $campo => $valor) {
            if ((string) $actual[$campo] !== (string) $valor) {
                $antes[$campo] = $actual[$campo];
                $despues[$campo] = $valor;
            }
        }
        if (!$antes && $nuevaClave === null) {
            $this->flash('info', 'No hiciste ningún cambio.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        try {
            $this->pdo->beginTransaction();

            $sets = [];
            $vals = [];
            foreach (array_keys($despues) as $campo) {
                $sets[] = "$campo = ?";
                $vals[] = ($datos[$campo] === '' && !empty($cfg['campos'][$campo]['nullable']))
                    ? null
                    : $datos[$campo];
            }
            if ($nuevaClave !== null) {
                $sets[] = 'contrasena = ?';
                $vals[] = $nuevaClave;
            }
            $vals[] = $id;

            $this->pdo->prepare("UPDATE {$cfg['tabla']} SET " . implode(', ', $sets) . " WHERE {$cfg['pk_col']} = ?")
                ->execute($vals);

            // La contraseña nunca se guarda en la bitácora; solo queda constancia del restablecimiento
            $detalle = $nuevaClave !== null ? 'Contraseña restablecida por el administrador' : null;
            bitacora_registrar('editar', $e, $id, $antes, $despues, $detalle, $this->admin);

            $this->pdo->commit();
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('[admin] ' . $ex->getMessage());
            $this->flash('error', 'No se pudo guardar el cambio. No se modificó nada.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $this->flash('ok', 'Cambios guardados y registrados en la bitácora.');
        $this->ir('admin_listado', ['e' => $e]);
    }

    public function crear(): void
    {
        $e = $_GET['e'] ?? null;
        $cfg = $this->entidad($e);
        if (empty($cfg['creable'])) {
            $this->flash('error', 'Esta sección no permite crear registros desde el panel.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $institucionesDisponibles = $this->pdo->query(
            "SELECT CI_usu, nombre_institucion, tipo_institucion FROM instituciones WHERE activo = 1 ORDER BY nombre_institucion ASC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $datos = $_POST ?: [];
        $errores = [];
        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
    }

    private function subirImagenAdmin(array $archivo, string $subcarpeta, string $prefijo): ?string
    {
        if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($archivo['name'] ?? '', PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }
        $dir = __DIR__ . '/../../PUBLIC/IMGS/' . $subcarpeta . '/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $nombre = $prefijo . '_' . time() . '_' . random_int(1000, 9999) . '.' . $ext;
        if (move_uploaded_file($archivo['tmp_name'], $dir . $nombre)) {
            return '/SISVOX/imgs/' . $subcarpeta . '/' . $nombre;
        }
        return null;
    }

    private function generarCiInstitucion(): string
    {
        do {
            $ci = 'INS' . random_int(10000, 99999);
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM nuevo_usu WHERE CI_usu = ?');
            $stmt->execute([$ci]);
        } while ((int) $stmt->fetchColumn() > 0);
        return $ci;
    }

    public function guardarNuevo(): void
    {
        $this->exigirPost();

        $e = $_POST['e'] ?? null;
        $cfg = $this->entidad($e);
        if (empty($cfg['creable'])) {
            http_response_code(403);
            exit('Esta sección no permite crear registros.');
        }

        $institucionesDisponibles = $this->pdo->query(
            "SELECT CI_usu, nombre_institucion, tipo_institucion FROM instituciones WHERE activo = 1 ORDER BY nombre_institucion ASC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $errores = [];
        $datos = [];

        if ($e === 'instituciones') {
            $datos = [
                'nombre_institucion' => trim((string) ($_POST['nombre_institucion'] ?? '')),
                'tipo_institucion'   => trim((string) ($_POST['tipo_institucion'] ?? 'universidad_privada')),
                'nit'                => trim((string) ($_POST['nit'] ?? '')),
                'telefono'           => trim((string) ($_POST['telefono'] ?? '')),
                'sitio_web'          => trim((string) ($_POST['sitio_web'] ?? '')),
                'descripcion'        => trim((string) ($_POST['descripcion'] ?? '')),
                'verificado'         => (string) ($_POST['verificado'] ?? '1'),
            ];

            if ($datos['nombre_institucion'] === '') {
                $errores[] = '«Nombre de la institución» es obligatorio.';
            }
            if (!array_key_exists($datos['tipo_institucion'], $cfg['campos']['tipo_institucion']['opciones'])) {
                $errores[] = '«Tipo de institución» no es válido.';
            }
            if (!in_array($datos['verificado'], ['0', '1'], true)) {
                $datos['verificado'] = '1';
            }

            if ($errores) {
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }

            $fotoPerfil = isset($_FILES['foto_perfil']) ? $this->subirImagenAdmin($_FILES['foto_perfil'], 'instituciones', 'inst_admin') : null;
            $ciInst = $this->generarCiInstitucion();
            $telNum = preg_replace('/\D/', '', $datos['telefono']);
            $telNum = $telNum !== '' ? substr($telNum, 0, 15) : '0';
            $correoInterno = 'inst_' . strtolower($ciInst) . '@sin-cuenta.sisvo.local';
            $claveInterna = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

            try {
                $this->pdo->beginTransaction();

                $this->pdo->prepare(
                    "INSERT INTO nuevo_usu (CI_usu, nombre, telefono, correo, fecha_nacimiento, contrasena, rol, estado_verificacion, email_verificado, activo)
                     VALUES (?, ?, ?, ?, ?, ?, 'institucion', 1, 1, 1)"
                )->execute([$ciInst, $datos['nombre_institucion'], $telNum, $correoInterno, date('Y-m-d'), $claveInterna]);

                $this->pdo->prepare(
                    "INSERT INTO instituciones (CI_usu, nombre_institucion, nit, info_verificacion, telefono, verificado, descripcion, foto_perfil, sitio_web, tipo_institucion, activo)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)"
                )->execute([
                    $ciInst,
                    $datos['nombre_institucion'],
                    $datos['nit'] !== '' ? $datos['nit'] : null,
                    'Creada por administrador (sin cuenta propia)',
                    $datos['telefono'] !== '' ? $datos['telefono'] : null,
                    (int) $datos['verificado'],
                    $datos['descripcion'] !== '' ? $datos['descripcion'] : null,
                    $fotoPerfil,
                    $datos['sitio_web'] !== '' ? $datos['sitio_web'] : null,
                    $datos['tipo_institucion'],
                ]);

                $nuevoId = (string) $this->pdo->lastInsertId();
                bitacora_registrar('crear', 'instituciones', $nuevoId, null, array_merge(['CI_usu' => $ciInst], $datos), 'Institución creada por administrador sin cuenta previa', $this->admin);
                $this->pdo->commit();
            } catch (Throwable $ex) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                error_log('[admin crear institucion] ' . $ex->getMessage());
                $errores[] = 'No se pudo crear la institución. Intenta nuevamente.';
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }

            $this->flash('ok', 'Institución creada correctamente. Ya puedes asignarle becas, convocatorias y publicaciones.');
            $this->ir('admin_listado', ['e' => 'instituciones']);
        }

        // Publicaciones: becas, convocatorias, anuncios
        $ciInst = trim((string) ($_POST['CI_usu'] ?? ''));
        $stmtInst = $this->pdo->prepare('SELECT CI_usu, nombre_institucion FROM instituciones WHERE CI_usu = ? AND activo = 1 LIMIT 1');
        $stmtInst->execute([$ciInst]);
        $instRow = $stmtInst->fetch(PDO::FETCH_ASSOC);
        if (!$instRow) {
            $errores[] = 'Debes seleccionar una institución activa válida.';
        }

        if ($e === 'becas') {
            $datos = [
                'CI_usu'       => $ciInst,
                'titulo'       => trim((string) ($_POST['titulo'] ?? '')),
                'descripcion'  => trim((string) ($_POST['descripcion'] ?? '')),
                'requisitos'   => trim((string) ($_POST['requisitos'] ?? '')),
                'fecha_cierre' => trim((string) ($_POST['fecha_cierre'] ?? '')),
            ];
            if ($datos['titulo'] === '') $errores[] = '«Título» es obligatorio.';
            if ($datos['fecha_cierre'] === '') $errores[] = '«Fecha de cierre» es obligatoria.';

            if ($errores) {
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }

            try {
                $this->pdo->beginTransaction();
                $this->pdo->prepare(
                    "INSERT INTO becas (CI_usu, titulo, descripcion, requisitos, fecha_cierre, activo) VALUES (?, ?, ?, ?, ?, 1)"
                )->execute([$ciInst, $datos['titulo'], $datos['descripcion'], $datos['requisitos'], $datos['fecha_cierre']]);
                $nuevoId = (string) $this->pdo->lastInsertId();
                bitacora_registrar('crear', 'becas', $nuevoId, null, $datos, 'Beca creada por administrador para ' . $instRow['nombre_institucion'], $this->admin);
                $this->pdo->commit();
                require_once __DIR__ . '/../HELPERS/notificador.php';
                $detalleBeca = trim($datos['descripcion'] . ($datos['requisitos'] !== '' ? "\n\nRequisitos: {$datos['requisitos']}" : ''));
                notificarNuevaPublicacion($this->pdo, 'beca', $ciInst, $datos['titulo'], $detalleBeca, $datos['fecha_cierre']);
            } catch (Throwable $ex) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
                error_log('[admin crear beca] ' . $ex->getMessage());
                $errores[] = 'No se pudo guardar la beca.';
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }
            $this->flash('ok', 'Beca creada y publicada correctamente.');
            $this->ir('admin_listado', ['e' => 'becas']);
        }

        if ($e === 'convocatorias') {
            $datos = [
                'CI_usu'       => $ciInst,
                'titulo'       => trim((string) ($_POST['titulo'] ?? '')),
                'categoria'    => trim((string) ($_POST['categoria'] ?? '')),
                'descripcion'  => trim((string) ($_POST['descripcion'] ?? '')),
                'fecha_cierre' => trim((string) ($_POST['fecha_cierre'] ?? '')),
            ];
            if ($datos['titulo'] === '') $errores[] = '«Título» es obligatorio.';
            if ($datos['categoria'] === '') $errores[] = '«Categoría» es obligatoria.';
            if ($datos['fecha_cierre'] === '') $errores[] = '«Fecha de cierre» es obligatoria.';

            if ($errores) {
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }

            try {
                $this->pdo->beginTransaction();
                $this->pdo->prepare(
                    "INSERT INTO convocatorias (CI_usu, titulo, categoria, descripcion, fecha_cierre, activo) VALUES (?, ?, ?, ?, ?, 1)"
                )->execute([$ciInst, $datos['titulo'], $datos['categoria'], $datos['descripcion'], $datos['fecha_cierre']]);
                $nuevoId = (string) $this->pdo->lastInsertId();
                bitacora_registrar('crear', 'convocatorias', $nuevoId, null, $datos, 'Convocatoria creada por administrador para ' . $instRow['nombre_institucion'], $this->admin);
                $this->pdo->commit();
                require_once __DIR__ . '/../HELPERS/notificador.php';
                notificarNuevaPublicacion($this->pdo, 'convocatoria', $ciInst, $datos['titulo'], $datos['descripcion'], $datos['fecha_cierre']);
            } catch (Throwable $ex) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
                error_log('[admin crear convocatoria] ' . $ex->getMessage());
                $errores[] = 'No se pudo guardar la convocatoria.';
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }
            $this->flash('ok', 'Convocatoria creada y publicada correctamente.');
            $this->ir('admin_listado', ['e' => 'convocatorias']);
        }

        if ($e === 'anuncios') {
            $datos = [
                'CI_usu'      => $ciInst,
                'titulo'      => trim((string) ($_POST['titulo'] ?? '')),
                'descripcion' => trim((string) ($_POST['descripcion'] ?? '')),
            ];
            if ($datos['titulo'] === '') $errores[] = '«Título» es obligatorio.';

            if ($errores) {
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }

            $imagenPath = isset($_FILES['imagen']) ? $this->subirImagenAdmin($_FILES['imagen'], 'anuncios', 'anuncio_admin') : null;
            if ($imagenPath) {
                $datos['imagen'] = $imagenPath;
            }

            try {
                $this->pdo->beginTransaction();
                $this->pdo->prepare(
                    "INSERT INTO institucion_anuncios (CI_usu, titulo, descripcion, imagen, activo) VALUES (?, ?, ?, ?, 1)"
                )->execute([$ciInst, $datos['titulo'], $datos['descripcion'], $imagenPath]);
                $nuevoId = (string) $this->pdo->lastInsertId();
                bitacora_registrar('crear', 'anuncios', $nuevoId, null, $datos, 'Publicación creada por administrador para ' . $instRow['nombre_institucion'], $this->admin);
                $this->pdo->commit();
                require_once __DIR__ . '/../HELPERS/notificador.php';
                notificarNuevaPublicacion($this->pdo, 'anuncio', $ciInst, $datos['titulo'], $datos['descripcion']);
            } catch (Throwable $ex) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
                error_log('[admin crear anuncio] ' . $ex->getMessage());
                $errores[] = 'No se pudo guardar la publicación.';
                $admin = $this->admin;
                require __DIR__ . '/../../VIEWS/ADMIN/crear.php';
                return;
            }
            $this->flash('ok', 'Publicación creada correctamente.');
            $this->ir('admin_listado', ['e' => 'anuncios']);
        }
    }

    public function eliminar(): void
    {
        $this->exigirPost();

        $e = $_POST['e'] ?? null;
        $cfg = $this->entidad($e);
        if (empty($cfg['eliminable'])) {
            http_response_code(403);
            exit('Esta sección no permite cambiar el estado de registros.');
        }

        $id = (string) ($_POST['id'] ?? '');
        $actual = $this->buscarFila($cfg, $id);
        if (!$actual) {
            $this->flash('error', 'Registro no encontrado.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $estadoActual = (int) ($actual['activo'] ?? 1);
        $nuevoEstado = $estadoActual === 1 ? 0 : 1;
        $accion = $nuevoEstado === 0 ? 'desactivar' : 'activar';
        $detalle = $nuevoEstado === 0
            ? 'Eliminación lógica (registro marcado como inactivo)'
            : 'Registro reactivado (marcado como activo)';

        try {
            $this->pdo->beginTransaction();
            $this->pdo->prepare("UPDATE {$cfg['tabla']} SET activo = ? WHERE {$cfg['pk_col']} = ?")
                ->execute([$nuevoEstado, $id]);

            if ($e === 'instituciones' && !empty($actual['CI_usu'])) {
                $this->pdo->prepare("UPDATE nuevo_usu SET activo = ? WHERE CI_usu = ? AND rol = 'institucion'")
                    ->execute([$nuevoEstado, $actual['CI_usu']]);
            }

            bitacora_registrar($accion, $e, $id, ['activo' => $estadoActual], ['activo' => $nuevoEstado], $detalle, $this->admin);
            $this->pdo->commit();
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('[admin] ' . $ex->getMessage());
            $this->flash('error', 'No se pudo actualizar el estado. No se modificó nada.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $msg = $nuevoEstado === 0
            ? 'Registro desactivado (eliminación lógica). Puedes reactivarlo cuando lo necesites.'
            : 'Registro reactivado correctamente.';
        $this->flash('ok', $msg);
        $this->ir('admin_listado', ['e' => $e]);
    }

    /* ===================== Bitácora ===================== */

    private function filtrosBitacora(): array
    {
        $f = [
            'desde'   => trim((string) ($_GET['desde'] ?? '')),
            'hasta'   => trim((string) ($_GET['hasta'] ?? '')),
            'q'       => trim((string) ($_GET['q'] ?? '')),
            'accion'  => trim((string) ($_GET['accion'] ?? '')),
            'entidad' => trim((string) ($_GET['entidad'] ?? '')),
        ];

        $where = [];
        $params = [];

        $esFecha = fn(string $s) => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $s);
        if ($esFecha($f['desde'])) {
            $where[] = 'fecha >= ?';
            $params[] = $f['desde'] . ' 00:00:00';
        }
        if ($esFecha($f['hasta'])) {
            $where[] = 'fecha <= ?';
            $params[] = $f['hasta'] . ' 23:59:59';
        }
        if ($f['q'] !== '') {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $where[] = '(nombre_completo LIKE ? OR CI_usu LIKE ? OR detalle LIKE ? OR entidad_id LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        if ($f['accion'] !== '') {
            $where[] = 'accion = ?';
            $params[] = $f['accion'];
        }
        if ($f['entidad'] !== '') {
            $where[] = 'entidad = ?';
            $params[] = $f['entidad'];
        }

        return [$f, $where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public function bitacora(): void
    {
        [$filtros, $where, $params] = $this->filtrosBitacora();
        $pagina = max(1, (int) ($_GET['p'] ?? 1));

        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM bitacora $where");
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();
        $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina = min($pagina, $paginas);
        $offset = ($pagina - 1) * self::POR_PAGINA;

        $stmt = $this->pdo->prepare("SELECT * FROM bitacora $where ORDER BY id DESC LIMIT " . self::POR_PAGINA . " OFFSET $offset");
        $stmt->execute($params);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $acciones = $this->pdo->query('SELECT DISTINCT accion FROM bitacora ORDER BY accion')->fetchAll(PDO::FETCH_COLUMN);
        $entidades = $this->pdo->query("SELECT DISTINCT entidad FROM bitacora WHERE entidad IS NOT NULL ORDER BY entidad")->fetchAll(PDO::FETCH_COLUMN);

        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/bitacora.php';
    }

    public function bitacoraCsv(): void
    {
        [$filtros, $where, $params] = $this->filtrosBitacora();

        $stmt = $this->pdo->prepare("SELECT * FROM bitacora $where ORDER BY id DESC LIMIT 5000");
        $stmt->execute($params);

        // La exportación también queda registrada
        bitacora_registrar_seguro('exportar_bitacora', 'bitacora', null, null, null,
            'Filtros: ' . json_encode(array_filter($filtros), JSON_UNESCAPED_UNICODE), $this->admin);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="bitacora_' . date('Ymd_His') . '.csv"');
        echo "\xEF\xBB\xBF";

        $out = fopen('php://output', 'w');
        fputcsv($out, ['fecha', 'nombre', 'rol', 'accion', 'entidad', 'detalle', 'datos_antes', 'datos_despues', 'ip']);

        // Evita inyección de fórmulas al abrir el CSV en Excel
        $seguro = function ($v) {
            $v = (string) $v;
            return ($v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v;
        };

        while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($out, array_map($seguro, [
                $r['fecha'], $r['nombre_completo'] ?? $r['nombre'] ?? '', $r['rol'], $r['accion'],
                $r['entidad'], $r['detalle'], $r['datos_antes'], $r['datos_despues'], $r['ip'],
            ]));
        }
        fclose($out);
        exit;
    }

    /* ===================== Estadísticas y Reportes ===================== */

    private function chatbotPdo(): ?PDO
    {
        try {
            $this->pdo->query('SELECT 1 FROM chatbot_conocimiento LIMIT 1');
            return $this->pdo;
        } catch (Throwable $e) {
            // Si aún no se migraron a `sisvo`, intentar la BD configurada en el chatbot
        }
        $dbFile = __DIR__ . '/../../PUBLIC/chatbot/api/db.php';
        if (is_file($dbFile)) {
            require_once $dbFile;
            try {
                return sisvov_db();
            } catch (Throwable $e) {
                error_log('[admin-chatbot-db] ' . $e->getMessage());
            }
        }
        return null;
    }

    private function contarSeguro(PDO $db, string $sql): int
    {
        try {
            return (int) $db->query($sql)->fetchColumn();
        } catch (Throwable $e) {
            return 0;
        }
    }

    private function filasSeguro(PDO $db, string $sql): array
    {
        try {
            return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }

    public function estadisticas(): void
    {
        $kpis = [
            'usuarios'          => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM nuevo_usu'),
            'estudiantes'       => $this->contarSeguro($this->pdo, "SELECT COUNT(*) FROM nuevo_usu WHERE rol = 'usuario'"),
            'instituciones'     => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM instituciones'),
            'inst_verificadas'  => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM instituciones WHERE verificado = 1'),
            'directorio'        => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM directorio_instituciones'),
            'carreras'          => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM carreras'),
            'sedes'             => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM sedes'),
            'becas'             => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM becas'),
            'convocatorias'     => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM convocatorias'),
            'anuncios'          => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM institucion_anuncios'),
            'tests'             => $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM test_resultados'),
        ];

        $usuariosPorRol = $this->filasSeguro($this->pdo, "SELECT COALESCE(NULLIF(rol,''), 'sin_rol') AS etiqueta, COUNT(*) AS total FROM nuevo_usu GROUP BY rol ORDER BY total DESC");
        $mbtiTop = $this->filasSeguro($this->pdo, "SELECT mbti_tipo AS etiqueta, COUNT(*) AS total FROM test_resultados GROUP BY mbti_tipo ORDER BY total DESC LIMIT 12");
        $dirPorTipo = $this->filasSeguro($this->pdo, "SELECT COALESCE(NULLIF(tipo,''), categoria, 'Otro') AS etiqueta, COUNT(*) AS total FROM directorio_instituciones GROUP BY etiqueta ORDER BY total DESC");
        $bitacoraDias = $this->filasSeguro($this->pdo, "SELECT DATE(fecha) AS dia, COUNT(*) AS total FROM bitacora WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) GROUP BY DATE(fecha) ORDER BY dia ASC");
        $accionesTop = $this->filasSeguro($this->pdo, "SELECT accion AS etiqueta, COUNT(*) AS total FROM bitacora GROUP BY accion ORDER BY total DESC LIMIT 8");

        $cbPdo = $this->chatbotPdo();
        $cbStats = [
            'disponible' => $cbPdo !== null,
            'faqs' => 0,
            'consultas' => 0,
            'reportes_total' => 0,
            'reportes_pendientes' => 0,
        ];
        $reportesEstado = [];
        $reportesTipo = [];
        $chatbotFuentes = [];
        $ultimosReportes = [];

        if ($cbPdo !== null) {
            $cbStats['faqs'] = $this->contarSeguro($cbPdo, 'SELECT COUNT(*) FROM chatbot_conocimiento WHERE activo = 1');
            $cbStats['consultas'] = $this->contarSeguro($cbPdo, 'SELECT COUNT(*) FROM chatbot_consultas');
            $cbStats['reportes_total'] = $this->contarSeguro($cbPdo, 'SELECT COUNT(*) FROM reportes_mantenimiento');
            $cbStats['reportes_pendientes'] = $this->contarSeguro($cbPdo, "SELECT COUNT(*) FROM reportes_mantenimiento WHERE estado_revision = 'Pendiente'");

            $reportesEstado = $this->filasSeguro($cbPdo, 'SELECT estado_revision AS etiqueta, COUNT(*) AS total FROM reportes_mantenimiento GROUP BY estado_revision');
            $reportesTipo = $this->filasSeguro($cbPdo, 'SELECT tipo_reporte AS etiqueta, COUNT(*) AS total FROM reportes_mantenimiento GROUP BY tipo_reporte');
            $chatbotFuentes = $this->filasSeguro($cbPdo, 'SELECT fuente AS etiqueta, COUNT(*) AS total FROM chatbot_consultas GROUP BY fuente ORDER BY total DESC');
            $ultimosReportes = $this->filasSeguro($cbPdo, 'SELECT * FROM reportes_mantenimiento ORDER BY id_reporte DESC LIMIT 20');
        }

        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/estadisticas.php';
    }

    public function actualizarEstadoReporte(): void
    {
        $this->exigirPost();
        $id = (int) ($_POST['id_reporte'] ?? 0);
        $estado = trim((string) ($_POST['estado_revision'] ?? ''));
        $permitidos = ['Pendiente', 'En Revisión', 'Resuelto'];

        if ($id <= 0 || !in_array($estado, $permitidos, true)) {
            $this->flash('error', 'Datos de reporte no válidos.');
            $this->ir('admin_estadisticas');
        }

        $cbPdo = $this->chatbotPdo();
        if ($cbPdo === null) {
            $this->flash('error', 'No se pudo conectar a la base de datos de reportes.');
            $this->ir('admin_estadisticas');
        }

        try {
            $stmt = $cbPdo->prepare('UPDATE reportes_mantenimiento SET estado_revision = ? WHERE id_reporte = ?');
            $stmt->execute([$estado, $id]);
            bitacora_registrar_seguro('editar', 'reporte_mantenimiento', (string) $id, null, ['estado_revision' => $estado], 'Estado de reporte actualizado', $this->admin);
            $this->flash('ok', "Estado del reporte #{$id} actualizado a «{$estado}».");
        } catch (Throwable $e) {
            error_log('[admin-reporte] ' . $e->getMessage());
            $this->flash('error', 'No se pudo actualizar el estado del reporte.');
        }
        $this->ir('admin_estadisticas');
    }

    /** @return array{titulo: string, columnas: array<string>, filas: array<int, array<int, string>>} */
    private function datosReporte(string $modulo): array
    {
        $titulo = 'Reporte General SISVO';
        $columnas = [];
        $filas = [];

        switch ($modulo) {
            case 'usuarios':
                $titulo = 'Reporte de Usuarios Registrados - SISVO';
                $columnas = ['Nombre completo', 'Correo', 'Teléfono', 'Rol', 'Estado', 'Verificado'];
                $rows = $this->filasSeguro($this->pdo, "SELECT TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo, correo, telefono, rol, activo, email_verificado FROM nuevo_usu ORDER BY nombre ASC, apellido_paterno ASC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['nombre_completo'] ?? ''),
                        (string) ($r['correo'] ?? ''),
                        (string) ($r['telefono'] ?? '—'),
                        (string) ($r['rol'] ?? ''),
                        ((int) ($r['activo'] ?? 1) === 1) ? 'Activa' : 'Inactiva',
                        ((int) ($r['email_verificado'] ?? 0) === 1) ? 'Sí' : 'No',
                    ];
                }
                break;

            case 'instituciones':
                $titulo = 'Reporte de Instituciones - SISVO';
                $columnas = ['Institución', 'NIT', 'Teléfono', 'Sitio Web', 'Verificación'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT nombre_institucion, nit, telefono, sitio_web, verificado FROM instituciones ORDER BY nombre_institucion ASC');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['nombre_institucion'] ?? ''),
                        (string) ($r['nit'] ?? '—'),
                        (string) ($r['telefono'] ?? '—'),
                        (string) ($r['sitio_web'] ?? '—'),
                        ((int) ($r['verificado'] ?? 0) === 1) ? 'Verificada' : 'Pendiente',
                    ];
                }
                break;

            case 'directorio':
                $titulo = 'Directorio Oficial de Universidades e Institutos - SISVO';
                $columnas = ['Sigla', 'Nombre', 'Categoría', 'Tipo', 'Teléfono', 'Sitio Web'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT sigla, nombre, categoria, tipo, telefono, sitio_web FROM directorio_instituciones ORDER BY categoria ASC, nombre ASC');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['sigla'] ?? '—'),
                        (string) ($r['nombre'] ?? ''),
                        (string) ($r['categoria'] ?? ''),
                        (string) ($r['tipo'] ?? '—'),
                        (string) ($r['telefono'] ?? '—'),
                        (string) ($r['sitio_web'] ?? '—'),
                    ];
                }
                break;

            case 'carreras':
                $titulo = 'Reporte de Carreras Ofertadas - SISVO';
                $columnas = ['Carrera', 'Institución', 'Sede', 'Nivel', 'Duración'];
                $rows = $this->filasSeguro($this->pdo, "SELECT c.nombre_carrera, COALESCE(i.nombre_institucion, u.nombre, 'Institución') AS inst, COALESCE(s.nombre_sede, 'Central') AS sede, c.nivel, c.duracion FROM carreras c LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu LEFT JOIN nuevo_usu u ON c.CI_usu = u.CI_usu LEFT JOIN sedes s ON c.id_sede = s.id_sede ORDER BY c.id_carrera DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['nombre_carrera'] ?? ''),
                        (string) ($r['inst'] ?? ''),
                        (string) ($r['sede'] ?? ''),
                        (string) ($r['nivel'] ?? '—'),
                        (string) ($r['duracion'] ?? '—'),
                    ];
                }
                break;

            case 'becas':
                $titulo = 'Reporte de Becas Publicadas - SISVO';
                $columnas = ['Título', 'Institución', 'Fecha Cierre', 'Publicado'];
                $rows = $this->filasSeguro($this->pdo, "SELECT b.titulo, COALESCE(i.nombre_institucion, u.nombre, 'Institución') AS inst, b.fecha_cierre, b.created_at FROM becas b LEFT JOIN instituciones i ON b.CI_usu = i.CI_usu LEFT JOIN nuevo_usu u ON b.CI_usu = u.CI_usu ORDER BY b.created_at DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['titulo'] ?? ''),
                        (string) ($r['inst'] ?? ''),
                        (string) ($r['fecha_cierre'] ?? ''),
                        (string) ($r['created_at'] ?? ''),
                    ];
                }
                break;

            case 'convocatorias':
                $titulo = 'Reporte de Convocatorias Vigentes - SISVO';
                $columnas = ['Título', 'Categoría', 'Institución', 'Fecha Cierre', 'Publicado'];
                $rows = $this->filasSeguro($this->pdo, "SELECT c.titulo, c.categoria, COALESCE(i.nombre_institucion, u.nombre, 'Institución') AS inst, c.fecha_cierre, c.created_at FROM convocatorias c LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu LEFT JOIN nuevo_usu u ON c.CI_usu = u.CI_usu ORDER BY c.created_at DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['titulo'] ?? ''),
                        (string) ($r['categoria'] ?? ''),
                        (string) ($r['inst'] ?? ''),
                        (string) ($r['fecha_cierre'] ?? ''),
                        (string) ($r['created_at'] ?? ''),
                    ];
                }
                break;

            case 'test_resultados':
                $titulo = 'Reporte de Resultados Test Vocacional MBTI - SISVO';
                $columnas = ['Estudiante', 'Tipo MBTI', 'Nombre Perfil', 'Fecha'];
                $rows = $this->filasSeguro($this->pdo, "SELECT COALESCE(NULLIF(TRIM(CONCAT_WS(' ', u.nombre, NULLIF(u.apellido_paterno, ''), NULLIF(u.apellido_materno, ''))), ''), 'Estudiante') AS nombre, t.mbti_tipo, t.mbti_nombre, t.fecha_realizado FROM test_resultados t LEFT JOIN nuevo_usu u ON u.CI_usu = t.CI_usu ORDER BY t.fecha_realizado DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['nombre'] ?? ''),
                        (string) ($r['mbti_tipo'] ?? ''),
                        (string) ($r['mbti_nombre'] ?? ''),
                        (string) ($r['fecha_realizado'] ?? ''),
                    ];
                }
                break;

            case 'reportes_mantenimiento':
                $titulo = 'Reporte de Buzón de Mantenimiento - SISVO';
                $columnas = ['Tipo', 'Correo', 'Usuario', 'Estado', 'Detalle', 'Fecha'];
                $cbPdo = $this->chatbotPdo();
                $rows = $cbPdo ? $this->filasSeguro($cbPdo, 'SELECT tipo_reporte, correo_contacto, nombre_usuario, estado_revision, detalle_mensaje, fecha_envio FROM reportes_mantenimiento ORDER BY id_reporte DESC') : [];
                foreach ($rows as $r) {
                    $nombreRep = trim((string) ($r['nombre_usuario'] ?? ''));
                    $filas[] = [
                        (string) ($r['tipo_reporte'] ?? ''),
                        (string) ($r['correo_contacto'] ?? ''),
                        $nombreRep !== '' ? $nombreRep : 'Visitante',
                        (string) ($r['estado_revision'] ?? 'Pendiente'),
                        (string) ($r['detalle_mensaje'] ?? ''),
                        (string) ($r['fecha_envio'] ?? ''),
                    ];
                }
                break;

            case 'bitacora':
                $titulo = 'Reporte de Bitácora de Auditoría - SISVO';
                $columnas = ['Fecha', 'Usuario', 'Rol', 'Acción', 'Entidad', 'Detalle', 'IP'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT fecha, nombre_completo, rol, accion, entidad, detalle, ip FROM bitacora ORDER BY id DESC LIMIT 1000');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['fecha'] ?? ''),
                        (string) ($r['nombre_completo'] ?? $r['nombre'] ?? '—'),
                        (string) ($r['rol'] ?? '—'),
                        (string) ($r['accion'] ?? ''),
                        (string) ($r['entidad'] ?? '—'),
                        (string) ($r['detalle'] ?? '—'),
                        (string) ($r['ip'] ?? '—'),
                    ];
                }
                break;

            case 'resumen':
            default:
                $titulo = 'Resumen Ejecutivo General - SISVO';
                $columnas = ['Indicador', 'Cantidad', 'Descripción'];
                $cbPdo = $this->chatbotPdo();
                $filas = [
                    ['Usuarios totales', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM nuevo_usu'), 'Cuentas registradas en SISVO'],
                    ['Estudiantes', (string) $this->contarSeguro($this->pdo, "SELECT COUNT(*) FROM nuevo_usu WHERE rol = 'usuario'"), 'Cuentas con rol estudiante'],
                    ['Instituciones registradas', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM instituciones'), 'Universidades e institutos con cuenta'],
                    ['Instituciones verificadas', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM instituciones WHERE verificado = 1'), 'Cuentas institucionales aprobadas'],
                    ['Directorio oficial', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM directorio_instituciones'), 'Instituciones catalogadas'],
                    ['Carreras publicadas', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM carreras'), 'Oferta académica total'],
                    ['Sedes registradas', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM sedes'), 'Campus y sedes académicas'],
                    ['Becas activas/publicadas', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM becas'), 'Programas de becas'],
                    ['Convocatorias', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM convocatorias'), 'Convocatorias y admisiones'],
                    ['Tests MBTI completados', (string) $this->contarSeguro($this->pdo, 'SELECT COUNT(*) FROM test_resultados'), 'Evaluaciones vocacionales registradas'],
                    ['FAQs del Chatbot', (string) ($cbPdo ? $this->contarSeguro($cbPdo, 'SELECT COUNT(*) FROM chatbot_conocimiento WHERE activo = 1') : 0), 'Base de conocimiento activa'],
                    ['Consultas al Chatbot', (string) ($cbPdo ? $this->contarSeguro($cbPdo, 'SELECT COUNT(*) FROM chatbot_consultas') : 0), 'Interacciones atendidas por el asistente'],
                    ['Reportes de mantenimiento', (string) ($cbPdo ? $this->contarSeguro($cbPdo, 'SELECT COUNT(*) FROM reportes_mantenimiento') : 0), 'Tickets recibidos en buzón'],
                ];
                break;
        }

        return ['titulo' => $titulo, 'columnas' => $columnas, 'filas' => $filas];
    }

    public function exportarExcel(): void
    {
        $modulo = preg_replace('/[^a-z_]/', '', strtolower((string) ($_GET['modulo'] ?? 'resumen')));
        if ($modulo === '') {
            $modulo = 'resumen';
        }
        $rep = $this->datosReporte($modulo);

        bitacora_registrar_seguro('exportar_excel', $modulo, null, null, null, 'Reporte Excel: ' . $rep['titulo'], $this->admin);

        $filename = 'reporte_sisvo_' . $modulo . '_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store');

        $seguro = function ($v): string {
            $s = (string) $v;
            if ($s !== '' && strpos("=+-@\t\r", $s[0]) !== false) {
                $s = "'" . $s;
            }
            return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        };

        echo "\xEF\xBB\xBF";
        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body>';
        echo '<table border="1" cellspacing="0" cellpadding="6" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:12px;">';
        echo '<tr><th colspan="' . max(1, count($rep['columnas'])) . '" style="background:#1e3a8a;color:#ffffff;font-size:15px;text-align:left;">' . $seguro($rep['titulo']) . '</th></tr>';
        echo '<tr><td colspan="' . max(1, count($rep['columnas'])) . '" style="background:#eef2ff;color:#1e293b;">Generado por: ' . $seguro($this->admin['nombre']) . ' | Fecha: ' . date('d/m/Y H:i:s') . ' | Total registros: ' . count($rep['filas']) . '</td></tr>';
        echo '<tr>';
        foreach ($rep['columnas'] as $col) {
            echo '<th style="background:#2563eb;color:#ffffff;font-weight:bold;">' . $seguro($col) . '</th>';
        }
        echo '</tr>';
        foreach ($rep['filas'] as $fila) {
            echo '<tr>';
            foreach ($fila as $celda) {
                echo '<td>' . $seguro($celda) . '</td>';
            }
            echo '</tr>';
        }
        echo '</table></body></html>';
        exit;
    }

    public function reporteJson(): void
    {
        $modulo = preg_replace('/[^a-z_]/', '', strtolower((string) ($_GET['modulo'] ?? 'resumen')));
        if ($modulo === '') {
            $modulo = 'resumen';
        }
        $rep = $this->datosReporte($modulo);

        bitacora_registrar_seguro('exportar_pdf', $modulo, null, null, null, 'Reporte PDF: ' . $rep['titulo'], $this->admin);

        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode([
            'titulo' => $rep['titulo'],
            'fecha' => date('d/m/Y H:i'),
            'admin' => $this->admin['nombre'],
            'columnas' => $rep['columnas'],
            'filas' => $rep['filas'],
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    /* ===================== Moderación y Edición Unificada de Cuentas ===================== */

    /**
     * Verifica los datos de corroboración (nombre, correo) contra la BD.
     * Devuelve [nombre_real, correo_real, activo] o null si no existe.
     */
    private function corroborarUsuario(string $ci): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_real, correo, activo
             FROM nuevo_usu WHERE CI_usu = ? LIMIT 1"
        );
        $stmt->execute([$ci]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Ejecuta la suspensión de cuenta directamente (sin procedimiento almacenado).
     */
    private function ejecutarSuspension(string $ci, string $nombreCheck, string $correoCheck, string $motivo, ?string $suspendidoHasta, string $ipAdmin): string
    {
        $usuario = $this->corroborarUsuario($ci);
        if (!$usuario) return 'NO_ENCONTRADO';
        if ((int) $usuario['activo'] === 0) return 'YA_SUSPENDIDO';
        if ($usuario['nombre_real'] !== $nombreCheck || $usuario['correo'] !== $correoCheck) return 'DATOS_INVALIDOS';

        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare(
                'UPDATE nuevo_usu SET activo = 0, motivo_suspension = ?, fecha_suspension = NOW(), suspendido_hasta = ? WHERE CI_usu = ?'
            )->execute([$motivo, $suspendidoHasta, $ci]);

            bitacora_registrar('suspender_cuenta', 'usuarios', $ci, ['activo' => 1], ['activo' => 0, 'motivo_suspension' => $motivo],
                'Motivo: ' . $motivo, $this->admin);

            $this->pdo->commit();
            return 'OK';
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $ex;
        }
    }

    /**
     * Ejecuta la reactivación de cuenta directamente (sin procedimiento almacenado).
     */
    private function ejecutarReactivacion(string $ci, string $nombreCheck, string $correoCheck): string
    {
        $usuario = $this->corroborarUsuario($ci);
        if (!$usuario) return 'NO_ENCONTRADO';
        if ((int) $usuario['activo'] === 1) return 'YA_ACTIVO';
        if ($usuario['nombre_real'] !== $nombreCheck || $usuario['correo'] !== $correoCheck) return 'DATOS_INVALIDOS';

        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare(
                'UPDATE nuevo_usu SET activo = 1, motivo_suspension = NULL, fecha_suspension = NULL, suspendido_hasta = NULL WHERE CI_usu = ?'
            )->execute([$ci]);

            bitacora_registrar('reactivar_cuenta', 'usuarios', $ci, ['activo' => 0], ['activo' => 1],
                'Cuenta reactivada por el administrador', $this->admin);

            $this->pdo->commit();
            return 'OK';
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $ex;
        }
    }

    /**
     * Ejecuta la eliminación de test vocacional directamente (sin procedimiento almacenado).
     */
    private function ejecutarEliminarTest(string $ci, string $nombreCheck, string $correoCheck): string
    {
        $usuario = $this->corroborarUsuario($ci);
        if (!$usuario) return 'NO_ENCONTRADO';
        if ($usuario['nombre_real'] !== $nombreCheck || $usuario['correo'] !== $correoCheck) return 'DATOS_INVALIDOS';

        $countStmt = $this->pdo->prepare('SELECT COUNT(*) FROM test_resultados WHERE CI_usu = ?');
        $countStmt->execute([$ci]);
        if ((int) $countStmt->fetchColumn() === 0) return 'SIN_TEST';

        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare('DELETE FROM test_resultados WHERE CI_usu = ?')->execute([$ci]);

            bitacora_registrar('eliminar_test', 'usuarios', $ci, null, null,
                'Intento de test vocacional eliminado', $this->admin);

            $this->pdo->commit();
            return 'OK';
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $ex;
        }
    }

    public function moderar(): void
    {
        $e  = 'usuarios';
        $id = trim((string) ($_GET['id'] ?? $_POST['id'] ?? ''));

        if ($id === '') {
            $this->flash('error', 'No se especificó el usuario a editar o moderar.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        // ---- POST: procesar acción unificada --------------------------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->exigirPost();

            $accionModerar = trim((string) ($_POST['accion_moderar'] ?? 'editar_datos'));
            $ipAdmin       = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            if ($accionModerar === 'suspender' || $accionModerar === 'reactivar') {
                $idObjetivo  = trim((string) ($_POST['id_confirmar'] ?? ''));
                $nombreCheck = trim((string) ($_POST['nombre_check'] ?? ''));
                $correoCheck = trim((string) ($_POST['correo_check'] ?? ''));
                $motivo      = trim((string) ($_POST['motivo_suspension'] ?? ''));

                if ($idObjetivo === '' || $nombreCheck === '' || $correoCheck === '') {
                    $this->flash('error', 'Debes ingresar el ID (CI), nombre y correo para corroborar los datos del usuario.');
                    $this->ir('admin_moderar', ['id' => $id]);
                }

                if ($accionModerar === 'suspender') {
                    if ($idObjetivo === (string) $this->admin['ci']) {
                        $this->flash('error', 'No puedes suspender tu propia cuenta de administrador.');
                        $this->ir('admin_moderar', ['id' => $id]);
                    }
                    if ($motivo === '') {
                        $this->flash('error', 'Debes indicar el motivo de la suspensión.');
                        $this->ir('admin_moderar', ['id' => $id]);
                    }

                    $duracion = max(0, (int) ($_POST['suspend_duracion'] ?? 0));
                    $unidad   = in_array($_POST['suspend_unidad'] ?? '', ['minutes', 'hours', 'days', 'weeks'], true)
                        ? $_POST['suspend_unidad']
                        : 'hours';

                    $suspendHasta  = null;
                    $hastaTexto    = '';
                    $duracionTexto = 'Indefinida (hasta revisión del administrador)';
                    if ($duracion > 0) {
                        $tz  = new DateTimeZone('America/La_Paz');
                        $fin = new DateTime('now', $tz);
                        $mapEn = ['minutes' => 'minute', 'hours' => 'hour', 'days' => 'day', 'weeks' => 'week'];
                        $mapEs = ['minutes' => 'minuto(s)', 'hours' => 'hora(s)', 'days' => 'día(s)', 'weeks' => 'semana(s)'];
                        $fin->modify("+{$duracion} {$mapEn[$unidad]}");
                        $suspendHasta  = $fin->format('Y-m-d H:i:s');
                        $hastaTexto    = $fin->format('d/m/Y H:i');
                        $duracionTexto = "{$duracion} {$mapEs[$unidad]}";
                    }

                    try {
                        $res = $this->ejecutarSuspension($idObjetivo, $nombreCheck, $correoCheck, $motivo, $suspendHasta, $ipAdmin);
                    } catch (Throwable $ex) {
                        error_log('[admin-suspender] ' . $ex->getMessage());
                        $this->flash('error', 'Error al suspender la cuenta: ' . $ex->getMessage());
                        $this->ir('admin_moderar', ['id' => $id]);
                    }

                    $correoEnviado = false;
                    if ($res === 'OK') {
                        try {
                            $stU = $this->pdo->prepare("SELECT TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo, correo FROM nuevo_usu WHERE CI_usu = ? LIMIT 1");
                            $stU->execute([$idObjetivo]);
                            $uObj = $stU->fetch(PDO::FETCH_ASSOC);
                            if ($uObj && !empty($uObj['correo'])) {
                                $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                                $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
                                $urlApelacion = $scheme . '://' . $host . '/SISVOX/login';
                                $html = renderizarCorreo('suspension', [
                                    'nombre'        => $uObj['nombre_completo'],
                                    'motivo'        => $motivo,
                                    'duracionTexto' => $duracionTexto,
                                    'hastaTexto'    => $hastaTexto,
                                    'urlApelacion'  => $urlApelacion,
                                ]);
                                $correoEnviado = enviarCorreo(
                                    $uObj['correo'],
                                    $uObj['nombre_completo'],
                                    'Aviso importante: Tu cuenta de SISVO ha sido inhabilitada',
                                    $html
                                );
                            }
                        } catch (Throwable $mailEx) {
                            error_log('[admin-suspender-mail] ' . $mailEx->getMessage());
                        }
                    }

                    $msgOk = "Cuenta del usuario «{$idObjetivo}» suspendida" . ($hastaTexto !== '' ? " hasta {$hastaTexto}" : ' (indefinida)') . '.';
                    $msgOk .= $correoEnviado ? ' Se envió la notificación por correo al usuario.' : ' (No se pudo enviar el correo de notificación).';

                    $mensajes = [
                        'OK'              => ['ok', $msgOk],
                        'NO_ENCONTRADO'   => ['error', "No existe ningún usuario con el ID «{$idObjetivo}»."],
                        'YA_SUSPENDIDO'   => ['info', "La cuenta «{$idObjetivo}» ya se encontraba suspendida."],
                        'DATOS_INVALIDOS' => ['error', 'Los datos de corroboración (nombre o correo) no coinciden con el ID ingresado. No se aplicó la suspensión.'],
                    ];
                    [$tipo, $msg] = $mensajes[$res] ?? ['error', "Resultado inesperado: {$res}"];
                    $this->flash($tipo, $msg);
                    $this->ir('admin_moderar', ['id' => $idObjetivo !== '' ? $idObjetivo : $id]);
                }

                // Reactivar cuenta
                try {
                    $res = $this->ejecutarReactivacion($idObjetivo, $nombreCheck, $correoCheck);
                } catch (Throwable $ex) {
                    error_log('[admin-reactivar] ' . $ex->getMessage());
                    $this->flash('error', 'Error al reactivar la cuenta: ' . $ex->getMessage());
                    $this->ir('admin_moderar', ['id' => $id]);
                }

                $mensajes = [
                    'OK'              => ['ok', "Cuenta del usuario «{$idObjetivo}» reactivada correctamente."],
                    'NO_ENCONTRADO'   => ['error', "No existe ningún usuario con el ID «{$idObjetivo}»."],
                    'YA_ACTIVO'       => ['info', "La cuenta «{$idObjetivo}» ya se encontraba activa."],
                    'DATOS_INVALIDOS' => ['error', 'Los datos de corroboración (nombre o correo) no coinciden con el ID ingresado.'],
                ];
                [$tipo, $msg] = $mensajes[$res] ?? ['error', "Resultado inesperado: {$res}"];
                $this->flash($tipo, $msg);
                $this->ir('admin_moderar', ['id' => $idObjetivo !== '' ? $idObjetivo : $id]);
            }

            if ($accionModerar === 'eliminar_test') {
                $idObjetivo  = trim((string) ($_POST['id_confirmar'] ?? $id));
                $nombreCheck = trim((string) ($_POST['nombre_check'] ?? ''));
                $correoCheck = trim((string) ($_POST['correo_check'] ?? ''));

                if ($idObjetivo === '' || $nombreCheck === '' || $correoCheck === '') {
                    $this->flash('error', 'Faltan datos de corroboración (ID, nombre o correo) para eliminar el intento de test.');
                    $this->ir('admin_moderar', ['id' => $id]);
                }

                try {
                    $res = $this->ejecutarEliminarTest($idObjetivo, $nombreCheck, $correoCheck);
                } catch (Throwable $ex) {
                    error_log('[admin-eliminar-test] ' . $ex->getMessage());
                    $this->flash('error', 'Error al eliminar el intento de test: ' . $ex->getMessage());
                    $this->ir('admin_moderar', ['id' => $id]);
                }

                $mensajes = [
                    'OK'              => ['ok', "Intento de test del usuario «{$idObjetivo}» eliminado. El usuario ya puede volver a realizar el test vocacional."],
                    'NO_ENCONTRADO'   => ['error', "No existe ningún usuario con el ID «{$idObjetivo}»."],
                    'SIN_TEST'        => ['info', "El usuario «{$idObjetivo}» no tiene ningún intento de test registrado."],
                    'DATOS_INVALIDOS' => ['error', 'Los datos de corroboración (nombre o correo) no coinciden con el ID ingresado.'],
                ];
                [$tipo, $msg] = $mensajes[$res] ?? ['error', "Resultado inesperado: {$res}"];
                $this->flash($tipo, $msg);
                $this->ir('admin_moderar', ['id' => $id]);
            }

            // ---- editar_datos: actualización de perfil y credenciales ------
            $cfg = $this->entidad($e);
            $actual = $this->buscarFila($cfg, $id);
            if (!$actual) {
                $this->flash('error', 'Usuario no encontrado.');
                $this->ir('admin_listado', ['e' => $e]);
            }

            $entrada = $_POST;
            $entrada['activo'] = (string) ($actual['activo'] ?? '1'); // El estado activo se gestiona desde Suspensión/Reactivación
            [$datos, $errores] = $this->validar($cfg, $entrada);
            $nuevaClave = null;

            if (!$errores) {
                if (!preg_match('/^[0-9]{8}$/', $datos['telefono'])) {
                    $errores[] = 'El celular debe contener solo números y tener exactamente 8 dígitos.';
                }

                if ($datos['rol'] === 'usuario' && $datos['fecha_nacimiento'] !== (string) ($actual['fecha_nacimiento'] ?? '')) {
                    $dtNac = DateTime::createFromFormat('Y-m-d', $datos['fecha_nacimiento']);
                    if (!$dtNac || $dtNac > new DateTime('-17 years')) {
                        $errores[] = 'La fecha de nacimiento debe corresponder a una persona de 17 años o más.';
                    }
                }

                if ($id === (string) $this->admin['ci'] && $datos['rol'] !== 'admin') {
                    $errores[] = 'No puedes quitarte el rol de administrador.';
                }

                $dup = $this->pdo->prepare('SELECT COUNT(*) FROM nuevo_usu WHERE correo = ? AND CI_usu <> ?');
                $dup->execute([$datos['correo'], $id]);
                if ((int) $dup->fetchColumn() > 0) {
                    $errores[] = 'Ese correo ya pertenece a otra cuenta.';
                }

                $clave = (string) ($_POST['nueva_contrasena'] ?? '');
                if ($clave !== '') {
                    if (mb_strlen($clave) < 8) {
                        $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
                    } else {
                        $nuevaClave = password_hash($clave, PASSWORD_DEFAULT);
                    }
                }
            }

            if ($errores) {
                $this->flash('error', implode(' ', $errores));
                $this->ir('admin_moderar', ['id' => $id]);
            }

            $antes = [];
            $despues = [];
            foreach ($datos as $campo => $valor) {
                if ((string) ($actual[$campo] ?? '') !== (string) $valor) {
                    $antes[$campo] = $actual[$campo];
                    $despues[$campo] = $valor;
                }
            }

            if (!$antes && $nuevaClave === null) {
                $this->flash('info', 'No hiciste ningún cambio en los datos del usuario.');
                $this->ir('admin_moderar', ['id' => $id]);
            }

            try {
                $this->pdo->beginTransaction();

                $sets = [];
                $vals = [];
                foreach (array_keys($despues) as $campo) {
                    $sets[] = "$campo = ?";
                    $vals[] = ($datos[$campo] === '' && !empty($cfg['campos'][$campo]['nullable']))
                        ? null
                        : $datos[$campo];
                }
                if ($nuevaClave !== null) {
                    $sets[] = 'contrasena = ?';
                    $vals[] = $nuevaClave;
                }
                $vals[] = $id;

                $this->pdo->prepare('UPDATE nuevo_usu SET ' . implode(', ', $sets) . ' WHERE CI_usu = ?')
                    ->execute($vals);

                $detalle = $nuevaClave !== null ? 'Contraseña restablecida por el administrador' : null;
                bitacora_registrar('editar', 'usuarios', $id, $antes, $despues, $detalle, $this->admin);

                $this->pdo->commit();
            } catch (Throwable $ex) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                error_log('[admin-moderar-editar] ' . $ex->getMessage());
                $this->flash('error', 'No se pudo guardar el cambio.');
                $this->ir('admin_moderar', ['id' => $id]);
            }

            $this->flash('ok', 'Datos del usuario actualizados y registrados en la bitácora.');
            $this->ir('admin_moderar', ['id' => $id]);
        }

        // ---- GET: mostrar formulario unificado ------------------------------
        $stmt = $this->pdo->prepare("SELECT *, TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre_completo FROM nuevo_usu WHERE CI_usu = ? LIMIT 1");
        $stmt->execute([$id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            $this->flash('error', 'Usuario no encontrado.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $testUsuario = null;
        try {
            $st = $this->pdo->prepare('SELECT id, mbti_tipo, mbti_nombre, fecha_realizado FROM test_resultados WHERE CI_usu = ? LIMIT 1');
            $st->execute([$id]);
            $testUsuario = $st->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Throwable $ex) {
            $testUsuario = null;
        }

        $apelaciones = [];
        try {
            $sa = $this->pdo->prepare('SELECT * FROM suspension_apelaciones WHERE usuario_ci = ? ORDER BY creado_en DESC LIMIT 10');
            $sa->execute([$id]);
            $apelaciones = $sa->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $ex) {
            $apelaciones = [];
        }

        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/moderar.php';
    }

    public function resolverApelacion(): void
    {
        $this->exigirPost();

        $apelacionId = (int) ($_POST['apelacion_id'] ?? 0);
        $estado      = $_POST['estado'] ?? '';
        $respuesta   = trim($_POST['respuesta_admin'] ?? '');

        if ($apelacionId <= 0 || !in_array($estado, ['resuelta', 'rechazada'], true)) {
            $this->flash('error', 'Datos de apelación no válidos.');
            $this->ir('admin_listado', ['e' => 'usuarios']);
        }

        try {
            // Obtener CI del usuario para redirigir de vuelta
            $stmt = $this->pdo->prepare('SELECT usuario_ci FROM suspension_apelaciones WHERE id = ?');
            $stmt->execute([$apelacionId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $ci  = $row ? $row['usuario_ci'] : '';

            $this->pdo->prepare(
                'UPDATE suspension_apelaciones SET estado = ?, respuesta_admin = ?, revisado_en = NOW() WHERE id = ?'
            )->execute([$estado, $respuesta ?: null, $apelacionId]);

            // Si se resuelve a favor → levantar suspensión
            if ($estado === 'resuelta' && $ci) {
                $this->pdo->prepare('UPDATE nuevo_usu SET suspendido_hasta = NULL, motivo_suspension = NULL, fecha_suspension = NULL, activo = 1 WHERE CI_usu = ?')
                           ->execute([$ci]);
                $this->flash('ok', 'Apelación resuelta: suspensión levantada y cuenta reactivada.');
            } else {
                $this->flash('ok', 'Apelación marcada como rechazada.');
            }

            bitacora_registrar('resolver_apelacion', 'usuarios', $ci, [], ['estado' => $estado], "Apelación #{$apelacionId}", $this->admin);
        } catch (Throwable $ex) {
            error_log('[admin-apelacion] ' . $ex->getMessage());
            $this->flash('error', 'No se pudo actualizar la apelación.');
        }

        $ci = $ci ?? '';
        header('Location: /SISVOX/admin/moderar?id=' . urlencode($ci));
        exit;
    }

    public function verificaciones(): void
    {
        $usuariosDocs = $this->pdo->query(
            "SELECT CI_usu, nombre, apellido_paterno, apellido_materno, correo, doc_rostro_ci, doc_ci_anverso_reverso, estado_documentos
               FROM nuevo_usu
              WHERE rol = 'usuario'
                AND (doc_rostro_ci IS NOT NULL OR doc_ci_anverso_reverso IS NOT NULL OR estado_documentos = 'pendiente')
              ORDER BY FIELD(estado_documentos, 'pendiente', 'rechazado', 'aprobado'), CI_usu DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $institucionesDocs = $this->pdo->query(
            "SELECT u.CI_usu, u.nombre, u.correo, u.estado_documentos,
                    i.nombre_institucion, i.doc_seprec, i.doc_nit, i.doc_licencia_funcionamiento, i.doc_testimonio_constitucion
               FROM nuevo_usu u
               JOIN instituciones i ON i.CI_usu = u.CI_usu
              WHERE u.rol = 'institucion'
                AND (i.doc_seprec IS NOT NULL OR i.doc_nit IS NOT NULL OR i.doc_licencia_funcionamiento IS NOT NULL OR i.doc_testimonio_constitucion IS NOT NULL OR u.estado_documentos = 'pendiente')
              ORDER BY FIELD(u.estado_documentos, 'pendiente', 'rechazado', 'aprobado'), u.CI_usu DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $admin = $this->admin;
        require __DIR__ . '/../../VIEWS/ADMIN/verificaciones.php';
    }

    public function resolverVerificacion(): void
    {
        $this->exigirPost();

        $ci     = trim($_POST['ci'] ?? '');
        $accion = $_POST['accion'] ?? '';
        $motivo = trim($_POST['motivo'] ?? '');

        if ($ci === '' || !in_array($accion, ['aprobar', 'rechazar'], true)) {
            $this->flash('error', 'Solicitud de verificación no válida.');
            header('Location: /SISVOX/admin/verificaciones');
            exit;
        }

        $nuevoEstado = ($accion === 'aprobar') ? 'aprobado' : 'rechazado';

        $stmt = $this->pdo->prepare("SELECT CI_usu, nombre, apellido_paterno, apellido_materno, correo, rol FROM nuevo_usu WHERE CI_usu = ? LIMIT 1");
        $stmt->execute([$ci]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            $this->flash('error', 'No se encontró la cuenta solicitada.');
            header('Location: /SISVOX/admin/verificaciones');
            exit;
        }

        $this->pdo->prepare("UPDATE nuevo_usu SET estado_documentos = ? WHERE CI_usu = ?")
                  ->execute([$nuevoEstado, $ci]);

        if (($usuario['rol'] ?? '') === 'institucion') {
            $this->pdo->prepare("UPDATE instituciones SET verificado = ? WHERE CI_usu = ?")
                      ->execute([$accion === 'aprobar' ? 1 : 0, $ci]);
        }

        bitacora_registrar(
            $accion === 'aprobar' ? 'aprobar_documentos' : 'rechazar_documentos',
            'usuarios',
            $ci,
            [],
            ['estado_documentos' => $nuevoEstado],
            $motivo !== '' ? $motivo : null,
            $this->admin
        );

        require_once __DIR__ . '/../HELPERS/mailer.php';
        $cfg            = configCorreo();
        $nombreCompleto = trim(implode(' ', array_filter([$usuario['nombre'] ?? '', $usuario['apellido_paterno'] ?? '', $usuario['apellido_materno'] ?? ''])));
        $urlLogin       = rtrim($cfg['base_url'], '/') . (($usuario['rol'] ?? '') === 'institucion' ? '/login_institucion' : '/login');

        $cuerpo = renderizarCorreo('documentos_resultado', [
            'nombre'   => $nombreCompleto !== '' ? $nombreCompleto : $ci,
            'aprobado' => ($accion === 'aprobar'),
            'urlLogin' => $urlLogin,
            'motivo'   => $motivo,
        ]);

        $asunto = ($accion === 'aprobar')
            ? '¡Tu cuenta en SISVO ha sido aprobada!'
            : 'Documentos de verificación no aprobados - SISVO';

        $enviado = false;
        if (!empty($usuario['correo'])) {
            $enviado = enviarCorreo($usuario['correo'], $nombreCompleto !== '' ? $nombreCompleto : $ci, $asunto, $cuerpo);
        }

        if ($accion === 'aprobar') {
            $this->flash('ok', $enviado
                ? 'Cuenta aprobada correctamente y usuario notificado por Gmail.'
                : 'Cuenta aprobada correctamente (no se pudo enviar la notificación por correo).');
        } else {
            $this->flash('ok', $enviado
                ? 'Documentos rechazados y usuario notificado por Gmail.'
                : 'Documentos rechazados (no se pudo enviar la notificación por correo).');
        }

        header('Location: /SISVOX/admin/verificaciones');
        exit;
    }
}
