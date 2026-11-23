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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/PUBLIC/css/theme.css">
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
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            background: var(--bg-navbar);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .logo {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .logo span { color: var(--primary-500); }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s, transform 0.1s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: var(--text-primary);
            font-weight: 600;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 20px;
        }

        .hero-section {
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        .hero-section h1 {
            font-size: 46px;
            font-weight: 700;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
            color: var(--text-primary);
        }
        .hero-section p {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 35px;
            line-height: 1.6;
        }
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background-color: var(--btn-primary-bg);
            color: var(--btn-primary-text);
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.2s;
            box-shadow: var(--shadow-card);
        }
        .btn-primary:hover {
            background-color: var(--btn-primary-hover);
            transform: translateY(-2px);
        }
        .btn-outline {
            background-color: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border-medium);
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.2s;
        }
        .btn-outline:hover {
            border-color: var(--primary-500);
            color: var(--primary-500);
            transform: translateY(-2px);
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
            width: 100%;
        }
        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 32px;
            text-align: left;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
            box-shadow: var(--shadow-card);
        }
        .card:hover {
            transform: translateY(-4px);
            border-color: var(--border-medium);
            background-color: var(--bg-card-hover);
        }
        .card-icon {
            font-size: 30px;
            margin-bottom: 20px;
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-primary);
        }
        .card p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .content-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--bg-card);
            padding: 40px;
            border-radius: 18px;
            border: 1px solid var(--border-subtle);
            width: 100%;
            box-shadow: var(--shadow-card);
        }
        .content-container h2 { margin-bottom: 15px; color: var(--primary-500); }
        .content-container p { color: var(--text-muted); line-height: 1.6; }

        footer {
            border-top: 1px solid var(--border-subtle);
            text-align: center;
            padding: 25px;
            color: var(--text-muted);
            font-size: 13px;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="/SISVOX/PUBLIC/index.php?route=home" class="logo">SIS<span>VO</span></a>
        <nav class="nav-links">
            <a href="/SISVOX/PUBLIC/index.php?route=inicio_estudiante" class="<?php echo ($route === 'inicio_estudiante' || $route === 'home') ? 'active' : ''; ?>">Inicio</a>
            
            <?php 
                $rolActual = $_SESSION['user_rol'] ?? $_SESSION['rol'] ?? ($_SESSION['usuario']['rol'] ?? '');
                $esInstitucion = ($rolActual === 'institucion');
                
                $enlaceCuenta = $esInstitucion 
                    ? '/SISVOX/PUBLIC/index.php?route=institucion_cuenta' 
                    : '/SISVOX/PUBLIC/index.php?route=mi_cuenta';
            ?>

            <?php if (!$esInstitucion): ?>
                <a href="/SISVOX/PUBLIC/index.php?route=chatbot" class="<?php echo ($route === 'chatbot') ? 'active' : ''; ?>">Chatbot</a>
                <a href="/SISVOX/PUBLIC/index.php?route=test" class="<?php echo ($route === 'test') ? 'active' : ''; ?>">Test</a>
                <a href="/SISVOX/PUBLIC/index.php?route=instituciones" class="<?php echo ($route === 'instituciones' || $route === 'ver_institucion') ? 'active' : ''; ?>">Instituciones</a>
            <?php else: ?>
                <a href="/SISVOX/PUBLIC/index.php?route=institucion_carreras" class="<?php echo ($route === 'carreras' || $route === 'institucion_carreras') ? 'active' : ''; ?>">Carreras</a>
            <?php endif; ?>

            <a href="/SISVOX/PUBLIC/index.php?route=convocatorias" class="<?php echo ($route === 'convocatorias') ? 'active' : ''; ?>">Convocatorias</a>
            <a href="/SISVOX/PUBLIC/index.php?route=becas" class="<?php echo ($route === 'becas') ? 'active' : ''; ?>">Becas</a>
            <a href="<?php echo $enlaceCuenta; ?>" class="nav-link <?= (($_GET['route'] ?? '') === 'mi_cuenta' || ($_GET['route'] ?? '') === 'institucion_cuenta') ? 'active' : '' ?>">Mi cuenta</a>

            <!-- Selector de Tema Claro / Oscuro -->
            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                <span class="theme-icon">🌙</span>
                <span class="theme-label">Oscuro</span>
            </button>

            <?php if (isset($_SESSION['CI_usu'])): ?>
                <?php if ($esInstitucion): ?>
                    <a href="/SISVOX/PUBLIC/index.php?route=panel_institucion" style="color: #38bdf8; font-weight: 600;">Panel Institución</a>
                <?php elseif (($_SESSION['user_rol'] ?? '') === 'admin'): ?>
                    <a href="/SISVOX/PUBLIC/index.php?route=admin_dashboard" style="color: #38bdf8; font-weight: 600;">Panel Admin</a>
                <?php endif; ?>
                <a href="/SISVOX/PUBLIC/index.php?route=logout" style="color: #ef4444; font-weight: 600;">Salir (<?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?>)</a>
            <?php else: ?>
                <a href="/SISVOX/PUBLIC/index.php?route=login" class="<?php echo ($route === 'login') ? 'active' : ''; ?>">Ingresar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php if ($route === 'home'|| $route === 'inicio_estudiante'): ?>
            <section class="hero-section">
                <h1>Descubre qué carrera va contigo</h1>
                <p>SISVO te orienta con un chatbot inteligente, un test vocacional científico y la información completa de universidades, institutos, becas y avisos en un solo lugar.</p>
                <div class="hero-buttons">
                    <a href="/SISVOX/PUBLIC/index.php?route=test" class="btn-primary">Hacer el test vocacional</a>
                    <a href="/SISVOX/PUBLIC/index.php?route=instituciones" class="btn-outline">Explorar Instituciones</a>
                    <a href="/SISVOX/PUBLIC/index.php?route=acerca" class="btn-outline">Acerca de SISVO</a>
                </div>
            </section>

            <section class="cards-grid">
                <div class="card" style="cursor: pointer;" onclick="location.href='/SISVOX/PUBLIC/index.php?route=chatbot'">
                    <div class="card-icon">🤖</div>
                    <h3>Chatea con el asistente</h3>
                    <p>Pregunta sobre dudas vocacionales, instituciones, convocatorias y becas disponibles.</p>
                </div>
                <div class="card" style="cursor: pointer;" onclick="location.href='/SISVOX/PUBLIC/index.php?route=test'">
                    <div class="card-icon">📝</div>
                    <h3>Haz el test vocacional</h3>
                    <p>Preguntas guiadas para conocer tu personalidad MBTI y carreras afines a tu perfil.</p>
                </div>
                <div class="card" style="cursor: pointer;" onclick="location.href='/SISVOX/PUBLIC/index.php?route=instituciones'">
                    <div class="card-icon">🎓</div>
                    <h3>Instituciones y Publicaciones</h3>
                    <p>Directorio de universidades públicas, privadas, institutos y afiches publicitarios.</p>
                </div>
            </section>

        <?php elseif ($route === 'acerca'): ?>
            <div class="content-container">
                <h2>Acerca de SISVO</h2>
                <p>SISVO es un sistema inteligente de orientación vocacional diseñado para ayudar a los estudiantes a encontrar su camino profesional ideal mediante herramientas automatizadas, test vocacionales interactivos y un catálogo actualizado de instituciones de educación superior y becas.</p>
                <br>
                <a href="/SISVOX/public/index.php?route=home" class="btn-primary" style="display:inline-block; text-decoration: none;">Volver al inicio</a>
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
                            echo '<div class="content-container"><h2>Módulo en desarrollo</h2><p>Esta sección estará disponible próximamente en el sistema.</p><br><a href="/SISVOX/public/index.php?route=home" class="btn-primary" style="display:inline-block; text-decoration: none;">Volver al inicio</a></div>';
                        }
                    }
                ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        SISVO - Sistema Inteligente de Orientación Vocacional &copy; 2026
    </footer>

    <script src="/SISVOX/PUBLIC/js/theme.js"></script>

</body>
</html>
