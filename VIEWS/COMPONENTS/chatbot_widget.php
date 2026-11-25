<?php
if (defined('SISVO_CHATBOT_WIDGET_LOADED')) {
    return;
}
define('SISVO_CHATBOT_WIDGET_LOADED', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sisvoLoggedIn = (isset($_SESSION['CI_usu']) && trim((string) $_SESSION['CI_usu']) !== '') || !empty($_SESSION['usuario']);
$sisvoUserEmail = (string) ($_SESSION['correo'] ?? $_SESSION['usuario']['email'] ?? '');
$sisvoRol = (string) ($_SESSION['user_rol'] ?? $_SESSION['rol'] ?? ($_SESSION['usuario']['rol'] ?? ''));
$sisvoEsInstitucion = ($sisvoRol === 'institucion');
$sisvoNombre = (string) ($_SESSION['nombre'] ?? $_SESSION['nombre_institucion'] ?? ($_SESSION['usuario']['nombre'] ?? ''));
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="/SISVOX/assets/chatbot/chatbot.css?v=5">

<!-- Botón Flotante del Asistente SISVO -->
<button id="chat-toggle-btn" class="<?= $sisvoEsInstitucion ? 'inst-mode' : '' ?>" type="button" aria-label="Abrir Asistente SISVO" title="<?= $sisvoEsInstitucion ? 'Asistente Institucional SISVO' : 'Asistente Vocacional SISVO' ?>">
    <span class="chat-pulse-ring" aria-hidden="true"></span>
    <i class="bi <?= $sisvoEsInstitucion ? 'bi-building-check' : 'bi-robot' ?>"></i>
    <span class="chat-online-badge" aria-hidden="true"></span>
    <span class="chat-fab-tooltip"><?= $sisvoEsInstitucion ? 'Asistente Institucional' : 'Asistente SISVO' ?></span>
</button>

<?php if ($sisvoLoggedIn): ?>
<!-- Botón Flotante de Buzón de Mantenimiento (Solo usuarios con sesión iniciada) -->
<button id="maintenance-toggle-btn" type="button" data-sisvo-modal-target="#maintenanceModal" aria-label="Buzón de Mantenimiento y Reportes" title="Buzón de Mantenimiento / Reportes">
    <i class="bi bi-wrench-adjustable-circle-fill"></i>
    <span class="maint-fab-tooltip">Reportes y Mantenimiento</span>
</button>
<?php endif; ?>

<!-- Ventana Flotante del Chatbot -->
<div id="chat-modal" class="chat-container hidden <?= $sisvoEsInstitucion ? 'inst-mode' : '' ?>" role="dialog" aria-label="<?= $sisvoEsInstitucion ? 'Asistente Institucional SISVO' : 'Asistente Vocacional SISVO' ?>">
    <!-- Header -->
    <div class="chat-header">
        <div class="chat-header-info">
            <div class="chat-header-icon">
                <i class="bi <?= $sisvoEsInstitucion ? 'bi-building-check' : 'bi-cpu-fill' ?>"></i>
            </div>
            <div>
                <h6><?= $sisvoEsInstitucion ? 'Asistente Institucional SISVO' : 'Asistente SISVO' ?></h6>
                <small><i id="chat-status-dot" class="bi bi-circle-fill text-success micro-dot"></i> <span id="chat-status-text"><?= $sisvoEsInstitucion ? 'Modo Institución · En línea' : 'En línea' ?></span></small>
            </div>
        </div>
        <div class="chat-header-actions">
            <?php if ($sisvoLoggedIn): ?>
            <button id="maintenance-header-btn" type="button" class="chat-icon-btn" data-sisvo-modal-target="#maintenanceModal" title="Reportar falla o sugerencia">
                <i class="bi bi-wrench-adjustable"></i>
            </button>
            <?php endif; ?>
            <button id="clear-chat-btn" type="button" class="chat-icon-btn" title="Reiniciar Chat">
                <i class="bi bi-trash"></i>
            </button>
            <button id="close-chat-btn" type="button" class="chat-icon-btn" title="Cerrar Chat">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <!-- Escenario de Avatares Animados -->
    <div class="chat-stage">
        <div class="avatar-wrapper robot-wrapper">
            <div id="robot-speech-bubble" class="speech-bubble robot-bubble fade-in">
                <span id="robot-bubble-text">
                    <?php if ($sisvoEsInstitucion): ?>
                        ¡Hola<?= $sisvoNombre !== '' ? ', ' . htmlspecialchars($sisvoNombre, ENT_QUOTES, 'UTF-8') : '' ?>! Soy tu asistente institucional de SISVO. Te ayudo a gestionar carreras, sedes, becas, convocatorias y afiches.
                    <?php else: ?>
                        ¡Hola! Soy tu asistente vocacional de SISVO. ¿En qué te puedo ayudar hoy?
                    <?php endif; ?>
                </span>
            </div>
            <div class="avatar-img-box robot-avatar">
                <div class="robot-head">
                    <div class="headphone"></div>
                    <div class="eyes"><span class="eye left"></span><span class="eye right"></span></div>
                    <div class="smile"></div>
                </div>
                <div class="robot-body">
                    <div class="chest-screen"></div>
                </div>
            </div>
            <span class="avatar-badge bot-badge"><?= $sisvoEsInstitucion ? 'SISVO Institucional' : 'SISVO Bot' ?></span>
        </div>

        <div class="avatar-wrapper user-wrapper">
            <div id="user-speech-bubble" class="speech-bubble user-bubble fade-in opacity-0">
                <span id="user-bubble-text">...</span>
            </div>
            <div class="avatar-img-box human-avatar">
                <div class="human-head">
                    <div class="hair"></div>
                    <div class="headset-mic"></div>
                    <div class="human-face"></div>
                </div>
                <div class="human-body"></div>
            </div>
            <span class="avatar-badge user-badge"><?= $sisvoEsInstitucion ? 'Institución' : 'Usuario' ?></span>
        </div>
    </div>

    <!-- Cuerpo de Mensajes -->
    <div id="chat-body" class="chat-body">
        <div id="messages-list" aria-live="polite" aria-relevant="additions"></div>

        <div id="typing-indicator" class="d-none typing-indicator">
            <i class="bi bi-robot spin"></i> Escribiendo respuesta...
        </div>
    </div>

    <!-- Sugerencias Rápidas -->
    <div class="quick-suggestions">
        <?php if ($sisvoEsInstitucion): ?>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Cómo publico o gestiono carreras en SISVO?')">🎓 Publicar carreras</button>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Cómo registro o administro las sedes de mi institución?')">📍 Sedes</button>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Cómo publico una beca para estudiantes?')">💰 Becas</button>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Cómo publico una convocatoria de admisión?')">📢 Convocatorias</button>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Cómo actualizo mi perfil, logo o publico anuncios y afiches?')">🏛️ Cuenta y afiches</button>
        <?php else: ?>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Qué carreras ofrecen?')">🎓 Carreras</button>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('¿Cómo funcionan las becas?')">💰 Becas</button>
            <button type="button" class="chip-btn" onclick="sendQuickMessage('Iniciar test vocacional')">📝 Test</button>
        <?php endif; ?>
    </div>

    <!-- Input y Micrófono -->
    <div class="chat-footer">
        <button id="voice-btn" type="button" title="Usar Micrófono" aria-label="Usar Micrófono">
            <i class="bi bi-mic-fill"></i>
        </button>
        <input type="text" id="user-input" placeholder="<?= $sisvoEsInstitucion ? 'Consulta sobre tu panel institucional...' : 'Escribe tu consulta aquí...' ?>" autocomplete="off" maxlength="500" aria-label="Escribe tu consulta">
        <button id="send-btn" type="button" title="Enviar mensaje" aria-label="Enviar mensaje">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>

<?php if ($sisvoLoggedIn): ?>
<!-- Modal de Mantenimiento y Reportes (Solo usuarios con sesión iniciada) -->
<div id="maintenanceModalBackdrop" class="sisvo-modal-backdrop d-none"></div>
<div id="maintenanceModal" class="sisvo-modal d-none" tabindex="-1" role="dialog" aria-labelledby="maintenanceModalLabel" aria-hidden="true">
    <div class="sisvo-modal-dialog">
        <div class="sisvo-modal-content">
            <div class="sisvo-modal-header">
                <h5 id="maintenanceModalLabel">
                    <i class="bi bi-wrench-adjustable-circle"></i> Buzón de Mantenimiento y Reportes
                </h5>
                <button type="button" class="sisvo-modal-close" data-sisvo-modal-dismiss="true" aria-label="Cerrar">&times;</button>
            </div>
            <div class="sisvo-modal-body">
                <p class="sisvo-modal-desc">Reporta cualquier falla técnica, error en las respuestas o sugerencia para mantener actualizado el sistema SISVO.</p>
                <form id="maintenance-form">
                    <div id="form-alert" class="alert d-none"></div>
                    <div class="sisvo-field">
                        <label for="report-type">Tipo de Reporte</label>
                        <select id="report-type" required>
                            <option value="Error Técnico">Error Técnico / Bug en el Chatbot</option>
                            <option value="Actualización">Actualización de Carreras o Becas</option>
                            <option value="Sugerencia">Sugerencia de Mejora</option>
                        </select>
                    </div>
                    <div class="sisvo-field">
                        <label for="report-email">Correo Electrónico (Contacto)</label>
                        <input type="email" id="report-email" value="<?= htmlspecialchars($sisvoUserEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="tu@correo.com" maxlength="150" required>
                    </div>
                    <div class="sisvo-field">
                        <label for="report-message">Detalle del Mensaje</label>
                        <textarea id="report-message" rows="3" placeholder="Describe la falla o sugerencia en detalle..." minlength="10" maxlength="3000" required></textarea>
                    </div>
                    <button type="submit" id="btn-submit-report" class="sisvo-report-submit">
                        <span>Enviar Reporte a Mantenimiento</span>
                        <span class="spinner-border d-none" role="status" id="submit-spinner" aria-hidden="true"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="/SISVOX/assets/chatbot/chatbot.js?v=5"></script>
