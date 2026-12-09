<?php
$tituloPagina = 'Panel de administración';
$navActivo = 'dashboard';
require __DIR__ . '/_header.php';

$colorAccion = function (string $a): string {
    if (in_array($a, ['login_fallido', 'acceso_denegado', 'csrf_invalido', 'login_bloqueado'], true)) return 'red';
    if (in_array($a, ['eliminar', 'desactivar'], true)) return 'amber';
    if ($a === 'editar') return 'blue';
    if (in_array($a, ['login_ok', 'crear', 'activar'], true)) return 'green';
    return '';
};
?>
<div class="page-head">
    <div>
        <h1>Panel de administración</h1>
        <p class="sub">Gestiona usuarios, universidades, instituciones, becas, convocatorias, publicaciones y reportes oficiales.</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a class="btn ok" href="<?= $baseAdm ?>/admin/crear?e=instituciones">+ Nueva Institución</a>
        <a class="btn" href="<?= $baseAdm ?>/admin/crear?e=becas">+ Nueva Beca</a>
        <a class="btn" href="<?= $baseAdm ?>/admin/crear?e=convocatorias">+ Nueva Convocatoria</a>
        <a class="btn" href="<?= $baseAdm ?>/admin/crear?e=anuncios">+ Nueva Publicación</a>
    </div>
</div>

<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:22px;">
    <a class="btn sec" href="<?= $baseAdm ?>/admin/estadisticas">📊 Estadísticas y Gráficas</a>
    <a class="btn sec" href="<?= $baseAdm ?>/admin/reportes/excel?modulo=resumen">📥 Resumen Excel</a>
    <a class="btn sec" href="<?= $baseAdm ?>/admin/estadisticas#moduloReporte">📄 Reportes PDF</a>
</div>

<?php if (!$bitacoraLista): ?>
    <div class="alert error">El módulo de registro de actividad (bitácora) aún no se encuentra habilitado en el sistema.</div>
<?php endif; ?>

<?php if (isset($directorioListo) && !$directorioListo): ?>
    <div class="alert info">El directorio extendido de universidades aún no está disponible en el sistema.</div>
<?php endif; ?>

<div class="stats">
    <a class="stat" href="<?= $baseAdm ?>/admin/usuarios"><b><?= $stats['usuarios'] ?></b><span>Usuarios activos</span></a>
    <a class="stat" href="<?= $baseAdm ?>/admin/instituciones"><b><?= $stats['instituciones'] ?? 0 ?></b><span>Instituciones activas</span></a>
    <a class="stat" href="<?= $baseAdm ?>/admin/instituciones"><b class="<?= $stats['inst_pendientes'] ? 'warn' : '' ?>"><?= $stats['inst_pendientes'] ?></b><span>Instituciones por verificar</span></a>
    <a class="stat" href="<?= $baseAdm ?>/admin/becas"><b><?= $stats['becas'] ?></b><span>Becas activas</span></a>
    <a class="stat" href="<?= $baseAdm ?>/admin/convocatorias"><b><?= $stats['convocatorias'] ?></b><span>Convocatorias activas</span></a>
    <a class="stat" href="<?= $baseAdm ?>/admin/anuncios"><b><?= $stats['anuncios'] ?? 0 ?></b><span>Publicaciones activas</span></a>
    <a class="stat" href="<?= $baseAdm ?>/admin/directorio"><b><?= $stats['directorio'] ?></b><span>Universidades en directorio</span></a>
    <a class="stat <?= $fallidos24h >= 5 ? 'danger' : '' ?>" href="<?= $baseAdm ?>/admin/bitacora?accion=login_fallido"><b><?= $fallidos24h ?></b><span>Inicios de sesión fallidos (24 h)</span></a>
</div>

<div class="card">
    <h3>Actividad reciente</h3>
    <?php if (!$ultimos): ?>
        <p class="muted">Aún no hay registros.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Sobre</th></tr></thead>
            <tbody>
            <?php foreach ($ultimos as $r): ?>
                <tr>
                    <td class="muted"><?= adm_h($r['fecha']) ?></td>
                    <td><?= adm_h($r['nombre_completo'] ?? $r['nombre'] ?? '—') ?></td>
                    <td><span class="badge <?= $colorAccion($r['accion']) ?>"><?= adm_h($r['accion']) ?></span></td>
                    <td><?= adm_h(trim(($r['entidad'] ?? '') . ' ' . ($r['entidad_id'] ?? ''))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <p style="margin-top:14px"><a class="btn sec sm" href="<?= $baseAdm ?>/admin/bitacora">Ver bitácora completa</a></p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/_footer.php'; ?>