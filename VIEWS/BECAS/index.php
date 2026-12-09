<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$listaBecas = $becas ?? ($GLOBALS['becas'] ?? []);

if (!function_exists('sisvo_sigla_institucion')) {
    function sisvo_sigla_institucion(string $nombre): string {
        if (preg_match('/\(([A-Za-z0-9]{2,10})\)/', $nombre, $m)) {
            return strtoupper($m[1]);
        }
        $palabras = preg_split('/\s+/', trim($nombre)) ?: [];
        $ignorar = ['de', 'del', 'la', 'las', 'el', 'los', 'y', 'en', 'universidad', 'instituto'];
        $sigla = '';
        foreach ($palabras as $p) {
            $limpia = preg_replace('/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9]/u', '', $p);
            if ($limpia !== '' && !in_array(mb_strtolower($limpia, 'UTF-8'), $ignorar, true)) {
                $sigla .= mb_strtoupper(mb_substr($limpia, 0, 1, 'UTF-8'), 'UTF-8');
            }
            if (mb_strlen($sigla, 'UTF-8') >= 4) {
                break;
            }
        }
        return $sigla !== '' ? $sigla : 'BC';
    }
}

if (!function_exists('sisvo_resolver_logo_beca')) {
    function sisvo_resolver_logo_beca(array $beca): string {
        if (!empty($beca['foto_perfil'])) {
            return $beca['foto_perfil'];
        }

        $dirLogos = __DIR__ . '/../../PUBLIC/IMGS/logos/';
        $texto = mb_strtolower(($beca['nombre_institucion'] ?? '') . ' ' . ($beca['CI_usu'] ?? ''), 'UTF-8');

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
            'incos'    => 'incos',
            'itpdm'    => 'itpdm',
            'murillo'  => 'itpdm',
            'cba'      => 'cba',
        ];

        foreach ($mapa as $clave => $archivo) {
            if (strpos($texto, $clave) !== false) {
                foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
                    $candidato = $archivo . '.' . $ext;
                    if (file_exists($dirLogos . $candidato)) {
                        return '/SISVOX/imgs/logos/' . $candidato;
                    }
                }
            }
        }

        return '';
    }
}
?>
<link rel="stylesheet" href="/SISVOX/css/becas.css">

<style>
    .becas-pagina {
        width: 100% !important;
        max-width: 1220px !important;
        margin: 0 auto !important;
        padding: 20px 24px 80px !important;
        position: static !important;
        left: auto !important;
        transform: none !important;
        box-sizing: border-box !important;
    }

    .becas-encabezado {
        text-align: center !important;
        max-width: 780px !important;
        margin: 0 auto 30px !important;
    }
    .becas-badge {
        background: rgba(30, 58, 138, 0.32) !important;
        border: 1px solid rgba(96, 165, 250, 0.28) !important;
        color: #93c5fd !important;
    }
    .becas-encabezado h1 {
        font-size: clamp(30px, 3.8vw, 44px) !important;
        font-weight: 800;
        color: #f8fafc;
        margin: 14px 0 10px;
        letter-spacing: -0.4px;
    }
    .becas-encabezado p {
        font-size: 15.5px !important;
        line-height: 1.6;
        color: #94a3b8;
        margin: 0;
    }

    .becas-controles {
        width: 100% !important;
        max-width: 820px !important;
        margin: 0 auto 36px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
        align-items: center !important;
    }
    .becas-buscador-wrap {
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
    }
    .becas-buscador {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        display: block !important;
        padding: 15px 24px !important;
        border-radius: 999px !important;
        background: rgba(15, 23, 42, 0.85) !important;
        border: 1px solid rgba(148, 163, 184, 0.22) !important;
        color: #f1f5f9 !important;
        font-size: 15px !important;
        box-sizing: border-box !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .becas-buscador:focus {
        outline: none;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
    }

    .becas-filtros-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }
    .beca-chip-filtro {
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(148, 163, 184, 0.2);
        color: #94a3b8;
        padding: 9px 18px;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.2s ease;
    }
    .beca-chip-filtro:hover {
        color: #f8fafc;
        border-color: rgba(96, 165, 250, 0.45);
        background: rgba(30, 41, 59, 0.85);
    }
    .beca-chip-filtro.active {
        background: linear-gradient(135deg, #1d4ed8, #0284c7);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(29, 78, 216, 0.35);
    }

    .becas-grid {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 26px !important;
        align-items: stretch;
    }

    .beca-card {
        position: relative;
        background: linear-gradient(180deg, rgba(17, 25, 45, 0.96) 0%, rgba(11, 18, 34, 0.98) 100%) !important;
        backdrop-filter: blur(14px);
        border: 1px solid rgba(148, 163, 184, 0.16) !important;
        border-radius: 20px !important;
        padding: 0 !important;
        overflow: hidden;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        box-shadow: 0 14px 34px rgba(2, 6, 23, 0.45);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .beca-card:hover {
        transform: translateY(-5px);
        border-color: rgba(59, 130, 246, 0.45) !important;
        box-shadow: 0 22px 44px rgba(2, 6, 23, 0.62);
    }

    .beca-card-topbar {
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #1e3a8a, #2563eb, #38bdf8);
        opacity: 0.9;
    }

    .beca-card-inner {
        padding: 26px 28px 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
        gap: 20px;
    }

    .beca-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }

    .beca-inst-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        flex: 1;
    }
    .beca-inst-avatar {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(30, 58, 138, 0.32);
        border: 1px solid rgba(96, 165, 250, 0.28);
        color: #93c5fd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.5px;
        flex-shrink: 0;
        overflow: hidden;
        box-sizing: border-box;
    }
    .beca-inst-avatar.con-logo {
        background: #ffffff;
        border-color: rgba(148, 163, 184, 0.35);
        padding: 4px;
    }
    .beca-inst-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .beca-inst-meta {
        min-width: 0;
        flex: 1;
    }
    .beca-inst-nombre {
        font-size: 13.5px;
        font-weight: 700;
        color: #93c5fd;
        line-height: 1.35;
        display: block;
    }
    .beca-subtipo {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
        display: inline-block;
    }

    .beca-status-pill {
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
        background: rgba(16, 185, 129, 0.10);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.24);
    }
    .beca-status-pill.urgente {
        background: rgba(245, 158, 11, 0.12);
        color: #fcd34d;
        border-color: rgba(245, 158, 11, 0.28);
    }
    .beca-status-pill.vencida {
        background: rgba(239, 68, 68, 0.10);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.25);
    }

    .beca-titulo {
        font-size: 21px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        color: #f8fafc !important;
        margin: 18px 0 10px 0 !important;
    }

    .beca-descripcion {
        font-size: 14.5px;
        line-height: 1.65;
        color: #cbd5e1;
        margin: 0 0 18px 0;
    }

    .beca-requisitos-box {
        background: rgba(7, 12, 24, 0.65);
        border: 1px solid rgba(148, 163, 184, 0.12);
        border-left: 3px solid #2563eb;
        border-radius: 12px;
        padding: 15px 17px;
    }
    .beca-req-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #60a5fa;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .beca-req-texto {
        font-size: 14px;
        line-height: 1.55;
        color: #cbd5e1;
        margin: 0;
    }

    .beca-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-top: 16px;
        border-top: 1px solid rgba(148, 163, 184, 0.12);
        flex-wrap: wrap;
    }

    .beca-cierre-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .beca-cierre-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
    }
    .beca-cierre-fecha {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .beca-acciones {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn-beca-detalle {
        background: rgba(148, 163, 184, 0.08);
        border: 1px solid rgba(148, 163, 184, 0.22);
        color: #cbd5e1;
        padding: 10px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.2s ease;
    }
    .btn-beca-detalle:hover {
        border-color: #60a5fa;
        color: #ffffff;
        background: rgba(37, 99, 235, 0.18);
    }

    .btn-beca-postular {
        background: linear-gradient(135deg, #1d4ed8, #0284c7);
        color: #ffffff !important;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 6px 16px rgba(29, 78, 216, 0.32);
        transition: transform 0.2s ease, filter 0.2s ease;
    }
    .btn-beca-postular:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
    }

    /* Modal detalle beca */
    .beca-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(2, 6, 23, 0.84);
        backdrop-filter: blur(6px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .beca-modal-overlay.active {
        display: flex;
    }
    .beca-modal-box {
        background: #0f172a;
        border: 1px solid rgba(59, 130, 246, 0.28);
        border-radius: 22px;
        max-width: 580px;
        width: 100%;
        padding: 30px;
        box-shadow: 0 24px 54px rgba(0, 0, 0, 0.65);
        position: relative;
        color: #f8fafc;
    }
    .beca-modal-cerrar {
        position: absolute;
        top: 16px;
        right: 18px;
        background: rgba(148, 163, 184, 0.12);
        border: none;
        color: #cbd5e1;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        font-size: 20px;
        cursor: pointer;
    }
    .beca-modal-cerrar:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #fca5a5;
    }

    @media (max-width: 900px) {
        .becas-pagina {
            padding: 16px 14px 60px !important;
        }
        .becas-grid {
            grid-template-columns: 1fr !important;
        }
        .beca-card-inner {
            padding: 22px 20px;
        }
        .beca-card-footer {
            flex-direction: column;
            align-items: flex-start;
        }
        .beca-acciones {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<section class="becas-pagina">
    <div class="becas-encabezado">
        <span class="becas-badge">💡 Oportunidades y Apoyo Estudiantil</span>
        <h1>Becas y Apoyo Académico</h1>
        <p>Consulta las oportunidades de descuento, programas de excelencia e incentivos económicos disponibles.</p>
    </div>

    <div class="becas-controles">
        <div class="becas-buscador-wrap">
            <input type="text" id="buscadorBecas" class="becas-buscador" placeholder="🔍 Buscar por tipo de beca, requisito o institución..." onkeyup="filtrarBecas()">
        </div>
        <div class="becas-filtros-bar">
            <button type="button" class="beca-chip-filtro active" onclick="filtrarPorTipoBeca('todas', this)">Todas (<?= count($listaBecas) ?>)</button>
            <button type="button" class="beca-chip-filtro" onclick="filtrarPorTipoBeca('merito', this)">🏆 Mérito / Excelencia</button>
            <button type="button" class="beca-chip-filtro" onclick="filtrarPorTipoBeca('solidaria', this)">🤝 Solidaria / Descuento</button>
            <button type="button" class="beca-chip-filtro" onclick="filtrarPorTipoBeca('cultural', this)">🎭 Cultural / Deportiva</button>
        </div>
    </div>

    <div class="becas-grid" id="gridBecas">
        <?php if (empty($listaBecas)): ?>
            <div class="becas-vacio" style="grid-column: 1 / -1;">
                <p style="font-size: 16px; margin-bottom: 8px;">🎓 No hay programas de becas disponibles en este momento.</p>
                <p style="font-size: 14px; color: #64748b; margin: 0;">Las instituciones abren postulaciones periódicamente. Vuelve a revisar pronto.</p>
            </div>
        <?php else: ?>
            <?php foreach ($listaBecas as $beca): ?>
                <?php
                    $nombreInst = $beca['nombre_institucion'] ?? 'Institución';
                    $titulo = $beca['titulo'] ?? 'Programa de Beca';
                    $descripcion = $beca['descripcion'] ?? '';
                    $requisitos = $beca['requisitos'] ?? 'Consultar requisitos en la institución.';
                    $sigla = sisvo_sigla_institucion($nombreInst);
                    $logoInst = sisvo_resolver_logo_beca($beca);

                    // Ajustar si tu columna de fecha tiene otro nombre
                    $fechaRaw = $beca['fecha_limite'] ?? ($beca['fecha_cierre'] ?? ($beca['fecha_fin'] ?? ($beca['cierre'] ?? '')));
                    $fechaMostrar = $fechaRaw !== '' ? date('d/m/Y', strtotime($fechaRaw)) : 'Vigente';

                    $estadoTexto = '✓ Disponible';
                    $estadoClase = '';
                    if ($fechaRaw !== '') {
                        $dias = (int) floor((strtotime($fechaRaw) - strtotime(date('Y-m-d'))) / 86400);
                        if ($dias < 0) {
                            $estadoTexto = 'Cerrada';
                            $estadoClase = 'vencida';
                        } elseif ($dias <= 7) {
                            $estadoTexto = $dias === 0 ? '¡Cierra hoy!' : "⏳ Faltan {$dias} días";
                            $estadoClase = 'urgente';
                        } else {
                            $estadoTexto = "✓ {$dias} días restantes";
                        }
                    }

                    $ciInst = $beca['CI_usu'] ?? '';
                    $urlPostular = $beca['enlace']
                        ?? ($beca['url_postulacion']
                        ?? ($beca['url']
                        ?? ($beca['sitio_web']
                        ?? ($ciInst !== '' ? '/SISVOX/ver_institucion?ci=' . urlencode($ciInst) : '#'))));

                    $textoLower = mb_strtolower($titulo . ' ' . $nombreInst . ' ' . $descripcion . ' ' . $requisitos, 'UTF-8');
                    $categoriaFiltro = 'general';
                    if (preg_match('/mérito|merito|excelencia|promedio|calificación|calificacion|fundación|fundacion/', $textoLower)) {
                        $categoriaFiltro = 'merito';
                    } elseif (preg_match('/solidaria|apoyo|descuento|económ|econom|hospital|beca social/', $textoLower)) {
                        $categoriaFiltro = 'solidaria';
                    } elseif (preg_match('/cultural|deportiv|artístic|artistic|audición|audicion|elenco/', $textoLower)) {
                        $categoriaFiltro = 'cultural';
                    }
                ?>
                <article class="beca-card beca-item"
                         data-texto="<?= htmlspecialchars($textoLower, ENT_QUOTES, 'UTF-8') ?>"
                         data-cat="<?= $categoriaFiltro ?>">
                    <div class="beca-card-topbar"></div>

                    <div class="beca-card-inner">
                        <div>
                            <div class="beca-card-header">
                                <div class="beca-inst-wrap">
                                    <div class="beca-inst-avatar <?= $logoInst !== '' ? 'con-logo' : '' ?>">
                                        <?php if ($logoInst !== ''): ?>
                                            <img src="<?= htmlspecialchars($logoInst, ENT_QUOTES, 'UTF-8') ?>" alt="Logo de <?= htmlspecialchars($nombreInst, ENT_QUOTES, 'UTF-8') ?>">
                                        <?php else: ?>
                                            <?= htmlspecialchars($sigla, ENT_QUOTES, 'UTF-8') ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="beca-inst-meta">
                                        <span class="beca-inst-nombre"><?= htmlspecialchars($nombreInst, ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="beca-subtipo">🎓 Programa de Beca</span>
                                    </div>
                                </div>
                                <span class="beca-status-pill <?= $estadoClase ?>"><?= htmlspecialchars($estadoTexto, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            <h3 class="beca-titulo"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h3>
                            <?php if ($descripcion !== ''): ?>
                                <p class="beca-descripcion"><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>

                            <div class="beca-requisitos-box">
                                <span class="beca-req-label">📋 Requisitos</span>
                                <p class="beca-req-texto"><?= htmlspecialchars($requisitos, ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>

                        <div class="beca-card-footer">
                            <div class="beca-cierre-info">
                                <span class="beca-cierre-label">Cierre de postulación</span>
                                <span class="beca-cierre-fecha">⏳ <?= htmlspecialchars($fechaMostrar, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            <div class="beca-acciones">
                                <button type="button"
                                        class="btn-beca-detalle"
                                        data-titulo="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>"
                                        data-inst="<?= htmlspecialchars($nombreInst, ENT_QUOTES, 'UTF-8') ?>"
                                        data-desc="<?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?>"
                                        data-req="<?= htmlspecialchars($requisitos, ENT_QUOTES, 'UTF-8') ?>"
                                        data-fecha="<?= htmlspecialchars($fechaMostrar, ENT_QUOTES, 'UTF-8') ?>"
                                        data-url="<?= htmlspecialchars($urlPostular, ENT_QUOTES, 'UTF-8') ?>"
                                        onclick="abrirDetalleBeca(this)">
                                    Ver ficha
                                </button>
                                <a href="<?= htmlspecialchars($urlPostular, ENT_QUOTES, 'UTF-8') ?>"
                                   class="btn-beca-postular"
                                   <?= str_starts_with($urlPostular, 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                                    Postularse →
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="becasSinResultados" class="becas-vacio" style="display: none; margin-top: 20px;">
        <p style="font-size: 16px; margin-bottom: 6px;">🔍 No se encontraron becas con ese criterio</p>
        <p style="font-size: 14px; color: #64748b; margin: 0;">Prueba con otra palabra clave o cambia el filtro.</p>
    </div>
</section>

<!-- Modal rápido de detalle de beca -->
<div id="modalDetalleBeca" class="beca-modal-overlay" onclick="cerrarDetalleBeca()">
    <div class="beca-modal-box" onclick="event.stopPropagation()">
        <button type="button" class="beca-modal-cerrar" onclick="cerrarDetalleBeca()">&times;</button>
        <span id="modalBecaInst" style="font-size: 12px; font-weight: 800; color: #93c5fd; text-transform: uppercase; letter-spacing: 0.6px;"></span>
        <h2 id="modalBecaTitulo" style="margin: 8px 0 12px; font-size: 22px; line-height: 1.3;"></h2>
        <p id="modalBecaDesc" style="font-size: 14.5px; line-height: 1.6; color: #cbd5e1; margin-bottom: 18px;"></p>
        <div class="beca-requisitos-box" style="margin-bottom: 20px;">
            <span class="beca-req-label">📋 Requisitos completos</span>
            <p id="modalBecaReq" class="beca-req-texto"></p>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <span id="modalBecaFecha" style="font-size: 13.5px; font-weight: 700; color: #93c5fd;"></span>
            <a id="modalBecaBtn" href="#" class="btn-beca-postular">Ir a postularse →</a>
        </div>
    </div>
</div>

<script>
    let filtroTipoBeca = 'todas';

    function filtrarPorTipoBeca(tipo, btn) {
        filtroTipoBeca = tipo;
        document.querySelectorAll('.beca-chip-filtro').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        filtrarBecas();
    }

    function filtrarBecas() {
        const query = (document.getElementById('buscadorBecas')?.value || '').toLowerCase().trim();
        const items = document.querySelectorAll('.beca-item');
        let visibles = 0;

        items.forEach(card => {
            const texto = card.getAttribute('data-texto') || '';
            const cat = card.getAttribute('data-cat') || '';
            const coincideTexto = texto.includes(query);
            const coincideTipo = (filtroTipoBeca === 'todas' || cat === filtroTipoBeca);
            const mostrar = coincideTexto && coincideTipo;

            card.style.display = mostrar ? 'flex' : 'none';
            if (mostrar) visibles++;
        });

        const sinRes = document.getElementById('becasSinResultados');
        if (sinRes) {
            sinRes.style.display = (items.length > 0 && visibles === 0) ? 'block' : 'none';
        }
    }

    function abrirDetalleBeca(btn) {
        document.getElementById('modalBecaInst').textContent = '🏛️ ' + (btn.getAttribute('data-inst') || '');
        document.getElementById('modalBecaTitulo').textContent = btn.getAttribute('data-titulo') || '';
        document.getElementById('modalBecaDesc').textContent = btn.getAttribute('data-desc') || '';
        document.getElementById('modalBecaReq').textContent = btn.getAttribute('data-req') || '';
        document.getElementById('modalBecaFecha').textContent = '⏳ Cierre: ' + (btn.getAttribute('data-fecha') || '');

        const url = btn.getAttribute('data-url') || '#';
        const link = document.getElementById('modalBecaBtn');
        link.href = url;
        if (url.startsWith('http')) {
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
        } else {
            link.removeAttribute('target');
            link.removeAttribute('rel');
        }

        document.getElementById('modalDetalleBeca').classList.add('active');
    }

    function cerrarDetalleBeca() {
        document.getElementById('modalDetalleBeca').classList.remove('active');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarDetalleBeca();
    });
</script>