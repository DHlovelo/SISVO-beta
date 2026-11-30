<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$test = $GLOBALS['misCarrerasTest'] ?? null;
$sugerencias = $GLOBALS['misCarrerasSugeridas'] ?? [];
$carreras = $GLOBALS['misCarreras'] ?? [];
$conteos = $GLOBALS['misCarrerasConteos'] ?? ['todas' => 0, 'publica' => 0, 'privada' => 0, 'tecnico' => 0, 'especial' => 0];
$recienTerminado = isset($_GET['nuevo']);
?>
<div class="miscarreras-wrap">
    <style>
        .miscarreras-wrap {
            max-width: 1160px;
            margin: 0 auto;
            padding: 10px 0 60px;
            animation: sisvoFadeUp 0.45s ease-out both;
        }
        .mc-nuevo-banner {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.16), rgba(6, 182, 212, 0.16));
            border: 1px solid rgba(16, 185, 129, 0.4);
            border-radius: 18px;
            padding: 18px 24px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--shadow-card);
        }
        .mc-nuevo-banner strong {
            color: var(--accent-emerald);
            display: block;
            font-size: 16px;
            margin-bottom: 3px;
        }
        .mc-nuevo-banner p {
            color: var(--text-secondary);
            font-size: 13.5px;
            margin: 0;
        }
        .mc-hero {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 28px;
            box-shadow: var(--shadow-card);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 24px;
        }
        .mc-hero-left {
            flex: 1;
            min-width: 280px;
        }
        .mc-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(56, 189, 248, 0.3);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 12px;
        }
        .mc-hero h1 {
            font-size: clamp(24px, 3.6vw, 34px);
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        .mc-hero p {
            color: var(--text-muted);
            font-size: 14.5px;
            line-height: 1.6;
            max-width: 640px;
        }
        .mc-mbti-card {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.14), rgba(139, 92, 246, 0.16));
            border: 1px solid rgba(99, 102, 241, 0.4);
            border-radius: 20px;
            padding: 20px 24px;
            min-width: 250px;
            text-align: center;
        }
        .mc-mbti-gif {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid rgba(99,102,241,0.6);
            object-fit: cover;
            margin-bottom: 10px;
        }
        .mc-mbti-code {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: 2px;
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .mc-mbti-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }
        .mc-mbti-sig {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }
        .mc-mbti-link {
            font-size: 12.5px;
            color: var(--primary-400);
            text-decoration: none;
            font-weight: 600;
        }
        .mc-sug-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }
        .mc-sug-tag {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .mc-controls {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 28px;
        }
        .mc-filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .mc-filter-btn {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-card);
        }
        .mc-filter-btn:hover {
            color: var(--text-primary);
            border-color: var(--primary-500);
            transform: translateY(-1px);
        }
        .mc-filter-btn.active {
            background: var(--brand-gradient);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 8px 22px -6px var(--primary-glow);
        }
        .mc-filter-count {
            background: rgba(255, 255, 255, 0.16);
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11.5px;
        }
        .mc-filter-btn:not(.active) .mc-filter-count {
            background: var(--primary-soft);
            color: var(--primary-400);
        }
        .mc-search {
            width: 100%;
            max-width: 520px;
            padding: 13px 20px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-card);
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            box-shadow: var(--shadow-card);
        }
        .mc-search:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }
        .mc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 24px;
        }
        .mc-card {
            background: var(--bg-card);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-card);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .mc-card:hover {
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.45);
            box-shadow: var(--shadow-pop);
        }
        .mc-card-badges {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .mc-badge-inst {
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(56, 189, 248, 0.28);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            text-transform: uppercase;
        }
        .mc-badge-tipo {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .tipo-publica { background: rgba(59, 130, 246, 0.16); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
        .tipo-privada { background: rgba(168, 85, 247, 0.16); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); }
        .tipo-tecnico { background: rgba(16, 185, 129, 0.16); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
        .tipo-especial { background: rgba(245, 158, 11, 0.16); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
        .mc-card h3 {
            font-size: 19px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
            line-height: 1.35;
        }
        .mc-match-pill {
            display: inline-block;
            background: var(--accent-emerald-soft);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.28);
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 8px;
            margin-bottom: 12px;
        }
        .mc-meta {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .mc-desc {
            font-size: 13.5px;
            color: var(--text-secondary);
            line-height: 1.55;
            margin-bottom: 18px;
        }
        .mc-card-footer {
            border-top: 1px solid var(--border-subtle);
            padding-top: 14px;
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .mc-nivel {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            background: var(--bg-input);
            padding: 4px 10px;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
        }
        .mc-btn-ver {
            background: var(--brand-gradient);
            color: #ffffff;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 15px;
            border-radius: 999px;
            box-shadow: 0 4px 12px var(--primary-glow);
        }
        .mc-empty {
            text-align: center;
            padding: 55px 24px;
            background: var(--bg-card);
            border: 1px dashed var(--border-medium);
            border-radius: 22px;
            color: var(--text-muted);
        }
        .mc-empty h2, .mc-empty h3 {
            color: var(--text-primary);
            margin-bottom: 10px;
        }
    </style>

    <?php if (!$test): ?>
        <div class="mc-empty">
            <div style="font-size: 46px; margin-bottom: 14px;">📝</div>
            <h2>Aún no has realizado tu Test Vocacional MBTI</h2>
            <p style="max-width: 560px; margin: 0 auto 24px; line-height: 1.6;">
                Completa el test vocacional de SISVO para conocer tu perfil psicológico y ver aquí únicamente las carreras publicadas por las instituciones que coinciden con tus resultados.
            </p>
            <a href="/SISVOX/test" class="btn-primary">Comenzar Test Vocacional &rarr;</a>
        </div>
    <?php else: ?>

        <?php if ($recienTerminado): ?>
            <div class="mc-nuevo-banner">
                <div style="font-size: 28px;">🎉</div>
                <div>
                    <strong>¡Test vocacional completado y guardado en tu cuenta!</strong>
                    <p>Estas son las carreras publicadas por las instituciones de SISVO que coinciden con tu perfil <strong><?= htmlspecialchars($test['mbti_tipo']) ?></strong>.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="mc-hero">
            <div class="mc-hero-left">
                <span class="mc-pill">🎯 Tus Carreras Afines</span>
                <h1>Mis Carreras Recomendadas</h1>
                <p>Mostrando únicamente las carreras publicadas por las instituciones registradas que se ajustan a tu resultado oficial del Test Vocacional MBTI.</p>
                <?php if ($sugerencias): ?>
                    <div class="mc-sug-list">
                        <?php foreach ($sugerencias as $sug): ?>
                            <span class="mc-sug-tag">✓ <?= htmlspecialchars($sug) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mc-mbti-card">
                <?php
                $mbtiSigsC = ['E'=>'Extraversión','I'=>'Introversión','S'=>'Sensorial','N'=>'Intuitivo','T'=>'Racional','F'=>'Emocional','J'=>'Calificador','P'=>'Perceptivo'];
                $tipoC = $test['mbti_tipo'];
                $sigSignifC = implode(' · ', array_map(fn($l) => $mbtiSigsC[$l] ?? $l, str_split($tipoC)));
                ?>
                <img class="mc-mbti-gif"
                     src="/SISVOX/imgs/mbti/<?= htmlspecialchars($tipoC) ?>.gif"
                     alt="Personaje <?= htmlspecialchars($tipoC) ?>">
                <div class="mc-mbti-code"><?= htmlspecialchars($test['mbti_tipo']) ?></div>
                <div class="mc-mbti-sig"><?= htmlspecialchars($sigSignifC) ?></div>
                <div class="mc-mbti-name"><?= htmlspecialchars($test['mbti_nombre']) ?></div>
                <a href="/SISVOX/test" class="mc-mbti-link">Ver detalle completo del test &rarr;</a>
            </div>
        </div>

        <div class="mc-controls">
            <div class="mc-filter-bar" id="mcFilterBar">
                <button type="button" class="mc-filter-btn active" onclick="filtrarMisCarreras('todas', this)">
                    <span>✨ Todas</span>
                    <span class="mc-filter-count"><?= (int) $conteos['todas'] ?></span>
                </button>
                <button type="button" class="mc-filter-btn" onclick="filtrarMisCarreras('publica', this)">
                    <span>🏛️ Universidad Pública</span>
                    <span class="mc-filter-count"><?= (int) $conteos['publica'] ?></span>
                </button>
                <button type="button" class="mc-filter-btn" onclick="filtrarMisCarreras('privada', this)">
                    <span>🎓 Universidad Privada</span>
                    <span class="mc-filter-count"><?= (int) $conteos['privada'] ?></span>
                </button>
                <button type="button" class="mc-filter-btn" onclick="filtrarMisCarreras('tecnico', this)">
                    <span>⚙️ Instituto Técnico</span>
                    <span class="mc-filter-count"><?= (int) $conteos['tecnico'] ?></span>
                </button>
                <button type="button" class="mc-filter-btn" onclick="filtrarMisCarreras('especial', this)">
                    <span>⭐ Especial / Academia</span>
                    <span class="mc-filter-count"><?= (int) $conteos['especial'] ?></span>
                </button>
            </div>

            <input type="text" id="buscadorMisCarreras" class="mc-search" placeholder="🔍 Buscar dentro de tus carreras recomendadas (carrera, institución o ciudad)..." oninput="aplicarFiltrosMisCarreras()">
        </div>

        <div id="mcSinResultados" class="mc-empty" style="display: none;">
            <h3>No hay carreras en esta categoría con ese filtro</h3>
            <p>Prueba seleccionando «Todas» o cambiando el texto de búsqueda.</p>
        </div>

        <?php if (empty($carreras)): ?>
            <div class="mc-empty">
                <div style="font-size: 42px; margin-bottom: 12px;">🏛️</div>
                <h3>Ninguna institución ha publicado aún carreras exactas de tu perfil</h3>
                <p style="max-width: 560px; margin: 0 auto 20px;">
                    A medida que las universidades e institutos publiquen nuevas carreras afines a tus áreas recomendadas, aparecerán aquí automáticamente.
                </p>
                <a href="/SISVOX/instituciones" class="btn-outline">Explorar Directorio de Instituciones</a>
            </div>
        <?php else: ?>
            <div class="mc-grid" id="mcGrid">
                <?php foreach ($carreras as $c):
                    $busq = mb_strtolower(
                        ($c['nombre_carrera'] ?? '') . ' ' .
                        ($c['nombre_institucion'] ?? '') . ' ' .
                        ($c['nombre_sede'] ?? '') . ' ' .
                        ($c['ciudad'] ?? '') . ' ' .
                        ($c['afinidad_sugerida'] ?? ''),
                        'UTF-8'
                    );
                ?>
                    <article class="mc-card mc-item" data-tipo="<?= htmlspecialchars($c['tipo_categoria']) ?>" data-texto="<?= htmlspecialchars($busq) ?>">
                        <div>
                            <div class="mc-card-badges">
                                <span class="mc-badge-inst">🏛️ <?= htmlspecialchars($c['nombre_institucion']) ?></span>
                                <span class="mc-badge-tipo tipo-<?= htmlspecialchars($c['tipo_categoria']) ?>"><?= htmlspecialchars($c['tipo_etiqueta']) ?></span>
                            </div>

                            <h3><?= htmlspecialchars($c['nombre_carrera']) ?></h3>

                            <div class="mc-match-pill">
                                🎯 Afín a: <?= htmlspecialchars($c['afinidad_sugerida']) ?>
                            </div>

                            <div class="mc-meta">
                                <?php if (!empty($c['nombre_sede'])): ?>
                                    <div>📍 Sede: <strong><?= htmlspecialchars($c['nombre_sede']) ?></strong><?= !empty($c['ciudad']) ? ' (' . htmlspecialchars($c['ciudad']) . ')' : '' ?></div>
                                <?php endif; ?>
                                <?php if (!empty($c['duracion'])): ?>
                                    <div style="color: var(--accent-emerald); font-weight: 600;">⏱️ Duración: <?= htmlspecialchars($c['duracion']) ?></div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($c['descripcion'])): ?>
                                <p class="mc-desc"><?= nl2br(htmlspecialchars($c['descripcion'])) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="mc-card-footer">
                            <span class="mc-nivel"><?= htmlspecialchars($c['nivel'] ?? 'Carrera') ?></span>
                            <a href="/SISVOX/ver_institucion?ci=<?= urlencode($c['CI_usu'] ?? '') ?>" class="mc-btn-ver">
                                Ver Institución &rarr;
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
let mcTipoActivo = 'todas';

function filtrarMisCarreras(tipo, btn) {
    mcTipoActivo = tipo;
    document.querySelectorAll('.mc-filter-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    aplicarFiltrosMisCarreras();
}

function aplicarFiltrosMisCarreras() {
    const q = (document.getElementById('buscadorMisCarreras')?.value || '').toLowerCase().trim();
    const items = document.querySelectorAll('.mc-item');
    let visibles = 0;

    items.forEach(card => {
        const tipo = card.getAttribute('data-tipo') || '';
        const texto = card.getAttribute('data-texto') || '';
        const okTipo = (mcTipoActivo === 'todas' || tipo === mcTipoActivo);
        const okTexto = (q === '' || texto.includes(q));
        if (okTipo && okTexto) {
            card.style.display = 'flex';
            visibles++;
        } else {
            card.style.display = 'none';
        }
    });

    const sinRes = document.getElementById('mcSinResultados');
    if (sinRes) {
        sinRes.style.display = (visibles === 0 && items.length > 0) ? 'block' : 'none';
    }
}
</script>
