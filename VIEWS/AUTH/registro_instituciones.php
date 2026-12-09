<?php
$tipoInstitucion = $_GET['tipo'] ?? 'instituto'; // Puede ser 'universidad' o 'instituto'
$esUniversidad = ($tipoInstitucion === 'universidad');
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de <?php echo $esUniversidad ? 'Universidad' : 'Instituto'; ?> - SISVO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/theme.css?v=3">
    <script>
        (function() {
            var saved = localStorage.getItem('sisvo_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            background-color: var(--bg-body);
            background-image: var(--bg-mesh);
            background-attachment: fixed;
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 24px;
        }

        .top-controls {
            position: fixed;
            top: 20px;
            right: 24px;
            z-index: 50;
        }

        .registro-container {
            max-width: 560px;
            width: 100%;
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px 36px;
            border-radius: 24px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-pop);
            animation: sisvoFadeUp 0.45s ease-out both;
        }

        .inst-brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary-400);
            border: 1px solid rgba(59, 130, 246, 0.28);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        p.subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .btn-submit {
            width: 100%;
            background: var(--brand-gradient);
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 15px;
            font-family: inherit;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
            margin-top: 8px;
            box-shadow: 0 10px 24px -6px var(--primary-glow);
        }

        .btn-submit:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
        }

        .back-link:hover {
            color: var(--text-primary);
        }
    </style>
</head>
<body>

    <div class="top-controls">
        <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
            <span class="theme-icon">🌙</span>
            <span class="theme-label">Oscuro</span>
        </button>
    </div>

    <div class="registro-container">
        <div class="inst-brand-tag">🏛️ SISVO · Registro Institucional</div>
        <h2><?php echo $esUniversidad ? 'Registro de Universidad' : 'Registro de Instituto o Escuela'; ?></h2>
        <p class="subtitle">Completa la información oficial para verificar tu institución en SISVO.</p>

        <?php
        $errInst = $_GET['error'] ?? '';
        $erroresInstMap = [
            'campos_vacios'        => 'Por favor, completa todos los campos obligatorios.',
            'email_duplicado'      => 'Ese correo electrónico ya está registrado.',
            'documentos_faltantes' => 'Debes subir los 4 documentos institucionales requeridos (SEPREC, NIT, Licencia de Funcionamiento y Testimonio de Constitución).',
            'documento_invalido'   => 'Los documentos deben estar en formato JPG o PDF y no superar los 5 MB cada uno.',
            'fallo_registro'       => 'Ocurrió un error al registrar la institución. Intenta nuevamente.',
        ];
        if (isset($erroresInstMap[$errInst])): ?>
            <div style="background:rgba(244,63,94,.14); border:1px solid rgba(244,63,94,.4); color:#fda4af; padding:11px 14px; border-radius:12px; font-size:13px; font-weight:600; margin-bottom:18px;">
                <?= htmlspecialchars($erroresInstMap[$errInst], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/SISVOX/procesar_registro_institucion" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="tipo_institucion" value="<?php echo htmlspecialchars($tipoInstitucion); ?>">

            <div class="form-group">
                <label>Nombre de la Institución</label>
                <input type="text" name="nombre_institucion" class="form-control" required placeholder="Ej. Universidad Privada / Instituto Tecnológico">
            </div>

            <div class="form-group">
                <label><?php echo $esUniversidad ? 'Correo Institucional (Debe incluir dominio oficial .edu)' : 'Correo Electrónico de Contacto'; ?></label>
                <input type="email" name="correo" class="form-control" required placeholder="<?php echo $esUniversidad ? 'contacto@universidad.edu.bo' : 'contacto@instituto.com'; ?>">
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>

            <div class="form-group">
                <label>Información Verídica de Verificación</label>
                <textarea name="info_verificacion" class="form-control" required placeholder="<?php echo $esUniversidad ? 'Indique resolución ministerial, sitio web oficial o datos de acreditación.' : 'Indique código de autorización, NIT o datos legales del instituto.'; ?>"></textarea>
            </div>

            <div class="form-group" style="padding-top:10px; border-top:1px solid var(--border-subtle);">
                <label style="color:var(--primary-400); font-weight:700; font-size:13.5px; margin-bottom:4px;">📄 Documentos Institucionales (Obligatorio · JPG o PDF)</label>
                <p style="font-size:12px; color:var(--text-muted); margin-bottom:12px;">Sube los siguientes 4 documentos legales para que un administrador verifique tu institución:</p>
            </div>

            <div class="form-group">
                <label for="doc_seprec">1. Matrícula de Comercio (SEPREC) (JPG o PDF)</label>
                <input type="file" id="doc_seprec" name="doc_seprec" class="form-control" accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
            </div>

            <div class="form-group">
                <label for="doc_nit">2. NIT (JPG o PDF)</label>
                <input type="file" id="doc_nit" name="doc_nit" class="form-control" accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
            </div>

            <div class="form-group">
                <label for="doc_licencia_funcionamiento">3. Licencia de Funcionamiento (JPG o PDF)</label>
                <input type="file" id="doc_licencia_funcionamiento" name="doc_licencia_funcionamiento" class="form-control" accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
            </div>

            <div class="form-group">
                <label for="doc_testimonio_constitucion">4. Testimonio de Constitución (JPG o PDF)</label>
                <input type="file" id="doc_testimonio_constitucion" name="doc_testimonio_constitucion" class="form-control" accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
            </div>

            <button type="submit" class="btn-submit">Registrar Institución &rarr;</button>
        </form>

        <a href="/SISVOX/home" class="back-link">&larr; Volver al inicio</a>
    </div>

    <script src="/SISVOX/js/theme.js"></script>
</body>
</html>
