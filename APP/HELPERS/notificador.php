<?php

require_once __DIR__ . '/mailer.php';

function sisvo_asegurar_tabla_notificaciones(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS notificaciones_enviadas (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        tipo_entidad VARCHAR(30) NOT NULL,
        id_entidad INT UNSIGNED NOT NULL,
        tipo_evento VARCHAR(30) NOT NULL DEFAULT 'por_caducar',
        fecha_envio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_notif (tipo_entidad, id_entidad, tipo_evento)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function sisvo_usuarios_notificables(PDO $pdo): array
{
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM nuevo_usu")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('nombre', $cols, true)) {
            $nombreExpr = "TRIM(CONCAT_WS(' ', nombre, NULLIF(apellido_paterno, ''), NULLIF(apellido_materno, ''))) AS nombre";
        } elseif (in_array('nombre_c_usu', $cols, true)) {
            $nombreExpr = "nombre_c_usu AS nombre";
        } else {
            $nombreExpr = "'Usuario' AS nombre";
        }

        $conds = ["rol = 'usuario'", "correo IS NOT NULL", "correo <> ''"];
        if (in_array('activo', $cols, true)) {
            $conds[] = 'activo = 1';
        }
        if (in_array('email_verificado', $cols, true)) {
            $conds[] = 'email_verificado = 1';
        }
        $sql = "SELECT {$nombreExpr}, correo FROM nuevo_usu WHERE " . implode(' AND ', $conds);
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (Throwable $e) {
        error_log('[SISVO Notificador usuarios] ' . $e->getMessage());
        return [];
    }
}

function sisvo_nombre_institucion(PDO $pdo, string $ciUsu): string
{
    try {
        $stmt = $pdo->prepare("SELECT nombre_institucion FROM instituciones WHERE CI_usu = ? LIMIT 1");
        $stmt->execute([$ciUsu]);
        $nombre = $stmt->fetchColumn();
        if (is_string($nombre) && trim($nombre) !== '') {
            return trim($nombre);
        }

        $cols = $pdo->query("SHOW COLUMNS FROM nuevo_usu")->fetchAll(PDO::FETCH_COLUMN);
        $colNom = in_array('nombre', $cols, true) ? 'nombre' : (in_array('nombre_c_usu', $cols, true) ? 'nombre_c_usu' : null);
        if ($colNom !== null) {
            $stmtU = $pdo->prepare("SELECT {$colNom} FROM nuevo_usu WHERE CI_usu = ? LIMIT 1");
            $stmtU->execute([$ciUsu]);
            $nomU = $stmtU->fetchColumn();
            if (is_string($nomU) && trim($nomU) !== '') {
                return trim($nomU);
            }
        }
    } catch (Throwable $e) {
        // fallback abajo
    }
    return 'Institución en SISVO';
}

function notificarNuevaPublicacion(
    PDO $pdo,
    string $tipo,
    string $ciInstitucion,
    string $titulo,
    string $detalle = '',
    string $fechaCierre = ''
): int {
    try {
        $destinatarios = sisvo_usuarios_notificables($pdo);
        if (!$destinatarios) {
            return 0;
        }

        $cfg = configCorreo();
        $baseUrl = rtrim((string)($cfg['base_url'] ?? 'http://localhost/SISVOX'), '/');

        $mapa = [
            'beca'         => ['label' => 'Beca',         'icono' => '💰', 'ruta' => '/becas'],
            'convocatoria' => ['label' => 'Convocatoria', 'icono' => '📢', 'ruta' => '/convocatorias'],
            'carrera'      => ['label' => 'Carrera',      'icono' => '🎓', 'ruta' => '/carreras'],
            'anuncio'      => ['label' => 'Publicación',  'icono' => '📰', 'ruta' => '/instituciones'],
            'sede'         => ['label' => 'Sede',         'icono' => '📍', 'ruta' => '/instituciones'],
        ];
        $meta = $mapa[$tipo] ?? ['label' => 'Novedad', 'icono' => '🔔', 'ruta' => '/inicio_estudiante'];

        $institucionNombre = sisvo_nombre_institucion($pdo, $ciInstitucion);
        $asunto = "{$meta['icono']} Nueva {$meta['label']} en SISVO: {$titulo}";

        $cuerpoHtml = renderizarCorreo('notificacion_publicacion', [
            'tipoLabel'   => $meta['label'],
            'icono'       => $meta['icono'],
            'titulo'      => $titulo,
            'institucion' => $institucionNombre,
            'detalle'     => $detalle,
            'fechaCierre' => $fechaCierre,
            'urlDestino'  => $baseUrl . $meta['ruta'],
        ]);

        return enviarCorreoMasivo($destinatarios, $asunto, $cuerpoHtml);
    } catch (Throwable $e) {
        error_log('[SISVO Notificador publicacion] ' . $e->getMessage());
        return 0;
    }
}

function verificarYNotificarPorCaducar(PDO $pdo, int $diasAnticipacion = 5): int
{
    try {
        sisvo_asegurar_tabla_notificaciones($pdo);
        $dias = max(1, $diasAnticipacion);

        $becaActivo = in_array('activo', $pdo->query("SHOW COLUMNS FROM becas")->fetchAll(PDO::FETCH_COLUMN), true)
            ? 'AND b.activo = 1' : '';
        $convActivo = in_array('activo', $pdo->query("SHOW COLUMNS FROM convocatorias")->fetchAll(PDO::FETCH_COLUMN), true)
            ? 'AND c.activo = 1' : '';

        $sqlBecas = "
            SELECT b.id, b.titulo, b.fecha_cierre,
                   DATEDIFF(b.fecha_cierre, CURDATE()) AS dias_restantes,
                   COALESCE(i.nombre_institucion, 'Institución en SISVO') AS institucion
            FROM becas b
            LEFT JOIN instituciones i ON b.CI_usu = i.CI_usu
            LEFT JOIN notificaciones_enviadas n
                   ON n.tipo_entidad = 'beca' AND n.id_entidad = b.id AND n.tipo_evento = 'por_caducar'
            WHERE n.id IS NULL
              {$becaActivo}
              AND b.fecha_cierre BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL {$dias} DAY)
            ORDER BY b.fecha_cierre ASC
        ";
        $becasPorCaducar = $pdo->query($sqlBecas)->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $sqlConvs = "
            SELECT c.id, c.titulo, c.fecha_cierre,
                   DATEDIFF(c.fecha_cierre, CURDATE()) AS dias_restantes,
                   COALESCE(i.nombre_institucion, 'Institución en SISVO') AS institucion
            FROM convocatorias c
            LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
            LEFT JOIN notificaciones_enviadas n
                   ON n.tipo_entidad = 'convocatoria' AND n.id_entidad = c.id AND n.tipo_evento = 'por_caducar'
            WHERE n.id IS NULL
              {$convActivo}
              AND c.fecha_cierre BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL {$dias} DAY)
            ORDER BY c.fecha_cierre ASC
        ";
        $convsPorCaducar = $pdo->query($sqlConvs)->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $items = [];
        $registrar = [];

        foreach ($becasPorCaducar as $b) {
            $items[] = [
                'tipo_label'     => 'Beca',
                'institucion'    => $b['institucion'],
                'titulo'         => $b['titulo'],
                'fecha_cierre'   => $b['fecha_cierre'],
                'dias_restantes' => (int)$b['dias_restantes'],
            ];
            $registrar[] = ['beca', (int)$b['id']];
        }
        foreach ($convsPorCaducar as $c) {
            $items[] = [
                'tipo_label'     => 'Convocatoria',
                'institucion'    => $c['institucion'],
                'titulo'         => $c['titulo'],
                'fecha_cierre'   => $c['fecha_cierre'],
                'dias_restantes' => (int)$c['dias_restantes'],
            ];
            $registrar[] = ['convocatoria', (int)$c['id']];
        }

        if (!$items) {
            return 0;
        }

        $destinatarios = sisvo_usuarios_notificables($pdo);
        if (!$destinatarios) {
            return 0;
        }

        $cfg = configCorreo();
        $baseUrl = rtrim((string)($cfg['base_url'] ?? 'http://localhost/SISVOX'), '/');
        $cantidad = count($items);
        $asunto = "⏳ {$cantidad} publicación(es) por caducar pronto en SISVO";
        $cuerpoHtml = renderizarCorreo('notificacion_caducidad', [
            'items'     => $items,
            'urlPortal' => $baseUrl . '/convocatorias',
        ]);
        $enviados = enviarCorreoMasivo($destinatarios, $asunto, $cuerpoHtml);

        if ($enviados > 0) {
            $stmtIns = $pdo->prepare("INSERT IGNORE INTO notificaciones_enviadas (tipo_entidad, id_entidad, tipo_evento) VALUES (?, ?, 'por_caducar')");
            foreach ($registrar as [$tipoEnt, $idEnt]) {
                $stmtIns->execute([$tipoEnt, $idEnt]);
            }
        }

        return $enviados;
    } catch (Throwable $e) {
        error_log('[SISVO Notificador caducidad] ' . $e->getMessage());
        return 0;
    }
}

function sisvo_disparar_caducidad_automatica(PDO $pdo): void
{
    $lockFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sisvo_caducidad_last_check.txt';
    $ahora = time();
    $intervalo = 6 * 3600; // 6 horas

    if (is_file($lockFile)) {
        $ultimo = (int) @file_get_contents($lockFile);
        if (($ahora - $ultimo) < $intervalo) {
            return;
        }
    }

    register_shutdown_function(static function () use ($pdo, $lockFile, $ahora): void {
        if (function_exists('fastcgi_finish_request')) {
            @fastcgi_finish_request();
        }
        verificarYNotificarPorCaducar($pdo, 5);
        @file_put_contents($lockFile, (string) $ahora, LOCK_EX);
    });
}
