<?php
$tituloPagina = $cfg['titulo'];
$navActivo = $e;
require __DIR__ . '/_header.php';

// Convierte un valor guardado en su etiqueta legible (p. ej. rol, activo, verificado)
$mostrar = function (string $col, $valor) use ($cfg) {
    $def = $cfg['campos'][$col] ?? null;
    if ($def && $def['tipo'] === 'select' && isset($def['opciones'][(string) $valor])) {
        return $def['opciones'][(string) $valor];
    }
    return $valor === null || $valor === '' ? '—' : $valor;
};
$badge = function (string $col, $valor): string {
    if (in_array($col, ['activo', 'verificado'], true)) return (string) $valor === '1' ? 'green' : 'red';
    if ($col === 'rol') return $valor === 'admin' ? 'amber' : 'blue';
    return '';
};
$qs = fn(array $extra) => http_build_query(array_filter(array_merge(['e' => $e, 'q' => $q], $extra), fn($v) => $v !== '' && $v !== null));
?>
<div class="page-head">
    <div>
        <h1><?= adm_h($cfg['titulo']) ?></h1>
        <p class="sub"><?= $total ?> registro(s)<?= $q !== '' ? ' para «' . adm_h($q) . '»' : '' ?>. Los cambios y estados quedan registrados en la bitácora.</p>
    </div>
    <?php if (!empty($cfg['creable'])): ?>
        <a class="btn ok" href="<?= $baseAdm ?>/admin/crear?e=<?= adm_h($e) ?>">+ Crear <?= adm_h($cfg['singular']) ?></a>
    <?php endif; ?>
</div>

<form method="get" action="<?= $baseAdm ?>/admin/listado" class="toolbar">
    <input type="hidden" name="e" value="<?= adm_h($e) ?>">
    <div class="form-group"><input class="form-control" type="search" name="q" value="<?= adm_h($q) ?>" placeholder="Buscar…" style="min-width:260px"></div>
    <button class="btn" type="submit">Buscar</button>
    <?php if ($q !== ''): ?><a class="btn sec" href="<?= $baseAdm ?>/admin/listado?e=<?= adm_h($e) ?>">Limpiar</a><?php endif; ?>
    <a class="btn sec" href="<?= $baseAdm ?>/admin/reportes/excel?modulo=<?= urlencode($e) ?>">📊 Excel</a>
    <button class="btn sec" type="button" onclick="exportarListadoPdf('<?= adm_h($e) ?>')">📄 PDF</button>
</form>

<div class="card">
<?php if (!$filas): ?>
    <p class="muted">No hay registros.</p>
<?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr>
            <?php foreach ($cfg['columnas'] as $etq): ?><th><?= adm_h($etq) ?></th><?php endforeach; ?>
            <th>Acciones</th>
        </tr></thead>
        <tbody>
        <?php foreach ($filas as $f): ?>
            <?php
            $idFila = $f[$cfg['pk_col']];
            $estaActivoFila = (int) ($f['activo'] ?? 1) === 1;
            ?>
            <tr class="<?= !$estaActivoFila ? 'is-inactive' : '' ?>">
                <?php foreach ($cfg['columnas'] as $col => $etq): ?>
                    <td>
                        <?php $cls = $badge($col, $f[$col] ?? ''); ?>
                        <?php if ($cls !== ''): ?>
                            <span class="badge <?= $cls ?>"><?= adm_h($mostrar($col, $f[$col] ?? '')) ?></span>
                        <?php else: ?>
                            <?= adm_h($mostrar($col, $f[$col] ?? '')) ?>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
                <td><div class="acciones">
                    <?php if ($e === 'usuarios'): ?>
                        <a class="btn sm" style="background:linear-gradient(135deg,#7c3aed,#a855f7); box-shadow:0 6px 18px -6px rgba(124,58,237,.5);"
                           href="<?= $baseAdm ?>/admin/moderar?id=<?= urlencode((string) $idFila) ?>">⚙️ Editar / Moderar</a>
                    <?php else: ?>
                        <a class="btn sm" href="<?= $baseAdm ?>/admin/editar?e=<?= adm_h($e) ?>&id=<?= urlencode((string) $idFila) ?>">Editar</a>
                    <?php endif; ?>
                    <?php if (!empty($cfg['eliminable'])): ?>
                        <form method="post" action="<?= $baseAdm ?>/admin/eliminar"
                              onsubmit="return confirm('<?= $estaActivoFila ? '¿Desactivar este registro? Dejará de mostrarse al público, pero podrás reactivarlo después.' : '¿Reactivar este registro para que vuelva a estar visible?' ?>');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="e" value="<?= adm_h($e) ?>">
                            <input type="hidden" name="id" value="<?= adm_h($idFila) ?>">
                            <?php if ($estaActivoFila): ?>
                                <button class="btn warn sm" type="submit">Desactivar</button>
                            <?php else: ?>
                                <button class="btn ok sm" type="submit">Reactivar</button>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>

    <?php if ($paginas > 1): ?>
        <div class="pager">
            <?php if ($pagina > 1): ?><a class="btn sec sm" href="<?= $baseAdm ?>/admin/listado?<?= $qs(['p' => $pagina - 1]) ?>">&larr; Anterior</a><?php endif; ?>
            <span>Página <?= $pagina ?> de <?= $paginas ?></span>
            <?php if ($pagina < $paginas): ?><a class="btn sec sm" href="<?= $baseAdm ?>/admin/listado?<?= $qs(['p' => $pagina + 1]) ?>">Siguiente &rarr;</a><?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
<script>
async function exportarListadoPdf(modulo) {
    try {
        const res = await fetch('<?= $baseAdm ?>/admin/reportes/datos?modulo=' + encodeURIComponent(modulo), { credentials: 'same-origin' });
        if (!res.ok) throw new Error('No se pudo generar el PDF.');
        const data = await res.json();
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: data.columnas.length > 5 ? 'landscape' : 'portrait', unit: 'pt', format: 'a4' });
        doc.setFillColor(37, 99, 235);
        doc.rect(0, 0, doc.internal.pageSize.getWidth(), 68, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(17);
        doc.setFont('helvetica', 'bold');
        doc.text('SISVO · ' + (data.titulo || 'Reporte'), 36, 40);
        doc.setTextColor(71, 85, 105);
        doc.setFontSize(9.5);
        doc.text('Generado por: ' + (data.admin || 'Admin') + ' | Fecha: ' + (data.fecha || '') + ' | Registros: ' + (data.filas ? data.filas.length : 0), 36, 88);
        doc.autoTable({
            startY: 102,
            head: [data.columnas || []],
            body: (data.filas && data.filas.length) ? data.filas : [['Sin registros']],
            styles: { fontSize: 8.5, cellPadding: 5 },
            headStyles: { fillColor: [79, 70, 229], textColor: 255, fontStyle: 'bold' },
            alternateRowStyles: { fillColor: [241, 245, 255] },
            margin: { left: 36, right: 36 }
        });
        doc.save('reporte_sisvo_' + modulo + '.pdf');
    } catch (e) {
        alert(e.message || 'Error exportando PDF.');
    }
}
</script>
<?php require __DIR__ . '/_footer.php'; ?>
