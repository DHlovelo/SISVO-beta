<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$input = sisvov_read_json();
$message = trim((string)($input['message'] ?? ''));
if ($message === '' || mb_strlen($message) > 500) {
    sisvov_json(422, ['status' => 'error', 'message' => 'Escribe una consulta de hasta 500 caracteres.']);
}

$session = (string)($input['session_id'] ?? '');
if (!preg_match('/^[a-zA-Z0-9_-]{8,64}$/', $session)) {
    $session = bin2hex(random_bytes(16));
}

$rolSesion = (string)($_SESSION['user_rol'] ?? $_SESSION['rol'] ?? ($_SESSION['usuario']['rol'] ?? ''));
$userRole = ($rolSesion === 'institucion') ? 'institucion' : 'estudiante';

function sisvo_norm(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $map = [
        'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a',
        'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
        'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o',
        'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
    ];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9ñ]+/', ' ', $text) ?? '';
    return trim(preg_replace('/\s+/', ' ', $text) ?? '');
}

function sisvo_tokens(string $text): array
{
    static $stop = [
        'que' => true, 'como' => true, 'cual' => true, 'cuales' => true, 'para' => true, 'con' => true,
        'una' => true, 'unos' => true, 'unas' => true, 'los' => true, 'las' => true, 'del' => true,
        'por' => true, 'sobre' => true, 'hay' => true, 'son' => true, 'puedo' => true, 'quiero' => true,
        'necesito' => true, 'tener' => true, 'tiene' => true, 'tienen' => true, 'donde' => true,
        'desde' => true, 'esta' => true, 'estan' => true, 'este' => true, 'esto' => true, 'mis' => true,
        'tus' => true, 'mas' => true, 'porfavor' => true, 'dime' => true, 'informacion' => true,
        'toda' => true, 'todo' => true, 'general' => true, 'opciones' => true, 'resumen' => true,
        'sisvo' => true, 'sisvov' => true, 'plataforma' => true, 'favor' => true, 'quien' => true,
        'cuando' => true, 'cuanto' => true, 'cuantos' => true, 'ofrece' => true, 'ofrecen' => true,
        'disponible' => true, 'disponibles' => true, 'actuales' => true, 'registradas' => true,
        'publicadas' => true, 'subidas' => true, 'subidos' => true, 'ver' => true, 'saber' => true,
    ];
    $norm = sisvo_norm($text);
    $parts = $norm === '' ? [] : explode(' ', $norm);
    $out = [];
    foreach ($parts as $w) {
        if (strlen($w) > 2 && !isset($stop[$w])) {
            $out[$w] = true;
        }
    }
    return array_keys($out);
}

function sisvo_tiene_columna(PDO $pdo, string $tabla, string $columna): bool
{
    static $cache = [];
    $key = $tabla . '.' . $columna;
    if (isset($cache[$key])) {
        return $cache[$key];
    }
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM `{$tabla}` LIKE " . $pdo->quote($columna));
        $cache[$key] = (bool)$stmt->fetch(PDO::FETCH_NUM);
    } catch (Throwable $e) {
        $cache[$key] = false;
    }
    return $cache[$key];
}

function sisvo_overlap(array $a, array $b): float
{
    if (!$a || !$b) {
        return 0.0;
    }
    $common = count(array_intersect($a, $b));
    return $common / max(1, min(count($a), count($b)));
}

function sisvo_score_texto(string $queryNorm, array $queryTokens, string $texto): float
{
    $tNorm = sisvo_norm($texto);
    if ($tNorm === '') {
        return 0.0;
    }
    if ($queryNorm !== '' && str_contains($tNorm, $queryNorm)) {
        return 1.2;
    }
    $tTokens = sisvo_tokens($tNorm);
    $score = sisvo_overlap($queryTokens, $tTokens);
    foreach ($queryTokens as $qt) {
        if (strlen($qt) >= 4 && str_contains($tNorm, $qt)) {
            $score += 0.18;
        }
    }
    return min(1.5, $score);
}

function sisvo_cargar_plataforma(PDO $pdo): array
{
    $instActivo = sisvo_tiene_columna($pdo, 'instituciones', 'activo') ? 'WHERE i.activo = 1' : '';
    $instJoinActivo = sisvo_tiene_columna($pdo, 'instituciones', 'activo') ? 'AND (i.activo IS NULL OR i.activo = 1)' : '';

    $instituciones = $pdo->query("
        SELECT i.CI_usu, i.id_directorio, i.nombre_institucion, i.tipo_institucion,
               i.telefono, i.sitio_web, i.descripcion, i.verificado
        FROM instituciones i
        {$instActivo}
        ORDER BY i.nombre_institucion ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $sedes = $pdo->query("
        SELECT s.id_sede, s.CI_usu, s.nombre_sede, s.ciudad, s.direccion, s.telefono_sede, s.url_maps
        FROM sedes s
        ORDER BY s.id_sede ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $carWhere = sisvo_tiene_columna($pdo, 'carreras', 'activo') ? 'WHERE c.activo = 1 ' . $instJoinActivo : ($instJoinActivo !== '' ? 'WHERE 1=1 ' . $instJoinActivo : '');
    $carreras = $pdo->query("
        SELECT c.id_carrera, c.CI_usu, c.id_sede, c.nombre_carrera, c.nivel, c.duracion, c.descripcion,
               COALESCE(i.nombre_institucion, 'Institución') AS nombre_institucion,
               s.nombre_sede, s.ciudad, s.direccion
        FROM carreras c
        LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
        LEFT JOIN sedes s ON c.id_sede = s.id_sede
        {$carWhere}
        ORDER BY c.id_carrera DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $becWhere = sisvo_tiene_columna($pdo, 'becas', 'activo') ? 'WHERE b.activo = 1 ' . $instJoinActivo : ($instJoinActivo !== '' ? 'WHERE 1=1 ' . $instJoinActivo : '');
    $becas = $pdo->query("
        SELECT b.id, b.CI_usu, b.titulo, b.descripcion, b.requisitos, b.fecha_cierre,
               COALESCE(i.nombre_institucion, 'Institución') AS nombre_institucion
        FROM becas b
        LEFT JOIN instituciones i ON b.CI_usu = i.CI_usu
        {$becWhere}
        ORDER BY b.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $convWhere = sisvo_tiene_columna($pdo, 'convocatorias', 'activo') ? 'WHERE c.activo = 1 ' . $instJoinActivo : ($instJoinActivo !== '' ? 'WHERE 1=1 ' . $instJoinActivo : '');
    $convocatorias = $pdo->query("
        SELECT c.id, c.CI_usu, c.titulo, c.categoria, c.descripcion, c.fecha_cierre,
               COALESCE(i.nombre_institucion, 'Institución') AS nombre_institucion
        FROM convocatorias c
        LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
        {$convWhere}
        ORDER BY c.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $anunWhere = sisvo_tiene_columna($pdo, 'institucion_anuncios', 'activo') ? 'WHERE a.activo = 1 ' . $instJoinActivo : ($instJoinActivo !== '' ? 'WHERE 1=1 ' . $instJoinActivo : '');
    $anuncios = $pdo->query("
        SELECT a.id, a.CI_usu, a.titulo, a.descripcion, a.fecha,
               COALESCE(i.nombre_institucion, 'Institución') AS nombre_institucion
        FROM institucion_anuncios a
        LEFT JOIN instituciones i ON a.CI_usu = i.CI_usu
        {$anunWhere}
        ORDER BY a.fecha DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $dirWhere = sisvo_tiene_columna($pdo, 'directorio_instituciones', 'activo') ? 'WHERE activo = 1' : '';
    $directorio = $pdo->query("
        SELECT id, categoria, sigla, nombre, tipo, regimen, sedes, direccion, telefono, sitio_web, observaciones
        FROM directorio_instituciones
        {$dirWhere}
        ORDER BY id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    return [
        'instituciones' => $instituciones,
        'sedes' => $sedes,
        'carreras' => $carreras,
        'becas' => $becas,
        'convocatorias' => $convocatorias,
        'anuncios' => $anuncios,
        'directorio' => $directorio,
    ];
}

function sisvo_detectar_institucion(string $qNorm, array $qTokens, array $datos): ?array
{
    $aliases = [
        'universidad mayor de san andres' => 'umsa',
        'universidad publica de el alto' => 'upea',
        'universidad publica del alto' => 'upea',
        'universidad catolica boliviana' => 'ucb',
        'universidad franz tamayo' => 'unifranz',
        'universidad privada franz tamayo' => 'unifranz',
        'escuela militar de ingenieria' => 'emi',
        'universidad de aquino bolivia' => 'udabol',
        'universidad privada boliviana' => 'upb',
        'universidad del valle' => 'univalle',
        'universidad privada del valle' => 'univalle',
        'centro boliviano americano' => 'cba',
        'pedro domingo murillo' => 'itpdm',
        'tecnologico pedro domingo murillo' => 'itpdm',
        'instituto comercial superior' => 'incos',
    ];

    $canon = $qNorm;
    foreach ($aliases as $full => $short) {
        $canon = preg_replace('/\b' . preg_quote($full, '/') . '\b/', $short, $canon) ?? $canon;
    }
    $canonTokens = sisvo_tokens($canon);
    $allTokens = array_unique(array_merge($qTokens, $canonTokens));

    // Buscar primero en instituciones registradas en la plataforma
    $bestInst = null;
    $bestScore = 0.0;
    foreach ($datos['instituciones'] as $inst) {
        $nombreNorm = sisvo_norm((string)$inst['nombre_institucion']);
        // Extraer sigla entre paréntesis si existe, ej. (UMSA)
        $sigla = '';
        if (preg_match('/\(([a-z0-9]+)\)/', $nombreNorm, $m)) {
            $sigla = $m[1];
        }
        $score = 0.0;
        if ($sigla !== '' && preg_match('/\b' . preg_quote($sigla, '/') . '\b/', $canon)) {
            $score = 1.4;
        } elseif ($nombreNorm !== '' && str_contains($canon, $nombreNorm)) {
            $score = 1.4;
        } else {
            $nTokens = sisvo_tokens($nombreNorm);
            $common = array_intersect($allTokens, $nTokens);
            // Evitar falsos positivos solo por palabras genéricas como "universidad", "instituto", "bolivia", "paz"
            $especificos = array_diff($common, ['universidad', 'instituto', 'tecnologico', 'bolivia', 'boliviana', 'boliviano', 'privada', 'publica', 'superior', 'paz', 'alto', 'san', 'del', 'nacional', 'tecnico']);
            if (!empty($especificos)) {
                $score = 0.9 + (count($especificos) * 0.2);
            }
        }
        if ($score > $bestScore) {
            $bestScore = $score;
            $bestInst = $inst;
        }
    }

    if ($bestInst && $bestScore >= 0.9) {
        return ['tipo' => 'institucion', 'data' => $bestInst];
    }

    // Buscar en directorio_instituciones si no está en instituciones
    $bestDir = null;
    $bestDirScore = 0.0;
    foreach ($datos['directorio'] as $dir) {
        $sigla = sisvo_norm((string)($dir['sigla'] ?? ''));
        $nombre = sisvo_norm((string)($dir['nombre'] ?? ''));
        $score = 0.0;
        if ($sigla !== '' && preg_match('/\b' . preg_quote($sigla, '/') . '\b/', $canon)) {
            $score = 1.3;
        } elseif ($nombre !== '' && str_contains($canon, $nombre)) {
            $score = 1.3;
        } else {
            $dTokens = sisvo_tokens($nombre);
            $common = array_intersect($allTokens, $dTokens);
            $especificos = array_diff($common, ['universidad', 'instituto', 'tecnologico', 'bolivia', 'boliviana', 'boliviano', 'privada', 'publica', 'superior', 'paz', 'alto', 'san', 'del', 'nacional', 'tecnico']);
            if (!empty($especificos)) {
                $score = 0.85 + (count($especificos) * 0.2);
            }
        }
        if ($score > $bestDirScore) {
            $bestDirScore = $score;
            $bestDir = $dir;
        }
    }

    if ($bestDir && $bestDirScore >= 0.85) {
        return ['tipo' => 'directorio', 'data' => $bestDir];
    }

    return null;
}

function sisvo_responder_institucion(array $match, string $qNorm, array $datos): string
{
    if ($match['tipo'] === 'directorio') {
        $d = $match['data'];
        $nombre = (string)$d['nombre'];
        $sigla = trim((string)($d['sigla'] ?? ''));
        $titulo = $sigla !== '' ? "{$nombre} ({$sigla})" : $nombre;
        $partes = ["🏛️ {$titulo}"];
        if (!empty($d['tipo'])) $partes[] = "• Tipo: {$d['tipo']}";
        if (!empty($d['sedes'])) $partes[] = "• Sedes: {$d['sedes']}";
        if (!empty($d['direccion'])) $partes[] = "• Dirección: {$d['direccion']}";
        if (!empty($d['telefono'])) $partes[] = "• Teléfono: {$d['telefono']}";
        if (!empty($d['sitio_web'])) $partes[] = "• Sitio web: {$d['sitio_web']}";
        if (!empty($d['observaciones'])) $partes[] = "• Observaciones: {$d['observaciones']}";
        return implode("\n", $partes);
    }

    $inst = $match['data'];
    $ci = (string)$inst['CI_usu'];
    $nombre = (string)$inst['nombre_institucion'];

    $misCarreras = array_values(array_filter($datos['carreras'], static fn($c) => (string)$c['CI_usu'] === $ci));
    $misBecas = array_values(array_filter($datos['becas'], static fn($b) => (string)$b['CI_usu'] === $ci));
    $misConvs = array_values(array_filter($datos['convocatorias'], static fn($c) => (string)$c['CI_usu'] === $ci));
    $misAnuncios = array_values(array_filter($datos['anuncios'], static fn($a) => (string)$a['CI_usu'] === $ci));
    $misSedes = array_values(array_filter($datos['sedes'], static fn($s) => (string)$s['CI_usu'] === $ci));

    if (preg_match('/\b(carrera|carreras|estudiar|oferta)\b/', $qNorm)) {
        if (!$misCarreras) {
            return "Actualmente {$nombre} no tiene carreras publicadas en la plataforma SISVO.";
        }
        $lineas = [];
        foreach (array_slice($misCarreras, 0, 10) as $c) {
            $det = array_filter([$c['nivel'] ?? '', $c['duracion'] ?? '', $c['ciudad'] ?? '']);
            $extra = $det ? ' (' . implode(' · ', $det) . ')' : '';
            $lineas[] = "• {$c['nombre_carrera']}{$extra}";
        }
        $total = count($misCarreras);
        $pie = $total > 10 ? "\n\nMostrando 10 de {$total} carreras registradas. Puedes ver todas en la sección Carreras." : '';
        return "🎓 Carreras publicadas por {$nombre} en SISVO:\n\n" . implode("\n", $lineas) . $pie;
    }

    if (preg_match('/\b(beca|becas|descuento|ayuda)\b/', $qNorm)) {
        if (!$misBecas) {
            return "Actualmente {$nombre} no tiene becas publicadas en la plataforma SISVO.";
        }
        $lineas = [];
        foreach (array_slice($misBecas, 0, 6) as $b) {
            $lineas[] = "• {$b['titulo']}: {$b['descripcion']} (Requisitos: {$b['requisitos']} | Cierre: {$b['fecha_cierre']})";
        }
        return "💰 Becas publicadas por {$nombre} en SISVO:\n\n" . implode("\n\n", $lineas);
    }

    if (preg_match('/\b(convocatoria|convocatorias|admision|admisiones|inscripcion|examen|psa|preuniversitario)\b/', $qNorm)) {
        if (!$misConvs) {
            return "Actualmente {$nombre} no tiene convocatorias publicadas en la plataforma SISVO.";
        }
        $lineas = [];
        foreach (array_slice($misConvs, 0, 6) as $c) {
            $lineas[] = "• {$c['titulo']} [{$c['categoria']}]: {$c['descripcion']} (Cierre: {$c['fecha_cierre']})";
        }
        return "📢 Convocatorias publicadas por {$nombre} en SISVO:\n\n" . implode("\n\n", $lineas);
    }

    if (preg_match('/\b(anuncio|anuncios|publicacion|publicaciones|evento|feria|noticia)\b/', $qNorm)) {
        if (!$misAnuncios) {
            return "Actualmente {$nombre} no tiene anuncios publicados en la plataforma SISVO.";
        }
        $lineas = [];
        foreach (array_slice($misAnuncios, 0, 5) as $a) {
            $desc = trim((string)($a['descripcion'] ?? ''));
            $lineas[] = "• {$a['titulo']}" . ($desc !== '' ? ": {$desc}" : '');
        }
        return "📰 Anuncios publicados por {$nombre} en SISVO:\n\n" . implode("\n", $lineas);
    }

    // Ficha general + sedes + resumen de contenidos subidos
    $partes = ["🏛️ {$nombre}" . (!empty($inst['verificado']) ? ' (Verificada en SISVO)' : '')];
    if (!empty($inst['tipo_institucion'])) $partes[] = "• Tipo: {$inst['tipo_institucion']}";
    if (!empty($inst['descripcion'])) $partes[] = "• Descripción: {$inst['descripcion']}";
    if (!empty($inst['telefono'])) $partes[] = "• Teléfono: {$inst['telefono']}";
    if (!empty($inst['sitio_web'])) $partes[] = "• Sitio web: {$inst['sitio_web']}";

    if ($misSedes) {
        $sedeTxt = [];
        foreach ($misSedes as $s) {
            $tel = !empty($s['telefono_sede']) ? " | Tel: {$s['telefono_sede']}" : '';
            $sedeTxt[] = "  - {$s['nombre_sede']} ({$s['ciudad']}): {$s['direccion']}{$tel}";
        }
        $partes[] = "• Sedes registradas:\n" . implode("\n", $sedeTxt);
    }

    $resumen = [];
    if ($misCarreras) $resumen[] = count($misCarreras) . ' carrera(s)';
    if ($misBecas) $resumen[] = count($misBecas) . ' beca(s)';
    if ($misConvs) $resumen[] = count($misConvs) . ' convocatoria(s)';
    if ($misAnuncios) $resumen[] = count($misAnuncios) . ' anuncio(s)';
    if ($resumen) {
        $partes[] = "• Contenido publicado en SISVO: " . implode(', ', $resumen) . '.';
    }

    return implode("\n", $partes);
}

function sisvo_motor_plataforma(PDO $pdo, string $message, string $role): array
{
    $qNorm = sisvo_norm($message);
    $qTokens = sisvo_tokens($qNorm);

    // 1. Saludos y agradecimientos
    if (preg_match('/^(hola|buenas|buen dia|buenos dias|buenas tardes|buenas noches|saludos|hey)(\s+(sisvo|sisvov|bot|asistente))?$/', $qNorm)) {
        $saludo = ($role === 'institucion')
            ? '¡Hola! Soy el Asistente Institucional de SISVO. Puedo informarte sobre el uso de tu panel (carreras, sedes, becas, convocatorias y anuncios) o sobre los contenidos publicados en la plataforma.'
            : '¡Hola! Soy el Asistente Virtual de SISVO. Puedo responder tus consultas sobre las instituciones registradas, sus carreras, sedes, becas, convocatorias, anuncios y el test vocacional de la plataforma.';
        return ['reply' => $saludo, 'source' => 'saludo', 'id_conocimiento' => null];
    }

    if (preg_match('/^(gracias|muchas gracias|te agradezco|ok gracias|vale gracias)$/', $qNorm)) {
        return [
            'reply' => '¡Con gusto! Si tienes otra consulta sobre las instituciones o contenidos de SISVO, dime.',
            'source' => 'saludo',
            'id_conocimiento' => null,
        ];
    }

    $datos = sisvo_cargar_plataforma($pdo);

    // 2. Si menciona una institución específica
    $instMatch = sisvo_detectar_institucion($qNorm, $qTokens, $datos);
    if ($instMatch !== null) {
        return [
            'reply' => sisvo_responder_institucion($instMatch, $qNorm, $datos),
            'source' => 'plataforma_institucion',
            'id_conocimiento' => null,
        ];
    }

    // 3. Búsqueda directa en los contenidos subidos por las instituciones (carreras, becas, convocatorias, anuncios, sedes)
    $resultadosCarreras = [];
    foreach ($datos['carreras'] as $c) {
        $texto = "{$c['nombre_carrera']} {$c['nivel']} {$c['descripcion']} {$c['nombre_institucion']} {$c['ciudad']}";
        $sc = sisvo_score_texto($qNorm, $qTokens, $texto);
        if ($sc >= 0.45) {
            $c['_score'] = $sc;
            $resultadosCarreras[] = $c;
        }
    }
    usort($resultadosCarreras, static fn($a, $b) => $b['_score'] <=> $a['_score']);

    $resultadosBecas = [];
    foreach ($datos['becas'] as $b) {
        $texto = "{$b['titulo']} {$b['descripcion']} {$b['requisitos']} {$b['nombre_institucion']}";
        $sc = sisvo_score_texto($qNorm, $qTokens, $texto);
        if ($sc >= 0.45) {
            $b['_score'] = $sc;
            $resultadosBecas[] = $b;
        }
    }
    usort($resultadosBecas, static fn($a, $b) => $b['_score'] <=> $a['_score']);

    $resultadosConvs = [];
    foreach ($datos['convocatorias'] as $c) {
        $texto = "{$c['titulo']} {$c['categoria']} {$c['descripcion']} {$c['nombre_institucion']}";
        $sc = sisvo_score_texto($qNorm, $qTokens, $texto);
        if ($sc >= 0.45) {
            $c['_score'] = $sc;
            $resultadosConvs[] = $c;
        }
    }
    usort($resultadosConvs, static fn($a, $b) => $b['_score'] <=> $a['_score']);

    $resultadosAnuncios = [];
    foreach ($datos['anuncios'] as $a) {
        $texto = "{$a['titulo']} {$a['descripcion']} {$a['nombre_institucion']}";
        $sc = sisvo_score_texto($qNorm, $qTokens, $texto);
        if ($sc >= 0.45) {
            $a['_score'] = $sc;
            $resultadosAnuncios[] = $a;
        }
    }
    usort($resultadosAnuncios, static fn($a, $b) => $b['_score'] <=> $a['_score']);

    // Consultas generales por módulo de la plataforma
    $pideCarreras = (bool)preg_match('/\b(carrera|carreras|estudiar|oferta academica|licenciatura|ingenieria|tecnico)\b/', $qNorm);
    $pideBecas = (bool)preg_match('/\b(beca|becas|descuento|financiamiento|ayuda economica)\b/', $qNorm);
    $pideConvs = (bool)preg_match('/\b(convocatoria|convocatorias|admision|admisiones|inscripcion|inscripciones|preuniversitario|psa)\b/', $qNorm);
    $pideAnuncios = (bool)preg_match('/\b(anuncio|anuncios|publicacion|publicaciones|evento|eventos|feria|ferias|noticia|noticias)\b/', $qNorm);
    $pideInstituciones = (bool)preg_match('/\b(institucion|instituciones|universidad|universidades|instituto|institutos|directorio)\b/', $qNorm);
    $pideSedes = (bool)preg_match('/\b(sede|sedes|direccion|direcciones|ubicacion|campus)\b/', $qNorm);
    $pideTest = (bool)preg_match('/\b(test|vocacional|mbti|cuestionario|orientacion vocacional)\b/', $qNorm);
    $pideSisvo = (bool)preg_match('/\b(sisvo|sisvov|plataforma|sistema)\b/', $qNorm);

    // Si busca una carrera específica o pregunta por carreras en general
    if ($pideCarreras || (!empty($resultadosCarreras) && $resultadosCarreras[0]['_score'] >= 0.65 && !$pideBecas && !$pideConvs && !$pideAnuncios)) {
        $lista = !empty($resultadosCarreras) ? $resultadosCarreras : $datos['carreras'];
        if (!$lista) {
            return ['reply' => 'No hay carreras publicadas en la plataforma en este momento.', 'source' => 'plataforma_carreras', 'id_conocimiento' => null];
        }
        $lineas = [];
        foreach (array_slice($lista, 0, 8) as $c) {
            $ciudad = !empty($c['ciudad']) ? " - {$c['ciudad']}" : '';
            $dur = !empty($c['duracion']) ? " ({$c['nivel']}, {$c['duracion']})" : " ({$c['nivel']})";
            $lineas[] = "• {$c['nombre_carrera']}{$dur} — {$c['nombre_institucion']}{$ciudad}";
        }
        $total = count($lista);
        $pie = $total > 8 ? "\n\nHay {$total} carreras coincidentes en SISVO. Puedes ver el catálogo completo en la sección Carreras." : '';
        return [
            'reply' => "🎓 Carreras disponibles en SISVO:\n\n" . implode("\n", $lineas) . $pie,
            'source' => 'plataforma_carreras',
            'id_conocimiento' => null,
        ];
    }

    // Si busca becas específicas o becas en general
    if ($pideBecas || (!empty($resultadosBecas) && $resultadosBecas[0]['_score'] >= 0.65 && !$pideConvs)) {
        $lista = !empty($resultadosBecas) ? $resultadosBecas : $datos['becas'];
        if (!$lista) {
            return ['reply' => 'No hay becas publicadas en la plataforma en este momento.', 'source' => 'plataforma_becas', 'id_conocimiento' => null];
        }
        $lineas = [];
        foreach (array_slice($lista, 0, 6) as $b) {
            $lineas[] = "• {$b['titulo']} ({$b['nombre_institucion']}): {$b['descripcion']} | Requisitos: {$b['requisitos']} | Cierre: {$b['fecha_cierre']}";
        }
        $total = count($lista);
        $pie = $total > 6 ? "\n\nSe muestran 6 de {$total} becas activas. Revisa la sección Becas para ver todas." : '';
        return [
            'reply' => "💰 Becas publicadas en SISVO:\n\n" . implode("\n\n", $lineas) . $pie,
            'source' => 'plataforma_becas',
            'id_conocimiento' => null,
        ];
    }

    // Si busca convocatorias específicas o convocatorias en general
    if ($pideConvs || (!empty($resultadosConvs) && $resultadosConvs[0]['_score'] >= 0.65)) {
        $lista = !empty($resultadosConvs) ? $resultadosConvs : $datos['convocatorias'];
        if (!$lista) {
            return ['reply' => 'No hay convocatorias publicadas en la plataforma en este momento.', 'source' => 'plataforma_convocatorias', 'id_conocimiento' => null];
        }
        $lineas = [];
        foreach (array_slice($lista, 0, 6) as $c) {
            $lineas[] = "• {$c['titulo']} — {$c['nombre_institucion']} [{$c['categoria']}]: {$c['descripcion']} (Cierre: {$c['fecha_cierre']})";
        }
        $total = count($lista);
        $pie = $total > 6 ? "\n\nSe muestran 6 de {$total} convocatorias. Visita la sección Convocatorias para ver el resto." : '';
        return [
            'reply' => "📢 Convocatorias en SISVO:\n\n" . implode("\n\n", $lineas) . $pie,
            'source' => 'plataforma_convocatorias',
            'id_conocimiento' => null,
        ];
    }

    // Si busca anuncios o eventos
    if ($pideAnuncios || (!empty($resultadosAnuncios) && $resultadosAnuncios[0]['_score'] >= 0.65)) {
        $lista = !empty($resultadosAnuncios) ? $resultadosAnuncios : $datos['anuncios'];
        if (!$lista) {
            return ['reply' => 'No hay anuncios publicados por las instituciones en este momento.', 'source' => 'plataforma_anuncios', 'id_conocimiento' => null];
        }
        $lineas = [];
        foreach (array_slice($lista, 0, 6) as $a) {
            $desc = trim((string)($a['descripcion'] ?? ''));
            $lineas[] = "• {$a['titulo']} ({$a['nombre_institucion']})" . ($desc !== '' ? ": {$desc}" : '');
        }
        return [
            'reply' => "📰 Anuncios recientes de instituciones en SISVO:\n\n" . implode("\n\n", $lineas),
            'source' => 'plataforma_anuncios',
            'id_conocimiento' => null,
        ];
    }

    // Si pregunta por instituciones o sedes en general (o por ciudad)
    if ($pideInstituciones || $pideSedes) {
        $ciudadFiltro = '';
        if (str_contains($qNorm, 'el alto')) {
            $ciudadFiltro = 'el alto';
        } elseif (str_contains($qNorm, 'la paz')) {
            $ciudadFiltro = 'la paz';
        }

        if ($ciudadFiltro !== '') {
            $sedesCiudad = array_values(array_filter($datos['sedes'], static fn($s) => str_contains(sisvo_norm((string)$s['ciudad']), $ciudadFiltro)));
            if ($sedesCiudad) {
                $instMap = [];
                foreach ($datos['instituciones'] as $i) {
                    $instMap[(string)$i['CI_usu']] = (string)$i['nombre_institucion'];
                }
                $lineas = [];
                foreach (array_slice($sedesCiudad, 0, 8) as $s) {
                    $nomInst = $instMap[(string)$s['CI_usu']] ?? 'Institución';
                    $lineas[] = "• {$nomInst} — {$s['nombre_sede']}: {$s['direccion']}";
                }
                return [
                    'reply' => "📍 Sedes registradas en SISVO (" . ucwords($ciudadFiltro) . "):\n\n" . implode("\n", $lineas),
                    'source' => 'plataforma_sedes',
                    'id_conocimiento' => null,
                ];
            }
        }

        if ($datos['instituciones']) {
            $lineas = [];
            foreach (array_slice($datos['instituciones'], 0, 10) as $i) {
                $tipo = !empty($i['tipo_institucion']) ? " ({$i['tipo_institucion']})" : '';
                $lineas[] = "• {$i['nombre_institucion']}{$tipo}";
            }
            $total = count($datos['instituciones']);
            $pie = $total > 10 ? "\n\nMostrando 10 de {$total} instituciones. Puedes preguntar por cualquiera por su nombre o sigla." : "\n\nPuedes preguntarme por cualquiera de ellas (por ejemplo: carreras, becas o sedes de UMSA, UNIFRANZ, UCB, etc.).";
            return [
                'reply' => "🏛️ Instituciones registradas en SISVO:\n\n" . implode("\n", $lineas) . $pie,
                'source' => 'plataforma_instituciones',
                'id_conocimiento' => null,
            ];
        }
    }

    // 4. FAQs de la plataforma en `chatbot_conocimiento` (solo si trata de test, sisvo o panel institucional)
    if ($pideTest || $pideSisvo || $role === 'institucion') {
        $stmt = $pdo->query("SELECT id, categoria, audiencia, pregunta, respuesta, palabras_clave, prioridad FROM chatbot_conocimiento WHERE activo = 1 ORDER BY prioridad DESC, id ASC LIMIT 1000");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $bestRow = null;
        $bestScore = 0.0;
        foreach ($rows as $row) {
            $aud = (string)($row['audiencia'] ?? 'todos');
            $resp = trim((string)($row['respuesta'] ?? ''));
            if ($resp === '' || !in_array($aud, ['todos', $role], true)) {
                continue;
            }
            $s = max(
                sisvo_score_texto($qNorm, $qTokens, (string)$row['pregunta']),
                sisvo_score_texto($qNorm, $qTokens, str_replace(',', ' ', (string)($row['palabras_clave'] ?? '')))
            );
            if ($s > $bestScore) {
                $bestScore = $s;
                $bestRow = $row;
            }
        }

        if ($bestRow && $bestScore >= 0.72) {
            return [
                'reply' => mb_substr((string)$bestRow['respuesta'], 0, 5000),
                'source' => 'faq',
                'id_conocimiento' => (int)$bestRow['id'],
            ];
        }
    }

    // 5. Pregunta al azar o fuera del contenido de la plataforma -> Respuesta negativa clara
    return [
        'reply' => 'Lo siento, no puedo responder a esa pregunta. No tengo información sobre ese tema porque solo respondo consultas basadas en los contenidos de la plataforma SISVO (instituciones registradas, carreras, sedes, becas, convocatorias, anuncios y orientación vocacional).',
        'source' => 'fuera_de_contexto',
        'id_conocimiento' => null,
    ];
}

function sisvo_registrar_consulta(string $session, string $message, string $reply, string $source, string $motor, string $rolUsuario, ?int $idConocimiento = null): void
{
    try {
        $pdo = sisvov_db();
        $ci = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? ($_SESSION['usuario']['ci'] ?? null);
        $ciVal = ($ci !== null && trim((string)$ci) !== '') ? mb_substr((string)$ci, 0, 20) : null;
        $rolVal = ($rolUsuario !== '') ? mb_substr($rolUsuario, 0, 20) : null;

        try {
            $stmt = $pdo->prepare('INSERT INTO chatbot_consultas (session_id, ci_usuario, id_conocimiento, rol_usuario, mensaje, respuesta, fuente, motor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                mb_substr($session, 0, 64),
                $ciVal,
                $idConocimiento,
                $rolVal,
                mb_substr($message, 0, 500),
                mb_substr($reply, 0, 5000),
                mb_substr($source, 0, 40),
                mb_substr($motor, 0, 30),
            ]);
        } catch (PDOException $colEx) {
            $stmt = $pdo->prepare('INSERT INTO chatbot_consultas (session_id, ci_usuario, rol_usuario, mensaje, respuesta, fuente, motor) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                mb_substr($session, 0, 64),
                $ciVal,
                $rolVal,
                mb_substr($message, 0, 500),
                mb_substr($reply, 0, 5000),
                mb_substr($source, 0, 40),
                mb_substr($motor, 0, 30),
            ]);
        }
    } catch (Throwable $e) {
        error_log('SISVO Chat log: ' . $e->getMessage());
    }
}

try {
    $pdo = sisvov_db();
    $res = sisvo_motor_plataforma($pdo, $message, $userRole);
    $reply = $res['reply'];
    $source = $res['source'];
    $idConocimiento = $res['id_conocimiento'];
    $motor = 'mysql_plataforma';

    sisvo_registrar_consulta($session, $message, $reply, $source, $motor, $userRole, $idConocimiento);

    sisvov_json(200, [
        'status' => 'success',
        'reply' => $reply,
        'source' => $source,
        'engine' => $motor,
    ]);
} catch (Throwable $e) {
    error_log('SISVOV Chat: ' . $e->getMessage());
    sisvov_json(503, ['status' => 'error', 'message' => 'No se pudo conectar el chatbot. Revisa MySQL y la configuración local.']);
}
