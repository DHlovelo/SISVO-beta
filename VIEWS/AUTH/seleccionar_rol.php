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
    <title>Bienvenido a SISVO - Portal de Orientación Vocacional</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/theme.css?v=3">
    <script>
        (function() {
            var saved = localStorage.getItem('sisvo_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            background-color: var(--bg-body);
            background-image: var(--bg-mesh);
            background-attachment: fixed;
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px 20px 80px;
            position: relative;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .top-controls {
            position: fixed;
            top: 20px;
            right: 24px;
            z-index: 50;
        }

        .header-select {
            text-align: center;
            margin-bottom: 42px;
            max-width: 660px;
            animation: sisvoFadeUp 0.5s ease-out both;
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 999px;
            background: var(--primary-soft);
            border: 1px solid rgba(59, 130, 246, 0.28);
            color: var(--primary-400);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .header-select h1 {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text-primary);
            margin-bottom: 12px;
        }
        .header-select h1 span {
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .header-select p {
            color: var(--text-muted);
            font-size: 16.5px;
            line-height: 1.6;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 28px;
            max-width: 820px;
            width: 100%;
            animation: sisvoFadeUp 0.6s ease-out both;
        }
        .role-card {
            background: var(--bg-card);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
            padding: 38px 30px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.28s ease, box-shadow 0.28s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-card);
            position: relative;
            overflow: hidden;
        }
        .role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--brand-gradient);
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .role-card:hover {
            transform: translateY(-8px);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: var(--shadow-pop), 0 0 36px var(--primary-glow);
        }
        .role-card:hover::before {
            opacity: 1;
        }
        .icon-circle {
            width: 78px;
            height: 78px;
            background: var(--primary-soft);
            border: 1px solid rgba(59, 130, 246, 0.28);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 22px auto;
            transition: transform 0.25s ease;
        }
        .role-card:hover .icon-circle {
            transform: scale(1.08) rotate(-3deg);
        }
        .role-card h2 {
            font-size: 21px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 12px;
        }
        .role-card p {
            color: var(--text-muted);
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .btn-select {
            background: var(--brand-gradient);
            color: #ffffff;
            padding: 13px 22px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14.5px;
            transition: filter 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 22px -6px var(--primary-glow);
        }
        .role-card:hover .btn-select {
            filter: brightness(1.1);
            box-shadow: 0 12px 26px -6px var(--primary-glow);
        }

        .admin-note {
            margin-top: 28px;
            color: var(--text-muted);
            font-size: 13.5px;
            text-align: center;
        }
        .admin-note a {
            color: var(--primary-400);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px dashed var(--primary-400);
        }
        .admin-note a:hover {
            opacity: 0.85;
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

    <div class="header-select">
        <div class="brand-pill">✨ Sistema Inteligente de Orientación Vocacional</div>
        <h1>Bienvenido a <span>SISVO</span></h1>
        <p>Selecciona cómo deseas ingresar a la plataforma para descubrir tu futuro académico.</p>
    </div>

    <div class="cards-container">
        <a href="/SISVOX/login" class="role-card">
            <div>
                <div class="icon-circle">🎓</div>
                <h2>Estudiante / Usuario</h2>
                <p>Accede para realizar el test vocacional MBTI, explorar carreras, revisar convocatorias, becas y chatear con el asistente orientador.</p>
            </div>
            <div class="btn-select">Ingresar como Estudiante &rarr;</div>
        </a>

        <a href="/SISVOX/login_institucion" class="role-card">
            <div>
                <div class="icon-circle">🏛️</div>
                <h2>Institución Educativa</h2>
                <p>Portal exclusivo para universidades e institutos. Publica y administra tus convocatorias, becas, sedes y oferta académica.</p>
            </div>
            <div class="btn-select">Ingresar como Institución &rarr;</div>
        </a>
    </div>

    <script src="/SISVOX/js/theme.js"></script>
</body>
</html>
