<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$nombreInstitucion = $_SESSION['nombre'] ?? $_SESSION['nombre_institucion'] ?? 'Institución';
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Sedes - SISVOX</title>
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

        main { flex: 1; max-width: 1260px; width: 100%; margin: 0 auto; padding: 35px 20px; }

        .alert { padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: var(--accent-emerald-soft); border: 1px solid rgba(16, 185, 129, 0.3); color: var(--accent-emerald); }
        .alert-error { background: var(--accent-rose-soft); border: 1px solid rgba(239, 68, 68, 0.3); color: var(--accent-rose); }

        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-card);
        }
        .card h2 { font-size: 20px; margin-bottom: 6px; color: var(--text-primary); }
        .card p.subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 22px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; margin-bottom: 4px; }
        .form-group.full { grid-column: span 2; }
        label { font-size: 13px; color: var(--text-secondary); margin-bottom: 8px; font-weight: 500; display: block; }
        input {
            width: 100%;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            font-family: inherit;
        }
        input:focus { border-color: var(--primary-500); box-shadow: 0 0 0 3px var(--primary-glow); }
        
        .btn-save {
            background: var(--btn-accent-bg);
            color: var(--btn-accent-text);
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            font-size: 14px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px var(--primary-glow);
        }
        .btn-save:hover { background: var(--btn-accent-hover); transform: translateY(-1px); }

        /* Tabla */
        .table-responsive { width: 100%; overflow-x: auto; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 14px 12px; border-bottom: 1px solid var(--border-subtle); font-size: 14px; }
        th { color: var(--text-muted); font-weight: 600; }
        td { color: var(--text-primary); }
        
        .btn-del {
            background: var(--accent-rose-soft);
            color: var(--accent-rose);
            border: 1px solid rgba(239,68,68,0.3);
            padding: 6px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-del:hover { background: var(--accent-rose); color: #ffffff; }
        .link-map { color: var(--primary-400); text-decoration: none; font-weight: 500; }
        .link-map:hover { text-decoration: underline; }

        footer { border-top: 1px solid var(--border-subtle); text-align: center; padding: 25px; color: var(--text-muted); font-size: 13px; }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: span 1; }
            .navbar { padding: 16px 20px; }
        }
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
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_sedes" class="active">Sedes</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_convocatorias">Convocatorias</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_becas">Becas</a>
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
        <?php if (isset($_GET['exito'])): ?>
            <div class="alert alert-success">
                <?php
                    if ($_GET['exito'] === 'creado') echo '✓ Sede agregada correctamente. Ya es visible para los estudiantes.';
                    elseif ($_GET['exito'] === 'eliminado') echo '✓ Sede eliminada correctamente.';
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'campos_vacios'): ?>
            <div class="alert alert-error">
                ⚠ Por favor completa el nombre de la sede, la ciudad y la dirección.
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Agregar Nueva Sede</h2>
            <p class="subtitle">Registra tus campus, sucursales o centros de atención para que los postulantes puedan ubicarlos.</p>

            <form action="/SISVOX/PUBLIC/index.php?route=institucion_guardar_sede" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre_sede">Nombre de la Sede *</label>
                        <input type="text" id="nombre_sede" name="nombre_sede" placeholder="Ej. Campus Central / Sede El Alto" required>
                    </div>
                    <div class="form-group">
                        <label for="ciudad">Ciudad / Departamento *</label>
                        <input type="text" id="ciudad" name="ciudad" placeholder="Ej. La Paz / El Alto" required>
                    </div>
                    <div class="form-group full">
                        <label for="direccion">Dirección exacta *</label>
                        <input type="text" id="direccion" name="direccion" placeholder="Ej. Av. 6 de Agosto #2170, Zona Sopocachi" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono_sede">Teléfono / WhatsApp (Opcional)</label>
                        <input type="text" id="telefono_sede" name="telefono_sede" placeholder="Ej. 2-2441122">
                    </div>
                    <div class="form-group">
                        <label for="url_maps">Enlace de Google Maps (Opcional)</label>
                        <input type="url" id="url_maps" name="url_maps" placeholder="https://maps.google.com/...">
                    </div>
                </div>
                <button type="submit" class="btn-save">+ Guardar Sede</button>
            </form>
        </div>

        <div class="card">
            <h2>Sedes Registradas (<?= count($sedes ?? []) ?>)</h2>
            <p class="subtitle">Estas ubicaciones aparecen automáticamente en el directorio público de instituciones.</p>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre de Sede</th>
                            <th>Ciudad</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Mapa</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sedes)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 30px;">
                                    No tienes sedes registradas aún. Agrega la primera arriba.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($sedes as $s): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($s['nombre_sede']) ?></strong></td>
                                    <td><?= htmlspecialchars($s['ciudad']) ?></td>
                                    <td><?= htmlspecialchars($s['direccion']) ?></td>
                                    <td><?= htmlspecialchars($s['telefono_sede'] ?? '-') ?></td>
                                    <td>
                                        <?php if (!empty($s['url_maps'])): ?>
                                            <a href="<?= htmlspecialchars($s['url_maps']) ?>" target="_blank" class="link-map">Ver mapa ↗</a>
                                        <?php else: ?>
                                            <span style="color: var(--text-dim);">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="/SISVOX/PUBLIC/index.php?route=institucion_eliminar_sede" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta sede? Las carreras asignadas quedarán sin sede.');">
                                            <input type="hidden" name="id_sede" value="<?= $s['id_sede'] ?>">
                                            <button type="submit" class="btn-del">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> SISVOX - Portal Institucional</p>
    </footer>

    <script src="/SISVOX/PUBLIC/js/theme.js"></script>
</body>
</html>
