<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$listaConvocatorias = $convocatorias ?? ($GLOBALS['convocatorias'] ?? []);

if (!function_exists('sisvo_sigla_conv')) {
    function sisvo_sigla_conv(string $nombre): string {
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
        return $sigla !== '' ? $sigla : 'CV';
    }
}

if (!function_exists('sisvo_resolver_logo_conv')) {
    function sisvo_resolver_logo_conv(array $conv): string {
        if (!empty($conv['foto_perfil'])) {
            return $conv['foto_perfil'];
        }

        $dirLogos = __DIR__ . '/../../PUBLIC/IMGS/logos/';
        $texto = mb_strtolower(($conv['nombre_institucion'] ?? '') . ' ' . ($conv['CI_usu'] ?? ''), 'UTF-8');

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

// Extraer categorías únicas existentes para los filtros rápidos
$categoriasUnicas = [];
foreach ($listaConvocatorias as $conv) {
    $cat = trim((string) ($conv['categoria'] ?? 'General'));
    if ($cat !== '' && !in_array($cat, $categoriasUnicas, true)) {
        $categoriasUnicas[] = $cat;
    }
}
?>

<style>
    .convocatorias-pagina {
        width: 100%;
        max-width: 1220px;
        margin: 0 auto;
        padding: 20px 24px 80px;
        box-sizing: border-box;
    }

    .conv-encabezado {
        text-align: center;
        max-width: 780px;
        margin: 0 auto 30px;
    }
    .conv-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(30, 58, 138, 0.32);
        border: 1px solid rgba(96, 165, 250, 0.28);
        color: #93c5fd;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }
    .conv-encabezado h1 {
        font-size: clamp(30px, 3.8vw, 44px);
        font-weight: 800;
        color: var(--text-primary, #f8fafc);
        margin: 14px 0 10px;
        letter-spacing: -0.4px;
    }
    .conv-encabezado p {
        font-size: 15.5px;
        line-height: 1.6;
        color: var(--text-muted, #94a3b8);
        margin: 0;
    }

    .conv-controles {
        width: 100%;
        max-width: 860px;
        margin: 0 auto 36px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        align-items: center;
    }
    .conv-buscador-wrap {
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
    }
    .conv-buscador {
        width: 100%;
        display: block;
        padding: 15px 24px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.85);
        border: 1px solid rgba(148, 163, 184, 0.22);
        color: #f1f5f9;
        font-size: 15px;
        font-family: inherit;
        box-sizing: border-box;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .conv-buscador:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    .conv-filtros-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }
    .conv-chip-filtro {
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
    .conv-chip-filtro:hover {
        color: #f8fafc;
        border-color: rgba(96, 165, 250, 0.45);
        background: rgba(30, 41, 59, 0.85);
    }
    .conv-chip-filtro.active {
        background: linear-gradient(135deg, #1d4ed8, #0284c7);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(29, 78, 216, 0.35);
    }

    .contenedor-tarjetas {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 26px;
        align-items: stretch;
    }

    .conv-card {
        position: relative;
        background: linear-gradient(180deg, rgba(17, 25, 45, 0.96) 0%, rgba(11, 18, 34, 0.98) 100%);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 20px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 14px 34px rgba(2, 6, 23, 0.45);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .conv-card:hover {
        transform: translateY(-5px);
        border-color: rgba(59, 130, 246, 0.45);
        box-shadow: 0 22px 44px rgba(2, 6, 23, 0.62);
    }

    .conv-card-topbar {
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #1e3a8a, #2563eb, #38bdf8);
        opacity: 0.9;
    }

    .conv-card-inner {
        padding: 26px 28px 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
        gap: 20px;
    }

    .conv-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }

    .conv-inst-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        flex: 1;
    }
    .conv-inst-avatar {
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
    .conv-inst-avatar.con-logo {
        background: #ffffff;
        border-color: rgba(148, 163, 184, 0.35);
        padding: 4px;
    }
    .conv-inst-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .conv-inst-meta {
        min-width: 0;
        flex: 1;
    }
    .conv-inst-nombre {
        font-size: 13.5px;
        font-weight: 700;
        color: #93c5fd;
        line-height: 1.35;
        display: block;
    }
    .conv-cat-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 4px;
        font-size: 11.5px;
        font-weight: 600;
        color: #cbd5e1;
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(148, 163, 184, 0.18);
        padding: 2px 9px;
        border-radius: 6px;
    }

    .conv-status-pill {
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
    .conv-status-pill.urgente {
        background: rgba(245, 158, 11, 0.12);
        color: #fcd34d;
        border-color: rgba(245, 158, 11, 0.28);
    }
    .conv-status-pill.vencida {
        background: rgba(239, 68, 68, 0.10);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.25);
    }

    .conv-titulo {
        font-size: 21px;
        font-weight: 800;
        line-height: 1.3;
        color: #f8fafc;
        margin: 18px 0 12px 0;
    }

    .conv-detalle-box {
        background: rgba(7, 12, 24, 0.65);
        border: 1px solid rgba(148, 163, 184, 0.12);
        border-left: 3px solid #2563eb;
        border-radius: 12px;
        padding: 15px 17px;
    }
    .conv-detalle-label {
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
    .conv-detalle-texto {
        font-size: 14px;
        line-height: 1.6;
        color: #cbd5e1;
        margin: 0;
    }

    .conv-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-top: 16px;
        border-top: 1px solid rgba(148, 163, 184, 0.12);
        flex-wrap: wrap;
    }

    .conv-cierre-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .conv-cierre-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
    }
    .conv-cierre-fecha {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .conv-acciones {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn-conv-detalle {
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
    .btn-conv-detalle:hover {
        border-color: #60a5fa;
        color: #ffffff;
        background: rgba(37, 99, 235, 0.18);
    }

    .btn-conv-ver {
        background: linear-gradient(135deg, #1d4ed8, #0284c7);
        color: #ffffff;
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
    .btn-conv-ver:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
    }

    .conv-vacio {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: var(--bg-card, rgba(15, 23, 42, 0.72));
        border-radius: 18px;
        border: 1px dashed var(--border-medium, rgba(148, 163, 184, 0.25));
        color: var(--text-muted, #94a3b8);
    }

    /* Modal detalle convocatoria */
    .conv-modal-overlay {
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
    .conv-modal-overlay.active {
        display: flex;
    }
    .conv-modal-box {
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
    .conv-modal-cerrar {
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
    .conv-modal-cerrar:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #fca5a5;
    }

    @media (max-width: 900px) {
        .convocatorias-pagina {
            padding: 16px 14px 60px;
        }
        .contenedor-tarjetas {
            grid-template-columns: 1fr;
        }
        .conv-card-inner {
            padding: 22px 20px;
        }
        .conv-card-footer {
            flex-direction: column;
            align-items: flex-start;
        }
        .conv-acciones {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<div class="convocatorias-pagina">
    <div class="conv-encabezado">
        <span class="conv-badge">📢 Admisiones y Oportunidades</span>
        <h1>Convocatorias Vigentes</h1>
        <p>Revisa las convocatorias académicas, exámenes de admisión y oportunidades abiertas en universidades e institutos de Bolivia.</p>
    </div>

    <!-- Buscador y filtros rápidos -->
    <div class="conv-controles">
        <div class="conv-buscador-wrap">
            <input type="text" id="buscadorConvocatorias" class="conv-buscador" placeholder="🔍 Buscar por título, institución o categoría..." onkeyup="filtrarConvocatorias()">
        </div>
        <?php if (!empty($categoriasUnicas)): ?>
            <div class="conv-filtros-bar">
                <button type="button" class="conv-chip-filtro active" onclick="filtrarPorCategoriaConv('todas', this)">
                    Todas (<?= count($listaConvocatorias) ?>)
                </button>
                <?php foreach ($categoriasUnicas as $catNombre): ?>
                    <button type="button"
                            class="conv-chip-filtro"
                            data-cat-filtro="<?= htmlspecialchars(mb_strtolower($catNombre, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>"
                            onclick="filtrarPorCategoriaConv(this.getAttribute('data-cat-filtro'), this)">
                        <?= htmlspecialchars($catNombre, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Grid de Convocatorias -->
    <div class="contenedor-tarjetas" id="gridConvocatorias">
        <?php if (empty($listaConvocatorias)): ?>
            <div class="conv-vacio">
                <div style="font-size: 40px; margin-bottom: 12px;">📭</div>
                <h3 style="color: var(--text-primary, #f8fafc); margin-bottom: 8px;">No hay convocatorias vigentes por el momento</h3>
                <p style="margin: 0;">Las instituciones publican nuevas fechas de examen y admisión periódicamente.</p>
            </div>
        <?php else: ?>
            <?php foreach ($listaConvocatorias as $conv): ?>
                <?php
                    $nombreInst = $conv['nombre_institucion'] ?? 'Institución';
                    $titulo = $conv['titulo'] ?? 'Convocatoria';
                    $categoria = trim((string) ($conv['categoria'] ?? 'General'));
                    $descripcion = trim((string) ($conv['descripcion'] ?? ''));
                    $requisitos = trim((string) ($conv['requisitos'] ?? ''));
                    $sigla = sisvo_sigla_conv($nombreInst);
                    $logoInst = sisvo_resolver_logo_conv($conv);

                    // Ajustar si tu columna de fecha tiene otro nombre
                    $fechaRaw = $conv['fecha_limite'] ?? ($conv['fecha_cierre'] ?? ($conv['fecha_fin'] ?? ($conv['cierre'] ?? '')));
                    $fechaMostrar = $fechaRaw !== '' ? date('d/m/Y', strtotime($fechaRaw)) : 'Vigente';

                    $estadoTexto = '✓ Vigente';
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

                    // Ajustar si tu botón "Ver institución" usa otra columna o ruta
                    $ciInst = $conv['CI_usu'] ?? '';
                    $urlConv = $conv['enlace']
                        ?? ($conv['url']
                        ?? ($conv['sitio_web']
                        ?? ($ciInst !== '' ? '/SISVOX/ver_institucion?ci=' . urlencode($ciInst) : '#')));

                    $detalleTexto = $descripcion !== '' ? $descripcion : ($requisitos !== '' ? $requisitos : 'Consultar detalles y cronograma en la institución.');
                    $textoLower = mb_strtolower($titulo . ' ' . $nombreInst . ' ' . $categoria . ' ' . $descripcion . ' ' . $requisitos, 'UTF-8');
                    $catLower = mb_strtolower($categoria, 'UTF-8');
                ?>
                <article class="conv-card tarjeta-item"
                         data-texto="<?= htmlspecialchars($textoLower, ENT_QUOTES, 'UTF-8') ?>"
                         data-cat="<?= htmlspecialchars($catLower, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="conv-card-topbar"></div>

                    <div class="conv-card-inner">
                        <div>
                            <div class="conv-card-header">
                                <div class="conv-inst-wrap">
                                    <div class="conv-inst-avatar <?= $logoInst !== '' ? 'con-logo' : '' ?>">
                                        <?php if ($logoInst !== ''): ?>
                                            <img src="<?= htmlspecialchars($logoInst, ENT_QUOTES, 'UTF-8') ?>" alt="Logo de <?= htmlspecialchars($nombreInst, ENT_QUOTES, 'UTF-8') ?>">
                                        <?php else: ?>
                                            <?= htmlspecialchars($sigla, ENT_QUOTES, 'UTF-8') ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="conv-inst-meta">
                                        <span class="conv-inst-nombre"><?= htmlspecialchars($nombreInst, ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="conv-cat-tag">📌 <?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                                <span class="conv-status-pill <?= $estadoClase ?>"><?= htmlspecialchars($estadoTexto, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            <h3 class="conv-titulo"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h3>

                            <div class="conv-detalle-box">
                                <span class="conv-detalle-label">📝 Detalles / Requisitos</span>
                                <p class="conv-detalle-texto"><?= nl2br(htmlspecialchars($detalleTexto, ENT_QUOTES, 'UTF-8')) ?></p>
                            </div>
                        </div>

                        <div class="conv-card-footer">
                            <div class="conv-cierre-info">
                                <span class="conv-cierre-label">Fecha de cierre</span>
                                <span class="conv-cierre-fecha">📅 <?= htmlspecialchars($fechaMostrar, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            <div class="conv-acciones">
                                <button type="button"
                                        class="btn-conv-detalle"
                                        data-titulo="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>"
                                        data-inst="<?= htmlspecialchars($nombreInst, ENT_QUOTES, 'UTF-8') ?>"
                                        data-cat="<?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?>"
                                        data-desc="<?= htmlspecialchars($detalleTexto, ENT_QUOTES, 'UTF-8') ?>"
                                        data-fecha="<?= htmlspecialchars($fechaMostrar, ENT_QUOTES, 'UTF-8') ?>"
                                        data-url="<?= htmlspecialchars($urlConv, ENT_QUOTES, 'UTF-8') ?>"
                                        onclick="abrirDetalleConv(this)">
                                    Ver ficha
                                </button>
                                <a href="<?= htmlspecialchars($urlConv, ENT_QUOTES, 'UTF-8') ?>"
                                   class="btn-conv-ver"
                                   <?= str_starts_with($urlConv, 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                                    Ver institución →
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="convSinResultados" class="conv-vacio" style="display: none; margin-top: 20px;">
        <p style="font-size: 16px; margin-bottom: 6px; color: #f8fafc;">🔍 No se encontraron convocatorias con ese criterio</p>
        <p style="font-size: 14px; margin: 0;">Prueba con otra palabra clave o selecciona otra categoría.</p>
    </div>
</div>

<!-- Modal rápido de detalle -->
<div id="modalDetalleConv" class="conv-modal-overlay" onclick="cerrarDetalleConv()">
    <div class="conv-modal-box" onclick="event.stopPropagation()">
        <button type="button" class="conv-modal-cerrar" onclick="cerrarDetalleConv()">&times;</button>
        <span id="modalConvInst" style="font-size: 12px; font-weight: 800; color: #93c5fd; text-transform: uppercase; letter-spacing: 0.6px;"></span>
        <h2 id="modalConvTitulo" style="margin: 8px 0 8px; font-size: 22px; line-height: 1.3;"></h2>
        <span id="modalConvCat" class="conv-cat-tag" style="margin-bottom: 16px;"></span>
        <div class="conv-detalle-box" style="margin-bottom: 20px;">
            <span class="conv-detalle-label">📝 Información de la convocatoria</span>
            <p id="modalConvDesc" class="conv-detalle-texto"></p>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <span id="modalConvFecha" style="font-size: 13.5px; font-weight: 700; color: #93c5fd;"></span>
            <a id="modalConvBtn" href="#" class="btn-conv-ver">Ir a la institución →</a>
        </div>
    </div>
</div>

<script>
    let filtroCatConv = 'todas';

    function filtrarPorCategoriaConv(cat, btn) {
        filtroCatConv = cat;
        document.querySelectorAll('.conv-chip-filtro').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        filtrarConvocatorias();
    }

    function filtrarConvocatorias() {
        const query = (document.getElementById('buscadorConvocatorias')?.value || '').toLowerCase().trim();
        const items = document.querySelectorAll('.tarjeta-item');
        let visibles = 0;

        items.forEach(card => {
            const texto = card.getAttribute('data-texto') || '';
            const cat = card.getAttribute('data-cat') || '';
            const coincideTexto = texto.includes(query);
            const coincideCat = (filtroCatConv === 'todas' || cat === filtroCatConv);
            const mostrar = coincideTexto && coincideCat;

            card.style.display = mostrar ? 'flex' : 'none';
            if (mostrar) visibles++;
        });

        const sinRes = document.getElementById('convSinResultados');
        if (sinRes) {
            sinRes.style.display = (items.length > 0 && visibles === 0) ? 'block' : 'none';
        }
    }

    function abrirDetalleConv(btn) {
        document.getElementById('modalConvInst').textContent = '🏛️ ' + (btn.getAttribute('data-inst') || '');
        document.getElementById('modalConvTitulo').textContent = btn.getAttribute('data-titulo') || '';
        document.getElementById('modalConvCat').textContent = '📌 ' + (btn.getAttribute('data-cat') || '');
        document.getElementById('modalConvDesc').textContent = btn.getAttribute('data-desc') || '';
        document.getElementById('modalConvFecha').textContent = '📅 Cierre: ' + (btn.getAttribute('data-fecha') || '');

        const url = btn.getAttribute('data-url') || '#';
        const link = document.getElementById('modalConvBtn');
        link.href = url;
        if (url.startsWith('http')) {
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
        } else {
            link.removeAttribute('target');
            link.removeAttribute('rel');
        }

        document.getElementById('modalDetalleConv').classList.add('active');
    }

    function cerrarDetalleConv() {
        document.getElementById('modalDetalleConv').classList.remove('active');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarDetalleConv();
    });
</script>