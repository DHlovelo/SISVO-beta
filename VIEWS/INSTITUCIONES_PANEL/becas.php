<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$nombreInstitucion = $_SESSION['nombre'] ?? 'Institución';
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Becas - SISVOX</title>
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
            border-bottom: 1px solid var(--border-subtle); 
            background: var(--bg-navbar);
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
            margin-left: 8px;
            display: inline-block;
        }

        .nav-links { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
        .nav-links a { 
            color: var(--text-muted); 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 500; 
            transition: color 0.2s, background-color 0.2s; 
            padding: 6px 12px;
            border-radius: 8px;
        }
        .nav-links a:hover { color: var(--text-primary); background: var(--bg-card-hover); }
        .nav-links a.active { color: var(--primary-400); background: var(--primary-soft); font-weight: 600; }
        .nav-links a.logout { color: var(--accent-rose); font-weight: 600; }

        main { flex: 1; max-width: 1280px; width: 100%; margin: 0 auto; padding: 35px 20px; }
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

        .grid-layout { display: grid; grid-template-columns: 420px 1fr; gap: 30px; }
        @media (max-width: 968px) { .grid-layout { grid-template-columns: 1fr; } }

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
            box-sizing: border-box;
            font-family: inherit;
        }
        .form-control:focus { border-color: var(--primary-500); box-shadow: 0 0 0 3px var(--primary-glow); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        
        .btn-submit { 
            background-color: var(--btn-accent-bg); 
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
        .btn-submit:hover { background-color: var(--btn-accent-hover); transform: translateY(-1px); }

        .btn-del {
            background: var(--accent-rose-soft);
            color: var(--accent-rose);
            border: 1px solid rgba(239,68,68,0.3);
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-del:hover { background: var(--accent-rose); color: #ffffff; }

        .alert { padding: 12px 20px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: var(--accent-emerald-soft); color: var(--accent-emerald); border: 1px solid rgba(16, 185, 129, 0.25); }
        .alert-error { background: var(--accent-rose-soft); color: var(--accent-rose); border: 1px solid rgba(239, 68, 68, 0.25); }

        .beca-card {
            background: var(--bg-body);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 20px;
            transition: border-color 0.2s;
        }
        .beca-card:hover {
            border-color: var(--accent-emerald);
        }

        footer { border-top: 1px solid var(--border-subtle); text-align: center; padding: 25px; color: var(--text-muted); font-size: 13px; }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="/SISVOX/PUBLIC/index.php?route=panel_institucion" class="logo">
            SIS<span>VO</span>
            <span class="logo-inst-tag">Institucional</span>
        </a>
        <nav class="nav-links">
            <a href="/SISVOX/PUBLIC/index.php?route=panel_institucion">Inicio</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_carreras">Carreras</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_sedes">Sedes</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_convocatorias">Convocatorias</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_becas" class="active">Becas</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta">Mi Cuenta</a>

            <!-- Selector de Tema Claro / Oscuro -->
            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                <span class="theme-icon">🌙</span>
                <span class="theme-label">Oscuro</span>
            </button>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta" style="color: var(--primary-400); font-weight: 600;" title="Ir a Mi Cuenta">
                🏛️ <?php echo htmlspecialchars($nombreInstitucion); ?>
            </a>
            <a href="/SISVOX/PUBLIC/index.php?route=logout" class="logout">Salir</a>
        </nav>
    </header>

    <main>
        <div class="welcome-box">
            <h1>Gestión de Becas e Incentivos Académicos</h1>
            <p>Publica becas completas, medias becas o subsidios a la excelencia para bachilleres y estudiantes universitarios destacados.</p>
        </div>

        <?php if (isset($_GET['exito']) && $_GET['exito'] === 'creado'): ?>
            <div class="alert alert-success">✓ ¡Beca publicada con éxito y disponible en el catálogo de beneficios!</div>
        <?php elseif (isset($_GET['exito']) && $_GET['exito'] === 'eliminado'): ?>
            <div class="alert alert-success">✓ Beca eliminada correctamente.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'campos_vacios'): ?>
            <div class="alert alert-error">⚠ Por favor, completa todos los campos requeridos del formulario.</div>
        <?php endif; ?>

        <div class="grid-layout">
            <div class="card-panel">
                <h3>Publicar Nueva Beca</h3>
                <form action="/SISVOX/PUBLIC/index.php?route=guardar_beca" method="POST">
                    <div class="form-group">
                        <label>Título de la Beca *</label>
                        <input type="text" name="titulo" class="form-control" required placeholder="Ej. Beca Excelencia Académica 100%">
                    </div>
                    <div class="form-group">
                        <label>Fecha de Cierre de Postulaciones *</label>
                        <input type="date" name="fecha_cierre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Beneficios y Descripción *</label>
                        <textarea name="descripcion" class="form-control" required placeholder="Describe la cobertura (porcentaje, mensualidad, materiales)..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Requisitos de Postulación *</label>
                        <textarea name="requisitos" class="form-control" required placeholder="Promedio mínimo, cartas de recomendación, etc..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">+ Publicar Beca</button>
                </form>
            </div>

            <div class="card-panel">
                <h3>Tus Becas Publicadas (<?= count($becas ?? []) ?>)</h3>
                <?php if (empty($becas)): ?>
                    <div style="padding: 30px; background: var(--bg-body); border-radius: 12px; border: 1px dashed var(--border-subtle); text-align: center; color: var(--text-muted); font-size: 14px;">
                        Aún no has registrado ninguna beca. Publica la primera en el formulario de la izquierda.
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 16px; max-height: 680px; overflow-y: auto;">
                        <?php foreach ($becas as $beca): ?>
                            <div class="beca-card">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 8px;">
                                    <h4 style="color: var(--text-primary); font-size: 16px; font-weight: 700;"><?= htmlspecialchars($beca['titulo']) ?></h4>
                                    <form action="/SISVOX/PUBLIC/index.php?route=institucion_eliminar_beca" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta beca?');">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($beca['id']) ?>">
                                        <button type="submit" class="btn-del">Eliminar</button>
                                    </form>
                                </div>
                                <p style="color: var(--text-secondary); font-size: 13.5px; line-height: 1.5; margin-bottom: 8px;">
                                    <strong>Beneficio:</strong> <?= nl2br(htmlspecialchars($beca['descripcion'])) ?>
                                </p>
                                <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin-bottom: 12px;">
                                    <strong>Requisitos:</strong> <?= nl2br(htmlspecialchars($beca['requisitos'])) ?>
                                </p>
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-muted); border-top: 1px solid var(--border-subtle); padding-top: 8px;">
                                    <span>📅 Cierre: <?= htmlspecialchars($beca['fecha_cierre']) ?></span>
                                    <span>Publicado: <?= date('d/m/Y', strtotime($beca['created_at'])) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> SISVOX - Portal Institucional</p>
    </footer>

    <script src="/SISVOX/PUBLIC/js/theme.js"></script>
</body>
</html>
