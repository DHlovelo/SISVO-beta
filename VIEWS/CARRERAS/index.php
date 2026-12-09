<?php
$listaCarreras = $GLOBALS['carrerasPublicas'] ?? null;

if ($listaCarreras === null) {
    require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
    global $pdo;

    if (!isset($pdo) || $pdo === null) {
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=sisvo;charset=utf8", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            $listaCarreras = [];
        }
    }

    if (isset($pdo) && $pdo !== null) {
        try {
            $stmt = $pdo->prepare("
                SELECT c.*, 
                       s.nombre_sede, s.ciudad, s.direccion,
                       COALESCE(i.nombre_institucion, u.nombre, 'Institución') AS nombre_institucion
                FROM carreras c 
                LEFT JOIN sedes s ON c.id_sede = s.id_sede 
                LEFT JOIN instituciones i ON c.CI_usu = i.CI_usu
                LEFT JOIN nuevo_usu u ON c.CI_usu = u.CI_usu
                WHERE c.activo = 1 AND (i.activo IS NULL OR i.activo = 1)
                ORDER BY c.id_carrera DESC
            ");
            $stmt->execute();
            $listaCarreras = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $listaCarreras = [];
        }
    } else {
        $listaCarreras = [];
    }
}
?>

<div style="max-width: 1400px; margin: 0 auto; width: 100%; padding: 10px 0 40px 0;">
    <div style="text-align: center; margin-bottom: 35px;">
        <span style="background: var(--primary-soft); color: var(--primary-400); font-size: 12px; font-weight: 700; padding: 5px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid rgba(59, 130, 246, 0.25); display: inline-block; margin-bottom: 12px;">
            🎓 Catálogo Universitario y Técnico
        </span>
        <h2 style="font-size: 32px; font-weight: 700; margin-bottom: 10px; color: var(--text-primary);">Oferta Académica de Carreras</h2>
        <p style="color: var(--text-muted); font-size: 15px; max-width: 680px; margin: 0 auto; line-height: 1.6;">Explora las carreras universitarias y técnicas publicadas por las instituciones registradas en SISVO.</p>
        
        <div style="max-width: 580px; margin: 25px auto 0 auto;">
            <input type="text" id="buscadorCarreras" placeholder="🔍 Buscar por carrera, institución o sede (ej. Sistemas, UNIFRANZ, La Paz)..." style="width: 100%; background-color: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 30px; padding: 14px 22px; color: var(--text-primary); outline: none; font-size: 14px; font-family: inherit; box-shadow: var(--shadow-card); box-sizing: border-box;">
        </div>
    </div>

    <div id="sinResultados" style="display: none; text-align: center; padding: 50px 20px; background: var(--bg-card); border-radius: 18px; border: 1px dashed var(--border-medium); color: var(--text-muted); font-size: 15px;">
        No se encontraron carreras que coincidan con tu búsqueda.
    </div>

    <?php if (empty($listaCarreras)): ?>
        <div style="text-align: center; padding: 60px 20px; background: var(--bg-card); border-radius: 18px; border: 1px dashed var(--border-medium); color: var(--text-muted);">
            <div style="font-size: 40px; margin-bottom: 12px;">🎓</div>
            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No hay carreras publicadas en el sistema actualmente</h3>
            <p>Las instituciones añaden su oferta académica desde su panel oficial.</p>
        </div>
    <?php else: ?>
        <div id="gridCarreras" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 24px;">
            <?php foreach ($listaCarreras as $carrera): 
                $textoBusqueda = strtolower(htmlspecialchars(
                    ($carrera['nombre_carrera'] ?? '') . ' ' .
                    ($carrera['nombre_institucion'] ?? '') . ' ' .
                    ($carrera['nombre_sede'] ?? '') . ' ' .
                    ($carrera['ciudad'] ?? '') . ' ' .
                    ($carrera['nivel_academico'] ?? '')
                ));
            ?>
                <div class="tarjeta-carrera" data-texto="<?= $textoBusqueda ?>" style="background-color: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 18px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: var(--shadow-card); transition: transform 0.2s, border-color 0.2s;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                            <span style="background: var(--primary-soft); color: var(--primary-400); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; border: 1px solid rgba(59, 130, 246, 0.25);">
                                🏛️ <?= htmlspecialchars($carrera['nombre_institucion'] ?? 'Institución') ?>
                            </span>
                            <?php if (!empty($carrera['nivel_academico'])): ?>
                                <span style="background: var(--bg-input); color: var(--text-muted); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px; border: 1px solid var(--border-subtle);">
                                    <?= htmlspecialchars($carrera['nivel_academico']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h3 style="font-size: 19px; font-weight: 700; color: var(--text-primary); margin-bottom: 10px; line-height: 1.35;">
                            <?= htmlspecialchars($carrera['nombre_carrera']) ?>
                        </h3>

                        <?php if (!empty($carrera['nombre_sede'])): ?>
                            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px; display: flex; align-items: center; gap: 5px;">
                                <span>📍</span>
                                <span>Sede: <strong style="color: var(--text-secondary);"><?= htmlspecialchars($carrera['nombre_sede']) ?></strong> (<?= htmlspecialchars($carrera['ciudad'] ?? '') ?>)</span>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($carrera['duracion'])): ?>
                            <p style="font-size: 13px; color: var(--accent-emerald); font-weight: 600; margin-bottom: 14px;">
                                ⏱️ Duración: <?= htmlspecialchars($carrera['duracion']) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($carrera['descripcion'])): ?>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.5; margin-bottom: 16px;">
                                <?= nl2br(htmlspecialchars($carrera['descripcion'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div style="border-top: 1px solid var(--border-subtle); padding-top: 14px; margin-top: auto; display: flex; justify-content: flex-end;">
                        <a href="/SISVOX/ver_institucion?ci=<?= urlencode($carrera['CI_usu'] ?? '') ?>" style="background: var(--primary-soft); color: var(--primary-400); border: 1px solid rgba(59, 130, 246, 0.3); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                            Ver Institución →
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    document.getElementById('buscadorCarreras').addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const tarjetas = document.querySelectorAll('.tarjeta-carrera');
        let contadorVisibles = 0;

        tarjetas.forEach(tarjeta => {
            const texto = tarjeta.getAttribute('data-texto') || '';
            if (texto.includes(query)) {
                tarjeta.style.display = 'flex';
                contadorVisibles++;
            } else {
                tarjeta.style.display = 'none';
            }
        });

        const sinRes = document.getElementById('sinResultados');
        if (sinRes) {
            sinRes.style.display = (contadorVisibles === 0 && tarjetas.length > 0) ? 'block' : 'none';
        }
    });
</script>
