<?php

class HomeController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['CI_usu'])) {
            header('Location: /SISVOX/login');
            exit;
        }

        $vistaInterna = __DIR__ . '/../../views/inicio_estudiante.php';
        
        $layoutPath = __DIR__ . '/../../views/layouts/app_layout.php';
        
        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } else {
            error_log('[SISVO HomeController] Layout no disponible.');
            http_response_code(500);
            echo 'No se pudo cargar la página solicitada en este momento.';
        }
    }
}