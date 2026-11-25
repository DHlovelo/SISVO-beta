<?php
/**
 * Copia este archivo a config.local.php y completa los datos de TU computadora.
 * Nunca subas config.local.php a GitHub ni lo entregues con contraseñas reales.
 */
return [
    'db_host' => '127.0.0.1',
    'db_port' => '3306',
    'db_name' => 'sisvo',
    'db_user' => 'root', // solo para pruebas locales con XAMPP
    'db_password' => '',

    // Copia la URL PRODUCCIÓN del nodo Webhook en n8n cuando publiques el flujo.
    // Para la prueba manual usa http://127.0.0.1:5678/webhook-test/sisvov-chat
    'n8n_webhook_url' => 'http://localhost:5678/webhook/sisvov-chat',

    // Debe ser la MISMA clave que guardes en la credencial Header Auth de n8n.
    'n8n_header_name' => 'X-SISVOV-TOKEN',
    'n8n_header_secret' => 'INTRODUCE_AQUI_TU_TOKEN',
];
