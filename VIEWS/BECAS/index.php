<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$listaBecas = $becas ?? ($GLOBALS['becas'] ?? []);
?>
<link rel="stylesheet" href="/SISVOX/PUBLIC/CSS/becas.css">

<section class="becas-pagina">

    <div class="becas-encabezado">
        <span class="becas-badge">💡 Oportunidades y Apoyo Estudiantil</span>
        <h1>Becas y Apoyo Académico</h1>
        <p>Consulta las oportunidades de descuento, programas de excelencia e incentivos económicos disponibles.</p>
    </div>

    <div class="becas-controles">
        <input type="text" id="buscadorBecas" class="becas-buscador" placeholder="🔍 Buscar por tipo de beca o institución..." onkeyup="filtrarBecas()">
    </div>

    <div class="becas-grid">
        <?php if (empty($listaBecas)): ?>
            <div class="becas-vacio">
                <p style="font-size: 16px; margin-bottom: 8px;">🎓 No hay programas de becas disponibles en este momento.</p>
                <p style="font-size: 14px; color: #64748b; margin: 0;">Las instituciones abren postulaciones periódicamente. Vuelve a revisar pronto.</p>
            </div>
        <?php else: ?>
            <?php foreach ($listaBecas as $beca): ?>
                <?php
                    $textoBusqueda = mb_strtolower(htmlspecialchars(
                        ($beca['titulo'] ?? '') . ' ' .
                        ($beca['nombre_institucion'] ?? '') . ' ' .
                        ($beca['descripcion'] ?? '') . ' ' .
                        ($beca['requisitos'] ?? '')
                    ));
                ?>
                <article class="beca-card beca-item" data-texto="<?= $textoBusqueda ?>">
                    <div>
                        <div class="beca-card-top">
                            <span class="beca-badge-inst">
                                🏛️ <?= htmlspecialchars($beca['nombre_institucion'] ?? 'Institución') ?>
                            </span>
                            <span class="beca-badge-tipo">Beca</span>
                        </div>

                        <h3><?= htmlspecialchars($beca['titulo']) ?></h3>

                        <p class="beca-descripcion">
                            <?= nl2br(htmlspecialchars($beca['descripcion'])) ?>
                        </p>

                        <?php if (!empty($beca['requisitos'])): ?>
                            <div class="beca-requisitos">
                                <span class="beca-requisitos-label">📋 Requisitos:</span>
                                <p><?= nl2br(htmlspecialchars($beca['requisitos'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="beca-footer">
                        <div>
                            <span class="beca-fecha-label">Cierre</span>
                            <span class="beca-fecha-valor">⏳ <?= htmlspecialchars($beca['fecha_cierre'] ?? 'Vigente') ?></span>
                        </div>
                        <a href="#" class="beca-btn">
                            Postularse &rarr;
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="margin-top: 35px; text-align: center;">
        <a href="/SISVOX/PUBLIC/index.php?route=inicio_estudiante" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none; color: #94a3b8; font-size: 14px; font-weight: 500;">
            &larr; Volver al inicio
        </a>
    </div>

</section>

<script>
function filtrarBecas() {
    const input = document.getElementById('buscadorBecas').value.toLowerCase().trim();
    const tarjetas = document.getElementsByClassName('beca-item');

    for (let i = 0; i < tarjetas.length; i++) {
        const textoBusqueda = tarjetas[i].getAttribute('data-texto') || '';
        tarjetas[i].style.display = (input === '' || textoBusqueda.includes(input)) ? "flex" : "none";
    }
}
</script>