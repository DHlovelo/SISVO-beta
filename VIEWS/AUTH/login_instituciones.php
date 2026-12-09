<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Institucional - SISVO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/theme.css?v=3">
    <script>
        (function() {
            var saved = localStorage.getItem('sisvo_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            background-color: var(--bg-body);
            background-image: var(--bg-mesh);
            background-attachment: fixed;
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 24px;
        }

        .top-controls {
            position: fixed;
            top: 20px;
            right: 24px;
            z-index: 50;
        }

        .login-container {
            max-width: 460px;
            width: 100%;
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 42px 36px;
            border-radius: 24px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-pop);
            animation: sisvoFadeUp 0.45s ease-out both;
        }

        .inst-brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(59, 130, 246, 0.28);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        h2 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--text-primary);
            letter-spacing: -0.4px;
        }

        p.subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 26px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .form-control {
            width: 100%;
            padding: 13px 16px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .btn-submit {
            width: 100%;
            background: var(--brand-gradient);
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 15px;
            font-family: inherit;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
            margin-top: 8px;
            box-shadow: 0 10px 24px -6px var(--primary-glow);
        }

        .btn-submit:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
        }

        .alert-error {
            background: var(--accent-rose-soft);
            color: var(--accent-rose);
            border: 1px solid rgba(239, 68, 68, 0.28);
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        .links-container {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border-subtle);
            text-align: center;
            font-size: 13.5px;
        }

        .links-container a {
            color: var(--primary-400);
            text-decoration: none;
            font-weight: 600;
            display: block;
            margin-top: 10px;
        }

        .links-container a:hover {
            text-decoration: underline;
        }

        .back-link {
            color: var(--text-muted) !important;
            font-weight: 500 !important;
        }
        .back-link:hover {
            color: var(--text-primary) !important;
        }
    </style>
</head>
<body>

    <div class="top-controls">
        <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
            <span class="theme-icon">🌙</span>
            <span class="theme-label">Oscuro</span>
        </button>
    </div>

    <div class="login-container">
        <div class="inst-brand-tag">🏛️ SISVO · Instituciones</div>
        <h2>Portal Institucional</h2>
        <p class="subtitle">Ingresa con tus credenciales oficiales de universidad o instituto en SISVO.</p>

        <?php
            $bloqueoSegundos = (int) ($bloqueoSegundos ?? 0);
            $estaBloqueado   = $bloqueoSegundos > 0;
        ?>

        <?php if ($estaBloqueado): ?>
            <div class="alert-error" id="lockoutAlertInst">
                <strong>⛔ Acceso bloqueado temporalmente</strong><br>
                Has superado el límite de 3 intentos fallidos. Podrás volver a iniciar sesión en 24 horas.<br>
                <div style="margin-top: 8px; font-size: 15px; font-weight: 800; letter-spacing: 0.5px;">
                    Tiempo restante: <span id="lockoutTimerInst">--:--:--</span>
                </div>
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert-error">
                <?php
                    if ($_GET['error'] === 'campos_vacios') {
                        echo 'Por favor, completa todos los campos.';
                    } elseif ($_GET['error'] === 'credenciales_incorrectas') {
                        echo 'Correo o contraseña incorrectos.';
                        if (isset($intentosRestantes) && (int) $intentosRestantes > 0) {
                            echo '<br><small>Te quedan ' . (int) $intentosRestantes . ' intento(s) antes del bloqueo de 24 horas.</small>';
                        }
                    } elseif ($_GET['error'] === 'bloqueado_24h') {
                        echo 'Has superado el límite de 3 intentos fallidos. Podrás volver a iniciar sesión 24 horas después.';
                    } elseif ($_GET['error'] === 'no_es_institucion') {
                        echo 'Esta cuenta no pertenece a una institución.';
                    } elseif ($_GET['error'] === 'pendiente_aprobacion') {
                        echo '⏳ Tu petición aún no ha sido aprobada por un administrador. Te notificaremos por correo cuando tus documentos sean aprobados.';
                    } elseif ($_GET['error'] === 'documentos_rechazados') {
                        echo '❌ Tu solicitud fue rechazada porque los documentos enviados no pudieron ser validados.';
                    } else {
                        echo 'Ocurrió un error al iniciar sesión.';
                    }
                ?>
            </div>
        <?php endif; ?>

        <form action="/SISVOX/authenticate_institucion" method="POST" id="loginFormInst">
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" class="form-control" required placeholder="correo@institucion.edu.bo" <?= $estaBloqueado ? 'disabled' : '' ?>>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••" <?= $estaBloqueado ? 'disabled' : '' ?>>
            </div>

            <button type="submit" class="btn-submit" id="loginBtnInst" <?= $estaBloqueado ? 'disabled style="opacity:0.55;cursor:not-allowed;"' : '' ?>>Iniciar Sesión &rarr;</button>
        </form>

        <div class="links-container">
            <a href="/SISVOX/registro_instituciones?tipo=universidad">¿Aún no tienes cuenta? Crea aquí</a>
            <a href="/SISVOX/home" class="back-link">&larr; Volver al inicio</a>
        </div>
    </div>

    <script src="/SISVOX/js/theme.js"></script>
    <?php if ($estaBloqueado): ?>
    <script>
        (function() {
            var remaining = <?= (int) $bloqueoSegundos ?>;
            var timerEl = document.getElementById('lockoutTimerInst');
            var alertEl = document.getElementById('lockoutAlertInst');
            var form = document.getElementById('loginFormInst');
            var btn = document.getElementById('loginBtnInst');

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
                        alertEl.style.background = 'rgba(22, 163, 74, 0.12)';
                        alertEl.style.color = '#15803d';
                        alertEl.style.borderColor = 'rgba(22, 163, 74, 0.28)';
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
