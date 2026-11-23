<?php
// VIEWS/INSTITUCIONES_PANEL/dashboard.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreInstitucion = $institucion['nombre_institucion'] ?? ($_SESSION['nombre'] ?? 'Institución');
$ciUsu = $_SESSION['CI_usu'] ?? '';
$tipoInst = $institucion['tipo_institucion'] ?? 'Educación Superior';
$stats = $stats ?? ['carreras' => 0, 'sedes' => 0, 'convocatorias' => 0, 'becas' => 0, 'anuncios' => 0];
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Institucional - SISVOX</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/PUBLIC/css/theme.css">
    <script>
        (function() {
            var s = localStorage.getItem('sisvo_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', s);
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
            padding: 16px 36px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            background: var(--bg-navbar);
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { 
            font-size: 22px; 
            font-weight: 800; 
            letter-spacing: 0.5px; 
            color: var(--text-primary); 
            text-decoration: none; 
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .logo span { color: var(--primary-500); }
        .logo-inst-tag {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            background: var(--primary-soft, rgba(59, 130, 246, 0.15));
            color: var(--primary-400, #60a5fa);
            border: 1px solid rgba(59, 130, 246, 0.35);
            padding: 3px 9px;
            border-radius: 6px;
            vertical-align: middle;
        }
        
        .nav-links {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s, background-color 0.2s;
            padding: 6px 12px;
            border-radius: 8px;
        }
        .nav-links a:hover {
            color: var(--text-primary);
            background: var(--bg-card-hover);
        }
        .nav-links a.active {
            color: var(--primary-400);
            background: var(--primary-soft);
            font-weight: 600;
        }
        .nav-links a.logout {
            color: var(--accent-rose);
            font-weight: 600;
        }

        main {
            flex: 1;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 35px 20px 60px 20px;
        }

        /* Hero Welcome Box */
        .welcome-hero {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 32px 36px;
            margin-bottom: 25px;
            box-shadow: var(--shadow-card);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .welcome-hero-info h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .welcome-hero-info p {
            color: var(--text-muted);
            font-size: 14.5px;
            line-height: 1.5;
            max-width: 720px;
        }
        .welcome-badges {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            flex-wrap: wrap;
        }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            background: var(--bg-body);
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
        }
        .badge-verified {
            background: rgba(16, 185, 129, 0.12);
            color: #10b981;
            border-color: rgba(16, 185, 129, 0.3);
        }

        /* Casilla requerida exactamente por el usuario */
        .casilla-institucional {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.12) 0%, rgba(139, 92, 246, 0.10) 100%);
            border: 2px solid var(--primary-500);
            border-radius: 18px;
            padding: 26px 32px;
            margin-bottom: 35px;
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.15);
            display: flex;
            align-items: center;
            gap: 22px;
        }
        .casilla-icon {
            font-size: 44px;
            flex-shrink: 0;
            background: var(--primary-soft);
            width: 72px;
            height: 72px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .casilla-content {
            flex: 1;
        }
        .casilla-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--primary-400);
            margin-bottom: 6px;
        }
        .casilla-quote {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.45;
            margin-bottom: 6px;
            font-style: italic;
        }
        .casilla-sub {
            color: var(--text-secondary);
            font-size: 13.5px;
            line-height: 1.5;
            margin: 0;
        }

        /* Grid de Estadísticas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 22px;
            text-decoration: none;
            color: var(--text-primary);
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary-500);
            box-shadow: 0 8px 24px var(--primary-glow);
        }
        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .stat-icon {
            font-size: 26px;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stat-num {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-primary);
        }
        .stat-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }
        .stat-link-text {
            font-size: 12.5px;
            color: var(--primary-400);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Sección Acerca de SISVO */
        .about-section {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 35px;
            box-shadow: var(--shadow-card);
            margin-bottom: 30px;
        }
        .about-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .about-header h2 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-primary);
        }
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }
        .about-card {
            background: var(--bg-body);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 22px;
        }
        .about-card-icon {
            font-size: 28px;
            margin-bottom: 12px;
            display: inline-block;
        }
        .about-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .about-card p {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        footer {
            border-top: 1px solid var(--border-subtle);
            text-align: center;
            padding: 25px;
            color: var(--text-muted);
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .casilla-institucional { flex-direction: column; text-align: center; padding: 20px; }
            .welcome-hero { padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- Header Navbar Institucional -->
    <header class="navbar">
        <a href="/SISVOX/PUBLIC/index.php?route=panel_institucion" class="logo">
            SIS<span>VO</span>
            <span class="logo-inst-tag">Institucional</span>
        </a>
        <nav class="nav-links">
            <a href="/SISVOX/PUBLIC/index.php?route=panel_institucion" class="active">Inicio</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_carreras">Carreras</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_sedes">Sedes</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_convocatorias">Convocatorias</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_becas">Becas</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta">Mi Cuenta</a>

            <!-- Selector de Modo Claro / Oscuro -->
            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                <span class="theme-icon">🌙</span>
                <span class="theme-label">Oscuro</span>
            </button>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta" style="color: var(--primary-400); font-weight: 600;" title="Ir a Configuración de Cuenta">
                🏛️ <?php echo htmlspecialchars($nombreInstitucion); ?>
            </a>
            <a href="/SISVOX/PUBLIC/index.php?route=logout" class="logout">Salir</a>
        </nav>
    </header>

    <main>
        
        <!-- Mensaje de Bienvenida Institucional -->
        <div class="welcome-hero">
            <div class="welcome-hero-info">
                <h1>¡Bienvenido a SISVO Institucional, <?= htmlspecialchars($nombreInstitucion) ?>! 👋</h1>
                <p>
                    Gestiona de manera centralizada la oferta académica de tu institución en Bolivia. Desde este panel podrás administrar carreras, sedes, convocatorias de admisión, becas de estudio y anuncios promocionales que se publican directamente ante miles de estudiantes postulantes.
                </p>
                <div class="welcome-badges">
                    <span class="badge-pill badge-verified">✓ Institución Verificada</span>
                    <span class="badge-pill">🏢 <?= htmlspecialchars($tipoInst) ?></span>
                    <span class="badge-pill">🪪 Código: <?= htmlspecialchars($ciUsu) ?></span>
                </div>
            </div>
            <div>
                <a href="/SISVOX/PUBLIC/index.php?route=ver_institucion&ci=<?= urlencode($ciUsu) ?>" target="_blank" style="background: var(--btn-accent-bg); color: var(--btn-accent-text); padding: 12px 22px; border-radius: 30px; font-size: 13.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px var(--primary-glow);">
                    <span>👁️ Ver Perfil Público</span> <span>↗</span>
                </a>
            </div>
        </div>

        <!-- Casilla Solicitada por el Usuario -->
        <div class="casilla-institucional">
            <div class="casilla-icon">🏛️</div>
            <div class="casilla-content">
                <div class="casilla-badge">PROPÓSITO ACADÉMICO OFICIAL</div>
                <blockquote class="casilla-quote">
                    "sisvo institucional es dirigido a instituciones academicas con el fin de ayudar a estudiantes a ecoger su futuro"
                </blockquote>
                <p class="casilla-sub">
                    Trabajamos junto a universidades públicas, privadas e institutos técnicos para ofrecer a los estudiantes bolivianos información certera, oportuna y respaldada sobre su futuro académico y profesional.
                </p>
            </div>
        </div>

        <!-- Resumen de Métricas / Panel de Botones Rápidos -->
        <div class="stats-grid">
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_carreras" class="stat-card">
                <div>
                    <div class="stat-top">
                        <div class="stat-icon">🎓</div>
                        <div class="stat-num"><?= $stats['carreras'] ?></div>
                    </div>
                    <div class="stat-label">Carreras Registradas</div>
                </div>
                <div class="stat-link-text">Administrar Carreras →</div>
            </a>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_sedes" class="stat-card">
                <div>
                    <div class="stat-top">
                        <div class="stat-icon">📍</div>
                        <div class="stat-num"><?= $stats['sedes'] ?></div>
                    </div>
                    <div class="stat-label">Sedes y Campus</div>
                </div>
                <div class="stat-link-text">Gestionar Sedes →</div>
            </a>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_convocatorias" class="stat-card">
                <div>
                    <div class="stat-top">
                        <div class="stat-icon">📢</div>
                        <div class="stat-num"><?= $stats['convocatorias'] ?></div>
                    </div>
                    <div class="stat-label">Convocatorias de Admisión</div>
                </div>
                <div class="stat-link-text">Publicar Convocatorias →</div>
            </a>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_becas" class="stat-card">
                <div>
                    <div class="stat-top">
                        <div class="stat-icon">💡</div>
                        <div class="stat-num"><?= $stats['becas'] ?></div>
                    </div>
                    <div class="stat-label">Becas Vigentes</div>
                </div>
                <div class="stat-link-text">Gestionar Becas →</div>
            </a>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta" class="stat-card">
                <div>
                    <div class="stat-top">
                        <div class="stat-icon">🖼️</div>
                        <div class="stat-num"><?= $stats['anuncios'] ?></div>
                    </div>
                    <div class="stat-label">Afiches y Publicidades</div>
                </div>
                <div class="stat-link-text">Mi Cuenta y Anuncios →</div>
            </a>
        </div>

        <!-- Sección Acerca de SISVO -->
        <section class="about-section">
            <div class="about-header">
                <span style="font-size: 28px;">ℹ️</span>
                <div>
                    <h2>Acerca de SISVO (Sistema Integrado de Vocación y Orientación)</h2>
                    <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Plataforma nacional de articulación vocacional y educación superior en Bolivia.</p>
                </div>
            </div>

            <p style="color: var(--text-secondary); font-size: 14.5px; line-height: 1.7; margin-bottom: 20px;">
                <strong>SISVO</strong> es una plataforma integral desarrollada para orientar a estudiantes de secundaria, bachilleres y jóvenes profesionales en la toma de una de las decisiones más trascendentales de sus vidas: la elección de su carrera profesional. A través de la evaluación científica psicométrica MBTI de 93 preguntas, orientación con inteligencia artificial y un directorio verificado de instituciones académicas, SISVO reduce la deserción universitaria y conecta el talento juvenil con la educación superior boliviana.
            </p>

            <div class="about-grid">
                <div class="about-card">
                    <span class="about-card-icon">🎯</span>
                    <h3>Orientación Vocacional MBTI</h3>
                    <p>Los estudiantes completan un test psicométrico exhaustivo de 93 reactivos que evalúa sus 4 dimensiones de personalidad para recomendarles carreras afines a su potencial real.</p>
                </div>

                <div class="about-card">
                    <span class="about-card-icon">🤝</span>
                    <h3>Conexión con Instituciones</h3>
                    <p>Permite a universidades públicas, privadas e institutos técnicos difundir de manera oficial sus carreras, sedes, planes de estudio, convocatorias de admisión y becas vigentes.</p>
                </div>

                <div class="about-card">
                    <span class="about-card-icon">🌟</span>
                    <h3>Transparencia e Igualdad</h3>
                    <p>Facilita a postulantes de todas las regiones de Bolivia el acceso democrático y gratuito a información académica validada, fechas de inscripción y oportunidades de becas de estudio.</p>
                </div>
            </div>
        </section>

    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> SISVOX - Sistema Integrado de Vocación y Orientación Profesional. Todos los derechos reservados.</p>
    </footer>

    <script src="/SISVOX/PUBLIC/js/theme.js"></script>
</body>
</html>
