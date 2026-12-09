<?php
$estado = $estado ?? 'pendiente';
$correo = $correo ?? '';
$aviso  = $aviso  ?? '';

$titulos = [
    'pendiente' => 'Revisa tu correo',
    'exito'     => '¡Correo verificado!',
    'invalido'  => 'Enlace no válido',
    'expirado'  => 'El enlace venció',
];
$iconos = [
    'pendiente' => '✉️',
    'exito'     => '✅',
    'invalido'  => '⚠️',
    'expirado'  => '⏳',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulos[$estado] ?? 'Verificación') ?> - SISVO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/usuario.css?v=2">
    <style>
        .verif-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
            background: rgba(59, 130, 246, 0.12);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.25);
        }
        .verif-badge.exito {
            background: rgba(16, 185, 129, 0.14);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.3);
        }
        .verif-badge.alerta {
            background: rgba(245, 158, 11, 0.14);
            color: #fbbf24;
            border-color: rgba(245, 158, 11, 0.3);
        }
        .verif-msg {
            font-size: 14.5px;
            line-height: 1.65;
            margin-bottom: 18px;
            opacity: 0.92;
        }
        .verif-aviso {
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="welcome-text">
        <h2>SISVO</h2>
        <p>Descubre tu verdadera vocación con orientación inteligente y las mejores oportunidades académicas.</p>
    </div>

    <div class="register-box">
        <span class="verif-badge <?= $estado === 'exito' ? 'exito' : ($estado === 'pendiente' ? '' : 'alerta') ?>">
            <?= $iconos[$estado] ?? '✉️' ?> Verificación de Cuenta
        </span>
        <h3><?= htmlspecialchars($titulos[$estado] ?? 'Verificación') ?></h3>

        <?php if ($aviso !== ''): ?>
            <div class="verif-aviso"><?= htmlspecialchars($aviso) ?></div>
        <?php endif; ?>

        <?php if (!empty($docsPendientes)): ?>
            <div style="background:rgba(16,185,129,0.14); border:1px solid rgba(16,185,129,0.35); color:#6ee7b7; padding:13px 15px; border-radius:12px; font-size:13.5px; line-height:1.55; margin-bottom:16px;">
                <strong>📄 Documentos recibidos correctamente</strong><br>
                Un administrador está verificando tus documentos<?= ($docsTipo ?? '') === 'institucion' ? ' institucionales' : ' de identidad' ?>. También te enviamos una notificación a tu correo electrónico indicando que están en revisión.
            </div>
        <?php endif; ?>

        <?php if ($estado === 'pendiente'): ?>
            <p class="verif-msg">
                Te enviamos un enlace de verificación
                <?php if ($correo !== ''): ?>a <strong><?= htmlspecialchars($correo) ?></strong><?php endif; ?>.
                Ábrelo para activar tu cuenta (revisa también la carpeta de spam).
            </p>

        <?php elseif ($estado === 'exito'): ?>
            <p class="verif-msg">Tu cuenta ya está activa. Ya puedes iniciar sesión y comenzar tu test vocacional.</p>
            <a class="register-btn" href="/SISVOX/login"
               style="display:block; text-align:center; text-decoration:none;">Iniciar sesión →</a>

        <?php elseif ($estado === 'invalido'): ?>
            <p class="verif-msg">Este enlace no es válido o ya fue usado. Si ya verificaste tu cuenta, inicia sesión.</p>

        <?php elseif ($estado === 'expirado'): ?>
            <p class="verif-msg">El enlace de verificación ya venció. Solicita uno nuevo abajo.</p>
        <?php endif; ?>

        <?php if (in_array($estado, ['pendiente', 'expirado', 'invalido'], true)): ?>
            <form action="/SISVOX/reenviar_verificacion" method="POST" style="margin-top:20px;">
                <div class="input-group">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" required
                           value="<?= htmlspecialchars($correo) ?>" placeholder="correo@domain.com">
                </div>
                <button type="submit" class="register-btn" style="margin-top:16px;">Reenviar correo de verificación</button>
            </form>
        <?php endif; ?>

        <div class="login-footer">
            <p><a href="/SISVOX/login">← Volver al inicio de sesión</a></p>
        </div>
    </div>
</body>
</html>
