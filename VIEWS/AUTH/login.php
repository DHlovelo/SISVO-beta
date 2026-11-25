<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - SISVO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/usuario.css?v=2">
    <style>
        .btn-volver-esquina {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 100;
        }
        .btn-volver-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            color: #f8fafc;
            padding: 11px 22px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-volver-pill:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.3);
        }
        .auth-alert {
            padding: 12px 15px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 18px;
            line-height: 1.45;
        }
        .auth-alert.success {
            background: rgba(22, 163, 74, 0.12);
            color: #15803d;
            border: 1px solid rgba(22, 163, 74, 0.28);
        }
        .auth-alert.error {
            background: rgba(225, 29, 72, 0.1);
            color: #be123c;
            border: 1px solid rgba(225, 29, 72, 0.25);
        }
        .input-group + .input-group {
            margin-top: 16px;
        }
    </style>
</head>
<body>

    <div class="welcome-text">
        <h2>Bienvenido a <br><i>SISVO</i></h2>
        <p>Descubre tu verdadera vocación con orientación inteligente, test MBTI y las mejores universidades e institutos.</p>
    </div>

    <div class="register-box">
        <h3>Iniciar Sesión</h3>

        <?php if (isset($_GET['exito']) && $_GET['exito'] === 'registrado'): ?>
            <div class="auth-alert success">
                ✓ ¡Cuenta creada con éxito! Ya puedes iniciar sesión.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="auth-alert error">
                <?php
                    switch ($_GET['error']) {
                        case 'campos_vacios':
                            echo 'Por favor, completa tu correo y contraseña.';
                            break;
                        case 'credenciales_incorrectas':
                            echo 'El correo o la contraseña son incorrectos.';
                            break;
                        case 'usar_portal_institucion':
                            echo 'Esta cuenta es institucional. Ingresa por el portal de instituciones.';
                            break;
                        case 'no_es_institucion':
                            echo 'Esta cuenta no está registrada como institución.';
                            break;
                        case 'cuenta_inactiva':
                            echo 'Esta cuenta se encuentra desactivada.';
                            break;
                        case 'correo_no_verificado':
                            echo 'Tu correo aún no ha sido verificado.';
                            break;
                        default:
                            echo 'Ocurrió un error al intentar iniciar sesión.';
                    }
                ?>
            </div>
        <?php endif; ?>

        <form action="/SISVOX/authenticate" method="POST">
            <input type="hidden" name="tipo_acceso" value="<?= htmlspecialchars($tipoAcceso ?? 'usuario') ?>">

            <div class="input-group">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="correo@domain.com">
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="register-btn">Iniciar sesión →</button>
        </form>

        <div class="login-footer">
            <p>¿No tienes una cuenta aún? <a href="/SISVOX/registro">Crea una aquí</a></p>
        </div>
    </div>

    <div class="btn-volver-esquina">
         <a href="/SISVOX/home" class="btn-volver-pill">← Volver al inicio</a>
    </div>

</body>
</html>
