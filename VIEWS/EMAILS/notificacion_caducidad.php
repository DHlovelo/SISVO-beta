<?php
$items     = is_array($items ?? null) ? $items : [];
$urlPortal = (string) ($urlPortal ?? 'http://localhost/SISVOX/convocatorias');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicaciones por caducar en SISVO</title>
</head>
<body style="margin:0; padding:0; background-color:#fffaf6;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffaf6;">
<tr>
<td align="center" style="padding:32px 16px;">

    <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0"
           style="width:100%; max-width:560px; background-color:#ffffff; border-radius:20px; border:1px solid #fed7aa; overflow:hidden;">

        <tr>
            <td align="center" bgcolor="#d97706"
                style="background-color:#d97706; background-image:linear-gradient(135deg,#d97706,#ef4444); padding:34px 24px;">
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:34px; font-weight:800; letter-spacing:3px; color:#ffffff; line-height:1;">
                    SISVO
                </div>
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#fef3c7; margin-top:8px;">
                    ⏳ ¡Oportunidades por caducar pronto!
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:30px 32px 12px 32px; font-family:'Segoe UI',Arial,sans-serif; color:#1f2937;">
                <div style="font-size:21px; font-weight:800; color:#111827; margin-bottom:10px;">
                    Últimos días para postular
                </div>
                <p style="font-size:15px; line-height:1.6; margin:0 0 18px 0; color:#4b5563;">
                    Las siguientes becas y convocatorias publicadas en SISVO están próximas a su fecha de cierre. ¡No dejes pasar la oportunidad!
                </p>

                <?php foreach ($items as $item): ?>
                    <div style="background-color:#fffbeb; border:1px solid #fde68a; border-radius:12px; padding:14px 16px; margin-bottom:12px;">
                        <div style="font-size:11.5px; font-weight:700; text-transform:uppercase; color:#b45309; margin-bottom:4px;">
                            <?= htmlspecialchars((string)($item['tipo_label'] ?? 'Publicación')) ?> · <?= htmlspecialchars((string)($item['institucion'] ?? 'Institución')) ?>
                        </div>
                        <div style="font-size:16px; font-weight:700; color:#111827; margin-bottom:4px;">
                            <?= htmlspecialchars((string)($item['titulo'] ?? '')) ?>
                        </div>
                        <div style="font-size:13.5px; color:#92400e;">
                            📅 Cierra el: <strong><?= htmlspecialchars((string)($item['fecha_cierre'] ?? '')) ?></strong>
                            <?php if (isset($item['dias_restantes'])): ?>
                                (<?= (int)$item['dias_restantes'] === 0 ? '¡Cierra hoy!' : 'en ' . (int)$item['dias_restantes'] . ' día(s)' ?>)
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:10px 32px 32px 32px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                    <tr>
                        <td align="center" bgcolor="#d97706" style="border-radius:999px; background-color:#d97706;">
                            <a href="<?= htmlspecialchars($urlPortal) ?>"
                               style="display:inline-block; padding:14px 34px; font-family:'Segoe UI',Arial,sans-serif; font-size:15px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:999px;">
                                Revisar en SISVO &rarr;
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:18px 32px 24px 32px; border-top:1px solid #fed7aa; font-family:'Segoe UI',Arial,sans-serif; font-size:12px; line-height:1.6; color:#9ca3af;">
                Recibes este aviso porque tienes una cuenta registrada en SISVO.<br>
                © SISVO · Sistema de Orientación Vocacional
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>
