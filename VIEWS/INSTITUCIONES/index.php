<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$instituciones = $GLOBALS['instituciones'] ?? [];
$catalogos = $GLOBALS['catalogos'] ?? [
    'publicas' => [],
    'privadas' => [],
    'tecnicos' => [],
    'especiales' => []
];
$publicaciones = $GLOBALS['publicaciones'] ?? [];
$sedesByCi = $GLOBALS['sedesByCi'] ?? [];
$carrerasCountByCi = $GLOBALS['carrerasCountByCi'] ?? [];

$tabActivo = ($_GET['tab'] ?? 'disponibles') === 'publicaciones' ? 'publicaciones' : 'disponibles';
?>
<div class="instituciones-page-wrap">
    <style>
        .instituciones-page-wrap {
            max-width: 1150px;
            margin: 0 auto;
            padding: 10px 0 60px 0;
            color: var(--text-primary);
            font-family: inherit;
        }

        .inst-header-hero {
            text-align: center;
            margin-bottom: 30px;
            padding: 34px 24px;
            background: radial-gradient(circle at 50% 20%, var(--primary-soft), transparent 72%), var(--bg-card);
            backdrop-filter: blur(14px);
            border-radius: 22px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-card);
        }
        .inst-header-hero h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }
        .inst-header-hero p {
            font-size: 15px;
            color: var(--text-muted);
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Selector Principal de 2 Botones (Tabs) */
        .main-tab-selector {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }
        .tab-btn-main {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 28px;
            border-radius: 999px;
            background: var(--bg-card);
            border: 1px solid var(--border-medium);
            color: var(--text-muted);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
            transition: all 0.25s ease;
            box-shadow: var(--shadow-card);
        }
        .tab-btn-main:hover {
            color: var(--text-primary);
            border-color: var(--primary-500);
            transform: translateY(-2px);
        }
        .tab-btn-main.active {
            background: var(--brand-gradient);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 8px 22px var(--primary-glow);
        }
        .tab-badge {
            background: var(--primary-soft);
            color: var(--primary-400);
            padding: 2px 9px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
        }
        .tab-btn-main.active .tab-badge {
            background: #ffffff;
            color: #1d4ed8;
        }

        /* Buscador General */
        .search-container {
            margin-bottom: 28px;
            position: relative;
        }
        .search-input-styled {
            width: 100%;
            padding: 15px 20px 15px 48px;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 999px;
            color: var(--text-primary);
            font-size: 15px;
            font-family: inherit;
            outline: none;
            box-shadow: var(--shadow-card);
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }
        .search-input-styled:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }
        .search-icon-pos {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 18px;
            pointer-events: none;
        }

        /* Filtros de Catálogos (Sub-tabs) */
        .catalogo-chips-bar {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 8px;
            margin-bottom: 30px;
        }
        .chip-cat-btn {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .chip-cat-btn:hover {
            color: var(--text-primary);
            border-color: var(--border-medium);
        }
        .chip-cat-btn.active {
            background: var(--primary-soft);
            border-color: var(--primary-500);
            color: var(--primary-400);
        }

        /* Secciones de Catálogo */
        .catalogo-section-block {
            margin-bottom: 45px;
        }
        .catalogo-section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .catalogo-section-title h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .catalogo-section-title .count-pill {
            background: var(--primary-soft);
            color: var(--primary-400);
            font-size: 12.5px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }

        /* Grid de Instituciones */
        .instituciones-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 24px;
        }
        .inst-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-card);
            transition: transform 0.25s, border-color 0.25s, box-shadow 0.25s;
        }
        .inst-card:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.45);
            box-shadow: var(--shadow-pop);
        }
        .inst-card-top {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
        }
        .inst-avatar {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .inst-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .inst-avatar-placeholder {
            font-size: 28px;
        }
        .inst-card-meta {
            flex: 1;
        }
        .inst-badge-cat {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 9px;
            border-radius: 6px;
            margin-bottom: 6px;
        }
        .cat-badge-publica { background: var(--primary-soft); color: var(--primary-400); }
        .cat-badge-privada { background: var(--accent-purple-soft); color: var(--accent-purple); }
        .cat-badge-tecnico { background: var(--accent-emerald-soft); color: var(--accent-emerald); }
        .cat-badge-especial { background: var(--accent-amber-soft); color: var(--accent-amber); }

        .inst-card-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.35;
        }
        .inst-desc-preview {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .inst-stats-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            font-size: 12px;
            color: var(--text-secondary);
        }
        .inst-stat-pill {
            background: var(--bg-input);
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .inst-card-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid var(--border-subtle);
            flex-wrap: wrap;
        }
        .btn-ver-perfil {
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-ver-perfil:hover {
            background: var(--brand-gradient);
            color: #ffffff;
            border-color: transparent;
        }
        .link-sitio-ext {
            color: var(--text-muted);
            font-size: 13px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .link-sitio-ext:hover {
            color: var(--text-primary);
        }

        /* --- SECCIÓN PUBLICACIONES (PUBLICIDADES) --- */
        .publicaciones-container {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }
        .pub-feed-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 26px;
        }
        .pub-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-card);
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        }
        .pub-card:hover {
            transform: translateY(-4px);
            border-color: var(--border-medium);
            box-shadow: var(--shadow-pop);
        }
        .pub-header {
            padding: 18px 20px 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .pub-author-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pub-author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pub-author-info {
            flex: 1;
            min-width: 0;
        }
        .pub-author-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: color 0.2s;
        }
        .pub-author-name:hover {
            color: var(--primary-400);
        }
        .pub-time {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .pub-badge-ad {
            background: rgba(236, 72, 153, 0.14);
            color: #ec4899;
            border: 1px solid rgba(236, 72, 153, 0.25);
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .pub-image-box {
            width: 100%;
            height: 240px;
            background: var(--bg-input);
            overflow: hidden;
            position: relative;
            cursor: pointer;
        }
        .pub-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .pub-image-box:hover img {
            transform: scale(1.03);
        }
        .pub-zoom-pill {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            pointer-events: none;
        }

        .pub-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .pub-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .pub-text {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 18px;
            flex: 1;
        }
        .pub-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 14px;
            border-top: 1px solid var(--border-subtle);
            flex-wrap: wrap;
            gap: 8px;
        }
        .btn-pub-action {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }
        .btn-pub-action:hover {
            background: var(--brand-gradient);
            color: #ffffff;
            border-color: transparent;
        }

        .empty-placeholder-box {
            text-align: center;
            padding: 60px 20px;
            background: var(--bg-card);
            border: 1px dashed var(--border-medium);
            border-radius: 18px;
            color: var(--text-muted);
        }
        .empty-placeholder-box .icon {
            font-size: 42px;
            margin-bottom: 14px;
        }

        /* Modal Lightbox para fotos de publicaciones */
        .modal-lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }
        .modal-lightbox.active {
            display: flex;
        }
        .modal-lightbox img {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
        }
        .modal-close-btn {
            position: absolute;
            top: 25px;
            right: 35px;
            color: #ffffff;
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
        }
    </style>

    <!-- Hero Header -->
    <div class="inst-header-hero">
        <h1>Directorio y Publicaciones Oficiales</h1>
        <p>Explora todas las universidades públicas, privadas, institutos técnicos y las últimas publicaciones y publicidades académicas en un solo lugar.</p>
    </div>

    <!-- 2 Botones de Selección Principal -->
    <div class="main-tab-selector">
        <button type="button" class="tab-btn-main <?php echo ($tabActivo === 'disponibles') ? 'active' : ''; ?>" id="btnTabDisponibles" onclick="cambiarPestana('disponibles')">
            <span>🏛️</span>
            <span>Instituciones disponibles</span>
            <span class="tab-badge"><?php echo count($instituciones); ?></span>
        </button>

        <button type="button" class="tab-btn-main <?php echo ($tabActivo === 'publicaciones') ? 'active' : ''; ?>" id="btnTabPublicaciones" onclick="cambiarPestana('publicaciones')">
            <span>📢</span>
            <span>Publicaciones</span>
            <span class="tab-badge"><?php echo count($publicaciones); ?></span>
        </button>
    </div>

    <!-- ========================================== -->
    <!-- CONTENIDO 1: INSTITUCIONES DISPONIBLES     -->
    <!-- ========================================== -->
    <div id="seccionDisponibles" style="<?php echo ($tabActivo === 'disponibles') ? 'display: block;' : 'display: none;'; ?>">
        
        <!-- Buscador -->
        <div class="search-container">
            <span class="search-icon-pos">🔍</span>
            <input type="text" id="buscadorInst" class="search-input-styled" placeholder="Buscar institución por nombre, sigla o palabra clave (ej. UMSA, UNIFRANZ, INCOS, CBA)..." onkeyup="filtrarInstituciones()">
        </div>

        <!-- Filtros por Catálogo (Sub-chips) -->
        <div class="catalogo-chips-bar">
            <button type="button" class="chip-cat-btn active" onclick="filtrarCategoria('todas', this)">Todas (<?php echo count($instituciones); ?>)</button>
            <button type="button" class="chip-cat-btn" onclick="filtrarCategoria('publicas', this)">🏛️ Universidades Públicas (<?php echo count($catalogos['publicas']); ?>)</button>
            <button type="button" class="chip-cat-btn" onclick="filtrarCategoria('privadas', this)">🎓 Universidades Privadas (<?php echo count($catalogos['privadas']); ?>)</button>
            <button type="button" class="chip-cat-btn" onclick="filtrarCategoria('tecnicos', this)">⚙️ Institutos Técnicos (<?php echo count($catalogos['tecnicos']); ?>)</button>
            <button type="button" class="chip-cat-btn" onclick="filtrarCategoria('especiales', this)">⭐ Especiales / Academias (<?php echo count($catalogos['especiales']); ?>)</button>
        </div>

        <!-- Catálogo 1: Universidades Públicas -->
        <div class="catalogo-section-block" id="bloque-publicas">
            <div class="catalogo-section-title">
                <h2>🏛️ Universidades Públicas</h2>
                <span class="count-pill"><?php echo count($catalogos['publicas']); ?> registradas</span>
            </div>
            <?php if (empty($catalogos['publicas'])): ?>
                <div class="empty-placeholder-box" style="padding: 30px;">No hay universidades públicas registradas actualmente.</div>
            <?php else: ?>
                <div class="instituciones-grid">
                    <?php foreach ($catalogos['publicas'] as $inst): 
                        $ci = $inst['CI_usu'] ?? '';
                        $sedes = $sedesByCi[$ci] ?? [];
                        $carrerasCount = $carrerasCountByCi[$ci] ?? 0;
                        $busqText = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['descripcion'] ?? ''));
                    ?>
                        <div class="inst-card item-institucion" data-cat="publicas" data-busqueda="<?php echo htmlspecialchars($busqText); ?>">
                            <div>
                                <div class="inst-card-top">
                                    <div class="inst-avatar">
                                        <?php if (!empty($inst['foto_perfil'])): ?>
                                            <img src="<?php echo htmlspecialchars($inst['foto_perfil']); ?>" alt="Logo">
                                        <?php else: ?>
                                            <span class="inst-avatar-placeholder">🏛️</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="inst-card-meta">
                                        <span class="inst-badge-cat cat-badge-publica">Universidad Pública</span>
                                        <h3 class="inst-card-title"><?php echo htmlspecialchars($inst['nombre_institucion']); ?></h3>
                                    </div>
                                </div>

                                <p class="inst-desc-preview"><?php echo htmlspecialchars($inst['descripcion'] ?: 'Institución pública autónoma de educación superior.'); ?></p>

                                <div class="inst-stats-row">
                                    <span class="inst-stat-pill">📍 <?php echo count($sedes); ?> <?php echo count($sedes) === 1 ? 'Sede' : 'Sedes'; ?></span>
                                    <span class="inst-stat-pill">🎓 <?php echo $carrerasCount; ?> Carreras</span>
                                    <?php if (!empty($inst['verificado'])): ?>
                                        <span class="inst-stat-pill" style="color: #34d399;">✓ Acreditada</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="inst-card-actions">
                                <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($ci); ?>" class="btn-ver-perfil">
                                    Ver Perfil y Carreras →
                                </a>
                                <?php if (!empty($inst['sitio_web'])): ?>
                                    <a href="<?php echo htmlspecialchars($inst['sitio_web']); ?>" target="_blank" class="link-sitio-ext">Sitio Web ↗</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Catálogo 2: Universidades Privadas -->
        <div class="catalogo-section-block" id="bloque-privadas">
            <div class="catalogo-section-title">
                <h2>🎓 Universidades Privadas</h2>
                <span class="count-pill"><?php echo count($catalogos['privadas']); ?> registradas</span>
            </div>
            <?php if (empty($catalogos['privadas'])): ?>
                <div class="empty-placeholder-box" style="padding: 30px;">No hay universidades privadas registradas actualmente.</div>
            <?php else: ?>
                <div class="instituciones-grid">
                    <?php foreach ($catalogos['privadas'] as $inst): 
                        $ci = $inst['CI_usu'] ?? '';
                        $sedes = $sedesByCi[$ci] ?? [];
                        $carrerasCount = $carrerasCountByCi[$ci] ?? 0;
                        $busqText = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['descripcion'] ?? ''));
                    ?>
                        <div class="inst-card item-institucion" data-cat="privadas" data-busqueda="<?php echo htmlspecialchars($busqText); ?>">
                            <div>
                                <div class="inst-card-top">
                                    <div class="inst-avatar">
                                        <?php if (!empty($inst['foto_perfil'])): ?>
                                            <img src="<?php echo htmlspecialchars($inst['foto_perfil']); ?>" alt="Logo">
                                        <?php else: ?>
                                            <span class="inst-avatar-placeholder">🎓</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="inst-card-meta">
                                        <span class="inst-badge-cat cat-badge-privada">Universidad Privada</span>
                                        <h3 class="inst-card-title"><?php echo htmlspecialchars($inst['nombre_institucion']); ?></h3>
                                    </div>
                                </div>

                                <p class="inst-desc-preview"><?php echo htmlspecialchars($inst['descripcion'] ?: 'Institución privada autorizada por el Ministerio de Educación.'); ?></p>

                                <div class="inst-stats-row">
                                    <span class="inst-stat-pill">📍 <?php echo count($sedes); ?> <?php echo count($sedes) === 1 ? 'Sede' : 'Sedes'; ?></span>
                                    <span class="inst-stat-pill">🎓 <?php echo $carrerasCount; ?> Carreras</span>
                                    <?php if (!empty($inst['verificado'])): ?>
                                        <span class="inst-stat-pill" style="color: #34d399;">✓ Acreditada</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="inst-card-actions">
                                <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($ci); ?>" class="btn-ver-perfil">
                                    Ver Perfil y Carreras →
                                </a>
                                <?php if (!empty($inst['sitio_web'])): ?>
                                    <a href="<?php echo htmlspecialchars($inst['sitio_web']); ?>" target="_blank" class="link-sitio-ext">Sitio Web ↗</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Catálogo 3: Institutos Técnicos -->
        <div class="catalogo-section-block" id="bloque-tecnicos">
            <div class="catalogo-section-title">
                <h2>⚙️ Institutos Técnicos</h2>
                <span class="count-pill"><?php echo count($catalogos['tecnicos']); ?> registrados</span>
            </div>
            <?php if (empty($catalogos['tecnicos'])): ?>
                <div class="empty-placeholder-box" style="padding: 30px;">No hay institutos técnicos registrados actualmente.</div>
            <?php else: ?>
                <div class="instituciones-grid">
                    <?php foreach ($catalogos['tecnicos'] as $inst): 
                        $ci = $inst['CI_usu'] ?? '';
                        $sedes = $sedesByCi[$ci] ?? [];
                        $carrerasCount = $carrerasCountByCi[$ci] ?? 0;
                        $busqText = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['descripcion'] ?? ''));
                    ?>
                        <div class="inst-card item-institucion" data-cat="tecnicos" data-busqueda="<?php echo htmlspecialchars($busqText); ?>">
                            <div>
                                <div class="inst-card-top">
                                    <div class="inst-avatar">
                                        <?php if (!empty($inst['foto_perfil'])): ?>
                                            <img src="<?php echo htmlspecialchars($inst['foto_perfil']); ?>" alt="Logo">
                                        <?php else: ?>
                                            <span class="inst-avatar-placeholder">⚙️</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="inst-card-meta">
                                        <span class="inst-badge-cat cat-badge-tecnico">Instituto Técnico Superior</span>
                                        <h3 class="inst-card-title"><?php echo htmlspecialchars($inst['nombre_institucion']); ?></h3>
                                    </div>
                                </div>

                                <p class="inst-desc-preview"><?php echo htmlspecialchars($inst['descripcion'] ?: 'Formación técnica y tecnológica superior con rápida inserción laboral.'); ?></p>

                                <div class="inst-stats-row">
                                    <span class="inst-stat-pill">📍 <?php echo count($sedes); ?> <?php echo count($sedes) === 1 ? 'Sede' : 'Sedes'; ?></span>
                                    <span class="inst-stat-pill">🎓 <?php echo $carrerasCount; ?> Carreras</span>
                                    <?php if (!empty($inst['verificado'])): ?>
                                        <span class="inst-stat-pill" style="color: #34d399;">✓ Acreditada</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="inst-card-actions">
                                <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($ci); ?>" class="btn-ver-perfil">
                                    Ver Perfil y Carreras →
                                </a>
                                <?php if (!empty($inst['sitio_web'])): ?>
                                    <a href="<?php echo htmlspecialchars($inst['sitio_web']); ?>" target="_blank" class="link-sitio-ext">Sitio Web ↗</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Catálogo 4: Especiales / Academias -->
        <div class="catalogo-section-block" id="bloque-especiales">
            <div class="catalogo-section-title">
                <h2>⭐ Especiales (Idiomas, Academias y Artes)</h2>
                <span class="count-pill"><?php echo count($catalogos['especiales']); ?> registrados</span>
            </div>
            <?php if (empty($catalogos['especiales'])): ?>
                <div class="empty-placeholder-box" style="padding: 30px;">No hay centros especiales registrados actualmente.</div>
            <?php else: ?>
                <div class="instituciones-grid">
                    <?php foreach ($catalogos['especiales'] as $inst): 
                        $ci = $inst['CI_usu'] ?? '';
                        $sedes = $sedesByCi[$ci] ?? [];
                        $carrerasCount = $carrerasCountByCi[$ci] ?? 0;
                        $busqText = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['descripcion'] ?? ''));
                    ?>
                        <div class="inst-card item-institucion" data-cat="especiales" data-busqueda="<?php echo htmlspecialchars($busqText); ?>">
                            <div>
                                <div class="inst-card-top">
                                    <div class="inst-avatar">
                                        <?php if (!empty($inst['foto_perfil'])): ?>
                                            <img src="<?php echo htmlspecialchars($inst['foto_perfil']); ?>" alt="Logo">
                                        <?php else: ?>
                                            <span class="inst-avatar-placeholder">⭐</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="inst-card-meta">
                                        <span class="inst-badge-cat cat-badge-especial">Especial / Idiomas</span>
                                        <h3 class="inst-card-title"><?php echo htmlspecialchars($inst['nombre_institucion']); ?></h3>
                                    </div>
                                </div>

                                <p class="inst-desc-preview"><?php echo htmlspecialchars($inst['descripcion'] ?: 'Programas especializados, certificaciones internacionales y desarrollo de talentos.'); ?></p>

                                <div class="inst-stats-row">
                                    <span class="inst-stat-pill">📍 <?php echo count($sedes); ?> <?php echo count($sedes) === 1 ? 'Sede' : 'Sedes'; ?></span>
                                    <span class="inst-stat-pill">🎓 <?php echo $carrerasCount; ?> Programas</span>
                                    <?php if (!empty($inst['verificado'])): ?>
                                        <span class="inst-stat-pill" style="color: #34d399;">✓ Oficial</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="inst-card-actions">
                                <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($ci); ?>" class="btn-ver-perfil">
                                    Ver Perfil y Carreras →
                                </a>
                                <?php if (!empty($inst['sitio_web'])): ?>
                                    <a href="<?php echo htmlspecialchars($inst['sitio_web']); ?>" target="_blank" class="link-sitio-ext">Sitio Web ↗</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- ========================================== -->
    <!-- CONTENIDO 2: PUBLICACIONES (PUBLICIDADES)  -->
    <!-- ========================================== -->
    <div id="seccionPublicaciones" style="<?php echo ($tabActivo === 'publicaciones') ? 'display: block;' : 'display: none;'; ?>">
        
        <!-- Buscador para Publicaciones -->
        <div class="search-container">
            <span class="search-icon-pos">🔍</span>
            <input type="text" id="buscadorPub" class="search-input-styled" placeholder="Buscar avisos o promociones por institución, título o tema (ej. becas, inscripciones, descuento)..." onkeyup="filtrarPublicaciones()">
        </div>

        <div class="publicaciones-container">
            <?php if (empty($publicaciones)): ?>
                <div class="empty-placeholder-box">
                    <div class="icon">📰</div>
                    <h3 style="color: var(--text-primary); margin-bottom: 8px;">No hay publicaciones disponibles en este momento</h3>
                    <p>Las instituciones registradas aún no han publicado nuevos comunicados o afiches publicitarios.</p>
                </div>
            <?php else: ?>
                <div class="pub-feed-grid">
                    <?php foreach ($publicaciones as $pub): 
                        $pubSearchText = strtolower(($pub['nombre_institucion'] ?? '') . ' ' . ($pub['titulo'] ?? '') . ' ' . ($pub['descripcion'] ?? ''));
                    ?>
                        <div class="pub-card item-publicacion" data-busqueda="<?php echo htmlspecialchars($pubSearchText); ?>">
                            
                            <!-- Cabecera de la Publicación -->
                            <div class="pub-header">
                                <div class="pub-author-avatar">
                                    <?php if (!empty($pub['foto_perfil'])): ?>
                                        <img src="<?php echo htmlspecialchars($pub['foto_perfil']); ?>" alt="Logo">
                                    <?php else: ?>
                                        <span style="font-size: 20px;">🏛️</span>
                                    <?php endif; ?>
                                </div>
                                <div class="pub-author-info">
                                    <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($pub['CI_usu']); ?>" class="pub-author-name" title="<?php echo htmlspecialchars($pub['nombre_institucion']); ?>">
                                        <?php echo htmlspecialchars($pub['nombre_institucion']); ?>
                                        <?php if (!empty($pub['verificado'])): ?>
                                            <span style="color: #34d399; font-size: 13px;" title="Verificada">✓</span>
                                        <?php endif; ?>
                                    </a>
                                    <div class="pub-time">
                                        <span>📅 <?php echo date('d/m/Y H:i', strtotime($pub['fecha'])); ?></span>
                                    </div>
                                </div>
                                <span class="pub-badge-ad">Publicidad</span>
                            </div>

                            <!-- Foto o Afiche Publicitario -->
                            <?php if (!empty($pub['imagen'])): ?>
                                <div class="pub-image-box" onclick="abrirLightbox('<?php echo htmlspecialchars($pub['imagen']); ?>')">
                                    <img src="<?php echo htmlspecialchars($pub['imagen']); ?>" alt="<?php echo htmlspecialchars($pub['titulo']); ?>">
                                    <span class="pub-zoom-pill">🔍 Clic para ampliar</span>
                                </div>
                            <?php endif; ?>

                            <!-- Contenido del Anuncio -->
                            <div class="pub-body">
                                <h3 class="pub-title"><?php echo htmlspecialchars($pub['titulo']); ?></h3>
                                <?php if (!empty($pub['descripcion'])): ?>
                                    <p class="pub-text"><?php echo nl2br(htmlspecialchars($pub['descripcion'])); ?></p>
                                <?php endif; ?>

                                <!-- Acciones del Anuncio -->
                                <div class="pub-footer">
                                    <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($pub['CI_usu']); ?>" class="btn-pub-action">
                                        🏛️ Ver Institución
                                    </a>

                                    <?php if (!empty($pub['telefono'])): ?>
                                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $pub['telefono']); ?>" target="_blank" class="btn-pub-action" style="color: #34d399; border-color: rgba(16, 185, 129, 0.3);">
                                            💬 Contactar WhatsApp
                                        </a>
                                    <?php endif; ?>

                                    <?php if (!empty($pub['sitio_web'])): ?>
                                        <a href="<?php echo htmlspecialchars($pub['sitio_web']); ?>" target="_blank" class="btn-pub-action">
                                            🌐 Sitio Web ↗
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Modal Lightbox para Ampliar Fotos de Publicaciones -->
    <div id="modalLightbox" class="modal-lightbox" onclick="cerrarLightbox()">
        <button class="modal-close-btn" onclick="cerrarLightbox()">&times;</button>
        <img id="imgLightbox" src="" alt="Publicidad Ampliada" onclick="event.stopPropagation()">
    </div>

</div>

<script>
    // Cambio entre los 2 botones principales ("instituciones disponibles" vs "publicaciones")
    function cambiarPestana(tipo) {
        const btnDisp = document.getElementById('btnTabDisponibles');
        const btnPub = document.getElementById('btnTabPublicaciones');
        const secDisp = document.getElementById('seccionDisponibles');
        const secPub = document.getElementById('seccionPublicaciones');

        if (tipo === 'publicaciones') {
            btnDisp.classList.remove('active');
            btnPub.classList.add('active');
            secDisp.style.display = 'none';
            secPub.style.display = 'block';
        } else {
            btnPub.classList.remove('active');
            btnDisp.classList.add('active');
            secPub.style.display = 'none';
            secDisp.style.display = 'block';
        }

        // Actualizar URL sin recargar
        const url = new URL(window.location);
        url.searchParams.set('tab', tipo);
        window.history.replaceState({}, '', url);
    }

    // Filtro por sub-categorías de Catálogo (Públicas, Privadas, Técnicos, Especiales)
    function filtrarCategoria(cat, elemento) {
        const chips = document.querySelectorAll('.chip-cat-btn');
        chips.forEach(c => c.classList.remove('active'));
        elemento.classList.add('active');

        const bloques = ['publicas', 'privadas', 'tecnicos', 'especiales'];
        bloques.forEach(b => {
            const el = document.getElementById('bloque-' + b);
            if (el) {
                if (cat === 'todas' || cat === b) {
                    el.style.display = 'block';
                } else {
                    el.style.display = 'none';
                }
            }
        });
    }

    // Buscador en tiempo real de Instituciones
    function filtrarInstituciones() {
        const query = document.getElementById('buscadorInst').value.toLowerCase().trim();
        const items = document.querySelectorAll('.item-institucion');

        items.forEach(card => {
            const data = card.getAttribute('data-busqueda') || '';
            if (data.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Buscador en tiempo real de Publicaciones / Publicidades
    function filtrarPublicaciones() {
        const query = document.getElementById('buscadorPub').value.toLowerCase().trim();
        const items = document.querySelectorAll('.item-publicacion');

        items.forEach(card => {
            const data = card.getAttribute('data-busqueda') || '';
            if (data.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Lightbox modal para afiches
    function abrirLightbox(src) {
        const modal = document.getElementById('modalLightbox');
        const img = document.getElementById('imgLightbox');
        img.src = src;
        modal.classList.add('active');
    }

    function cerrarLightbox() {
        const modal = document.getElementById('modalLightbox');
        modal.classList.remove('active');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            cerrarLightbox();
        }
    });
</script>
