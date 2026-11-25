<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$route = $_GET['route'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISVO - Portal de Orientación Vocacional</title>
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
            background-color: var(--bg-body);
            background-image: var(--bg-mesh);
            background-attachment: fixed;
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .navbar-wrap {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--bg-navbar);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border-subtle);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 32px;
            max-width: 1380px;
            width: 100%;
            margin: 0 auto;
            gap: 16px;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: var(--text-primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .logo-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--brand-gradient);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 6px 16px var(--primary-glow);
        }
        .logo span {
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-toggle {
            display: none;
            background: var(--bg-card);
            border: 1px solid var(--border-medium);
            color: var(--text-primary);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }

        .nav-links {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            padding: 7px 13px;
            border-radius: 999px;
            transition: color 0.2s, background-color 0.2s, transform 0.15s;
        }
        .nav-links a:hover {
            color: var(--text-primary);
            background: var(--primary-soft);
        }
        .nav-links a.active {
            color: #ffffff;
            background: var(--brand-gradient);
            font-weight: 600;
            box-shadow: 0 4px 12px var(--primary-glow);
        }
        .nav-links a.nav-panel-pill {
            background: rgba(56, 189, 248, 0.12);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.25);
            font-weight: 600;
        }
        .nav-links a.nav-logout-pill {
            color: var(--accent-rose);
            background: var(--accent-rose-soft);
            font-weight: 600;
        }
        .nav-links a.nav-logout-pill:hover {
            background: var(--accent-rose);
            color: #ffffff;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 42px 20px 70px;
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            max-width: 920px;
            margin: 0 auto 20px;
            padding: 24px 18px 34px;
            animation: sisvoFadeUp 0.5s ease-out both;
        }
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 999px;
            background: var(--primary-soft);
            border: 1px solid rgba(59, 130, 246, 0.28);
            color: var(--primary-400);
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }
        .hero-section h1 {
            font-size: clamp(34px, 5.2vw, 56px);
            font-weight: 800;
            margin-bottom: 18px;
            letter-spacing: -1.2px;
            line-height: 1.08;
            color: var(--text-primary);
        }
        .hero-gradient-text {
            background: linear-gradient(135deg, #22d3ee 0%, #60a5fa 35%, #a855f7 70%, #f472b6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-section p {
            color: var(--text-muted);
            font-size: 17px;
            margin: 0 auto 36px;
            max-width: 700px;
            line-height: 1.65;
        }
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: var(--brand-gradient);
            color: #ffffff;
            padding: 13px 30px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            font-size: 15px;
            transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
            box-shadow: 0 10px 26px -6px var(--primary-glow);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -6px var(--primary-glow);
        }
        .btn-outline {
            background-color: var(--bg-card);
            backdrop-filter: blur(10px);
            color: var(--text-primary);
            border: 1px solid var(--border-medium);
            padding: 13px 26px;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-outline:hover {
            border-color: var(--primary-500);
            color: var(--primary-400);
            transform: translateY(-2px);
            box-shadow: var(--shadow-card);
        }

        /* Feature Cards */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 24px;
            max-width: 1120px;
            margin: 12px auto 0;
            padding: 0 16px;
            width: 100%;
        }
        .card {
            background-color: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
            border-radius: 22px;
            padding: 30px;
            text-align: left;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--brand-gradient);
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .card:hover {
            transform: translateY(-6px);
            border-color: rgba(99, 102, 241, 0.45);
            background-color: var(--bg-card-hover);
            box-shadow: var(--shadow-pop);
        }
        .card:hover::before {
            opacity: 1;
        }
        .card-icon {
            font-size: 28px;
            margin-bottom: 20px;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--primary-soft);
            border: 1px solid rgba(59, 130, 246, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cards-grid .card:nth-child(1) .card-icon {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.22), rgba(59, 130, 246, 0.22));
            border-color: rgba(34, 211, 238, 0.4);
        }
        .cards-grid .card:nth-child(2) .card-icon {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.22), rgba(236, 72, 153, 0.22));
            border-color: rgba(192, 132, 252, 0.4);
        }
        .cards-grid .card:nth-child(3) .card-icon {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.22), rgba(6, 182, 212, 0.22));
            border-color: rgba(52, 211, 153, 0.4);
        }
        .card h3 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-primary);
        }
        .card p {
            color: var(--text-muted);
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 18px;
        }
        .card-cta {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--primary-400);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Quick Highlights Bar */
        .highlights-strip {
            max-width: 1120px;
            margin: 34px auto 0;
            padding: 18px 24px;
            border-radius: 18px;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 18px;
            width: calc(100% - 32px);
            box-shadow: var(--shadow-card);
        }
        .highlight-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            color: var(--text-secondary);
            font-weight: 500;
        }
        .highlight-item strong {
            color: var(--text-primary);
            font-weight: 700;
        }

        .content-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--bg-card);
            backdrop-filter: blur(14px);
            padding: 40px;
            border-radius: 22px;
            border: 1px solid var(--border-subtle);
            width: 100%;
            box-shadow: var(--shadow-card);
        }
        .content-container h2 { margin-bottom: 15px; color: var(--primary-400); font-size: 26px; font-weight: 800; }
        .content-container p { color: var(--text-muted); line-height: 1.7; font-size: 15.5px; }

        footer {
            border-top: 1px solid var(--border-subtle);
            background: var(--bg-navbar);
            text-align: center;
            padding: 24px 20px;
            color: var(--text-muted);
            font-size: 13px;
        }

        @media (max-width: 980px) {
            .navbar {
                padding: 14px 20px;
                flex-wrap: wrap;
            }
            .nav-toggle {
                display: inline-flex;
            }
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                padding-top: 12px;
                border-top: 1px solid var(--border-subtle);
                gap: 6px;
            }
            .nav-links.open {
                display: flex;
            }
            .nav-links a {
                border-radius: 12px;
                padding: 10px 14px;
            }
            .theme-toggle-btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <header class="navbar-wrap">
        <div class="navbar">
            <a href="/SISVOX/home" class="logo">
                <span class="logo-mark">🎓</span>
                <span>SIS<span>VO</span></span>
            </a>

            <button type="button" class="nav-toggle" aria-label="Menú" onclick="document.getElementById('mainNavLinks').classList.toggle('open')">☰</button>

            <nav class="nav-links" id="mainNavLinks">
                <a href="/SISVOX/inicio_estudiante" class="<?php echo ($route === 'inicio_estudiante' || $route === 'home') ? 'active' : ''; ?>">Inicio</a>

                <?php
                    $rolActual = $_SESSION['user_rol'] ?? $_SESSION['rol'] ?? ($_SESSION['usuario']['rol'] ?? '');
                    $esInstitucion = ($rolActual === 'institucion');

                    $enlaceCuenta = $esInstitucion
                        ? '/SISVOX/institucion/cuenta'
                        : '/SISVOX/mi_cuenta';
                ?>

                <?php if (!$esInstitucion): ?>
                    <a href="/SISVOX/test" class="<?php echo ($route === 'test') ? 'active' : ''; ?>">Test</a>
                    <a href="/SISVOX/mis_carreras" class="<?php echo ($route === 'mis_carreras') ? 'active' : ''; ?>">Mis Carreras</a>
                    <a href="/SISVOX/instituciones" class="<?php echo ($route === 'instituciones' || $route === 'ver_institucion') ? 'active' : ''; ?>">Instituciones</a>
                <?php else: ?>
                    <a href="/SISVOX/institucion/carreras" class="<?php echo ($route === 'carreras' || $route === 'institucion_carreras') ? 'active' : ''; ?>">Carreras</a>
                <?php endif; ?>

                <a href="/SISVOX/convocatorias" class="<?php echo ($route === 'convocatorias') ? 'active' : ''; ?>">Convocatorias</a>
                <a href="/SISVOX/becas" class="<?php echo ($route === 'becas') ? 'active' : ''; ?>">Becas</a>
                <a href="<?php echo $enlaceCuenta; ?>" class="nav-link <?= (($_GET['route'] ?? '') === 'mi_cuenta' || ($_GET['route'] ?? '') === 'institucion_cuenta') ? 'active' : '' ?>">Mi cuenta</a>

                <!-- Selector de Tema Claro / Oscuro -->
                <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                    <span class="theme-icon">🌙</span>
                    <span class="theme-label">Oscuro</span>
                </button>

                <?php if (isset($_SESSION['CI_usu'])): ?>
                    <?php if ($esInstitucion): ?>
                        <a href="/SISVOX/institucion/dashboard" class="nav-panel-pill">Panel Institución</a>
                    <?php elseif (($_SESSION['user_rol'] ?? '') === 'admin'): ?>
                        <a href="/SISVOX/admin/dashboard" class="nav-panel-pill">Panel Admin</a>
                    <?php endif; ?>
                    <a href="/SISVOX/logout" class="nav-logout-pill">Salir (<?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?>)</a>
                <?php else: ?>
                    <a href="/SISVOX/login" class="<?php echo ($route === 'login') ? 'active' : ''; ?>">Ingresar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <?php if ($route === 'home'|| $route === 'inicio_estudiante'): ?>
            <section class="hero-section">
                <div class="hero-pill">✨ Plataforma Inteligente de Orientación Vocacional</div>
                <h1>Descubre <span class="hero-gradient-text">qué carrera va contigo</span></h1>
                <p>SISVO te orienta con un asistente virtual inteligente, un test vocacional MBTI y la información completa de universidades, institutos, becas y convocatorias en un solo lugar.</p>
                <div class="hero-buttons">
                    <a href="/SISVOX/test" class="btn-primary">📝 Hacer el test vocacional</a>
                    <a href="/SISVOX/instituciones" class="btn-outline">🏛️ Explorar Instituciones</a>
                    <a href="/SISVOX/acerca" class="btn-outline">ℹ️ Acerca de SISVO</a>
                </div>
            </section>

            <section class="cards-grid">
                <div class="card" style="cursor: pointer;" onclick="if(window.openSisvoChat){window.openSisvoChat();}">
                    <div>
                        <div class="card-icon">🤖</div>
                        <h3>Chatea con el Asistente SISVO</h3>
                        <p>Resuelve al instante tus dudas vocacionales, sobre universidades, institutos, convocatorias y becas vigentes.</p>
                    </div>
                    <span class="card-cta">Abrir burbuja de chat &rarr;</span>
                </div>
                <div class="card" style="cursor: pointer;" onclick="location.href='/SISVOX/test'">
                    <div>
                        <div class="card-icon">📝</div>
                        <h3>Haz el Test Vocacional MBTI</h3>
                        <p>Evaluación guiada de 93 preguntas para conocer tu perfil psicológico y las carreras más afines a ti.</p>
                    </div>
                    <span class="card-cta">Comenzar test &rarr;</span>
                </div>
                <div class="card" style="cursor: pointer;" onclick="location.href='/SISVOX/instituciones'">
                    <div>
                        <div class="card-icon">🎓</div>
                        <h3>Instituciones y Publicaciones</h3>
                        <p>Directorio completo de universidades públicas, privadas, institutos técnicos y anuncios oficiales.</p>
                    </div>
                    <span class="card-cta">Explorar directorio &rarr;</span>
                </div>
            </section>

            <div class="highlights-strip">
                <div class="highlight-item"><span>⚡</span> <span><strong>Asistente 24/7</strong> en burbuja flotante</span></div>
                <div class="highlight-item"><span>🧭</span> <span><strong>16 perfiles MBTI</strong> con carreras afines</span></div>
                <div class="highlight-item"><span>🏛️</span> <span><strong>Directorio verificado</strong> de educación superior</span></div>
                <div class="highlight-item"><span>💡</span> <span><strong>Becas y convocatorias</strong> actualizadas</span></div>
            </div>

        <?php elseif ($route === 'acerca'): ?>
            <div class="content-container sisvo-fade-up">
                <h2>Acerca de SISVO</h2>
                <p>SISVO es un sistema inteligente de orientación vocacional diseñado para ayudar a los estudiantes a encontrar su camino profesional ideal mediante herramientas automatizadas, tests vocacionales interactivos y un catálogo actualizado de instituciones de educación superior y becas.</p>
                <br>
                <a href="/SISVOX/home" class="btn-primary">Volver al inicio</a>
            </div>

        <?php elseif ($route === 'convocatorias'): ?>
            <?php
                $convocatorias = $GLOBALS['convocatorias'] ?? [];
                $becas = $GLOBALS['becas'] ?? [];
                require_once __DIR__ . '/../CONVOCATORIAS/index.php';
            ?>
        <?php elseif ($route === 'becas'): ?>
            <?php
                $becas = $GLOBALS['becas'] ?? [];
                require_once __DIR__ . '/../BECAS/index.php';
            ?>
        <?php else: ?>
            <div style="max-width: 1200px; margin: 0 auto; width: 100%; padding: 0 20px;">
                <?php
                    $viewPath = '';

                    if ($route === 'carreras') {
                        $viewPath = __DIR__ . '/../CARRERAS/index.php';
                    } elseif ($route === 'mis_carreras') {
                        $viewPath = __DIR__ . '/../CARRERAS/mis_carreras.php';
                    } elseif ($route === 'institucion_carreras') {
                        $viewPath = __DIR__ . '/../INSTITUCIONES_PANEL/carreras.php';
                    } elseif ($route === 'test') {
                        $viewPath = __DIR__ . '/../test/index.php';
                    } elseif ($route === 'becas') {
                        $viewPath = __DIR__ . '/../becas/index.php';
                    } elseif ($route === 'instituciones') {
                        $viewPath = __DIR__ . '/../instituciones/index.php';
                    } elseif ($route === 'ver_institucion') {
                        $viewPath = __DIR__ . '/../INSTITUCIONES/ver.php';
                    } elseif ($route === 'chatbot') {
                        $viewPath = __DIR__ . '/../chatbot/index.php';
                    } elseif ($route === 'mi_cuenta') {
                        $usuario = $GLOBALS['usuario'] ?? [];
                        require_once __DIR__ . '/../PERFIL/index.php';
                    }

                    if ($route !== 'mi_cuenta') {
                        if (!empty($viewPath) && file_exists($viewPath)) {
                            include $viewPath;
                        } else {
                            echo '<div class="content-container"><h2>Módulo en desarrollo</h2><p>Esta sección estará disponible próximamente en SISVO.</p><br><a href="/SISVOX/home" class="btn-primary">Volver al inicio</a></div>';
                        }
                    }
                ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <strong>SISVO</strong> · Sistema Inteligente de Orientación Vocacional &copy; 2026
    </footer>

    <script src="/SISVOX/js/theme.js"></script>
    <?php
        $widgetPath = __DIR__ . '/../COMPONENTS/chatbot_widget.php';
        if (file_exists($widgetPath)) {
            include $widgetPath;
        }
    ?>

</body>
</html>
