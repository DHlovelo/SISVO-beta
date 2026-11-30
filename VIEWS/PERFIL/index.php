<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userData = $usuario ?? ($GLOBALS['usuario'] ?? []);
$mensajeAlerta = $GLOBALS['mensaje_perfil'] ?? '';
$nombreUsu = $userData['nombre_completo'] ?? (trim(($userData['nombre'] ?? '') . ' ' . ($userData['apellido_paterno'] ?? '') . ' ' . ($userData['apellido_materno'] ?? '')) ?: ($_SESSION['nombre'] ?? 'Estudiante'));
$ciUsu = $userData['ci_usu'] ?? ($userData['CI_usu'] ?? ($_SESSION['CI_usu'] ?? ''));
$correoUsu = $userData['correo'] ?? ($_SESSION['usuario']['email'] ?? 'No registrado');
?>

<div class="perfil-container-modern">
    <style>
        .perfil-container-modern {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px 0 60px 0;
            color: var(--text-primary);
        }

        .perfil-hero-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 35px;
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-card);
            flex-wrap: wrap;
        }
        .perfil-avatar {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary-600), var(--accent-purple));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            box-shadow: 0 8px 20px var(--primary-glow);
            flex-shrink: 0;
        }
        .perfil-hero-info {
            flex: 1;
            min-width: 250px;
        }
        .perfil-hero-info h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }
        .perfil-hero-meta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }
        .meta-pill {
            background: var(--bg-body);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .perfil-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 30px;
        }
        @media (max-width: 860px) {
            .perfil-grid { grid-template-columns: 1fr; }
        }

        .card-styled {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 30px;
            box-shadow: var(--shadow-card);
        }
        .card-styled h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group-p {
            margin-bottom: 20px;
        }
        .form-group-p label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
        }
        .input-styled-p {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            font-family: inherit;
        }
        .input-styled-p:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }
        .input-readonly {
            background: var(--bg-body);
            color: var(--text-muted);
            cursor: not-allowed;
            border-style: dashed;
        }
        .help-text {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: var(--text-dim);
        }

        .btn-guardar {
            background: var(--btn-accent-bg);
            color: var(--btn-accent-text);
            border: none;
            padding: 13px 26px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px var(--primary-glow);
            width: 100%;
        }
        .btn-guardar:hover {
            background: var(--btn-accent-hover);
            transform: translateY(-2px);
        }

        .alert-box {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--accent-emerald-soft);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--accent-emerald);
        }

        /* Enlaces rápidos en el perfil */
        .quick-links-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .quick-link-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-primary);
            transition: all 0.2s;
        }
        .quick-link-item:hover {
            transform: translateX(4px);
            border-color: var(--primary-500);
            background: var(--bg-card-hover);
        }
        .quick-icon {
            font-size: 22px;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .quick-text strong {
            display: block;
            font-size: 13px;
            color: var(--text-primary);
        }
        .quick-text span {
            font-size: 12px;
            color: var(--text-muted);
        }
    </style>

    <!-- Hero del Perfil -->
    <div class="perfil-hero-card">
        <div class="perfil-avatar">🎓</div>
        <div class="perfil-hero-info">
            <h1><?php echo htmlspecialchars($nombreUsu); ?></h1>
            <div class="perfil-hero-meta">
                <span class="meta-pill">🪪 CI: <?php echo htmlspecialchars($ciUsu); ?></span>
                <span class="meta-pill">✉️ <?php echo htmlspecialchars($correoUsu); ?></span>
                <span class="meta-pill" style="color: var(--accent-emerald);">✓ Estudiante Activo</span>
            </div>
        </div>
    </div>

    <?php if (!empty($mensajeAlerta)): ?>
        <div class="alert-box">
            <span>✓</span>
            <span><?= htmlspecialchars($mensajeAlerta) ?></span>
        </div>
    <?php endif; ?>

    <?php 
    $testRes = $GLOBALS['test_resultado'] ?? null;
    ?>

    <!-- Sección de Test Vocacional en Perfil -->
    <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 18px; padding: 25px 30px; margin-bottom: 30px; box-shadow: var(--shadow-card);">
        <?php if ($testRes): ?>
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px;">
                <div style="flex: 1; min-width: 280px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                        <span style="font-size: 20px;">🧠</span>
                        <h2 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin: 0;">Resultado Oficial de tu Test Vocacional MBTI</h2>
                        <span style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.3);">OFICIAL REGISTRADO</span>
                    </div>
                    <p style="color: var(--text-muted); font-size: 13.5px; margin-bottom: 12px;">
                        Completado el <strong><?= date('d/m/Y \a \l\a\s H:i', strtotime($testRes['fecha_realizado'])) ?></strong>. Registrado permanentemente en tu cuenta.
                    </p>
                    <div style="display: flex; align-items: baseline; gap: 12px; margin-bottom: 10px;">
                        <?php
                        $mbtiSigsP = ['E'=>'Extraversión','I'=>'Introversión','S'=>'Sensorial','N'=>'Intuitivo','T'=>'Racional','F'=>'Emocional','J'=>'Calificador','P'=>'Perceptivo'];
                        $tipoP = $testRes['mbti_tipo'];
                        $sigSignifP = implode(' · ', array_map(fn($l) => $mbtiSigsP[$l] ?? $l, str_split($tipoP)));
                        ?>
                        <img src="/SISVOX/imgs/mbti/<?= htmlspecialchars($tipoP) ?>.gif"
                             alt="Personaje <?= htmlspecialchars($tipoP) ?>"
                             style="width:80px; height:80px; border-radius:50%; border:2px solid var(--primary-500); object-fit:cover; flex-shrink:0;">
                        <div>
                            <span style="font-size: 26px; font-weight: 800; color: var(--primary-400, #60a5fa); letter-spacing: 1px; display: block;"><?= htmlspecialchars($testRes['mbti_tipo']) ?></span>
                            <span style="font-size: 11.5px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 2px;"><?= htmlspecialchars($sigSignifP) ?></span>
                            <span style="font-size: 16px; font-weight: 600; color: var(--text-primary);"><?= htmlspecialchars($testRes['mbti_nombre']) ?></span>
                        </div>
                    </div>
                    <div style="background: var(--bg-body); border: 1px solid var(--border-subtle); border-radius: 10px; padding: 12px 16px; font-size: 13.5px; color: var(--text-secondary); line-height: 1.5; margin-bottom: 15px;">
                        <strong style="color: var(--text-primary); display: block; margin-bottom: 4px;">Carreras sugeridas para tu perfil:</strong>
                        <?= nl2br(htmlspecialchars($testRes['carreras_sugeridas'])) ?>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px; justify-content: center; align-self: center;">
                    <a href="/SISVOX/mis_carreras" style="background: var(--btn-accent-bg); color: var(--btn-accent-text); padding: 10px 20px; border-radius: 20px; font-size: 13.5px; font-weight: 600; text-decoration: none; text-align: center; box-shadow: 0 4px 12px var(--primary-glow);">
                        🎯 Ver Mis Carreras &rarr;
                    </a>
                    <a href="/SISVOX/test" style="background: transparent; border: 1px solid var(--border-subtle); color: var(--text-secondary); padding: 9px 18px; border-radius: 20px; font-size: 13px; font-weight: 500; text-decoration: none; text-align: center;">
                        Ver Detalles del Test
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 18px;">
                <div style="flex: 1; min-width: 280px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                        <span style="font-size: 20px;">🧠</span>
                        <h2 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin: 0;">Test Vocacional MBTI (Pendiente)</h2>
                        <span style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.3);">1 SOLA OPORTUNIDAD</span>
                    </div>
                    <p style="color: var(--text-muted); font-size: 13.5px; margin: 0; line-height: 1.5;">
                        Aún no has completado tu test vocacional. Descubre tus fortalezas psicológicas y las mejores opciones profesionales para tu futuro universitario en Bolivia. Solo se puede responder 1 vez.
                    </p>
                </div>
                <div>
                    <a href="/SISVOX/test" style="background: var(--btn-accent-bg); color: var(--btn-accent-text); padding: 12px 24px; border-radius: 25px; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px var(--primary-glow);">
                        <span>Comenzar Test Ahora</span> <span>→</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="perfil-grid">
        <!-- Columna 1: Formulario de edición -->
        <div class="card-styled">
            <h2>⚙️ Información de la Cuenta</h2>
            <form action="" method="POST">
                <div class="form-group-p">
                    <label>Carnet de Identidad (CI)</label>
                    <input type="text" value="<?= htmlspecialchars($ciUsu) ?>" disabled class="input-styled-p input-readonly">
                    <span class="help-text">El CI es único y está asociado a tu registro oficial.</span>
                </div>

                <div class="form-group-p">
                    <label>Correo Electrónico</label>
                    <input type="email" value="<?= htmlspecialchars($correoUsu) ?>" disabled class="input-styled-p input-readonly">
                    <span class="help-text">Tu correo principal para notificaciones y alertas vocacionales.</span>
                </div>

                <div class="form-group-p">
                    <label for="nombre">Nombre(s) *</label>
                    <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($userData['nombre'] ?? '') ?>" required class="input-styled-p" placeholder="Tu(s) nombre(s)">
                </div>

                <div class="form-group-p">
                    <label for="apellido_paterno">Apellido Paterno</label>
                    <input type="text" name="apellido_paterno" id="apellido_paterno" value="<?= htmlspecialchars($userData['apellido_paterno'] ?? '') ?>" class="input-styled-p" placeholder="Tu apellido paterno">
                </div>

                <div class="form-group-p">
                    <label for="apellido_materno">Apellido Materno</label>
                    <input type="text" name="apellido_materno" id="apellido_materno" value="<?= htmlspecialchars($userData['apellido_materno'] ?? '') ?>" class="input-styled-p" placeholder="Tu apellido materno">
                </div>

                <div class="form-group-p">
                    <label for="password">Nueva Contraseña <span style="font-weight: normal; color: var(--text-dim);">(Opcional)</span></label>
                    <input type="password" name="password" id="password" placeholder="••••••••" class="input-styled-p">
                    <span class="help-text">Déjalo en blanco si prefieres mantener tu contraseña actual.</span>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-guardar">💾 Guardar Cambios de Perfil</button>
                </div>
            </form>
        </div>

        <!-- Columna 2: Accesos Rápidos del Estudiante -->
        <div class="card-styled">
            <h2>🚀 Accesos Rápidos</h2>
            <div class="quick-links-list">
                <a href="/SISVOX/instituciones" class="quick-link-item">
                    <div class="quick-icon">🏛️</div>
                    <div class="quick-text">
                        <strong>Instituciones</strong>
                        <span>Catálogo de UMSA, UPEA, etc.</span>
                    </div>
                </a>

                <a href="/SISVOX/instituciones?tab=publicaciones" class="quick-link-item">
                    <div class="quick-icon">📢</div>
                    <div class="quick-text">
                        <strong>Publicidades y Avisos</strong>
                        <span>Afiches y promociones</span>
                    </div>
                </a>

                <a href="/SISVOX/mis_carreras" class="quick-link-item">
                    <div class="quick-icon">🎯</div>
                    <div class="quick-text">
                        <strong>Mis Carreras</strong>
                        <span>Carreras afines a tu test</span>
                    </div>
                </a>

                <a href="/SISVOX/test" class="quick-link-item">
                    <div class="quick-icon">📝</div>
                    <div class="quick-text">
                        <strong>Test Vocacional</strong>
                        <span>Calcula tu perfil MBTI</span>
                    </div>
                </a>

                <a href="javascript:void(0)" onclick="if(window.openSisvoChat){window.openSisvoChat();}" class="quick-link-item">
                    <div class="quick-icon">🤖</div>
                    <div class="quick-text">
                        <strong>Asistente SISVO</strong>
                        <span>Abrir burbuja de orientación</span>
                    </div>
                </a>

                <a href="/SISVOX/becas" class="quick-link-item">
                    <div class="quick-icon">💡</div>
                    <div class="quick-text">
                        <strong>Becas Universitarias</strong>
                        <span>Oportunidades de estudio</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
