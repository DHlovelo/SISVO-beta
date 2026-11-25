<?php
class CarrerasController {
    private function obtenerPdo(): PDO {
        require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
        global $pdo;

        if (!isset($pdo) || $pdo === null) {
            $pdo = new PDO("mysql:host=localhost;dbname=sisvo;charset=utf8mb4", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return $pdo;
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $pdo = $this->obtenerPdo();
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
        $this->renderLayout(__DIR__ . '/../../VIEWS/CARRERAS/index.php');
    }

    public function misCarreras() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? ($_SESSION['usuario']['ci'] ?? null);
        if (!$ciUsu) {
            header('Location: /SISVOX/login');
            exit;
        }

        $pdo = $this->obtenerPdo();
        $testResultado = null;
        try {
            $stmtTest = $pdo->prepare("SELECT * FROM test_resultados WHERE CI_usu = ? LIMIT 1");
            $stmtTest->execute([$ciUsu]);
            $testResultado = $stmtTest->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log('[CarrerasController::misCarreras test] ' . $e->getMessage());
        }

        $sugerencias = [];
        $carrerasFiltradas = [];
        $conteos = [
            'todas' => 0,
            'publica' => 0,
            'privada' => 0,
            'tecnico' => 0,
            'especial' => 0,
        ];

        if ($testResultado) {
            $sugerencias = $this->extraerSugerencias((string) ($testResultado['carreras_sugeridas'] ?? ''));
            $todasCarreras = [];
            try {
                $sql = "SELECT c.*,
                               s.nombre_sede, s.ciudad, s.direccion, s.telefono_sede, s.url_maps,
                               COALESCE(i.nombre_institucion, u.nombre_c_usu, 'Institución') AS nombre_institucion,
                               COALESCE(i.tipo_institucion, '') AS tipo_institucion,
                               COALESCE(i.verificado, 0) AS inst_verificada
                        FROM carreras c
                        LEFT JOIN sedes s ON c.id_sede = s.id_sede
                        LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
                        LEFT JOIN nuevo_usu u ON c.CI_usu = u.CI_usu
                        ORDER BY c.id_carrera DESC";
                $todasCarreras = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                error_log('[CarrerasController::misCarreras carreras] ' . $e->getMessage());
            }

            $tokensPorSugerencia = $this->construirGruposAfinidad($sugerencias);

            foreach ($todasCarreras as $carrera) {
                $afinidad = $this->evaluarAfinidadCarrera($carrera, $tokensPorSugerencia);
                if ($afinidad === null) {
                    continue;
                }
                $catTipo = $this->clasificarTipoInstitucion(
                    (string) ($carrera['tipo_institucion'] ?? ''),
                    (string) ($carrera['nombre_institucion'] ?? '')
                );
                $carrera['tipo_categoria'] = $catTipo['key'];
                $carrera['tipo_etiqueta'] = $catTipo['label'];
                $carrera['afinidad_sugerida'] = $afinidad;

                $carrerasFiltradas[] = $carrera;
                $conteos['todas']++;
                if (isset($conteos[$catTipo['key']])) {
                    $conteos[$catTipo['key']]++;
                }
            }
        }

        $GLOBALS['misCarrerasTest'] = $testResultado;
        $GLOBALS['misCarrerasSugeridas'] = $sugerencias;
        $GLOBALS['misCarreras'] = $carrerasFiltradas;
        $GLOBALS['misCarrerasConteos'] = $conteos;
        $_GET['route'] = 'mis_carreras';

        $this->renderLayout(__DIR__ . '/../../VIEWS/CARRERAS/mis_carreras.php');
    }

    private function renderLayout(string $fallbackView): void {
        $layoutPath = __DIR__ . '/../../VIEWS/layouts/app_layout.php';
        $layoutMin = __DIR__ . '/../../views/layouts/app_layout.php';

        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } elseif (file_exists($layoutMin)) {
            require_once $layoutMin;
        } else {
            require_once $fallbackView;
        }
    }

    private function normalizarTexto(string $texto): string {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = strtr($texto, [
            'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a',
            'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
            'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
            'ñ' => 'n',
        ]);
        $texto = preg_replace('/[^a-z0-9]+/', ' ', $texto) ?? '';
        return trim(preg_replace('/\s+/', ' ', $texto) ?? '');
    }

    private function extraerTokens(string $texto): array {
        static $stopwords = [
            'de' => true, 'del' => true, 'la' => true, 'las' => true, 'el' => true, 'los' => true,
            'y' => true, 'e' => true, 'o' => true, 'en' => true, 'con' => true, 'para' => true,
            'por' => true, 'al' => true, 'a' => true, 'ingenieria' => true, 'licenciatura' => true,
            'ciencias' => true, 'tecnico' => true, 'superior' => true, 'general' => true,
            'gestion' => true, 'administracion' => true, 'arte' => true, 'artes' => true,
            'internacional' => true, 'internacionales' => true, 'programa' => true,
            'certificacion' => true, 'publica' => true, 'publicas' => true, 'nacional' => true,
            'corporativo' => true, 'notarial' => true, 'creacion' => true, 'politicas' => true,
        ];
        $norm = $this->normalizarTexto($texto);
        if ($norm === '') {
            return [];
        }
        $tokens = [];
        foreach (explode(' ', $norm) as $w) {
            if (strlen($w) >= 3 && !isset($stopwords[$w])) {
                $tokens[$w] = true;
            }
        }
        return array_keys($tokens);
    }

    private function extraerSugerencias(string $raw): array {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $out = [];
        foreach ($lines as $line) {
            $clean = trim(preg_replace('/^[•\-\*\s]+/u', '', $line) ?? '');
            if ($clean !== '') {
                $out[] = $clean;
            }
        }
        return $out;
    }

    private function construirGruposAfinidad(array $sugerencias): array {
        // Sinónimos académicos para conectar nombres del test MBTI con carreras publicadas
        $sinonimos = [
            'sistemas' => ['sistemas', 'software', 'informatica', 'informaticos', 'computacion', 'electronica', 'telecomunicaciones', 'redes', 'ciberseguridad', 'inteligencia'],
            'software' => ['software', 'sistemas', 'informatica', 'informaticos', 'computacion'],
            'computacion' => ['computacion', 'sistemas', 'informaticos', 'software'],
            'ciberseguridad' => ['ciberseguridad', 'sistemas', 'informaticos', 'redes'],
            'redes' => ['redes', 'telecomunicaciones', 'sistemas', 'electronica', 'informaticos'],
            'electronica' => ['electronica', 'mecatronica', 'electricidad', 'telecomunicaciones', 'sistemas'],
            'mecatronica' => ['mecatronica', 'electronica', 'mecanica', 'electricidad'],
            'biomedica' => ['biomedica', 'medicina', 'bioquimica', 'farmacia'],
            'medicina' => ['medicina', 'salud', 'enfermeria', 'bioquimica', 'odontologia', 'fisioterapia', 'biomedica'],
            'salud' => ['salud', 'medicina', 'enfermeria', 'odontologia', 'fisioterapia', 'kinesiologia', 'bioquimica', 'farmacia'],
            'enfermeria' => ['enfermeria', 'salud', 'medicina', 'fisioterapia'],
            'fisioterapia' => ['fisioterapia', 'kinesiologia', 'terapia', 'enfermeria', 'salud'],
            'terapia' => ['fisioterapia', 'kinesiologia', 'terapia'],
            'bioquimica' => ['bioquimica', 'farmacia', 'medicina', 'salud'],
            'farmacia' => ['farmacia', 'bioquimica', 'medicina'],
            'odontologia' => ['odontologia', 'salud', 'medicina'],
            'contaduria' => ['contaduria', 'auditoria', 'financiera', 'finanzas', 'economia', 'comercial'],
            'auditoria' => ['auditoria', 'contaduria', 'financiera', 'finanzas'],
            'finanzas' => ['finanzas', 'financiera', 'contaduria', 'economia', 'comercial'],
            'economia' => ['economia', 'financiera', 'finanzas', 'comercial', 'contaduria'],
            'comercial' => ['comercial', 'administracion', 'marketing', 'logistica', 'negocios', 'comercio'],
            'empresas' => ['empresas', 'administracion', 'comercial', 'negocios', 'marketing', 'logistica'],
            'negocios' => ['negocios', 'administracion', 'comercial', 'marketing', 'comercio'],
            'marketing' => ['marketing', 'publicidad', 'logistica', 'comercial', 'comunicacion'],
            'publicidad' => ['publicidad', 'marketing', 'comunicacion', 'diseno'],
            'logistica' => ['logistica', 'comercio', 'aduanera', 'marketing'],
            'comercio' => ['comercio', 'aduanera', 'logistica', 'comercial'],
            'aduanas' => ['aduanera', 'comercio'],
            'derecho' => ['derecho', 'juridicas'],
            'psicologia' => ['psicologia', 'psicopedagogia', 'educacion', 'talento'],
            'pedagogia' => ['educacion', 'pedagogia', 'psicopedagogia', 'docencia', 'profesorado', 'idiomas'],
            'educacion' => ['educacion', 'pedagogia', 'psicopedagogia', 'docencia', 'profesorado'],
            'docencia' => ['educacion', 'profesorado', 'docencia', 'idiomas'],
            'literatura' => ['literatura', 'idiomas', 'comunicacion', 'profesorado', 'educacion', 'ingles'],
            'comunicacion' => ['comunicacion', 'publicidad', 'marketing', 'periodismo', 'ingles'],
            'diseno' => ['diseno', 'arquitectura', 'urbanismo', 'multimedia', 'publicidad'],
            'multimedia' => ['diseno', 'comunicacion', 'publicidad', 'arquitectura'],
            'arquitectura' => ['arquitectura', 'urbanismo', 'diseno'],
            'gastronomia' => ['gastronomia', 'culinario', 'hotelera'],
            'hotelera' => ['hotelera', 'turismo', 'gastronomia'],
            'turismo' => ['turismo', 'hotelera', 'gastronomia'],
            'civil' => ['civil', 'arquitectura'],
            'industrial' => ['industrial', 'sistemas', 'electricidad', 'mecanica', 'metalurgia'],
            'mecanica' => ['mecanica', 'automotriz', 'mecatronica', 'electricidad', 'metalurgia'],
            'automotriz' => ['automotriz', 'mecanica', 'electricidad'],
            'electricidad' => ['electricidad', 'electronica', 'mecanica', 'mecatronica'],
            'petroleos' => ['petrolera', 'minas', 'metalurgia'],
            'minas' => ['petrolera', 'metalurgia', 'civil'],
        ];

        $grupos = [];
        foreach ($sugerencias as $sug) {
            $baseTokens = $this->extraerTokens($sug);
            $normFull = $this->normalizarTexto($sug);
            if (strpos($normFull, 'administracion') !== false) {
                $baseTokens[] = 'empresas';
            }
            if (strpos($normFull, 'ingenieria industrial') !== false) {
                $baseTokens[] = 'industrial';
            }
            $expandidos = [];
            foreach ($baseTokens as $t) {
                $expandidos[$t] = true;
                if (isset($sinonimos[$t])) {
                    foreach ($sinonimos[$t] as $sin) {
                        $expandidos[$sin] = true;
                    }
                }
            }
            $grupos[] = [
                'titulo' => $sug,
                'norm' => $normFull,
                'directos' => array_flip($baseTokens),
                'expandidos' => $expandidos,
            ];
        }
        return $grupos;
    }

    private function evaluarAfinidadCarrera(array $carrera, array $grupos): ?string {
        $nombreNorm = $this->normalizarTexto((string) ($carrera['nombre_carrera'] ?? ''));
        $descNorm = $this->normalizarTexto((string) ($carrera['descripcion'] ?? ''));
        $tokensNombre = $this->extraerTokens((string) ($carrera['nombre_carrera'] ?? ''));
        if ($nombreNorm === '') {
            return null;
        }

        $mejorTitulo = null;
        $mejorPuntaje = 0;

        foreach ($grupos as $g) {
            $puntaje = 0;
            if ($g['norm'] !== '' && strpos($nombreNorm, $g['norm']) !== false) {
                $puntaje += 10;
            }
            foreach ($tokensNombre as $tk) {
                if (isset($g['directos'][$tk])) {
                    $puntaje += 4;
                } elseif (isset($g['expandidos'][$tk])) {
                    $puntaje += 2;
                }
            }
            // Coincidencia secundaria en descripción solo si ya existe alguna palabra técnica en el nombre o coincidencia clara
            if ($puntaje === 0 && $descNorm !== '') {
                foreach (array_keys($g['directos']) as $dTk) {
                    if (strlen($dTk) >= 5 && strpos($descNorm, $dTk) !== false) {
                        $puntaje += 1;
                    }
                }
            }
            if ($puntaje > $mejorPuntaje) {
                $mejorPuntaje = $puntaje;
                $mejorTitulo = $g['titulo'];
            }
        }

        return $mejorPuntaje >= 2 ? $mejorTitulo : null;
    }

    private function clasificarTipoInstitucion(string $tipoRaw, string $nombreInst): array {
        $t = $this->normalizarTexto($tipoRaw);
        $n = $this->normalizarTexto($nombreInst);

        if (strpos($t, 'publica') !== false || strpos($n, 'umsa') !== false || strpos($n, 'upea') !== false || strpos($n, 'publica') !== false) {
            return ['key' => 'publica', 'label' => 'Universidad Pública'];
        }
        if (strpos($t, 'tecnic') !== false || strpos($n, 'tecnologico') !== false || strpos($n, 'incos') !== false || strpos($n, 'instituto') !== false) {
            return ['key' => 'tecnico', 'label' => 'Instituto Técnico'];
        }
        if (strpos($t, 'especial') !== false || strpos($n, 'emi') !== false || strpos($n, 'cba') !== false || strpos($n, 'academia') !== false || strpos($n, 'idiomas') !== false) {
            return ['key' => 'especial', 'label' => 'Especial / Academia'];
        }
        return ['key' => 'privada', 'label' => 'Universidad Privada'];
    }
}
