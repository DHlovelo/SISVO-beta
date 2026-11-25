<?php
// VIEWS/INSTITUCIONES_PANEL/carreras.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreInstitucion = $_SESSION['nombre'] ?? $_SESSION['nombre_institucion'] ?? 'Institución';
$sedes = $sedes ?? [];
$carreras = $carreras ?? [];
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Carreras - SISVO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/theme.css?v=3">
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
            padding: 20px 40px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            border-bottom: 1px solid var(--border-subtle);
            background: var(--bg-navbar);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-size: 22px; font-weight: 700; letter-spacing: 1px; color: var(--text-primary); text-decoration: none; display: inline-flex; align-items: center; }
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
            margin-left: 8px;
            display: inline-block;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        .nav-links a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #ffffff;
        }
        .nav-links a.logout {
            color: #ef4444;
            font-weight: 600;
        }

        main {
            flex: 1;
            max-width: 1260px;
            width: 100%;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .welcome-box {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 28px 32px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-card);
        }
        .welcome-box h1 { font-size: 24px; margin-bottom: 8px; color: var(--text-primary); }
        .welcome-box p { color: var(--text-muted); font-size: 14.5px; line-height: 1.5; }

        .grid-layout {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 30px;
        }
        @media (max-width: 968px) {
            .grid-layout { grid-template-columns: 1fr; }
        }

        .card-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 28px;
            height: fit-content;
            box-shadow: var(--shadow-card);
        }
        .card-panel h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-subtle);
            padding-bottom: 12px;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; font-size: 13px; color: var(--text-secondary); font-weight: 500; }
        .form-control {
            width: 100%;
            padding: 12px 14px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            font-family: inherit;
        }
        .form-control:focus { border-color: var(--primary-500); box-shadow: 0 0 0 3px var(--primary-glow); }
        textarea.form-control { resize: vertical; min-height: 90px; }

        .btn-submit {
            background: var(--btn-accent-bg);
            color: var(--btn-accent-text);
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            font-size: 14px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px var(--primary-glow);
        }
        .btn-submit:hover { filter: brightness(1.08); transform: translateY(-1px); }

        .btn-del {
            background: var(--accent-rose-soft);
            color: var(--accent-rose);
            border: 1px solid rgba(239,68,68,0.3);
            padding: 6px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
        }
        .btn-del:hover { background: var(--accent-rose); color: #ffffff; }

        .alert {
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: var(--accent-emerald-soft); color: var(--accent-emerald); border: 1px solid rgba(16, 185, 129, 0.25); }
        .alert-error { background: var(--accent-rose-soft); color: var(--accent-rose); border: 1px solid rgba(239, 68, 68, 0.25); }
        .alert-info { background: var(--primary-soft); color: var(--primary-400); border: 1px solid rgba(59, 130, 246, 0.25); }

        .carrera-item {
            background: var(--bg-body);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }
        .carrera-info h4 { font-size: 16px; font-weight: 600; margin-bottom: 6px; color: var(--text-primary); }
        .carrera-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }
        .carrera-meta span { display: inline-flex; align-items: center; gap: 4px; }
        .carrera-meta .badge {
            background: var(--primary-soft);
            color: var(--primary-400);
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 600;
        }
        .carrera-desc { font-size: 13.5px; color: var(--text-secondary); line-height: 1.5; }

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

    <?php $instNavActivo = 'carreras'; require __DIR__ . '/_navbar.php'; ?>

    <main>
        <div class="welcome-box">
            <h1>Gestión de Carreras y Oferta Académica</h1>
            <p>Publica y administra las carreras de tu institución asociadas a tus sedes. La información que publiques aquí aparecerá de inmediato en el catálogo visible para los estudiantes.</p>
        </div>

        <?php if (isset($_GET['exito']) && $_GET['exito'] === 'creado'): ?>
            <div class="alert alert-success">✓ Carrera publicada con éxito. Ya es visible en el catálogo de estudiantes.</div>
        <?php elseif (isset($_GET['exito']) && $_GET['exito'] === 'eliminado'): ?>
            <div class="alert alert-success">✓ Carrera eliminada correctamente.</div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'campos_vacios'): ?>
            <div class="alert alert-error">Por favor completa el nombre de la carrera.</div>
        <?php endif; ?>

        <?php if (empty($sedes)): ?>
            <div class="alert alert-info">
                ℹ️ Aún no has registrado ninguna sede. Te recomendamos ir a <a href="/SISVOX/institucion/sedes" style="color: #38bdf8; text-decoration: underline; font-weight: 600;">Mis Sedes</a> para agregar tus campus o sucursales y poder asociarlos a cada carrera.
            </div>
        <?php endif; ?>

        <div class="grid-layout">
            <!-- Formulario de Creación -->
            <div class="card-panel">
                <h3>Publicar Nueva Carrera</h3>
                <form action="/SISVOX/institucion/guardar_carrera" method="POST">
                    <div class="form-group">
                        <label for="nombre_carrera">Nombre de la Carrera *</label>
                        <input type="text" id="nombre_carrera" name="nombre_carrera" class="form-control" placeholder="Ej. Licenciatura en Sistemas" required>
                    </div>

                    <div class="form-group">
                        <label for="id_sede">Sede / Campus</label>
                        <select id="id_sede" name="id_sede" class="form-control">
                            <option value="">Sede Principal / Sin sede específica</option>
                            <?php foreach ($sedes as $s): ?>
                                <option value="<?php echo htmlspecialchars($s['id_sede']); ?>">
                                    <?php echo htmlspecialchars($s['nombre_sede'] . (!empty($s['ciudad']) ? ' (' . $s['ciudad'] . ')' : '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nivel">Nivel Académico</label>
                        <select id="nivel" name="nivel" class="form-control">
                            <option value="Licenciatura">Licenciatura</option>
                            <option value="Técnico Superior">Técnico Superior</option>
                            <option value="Técnico Medio">Técnico Medio</option>
                            <option value="Diplomado">Diplomado</option>
                            <option value="Maestría">Maestría</option>
                            <option value="Doctorado">Doctorado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="duracion">Duración Estimada</label>
                        <input type="text" id="duracion" name="duracion" class="form-control" placeholder="Ej. 4 años (8 semestres)">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción y Perfil Profesional</label>
                        <textarea id="descripcion" name="descripcion" class="form-control" placeholder="Describe los objetivos, perfil de egreso o campo laboral..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">+ Publicar Carrera</button>
                </form>
            </div>

            <!-- Listado de Carreras Publicadas -->
            <div class="card-panel">
                <h3>Mis Carreras Publicadas (<?php echo count($carreras); ?>)</h3>

                <?php if (empty($carreras)): ?>
                    <p style="color: #9ca3af; text-align: center; padding: 40px 0;">No has publicado ninguna carrera aún. Utiliza el formulario a la izquierda para comenzar.</p>
                <?php else: ?>
                    <?php foreach ($carreras as $c): ?>
                        <div class="carrera-item">
                            <div class="carrera-info">
                                <h4><?php echo htmlspecialchars($c['nombre_carrera']); ?></h4>
                                <div class="carrera-meta">
                                    <span class="badge"><?php echo htmlspecialchars($c['nivel'] ?? 'Licenciatura'); ?></span>
                                    <span>📍 <?php echo htmlspecialchars($c['nombre_sede'] ?? 'Sede Central'); ?><?php echo !empty($c['ciudad']) ? ' (' . htmlspecialchars($c['ciudad']) . ')' : ''; ?></span>
                                    <?php if (!empty($c['duracion'])): ?>
                                        <span>⏱️ <?php echo htmlspecialchars($c['duracion']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($c['descripcion'])): ?>
                                    <p class="carrera-desc"><?php echo nl2br(htmlspecialchars($c['descripcion'])); ?></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <form action="/SISVOX/institucion/eliminar_carrera" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta carrera?');">
                                    <input type="hidden" name="id_carrera" value="<?php echo htmlspecialchars($c['id_carrera']); ?>">
                                    <button type="submit" class="btn-del">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        SISVO - Panel de Gestión Institucional &copy; <?php echo date('Y'); ?>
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
