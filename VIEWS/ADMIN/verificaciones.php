<?php
$tituloPagina = 'Verificación de Documentos';
$navActivo = 'verificaciones';
require __DIR__ . '/_header.php';

$estadoBadge = function (string $est): string {
    return match ($est) {
        'aprobado'  => '<span class="badge green">Aprobado</span>',
        'rechazado' => '<span class="badge red">Rechazado</span>',
        default     => '<span class="badge amber">Pendiente</span>',
    };
};

$docLink = function (?string $ruta, string $etiqueta) use ($baseAdm): string {
    if (!$ruta) {
        return '<span class="muted">No subido</span>';
    }
    $url = $baseAdm . '/' . ltrim($ruta, '/');
    $esPdf = str_ends_with(strtolower($ruta), '.pdf');
    if ($esPdf) {
        return '<a class="btn sec sm" href="' . adm_h($url) . '" target="_blank" rel="noopener">📄 ' . adm_h($etiqueta) . ' (PDF)</a>';
    }
    return '<a href="' . adm_h($url) . '" target="_blank" rel="noopener" title="Abrir ' . adm_h($etiqueta) . '" style="display:inline-flex; flex-direction:column; align-items:center; gap:4px; text-decoration:none; color:var(--text-secondary); font-size:11.5px; font-weight:600; background:var(--bg-input); padding:6px; border-radius:10px; border:1px solid var(--border-subtle);">'
         . '<img src="' . adm_h($url) . '" alt="' . adm_h($etiqueta) . '" style="width:74px; height:52px; object-fit:cover; border-radius:6px;">'
         . '<span>🖼️ ' . adm_h($etiqueta) . '</span></a>';
};
?>

<div class="page-head">
    <div>
        <h1>Verificación de Documentos</h1>
        <p class="sub">Revisa los documentos enviados por usuarios e instituciones. Hasta que no los apruebes, no podrán iniciar sesión.</p>
    </div>
</div>

<div class="card">
    <h3>👤 Documentos de Usuarios (<?= count($usuariosDocs) ?>)</h3>
    <?php if (empty($usuariosDocs)): ?>
        <p class="muted">No hay usuarios con documentos enviados aún.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>CI</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Documentos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($usuariosDocs as $u): ?>
                    <?php $est = $u['estado_documentos'] ?? 'pendiente'; ?>
                    <tr>
                        <td><strong><?= adm_h($u['CI_usu']) ?></strong></td>
                        <td><?= adm_h(trim(($u['nombre'] ?? '') . ' ' . ($u['apellido_paterno'] ?? '') . ' ' . ($u['apellido_materno'] ?? ''))) ?></td>
                        <td class="muted"><?= adm_h($u['correo']) ?></td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <?= $docLink($u['doc_rostro_ci'] ?? null, 'Rostro + CI') ?>
                                <?= $docLink($u['doc_ci_anverso_reverso'] ?? null, 'CI Anverso/Reverso') ?>
                            </div>
                        </td>
                        <td><?= $estadoBadge($est) ?></td>
                        <td>
                            <div class="acciones">
                                <?php if ($est !== 'aprobado'): ?>
                                <form method="post" action="<?= $baseAdm ?>/admin/resolver_verificacion" onsubmit="return confirm('¿Aprobar esta cuenta? El usuario recibirá un correo y podrá iniciar sesión.');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="ci" value="<?= adm_h($u['CI_usu']) ?>">
                                    <input type="hidden" name="accion" value="aprobar">
                                    <button type="submit" class="btn ok sm">✅ Aprobar</button>
                                </form>
                                <?php endif; ?>
                                <?php if ($est !== 'rechazado'): ?>
                                <form method="post" action="<?= $baseAdm ?>/admin/resolver_verificacion" onsubmit="return confirm('¿Rechazar los documentos de este usuario?');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="ci" value="<?= adm_h($u['CI_usu']) ?>">
                                    <input type="hidden" name="accion" value="rechazar">
                                    <button type="submit" class="btn del sm">❌ Rechazar</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h3>🏛️ Documentos de Instituciones (<?= count($institucionesDocs) ?>)</h3>
    <?php if (empty($institucionesDocs)): ?>
        <p class="muted">No hay instituciones con documentos enviados aún.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Institución</th>
                        <th>Correo</th>
                        <th>Documentos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($institucionesDocs as $inst): ?>
                    <?php $est = $inst['estado_documentos'] ?? 'pendiente'; ?>
                    <tr>
                        <td><strong><?= adm_h($inst['CI_usu']) ?></strong></td>
                        <td><?= adm_h($inst['nombre_institucion'] ?? $inst['nombre']) ?></td>
                        <td class="muted"><?= adm_h($inst['correo']) ?></td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <?= $docLink($inst['doc_seprec'] ?? null, 'SEPREC') ?>
                                <?= $docLink($inst['doc_nit'] ?? null, 'NIT') ?>
                                <?= $docLink($inst['doc_licencia_funcionamiento'] ?? null, 'Licencia') ?>
                                <?= $docLink($inst['doc_testimonio_constitucion'] ?? null, 'Testimonio') ?>
                            </div>
                        </td>
                        <td><?= $estadoBadge($est) ?></td>
                        <td>
                            <div class="acciones">
                                <?php if ($est !== 'aprobado'): ?>
                                <form method="post" action="<?= $baseAdm ?>/admin/resolver_verificacion" onsubmit="return confirm('¿Aprobar esta institución? Recibirá un correo y podrá iniciar sesión.');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="ci" value="<?= adm_h($inst['CI_usu']) ?>">
                                    <input type="hidden" name="accion" value="aprobar">
                                    <button type="submit" class="btn ok sm">✅ Aprobar</button>
                                </form>
                                <?php endif; ?>
                                <?php if ($est !== 'rechazado'): ?>
                                <form method="post" action="<?= $baseAdm ?>/admin/resolver_verificacion" onsubmit="return confirm('¿Rechazar los documentos de esta institución?');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="ci" value="<?= adm_h($inst['CI_usu']) ?>">
                                    <input type="hidden" name="accion" value="rechazar">
                                    <button type="submit" class="btn del sm">❌ Rechazar</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
