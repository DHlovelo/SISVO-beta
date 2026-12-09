<?php
$tipoLabel   = (string) ($tipoLabel ?? 'Novedad');
$icono       = (string) ($icono ?? '🔔');
$titulo      = (string) ($titulo ?? '');
$institucion = (string) ($institucion ?? 'Institución en SISVO');
$detalle     = (string) ($detalle ?? '');
$fechaCierre = (string) ($fechaCierre ?? '');
$urlDestino  = (string) ($urlDestino ?? 'http://localhost/SISVOX/inicio_estudiante');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva <?= htmlspecialchars($tipoLabel) ?> en SISVO</title>
</head>
<body style="margin:0; padding:0; background-color:#f6f8fc;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f6f8fc;">
<tr>
<td align="center" style="padding:32px 16px;">

    <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0"
           style="width:100%; max-width:560px; background-color:#ffffff; border-radius:20px; border:1px solid #e5e7eb; overflow:hidden;">

        <tr>
            <td align="center" bgcolor="#2563eb"
                style="background-color:#2563eb; background-image:linear-gradient(135deg,#2563eb,#06b6d4); padding:34px 24px;">
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:34px; font-weight:800; letter-spacing:3px; color:#ffffff; line-height:1;">
                    SISVO
                </div>
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#e0f2fe; margin-top:8px;">
                    <?= $icono ?> Nueva <?= htmlspecialchars($tipoLabel) ?> disponible en la plataforma
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:32px 32px 16px 32px; font-family:'Segoe UI',Arial,sans-serif; color:#1f2937;">
                <div style="display:inline-block; padding:4px 12px; border-radius:999px; background-color:#eff6ff; color:#1d4ed8; font-size:12px; font-weight:700; text-transform:uppercase; margin-bottom:14px;">
                    <?= htmlspecialchars($tipoLabel) ?>
                </div>
                <div style="font-size:22px; font-weight:800; color:#111827; margin-bottom:10px; line-height:1.3;">
                    <?= htmlspecialchars($titulo) ?>
                </div>
                <p style="font-size:14.5px; line-height:1.6; margin:0 0 14px 0; color:#4b5563;">
                    Publicado por: <strong style="color:#111827;"><?= htmlspecialchars($institucion) ?></strong>
                </p>

                <?php if ($detalle !== ''): ?>
                    <div style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:12px; padding:14px 16px; margin-bottom:16px; font-size:14.5px; line-height:1.6; color:#374151;">
                        <?= nl2br(htmlspecialchars($detalle)) ?>
                    </div>
                <?php endif; ?>

                <?php if ($fechaCierre !== ''): ?>
                    <p style="font-size:14px; color:#b45309; background-color:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:10px 14px; margin:0 0 12px 0;">
                        📅 <strong>Fecha límite de cierre:</strong> <?= htmlspecialchars($fechaCierre) ?>
                    </p>
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:8px 32px 32px 32px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                    <tr>
                        <td align="center" bgcolor="#2563eb" style="border-radius:999px; background-color:#2563eb;">
                            <a href="<?= htmlspecialchars($urlDestino) ?>"
                               style="display:inline-block; padding:14px 34px; font-family:'Segoe UI',Arial,sans-serif; font-size:15px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:999px;">
                                Ver en SISVO &rarr;
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:18px 32px 24px 32px; border-top:1px solid #e5e7eb; font-family:'Segoe UI',Arial,sans-serif; font-size:12px; line-height:1.6; color:#9ca3af;">
                Recibes este correo porque tienes una cuenta registrada en SISVO.<br>
                © SISVO · Sistema de Orientación Vocacional
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>
