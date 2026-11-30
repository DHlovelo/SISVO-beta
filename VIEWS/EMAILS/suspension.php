<?php
/** @var string $nombre */
/** @var string $motivo */
/** @var string $duracionTexto */
/** @var string $hastaTexto */
/** @var string $urlApelacion */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso de suspensión de cuenta - SISVO</title>
</head>
<body style="margin:0; padding:0; background-color:#fffaf6;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffaf6;">
<tr>
<td align="center" style="padding:32px 16px;">

    <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0"
           style="width:100%; max-width:560px; background-color:#ffffff; border-radius:20px; border:1px solid #f0e4dc; overflow:hidden;">

        <tr>
            <td align="center" bgcolor="#dc2626"
                style="background-color:#dc2626; background-image:linear-gradient(150deg,#b91c1c,#f43f5e); padding:36px 24px;">
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:36px; font-weight:800; letter-spacing:3px; color:#ffffff; line-height:1;">
                    SISVO
                </div>
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#ffe4e6; margin-top:10px;">
                    Notificación de estado de cuenta
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:32px 36px 16px 36px; font-family:'Segoe UI',Arial,sans-serif; color:#2b2430;">
                <div style="font-size:22px; font-weight:800; color:#991b1b; margin-bottom:14px;">
                    Tu cuenta ha sido inhabilitada temporalmente
                </div>
                <p style="font-size:15px; line-height:1.6; margin:0 0 14px 0;">
                    Hola <strong><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></strong>,
                </p>
                <p style="font-size:15px; line-height:1.6; margin:0 0 18px 0; color:#4a4152;">
                    Un administrador de <strong>SISVO</strong> ha inhabilitado tu cuenta por el siguiente motivo:
                </p>

                <div style="background-color:#fef2f2; border:1px solid #fecaca; border-left:4px solid #dc2626; border-radius:10px; padding:14px 16px; margin-bottom:18px; font-size:14px; line-height:1.55; color:#7f1d1d;">
                    <strong>Motivo de inhabilitación:</strong><br>
                    <?= nl2br(htmlspecialchars($motivo, ENT_QUOTES, 'UTF-8')) ?>
                </div>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; margin-bottom:20px;">
                    <tr>
                        <td style="padding:14px 16px; font-family:'Segoe UI',Arial,sans-serif; font-size:14px; line-height:1.6; color:#334155;">
                            <div><strong>Duración:</strong> <?= htmlspecialchars($duracionTexto, ENT_QUOTES, 'UTF-8') ?></div>
                            <?php if ($hastaTexto !== ''): ?>
                                <div><strong>Fecha de reactivación automática:</strong> <?= htmlspecialchars($hastaTexto, ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <div style="font-size:14px; line-height:1.6; color:#4a4152; margin-bottom:10px;">
                    <strong>¿Qué necesitas para volver a habilitar tu cuenta?</strong>
                    <ul style="margin:8px 0 0 18px; padding:0;">
                        <?php if ($hastaTexto !== ''): ?>
                            <li style="margin-bottom:6px;">Esperar a que finalice el temporizador indicado; tu cuenta se <strong>reactivará automáticamente</strong> sin necesidad de realizar ningún trámite.</li>
                        <?php else: ?>
                            <li style="margin-bottom:6px;">Contactar con administración o enviar una apelación explicando tu caso para que revisen tu cuenta.</li>
                        <?php endif; ?>
                        <li>Si consideras que se trata de un error o deseas solicitar una revisión anticipada, puedes <strong>enviar una apelación</strong> desde el siguiente enlace usando tu cuenta suspendida.</li>
                    </ul>
                </div>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:12px 36px 32px 36px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                    <tr>
                        <td align="center" bgcolor="#2563eb" style="border-radius:999px; background-color:#2563eb;">
                            <a href="<?= htmlspecialchars($urlApelacion, ENT_QUOTES, 'UTF-8') ?>"
                               style="display:inline-block; padding:14px 34px; font-family:'Segoe UI',Arial,sans-serif; font-size:15px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:999px;">
                                Ver estado o enviar apelación
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding:16px 36px 24px 36px; border-top:1px solid #f0e4dc; font-family:'Segoe UI',Arial,sans-serif; font-size:12px; color:#8c8296; text-align:center;">
                Este es un mensaje automático generado por SISVO · Sistema de Orientación Vocacional.
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>
