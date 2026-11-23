<?php
$institucion = $GLOBALS['perfilInstitucion'] ?? null;
$anuncios = $GLOBALS['anunciosInstitucion'] ?? [];
$sedes = $GLOBALS['sedesInstitucion'] ?? [];
$carreras = $GLOBALS['carrerasInstitucion'] ?? [];
?>
<div class="inst-profile-container">
    <style>
        .inst-profile-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 0 60px 0;
            color: var(--text-primary);
        }

        .inst-hero {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 35px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 35px;
            box-shadow: var(--shadow-card);
        }
        @media (max-width: 768px) {
            .inst-hero {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }
        }

        .inst-logo-box {
            width: 110px;
            height: 110px;
            border-radius: 18px;
            background: var(--bg-input);
            border: 2px solid var(--primary-glow);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .inst-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .inst-logo-placeholder {
            font-size: 45px;
        }

        .inst-meta {
            flex: 1;
        }
        .inst-title-row {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .inst-title-row h1 {
            font-size: 26px;
            color: var(--text-primary);
            font-weight: 700;
        }
        .badge-verified {
            background: var(--accent-emerald-soft);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .inst-desc-text {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 16px;
            max-width: 750px;
        }
        .inst-contact-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .chip {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .chip a {
            color: var(--primary-400);
            text-decoration: none;
        }
        .chip-link:hover {
            border-color: var(--primary-500);
            color: var(--primary-500);
            background: var(--bg-card-hover);
        }

        /* Section Headings */
        .section-box {
            margin-bottom: 45px;
        }
        .section-box-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .section-box-header h2 {
            font-size: 20px;
            color: var(--text-primary);
            font-weight: 600;
        }
        .section-box-header span.count {
            background: var(--primary-soft);
            color: var(--primary-400);
            font-size: 12px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 12px;
        }

        /* Anuncios Feed */
        .anuncios-grid-public {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }
        .anuncio-pub-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        .anuncio-pub-card:hover {
            transform: translateY(-4px);
            border-color: var(--border-medium);
            box-shadow: var(--shadow-pop);
        }
        .anuncio-pub-img {
            width: 100%;
            height: 220px;
            background: #0e0e0e;
            overflow: hidden;
        }
        .anuncio-pub-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .anuncio-pub-img img:hover {
            transform: scale(1.04);
        }
        .anuncio-pub-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .anuncio-pub-date {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }
        .anuncio-pub-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .anuncio-pub-desc {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Carreras Grid */
        .carreras-grid-public {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .carrera-pub-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            box-shadow: var(--shadow-card);
        }
        .carrera-pub-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
        }
        .carrera-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .tag-pill {
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--bg-input);
            color: var(--text-muted);
            border: 1px solid var(--border-subtle);
        }
        .tag-blue { background: var(--primary-soft); color: var(--primary-400); border-color: rgba(59, 130, 246, 0.25); }
        .tag-green { background: var(--accent-emerald-soft); color: var(--accent-emerald); border-color: rgba(16, 185, 129, 0.25); }

        /* Sedes Grid */
        .sedes-grid-public {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .sede-pub-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 20px;
            box-shadow: var(--shadow-card);
        }
        .sede-pub-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .sede-pub-info {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .empty-box-note {
            background: #141414;
            border: 1px dashed rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 30px;
            text-align: center;
            color: #9ca3af;
            font-size: 14px;
        }
    </style>

    <?php if (!$institucion): ?>
        <div class="empty-box-note">
            <h2 style="color: #fff; margin-bottom: 10px;">Institución no encontrada</h2>
            <p>No se encontró la información de la institución seleccionada.</p>
            <br>
            <a href="/SISVOX/PUBLIC/index.php?route=instituciones" class="btn-primary" style="display:inline-block; text-decoration: none;">Ver Directorio de Instituciones</a>
        </div>
    <?php else: ?>

        <!-- Hero Header -->
        <div class="inst-hero">
            <div class="inst-logo-box">
                <?php if (!empty($institucion['foto_perfil'])): ?>
                    <img src="<?php echo htmlspecialchars($institucion['foto_perfil']); ?>" alt="Logo <?php echo htmlspecialchars($institucion['nombre_institucion']); ?>">
                <?php else: ?>
                    <span class="inst-logo-placeholder">🏛️</span>
                <?php endif; ?>
            </div>

            <div class="inst-meta">
                <div class="inst-title-row">
                    <h1><?php echo htmlspecialchars($institucion['nombre_institucion'] ?? 'Institución'); ?></h1>
                    <?php if (!empty($institucion['verificado'])): ?>
                        <span class="badge-verified">✓ Institución Verificada</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($institucion['descripcion'])): ?>
                    <p class="inst-desc-text"><?php echo nl2br(htmlspecialchars($institucion['descripcion'])); ?></p>
                <?php else: ?>
                    <p class="inst-desc-text" style="font-style: italic;">Institución de educación superior y técnica registrada en la plataforma SISVO.</p>
                <?php endif; ?>

                <div class="inst-contact-chips">
                    <?php if (!empty($institucion['telefono'])): ?>
                        <div class="chip">📞 <?php echo htmlspecialchars($institucion['telefono']); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($institucion['sitio_web'])): ?>
                        <a href="<?php echo htmlspecialchars($institucion['sitio_web']); ?>" target="_blank" class="chip chip-link">
                            🌐 Sitio Web Oficial ↗
                        </a>
                    <?php endif; ?>
                    <a href="/SISVOX/PUBLIC/index.php?route=instituciones" class="chip chip-link">
                        ← Volver al Directorio
                    </a>
                </div>
            </div>
        </div>

        <!-- Sección 1: Anuncios y Noticias con Fotos -->
        <div class="section-box">
            <div class="section-box-header">
                <h2>📢 Anuncios y Novedades</h2>
                <span class="count"><?php echo count($anuncios); ?></span>
            </div>

            <?php if (empty($anuncios)): ?>
                <div class="empty-box-note">
                    Esta institución no tiene anuncios o afiches publicados actualmente.
                </div>
            <?php else: ?>
                <div class="anuncios-grid-public">
                    <?php foreach ($anuncios as $item): ?>
                        <div class="anuncio-pub-card">
                            <?php if (!empty($item['imagen'])): ?>
                                <div class="anuncio-pub-img">
                                    <a href="<?php echo htmlspecialchars($item['imagen']); ?>" target="_blank" title="Ver imagen en tamaño completo">
                                        <img src="<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['titulo']); ?>">
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="anuncio-pub-body">
                                <div class="anuncio-pub-date">📅 Publicado: <?php echo date('d/m/Y H:i', strtotime($item['fecha'])); ?></div>
                                <h3 class="anuncio-pub-title"><?php echo htmlspecialchars($item['titulo']); ?></h3>
                                <?php if (!empty($item['descripcion'])): ?>
                                    <p class="anuncio-pub-desc"><?php echo nl2br(htmlspecialchars($item['descripcion'])); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sección 2: Oferta Académica / Carreras -->
        <div class="section-box">
            <div class="section-box-header">
                <h2>🎓 Carreras Ofertadas</h2>
                <span class="count"><?php echo count($carreras); ?></span>
            </div>

            <?php if (empty($carreras)): ?>
                <div class="empty-box-note">
                    No hay carreras registradas para esta institución actualmente.
                </div>
            <?php else: ?>
                <div class="carreras-grid-public">
                    <?php foreach ($carreras as $c): ?>
                        <div class="carrera-pub-card">
                            <h3 class="carrera-pub-title"><?php echo htmlspecialchars($c['nombre_carrera']); ?></h3>
                            <div class="carrera-tags">
                                <?php if (!empty($c['nivel_academico'])): ?>
                                    <span class="tag-pill tag-blue"><?php echo htmlspecialchars($c['nivel_academico']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($c['duracion'])): ?>
                                    <span class="tag-pill tag-green">⏱️ <?php echo htmlspecialchars($c['duracion']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($c['nombre_sede'])): ?>
                                    <span class="tag-pill">📍 <?php echo htmlspecialchars($c['nombre_sede']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($c['descripcion'])): ?>
                                <p style="font-size: 13px; color: #9ca3af; margin-top: 6px; line-height: 1.5;">
                                    <?php echo htmlspecialchars($c['descripcion']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sección 3: Sedes y Campus -->
        <div class="section-box">
            <div class="section-box-header">
                <h2>🏢 Sedes y Campus</h2>
                <span class="count"><?php echo count($sedes); ?></span>
            </div>

            <?php if (empty($sedes)): ?>
                <div class="empty-box-note">
                    No hay sedes registradas para esta institución.
                </div>
            <?php else: ?>
                <div class="sedes-grid-public">
                    <?php foreach ($sedes as $s): ?>
                        <div class="sede-pub-card">
                            <h3 class="sede-pub-title">📍 <?php echo htmlspecialchars($s['nombre_sede']); ?></h3>
                            <div class="sede-pub-info">
                                <p><strong>Ciudad:</strong> <?php echo htmlspecialchars($s['ciudad'] ?? 'No especificada'); ?></p>
                                <p><strong>Dirección:</strong> <?php echo htmlspecialchars($s['direccion'] ?? 'No especificada'); ?></p>
                                <?php if (!empty($s['telefono_sede'])): ?>
                                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($s['telefono_sede']); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($s['url_maps'])): ?>
                                <div style="margin-top: 12px;">
                                    <a href="<?php echo htmlspecialchars($s['url_maps']); ?>" target="_blank" style="color: #38bdf8; font-size: 13px; text-decoration: none; font-weight: 500;">
                                        Ver en Google Maps ↗
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>
