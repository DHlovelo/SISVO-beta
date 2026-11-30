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

$history = [];
if (isset($input['history']) && is_array($input['history'])) {
    foreach (array_slice($input['history'], -6) as $entry) {
        if (!is_array($entry)) {
            continue;
        }
        $role = (string)($entry['role'] ?? '');
        $content = trim((string)($entry['content'] ?? ''));
        if (in_array($role, ['user', 'assistant'], true) && $content !== '') {
            $history[] = ['role' => $role, 'content' => mb_substr($content, 0, 600)];
        }
    }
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
        'necesito' => true, 'tener' => true, 'tiene' => true, 'donde' => true, 'desde' => true, 'esta' => true,
        'este' => true, 'esto' => true, 'mis' => true, 'tus' => true, 'mas' => true, 'porfavor' => true,
        'dime' => true, 'informacion' => true, 'toda' => true, 'todo' => true, 'general' => true,
        'opciones' => true, 'resumen' => true, 'sisvo' => true,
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

function sisvo_llamar_gemini(string $apiKey, string $system, string $userMsg): ?string
{
    if ($apiKey === '' || !extension_loaded('curl')) {
        return null;
    }
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . rawurlencode($apiKey);
    $body = json_encode([
        'systemInstruction' => ['parts' => [['text' => $system]]],
        'contents' => [['role' => 'user', 'parts' => [['text' => $userMsg]]]],
        'generationConfig' => ['temperature' => 0.2, 'maxOutputTokens' => 850],
    ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 20,
    ]);
    $raw = curl_exec($curl);
    $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($raw === false || $code < 200 || $code >= 300) {
        return null;
    }
    $json = json_decode($raw, true);
    $parts = $json['candidates'][0]['content']['parts'] ?? [];
    $text = '';
    foreach ($parts as $p) {
        if (is_string($p['text'] ?? null)) {
            $text .= $p['text'];
        }
    }
    $text = trim($text);
    return $text !== '' ? mb_substr($text, 0, 5000) : null;
}

/**
 * Replica la lógica de N8N (1).json sobre `chatbot_conocimiento` cuando n8n no está iniciado.
 * @return array{reply: string, source: string, id_conocimiento: ?int}
 */
function sisvo_motor_conocimiento(PDO $pdo, string $message, string $role, string $geminiKey = ''): array
{
    $stmt = $pdo->query("SELECT id, codigo, categoria, audiencia, pregunta, respuesta, palabras_clave, prioridad FROM chatbot_conocimiento WHERE activo = 1 ORDER BY prioridad DESC, id ASC LIMIT 1000");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $aliases = [
        'universidad mayor de san andres' => 'umsa',
        'universidad publica de el alto' => 'upea',
        'universidad publica del alto' => 'upea',
        'universidad catolica boliviana' => 'ucb',
        'universidad franz tamayo' => 'unifranz',
        'escuela militar de ingenieria' => 'emi',
        'universidad salesiana de bolivia' => 'usb',
        'universidad tecnologica boliviana' => 'utb',
        'universidad de aquino bolivia' => 'udabol',
        'universidad tecnica privada cosmos' => 'unitepc',
        'universidad san francisco de asis' => 'usfa',
    ];

    $q = sisvo_norm($message);
    $q = preg_replace('/\bunibersidades?\b/', 'universidades', $q) ?? $q;
    $q = preg_replace('/\bunibersidad\b/', 'universidad', $q) ?? $q;
    $qt = sisvo_tokens($q);

    $canon = $q;
    foreach ($aliases as $name => $alias) {
        $canon = preg_replace('/\b' . preg_quote($name, '/') . '\b/', $alias, $canon) ?? $canon;
    }

    $knownEntity = (bool)preg_match('/\b(umsa|upea|ucb|unifranz|emi|usb|utb|udabol|unitepc|usfa)\b/', $canon);
    $detail = $knownEntity || (bool)preg_match('/\b(costo|costos|precio|precios|requisito|requisitos|direccion|ubicacion|telefono|duracion|inscripcion|admision|fecha|plazo|sede)\b/', $q);

    $topics = ($role === 'institucion')
        ? [
            ['panel', ['institucion panel', 'asistente institucional', 'institucion']],
            ['carreras', ['carrera']],
            ['sedes', ['sede']],
            ['becas', ['beca']],
            ['convocatorias', ['convocatoria']],
            ['cuenta', ['cuenta', 'anuncio', 'afiche']],
        ]
        : [
            ['universidades', ['universidad', 'institucion', 'directorio']],
            ['institutos', ['instituto']],
            ['carreras', ['carrera', 'oferta']],
            ['becas', ['beca']],
            ['convocatorias', ['convocatoria']],
            ['test', ['test', 'vocacional', 'mbti']],
            ['ayuda', ['ayuda', 'asistente', 'sisvo']],
        ];

    $topic = null;
    foreach ($topics as [$key, $words]) {
        foreach ($words as $w) {
            if (str_contains($q, $w)) {
                $topic = $key;
                break 2;
            }
        }
    }

    $broad = $topic !== null && !$detail && (count($qt) <= 3 || (bool)preg_match('/\b(toda|todo|general|informacion|resumen|opciones|explicame)\b/', $q));

    $qset = $qt;
    $overlap = static function (array $a, array $b): float {
        if (!$a || !$b) {
            return 0.0;
        }
        $common = count(array_intersect($a, $b));
        return $common / max(1, min(count($a), count($b)));
    };

    $ranked = [];
    foreach ($rows as $row) {
        $aud = (string)($row['audiencia'] ?? 'todos');
        $resp = trim((string)($row['respuesta'] ?? ''));
        if ($resp === '' || !in_array($aud, ['todos', $role], true)) {
            continue;
        }
        $question = sisvo_norm((string)$row['pregunta']);
        if ($q === $question) {
            $s = 1.5;
        } else {
            $fset = sisvo_tokens((string)$row['pregunta']);
            $kw = sisvo_tokens(str_replace(',', ' ', (string)($row['palabras_clave'] ?? '')));
            $s = max($overlap($qset, $fset) * 0.78, $overlap($qset, $kw) * 0.92);
        }
        $row['score'] = $s;
        $row['cat'] = sisvo_norm((string)($row['categoria'] ?? ''));
        $ranked[] = $row;
    }

    usort($ranked, static function ($a, $b) {
        if (abs($b['score'] - $a['score']) > 0.0001) {
            return $b['score'] <=> $a['score'];
        }
        return (int)($b['prioridad'] ?? 0) <=> (int)($a['prioridad'] ?? 0);
    });

    $top = $ranked[0] ?? null;
    $second = $ranked[1] ?? null;
    $ambiguous = $top && $second
        && $top['score'] < 1.3
        && ($top['score'] - $second['score']) < 0.04
        && $top['respuesta'] !== $second['respuesta'];

    if (!$broad && $top && $top['score'] >= 0.78 && !$ambiguous) {
        return [
            'reply' => mb_substr((string)$top['respuesta'], 0, 5000),
            'source' => 'faq',
            'id_conocimiento' => (int)$top['id'],
        ];
    }

    $categoryMatch = static function (array $row) use ($topic): bool {
        if ($topic === null) {
            return false;
        }
        if ($topic === 'universidades') {
            return (bool)preg_match('/universidad|institucion|instituto|directorio/', $row['cat']);
        }
        if ($topic === 'ayuda') {
            return (bool)preg_match('/asistente|navegacion|sisvo|privacidad|cuenta|acceso/', $row['cat']);
        }
        if ($topic === 'panel') {
            return (bool)preg_match('/panel|institucion/', $row['cat']);
        }
        $prefix = substr($topic, 0, -1);
        return str_contains($row['cat'], $prefix) || str_contains($row['cat'], $topic);
    };

    $contextRows = $broad
        ? array_values(array_filter($ranked, static fn($r) => $categoryMatch($r) || $r['score'] >= 0.14))
        : array_slice(array_values(array_filter($ranked, static fn($r) => $r['score'] >= 0.18)), 0, 8);

    if ($geminiKey !== '') {
        $selected = array_slice($contextRows, 0, 12);
        $contextText = implode("\n---\n", array_map(
            static fn($r) => "Tema: {$r['categoria']}\nPregunta: {$r['pregunta']}\nInformación SISVO: {$r['respuesta']}",
            $selected
        ));
        $persona = ($role === 'institucion')
            ? 'Eres el Asistente Institucional de SISVO. Ayudas a las instituciones a usar su panel: carreras, sedes, becas, convocatorias, perfil y anuncios.'
            : 'Eres el Asistente SISVO para estudiantes. Orientas sobre carreras, universidades, institutos, becas, convocatorias y test vocacional.';
        $system = "{$persona}\nResponde en español claro, amable y usando únicamente los datos proporcionados.\n\nDATOS DE SISVO:\n" . ($contextText !== '' ? $contextText : 'Sin registros específicos.');
        $aiReply = sisvo_llamar_gemini($geminiKey, $system, $message);
        if ($aiReply !== null) {
            return [
                'reply' => $aiReply,
                'source' => 'ia',
                'id_conocimiento' => null,
            ];
        }
    }

    if ($broad && $contextRows) {
        $lines = [];
        foreach (array_slice($contextRows, 0, 5) as $r) {
            $lines[] = "• {$r['pregunta']}: " . mb_substr(trim((string)$r['respuesta']), 0, 260);
        }
        return [
            'reply' => "Información verificada en SISVO sobre {$topic}:\n\n" . implode("\n\n", $lines),
            'source' => 'faq',
            'id_conocimiento' => (int)$contextRows[0]['id'],
        ];
    }

    if ($top && $top['score'] >= 0.45 && !$ambiguous) {
        return [
            'reply' => mb_substr((string)$top['respuesta'], 0, 5000),
            'source' => 'faq',
            'id_conocimiento' => (int)$top['id'],
        ];
    }

    $fallback = ($role === 'institucion')
        ? ($ambiguous
            ? 'Encontré varias opciones en tu panel institucional. ¿Consultas sobre Carreras, Sedes, Becas, Convocatorias o Mi Cuenta?'
            : 'Como Asistente Institucional de SISVO puedo ayudarte a publicar carreras, administrar sedes, lanzar becas, crear convocatorias o gestionar tu cuenta y anuncios.')
        : ($ambiguous
            ? 'Encontré varias respuestas posibles. ¿Puedes especificar la carrera, universidad o información que necesitas?'
            : 'No encontré una respuesta verificada exacta para esa consulta. Puedo orientarte sobre carreras, universidades e institutos, becas, convocatorias y el test vocacional MBTI de SISVO.');

    return [
        'reply' => $fallback,
        'source' => 'sin_verificar',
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
    $cfg = sisvov_config();
    $url = (string)($cfg['n8n_webhook_url'] ?? '');
    $headerName = (string)($cfg['n8n_header_name'] ?? '');
    $secret = (string)($cfg['n8n_header_secret'] ?? '');
    $geminiKey = trim((string)($cfg['gemini_api_key'] ?? ''));

    $reply = '';
    $source = 'sin_verificar';
    $motor = 'mysql_faq';
    $idConocimiento = null;

    if (extension_loaded('curl')
        && filter_var($url, FILTER_VALIDATE_URL)
        && preg_match('/^X-[A-Za-z0-9-]{3,50}$/', $headerName)
        && strlen($secret) >= 24 && !str_contains($secret, 'REEMPLAZAR')) {

        $payload = json_encode([
            'message' => $message,
            'session_id' => $session,
            'history' => $history,
            'user_role' => $userRole,
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                $headerName . ': ' . $secret,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        $rawResponse = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($rawResponse !== false && $httpCode >= 200 && $httpCode < 300) {
            $data = json_decode($rawResponse, true);
            if (is_array($data) && is_string($data['reply'] ?? null) && trim($data['reply']) !== '') {
                $reply = mb_substr(trim($data['reply']), 0, 5000);
                $source = in_array(($data['source'] ?? ''), ['faq', 'ia', 'sin_verificar', 'ia_no_disponible'], true)
                    ? $data['source']
                    : 'sin_verificar';
                $motor = 'n8n';
            }
        }
    }

    if ($reply === '') {
        $pdo = sisvov_db();
        $res = sisvo_motor_conocimiento($pdo, $message, $userRole, $geminiKey);
        $reply = $res['reply'];
        $source = $res['source'];
        $idConocimiento = $res['id_conocimiento'];
        $motor = ($source === 'ia') ? 'gemini_directo' : 'mysql_faq';
    }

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
