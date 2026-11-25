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

/**
 * Motor local de respaldo sobre chatbot_conocimiento (replica la lógica de N8N.json)
 * cuando el servicio externo de n8n no está iniciado.
 */
function sisvo_faq_normalize(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $map = [
        'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a',
        'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
        'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o',
        'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
        'ñ' => 'n',
    ];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', ' ', $text) ?? '';
    return trim(preg_replace('/\s+/', ' ', $text) ?? '');
}

function sisvo_faq_tokens(string $text): array
{
    static $aliases = [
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
    static $synonyms = [
        'carrera' => 'carreras', 'oferta' => 'carreras', 'ofrece' => 'ofrecer',
        'ofrecen' => 'ofrecer', 'ofertan' => 'ofrecer', 'ay' => 'hay', 'aver' => 'ver',
        'estudiar' => 'estudio', 'estudios' => 'estudio', 'ubicado' => 'ubicacion',
        'ubicada' => 'ubicacion', 'direccion' => 'ubicacion', 'donde' => 'ubicacion',
        'queda' => 'ubicacion', 'precio' => 'costo', 'precios' => 'costo',
        'costos' => 'costo', 'cuesta' => 'costo', 'becas' => 'beca',
        'requisito' => 'requisitos', 'grasias' => 'gracias', 'ola' => 'hola',
        'vocasion' => 'vocacion', 'sisvov' => 'sisvo',
    ];
    static $ignored = [
        'que' => true, 'como' => true, 'cual' => true, 'cuales' => true, 'el' => true, 'la' => true,
        'los' => true, 'las' => true, 'de' => true, 'del' => true, 'en' => true, 'un' => true, 'una' => true,
        'unos' => true, 'unas' => true, 'para' => true, 'por' => true, 'con' => true, 'al' => true,
        'sobre' => true, 'puedo' => true, 'puede' => true, 'quiero' => true, 'necesito' => true,
        'saber' => true, 'tiene' => true, 'tienen' => true, 'hay' => true, 'son' => true, 'es' => true,
        'esta' => true, 'este' => true, 'esto' => true, 'me' => true, 'mi' => true, 'tu' => true,
        'su' => true, 'se' => true, 'favor' => true, 'porfavor' => true, 'podria' => true,
        'podrias' => true, 'dime' => true, 'informacion' => true, 'acerca' => true,
        'ofrecer' => true, 'ver' => true,
    ];

    $result = sisvo_faq_normalize($text);
    foreach ($aliases as $name => $alias) {
        $result = preg_replace('/\b' . preg_quote($name, '/') . '\b/', $alias, $result) ?? $result;
    }

    $parts = explode(' ', $result);
    $out = [];
    foreach ($parts as $w) {
        $w = $synonyms[$w] ?? $w;
        if ($w !== '' && !isset($ignored[$w])) {
            $out[$w] = true;
        }
    }
    return array_keys($out);
}

function sisvo_faq_similarity(array $a, array $b, array $institutions): float
{
    if (!$a || !$b) {
        return 0.0;
    }
    $used = [];
    $matches = 0.0;
    foreach ($a as $word) {
        $best = 0.0;
        $bestIdx = -1;
        foreach ($b as $j => $cand) {
            if (isset($used[$j])) {
                continue;
            }
            $word = (string) $word;
            $cand = (string) $cand;
            $val = 0.0;
            if ($word === $cand) {
                $val = 1.0;
            } elseif (!isset($institutions[$word]) && !isset($institutions[$cand]) && min(strlen($word), strlen($cand)) >= 5) {
                $d = levenshtein($word, $cand);
                if ($d === 1) {
                    $val = 0.85;
                } elseif ($d === 2 && min(strlen($word), strlen($cand)) >= 8) {
                    $val = 0.70;
                }
            }
            if ($val > $best) {
                $best = $val;
                $bestIdx = $j;
            }
        }
        if ($bestIdx >= 0) {
            $used[$bestIdx] = true;
            $matches += $best;
        }
    }
    return (2.0 * $matches) / (count($a) + count($b));
}

function sisvo_buscar_faq_mysql(PDO $pdo, string $message, string $rolUsuario = ''): array
{
    $stmt = $pdo->query("SELECT id, categoria, audiencia, pregunta, respuesta, palabras_clave, prioridad FROM chatbot_conocimiento WHERE activo = 1 ORDER BY prioridad DESC, id ASC LIMIT 1000");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $institutions = array_flip(['umsa', 'upea', 'ucb', 'unifranz', 'emi', 'usb', 'utb', 'udabol', 'unitepc', 'usfa']);
    $esInst = ($rolUsuario === 'institucion');

    $msgNorm = sisvo_faq_normalize($message);
    $qTokens = sisvo_faq_tokens($message);
    $qCanon = implode(' ', $qTokens);
    $reqInst = array_values(array_filter($qTokens, fn($w) => isset($institutions[$w])));

    $ranked = [];
    foreach ($rows as $row) {
        $aud = (string)($row['audiencia'] ?? 'todos');
        if (!$esInst && $aud === 'institucion') {
            continue;
        }
        $resp = trim((string)($row['respuesta'] ?? ''));
        if ($resp === '') {
            continue;
        }
        $faqTokens = sisvo_faq_tokens((string)$row['pregunta']);
        $faqCanon = implode(' ', $faqTokens);
        $kwGroups = [];
        $rowWords = array_flip($faqTokens);
        foreach (explode(',', (string)($row['palabras_clave'] ?? '')) as $kw) {
            $kt = sisvo_faq_tokens($kw);
            if ($kt) {
                $kwGroups[] = $kt;
                foreach ($kt as $w) {
                    $rowWords[$w] = true;
                }
            }
        }

        $skip = false;
        foreach ($reqInst as $inst) {
            if (!isset($rowWords[$inst])) {
                $skip = true;
                break;
            }
        }
        if ($skip) {
            continue;
        }

        if ($msgNorm === sisvo_faq_normalize((string)$row['pregunta'])) {
            $score = 1.5;
        } elseif ($qCanon !== '' && $qCanon === $faqCanon) {
            $score = 1.3;
        } else {
            $score = sisvo_faq_similarity($qTokens, $faqTokens, $institutions);
            foreach ($kwGroups as $kt) {
                $score = max($score, sisvo_faq_similarity($qTokens, $kt, $institutions) * 0.95);
            }
        }

        if ($esInst && $aud === 'institucion' && $score >= 0.45) {
            $score += 0.12;
        }

        $ranked[] = [
            'score' => $score,
            'prioridad' => (int)($row['prioridad'] ?? 0),
            'respuesta' => $resp,
        ];
    }

    usort($ranked, function ($a, $b) {
        if (abs($b['score'] - $a['score']) > 0.0001) {
            return $b['score'] <=> $a['score'];
        }
        return $b['prioridad'] <=> $a['prioridad'];
    });

    $top = $ranked[0] ?? null;
    $second = $ranked[1] ?? null;
    $ambiguous = $top && $second
        && $top['score'] < 1.3
        && ($top['score'] - $second['score']) < 0.04
        && $top['respuesta'] !== $second['respuesta'];

    if ($top && $top['score'] >= 0.72 && !$ambiguous) {
        return ['reply' => $top['respuesta'], 'source' => 'faq'];
    }

    if ($esInst) {
        $fallback = $ambiguous
            ? 'Encontré varias opciones para tu institución. ¿Te refieres a Carreras, Sedes, Becas, Convocatorias o Mi Cuenta?'
            : 'Como Asistente Institucional de SISVO puedo ayudarte a publicar carreras, registrar sedes, lanzar becas, crear convocatorias o subir anuncios y afiches. ¿Qué módulo deseas gestionar?';
    } else {
        $fallback = $ambiguous
            ? 'Encontré varias respuestas posibles. ¿Puedes especificar la carrera, universidad o información que necesitas?'
            : 'No encontré una respuesta verificada para esa pregunta. Puedo orientarte sobre carreras, universidades, institutos, becas y el test vocacional de SISVO. ¿Puedes darme más detalles?';
    }

    return ['reply' => $fallback, 'source' => 'sin_verificar'];
}

function sisvo_registrar_consulta(string $session, string $message, string $reply, string $source, string $motor, string $rolUsuario = ''): void
{
    try {
        $pdo = sisvov_db();
        $ci = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? ($_SESSION['usuario']['ci'] ?? null);
        try {
            $stmt = $pdo->prepare('INSERT INTO chatbot_consultas (session_id, ci_usuario, rol_usuario, mensaje, respuesta, fuente, motor) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                mb_substr($session, 0, 64),
                $ci !== null && trim((string)$ci) !== '' ? mb_substr((string)$ci, 0, 20) : null,
                $rolUsuario !== '' ? mb_substr($rolUsuario, 0, 20) : null,
                mb_substr($message, 0, 500),
                mb_substr($reply, 0, 2000),
                mb_substr($source, 0, 40),
                mb_substr($motor, 0, 30),
            ]);
        } catch (PDOException $colEx) {
            $stmt = $pdo->prepare('INSERT INTO chatbot_consultas (session_id, ci_usuario, mensaje, respuesta, fuente, motor) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                mb_substr($session, 0, 64),
                $ci !== null && trim((string)$ci) !== '' ? mb_substr((string)$ci, 0, 20) : null,
                mb_substr($message, 0, 500),
                mb_substr($reply, 0, 2000),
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
    $rolUsuario = (string)($_SESSION['user_rol'] ?? $_SESSION['rol'] ?? ($_SESSION['usuario']['rol'] ?? ''));

    $reply = '';
    $source = 'sin_verificar';
    $motor = 'mysql_faq';

    // 1. Intentar conectar primero con n8n si está configurado y cURL está disponible
    if (extension_loaded('curl')
        && filter_var($url, FILTER_VALIDATE_URL)
        && preg_match('/^X-[A-Za-z0-9-]{3,50}$/', $headerName)
        && strlen($secret) >= 24 && !str_contains($secret, 'REEMPLAZAR')) {

        $payload = json_encode([
            'message' => $message,
            'session_id' => $session,
            'history' => $history,
            'user_role' => $rolUsuario,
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
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        $rawResponse = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($rawResponse !== false && $httpCode >= 200 && $httpCode < 300) {
            $data = json_decode($rawResponse, true);
            if (is_array($data) && is_string($data['reply'] ?? null) && trim($data['reply']) !== '') {
                $reply = mb_substr(trim($data['reply']), 0, 2000);
                $source = in_array(($data['source'] ?? ''), ['faq', 'ia', 'sin_verificar', 'ia_no_disponible'], true)
                    ? $data['source']
                    : 'sin_verificar';
                $motor = 'n8n';
            }
        }
    }

    // 2. Respaldo automático con MySQL (chatbot_conocimiento) si n8n no respondió
    if ($reply === '') {
        $pdo = sisvov_db();
        $res = sisvo_buscar_faq_mysql($pdo, $message, $rolUsuario);
        $reply = mb_substr($res['reply'], 0, 2000);
        $source = $res['source'];
        $motor = 'mysql_faq';
    }

    sisvo_registrar_consulta($session, $message, $reply, $source, $motor, $rolUsuario);

    sisvov_json(200, [
        'status' => 'success',
        'reply' => $reply,
        'source' => $source,
        'engine' => $motor,
    ]);
} catch (Throwable $e) {
    error_log('SISVO Chat: ' . $e->getMessage());
    sisvov_json(503, ['status' => 'error', 'message' => 'No se pudo conectar el chatbot. Revisa MySQL y la configuración local.']);
}
