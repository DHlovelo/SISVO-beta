<?php
$tituloPagina = 'Estadísticas y Reportes';
$navActivo = 'estadisticas';
require __DIR__ . '/_header.php';

$jsonSafe = fn($v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<style>
    .rep-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 24px;
    }
    .export-toolbar {
        background: var(--bg-card);
        border: 1px solid var(--border-medium);
        border-radius: 18px;
        padding: 20px 24px;
        margin-bottom: 26px;
        box-shadow: var(--shadow-card);
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 14px;
    }
    .export-toolbar .fg {
        flex: 1;
        min-width: 240px;
    }
    .export-toolbar label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text-secondary);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .btn-pdf {
        background: linear-gradient(135deg, #e11d48, #be123c) !important;
        color: #ffffff !important;
        box-shadow: 0 6px 18px -4px rgba(225, 29, 72, 0.45) !important;
    }
    .btn-excel {
        background: linear-gradient(135deg, #059669, #10b981) !important;
        color: #ffffff !important;
        box-shadow: 0 6px 18px -4px rgba(16, 185, 129, 0.45) !important;
    }
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .kpi-box {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 18px;
        padding: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-card);
    }
    .kpi-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--kpi-accent, var(--brand-gradient));
    }
    .kpi-box b {
        font-size: 28px;
        font-weight: 800;
        display: block;
        color: var(--text-primary);
        margin-bottom: 4px;
    }
    .kpi-box span {
        font-size: 12.5px;
        color: var(--text-muted);
        font-weight: 600;
    }
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
        gap: 22px;
        margin-bottom: 28px;
    }
    .chart-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 20px;
        padding: 24px;
        box-shadow: var(--shadow-card);
    }
    .chart-card h3 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--text-primary);
    }
    .chart-sub {
        font-size: 12.5px;
        color: var(--text-muted);
        margin-bottom: 18px;
    }
    .chart-box {
        position: relative;
        height: 270px;
        width: 100%;
    }
    .estado-form {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .estado-select {
        padding: 5px 8px;
        border-radius: 8px;
        background: var(--bg-input);
        border: 1px solid var(--border-medium);
        color: var(--text-primary);
        font-size: 12px;
        font-family: inherit;
    }
    @media (max-width: 600px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="rep-hero">
    <div>
        <h1>Estadísticas y Reportes SISVO</h1>
        <p class="sub" style="margin-bottom:0;">Visualiza métricas en tiempo real del sistema, el test vocacional, el chatbot y exporta reportes en PDF o Excel.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <button type="button" class="btn btn-pdf" onclick="descargarPdfModulo('resumen')">📄 Resumen PDF</button>
        <a class="btn btn-excel" href="<?= $baseAdm ?>/admin/reportes/excel?modulo=resumen">📊 Resumen Excel</a>
    </div>
</div>

<!-- Generador de Reportes PDF / Excel -->
<div class="export-toolbar">
    <div class="fg">
        <label for="moduloReporte">Seleccionar módulo para reporte oficial</label>
        <select id="moduloReporte" class="form-control">
            <option value="resumen">Resumen Ejecutivo General (KPIs de SISVO)</option>
            <option value="usuarios">Usuarios Registrados</option>
            <option value="instituciones">Instituciones Educativas y Verificación</option>
            <option value="directorio">Directorio Oficial de Universidades e Institutos</option>
            <option value="carreras">Oferta Académica (Carreras)</option>
            <option value="becas">Becas Publicadas</option>
            <option value="convocatorias">Convocatorias Vigentes</option>
            <option value="test_resultados">Resultados del Test Vocacional MBTI</option>
            <option value="reportes_mantenimiento">Buzón de Mantenimiento y Reportes</option>
            <option value="bitacora">Bitácora de Auditoría</option>
        </select>
    </div>
    <button type="button" id="btnExportPdf" class="btn btn-pdf" onclick="descargarPdfModulo(document.getElementById('moduloReporte').value)">
        📄 Exportar a PDF
    </button>
    <button type="button" class="btn btn-excel" onclick="descargarExcelModulo(document.getElementById('moduloReporte').value)">
        📊 Exportar a Excel (.xls)
    </button>
</div>

<!-- KPIs Principales -->
<div class="kpi-grid">
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#06b6d4,#3b82f6);">
        <b><?= $kpis['usuarios'] ?></b>
        <span>Usuarios totales (<?= $kpis['estudiantes'] ?> est.)</span>
    </div>
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#6366f1,#a855f7);">
        <b><?= $kpis['inst_verificadas'] ?> / <?= $kpis['instituciones'] ?></b>
        <span>Instituciones verificadas</span>
    </div>
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#10b981,#06b6d4);">
        <b><?= $kpis['carreras'] ?></b>
        <span>Carreras en <?= $kpis['sedes'] ?> sedes</span>
    </div>
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#f59e0b,#ec4899);">
        <b><?= $kpis['becas'] ?> / <?= $kpis['convocatorias'] ?></b>
        <span>Becas / Convocatorias</span>
    </div>
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#ec4899,#8b5cf6);">
        <b><?= $kpis['tests'] ?></b>
        <span>Tests MBTI completados</span>
    </div>
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#22d3ee,#10b981);">
        <b><?= $cbStats['consultas'] ?></b>
        <span>Consultas al Chatbot (<?= $cbStats['faqs'] ?> FAQs)</span>
    </div>
    <div class="kpi-box" style="--kpi-accent: linear-gradient(90deg,#f59e0b,#ef4444);">
        <b><?= $cbStats['reportes_pendientes'] ?> / <?= $cbStats['reportes_total'] ?></b>
        <span>Reportes pendientes</span>
    </div>
</div>

<!-- Gráficas -->
<div class="charts-grid">
    <div class="chart-card">
        <h3>Distribución de Usuarios por Rol</h3>
        <p class="chart-sub">Proporción entre estudiantes, instituciones y administradores.</p>
        <div class="chart-box"><canvas id="chartRoles"></canvas></div>
    </div>

    <div class="chart-card">
        <h3>Oferta Académica y Contenido</h3>
        <p class="chart-sub">Totales actuales registrados en SISVO.</p>
        <div class="chart-box"><canvas id="chartContenido"></canvas></div>
    </div>

    <div class="chart-card">
        <h3>Perfiles Vocacionales MBTI</h3>
        <p class="chart-sub">Tipos de personalidad más frecuentes en el test vocacional.</p>
        <div class="chart-box"><canvas id="chartMbti"></canvas></div>
    </div>

    <div class="chart-card">
        <h3>Actividad del Sistema (Últimos 14 días)</h3>
        <p class="chart-sub">Eventos registrados diariamente en la bitácora.</p>
        <div class="chart-box"><canvas id="chartActividad"></canvas></div>
    </div>

    <div class="chart-card">
        <h3>Directorio Oficial por Tipo</h3>
        <p class="chart-sub">Universidades públicas, privadas e institutos en el catálogo.</p>
        <div class="chart-box"><canvas id="chartDirectorio"></canvas></div>
    </div>

    <div class="chart-card">
        <h3>Buzón de Reportes y Chatbot</h3>
        <p class="chart-sub">Estado de tickets de mantenimiento recibidos.</p>
        <div class="chart-box"><canvas id="chartReportes"></canvas></div>
    </div>
</div>

<!-- Tabla de Reportes de Mantenimiento -->
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
        <div>
            <h3 style="margin-bottom:2px;">Buzón de Mantenimiento y Reportes</h3>
            <p class="muted">Reportes enviados por usuarios con sesión iniciada desde la burbuja del asistente.</p>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="button" class="btn btn-pdf sm" onclick="descargarPdfModulo('reportes_mantenimiento')">PDF Reportes</button>
            <a class="btn btn-excel sm" href="<?= $baseAdm ?>/admin/reportes/excel?modulo=reportes_mantenimiento">Excel Reportes</a>
        </div>
    </div>

    <?php if (!$cbStats['disponible']): ?>
        <p class="muted">La base de datos del chatbot (<code>sisvov_db</code>) no está disponible actualmente.</p>
    <?php elseif (!$ultimosReportes): ?>
        <p class="muted">No hay reportes de mantenimiento registrados todavía.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Usuario / Correo</th>
                        <th>Detalle</th>
                        <th>Estado</th>
                        <th>Actualizar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ultimosReportes as $rep):
                        $est = $rep['estado_revision'] ?? 'Pendiente';
                        $estCls = $est === 'Resuelto' ? 'green' : ($est === 'En Revisión' ? 'blue' : 'amber');
                    ?>
                    <tr>
                        <td><?= (int) $rep['id_reporte'] ?></td>
                        <td class="muted" style="white-space:nowrap;"><?= adm_h($rep['fecha_envio']) ?></td>
                        <td><span class="badge blue"><?= adm_h($rep['tipo_reporte']) ?></span></td>
                        <td>
                            <strong><?= adm_h($rep['nombre_usuario'] ?? ($rep['ci_usuario'] ?? 'Usuario')) ?></strong><br>
                            <span class="muted"><?= adm_h($rep['correo_contacto']) ?></span>
                        </td>
                        <td style="max-width:340px;"><?= nl2br(adm_h($rep['detalle_mensaje'])) ?></td>
                        <td><span class="badge <?= $estCls ?>"><?= adm_h($est) ?></span></td>
                        <td>
                            <form class="estado-form" method="post" action="<?= $baseAdm ?>/admin/reportes/estado">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id_reporte" value="<?= (int) $rep['id_reporte'] ?>">
                                <select name="estado_revision" class="estado-select">
                                    <?php foreach (['Pendiente', 'En Revisión', 'Resuelto'] as $opt): ?>
                                        <option value="<?= $opt ?>" <?= $est === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn sm">Guardar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>

<script>
const BASE_ADM = <?= $jsonSafe($baseAdm) ?>;

function descargarExcelModulo(modulo) {
    window.location.href = BASE_ADM + '/admin/reportes/excel?modulo=' + encodeURIComponent(modulo);
}

async function descargarPdfModulo(modulo) {
    const btn = document.getElementById('btnExportPdf');
    if (btn) btn.disabled = true;
    try {
        const res = await fetch(BASE_ADM + '/admin/reportes/datos?modulo=' + encodeURIComponent(modulo), {
            credentials: 'same-origin'
        });
        if (!res.ok) throw new Error('No se pudo obtener el reporte.');
        const data = await res.json();
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: data.columnas.length > 5 ? 'landscape' : 'portrait', unit: 'pt', format: 'a4' });

        // Encabezado SISVO
        doc.setFillColor(37, 99, 235);
        doc.rect(0, 0, doc.internal.pageSize.getWidth(), 72, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(18);
        doc.setFont('helvetica', 'bold');
        doc.text('SISVO · Sistema Inteligente de Orientación Vocacional', 36, 30);
        doc.setFontSize(12);
        doc.setFont('helvetica', 'normal');
        doc.text(String(data.titulo || 'Reporte Oficial'), 36, 50);

        doc.setTextColor(71, 85, 105);
        doc.setFontSize(9.5);
        doc.text('Generado por: ' + (data.admin || 'Admin') + '   |   Fecha: ' + (data.fecha || '') + '   |   Registros: ' + (data.filas ? data.filas.length : 0), 36, 92);

        doc.autoTable({
            startY: 106,
            head: [data.columnas || []],
            body: (data.filas && data.filas.length) ? data.filas : [['Sin registros disponibles']],
            styles: { fontSize: 8.5, cellPadding: 5, overflow: 'linebreak' },
            headStyles: { fillColor: [79, 70, 229], textColor: 255, fontStyle: 'bold' },
            alternateRowStyles: { fillColor: [241, 245, 255] },
            margin: { left: 36, right: 36 }
        });

        doc.save('reporte_sisvo_' + modulo + '_' + new Date().toISOString().slice(0, 10) + '.pdf');
    } catch (err) {
        alert(err.message || 'Error al generar el PDF.');
    } finally {
        if (btn) btn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const isLight = document.documentElement.getAttribute('data-theme') === 'light';
    const textColor = isLight ? '#334155' : '#cbd5e1';
    const gridColor = isLight ? 'rgba(15,23,42,0.08)' : 'rgba(148,163,255,0.12)';
    const palette = ['#06b6d4', '#3b82f6', '#8b5cf6', '#ec4899', '#10b981', '#f59e0b', '#f43f5e', '#14b8a6'];

    Chart.defaults.color = textColor;
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    const rolesData = <?= $jsonSafe($usuariosPorRol) ?>;
    const mbtiData = <?= $jsonSafe($mbtiTop) ?>;
    const dirData = <?= $jsonSafe($dirPorTipo) ?>;
    const actData = <?= $jsonSafe($bitacoraDias) ?>;
    const repEstadoData = <?= $jsonSafe($reportesEstado) ?>;
    const kpis = <?= $jsonSafe($kpis) ?>;

    const emptyFallback = (arr, label) => arr.length ? arr : [{ etiqueta: label, total: 0 }];

    const rRows = emptyFallback(rolesData, 'Sin datos');
    new Chart(document.getElementById('chartRoles'), {
        type: 'doughnut',
        data: {
            labels: rRows.map(x => x.etiqueta),
            datasets: [{ data: rRows.map(x => Number(x.total)), backgroundColor: palette, borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('chartContenido'), {
        type: 'bar',
        data: {
            labels: ['Directorio', 'Carreras', 'Sedes', 'Becas', 'Convocatorias', 'Anuncios', 'Tests'],
            datasets: [{
                label: 'Total',
                data: [kpis.directorio, kpis.carreras, kpis.sedes, kpis.becas, kpis.convocatorias, kpis.anuncios, kpis.tests],
                backgroundColor: palette,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: gridColor } } }
        }
    });

    const mRows = emptyFallback(mbtiData, 'Sin tests aún');
    new Chart(document.getElementById('chartMbti'), {
        type: 'bar',
        data: {
            labels: mRows.map(x => x.etiqueta),
            datasets: [{ label: 'Estudiantes', data: mRows.map(x => Number(x.total)), backgroundColor: '#8b5cf6', borderRadius: 8 }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, grid: { color: gridColor } }, y: { grid: { display: false } } }
        }
    });

    const aRows = actData.length ? actData : [{ dia: 'Hoy', total: 0 }];
    new Chart(document.getElementById('chartActividad'), {
        type: 'line',
        data: {
            labels: aRows.map(x => x.dia),
            datasets: [{
                label: 'Eventos en Bitácora',
                data: aRows.map(x => Number(x.total)),
                borderColor: '#06b6d4',
                backgroundColor: 'rgba(6, 182, 212, 0.2)',
                fill: true,
                tension: 0.35,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: gridColor } } }
        }
    });

    const dRows = emptyFallback(dirData, 'Sin datos');
    new Chart(document.getElementById('chartDirectorio'), {
        type: 'polarArea',
        data: {
            labels: dRows.map(x => x.etiqueta),
            datasets: [{ data: dRows.map(x => Number(x.total)), backgroundColor: palette.map(c => c + 'cc') }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    const repRows = emptyFallback(repEstadoData, 'Sin reportes');
    new Chart(document.getElementById('chartReportes'), {
        type: 'doughnut',
        data: {
            labels: repRows.map(x => x.etiqueta),
            datasets: [{ data: repRows.map(x => Number(x.total)), backgroundColor: ['#f59e0b', '#3b82f6', '#10b981'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
<?php require __DIR__ . '/_footer.php'; ?>
