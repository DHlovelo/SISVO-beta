<?php
require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
global $pdo;

$convocatorias = [];
$becas = [];
try {
    $stmtConv = $pdo->query("SELECT c.*, COALESCE(i.nombre_institucion, 'Institución Aliada') AS nombre_institucion
                             FROM convocatorias c
                             LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
                             WHERE c.activo = 1 AND (i.activo IS NULL OR i.activo = 1)
                             ORDER BY c.created_at DESC
                             LIMIT 6");
    $convocatorias = $stmtConv->fetchAll(PDO::FETCH_ASSOC);

    $stmtBecas = $pdo->query("SELECT b.*, COALESCE(i.nombre_institucion, 'Institución Aliada') AS nombre_institucion
                              FROM becas b
                              LEFT JOIN instituciones i ON b.CI_usu = i.CI_usu
                              WHERE b.activo = 1 AND (i.activo IS NULL OR i.activo = 1)
                              ORDER BY b.created_at DESC
                              LIMIT 6");
    $becas = $stmtBecas->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $convocatorias = [];
    $becas = [];
}
$nombreEst = $_SESSION['nombre'] ?? 'Estudiante';
?>

<style>
    .est-dash { width: 100%; max-width: 1400px; margin: 0 auto; padding: 10px 0 40px; }
    .est-banner {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 22px;
        padding: 28px 30px;
        margin-bottom: 28px;
        box-shadow: var(--shadow-card);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
    }
    .est-banner h1 { font-size: 26px; font-weight: 800; color: var(--text-primary); margin-bottom: 6px; }
    .est-banner p { color: var(--text-muted); font-size: 14.5px; margin: 0; }
    .est-quick { display: flex; gap: 10px; flex-wrap: wrap; }
    .est-btn-pri {
        background: var(--brand-gradient); color: #fff; text-decoration: none;
        padding: 10px 20px; border-radius: 999px; font-weight: 700; font-size: 13.5px;
        box-shadow: 0 8px 20px -6px var(--primary-glow); transition: transform .2s;
    }
    .est-btn-pri:hover { transform: translateY(-2px); color: #fff; }
    .est-btn-sec {
        background: var(--bg-input); color: var(--text-primary); border: 1px solid var(--border-medium);
        text-decoration: none; padding: 10px 18px; border-radius: 999px; font-weight: 600; font-size: 13.5px;
        transition: border-color .2s;
    }
    .est-btn-sec:hover { border-color: var(--primary-400); color: var(--primary-400); }
    .est-sec-head {
        display: flex; justify-content: space-between; align-items: center;
        margin: 26px 0 16px; gap: 12px; flex-wrap: wrap;
    }
    .est-sec-head h2 { font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 0; }
    .est-sec-head a { color: var(--primary-400); font-size: 13.5px; font-weight: 600; text-decoration: none; }
    .est-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
    .est-card {
        background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 18px;
        padding: 22px; display: flex; flex-direction: column; justify-content: space-between;
        box-shadow: var(--shadow-card); transition: transform .2s, border-color .2s;
    }
    .est-card:hover { transform: translateY(-3px); border-color: var(--primary-400); }
    .est-card-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 12px; }
    .est-inst {
        background: var(--primary-soft); color: var(--primary-400); font-size: 11.5px; font-weight: 700;
        padding: 4px 10px; border-radius: 8px; border: 1px solid rgba(59, 130, 246, .25);
    }
    .est-tag {
        background: var(--accent-purple-soft); color: var(--accent-purple);
        font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 999px;
    }
    .est-tag.beca { background: var(--accent-emerald-soft); color: var(--accent-emerald); }
    .est-card h3 { font-size: 17px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px; }
    .est-card p { font-size: 13.5px; color: var(--text-secondary); line-height: 1.55; margin-bottom: 14px; }
    .est-foot {
        display: flex; justify-content: space-between; align-items: center;
        border-top: 1px solid var(--border-subtle); padding-top: 12px; font-size: 12.5px; color: var(--text-muted);
    }
    .est-empty {
        background: var(--bg-card); border: 1px dashed var(--border-medium); border-radius: 16px;
        padding: 28px; text-align: center; color: var(--text-muted); font-size: 14px;
    }
</style>

<div class="est-dash">
    <div class="est-banner">
        <div>
            <h1>¡Hola, <?= htmlspecialchars($nombreEst) ?>! 👋</h1>
            <p>Explora las últimas convocatorias y becas activas, o continúa con tu orientación vocacional.</p>
        </div>
        <div class="est-quick">
            <a href="/SISVOX/test" class="est-btn-pri">📝 Test Vocacional</a>
            <a href="/SISVOX/carreras" class="est-btn-sec">🎓 Carreras</a>
            <a href="/SISVOX/instituciones" class="est-btn-sec">🏛️ Instituciones</a>
            <a href="/SISVOX/perfil" class="est-btn-sec">👤 Mi Cuenta</a>
        </div>
    </div>

    <div class="est-sec-head">
        <h2>📢 Convocatorias Recientes</h2>
        <a href="/SISVOX/convocatorias">Ver todas &rarr;</a>
    </div>
    <?php if (empty($convocatorias)): ?>
        <div class="est-empty">No hay convocatorias publicadas por el momento.</div>
    <?php else: ?>
        <div class="est-grid">
            <?php foreach ($convocatorias as $conv): ?>
                <article class="est-card">
                    <div>
                        <div class="est-card-top">
                            <span class="est-inst">🏛️ <?= htmlspecialchars($conv['nombre_institucion']) ?></span>
                            <span class="est-tag"><?= htmlspecialchars($conv['categoria'] ?: 'Convocatoria') ?></span>
                        </div>
                        <h3><?= htmlspecialchars($conv['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($conv['descripcion'] ?? '')) ?></p>
                    </div>
                    <div class="est-foot">
                        <span>📅 Cierre: <strong style="color:var(--text-primary);"><?= htmlspecialchars($conv['fecha_cierre'] ?: 'Vigente') ?></strong></span>
                        <a href="/SISVOX/ver_institucion?ci=<?= urlencode($conv['CI_usu'] ?? '') ?>" style="color:var(--primary-400); font-weight:600; text-decoration:none;">Ver institución &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="est-sec-head">
        <h2>🎓 Becas Disponibles</h2>
        <a href="/SISVOX/becas">Ver todas &rarr;</a>
    </div>
    <?php if (empty($becas)): ?>
        <div class="est-empty">No hay becas publicadas por el momento.</div>
    <?php else: ?>
        <div class="est-grid">
            <?php foreach ($becas as $beca): ?>
                <article class="est-card">
                    <div>
                        <div class="est-card-top">
                            <span class="est-inst">🏛️ <?= htmlspecialchars($beca['nombre_institucion']) ?></span>
                            <span class="est-tag beca">Beca</span>
                        </div>
                        <h3><?= htmlspecialchars($beca['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($beca['descripcion'] ?? '')) ?></p>
                        <?php if (!empty($beca['requisitos'])): ?>
                            <p style="font-size:12.5px; color:var(--text-muted); background:var(--bg-input); padding:10px 12px; border-radius:10px; border:1px solid var(--border-subtle);">
                                <strong style="color:var(--text-primary);">Requisitos:</strong> <?= nl2br(htmlspecialchars($beca['requisitos'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="est-foot">
                        <span>⏳ Cierre: <strong style="color:var(--text-primary);"><?= htmlspecialchars($beca['fecha_cierre'] ?: 'Vigente') ?></strong></span>
                        <a href="/SISVOX/ver_institucion?ci=<?= urlencode($beca['CI_usu'] ?? '') ?>" style="color:var(--accent-emerald); font-weight:600; text-decoration:none;">Postular / Info &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
