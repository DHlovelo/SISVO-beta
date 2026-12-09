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

// Configuración unificada de los 4 catálogos
$seccionesCatalogo = [
    'publicas' => [
        'titulo'             => 'Universidades Públicas',
        'bloqueTitulo'       => 'PÚBLICAS',
        'bloqueDesc'         => 'Universidades públicas y autónomas',
        'icono'              => '🏛️',
        'badge'              => 'Universidad Pública',
        'badgeClass'         => 'cat-badge-publica',
        'blockClass'         => 'cat-tile-ice',
        'accentColor'        => '#38bdf8',
        'countLabel'         => 'registradas',
        'countLabelSingular' => 'registrada',
        'fallbackDesc'       => 'Institución pública autónoma de educación superior.',
        'statLabel'          => 'Carreras',
        'statLabelSingular'  => 'Carrera',
        'verifiedText'       => '✓ Acreditada',
    ],
    'privadas' => [
        'titulo'             => 'Universidades Privadas',
        'bloqueTitulo'       => 'PRIVADAS',
        'bloqueDesc'         => 'Formación profesional y excelencia académica',
        'icono'              => '🎓',
        'badge'              => 'Universidad Privada',
        'badgeClass'         => 'cat-badge-privada',
        'blockClass'         => 'cat-tile-gold',
        'accentColor'        => '#ffae00',
        'countLabel'         => 'registradas',
        'countLabelSingular' => 'registrada',
        'fallbackDesc'       => 'Institución privada autorizada por el Ministerio de Educación.',
        'statLabel'          => 'Carreras',
        'statLabelSingular'  => 'Carrera',
        'verifiedText'       => '✓ Acreditada',
    ],
    'tecnicos' => [
        'titulo'             => 'Institutos Técnicos',
        'bloqueTitulo'       => 'TÉCNICOS',
        'bloqueDesc'         => 'Carreras técnicas y tecnológicas superiores',
        'icono'              => '⚙️',
        'badge'              => 'Instituto Técnico Superior',
        'badgeClass'         => 'cat-badge-tecnico',
        'blockClass'         => 'cat-tile-royal',
        'accentColor'        => '#10b981',
        'countLabel'         => 'registrados',
        'countLabelSingular' => 'registrado',
        'fallbackDesc'       => 'Formación técnica y tecnológica superior con rápida inserción laboral.',
        'statLabel'          => 'Carreras',
        'statLabelSingular'  => 'Carrera',
        'verifiedText'       => '✓ Acreditada',
    ],
    'especiales' => [
        'titulo'             => 'Especiales (Idiomas, Academias y Artes)',
        'bloqueTitulo'       => 'ESPECIALES',
        'bloqueDesc'         => 'Idiomas, academias y formación especializada',
        'icono'              => '⭐',
        'badge'              => 'Especial / Idiomas',
        'badgeClass'         => 'cat-badge-especial',
        'blockClass'         => 'cat-tile-navy',
        'accentColor'        => '#34d399',
        'countLabel'         => 'registrados',
        'countLabelSingular' => 'registrado',
        'fallbackDesc'       => 'Programas especializados, certificaciones internacionales y desarrollo de talentos.',
        'statLabel'          => 'Programas',
        'statLabelSingular'  => 'Programa',
        'verifiedText'       => '✓ Oficial',
    ],
];

// Helper autocontenido para resolver la foto de portada desde PUBLIC/IMGS/universidades/ (o PUBLIC/IMGS/)
if (!function_exists('sisvo_resolver_foto_universidad')) {
    function sisvo_resolver_foto_universidad(array $inst): string {
        if (!empty($inst['foto_portada'])) {
            return $inst['foto_portada'];
        }

        $dirUniversidades = __DIR__ . '/../../PUBLIC/IMGS/universidades/';
        $dirImgs = __DIR__ . '/../../PUBLIC/IMGS/';
        $texto = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['CI_usu'] ?? ''));

        $mapa = [
            'umsa'     => 'umsa.jpg',
            'upea'     => 'upea.jpg',
            'emi'      => 'emi.jpg',
            'militar'  => 'emi.jpg',
            'unifranz' => 'unifranz.jpg',
            'franz'    => 'unifranz.jpg',
            'ucb'      => 'ucb.jpg',
            'católica' => 'ucb.jpg',
            'catolica' => 'ucb.jpg',
            'udabol'   => 'udabol.jpg',
            'aquino'   => 'udabol.jpg',
            'upb'      => 'upb.jpg',
            'univalle' => 'univalle.jpg',
            'incos'    => 'incos.jpg',
            'itpdm'    => 'itpdm.jpg',
            'murillo'  => 'itpdm.jpg',
            'cba'      => 'cba.jpg',
        ];

        foreach ($mapa as $clave => $archivo) {
            if (strpos($texto, $clave) !== false) {
                $baseName = pathinfo($archivo, PATHINFO_FILENAME);
                foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                    $candidato = $baseName . '.' . $ext;
                    if (file_exists($dirUniversidades . $candidato)) {
                        return '/SISVOX/imgs/universidades/' . $candidato;
                    }
                    if (file_exists($dirImgs . $candidato)) {
                        return '/SISVOX/imgs/' . $candidato;
                    }
                }
            }
        }

        $disponibles = glob($dirUniversidades . '*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
        if (!empty($disponibles)) {
            sort($disponibles);
            $seed = (string) ($inst['CI_usu'] ?? $inst['nombre_institucion'] ?? '0');
            $idx = abs(crc32($seed)) % count($disponibles);
            return '/SISVOX/imgs/universidades/' . basename($disponibles[$idx]);
        }

        return '';
    }
}

// Helper para resolver el logo de cada institución desde PUBLIC/IMGS/logos/
if (!function_exists('sisvo_resolver_logo_universidad')) {
    function sisvo_resolver_logo_universidad(array $inst): string {
        if (!empty($inst['foto_perfil'])) {
            return $inst['foto_perfil'];
        }

        $dirLogos = __DIR__ . '/../../PUBLIC/IMGS/logos/';
        $texto = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['CI_usu'] ?? ''));

        $mapa = [
            'umsa'     => 'umsa',
            'upea'     => 'upea',
            'emi'      => 'emi',
            'militar'  => 'emi',
            'unifranz' => 'unifranz',
            'franz'    => 'unifranz',
            'ucb'      => 'ucb',
            'católica' => 'ucb',
            'catolica' => 'ucb',
            'udabol'   => 'udabol',
            'aquino'   => 'udabol',
            'upb'      => 'upb',
            'univalle' => 'univalle',
            'valle'    => 'univalle',
            'incos'    => 'incos',
            'itpdm'    => 'itpdm',
            'murillo'  => 'itpdm',
            'cba'      => 'cba',
        ];

        foreach ($mapa as $clave => $baseName) {
            if (strpos($texto, $clave) !== false) {
                foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
                    $candidato = $baseName . '.' . $ext;
                    if (file_exists($dirLogos . $candidato)) {
                        return '/SISVOX/imgs/logos/' . $candidato;
                    }
                }
            }
        }

        return '';
    }
}

// Preparar slides para el carrusel principal desde $catalogos
$slidesData = [];
foreach ($seccionesCatalogo as $catSlug => $cfg) {
    foreach (($catalogos[$catSlug] ?? []) as $inst) {
        $ci = $inst['CI_usu'] ?? '';
        $sedesCount = count($sedesByCi[$ci] ?? []);
        $carrerasCount = (int) ($carrerasCountByCi[$ci] ?? 0);

        $slidesData[] = [
            'ci'               => $ci,
            'nombre'           => $inst['nombre_institucion'] ?? 'Institución',
            'categoria'        => $catSlug,
            'etiqueta'         => strtoupper($cfg['badge']),
            'descripcion'      => $inst['descripcion'] ?: $cfg['fallbackDesc'],
            'foto_portada'     => sisvo_resolver_foto_universidad($inst),
            'foto_perfil'      => sisvo_resolver_logo_universidad($inst),
            'sedes'            => $sedesCount,
            'carreras'         => $carrerasCount,
            'stat_label'       => $carrerasCount === 1 ? $cfg['statLabelSingular'] : $cfg['statLabel'],
            'verificado'       => !empty($inst['verificado']),
            'verificado_texto' => mb_strtoupper($cfg['verifiedText'], 'UTF-8'),
            'sitio_web'        => $inst['sitio_web'] ?? '',
            'url_perfil'       => '/SISVOX/ver_institucion?ci=' . urlencode($ci),
        ];
    }
}
?>
<div class="instituciones-page-wrap">
    <style>
        body {
            overflow-x: hidden;
        }

        .instituciones-page-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 10px 16px 70px 16px;
            color: var(--text-primary);
            font-family: inherit;
        }

        /* --- SHOWCASE FULL-WIDTH SIN BORDE + 4 BLOQUES --- */
        .inst-showcase-shell {
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            border-radius: 0;
            border: none;
            box-shadow: none;
            overflow: hidden;
            margin-bottom: 38px;
            background: #06152e;
        }

        .inst-carousel {
            position: relative;
            width: 100%;
            height: 580px;
            overflow: hidden;
            background: #06152e;
        }

        .inst-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.45s ease, transform 0.55s ease;
            transform: scale(1.015);
            display: flex;
            align-items: center;
        }
        .inst-slide.active {
            opacity: 1;
            visibility: visible;
            transform: scale(1);
            z-index: 2;
        }

        .inst-slide-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 18%;
            z-index: 0;
        }
        .inst-slide-fallback-bg {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #0b2545 0%, #1d4ed8 60%, #0f172a 100%);
            z-index: 0;
        }

        .inst-slide-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    180deg,
                    rgba(4, 16, 38, 0.22) 0%,
                    rgba(4, 16, 38, 0.28) 54%,
                    rgba(6, 21, 46, 0.90) 84%,
                    #06152e 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(4, 16, 38, 0.96) 0%,
                    rgba(6, 24, 56, 0.86) 46%,
                    rgba(6, 24, 56, 0.35) 78%,
                    rgba(4, 16, 38, 0.55) 100%
                );
            z-index: 1;
        }

        .inst-slide-inner {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 40px 88px 66px;
            box-sizing: border-box;
        }

        .inst-slide-content {
            max-width: 720px;
            color: #ffffff;
        }

        .inst-slide-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: #facc15;
            margin-bottom: 12px;
        }
        .inst-slide-title {
            font-size: clamp(30px, 4vw, 50px);
            font-weight: 800;
            line-height: 1.08;
            text-transform: uppercase;
            letter-spacing: -0.4px;
            color: #ffffff;
            margin-bottom: 16px;
            text-shadow: 0 3px 14px rgba(0, 0, 0, 0.45);
        }
        .inst-slide-desc {
            font-size: 16.5px;
            line-height: 1.6;
            color: rgba(241, 245, 249, 0.92);
            margin-bottom: 22px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .inst-slide-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 26px;
        }
        .inst-slide-chip {
            font-size: 13.5px;
            font-weight: 600;
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 7px;
        }

        .inst-slide-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn-banner-gold {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #facc15;
            color: #0b1f3a;
            padding: 14px 26px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: transform 0.2s ease, background-color 0.2s ease;
            box-shadow: 0 6px 18px rgba(250, 204, 21, 0.28);
        }
        .btn-banner-gold:hover {
            background: #fde047;
            transform: translateY(-2px);
        }
        .btn-banner-ghost {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 13px 22px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            backdrop-filter: blur(8px);
            transition: background 0.2s ease;
        }
        .btn-banner-ghost:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        /* Flechas izquierda / derecha del carrusel */
        .carousel-arrow-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            width: 56px;
            height: 76px;
            border: none;
            outline: none;
            background: rgba(4, 16, 38, 0.48);
            backdrop-filter: blur(6px);
            color: rgba(255, 255, 255, 0.92);
            font-size: 36px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        .carousel-arrow-btn:hover {
            background: rgba(250, 204, 21, 0.95);
            color: #0b1f3a;
            transform: translateY(-50%) scale(1.05);
        }
        .carousel-arrow-prev { left: 22px; }
        .carousel-arrow-next { right: 22px; }

        .carousel-counter-pill {
            position: absolute;
            top: 24px;
            right: 28px;
            z-index: 5;
            background: rgba(4, 16, 38, 0.68);
            backdrop-filter: blur(8px);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 6px 15px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        /* Indicadores horizontales inferiores */
        .carousel-bars {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 9px;
            max-width: 88%;
            flex-wrap: wrap;
            justify-content: center;
        }
        .carousel-bar-dot {
            width: 30px;
            height: 5px;
            border-radius: 3px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.38);
            cursor: pointer;
            padding: 0;
            transition: background 0.25s ease, width 0.25s ease;
        }
        .carousel-bar-dot.active {
            width: 44px;
            background: #facc15;
        }

        /* Barra de 4 bloques de color debajo del banner */
        .category-blocks-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            width: 100%;
        }
        .cat-tile-btn {
            border: none;
            outline: none;
            margin: 0;
            text-align: left;
            padding: 34px 32px;
            cursor: pointer;
            font-family: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            position: relative;
            transition: filter 0.2s ease, transform 0.2s ease;
        }
        .cat-tile-btn:focus {
            outline: none;
        }
        .cat-tile-btn:focus-visible {
            outline: 2px solid rgba(255, 255, 255, 0.8);
            outline-offset: -3px;
        }
        .cat-tile-btn:hover {
            filter: brightness(1.06);
        }
        .cat-tile-btn.active::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 5px;
            background: #facc15;
        }
        .cat-tile-btn.cat-tile-gold.active::after {
            background: #0b1f3a;
        }
        .cat-tile-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .cat-tile-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .cat-tile-arrow {
            font-size: 20px;
            font-weight: 700;
            opacity: 0.85;
            transition: transform 0.2s ease;
        }
        .cat-tile-btn:hover .cat-tile-arrow {
            transform: translateX(4px);
        }
        .cat-tile-desc {
            font-size: 14px;
            line-height: 1.45;
            opacity: 0.9;
        }
        .cat-tile-count {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            opacity: 0.82;
            margin-top: 4px;
        }

        .cat-tile-ice { background: #ceddff; color: #0b2545; }
        .cat-tile-gold { background: #ffae00; color: #0b2545; }
        .cat-tile-royal { background: #0052a3; color: #ffffff; }
        .cat-tile-navy { background: #004d39; color: #ffffff; }

        @media (max-width: 900px) {
            .inst-carousel {
                height: 500px;
            }
            .category-blocks-strip {
                grid-template-columns: repeat(2, 1fr);
            }
            .inst-slide-inner {
                padding: 32px 72px 58px;
            }
        }
        @media (max-width: 600px) {
            .inst-carousel {
                height: 440px;
            }
            .inst-slide-inner {
                padding: 26px 54px 56px;
            }
            .carousel-arrow-btn {
                width: 38px;
                height: 56px;
                font-size: 24px;
            }
            .carousel-arrow-prev { left: 8px; }
            .carousel-arrow-next { right: 8px; }
            .category-blocks-strip {
                grid-template-columns: 1fr;
            }
            .cat-tile-btn {
                padding: 24px 22px;
            }
        }

        /* Selector Principal de 2 Botones (Tabs) */
        .main-tab-selector {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .tab-btn-main {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 26px;
            border-radius: 999px;
            background: var(--bg-card);
            border: 1px solid var(--border-medium);
            color: var(--text-muted);
            font-size: 14.5px;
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

        /* Buscador y filtros */
        .search-toolbar {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .search-container {
            flex: 1;
            min-width: 260px;
            position: relative;
        }
        .search-input-styled {
            width: 100%;
            padding: 14px 20px 14px 48px;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 999px;
            color: var(--text-primary);
            font-size: 14.5px;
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
            font-size: 17px;
            pointer-events: none;
        }

        .catalogo-chips-bar {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 8px;
            margin-bottom: 28px;
            align-items: center;
        }
        .chip-cat-btn {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            padding: 9px 18px;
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

        /* --- LISTA MEJORADA DE INSTITUCIONES --- */
        .catalogo-section-block {
            margin-bottom: 40px;
        }
        .catalogo-section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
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
            margin: 0;
        }
        .catalogo-section-title .count-pill {
            background: var(--primary-soft);
            color: var(--primary-400);
            font-size: 12.5px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .instituciones-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .inst-list-row {
            position: relative;
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            border-left: 4px solid var(--row-accent, #38bdf8);
            border-radius: 16px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: var(--shadow-card);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .inst-list-row:hover {
            transform: translateY(-2px);
            border-color: rgba(56, 189, 248, 0.45);
            box-shadow: var(--shadow-pop);
        }

        .inst-row-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: 1;
            min-width: 0;
        }

        .inst-row-avatar {
            width: 62px;
            height: 62px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 58, 138, 0.7));
            border: 1px solid var(--border-medium);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 26px;
        }
        .inst-row-avatar.has-logo {
            background: #ffffff;
            padding: 5px;
            box-sizing: border-box;
        }
        .inst-row-avatar img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .inst-row-info {
            flex: 1;
            min-width: 0;
        }

        .inst-row-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }
        .inst-badge-cat {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 9px;
            border-radius: 6px;
        }
        .cat-badge-publica { background: rgba(14, 165, 233, 0.18); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35); }
        .cat-badge-privada { background: rgba(250, 204, 21, 0.18); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.35); }
        .cat-badge-tecnico { background: rgba(16, 185, 129, 0.18); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.35); }
        .cat-badge-especial { background: rgba(139, 92, 246, 0.18); color: #a78bfa; border: 1px solid rgba(167, 139, 250, 0.35); }

        .inst-verified-tag {
            background: rgba(16, 185, 129, 0.16);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            font-size: 11px;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 999px;
        }

        .inst-row-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 5px 0;
            line-height: 1.3;
        }

        .inst-row-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.5;
            margin: 0 0 10px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .inst-stats-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--text-secondary);
        }
        .inst-stat-pill {
            background: var(--bg-input);
            padding: 4px 10px;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .inst-row-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            flex-wrap: wrap;
        }

        .btn-destacar-row {
            background: transparent;
            border: 1px solid var(--border-medium);
            color: var(--text-secondary);
            padding: 9px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.2s ease;
        }
        .btn-destacar-row:hover {
            border-color: #facc15;
            color: #facc15;
            background: rgba(250, 204, 21, 0.08);
        }

        .btn-ver-perfil {
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 9px 16px;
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
            padding: 8px 10px;
            transition: color 0.2s;
        }
        .link-sitio-ext:hover {
            color: var(--text-primary);
        }

        .inst-arrow-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #facc15;
            color: #0b1f3a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(250, 204, 21, 0.28);
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .inst-list-row:hover .inst-arrow-circle {
            transform: translateX(4px);
            background: #fde047;
        }

        @media (max-width: 820px) {
            .inst-list-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .inst-row-actions {
                width: 100%;
                justify-content: flex-end;
                padding-top: 12px;
                border-top: 1px solid var(--border-subtle);
            }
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

        <!-- Banner Carrusel Full-Width sin borde + 4 Bloques de Categoría -->
        <?php if (!empty($slidesData)): ?>
            <div class="inst-showcase-shell" id="instShowcase">
                <div class="inst-carousel" id="instCarousel">
                    <span class="carousel-counter-pill" id="carouselCounter">1 / <?php echo count($slidesData); ?></span>

                    <?php foreach ($slidesData as $idx => $slide): ?>
                        <div class="inst-slide <?php echo $idx === 0 ? 'active' : ''; ?>"
                             data-index="<?php echo $idx; ?>"
                             data-ci="<?php echo htmlspecialchars($slide['ci'], ENT_QUOTES, 'UTF-8'); ?>"
                             data-cat="<?php echo htmlspecialchars($slide['categoria'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php if (!empty($slide['foto_portada'])): ?>
                                <img class="inst-slide-bg"
                                     src="<?php echo htmlspecialchars($slide['foto_portada'], ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="Estudiantes de <?php echo htmlspecialchars($slide['nombre'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php else: ?>
                                <div class="inst-slide-fallback-bg"></div>
                            <?php endif; ?>
                            <div class="inst-slide-overlay"></div>

                            <div class="inst-slide-inner">
                                <div class="inst-slide-content">
                                    <div class="inst-slide-eyebrow">
                                        <span><?php echo htmlspecialchars($slide['etiqueta'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php if ($slide['verificado']): ?>
                                            <span>· <?php echo htmlspecialchars($slide['verificado_texto'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h1 class="inst-slide-title"><?php echo htmlspecialchars($slide['nombre'], ENT_QUOTES, 'UTF-8'); ?></h1>
                                    <p class="inst-slide-desc"><?php echo htmlspecialchars($slide['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>

                                    <div class="inst-slide-meta">
                                        <span class="inst-slide-chip">📍 <?php echo $slide['sedes']; ?> <?php echo $slide['sedes'] === 1 ? 'Sede' : 'Sedes'; ?></span>
                                        <span class="inst-slide-chip">🎓 <?php echo $slide['carreras']; ?> <?php echo htmlspecialchars($slide['stat_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>

                                    <div class="inst-slide-actions">
                                        <a href="<?php echo htmlspecialchars($slide['url_perfil'], ENT_QUOTES, 'UTF-8'); ?>" class="btn-banner-gold">
                                            <span>Más información</span>
                                            <span>→</span>
                                        </a>
                                        <?php if (!empty($slide['sitio_web'])): ?>
                                            <a href="<?php echo htmlspecialchars($slide['sitio_web'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn-banner-ghost">
                                                Sitio Web ↗
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Flechitas izquierda y derecha -->
                    <button type="button" class="carousel-arrow-btn carousel-arrow-prev" onclick="moverCarrusel(-1)" aria-label="Universidad anterior">‹</button>
                    <button type="button" class="carousel-arrow-btn carousel-arrow-next" onclick="moverCarrusel(1)" aria-label="Siguiente universidad">›</button>

                    <!-- Indicadores inferiores por universidad -->
                    <div class="carousel-bars" id="carouselBars">
                        <?php foreach ($slidesData as $idx => $slide): ?>
                            <button type="button"
                                    class="carousel-bar-dot <?php echo $idx === 0 ? 'active' : ''; ?>"
                                    data-cat="<?php echo htmlspecialchars($slide['categoria'], ENT_QUOTES, 'UTF-8'); ?>"
                                    onclick="irASlideGlobal(<?php echo $idx; ?>)"
                                    title="<?php echo htmlspecialchars($slide['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                                    aria-label="Ver <?php echo htmlspecialchars($slide['nombre'], ENT_QUOTES, 'UTF-8'); ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 4 Bloques de color inferiores -->
                <div class="category-blocks-strip">
                    <?php foreach ($seccionesCatalogo as $catSlug => $cfg):
                        $totalCat = count($catalogos[$catSlug]);
                    ?>
                        <button type="button"
                                class="cat-tile-btn <?php echo $cfg['blockClass']; ?>"
                                data-tile-cat="<?php echo $catSlug; ?>"
                                onclick="seleccionarBloqueCategoria('<?php echo $catSlug; ?>')">
                            <div class="cat-tile-top">
                                <span class="cat-tile-title"><?php echo htmlspecialchars($cfg['bloqueTitulo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="cat-tile-arrow">→</span>
                            </div>
                            <span class="cat-tile-desc"><?php echo htmlspecialchars($cfg['bloqueDesc'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="cat-tile-count"><?php echo $totalCat; ?> <?php echo $totalCat === 1 ? $cfg['countLabelSingular'] : $cfg['countLabel']; ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Buscador -->
        <div class="search-toolbar">
            <div class="search-container">
                <span class="search-icon-pos">🔍</span>
                <input type="text" id="buscadorInst" class="search-input-styled" placeholder="Buscar institución por nombre, sigla o palabra clave (ej. UMSA, EMI, UNIFRANZ, INCOS)..." onkeyup="filtrarInstituciones()">
            </div>
        </div>

        <!-- Filtros por Catálogo (Sub-chips) -->
        <div class="catalogo-chips-bar">
            <button type="button" class="chip-cat-btn active" data-chip-cat="todas" onclick="filtrarCategoria('todas', this)">Todas (<?php echo count($instituciones); ?>)</button>
            <?php foreach ($seccionesCatalogo as $catSlug => $cfg): ?>
                <button type="button" class="chip-cat-btn" data-chip-cat="<?php echo $catSlug; ?>" onclick="filtrarCategoria('<?php echo $catSlug; ?>', this)">
                    <?php echo $cfg['icono']; ?> <?php echo htmlspecialchars($cfg['titulo'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo count($catalogos[$catSlug]); ?>)
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Lista mejorada de las 4 secciones del catálogo -->
        <?php foreach ($seccionesCatalogo as $catSlug => $cfg):
            $totalCatSec = count($catalogos[$catSlug]);
        ?>
            <div class="catalogo-section-block" id="bloque-<?php echo $catSlug; ?>">
                <div class="catalogo-section-title">
                    <h2><?php echo $cfg['icono']; ?> <?php echo htmlspecialchars($cfg['titulo'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <span class="count-pill"><?php echo $totalCatSec; ?> <?php echo $totalCatSec === 1 ? $cfg['countLabelSingular'] : $cfg['countLabel']; ?></span>
                </div>

                <?php if (empty($catalogos[$catSlug])): ?>
                    <div class="empty-placeholder-box" style="padding: 30px;">
                        No hay instituciones registradas en esta categoría actualmente.
                    </div>
                <?php else: ?>
                    <div class="instituciones-list">
                        <?php foreach ($catalogos[$catSlug] as $inst):
                            $ci = $inst['CI_usu'] ?? '';
                            $sedes = $sedesByCi[$ci] ?? [];
                            $carrerasCount = (int) ($carrerasCountByCi[$ci] ?? 0);
                            $busqText = strtolower(($inst['nombre_institucion'] ?? '') . ' ' . ($inst['descripcion'] ?? ''));
                            $urlPerfil = '/SISVOX/ver_institucion?ci=' . urlencode($ci);
                            $logoInst = sisvo_resolver_logo_universidad($inst);
                        ?>
                            <div class="inst-list-row item-institucion"
                                 style="--row-accent: <?php echo $cfg['accentColor']; ?>;"
                                 data-cat="<?php echo $catSlug; ?>"
                                 data-busqueda="<?php echo htmlspecialchars($busqText, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="inst-row-left">
                                    <div class="inst-row-avatar <?php echo !empty($logoInst) ? 'has-logo' : ''; ?>">
                                        <?php if (!empty($logoInst)): ?>
                                            <img src="<?php echo htmlspecialchars($logoInst, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo de <?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php else: ?>
                                            <span><?php echo $cfg['icono']; ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="inst-row-info">
                                        <div class="inst-row-badges">
                                            <span class="inst-badge-cat <?php echo $cfg['badgeClass']; ?>"><?php echo htmlspecialchars($cfg['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php if (!empty($inst['verificado'])): ?>
                                                <span class="inst-verified-tag"><?php echo $cfg['verifiedText']; ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <h3 class="inst-row-title"><?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                        <p class="inst-row-desc"><?php echo htmlspecialchars($inst['descripcion'] ?: $cfg['fallbackDesc'], ENT_QUOTES, 'UTF-8'); ?></p>

                                        <div class="inst-stats-row">
                                            <span class="inst-stat-pill">📍 <?php echo count($sedes); ?> <?php echo count($sedes) === 1 ? 'Sede' : 'Sedes'; ?></span>
                                            <span class="inst-stat-pill">🎓 <?php echo $carrerasCount; ?> <?php echo $carrerasCount === 1 ? $cfg['statLabelSingular'] : $cfg['statLabel']; ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="inst-row-actions">
                                    <button type="button"
                                            class="btn-destacar-row"
                                            data-ci="<?php echo htmlspecialchars($ci, ENT_QUOTES, 'UTF-8'); ?>"
                                            onclick="enfocarUniversidadEnBanner(this.getAttribute('data-ci'))">
                                        Destacar ↑
                                    </button>
                                    <?php if (!empty($inst['sitio_web'])): ?>
                                        <a href="<?php echo htmlspecialchars($inst['sitio_web'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="link-sitio-ext">Sitio Web ↗</a>
                                    <?php endif; ?>
                                    <a href="<?php echo htmlspecialchars($urlPerfil, ENT_QUOTES, 'UTF-8'); ?>" class="btn-ver-perfil">
                                        Ver Perfil y Carreras →
                                    </a>
                                    <a href="<?php echo htmlspecialchars($urlPerfil, ENT_QUOTES, 'UTF-8'); ?>"
                                       class="inst-arrow-circle"
                                       title="Ir a <?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>"
                                       aria-label="Ir a <?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>">→</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div id="sinResultadosInst" class="empty-placeholder-box" style="display: none;">
            <div class="icon">🔍</div>
            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No se encontraron instituciones</h3>
            <p>Prueba con otro nombre, sigla o selecciona todas las categorías.</p>
        </div>

    </div>

    <!-- ========================================== -->
    <!-- CONTENIDO 2: PUBLICACIONES (PUBLICIDADES)  -->
    <!-- ========================================== -->
    <div id="seccionPublicaciones" style="<?php echo ($tabActivo === 'publicaciones') ? 'display: block;' : 'display: none;'; ?>">

        <!-- Buscador para Publicaciones -->
        <div class="search-container" style="margin-bottom: 26px;">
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
                        <div class="pub-card item-publicacion" data-busqueda="<?php echo htmlspecialchars($pubSearchText, ENT_QUOTES, 'UTF-8'); ?>">

                            <!-- Cabecera de la Publicación -->
                            <div class="pub-header">
                                <div class="pub-author-avatar">
                                    <?php if (!empty($pub['foto_perfil'])): ?>
                                        <img src="<?php echo htmlspecialchars($pub['foto_perfil'], ENT_QUOTES, 'UTF-8'); ?>" alt="Logo">
                                    <?php else: ?>
                                        <span style="font-size: 20px;">🏛️</span>
                                    <?php endif; ?>
                                </div>
                                <div class="pub-author-info">
                                    <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($pub['CI_usu']); ?>" class="pub-author-name" title="<?php echo htmlspecialchars($pub['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($pub['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>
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
                                <div class="pub-image-box" data-img="<?php echo htmlspecialchars($pub['imagen'], ENT_QUOTES, 'UTF-8'); ?>" onclick="abrirLightbox(this.getAttribute('data-img'))">
                                    <img src="<?php echo htmlspecialchars($pub['imagen'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($pub['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <span class="pub-zoom-pill">🔍 Clic para ampliar</span>
                                </div>
                            <?php endif; ?>

                            <!-- Contenido del Anuncio -->
                            <div class="pub-body">
                                <h3 class="pub-title"><?php echo htmlspecialchars($pub['titulo'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <?php if (!empty($pub['descripcion'])): ?>
                                    <p class="pub-text"><?php echo nl2br(htmlspecialchars($pub['descripcion'], ENT_QUOTES, 'UTF-8')); ?></p>
                                <?php endif; ?>

                                <!-- Acciones del Anuncio -->
                                <div class="pub-footer">
                                    <a href="/SISVOX/ver_institucion?ci=<?php echo urlencode($pub['CI_usu']); ?>" class="btn-pub-action">
                                        🏛️ Ver Institución
                                    </a>

                                    <?php if (!empty($pub['telefono'])): ?>
                                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $pub['telefono']); ?>" target="_blank" rel="noopener noreferrer" class="btn-pub-action" style="color: #34d399; border-color: rgba(16, 185, 129, 0.3);">
                                            💬 Contactar WhatsApp
                                        </a>
                                    <?php endif; ?>

                                    <?php if (!empty($pub['sitio_web'])): ?>
                                        <a href="<?php echo htmlspecialchars($pub['sitio_web'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn-pub-action">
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
    // Carrusel de universidades estilo banner principal
    let slidePos = 0;
    let categoriaActiva = 'todas';
    const todosSlides = Array.from(document.querySelectorAll('.inst-slide'));
    const todosDots = Array.from(document.querySelectorAll('.carousel-bar-dot'));
    const counterEl = document.getElementById('carouselCounter');
    let autoPlayTimer = null;

    function obtenerIndicesFiltrados() {
        const indices = [];
        todosSlides.forEach((s, i) => {
            if (categoriaActiva === 'todas' || s.getAttribute('data-cat') === categoriaActiva) {
                indices.push(i);
            }
        });
        return indices.length ? indices : todosSlides.map((_, i) => i);
    }

    function renderizarCarrusel() {
        const indices = obtenerIndicesFiltrados();
        if (!indices.length) return;

        slidePos = ((slidePos % indices.length) + indices.length) % indices.length;
        const indiceGlobalActivo = indices[slidePos];

        todosSlides.forEach((s, i) => s.classList.toggle('active', i === indiceGlobalActivo));
        todosDots.forEach((d, i) => {
            const visible = (categoriaActiva === 'todas' || d.getAttribute('data-cat') === categoriaActiva);
            d.style.display = visible ? 'inline-block' : 'none';
            d.classList.toggle('active', i === indiceGlobalActivo);
        });

        if (counterEl) {
            counterEl.textContent = (slidePos + 1) + ' / ' + indices.length;
        }
    }

    function irASlideGlobal(indiceGlobal) {
        const indices = obtenerIndicesFiltrados();
        const pos = indices.indexOf(indiceGlobal);
        if (pos !== -1) {
            slidePos = pos;
            renderizarCarrusel();
            reiniciarAutoPlay();
        }
    }

    function moverCarrusel(delta) {
        const indices = obtenerIndicesFiltrados();
        if (!indices.length) return;
        slidePos = (slidePos + delta + indices.length) % indices.length;
        renderizarCarrusel();
        reiniciarAutoPlay();
    }

    function reiniciarAutoPlay() {
        if (autoPlayTimer) clearInterval(autoPlayTimer);
        const indices = obtenerIndicesFiltrados();
        if (indices.length > 1) {
            autoPlayTimer = setInterval(() => {
                moverCarrusel(1);
            }, 6500);
        }
    }

    function enfocarUniversidadEnBanner(ci) {
        const idx = todosSlides.findIndex(s => s.getAttribute('data-ci') === ci);
        if (idx === -1) return;

        const slideCat = todosSlides[idx].getAttribute('data-cat');
        if (categoriaActiva !== 'todas' && categoriaActiva !== slideCat) {
            const chipTodas = document.querySelector('.chip-cat-btn[data-chip-cat="todas"]');
            filtrarCategoria('todas', chipTodas);
        }

        irASlideGlobal(idx);
        const showcase = document.getElementById('instShowcase');
        if (showcase) {
            showcase.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Selección desde los 4 bloques de colores debajo del banner
    function seleccionarBloqueCategoria(cat) {
        const nuevaCat = (categoriaActiva === cat) ? 'todas' : cat;
        const chip = document.querySelector('.chip-cat-btn[data-chip-cat="' + nuevaCat + '"]');
        filtrarCategoria(nuevaCat, chip);
    }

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

        const url = new URL(window.location);
        url.searchParams.set('tab', tipo);
        window.history.replaceState({}, '', url);
    }

    // Filtro combinado por categoría + buscador (sincronizado con la lista)
    function aplicarFiltrosInstituciones() {
        const query = (document.getElementById('buscadorInst')?.value || '').toLowerCase().trim();
        const bloques = ['publicas', 'privadas', 'tecnicos', 'especiales'];
        let totalVisibles = 0;

        bloques.forEach(b => {
            const seccion = document.getElementById('bloque-' + b);
            if (!seccion) return;

            const coincideCat = (categoriaActiva === 'todas' || categoriaActiva === b);
            if (!coincideCat) {
                seccion.style.display = 'none';
                return;
            }

            const rows = seccion.querySelectorAll('.item-institucion');
            if (!rows.length) {
                seccion.style.display = query === '' ? 'block' : 'none';
                return;
            }

            let visibles = 0;
            rows.forEach(row => {
                const data = row.getAttribute('data-busqueda') || '';
                const mostrar = data.includes(query);
                row.style.display = mostrar ? 'flex' : 'none';
                if (mostrar) {
                    visibles++;
                    totalVisibles++;
                }
            });

            seccion.style.display = (query === '' || visibles > 0) ? 'block' : 'none';
        });

        const sinRes = document.getElementById('sinResultadosInst');
        if (sinRes) {
            sinRes.style.display = (query !== '' && totalVisibles === 0) ? 'block' : 'none';
        }
    }

    function filtrarCategoria(cat, elemento) {
        categoriaActiva = cat;
        document.querySelectorAll('.chip-cat-btn').forEach(c => c.classList.remove('active'));
        if (elemento) elemento.classList.add('active');

        document.querySelectorAll('.cat-tile-btn').forEach(tile => {
            tile.classList.toggle('active', tile.getAttribute('data-tile-cat') === cat);
        });

        slidePos = 0;
        renderizarCarrusel();
        reiniciarAutoPlay();
        aplicarFiltrosInstituciones();
    }

    function filtrarInstituciones() {
        aplicarFiltrosInstituciones();
    }

    // Buscador en tiempo real de Publicaciones / Publicidades
    function filtrarPublicaciones() {
        const query = document.getElementById('buscadorPub').value.toLowerCase().trim();
        const items = document.querySelectorAll('.item-publicacion');

        items.forEach(card => {
            const data = card.getAttribute('data-busqueda') || '';
            card.style.display = data.includes(query) ? 'flex' : 'none';
        });
    }

    // Lightbox modal para afiches
    function abrirLightbox(src) {
        if (!src) return;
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
            return;
        }

        const tag = (document.activeElement?.tagName || '').toUpperCase();
        if (tag === 'INPUT' || tag === 'TEXTAREA') return;

        const secDisp = document.getElementById('seccionDisponibles');
        if (!secDisp || secDisp.style.display === 'none') return;

        if (e.key === 'ArrowLeft') {
            moverCarrusel(-1);
        } else if (e.key === 'ArrowRight') {
            moverCarrusel(1);
        }
    });

    renderizarCarrusel();
    reiniciarAutoPlay();
</script>