<?php
$documentosLista = $documentosLista ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentos en revisión - SISVO</title>
</head>
<body style="margin:0; padding:0; background-color:#fffaf6;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffaf6;">
<tr>
<td align="center" style="padding:32px 16px;">

    <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0"
           style="width:100%; max-width:560px; background-color:#ffffff; border-radius:20px; border:1px solid #f0e4dc; overflow:hidden;">

        <tr>
            <td align="center" bgcolor="#d6336c"
                style="background-color:#d6336c; background-image:linear-gradient(150deg,#c92a5b,#ee5a24); padding:40px 24px;">
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:38px; font-weight:800; letter-spacing:3px; color:#ffffff; line-height:1;">
                    SISVO
                </div>
                <div style="font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#ffe3ec; margin-top:10px;">
                    Verificación de Documentos
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:36px 36px 12px 36px; font-family:'Segoe UI',Arial,sans-serif; color:#2b2430;">
                <div style="font-size:23px; font-weight:800; color:#1f1a24; margin-bottom:16px;">
                    ¡Documentos recibidos! 📄
                </div>
                <p style="font-size:16px; line-height:1.6; margin:0 0 12px 0;">
                    Hola <strong><?= htmlspecialchars($nombre) ?></strong>,
                </p>
                <p style="font-size:15.5px; line-height:1.6; margin:0 0 16px 0; color:#4a4152;">
                    Hemos recibido correctamente tus documentos de verificación en <strong>SISVO</strong>.
                    En este momento <strong>un administrador los está revisando</strong> para validar tu cuenta.
                </p>

                <?php if (!empty($documentosLista)): ?>
                <div style="background-color:#fff7fa; border:1px solid #f5d0de; border-radius:12px; padding:16px 20px; margin-bottom:16px;">
                    <div style="font-size:14px; font-weight:700; color:#b82555; margin-bottom:8px;">
                        Documentos enviados:
                    </div>
                    <ul style="margin:0; padding-left:18px; font-size:14px; color:#4a4152; line-height:1.7;">
                        <?php foreach ($documentosLista as $docNombre): ?>
                            <li><?= htmlspecialchars($docNombre) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <p style="font-size:14.5px; line-height:1.6; margin:0 0 24px 0; color:#6f6577;">
                    ⏳ Te notificaremos en cuanto la revisión haya finalizado. Mientras tanto, asegúrate de verificar también tu correo electrónico.
                </p>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:20px 36px 28px 36px; border-top:1px solid #f0e4dc; font-family:'Segoe UI',Arial,sans-serif; font-size:12px; line-height:1.6; color:#a2989b;">
                Si no realizaste este registro en SISVO, puedes ignorar este mensaje.<br>
                © SISVO · Sistema de orientación vocacional
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>
