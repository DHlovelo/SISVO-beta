<!DOCTYPE html>
<html lang="es" data-theme="dark" data-estilo="cristal" data-esquinas="redondas" data-decoracion="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - SISVO</title>
    <link rel="stylesheet" href="/SISVOX/css/nuevo_usu.css?v=<?php echo time(); ?>">
</head>
<body>

    <section class="welcome-text">
        <h2>SISVO</h2>
        <p>Crea tu cuenta para poder descubrir tu verdadera vocación</p>
    </section>

    <main class="register-box">
        <h3>Crear Cuenta</h3>
        <?php
        $err = $_GET['error'] ?? '';
        $erroresMap = [
            'campos_vacios'        => 'Completa todos los campos obligatorios.',
            'email_duplicado'      => 'Ese correo electrónico ya está registrado.',
            'ci_duplicado'         => 'Esa cédula de identidad ya está registrada.',
            'ci_invalido'          => 'El número de CI debe contener entre 4 y 10 dígitos numéricos.',
            'telefono_invalido'    => 'El celular debe contener solo números y tener exactamente 8 dígitos.',
            'edad_minima'          => 'Debes tener al menos 17 años para registrarte.',
            'documentos_faltantes' => 'Debes subir los 2 documentos requeridos (foto con tu CI y anverso/reverso de tu carnet).',
            'documento_invalido'   => 'Los documentos deben estar en formato JPG o PDF y no superar los 5 MB.',
            'fallo_registro'       => 'Ocurrió un error al registrar la cuenta. Intenta nuevamente.',
        ];
        if (isset($erroresMap[$err])): ?>
            <div style="background:rgba(244,63,94,.14); border:1px solid rgba(244,63,94,.4); color:#fda4af; padding:10px 14px; border-radius:10px; font-size:13px; margin-bottom:14px;">
                <?= htmlspecialchars($erroresMap[$err], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/SISVOX/store_register" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                
                <div class="input-group full-width">
                    <label for="nombre">Nombre(s)</label>
                    <input type="text" id="nombre" name="nombre" required placeholder="Tu(s) nombre(s)">
                </div>

                <div class="input-group">
                    <label for="apellido_paterno">Apellido paterno</label>
                    <input type="text" id="apellido_paterno" name="apellido_paterno" required placeholder="Apellido paterno">
                </div>

                <div class="input-group">
                    <label for="apellido_materno">Apellido materno</label>
                    <input type="text" id="apellido_materno" name="apellido_materno" placeholder="Apellido materno">
                </div>

                <div class="input-group">
                    <label for="ci_numero">Cédula de identidad</label>
                    <div class="ci-group">
                        <input type="text" id="ci_numero" name="ci_numero" required
                               placeholder="Número CI" maxlength="10"
                               pattern="[0-9]{4,10}" inputmode="numeric"
                               oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);">
                        <select id="ci_extension" name="ci_extension" aria-label="Extensión de CI (opcional)">
                            <option value="" selected>Ext.</option>
                            <option value="LP" title="La Paz">LP</option>
                            <option value="CB" title="Cochabamba">CB</option>
                            <option value="SC" title="Santa Cruz">SC</option>
                            <option value="CH" title="Chuquisaca">CH</option>
                            <option value="OR" title="Oruro">OR</option>
                            <option value="PT" title="Potosí">PT</option>
                            <option value="TJ" title="Tarija">TJ</option>
                            <option value="BE" title="Beni">BE</option>
                            <option value="PD" title="Pando">PD</option>
                            <option value="EXT" title="Extranjero">EXT</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label for="telefono">Celular (8 dígitos)</label>
                    <input type="tel" id="telefono" name="telefono" required maxlength="8" minlength="8"
                           pattern="[0-9]{8}" inputmode="numeric"
                           oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,8);"
                           placeholder="Ej: 71234567">
                </div>

                <div class="input-group full-width">
                    <label for="correo">Correo electronico</label>
                    <input type="email" id="correo" name="correo" required placeholder="@">
                </div>

                <div class="input-group">
                    <label for="fecha_nacimiento">Fecha de nacimiento (mín. 17 años)</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required
                           max="<?= date('Y-m-d', strtotime('-17 years')) ?>">
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required placeholder="********">
                </div>

                <div class="input-group full-width" style="margin-top:6px; padding-top:12px; border-top:1px solid rgba(255,255,255,0.1);">
                    <label style="font-size:13.5px; font-weight:700; color:#93c5fd; margin-bottom:4px;">📄 Verificación de Identidad (Obligatorio · JPG o PDF)</label>
                    <p style="font-size:12px; opacity:0.8; margin:0 0 8px 0;">Para validar tu cuenta, sube estos 2 documentos. Un administrador los revisará.</p>
                </div>

                <div class="input-group full-width">
                    <label for="doc_rostro_ci">1. Foto de tu rostro sosteniendo tu CI (JPG o PDF)</label>
                    <input type="file" id="doc_rostro_ci" name="doc_rostro_ci" accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
                </div>

                <div class="input-group full-width">
                    <label for="doc_ci_anverso_reverso">2. Carnet de Identidad - Anverso y Reverso (JPG o PDF)</label>
                    <input type="file" id="doc_ci_anverso_reverso" name="doc_ci_anverso_reverso" accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
                </div>

            </div>

            <button type="submit" class="register-btn">
                <a style="pointer-events: none;">Registrarse</a>
            </button>
        </form>

        <div class="login-footer">
            <p>ya tienes una cuenta? <a href="/SISVOX/login">Inicia aqui</a></p>
        </div>
    </main>

</body>
</html>