<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

function configCorreo(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../../CONFIG/mail.php';
    }
    return $config;
}

function renderizarCorreo(string $vista, array $datos = []): string
{
    $archivo = __DIR__ . '/../../VIEWS/EMAILS/' . $vista . '.php';
    extract($datos);
    ob_start();
    require $archivo;
    return ob_get_clean();
}

function enviarCorreo(string $email, string $nombre, string $asunto, string $cuerpoHtml): bool
{
    $cfg  = configCorreo();
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $cfg['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['usuario'];
        $mail->Password   = $cfg['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $cfg['puerto'];
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($cfg['usuario'], $cfg['remitente_nombre']);
        $mail->addAddress($email, $nombre);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpoHtml;
        $mail->AltBody = trim(html_entity_decode(strip_tags($cuerpoHtml)));

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[SISVO] Fallo al enviar correo a ' . $email . ': ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Envía un correo a múltiples destinatarios usando BCC en lotes para evitar múltiples conexiones SMTP.
 * @param array<int, array{correo: string, nombre?: string}> $destinatarios
 */
function enviarCorreoMasivo(array $destinatarios, string $asunto, string $cuerpoHtml, int $tamanoLote = 40): int
{
    $validos = [];
    foreach ($destinatarios as $d) {
        $correo = trim((string)($d['correo'] ?? ''));
        if ($correo !== '' && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $validos[$correo] = trim((string)($d['nombre'] ?? ''));
        }
    }
    if (!$validos) {
        return 0;
    }

    $cfg = configCorreo();
    $enviados = 0;
    $lotes = array_chunk($validos, max(1, $tamanoLote), true);

    foreach ($lotes as $lote) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $cfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $cfg['usuario'];
            $mail->Password   = $cfg['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $cfg['puerto'];
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 15;

            $mail->setFrom($cfg['usuario'], $cfg['remitente_nombre']);
            $mail->addAddress($cfg['usuario'], $cfg['remitente_nombre']);
            foreach ($lote as $correo => $nombre) {
                $mail->addBCC($correo, $nombre);
            }

            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body    = $cuerpoHtml;
            $mail->AltBody = trim(html_entity_decode(strip_tags($cuerpoHtml)));

            $mail->send();
            $enviados += count($lote);
        } catch (Exception $e) {
            error_log('[SISVO] Fallo al enviar correo masivo: ' . $mail->ErrorInfo);
        }
    }

    return $enviados;
}
