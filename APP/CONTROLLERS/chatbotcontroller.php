<?php
class ChatbotController {

    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_GET['route'] = 'chatbot';
        $layoutPath = __DIR__ . '/../../VIEWS/LAYOUTS/app_layout.php';
        $layoutAlt = __DIR__ . '/../../views/layouts/app_layout.php';
        if (file_exists($layoutPath)) {
            require_once $layoutPath;
        } elseif (file_exists($layoutAlt)) {
            require_once $layoutAlt;
        } else {
            require_once __DIR__ . '/../../views/chatbot/index.php';
        }
    }

    public function responder() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mensajeUsuario = strtolower(trim($_POST['mensaje'] ?? ''));

            $respuesta = "Lo siento, no entendí tu pregunta. ¿Puedes reformularla sobre orientación vocacional o becas?";

            if (strpos($mensajeUsuario, 'hola') !== false) {
                $respuesta = "¡Hola! Soy el asistente virtual de SISVO. ¿En qué puedo ayudarte hoy con tu vocación o tus estudios?";
            } elseif (strpos($mensajeUsuario, 'becas') !== false) {
                $respuesta = "Puedes revisar la sección de becas disponibles en nuestro menú principal para ver los requisitos y fechas de postulación.";
            } elseif (strpos($mensajeUsuario, 'carreras') !== false) {
                $respuesta = "SISVO te ayuda a evaluar tus opciones profesionales mediante nuestros tests vocacionales.";
            }

            header('Content-Type: application/json');
            echo json_encode(['respuesta' => $respuesta]);
            exit;
        }
    }
}
