<?php
$nombreCompleto  = trim((string) ($usuario['nombre_completo'] ?? trim(($usuario['nombre'] ?? '') . ' ' . ($usuario['apellido_paterno'] ?? '') . ' ' . ($usuario['apellido_materno'] ?? ''))));
$tituloPagina    = 'Editar y Moderar – ' . ($nombreCompleto !== '' ? $nombreCompleto : $id);
$navActivo       = 'usuarios';
require __DIR__ . '/_header.php';

$estaActivo      = (int) ($usuario['activo'] ?? 1) === 1;
$esMiCuenta      = (string) $id === (string) ($admin['ci'] ?? '');
$motivoActual    = trim((string) ($usuario['motivo_suspension'] ?? ''));
$fechaSuspActual = trim((string) ($usuario['fecha_suspension'] ?? ''));
$suspHasta       = $usuario['suspendido_hasta'] ?? null;
$tieneTimer      = false;
$tiempoRestante  = '';
if (!$estaActivo && $suspHasta) {
    $tz  = new DateTimeZone('America/La_Paz');
    $now = new DateTime('now', $tz);
    $fin = new DateTime($suspHasta, $tz);
    if ($fin > $now) {
        $tieneTimer = true;
        $diff = $now->diff($fin);
        if ($diff->days > 0)  $tiempoRestante = $diff->days . 'd ' . $diff->h . 'h ' . $diff->i . 'm';
        elseif ($diff->h > 0) $tiempoRestante = $diff->h . 'h ' . $diff->i . 'm';
        else                  $tiempoRestante = $diff->i . 'm';
    }
}
?>
<style>
    .moderar-grid { display: grid; grid-template-columns: 1.05fr 1fr; gap: 24px; align-items: start; }
    @media (max-width: 860px) { .moderar-grid { grid-template-columns: 1fr; } }
    .section-title {
        font-size: 13px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .6px; color: var(--text-muted); margin-bottom: 14px;
        padding-bottom: 8px; border-bottom: 1px solid var(--border-subtle);
    }
    .corrob-box {
        background: var(--bg-input);
        border: 1px solid var(--border-medium);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 16px;
        font-size: 13px;
        line-height: 1.6;
    }
    .corrob-box strong { color: var(--text-primary); }
    .test-box {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }
    .mbti-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .6px;
        background: var(--primary-soft);
        color: var(--primary-400);
        border: 1px solid rgba(59,130,246,.35);
    }
</style>

<a class="btn sec sm" style="margin-bottom:16px; display:inline-flex;"
   href="/SISVOX/admin/listado?e=usuarios">← Volver a Usuarios</a>

<h1>⚙️ Editar y Moderar Usuario</h1>
<p class="sub">
    ID (CI): <strong><?= adm_h($id) ?></strong>
    &nbsp;|&nbsp; Nombre: <strong><?= adm_h($nombreCompleto !== '' ? $nombreCompleto : '—') ?></strong>
    &nbsp;|&nbsp; Correo: <strong><?= adm_h($usuario['correo'] ?? '—') ?></strong>
    &nbsp;|&nbsp; Rol: <strong><?= adm_h($usuario['rol'] ?? '—') ?></strong>
</p>

<?php if (!$estaActivo): ?>
    <div class="alert error" style="margin-bottom:20px;">
        🔒 <strong>Cuenta suspendida.</strong>
        <?php if ($tieneTimer): ?>
            &nbsp;·&nbsp; ⏱️ Tiempo restante: <strong id="countdown-txt"><?= adm_h($tiempoRestante) ?></strong>
            (Reactivación automática: <?= adm_h((new DateTime($suspHasta, new DateTimeZone('America/La_Paz')))->format('d/m/Y H:i')) ?>)
        <?php endif; ?>
        <?php if ($motivoActual !== ''): ?>
            <div style="margin-top:6px;"><strong>Motivo:</strong> <?= adm_h($motivoActual) ?></div>
        <?php endif; ?>
        <?php if ($fechaSuspActual !== ''): ?>
            <div style="opacity:.85; font-size:12px; margin-top:2px;">Suspendida desde: <?= adm_h($fechaSuspActual) ?></div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="alert ok" style="margin-bottom:20px;">
        ✅ Esta cuenta se encuentra <strong>activa</strong> y sin suspensión.
    </div>
<?php endif; ?>

<div class="moderar-grid">

    <!-- Columna izquierda: Edición de datos del usuario -->
    <div class="card">
        <div class="section-title">📝 Datos de la cuenta</div>
        <form method="post" action="/SISVOX/admin/moderar" autocomplete="off">
            <?= csrf_campo() ?>
            <input type="hidden" name="id" value="<?= adm_h($id) ?>">
            <input type="hidden" name="accion_moderar" value="editar_datos">

            <div class="form-group">
                <label for="f_nombre">Nombre(s) *</label>
                <input class="form-control" id="f_nombre" type="text" name="nombre"
                       value="<?= adm_h($usuario['nombre'] ?? '') ?>" required maxlength="100">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="f_ap_pat">Apellido paterno</label>
                    <input class="form-control" id="f_ap_pat" type="text" name="apellido_paterno"
                           value="<?= adm_h($usuario['apellido_paterno'] ?? '') ?>" maxlength="60">
                </div>

                <div class="form-group">
                    <label for="f_ap_mat">Apellido materno</label>
                    <input class="form-control" id="f_ap_mat" type="text" name="apellido_materno"
                           value="<?= adm_h($usuario['apellido_materno'] ?? '') ?>" maxlength="60">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="f_correo">Correo *</label>
                    <input class="form-control" id="f_correo" type="email" name="correo"
                           value="<?= adm_h($usuario['correo'] ?? '') ?>" required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="f_telefono">Teléfono * <span class="hint">(solo números, máx. 10)</span></label>
                    <input class="form-control" id="f_telefono" type="tel" name="telefono"
                           value="<?= adm_h($usuario['telefono'] ?? '') ?>" required maxlength="10"
                           pattern="[0-9]{1,10}" inputmode="numeric"
                           oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="f_fnac">Fecha de nacimiento *</label>
                    <input class="form-control" id="f_fnac" type="date" name="fecha_nacimiento"
                           value="<?= adm_h($usuario['fecha_nacimiento'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="f_rol">Rol *</label>
                    <select class="form-control" id="f_rol" name="rol">
                        <option value="usuario" <?= ($usuario['rol'] ?? '') === 'usuario' ? 'selected' : '' ?>>Estudiante</option>
                        <option value="institucion" <?= ($usuario['rol'] ?? '') === 'institucion' ? 'selected' : '' ?>>Institución</option>
                        <option value="admin" <?= ($usuario['rol'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="f_email_verif">Correo verificado</label>
                <select class="form-control" id="f_email_verif" name="email_verificado">
                    <option value="1" <?= (int) ($usuario['email_verificado'] ?? 0) === 1 ? 'selected' : '' ?>>Sí</option>
                    <option value="0" <?= (int) ($usuario['email_verificado'] ?? 0) === 0 ? 'selected' : '' ?>>No</option>
                </select>
            </div>

            <div class="form-group">
                <label for="f_clave">Nueva contraseña <span class="hint">(dejar vacío para no cambiar)</span></label>
                <input class="form-control" id="f_clave" type="password" name="nueva_contrasena"
                       autocomplete="new-password" minlength="8" maxlength="255" placeholder="Mínimo 8 caracteres">
            </div>

            <?php if ($esMiCuenta): ?>
                <p class="hint" style="margin-bottom:14px;">Es tu propia cuenta: no puedes quitarte el rol de administrador ni suspenderla.</p>
            <?php endif; ?>

            <button type="submit" class="btn" style="width:100%; justify-content:center;">💾 Guardar cambios</button>
        </form>
    </div>

    <!-- Columna derecha: Suspensión con corroboración + Eliminar intento de test -->
    <div>
        <!-- Tarjeta 1: Suspensión / Reactivación de cuenta -->
        <div class="card">
            <div class="section-title">
                <?= $estaActivo ? '🚫 Suspender cuenta' : '✅ Reactivar cuenta' ?>
            </div>

            <div class="corrob-box">
                <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">Datos registrados del usuario a corroborar:</div>
                <div><strong>ID (CI):</strong> <?= adm_h($id) ?></div>
                <div><strong>Nombre:</strong> <?= adm_h($nombreCompleto !== '' ? $nombreCompleto : '—') ?></div>
                <div><strong>Correo:</strong> <?= adm_h($usuario['correo'] ?? '—') ?></div>
            </div>

            <?php if ($esMiCuenta): ?>
                <p class="muted">No puedes suspender tu propia cuenta de administrador.</p>
            <?php else: ?>
                <form method="post" action="/SISVOX/admin/moderar"
                      onsubmit="return confirm('<?= $estaActivo ? '¿Confirmas suspender esta cuenta tras corroborar sus datos?' : '¿Confirmas reactivar esta cuenta?' ?>');">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= adm_h($id) ?>">
                    <input type="hidden" name="accion_moderar" value="<?= $estaActivo ? 'suspender' : 'reactivar' ?>">

                    <div class="form-group">
                        <label for="s_id">ID del usuario (CI) *</label>
                        <input class="form-control" id="s_id" type="text" name="id_confirmar"
                               value="<?= adm_h($id) ?>" required maxlength="20"
                               placeholder="Ingresa el CI del usuario">
                    </div>

                    <div class="form-group">
                        <label for="s_nombre">Corroborar nombre *</label>
                        <input class="form-control" id="s_nombre" type="text" name="nombre_check"
                               value="<?= adm_h($nombreCompleto) ?>" required maxlength="200"
                               placeholder="Nombre del usuario">
                    </div>

                    <div class="form-group">
                        <label for="s_correo">Corroborar correo *</label>
                        <input class="form-control" id="s_correo" type="email" name="correo_check"
                               value="<?= adm_h($usuario['correo'] ?? '') ?>" required maxlength="100"
                               placeholder="correo@ejemplo.com">
                    </div>

                    <?php if ($estaActivo): ?>
                        <div class="form-group">
                            <label for="suspend_duracion">⏱️ Temporizador de inhabilitación <span class="hint">(0 = indefinida)</span></label>
                            <div style="display:flex; gap:10px;">
                                <input class="form-control" type="number" name="suspend_duracion"
                                       id="suspend_duracion" min="0" max="9999" value="24"
                                       placeholder="0 = indefinida" style="flex:1;">
                                <select class="form-control" name="suspend_unidad" id="suspend_unidad" style="flex:1;">
                                    <option value="minutes">Minutos</option>
                                    <option value="hours" selected>Horas</option>
                                    <option value="days">Días</option>
                                    <option value="weeks">Semanas</option>
                                </select>
                            </div>
                            <div id="suspend-preview" class="hint" style="color:var(--accent-amber); margin-top:6px;"></div>
                        </div>

                        <div class="form-group">
                            <label for="s_motivo">Motivo de la suspensión * <span class="hint">(se enviará a su Gmail)</span></label>
                            <textarea class="form-control" id="s_motivo" name="motivo_suspension"
                                      style="min-height:80px;" required maxlength="500"
                                      placeholder="Explica el motivo de la inhabilitación y qué debe hacer para habilitarse…"></textarea>
                        </div>

                        <button type="submit" class="btn del" style="width:100%; justify-content:center;">
                            🚫 Suspender cuenta y notificar por correo
                        </button>
                    <?php else: ?>
                        <button type="submit" class="btn" style="width:100%; justify-content:center; background:linear-gradient(135deg,#059669,#10b981);">
                            ✅ Reactivar cuenta
                        </button>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>

        <!-- Tarjeta 2: Intento de Test Vocacional -->
        <div class="card">
            <div class="section-title">🧪 Intento de Test Vocacional</div>

            <?php if ($testUsuario): ?>
                <div class="test-box">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                        <span class="mbti-pill"><?= adm_h($testUsuario['mbti_tipo']) ?></span>
                        <small class="muted">Realizado: <?= adm_h($testUsuario['fecha_realizado']) ?></small>
                    </div>
                    <div style="font-size:14px; font-weight:600; color:var(--text-primary);">
                        <?= adm_h($testUsuario['mbti_nombre']) ?>
                    </div>
                    <p class="hint" style="margin-top:6px;">
                        Si eliminas este intento, el usuario podrá volver a rendir el test vocacional desde cero.
                    </p>
                </div>

                <form method="post" action="/SISVOX/admin/moderar"
                      onsubmit="return confirm('¿Eliminar el intento de test de <?= adm_h($nombreCompleto !== '' ? $nombreCompleto : $id) ?>? Esta acción quedará registrada en la bitácora y el usuario podrá volver a realizar el test.');">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= adm_h($id) ?>">
                    <input type="hidden" name="accion_moderar" value="eliminar_test">
                    <input type="hidden" name="id_confirmar" value="<?= adm_h($id) ?>">
                    <input type="hidden" name="nombre_check" value="<?= adm_h($nombreCompleto) ?>">
                    <input type="hidden" name="correo_check" value="<?= adm_h($usuario['correo'] ?? '') ?>">

                    <button type="submit" class="btn del" style="width:100%; justify-content:center;">
                        🗑️ Eliminar intento de test
                    </button>
                </form>
            <?php else: ?>
                <p class="muted">Este usuario aún no tiene ningún intento de test vocacional registrado.</p>
            <?php endif; ?>
        </div>
        <!-- Tarjeta 3: Apelaciones recibidas -->
        <div class="card">
            <div class="section-title">📩 Apelaciones recibidas</div>
            <?php if (empty($apelaciones)): ?>
                <p class="muted">Este usuario no ha enviado apelaciones.</p>
            <?php else: ?>
                <?php foreach ($apelaciones as $ap): ?>
                    <div style="border-left:3px solid var(--primary-500); background:var(--bg-input); border-radius:10px; padding:12px 14px; margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                            <span class="badge <?= $ap['estado'] === 'resuelta' ? 'green' : ($ap['estado'] === 'rechazada' ? 'red' : 'amber') ?>">
                                <?= adm_h(ucfirst($ap['estado'])) ?>
                            </span>
                            <small class="muted"><?= adm_h($ap['creado_en']) ?></small>
                        </div>
                        <p style="font-size:13px; color:var(--text-secondary); margin-bottom:8px;"><?= adm_h($ap['motivo']) ?></p>

                        <?php if ($ap['estado'] === 'pendiente'): ?>
                            <form method="post" action="/SISVOX/admin/resolver-apelacion">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="apelacion_id" value="<?= (int) $ap['id'] ?>">
                                <div class="form-group" style="margin-bottom:10px;">
                                    <textarea class="form-control" name="respuesta_admin" style="min-height:60px;"
                                              placeholder="Respuesta al usuario (opcional)…"></textarea>
                                </div>
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <button class="btn sm" name="estado" value="resuelta" type="submit"
                                            onclick="return confirm('¿Resolver a favor y reactivar la cuenta?')">
                                        ✅ Resolver y reactivar
                                    </button>
                                    <button class="btn del sm" name="estado" value="rechazada" type="submit">
                                        ❌ Rechazar
                                    </button>
                                </div>
                            </form>
                        <?php elseif (!empty($ap['respuesta_admin'])): ?>
                            <p class="hint"><strong>Respuesta:</strong> <?= adm_h($ap['respuesta_admin']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
(function() {
    const durInput  = document.getElementById('suspend_duracion');
    const unidInput = document.getElementById('suspend_unidad');
    const preview   = document.getElementById('suspend-preview');
    if (durInput && unidInput && preview) {
        const unidadMs = { minutes: 60000, hours: 3600000, days: 86400000, weeks: 604800000 };
        function actualizarPreview() {
            const dur  = parseInt(durInput.value, 10) || 0;
            const unid = unidInput.value;
            if (dur <= 0) {
                preview.textContent = 'Suspensión indefinida (solo se reactivará manualmente o por apelación).';
                return;
            }
            const expira = new Date(Date.now() + dur * unidadMs[unid]);
            preview.textContent = '📅 Se reactivará automáticamente el: ' + expira.toLocaleString('es-BO', {
                year:'numeric', month:'2-digit', day:'2-digit', hour:'2-digit', minute:'2-digit'
            });
        }
        durInput.addEventListener('input', actualizarPreview);
        unidInput.addEventListener('change', actualizarPreview);
        actualizarPreview();
    }

    const countEl = document.getElementById('countdown-txt');
    const suspHastaStr = <?= json_encode($tieneTimer ? $suspHasta : null) ?>;
    if (countEl && suspHastaStr) {
        const fin = new Date(suspHastaStr.replace(' ', 'T') + '-04:00');
        function tick() {
            const diff = fin - Date.now();
            if (diff <= 0) {
                countEl.textContent = 'Expirado (se reactivará automáticamente)';
                return;
            }
            const d = Math.floor(diff / 86400000);
            const h = Math.floor((diff % 86400000) / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);
            countEl.textContent = (d > 0 ? d + 'd ' : '') + String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        }
        tick();
        setInterval(tick, 1000);
    }
})();
</script>

<?php require __DIR__ . '/_footer.php'; ?>
