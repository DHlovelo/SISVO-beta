<?php

require_once __DIR__ . '/../HELPERS/auth.php';
require_once __DIR__ . '/../HELPERS/bitacora.php';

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
            'select'    => 'CI_usu, nombre_c_usu, telefono, correo, fecha_nacimiento, rol, activo, email_verificado',
            'from'      => 'nuevo_usu',
            'buscar'    => ['CI_usu', 'nombre_c_usu', 'correo'],
            'orden'     => 'nombre_c_usu ASC',
            'eliminable' => false,
            'columnas'  => ['CI_usu' => 'CI', 'nombre_c_usu' => 'Nombre', 'correo' => 'Correo', 'rol' => 'Rol', 'activo' => 'Estado'],
            'campos'    => [
                'nombre_c_usu'     => ['label' => 'Nombre completo', 'tipo' => 'text',   'req' => true,  'max' => 200],
                'telefono'         => ['label' => 'Teléfono',        'tipo' => 'text',   'req' => false, 'max' => 20],
                'correo'           => ['label' => 'Correo',          'tipo' => 'email',  'req' => true,  'max' => 100],
                'fecha_nacimiento' => ['label' => 'Fecha de nacimiento', 'tipo' => 'date', 'req' => true],
                'rol'              => ['label' => 'Rol',             'tipo' => 'select', 'req' => true,
                                       'opciones' => ['usuario' => 'Estudiante', 'institucion' => 'Institución', 'admin' => 'Administrador']],
                'activo'           => ['label' => 'Cuenta',          'tipo' => 'select', 'req' => true,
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
            'select'    => 'b.id, b.CI_usu, b.titulo, b.descripcion, b.requisitos, b.fecha_cierre, b.created_at, i.nombre_institucion',
            'from'      => 'becas b LEFT JOIN instituciones i ON i.CI_usu = b.CI_usu',
            'buscar'    => ['b.titulo', 'i.nombre_institucion'],
            'orden'     => 'b.created_at DESC',
            'eliminable' => true,
            'columnas'  => ['id' => '#', 'titulo' => 'Título', 'nombre_institucion' => 'Institución', 'fecha_cierre' => 'Cierre'],
            'campos'    => [
                'titulo'       => ['label' => 'Título',       'tipo' => 'text',     'req' => true,  'max' => 200],
                'descripcion'  => ['label' => 'Descripción',  'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'requisitos'   => ['label' => 'Requisitos',   'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'fecha_cierre' => ['label' => 'Fecha de cierre', 'tipo' => 'date',  'req' => true],
            ],
        ],
        'convocatorias' => [
            'titulo'    => 'Convocatorias',
            'singular'  => 'convocatoria',
            'tabla'     => 'convocatorias',
            'pk_col'    => 'id',
            'pk'        => 'c.id',
            'select'    => 'c.id, c.CI_usu, c.titulo, c.categoria, c.descripcion, c.fecha_cierre, c.created_at, i.nombre_institucion',
            'from'      => 'convocatorias c LEFT JOIN instituciones i ON i.CI_usu = c.CI_usu',
            'buscar'    => ['c.titulo', 'c.categoria', 'i.nombre_institucion'],
            'orden'     => 'c.created_at DESC',
            'eliminable' => true,
            'columnas'  => ['id' => '#', 'titulo' => 'Título', 'categoria' => 'Categoría', 'nombre_institucion' => 'Institución', 'fecha_cierre' => 'Cierre'],
            'campos'    => [
                'titulo'       => ['label' => 'Título',    'tipo' => 'text',     'req' => true,  'max' => 200],
                'categoria'    => ['label' => 'Categoría', 'tipo' => 'text',     'req' => true,  'max' => 100],
                'descripcion'  => ['label' => 'Descripción', 'tipo' => 'textarea', 'req' => false, 'max' => 5000],
                'fecha_cierre' => ['label' => 'Fecha de cierre', 'tipo' => 'date', 'req' => true],
            ],
        ],
        'instituciones' => [
            'titulo'    => 'Instituciones',
            'singular'  => 'institución',
            'tabla'     => 'instituciones',
            'pk_col'    => 'id',
            'pk'        => 'i.id',
            'select'    => 'i.id, i.CI_usu, i.nombre_institucion, i.nit, i.telefono, i.verificado',
            'from'      => 'instituciones i',
            'buscar'    => ['i.nombre_institucion', 'i.nit'],
            'orden'     => 'i.verificado ASC, i.nombre_institucion ASC',
            'eliminable' => false,
            'columnas'  => ['id' => '#', 'nombre_institucion' => 'Nombre', 'nit' => 'NIT', 'telefono' => 'Teléfono', 'verificado' => 'Verificación'],
            'campos'    => [
                'nombre_institucion' => ['label' => 'Nombre', 'tipo' => 'text', 'req' => true,  'max' => 150],
                'nit'                => ['label' => 'NIT',    'tipo' => 'text', 'req' => false, 'max' => 50],
                'telefono'           => ['label' => 'Teléfono', 'tipo' => 'text', 'req' => false, 'max' => 20],
                'verificado'         => ['label' => 'Verificación', 'tipo' => 'select', 'req' => true,
                                         'opciones' => ['0' => 'Pendiente', '1' => 'Verificada']],
            ],
        ],
        'directorio' => [
            'titulo'    => 'Directorio de universidades',
            'singular'  => 'universidad',
            'tabla'     => 'directorio_instituciones',
            'pk_col'    => 'id',
            'pk'        => 'd.id',
            'select'    => 'd.id, d.categoria, d.sigla, d.nombre, d.tipo, d.regimen, d.anio_creacion, d.sedes, d.direccion, d.telefono, d.sitio_web, d.observaciones',
            'from'      => 'directorio_instituciones d',
            'buscar'    => ['d.nombre', 'd.sigla', 'd.sedes'],
            'orden'     => "d.categoria ASC, (d.tipo = 'Pública') DESC, (d.tipo = 'Privada') DESC, d.nombre ASC",
            // No se elimina desde aquí: borrar una universidad borraría en cascada todas sus carreras (institucion_carrera)
            'eliminable' => false,
            'columnas'  => ['id' => '#', 'sigla' => 'Sigla', 'nombre' => 'Nombre', 'tipo' => 'Tipo', 'categoria' => 'Categoría', 'telefono' => 'Teléfono'],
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
            $stmt = $this->pdo->prepare('SELECT CI_usu, nombre_c_usu, rol, activo FROM nuevo_usu WHERE CI_usu = ?');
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

        $this->admin = ['ci' => $u['CI_usu'], 'nombre' => $u['nombre_c_usu'], 'rol' => 'admin'];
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
            'login'              => '/SISVOX/login',
            'home'               => '/SISVOX/home',
            'admin_dashboard'    => '/SISVOX/admin/dashboard',
            'admin_estadisticas' => '/SISVOX/admin/estadisticas',
            'admin_listado'      => '/SISVOX/admin/listado',
            'admin_editar'       => '/SISVOX/admin/editar',
            'admin_guardar'      => '/SISVOX/admin/guardar',
            'admin_eliminar'     => '/SISVOX/admin/eliminar',
            'admin_bitacora'     => '/SISVOX/admin/bitacora',
            'admin_bitacora_csv' => '/SISVOX/admin/bitacora/csv',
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
            'usuarios'        => $conteo("SELECT COUNT(*) FROM nuevo_usu"),
            'admins'          => $conteo("SELECT COUNT(*) FROM nuevo_usu WHERE rol = 'admin' AND activo = 1"),
            'inst_pendientes' => $conteo("SELECT COUNT(*) FROM instituciones WHERE verificado = 0"),
            'becas'           => $conteo("SELECT COUNT(*) FROM becas"),
            'convocatorias'   => $conteo("SELECT COUNT(*) FROM convocatorias"),
            'directorio'      => $conteo("SELECT COUNT(*) FROM directorio_instituciones"),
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

    public function eliminar(): void
    {
        $this->exigirPost();

        $e = $_POST['e'] ?? null;
        $cfg = $this->entidad($e);
        if (empty($cfg['eliminable'])) {
            http_response_code(403);
            exit('Esta sección no permite eliminar registros.');
        }

        $id = (string) ($_POST['id'] ?? '');
        $actual = $this->buscarFila($cfg, $id);
        if (!$actual) {
            $this->flash('error', 'Registro no encontrado.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        try {
            $this->pdo->beginTransaction();
            $this->pdo->prepare("DELETE FROM {$cfg['tabla']} WHERE {$cfg['pk_col']} = ?")->execute([$id]);
            bitacora_registrar('eliminar', $e, $id, $actual, null, 'Registro eliminado', $this->admin);
            $this->pdo->commit();
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('[admin] ' . $ex->getMessage());
            $this->flash('error', 'No se pudo eliminar. No se modificó nada.');
            $this->ir('admin_listado', ['e' => $e]);
        }

        $this->flash('ok', 'Registro eliminado (queda copia de sus datos en la bitácora).');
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
            $where[] = '(nombre LIKE ? OR CI_usu LIKE ? OR detalle LIKE ? OR entidad_id LIKE ?)';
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
        fputcsv($out, ['id', 'fecha', 'CI', 'nombre', 'rol', 'accion', 'entidad', 'entidad_id', 'detalle', 'datos_antes', 'datos_despues', 'ip']);

        // Evita inyección de fórmulas al abrir el CSV en Excel
        $seguro = function ($v) {
            $v = (string) $v;
            return ($v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v;
        };

        while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($out, array_map($seguro, [
                $r['id'], $r['fecha'], $r['CI_usu'], $r['nombre'], $r['rol'], $r['accion'],
                $r['entidad'], $r['entidad_id'], $r['detalle'], $r['datos_antes'], $r['datos_despues'], $r['ip'],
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
                $columnas = ['CI', 'Nombre completo', 'Correo', 'Teléfono', 'Rol', 'Estado', 'Verificado'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT CI_usu, nombre_c_usu, correo, telefono, rol, activo, email_verificado FROM nuevo_usu ORDER BY nombre_c_usu ASC');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['CI_usu'] ?? ''),
                        (string) ($r['nombre_c_usu'] ?? ''),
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
                $columnas = ['ID', 'CI Usuario', 'Institución', 'NIT', 'Teléfono', 'Verificación'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT id, CI_usu, nombre_institucion, nit, telefono, verificado FROM instituciones ORDER BY nombre_institucion ASC');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id'] ?? ''),
                        (string) ($r['CI_usu'] ?? ''),
                        (string) ($r['nombre_institucion'] ?? ''),
                        (string) ($r['nit'] ?? '—'),
                        (string) ($r['telefono'] ?? '—'),
                        ((int) ($r['verificado'] ?? 0) === 1) ? 'Verificada' : 'Pendiente',
                    ];
                }
                break;

            case 'directorio':
                $titulo = 'Directorio Oficial de Universidades e Institutos - SISVO';
                $columnas = ['ID', 'Sigla', 'Nombre', 'Categoría', 'Tipo', 'Teléfono', 'Sitio Web'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT id, sigla, nombre, categoria, tipo, telefono, sitio_web FROM directorio_instituciones ORDER BY categoria ASC, nombre ASC');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id'] ?? ''),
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
                $columnas = ['ID', 'Carrera', 'Institución', 'Sede', 'Nivel', 'Duración'];
                $rows = $this->filasSeguro($this->pdo, "SELECT c.id_carrera, c.nombre_carrera, COALESCE(i.nombre_institucion, c.CI_usu) AS inst, COALESCE(s.nombre_sede, 'Central') AS sede, c.nivel, c.duracion FROM carreras c LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu LEFT JOIN sedes s ON c.id_sede = s.id_sede ORDER BY c.id_carrera DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id_carrera'] ?? ''),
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
                $columnas = ['ID', 'Título', 'Institución', 'Fecha Cierre', 'Publicado'];
                $rows = $this->filasSeguro($this->pdo, "SELECT b.id, b.titulo, COALESCE(i.nombre_institucion, b.CI_usu) AS inst, b.fecha_cierre, b.created_at FROM becas b LEFT JOIN instituciones i ON b.CI_usu = i.CI_usu ORDER BY b.created_at DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id'] ?? ''),
                        (string) ($r['titulo'] ?? ''),
                        (string) ($r['inst'] ?? ''),
                        (string) ($r['fecha_cierre'] ?? ''),
                        (string) ($r['created_at'] ?? ''),
                    ];
                }
                break;

            case 'convocatorias':
                $titulo = 'Reporte de Convocatorias Vigentes - SISVO';
                $columnas = ['ID', 'Título', 'Categoría', 'Institución', 'Fecha Cierre', 'Publicado'];
                $rows = $this->filasSeguro($this->pdo, "SELECT c.id, c.titulo, c.categoria, COALESCE(i.nombre_institucion, c.CI_usu) AS inst, c.fecha_cierre, c.created_at FROM convocatorias c LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu ORDER BY c.created_at DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id'] ?? ''),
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
                $columnas = ['ID', 'CI Estudiante', 'Estudiante', 'Tipo MBTI', 'Nombre Perfil', 'Fecha'];
                $rows = $this->filasSeguro($this->pdo, "SELECT t.id, t.CI_usu, COALESCE(u.nombre_c_usu, t.CI_usu) AS nombre, t.mbti_tipo, t.mbti_nombre, t.fecha_realizado FROM test_resultados t LEFT JOIN nuevo_usu u ON u.CI_usu = t.CI_usu ORDER BY t.fecha_realizado DESC");
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id'] ?? ''),
                        (string) ($r['CI_usu'] ?? ''),
                        (string) ($r['nombre'] ?? ''),
                        (string) ($r['mbti_tipo'] ?? ''),
                        (string) ($r['mbti_nombre'] ?? ''),
                        (string) ($r['fecha_realizado'] ?? ''),
                    ];
                }
                break;

            case 'reportes_mantenimiento':
                $titulo = 'Reporte de Buzón de Mantenimiento - SISVO';
                $columnas = ['ID', 'Tipo', 'Correo', 'Usuario', 'Estado', 'Detalle', 'Fecha'];
                $cbPdo = $this->chatbotPdo();
                $rows = $cbPdo ? $this->filasSeguro($cbPdo, 'SELECT * FROM reportes_mantenimiento ORDER BY id_reporte DESC') : [];
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id_reporte'] ?? ''),
                        (string) ($r['tipo_reporte'] ?? ''),
                        (string) ($r['correo_contacto'] ?? ''),
                        (string) ($r['nombre_usuario'] ?? ($r['ci_usuario'] ?? '—')),
                        (string) ($r['estado_revision'] ?? 'Pendiente'),
                        (string) ($r['detalle_mensaje'] ?? ''),
                        (string) ($r['fecha_envio'] ?? ''),
                    ];
                }
                break;

            case 'bitacora':
                $titulo = 'Reporte de Bitácora de Auditoría - SISVO';
                $columnas = ['ID', 'Fecha', 'Usuario', 'Rol', 'Acción', 'Entidad', 'Detalle', 'IP'];
                $rows = $this->filasSeguro($this->pdo, 'SELECT id, fecha, nombre, rol, accion, entidad, detalle, ip FROM bitacora ORDER BY id DESC LIMIT 1000');
                foreach ($rows as $r) {
                    $filas[] = [
                        (string) ($r['id'] ?? ''),
                        (string) ($r['fecha'] ?? ''),
                        (string) ($r['nombre'] ?? '—'),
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
}