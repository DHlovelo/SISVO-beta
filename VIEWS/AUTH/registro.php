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
            'campos_vacios'     => 'Completa todos los campos obligatorios.',
            'email_duplicado'   => 'Ese correo electrónico ya está registrado.',
            'telefono_invalido' => 'El teléfono debe contener solo números (máximo 10 dígitos).',
            'edad_minima'       => 'Debes tener al menos 17 años para registrarte.',
        ];
        if (isset($erroresMap[$err])): ?>
            <div style="background:rgba(244,63,94,.14); border:1px solid rgba(244,63,94,.4); color:#fda4af; padding:10px 14px; border-radius:10px; font-size:13px; margin-bottom:14px;">
                <?= htmlspecialchars($erroresMap[$err], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/SISVOX/store_register" method="POST">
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
                    <label for="CI_usu">Cedula de identidad</label>
                    <input type="text" id="CI_usu" name="CI_usu" required placeholder="CI">
                </div>

                <div class="input-group">
                    <label for="telefono">Teléfono (máx. 10 dígitos)</label>
                    <input type="tel" id="telefono" name="telefono" required maxlength="10"
                           pattern="[0-9]{1,10}" inputmode="numeric"
                           oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);"
                           placeholder="Solo números (ej: 71234567)">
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