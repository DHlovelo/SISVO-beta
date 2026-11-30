<?php
// VIEWS/SUSPENSION/index.php
// Página mostrada al usuario cuya cuenta está suspendida.

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Leer la fecha de suspensión de la sesión
$hastaStr = $_SESSION['suspension_hasta'] ?? null;   // formato "d/m/Y H:i"
$ci       = $_SESSION['suspension_ci']    ?? '';

// Si no hay datos de suspensión, redirigir al login
if (!$hastaStr) {
    header('Location: /SISVOX/login');
    exit;
}

// Convertir a timestamp para el countdown en JS (usar formato ISO para JS)
// hastaStr = "d/m/Y H:i"  → parsear
$dt = DateTime::createFromFormat('d/m/Y H:i', $hastaStr, new DateTimeZone('America/La_Paz'));
$hastaISO = $dt ? $dt->format('c') : '';   // ISO 8601 para JS

// Verificar si ya se envió apelación (mensaje flash)
$mensajeApelacion = $_SESSION['apelacion_msg'] ?? null;
unset($_SESSION['apelacion_msg']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta suspendida – SISVO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #090d1a;
            --card: #111827;
            --border: rgba(255,255,255,.08);
            --text: #f1f5f9;
            --muted: #94a3b8;
            --rose: #f43f5e;
            --rose-soft: rgba(244,63,94,.12);
            --amber: #f59e0b;
            --amber-soft: rgba(245,158,11,.12);
            --emerald: #10b981;
            --blue: #3b82f6;
            --blue-soft: rgba(59,130,246,.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .container { width: 100%; max-width: 540px; }

        /* Encabezado con logo */
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand a {
            font-size: 22px; font-weight: 800; letter-spacing: 1px;
            color: var(--text); text-decoration: none;
        }
        .brand a span { color: var(--blue); }
        .brand p { font-size: 13px; color: var(--muted); margin-top: 4px; }

        /* Tarjeta principal */
        .card {
            background: var(--card);
            border: 1px solid rgba(244,63,94,.3);
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 24px 60px rgba(0,0,0,.55), 0 0 0 1px rgba(244,63,94,.1);
        }

        .icon-lock {
            font-size: 54px;
            display: block;
            text-align: center;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 22px;
            font-weight: 800;
            text-align: center;
            color: var(--rose);
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 14px;
            color: var(--muted);
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        /* Temporizador */
        .timer-wrapper {
            background: var(--rose-soft);
            border: 1px solid rgba(244,63,94,.3);
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            margin-bottom: 24px;
        }
        .timer-label {
            font-size: 12px;
            color: var(--rose);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 10px;
        }
        .timer-digits {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .timer-unit {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 60px;
        }
        .timer-num {
            font-size: 36px;
            font-weight: 800;
            color: var(--rose);
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }
        .timer-sep {
            font-size: 30px;
            font-weight: 800;
            color: var(--rose);
            align-self: flex-start;
            padding-top: 2px;
        }
        .timer-name {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        .timer-until {
            margin-top: 12px;
            font-size: 13px;
            color: var(--muted);
        }
        .timer-until strong { color: var(--text); }

        /* Alerta apelación enviada */
        .alert-ok {
            background: rgba(16,185,129,.12);
            border: 1px solid rgba(16,185,129,.3);
            color: var(--emerald);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .alert-err {
            background: var(--rose-soft);
            border: 1px solid rgba(244,63,94,.3);
            color: var(--rose);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* Formulario de apelación */
        .apelar-section { margin-top: 24px; }
        .apelar-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 12px;
        }
        .apelar-title span { color: var(--blue); }

        textarea {
            width: 100%;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            padding: 12px;
            resize: vertical;
            min-height: 100px;
            outline: none;
            transition: border-color .2s;
        }
        textarea:focus { border-color: var(--blue); }
        textarea::placeholder { color: var(--muted); }

        .char-count {
            text-align: right;
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }

        .btn-apelar {
            display: block;
            width: 100%;
            margin-top: 14px;
            padding: 13px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 700;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: #fff;
            border: none;
            cursor: pointer;
            font-family: inherit;
            transition: filter .2s, transform .15s;
            box-shadow: 0 8px 24px -6px rgba(37,99,235,.5);
        }
        .btn-apelar:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .btn-apelar:disabled { filter: grayscale(1); cursor: not-allowed; transform: none; }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 24px 0;
        }

        .link-logout {
            display: block;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            margin-top: 16px;
        }
        .link-logout:hover { color: var(--rose); }

        /* Expirado */
        .expired-banner {
            background: rgba(16,185,129,.1);
            border: 1px solid rgba(16,185,129,.3);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            color: var(--emerald);
            font-weight: 700;
            margin-bottom: 16px;
        }

        @media (max-width: 480px) {
            .card { padding: 24px 20px; }
            .timer-num { font-size: 28px; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="brand">
        <a href="/SISVOX/home">SIS<span>VO</span></a>
        <p>Sistema de Información y Servicios Vocacionales</p>
    </div>

    <div class="card">
        <span class="icon-lock">🔒</span>
        <h1>Cuenta suspendida</h1>
        <p class="subtitle">
            Tu cuenta ha sido temporalmente suspendida por un administrador.<br>
            Podrás iniciar sesión cuando el tiempo expire.
        </p>

        <!-- Temporizador -->
        <div class="timer-wrapper">
            <div class="timer-label">⏱️ Tiempo restante de suspensión</div>
            <div class="timer-digits" id="timer-digits">
                <div class="timer-unit">
                    <span class="timer-num" id="t-dias">00</span>
                    <span class="timer-name">días</span>
                </div>
                <span class="timer-sep">:</span>
                <div class="timer-unit">
                    <span class="timer-num" id="t-horas">00</span>
                    <span class="timer-name">horas</span>
                </div>
                <span class="timer-sep">:</span>
                <div class="timer-unit">
                    <span class="timer-num" id="t-minutos">00</span>
                    <span class="timer-name">min</span>
                </div>
                <span class="timer-sep">:</span>
                <div class="timer-unit">
                    <span class="timer-num" id="t-segundos">00</span>
                    <span class="timer-name">seg</span>
                </div>
            </div>
            <div class="timer-until">
                Suspensión hasta: <strong><?= htmlspecialchars($hastaStr, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        </div>

        <div id="expired-banner" class="expired-banner" style="display:none;">
            ✅ La suspensión ha expirado. <a href="/SISVOX/login" style="color:inherit; font-weight:700;">Haz clic aquí para iniciar sesión.</a>
        </div>

        <?php if ($mensajeApelacion): ?>
            <?php if ($mensajeApelacion['tipo'] === 'ok'): ?>
                <div class="alert-ok">✅ <?= htmlspecialchars($mensajeApelacion['msg'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php else: ?>
                <div class="alert-err">❌ <?= htmlspecialchars($mensajeApelacion['msg'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Sección de apelación -->
        <div class="apelar-section">
            <div class="apelar-title">
                📩 ¿Crees que esta suspensión es un error? <span>Apela aquí</span>
            </div>
            <form method="post" action="/SISVOX/enviar-apelacion" id="form-apelar">
                <input type="hidden" name="ci" value="<?= htmlspecialchars($ci, ENT_QUOTES, 'UTF-8') ?>">
                <textarea
                    name="motivo"
                    id="motivo-txt"
                    placeholder="Explica brevemente por qué consideras que la suspensión debe revisarse…"
                    maxlength="1000"
                    required></textarea>
                <div class="char-count"><span id="char-count">0</span> / 1000 caracteres</div>
                <button type="submit" class="btn-apelar" id="btn-apelar">📤 Enviar apelación</button>
            </form>
        </div>

        <hr class="divider">
        <a href="/SISVOX/logout" class="link-logout">🚪 Cerrar sesión</a>
    </div>

</div>

<script>
(function () {
    // --- Temporizador ---
    const finISO = <?= json_encode($hastaISO) ?>;
    const fin    = finISO ? new Date(finISO) : null;

    const elDias   = document.getElementById('t-dias');
    const elHoras  = document.getElementById('t-horas');
    const elMinutos= document.getElementById('t-minutos');
    const elSeg    = document.getElementById('t-segundos');
    const banner   = document.getElementById('expired-banner');
    const timerWrap= document.getElementById('timer-digits').parentElement;

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        if (!fin) return;
        const diff = fin - Date.now();

        if (diff <= 0) {
            elDias.textContent = elHoras.textContent = elMinutos.textContent = elSeg.textContent = '00';
            timerWrap.style.borderColor = 'rgba(16,185,129,.3)';
            timerWrap.style.background  = 'rgba(16,185,129,.08)';
            [elDias, elHoras, elMinutos, elSeg].forEach(el => el.style.color = '#10b981');
            if (banner) banner.style.display = 'block';
            clearInterval(interval);
            return;
        }

        const totalSeg = Math.floor(diff / 1000);
        const dias     = Math.floor(totalSeg / 86400);
        const horas    = Math.floor((totalSeg % 86400) / 3600);
        const mins     = Math.floor((totalSeg % 3600) / 60);
        const segs     = totalSeg % 60;

        elDias.textContent    = pad(dias);
        elHoras.textContent   = pad(horas);
        elMinutos.textContent = pad(mins);
        elSeg.textContent     = pad(segs);
    }

    tick();
    const interval = setInterval(tick, 1000);

    // --- Contador de caracteres ---
    const txtArea   = document.getElementById('motivo-txt');
    const charCount = document.getElementById('char-count');
    txtArea.addEventListener('input', () => {
        charCount.textContent = txtArea.value.length;
    });

    // --- Deshabilitar doble envío ---
    document.getElementById('form-apelar').addEventListener('submit', function () {
        document.getElementById('btn-apelar').disabled = true;
        document.getElementById('btn-apelar').textContent = 'Enviando…';
    });
})();
</script>
</body>
</html>
