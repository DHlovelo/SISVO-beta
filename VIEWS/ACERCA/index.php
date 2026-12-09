<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de SISVO - Sistema Inteligente de Orientación Vocacional</title>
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            background-image: var(--bg-mesh);
            background-attachment: fixed;
            color: var(--text-primary);
            line-height: 1.65;
            min-height: 100vh;
            padding: 36px 20px 80px;
        }
        .about-wrap {
            max-width: 920px;
            margin: 0 auto;
            animation: sisvoFadeUp 0.45s ease-out both;
        }
        .about-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .about-logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .about-logo-img {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
            display: block;
            box-shadow: 0 4px 14px var(--primary-glow);
        }
        .about-logo span {
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .about-card {
            background: var(--bg-card);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--border-subtle);
            border-radius: 26px;
            padding: 44px 38px;
            box-shadow: var(--shadow-pop);
        }
        .about-header {
            text-align: center;
            margin-bottom: 36px;
        }
        .about-badge {
            display: inline-block;
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(59, 130, 246, 0.28);
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }
        .about-header h1 {
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
            letter-spacing: -0.6px;
        }
        .about-header p {
            color: var(--primary-400);
            font-size: 16px;
            font-weight: 600;
        }
        .about-section {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 24px 26px;
            margin-bottom: 20px;
        }
        .about-section h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .about-section p {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.7;
        }
        .about-actions {
            margin-top: 30px;
            text-align: center;
        }
        .btn-back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            background: var(--brand-gradient);
            color: #ffffff;
            padding: 13px 30px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 10px 24px -6px var(--primary-glow);
            transition: transform 0.2s, filter 0.2s;
        }
        .btn-back-home:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }
        .about-footer {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid var(--border-subtle);
            padding-top: 20px;
            color: var(--text-muted);
            font-size: 13.5px;
        }
    </style>
</head>
<body>

    <div class="about-wrap">
        <div class="about-topbar">
            <a href="/SISVOX/inicio_estudiante" class="about-logo">
                <img src="/SISVOX/imgs/logo_sisvo.jpg" alt="SISVO" class="about-logo-img">
                SIS<span>VO</span>
            </a>
            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                <span class="theme-icon">🌙</span>
                <span class="theme-label">Oscuro</span>
            </button>
        </div>

        <div class="about-card">
            <div class="about-header">
                <span class="about-badge">✨ Conoce nuestra iniciativa</span>
                <h1>Acerca de SISVO</h1>
                <p>Sistema Inteligente de Orientación Vocacional</p>
            </div>

            <div class="about-section">
                <h3>🧭 ¿Qué es SISVO?</h3>
                <p>SISVO es una plataforma web diseñada para guiar a los estudiantes en su proceso de elección vocacional y profesional, conectándolos con un catálogo completo de carreras universitarias tanto públicas como privadas, institutos técnicos, convocatorias vigentes, becas y herramientas interactivas.</p>
            </div>

            <div class="about-section">
                <h3>🎯 Propósito del Sistema</h3>
                <p>Brindar orientación estructurada, confiable y accesible, facilitando la toma de decisiones sobre el futuro académico mediante tests de afinidad con el indicador MBTI y asistencia virtual inteligente. Somos un proyecto sin fines de lucro, desarrollado por estudiantes de Ingeniería de Sistemas, con el objetivo de contribuir al desarrollo profesional y académico de la comunidad estudiantil.</p>
            </div>

            <div class="about-actions">
                <a href="/SISVOX/inicio_estudiante" class="btn-back-home">&larr; Volver al inicio</a>
            </div>

            <div class="about-footer">
                SISVO · Plataforma desarrollada para el desarrollo profesional y académico en Ingeniería de Sistemas.
            </div>
        </div>
    </div>

    <script src="/SISVOX/js/theme.js"></script>
    <?php
        $widgetPath = __DIR__ . '/../COMPONENTS/chatbot_widget.php';
        if (file_exists($widgetPath)) {
            include $widgetPath;
        }
    ?>
</body>
</html>
