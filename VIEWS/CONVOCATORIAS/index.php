<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$listaConvocatorias = $convocatorias ?? ($GLOBALS['convocatorias'] ?? []);
?>

<div class="convocatorias-pagina" style="max-width: 1150px; margin: 0 auto; padding: 10px 0 40px 0;">

    <div class="header-section" style="text-align: center; margin-bottom: 35px;">
        <span style="background: var(--primary-soft); color: var(--primary-400); font-size: 12px; font-weight: 700; padding: 5px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid rgba(59, 130, 246, 0.25); display: inline-block; margin-bottom: 12px;">
            📢 Admisiones y Oportunidades
        </span>
        <h1 style="color: var(--text-primary); font-size: 32px; font-weight: 700; margin-bottom: 10px;">Convocatorias Vigentes</h1>
        <p style="color: var(--text-muted); font-size: 15px; max-width: 680px; margin: 0 auto; line-height: 1.6;">Revisa las convocatorias académicas, exámenes de admisión y oportunidades abiertas en universidades e institutos de Bolivia.</p>
    </div>

    <!-- Buscador -->
    <div style="max-width: 580px; margin: 0 auto 35px auto;">
        <input type="text" id="buscadorConvocatorias" placeholder="🔍 Buscar por título, institución o categoría..." onkeyup="filtrarConvocatorias()" style="width: 100%; padding: 14px 22px; background: var(--bg-card); border: 1px solid var(--border-subtle); color: var(--text-primary); border-radius: 30px; font-size: 14px; outline: none; box-shadow: var(--shadow-card); transition: all 0.2s; font-family: inherit; box-sizing: border-box;">
    </div>

    <!-- Grid de Convocatorias -->
    <div class="contenedor-tarjetas" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 24px;">
        
        <?php if (empty($listaConvocatorias)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: var(--bg-card); border-radius: 18px; border: 1px dashed var(--border-medium); color: var(--text-muted);">
                <div style="font-size: 40px; margin-bottom: 12px;">📋</div>
                <h3 style="color: var(--text-primary); margin-bottom: 8px;">No hay convocatorias vigentes por el momento</h3>
                <p>Las instituciones publican nuevas fechas de examen y admisión periódicamente.</p>
            </div>
        <?php else: ?>

            <?php foreach ($listaConvocatorias as $conv): ?>
                <div class="tarjeta-item" data-texto="<?= strtolower(htmlspecialchars(($conv['titulo'] ?? '') . ' ' . ($conv['nombre_institucion'] ?? '') . ' ' . ($conv['categoria'] ?? ''))) ?>" style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 18px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: var(--shadow-card); transition: transform 0.2s, border-color 0.2s;">
                    
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <span style="background: var(--primary-soft); color: var(--primary-400); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; border: 1px solid rgba(59, 130, 246, 0.25); letter-spacing: 0.5px;">
                                🏛️ <?= htmlspecialchars($conv['nombre_institucion'] ?? 'Institución') ?>
                            </span>
                            <span style="background: var(--accent-purple-soft); color: var(--accent-purple); font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 20px;">
                                Convocatoria
                            </span>
                        </div>

                        <h3 style="color: var(--text-primary); font-size: 19px; font-weight: 700; margin-bottom: 12px; line-height: 1.35;">
                            <?= htmlspecialchars($conv['titulo'] ?? '') ?>
                        </h3>

                        <?php if (!empty($conv['categoria'])): ?>
                            <div style="display: inline-block; background: var(--bg-input); color: var(--text-muted); font-size: 12px; padding: 4px 10px; border-radius: 6px; margin-bottom: 14px; border: 1px solid var(--border-subtle);">
                                <strong>Categoría:</strong> <?= htmlspecialchars($conv['categoria']) ?>
                            </div>
                        <?php endif; ?>

                        <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                            <?= nl2br(htmlspecialchars($conv['descripcion'] ?? '')) ?>
                        </p>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-subtle); padding-top: 14px; margin-top: auto; font-size: 12px; color: var(--text-muted);">
                        <span>📅 Cierre: <strong style="color: var(--text-primary);"><?= !empty($conv['fecha_cierre']) ? htmlspecialchars($conv['fecha_cierre']) : 'Por definir' ?></strong></span>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

<script>
    function filtrarConvocatorias() {
        const input = document.getElementById('buscadorConvocatorias').value.toLowerCase().trim();
        const tarjetas = document.querySelectorAll('.tarjeta-item');
        
        tarjetas.forEach(tarjeta => {
            const texto = tarjeta.getAttribute('data-texto') || '';
            if (texto.includes(input)) {
                tarjeta.style.display = 'flex';
            } else {
                tarjeta.style.display = 'none';
            }
        });
    }
</script>
