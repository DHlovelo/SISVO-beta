<?php
$tituloPagina = 'Crear ' . $cfg['singular'];
$navActivo = $e;
require __DIR__ . '/_header.php';
$val = fn(string $campo, string $def = '') => (string) ($datos[$campo] ?? $def);
?>
<div class="page-head">
    <div>
        <h1>Crear <?= adm_h($cfg['singular']) ?></h1>
        <p class="sub">
            <?php if ($e === 'instituciones'): ?>
                Registra una institución directamente en SISVO sin necesidad de que tenga una cuenta previa.
            <?php else: ?>
                Publica una nueva <?= adm_h($cfg['singular']) ?> a nombre de cualquier institución activa.
            <?php endif; ?>
        </p>
    </div>
    <a class="btn sec" href="<?= $baseAdm ?>/admin/listado?e=<?= adm_h($e) ?>">&larr; Volver al listado</a>
</div>

<?php if (!empty($errores)): ?>
    <div class="alert error">Revisa los datos:<ul><?php foreach ($errores as $m): ?><li><?= adm_h($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<?php if ($e !== 'instituciones' && empty($institucionesDisponibles)): ?>
    <div class="alert info">
        No hay instituciones activas registradas todavía.
        <a href="<?= $baseAdm ?>/admin/crear?e=instituciones" style="color:inherit; font-weight:700; text-decoration:underline; margin-left:6px;">+ Crear primera institución</a>
    </div>
<?php endif; ?>

<form method="post" action="<?= $baseAdm ?>/admin/guardar_nuevo" enctype="multipart/form-data" class="card" autocomplete="off">
    <?= csrf_campo() ?>
    <input type="hidden" name="e" value="<?= adm_h($e) ?>">

    <?php if ($e === 'instituciones'): ?>
        <div class="grid-2">
            <div class="form-group">
                <label for="f_nombre">Nombre de la institución *</label>
                <input class="form-control" id="f_nombre" name="nombre_institucion" type="text" maxlength="150" required
                       value="<?= adm_h($val('nombre_institucion')) ?>" placeholder="Ej. Universidad Mayor / Instituto Técnico...">
            </div>

            <div class="form-group">
                <label for="f_tipo">Tipo de institución *</label>
                <select class="form-control" id="f_tipo" name="tipo_institucion" required>
                    <?php foreach ($cfg['campos']['tipo_institucion']['opciones'] as $k => $etq): ?>
                        <option value="<?= adm_h($k) ?>" <?= $val('tipo_institucion', 'universidad_privada') === $k ? 'selected' : '' ?>><?= adm_h($etq) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="f_nit">NIT (opcional)</label>
                <input class="form-control" id="f_nit" name="nit" type="text" maxlength="50"
                       value="<?= adm_h($val('nit')) ?>" placeholder="Número de identificación tributaria">
            </div>

            <div class="form-group">
                <label for="f_tel">Teléfono / Celular (opcional)</label>
                <input class="form-control" id="f_tel" name="telefono" type="text" maxlength="20"
                       value="<?= adm_h($val('telefono')) ?>" placeholder="Ej. 22441584 o 71234567">
            </div>

            <div class="form-group">
                <label for="f_web">Sitio web (opcional)</label>
                <input class="form-control" id="f_web" name="sitio_web" type="text" maxlength="150"
                       value="<?= adm_h($val('sitio_web')) ?>" placeholder="https://www.institucion.edu.bo">
            </div>

            <div class="form-group">
                <label for="f_verif">Estado de verificación *</label>
                <select class="form-control" id="f_verif" name="verificado">
                    <option value="1" <?= $val('verificado', '1') === '1' ? 'selected' : '' ?>>Verificada</option>
                    <option value="0" <?= $val('verificado') === '0' ? 'selected' : '' ?>>Pendiente</option>
                </select>
            </div>

            <div class="form-group" style="grid-column:1 / -1;">
                <label for="f_foto">Logo o foto de perfil (opcional)</label>
                <input class="form-control" id="f_foto" name="foto_perfil" type="file" accept="image/png,image/jpeg,image/webp,image/gif">
                <p class="hint">Formatos permitidos: JPG, PNG, WEBP o GIF.</p>
            </div>

            <div class="form-group" style="grid-column:1 / -1;">
                <label for="f_desc">Descripción institucional (opcional)</label>
                <textarea class="form-control" id="f_desc" name="descripcion" maxlength="5000" placeholder="Reseña, misión o información general de la institución..."><?= adm_h($val('descripcion')) ?></textarea>
            </div>
        </div>

    <?php else: ?>
        <div class="grid-2">
            <div class="form-group" style="grid-column:1 / -1;">
                <label for="f_inst">Institución que publica *</label>
                <select class="form-control" id="f_inst" name="CI_usu" required>
                    <option value="">-- Selecciona una institución --</option>
                    <?php foreach ($institucionesDisponibles as $inst): ?>
                        <option value="<?= adm_h($inst['CI_usu']) ?>" <?= $val('CI_usu') === (string) $inst['CI_usu'] ? 'selected' : '' ?>>
                            <?= adm_h($inst['nombre_institucion']) ?> (<?= adm_h($inst['CI_usu']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="hint">¿No aparece la institución? <a href="<?= $baseAdm ?>/admin/crear?e=instituciones" style="color:var(--primary-400);">Créala aquí sin necesidad de cuenta</a>.</p>
            </div>

            <div class="form-group" style="<?= $e === 'convocatorias' ? '' : 'grid-column:1 / -1;' ?>">
                <label for="f_titulo">Título *</label>
                <input class="form-control" id="f_titulo" name="titulo" type="text" maxlength="200" required
                       value="<?= adm_h($val('titulo')) ?>" placeholder="Título de la <?= adm_h($cfg['singular']) ?>">
            </div>

            <?php if ($e === 'convocatorias'): ?>
                <div class="form-group">
                    <label for="f_cat">Categoría *</label>
                    <input class="form-control" id="f_cat" name="categoria" type="text" maxlength="100" required
                           value="<?= adm_h($val('categoria')) ?>" placeholder="Ej. Admisión, Olimpiada, Seminario...">
                </div>
            <?php endif; ?>

            <?php if ($e === 'becas' || $e === 'convocatorias'): ?>
                <div class="form-group">
                    <label for="f_cierre">Fecha de cierre *</label>
                    <input class="form-control" id="f_cierre" name="fecha_cierre" type="date" required
                           value="<?= adm_h($val('fecha_cierre')) ?>">
                </div>
            <?php endif; ?>

            <?php if ($e === 'anuncios'): ?>
                <div class="form-group" style="grid-column:1 / -1;">
                    <label for="f_img">Imagen o afiche (opcional)</label>
                    <input class="form-control" id="f_img" name="imagen" type="file" accept="image/png,image/jpeg,image/webp,image/gif">
                    <p class="hint">Se mostrará en la sección de Publicidades y en el perfil de la institución.</p>
                </div>
            <?php endif; ?>

            <div class="form-group" style="grid-column:1 / -1;">
                <label for="f_desc">Descripción</label>
                <textarea class="form-control" id="f_desc" name="descripcion" maxlength="5000" placeholder="Detalles principales..."><?= adm_h($val('descripcion')) ?></textarea>
            </div>

            <?php if ($e === 'becas'): ?>
                <div class="form-group" style="grid-column:1 / -1;">
                    <label for="f_req">Requisitos</label>
                    <textarea class="form-control" id="f_req" name="requisitos" maxlength="5000" placeholder="Documentos o condiciones necesarias para postular..."><?= adm_h($val('requisitos')) ?></textarea>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:6px;">
        <button class="btn ok" type="submit">✓ Guardar <?= adm_h($cfg['singular']) ?></button>
        <a class="btn sec" href="<?= $baseAdm ?>/admin/listado?e=<?= adm_h($e) ?>">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
