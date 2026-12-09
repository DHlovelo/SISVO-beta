<?php
$aprobado = (bool) ($aprobado ?? false);
$urlLogin = $urlLogin ?? '/SISVOX/login';
$motivo   = $motivo ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $aprobado ? 'Cuenta aprobada' : 'Documentos rechazados' ?> - SISVO</title>
</head>
<body style="margin:0; padding:0; background-color:#fffaf6;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffaf6;">
<tr>
<td align="center" style="padding:32px 16px;">

    <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0"
           style="width:100%; max-width:560px; background-color:#ffffff; border-radius:20px; border:1px solid #f0e4dc; overflow:hidden;">

        <tr>
            <td align="center" bgcolor="<?= $aprobado ? '#059669' : '#be123c' ?>"
                style="background-color:<?= $aprobado ? '#059669' : '#be123c' ?>; padding:38px 24px;">
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:38px; font-weight:800; letter-spacing:3px; color:#ffffff; line-height:1;">
                    SISVO
                </div>
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#f8fafc; margin-top:10px;">
                    <?= $aprobado ? 'Verificación Aprobada' : 'Verificación Rechazada' ?>
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:36px 36px 12px 36px; font-family:'Segoe UI',Arial,sans-serif; color:#2b2430;">
                <div style="font-size:23px; font-weight:800; color:#1f1a24; margin-bottom:16px;">
                    <?= $aprobado ? '¡Tu cuenta ha sido aprobada! ✅' : 'Documentos no aprobados ❌' ?>
                </div>
                <p style="font-size:16px; line-height:1.6; margin:0 0 12px 0;">
                    Hola <strong><?= htmlspecialchars($nombre) ?></strong>,
                </p>
                <?php if ($aprobado): ?>
                    <p style="font-size:15.5px; line-height:1.6; margin:0 0 18px 0; color:#4a4152;">
                        Un administrador revisó tus documentos y <strong>aprobó tu solicitud</strong> en SISVO.
                        Ya puedes iniciar sesión normalmente con tu correo y contraseña.
                    </p>
                <?php else: ?>
                    <p style="font-size:15.5px; line-height:1.6; margin:0 0 16px 0; color:#4a4152;">
                        Un administrador revisó los documentos enviados y determinó que <strong>no cumplen con los requisitos</strong> para aprobar la cuenta.
                    </p>
                    <?php if ($motivo !== ''): ?>
                        <div style="background-color:#fff1f2; border:1px solid #fecdd3; border-radius:12px; padding:14px 18px; margin-bottom:16px; font-size:14px; color:#9f1239;">
                            <strong>Motivo:</strong> <?= htmlspecialchars($motivo) ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>

        <?php if ($aprobado): ?>
        <tr>
            <td align="center" style="padding:12px 36px 28px 36px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                    <tr>
                        <td align="center" bgcolor="#059669" style="border-radius:999px; background-color:#059669;">
                            <a href="<?= htmlspecialchars($urlLogin) ?>"
                               style="display:inline-block; padding:15px 38px; font-family:'Segoe UI',Arial,sans-serif; font-size:16px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:999px;">
                                Iniciar sesión en SISVO
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php endif; ?>

        <tr>
            <td align="center" style="padding:20px 36px 28px 36px; border-top:1px solid #f0e4dc; font-family:'Segoe UI',Arial,sans-serif; font-size:12px; line-height:1.6; color:#a2989b;">
                © SISVO · Sistema de orientación vocacional
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>
