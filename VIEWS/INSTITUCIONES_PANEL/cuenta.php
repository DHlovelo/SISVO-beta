<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreInstitucion = $nombreInstitucion ?? ($_SESSION['nombre'] ?? 'Institución');
$institucion = $institucion ?? [];
$anuncios = $anuncios ?? [];
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - <?php echo htmlspecialchars($nombreInstitucion); ?> - SISVOX</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: var(--bg-navbar);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-size: 20px; font-weight: 700; color: var(--text-primary); text-decoration: none; display: inline-flex; align-items: center; }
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
        .nav-links { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .nav-links a { color: var(--text-muted); text-decoration: none; font-size: 14px; transition: color 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: var(--text-primary); font-weight: 600; }
        .nav-links a.logout { color: var(--accent-rose); font-weight: 600; }

        main { flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 40px 20px; }

        .welcome-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .welcome-title h1 { font-size: 28px; color: var(--text-primary); margin-bottom: 6px; }
        .welcome-title p { color: var(--text-muted); font-size: 14px; max-width: 700px; line-height: 1.5; }
        .btn-view-public {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            color: #ffffff;
            padding: 11px 22px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 14px var(--primary-glow);
        }
        .btn-view-public:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: var(--accent-emerald-soft); color: var(--accent-emerald); border: 1px solid rgba(16, 185, 129, 0.25); }
        .alert-error { background: var(--accent-rose-soft); color: var(--accent-rose); border: 1px solid rgba(239, 68, 68, 0.25); }

        .grid-forms {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        @media (max-width: 900px) {
            .grid-forms { grid-template-columns: 1fr; }
        }

        .card-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 28px;
            box-shadow: var(--shadow-card);
        }
        .card-header-styled {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .card-header-styled .icon-circle {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .icon-blue { background: var(--primary-soft); color: var(--primary-400); }
        .icon-purple { background: var(--accent-purple-soft); color: var(--accent-purple); }

        .card-header-styled h2 { font-size: 18px; font-weight: 600; color: var(--text-primary); }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 7px; font-size: 13px; color: var(--text-secondary); font-weight: 500; }
        .form-control {
            width: 100%;
            padding: 12px 14px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }
        textarea.form-control { resize: vertical; min-height: 100px; }

        .logo-preview-container {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 15px;
            padding: 14px;
            background: var(--bg-input);
            border-radius: 12px;
            border: 1px dashed var(--border-medium);
        }
        .logo-img-wrapper {
            width: 72px;
            height: 72px;
            border-radius: 12px;
            background: var(--bg-body);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-subtle);
            flex-shrink: 0;
        }
        .logo-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .logo-placeholder {
            font-size: 26px;
            color: var(--text-dim);
        }
        .logo-info { font-size: 13px; color: var(--text-muted); }
        .logo-info strong { color: var(--text-primary); display: block; margin-bottom: 4px; }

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
            transition: background 0.2s, transform 0.1s;
        }
        .btn-submit:hover { background-color: var(--btn-accent-hover); transform: translateY(-1px); }
        .btn-submit-purple {
            background: linear-gradient(135deg, var(--accent-purple), #9333ea);
        }
        .btn-submit-purple:hover {
            background: linear-gradient(135deg, #7c3aed, #7e22ce);
        }

        /* Anuncios Feed */
        .section-anuncios {
            margin-top: 10px;
        }
        .section-header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }
        .section-header-box h2 { font-size: 20px; color: var(--text-primary); }
        .anuncios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }
        .anuncio-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s, border-color 0.2s;
        }
        .anuncio-card:hover {
            transform: translateY(-3px);
            border-color: var(--border-medium);
            box-shadow: var(--shadow-pop);
        }
        .anuncio-img-box {
            width: 100%;
            height: 200px;
            background: var(--bg-input);
            overflow: hidden;
            position: relative;
        }
        .anuncio-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .anuncio-card:hover .anuncio-img-box img {
            transform: scale(1.03);
        }
        .anuncio-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .anuncio-meta {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .anuncio-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .anuncio-desc {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 18px;
            flex: 1;
        }
        .anuncio-footer {
            display: flex;
            justify-content: flex-end;
            padding-top: 14px;
            border-top: 1px solid var(--border-subtle);
        }
        .btn-del {
            background: var(--accent-rose-soft);
            color: var(--accent-rose);
            border: 1px solid rgba(239, 68, 68, 0.25);
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-del:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: var(--bg-card);
            border: 1px dashed var(--border-medium);
            border-radius: 18px;
            color: var(--text-muted);
            grid-column: 1 / -1;
        }
        .empty-state .icon { font-size: 40px; margin-bottom: 12px; }

        footer {
            border-top: 1px solid var(--border-subtle);
            text-align: center;
            padding: 25px;
            color: var(--text-muted);
            font-size: 13px;
            margin-top: 50px;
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
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_sedes">Sedes</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_convocatorias">Convocatorias</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_becas">Becas</a>
            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta" class="active">Mi Cuenta</a>

            <!-- Selector de Tema Claro / Oscuro -->
            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                <span class="theme-icon">🌙</span>
                <span class="theme-label">Oscuro</span>
            </button>

            <a href="/SISVOX/PUBLIC/index.php?route=institucion_cuenta" style="color: var(--primary-400); font-weight: 600;" title="Ir a Mi Cuenta"><?php echo htmlspecialchars($nombreInstitucion); ?></a>
            <a href="/SISVOX/PUBLIC/index.php?route=logout" class="logout">Salir (<?php echo htmlspecialchars($nombreInstitucion); ?>)</a>
        </nav>
    </header>

    <main>
        <div class="welcome-header">
            <div class="welcome-title">
                <h1>Mi Cuenta Institucional</h1>
                <p>Personaliza la información de tu institución, sube tu logo o foto oficial, actualiza tu reseña y comparte afiches o anuncios para que los estudiantes conozcan tus novedades y carreras.</p>
            </div>
            <div>
                <a href="/SISVOX/PUBLIC/index.php?route=ver_institucion&ci=<?php echo urlencode($institucion['CI_usu'] ?? ''); ?>" target="_blank" class="btn-view-public">
                    <span>👁️</span> Ver mi Perfil Público
                </a>
            </div>
        </div>

        <?php if (isset($_GET['exito'])): ?>
            <?php if ($_GET['exito'] === 'datos_actualizados'): ?>
                <div class="alert alert-success">✓ ¡Datos del perfil institucional actualizados exitosamente!</div>
            <?php elseif ($_GET['exito'] === 'anuncio_creado'): ?>
                <div class="alert alert-success">✓ ¡Anuncio publicado correctamente! Ya es visible para los postulantes.</div>
            <?php elseif ($_GET['exito'] === 'anuncio_eliminado'): ?>
                <div class="alert alert-success">✓ ¡Anuncio eliminado correctamente del sistema!</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] === 'nombre_vacio'): ?>
                <div class="alert alert-error">⚠ El nombre de la institución no puede estar vacío.</div>
            <?php elseif ($_GET['error'] === 'titulo_anuncio_vacio'): ?>
                <div class="alert alert-error">⚠ Por favor, ingresa un título para el anuncio.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid-forms">
            <!-- Formulario 1: Datos de la Institución -->
            <div class="card-panel">
                <div class="card-header-styled">
                    <div class="icon-circle icon-blue">🏛️</div>
                    <h2>Perfil Institucional</h2>
                </div>

                <form action="/SISVOX/PUBLIC/index.php?route=institucion_actualizar_cuenta" method="POST" enctype="multipart/form-data">
                    <div class="logo-preview-container">
                        <div class="logo-img-wrapper" id="previewWrapper">
                            <?php if (!empty($institucion['foto_perfil'])): ?>
                                <img src="<?php echo htmlspecialchars($institucion['foto_perfil']); ?>" id="logoPreview" alt="Logo Institución">
                            <?php else: ?>
                                <span class="logo-placeholder" id="logoPlaceholder">🎓</span>
                                <img src="" id="logoPreview" style="display:none;" alt="Preview Logo">
                            <?php endif; ?>
                        </div>
                        <div class="logo-info">
                            <strong>Logo / Foto de Perfil Oficial</strong>
                            <span>Formatos: JPG, PNG, WEBP. Se mostrará en el catálogo y perfil institucional.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="foto_perfil">Cambiar Logo / Foto:</label>
                        <input type="file" name="foto_perfil" id="foto_perfil" accept="image/*" class="form-control" onchange="previewImage(this, 'logoPreview', 'logoPlaceholder')">
                    </div>

                    <div class="form-group">
                        <label for="nombre_institucion">Nombre Oficial de la Institución *</label>
                        <input type="text" name="nombre_institucion" id="nombre_institucion" class="form-control" required value="<?php echo htmlspecialchars($institucion['nombre_institucion'] ?? ''); ?>" placeholder="Ej. Universidad Mayor de San Andrés, Instituto Americano...">
                    </div>

                    <div class="form-group">
                        <label for="tipo_institucion">Tipo de Institución / Catálogo *</label>
                        <?php $tipoActual = $institucion['tipo_institucion'] ?? 'universidad_privada'; ?>
                        <select name="tipo_institucion" id="tipo_institucion" class="form-control" required>
                            <option value="universidad_publica" <?php echo ($tipoActual === 'universidad_publica') ? 'selected' : ''; ?>>Universidad Pública</option>
                            <option value="universidad_privada" <?php echo ($tipoActual === 'universidad_privada') ? 'selected' : ''; ?>>Universidad Privada</option>
                            <option value="instituto_tecnico" <?php echo ($tipoActual === 'instituto_tecnico') ? 'selected' : ''; ?>>Instituto Técnico</option>
                            <option value="especial" <?php echo ($tipoActual === 'especial') ? 'selected' : ''; ?>>Especial (Idiomas, Academias, Artes)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono / Celular de Contacto</label>
                        <input type="text" name="telefono" id="telefono" class="form-control" value="<?php echo htmlspecialchars($institucion['telefono'] ?? ''); ?>" placeholder="Ej. +591 2 2441122 o 77712345">
                    </div>

                    <div class="form-group">
                        <label for="sitio_web">Sitio Web Oficial</label>
                        <input type="url" name="sitio_web" id="sitio_web" class="form-control" value="<?php echo htmlspecialchars($institucion['sitio_web'] ?? ''); ?>" placeholder="https://www.tuinstitucion.edu.bo">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción / Reseña Institucional</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" placeholder="Escribe una breve presentación de tu institución, misión, acreditaciones, vida estudiantil y áreas de excelencia..."><?php echo htmlspecialchars($institucion['descripcion'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn-submit">💾 Guardar Cambios de Perfil</button>
                </form>
            </div>

            <!-- Formulario 2: Publicar Anuncios con Fotos -->
            <div class="card-panel">
                <div class="card-header-styled">
                    <div class="icon-circle icon-purple">📢</div>
                    <h2>Publicar Anuncio o Noticia con Foto</h2>
                </div>

                <form action="/SISVOX/PUBLIC/index.php?route=institucion_guardar_anuncio" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="titulo_anuncio">Título del Anuncio *</label>
                        <input type="text" name="titulo" id="titulo_anuncio" class="form-control" required placeholder="Ej. Feria Vocacional 2026, Inicio de Clases, Nuevo Campus...">
                    </div>

                    <div class="form-group">
                        <label for="imagen_anuncio">Foto o Afiche del Anuncio (Opcional):</label>
                        <input type="file" name="imagen" id="imagen_anuncio" accept="image/*" class="form-control" onchange="previewImage(this, 'anuncioPreview', null)">
                        <div id="anuncioPreviewBox" style="margin-top: 10px; display: none;">
                            <img id="anuncioPreview" src="" alt="Vista previa del anuncio" style="max-height: 140px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="desc_anuncio">Detalles o Contenido del Anuncio</label>
                        <textarea name="descripcion" id="desc_anuncio" class="form-control" placeholder="Escribe aquí los detalles del comunicado, requisitos, fechas límite o enlaces de contacto..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit btn-submit-purple">🚀 Publicar Anuncio</button>
                </form>
            </div>
        </div>

        <!-- Sección de Anuncios Publicados -->
        <div class="section-anuncios">
            <div class="section-header-box">
                <h2>Anuncios Publicados por tu Institución (<?php echo count($anuncios); ?>)</h2>
            </div>

            <div class="anuncios-grid">
                <?php if (empty($anuncios)): ?>
                    <div class="empty-state">
                        <div class="icon">📰</div>
                        <h3 style="color: #fff; margin-bottom: 6px;">No tienes anuncios publicados todavía</h3>
                        <p>Utiliza el formulario superior para publicar novedades, afiches informativos o avisos de admisiones para los postulantes.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($anuncios as $item): ?>
                        <div class="anuncio-card">
                            <?php if (!empty($item['imagen'])): ?>
                                <div class="anuncio-img-box">
                                    <img src="<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['titulo']); ?>">
                                </div>
                            <?php endif; ?>
                            <div class="anuncio-body">
                                <div class="anuncio-meta">
                                    <span>📅</span>
                                    <span><?php echo date('d/m/Y H:i', strtotime($item['fecha'])); ?></span>
                                </div>
                                <h3 class="anuncio-title"><?php echo htmlspecialchars($item['titulo']); ?></h3>
                                <?php if (!empty($item['descripcion'])): ?>
                                    <p class="anuncio-desc"><?php echo nl2br(htmlspecialchars($item['descripcion'])); ?></p>
                                <?php endif; ?>

                                <div class="anuncio-footer">
                                    <form action="/SISVOX/PUBLIC/index.php?route=institucion_eliminar_anuncio" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este anuncio?');">
                                        <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                        <button type="submit" class="btn-del">🗑️ Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        SISVOX - Panel de Gestión Institucional &copy; <?php echo date('Y'); ?>
    </footer>

    <script src="/SISVOX/PUBLIC/js/theme.js"></script>

    <script>
        function previewImage(input, previewId, placeholderId) {
            const preview = document.getElementById(previewId);
            const placeholder = placeholderId ? document.getElementById(placeholderId) : null;
            const containerBox = document.getElementById('anuncioPreviewBox');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (placeholder) placeholder.style.display = 'none';
                    if (containerBox) containerBox.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>
