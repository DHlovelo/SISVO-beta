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

        <?php
            $bloqueoSegundos = (int) ($bloqueoSegundos ?? 0);
            $estaBloqueado   = $bloqueoSegundos > 0 || (($_GET['error'] ?? '') === 'bloqueado_24h' && $bloqueoSegundos > 0);
        ?>

        <?php if (isset($_GET['exito']) && $_GET['exito'] === 'registrado'): ?>
            <div class="auth-alert success">
                ✓ ¡Cuenta creada con éxito! Ya puedes iniciar sesión.
            </div>
        <?php endif; ?>

        <?php if ($estaBloqueado): ?>
            <div class="auth-alert error" id="lockoutAlert">
                <strong>⛔ Acceso bloqueado temporalmente</strong><br>
                Has superado el límite de 3 intentos fallidos. Podrás volver a iniciar sesión en 24 horas.<br>
                <div style="margin-top: 8px; font-size: 1rem; font-weight: 800; letter-spacing: 0.5px;">
                    Tiempo restante: <span id="lockoutTimer">--:--:--</span>
                </div>
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="auth-alert error">
                <?php
                    switch ($_GET['error']) {
                        case 'campos_vacios':
                            echo 'Por favor, completa tu correo y contraseña.';
                            break;
                        case 'credenciales_incorrectas':
                            echo 'El correo o la contraseña son incorrectos.';
                            if (isset($intentosRestantes) && (int) $intentosRestantes > 0) {
                                echo '<br><small>Te quedan ' . (int) $intentosRestantes . ' intento(s) antes del bloqueo de 24 horas.</small>';
                            }
                            break;
                        case 'bloqueado_24h':
                            echo 'Has superado el límite de 3 intentos fallidos. Podrás volver a iniciar sesión 24 horas después.';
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
                        case 'pendiente_aprobacion':
                            echo '⏳ Tu petición aún no ha sido aprobada por un administrador. Te notificaremos por correo cuando tus documentos sean aprobados.';
                            break;
                        case 'documentos_rechazados':
                            echo '❌ Tu solicitud fue rechazada porque los documentos enviados no pudieron ser validados.';
                            break;
                        default:
                            echo 'Ocurrió un error al intentar iniciar sesión.';
                    }
                ?>
            </div>
        <?php endif; ?>

        <form action="/SISVOX/authenticate" method="POST" id="loginForm">
            <input type="hidden" name="tipo_acceso" value="<?= htmlspecialchars($tipoAcceso ?? 'usuario') ?>">

            <div class="input-group">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="correo@domain.com" <?= $estaBloqueado ? 'disabled' : '' ?>>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required <?= $estaBloqueado ? 'disabled' : '' ?>>
            </div>

            <button type="submit" class="register-btn" id="loginBtn" <?= $estaBloqueado ? 'disabled style="opacity:0.55;cursor:not-allowed;"' : '' ?>>Iniciar sesión →</button>
        </form>

        <div class="login-footer">
            <p>¿No tienes una cuenta aún? <a href="/SISVOX/registro">Crea una aquí</a></p>
        </div>
    </div>

    <div class="btn-volver-esquina">
         <a href="/SISVOX/home" class="btn-volver-pill">← Volver al inicio</a>
    </div>

    <?php if ($estaBloqueado): ?>
    <script>
        (function() {
            var remaining = <?= (int) $bloqueoSegundos ?>;
            var timerEl = document.getElementById('lockoutTimer');
            var alertEl = document.getElementById('lockoutAlert');
            var form = document.getElementById('loginForm');
            var btn = document.getElementById('loginBtn');

            function formatTime(sec) {
                var h = Math.floor(sec / 3600);
                var m = Math.floor((sec % 3600) / 60);
                var s = sec % 60;
                return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }

            function tick() {
                if (remaining <= 0) {
                    if (timerEl) timerEl.textContent = '00:00:00';
                    if (alertEl) {
                        alertEl.className = 'auth-alert success';
                        alertEl.innerHTML = '✓ El tiempo de espera ha terminado. Ya puedes intentar iniciar sesión nuevamente.';
                    }
                    if (form) {
                        form.querySelectorAll('input').forEach(function(inp) { inp.disabled = false; });
                    }
                    if (btn) {
                        btn.disabled = false;
                        btn.style.opacity = '';
                        btn.style.cursor = '';
                    }
                    return;
                }
                if (timerEl) timerEl.textContent = formatTime(remaining);
                remaining--;
                setTimeout(tick, 1000);
            }
            tick();
        })();
    </script>
    <?php endif; ?>

</body>
</html>
