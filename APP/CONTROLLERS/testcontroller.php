<?php

class TestController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $ci_usu = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? ($_SESSION['usuario']['ci'] ?? null);
        $testGuardado = null;

        if ($ci_usu) {
            require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
            global $pdo;
            if (!isset($pdo)) {
                $host = 'localhost';
                $dbname = 'sisvo';
                $username = 'root';
                $password = '';
                try {
                    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {}
            }

            if ($pdo) {
                $stmt = $pdo->prepare("SELECT * FROM test_resultados WHERE CI_usu = ?");
                $stmt->execute([$ci_usu]);
                $testGuardado = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }

        // Preguntas del test: se leen desde la tabla test_preguntas
        $preguntasTest = [];
        try {
            global $pdo;
            if (!isset($pdo) || !($pdo instanceof PDO)) {
                require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
            }
            if (isset($pdo) && $pdo instanceof PDO) {
                $preguntasTest = $pdo->query(
                    "SELECT id, dim, texto, op_a AS opA, op_b AS opB, val_a AS valA, val_b AS valB
                     FROM test_preguntas WHERE activo = 1 ORDER BY orden, id"
                )->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Throwable $e) {
            error_log('[SISVO TestController::index preguntas] ' . $e->getMessage());
        }
        $GLOBALS['testPreguntas'] = $preguntasTest;

        $GLOBALS['testGuardado'] = $testGuardado;
        $_GET['route'] = 'test';
        require_once __DIR__ . '/../../views/layouts/app_layout.php';
    }

    public function guardar() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        header('Content-Type: application/json; charset=utf-8');

        $ci_usu = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? ($_SESSION['usuario']['ci'] ?? null);
        if (!$ci_usu) {
            echo json_encode([
                'success' => false,
                'error' => 'Debes iniciar sesión con tu cuenta de estudiante para guardar el test.'
            ]);
            exit();
        }

        require_once __DIR__ . '/../../CONFIG/sisvo_conexion.php';
        global $pdo;
        if (!isset($pdo)) {
            $pdo = new PDO("mysql:host=localhost;dbname=sisvo;charset=utf8mb4", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        // Restricción: verificar si el usuario ya rindió el test previamente
        $stmtCheck = $pdo->prepare("SELECT id, fecha_realizado FROM test_resultados WHERE CI_usu = ?");
        $stmtCheck->execute([$ci_usu]);
        $existente = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if ($existente) {
            echo json_encode([
                'success' => false,
                'error' => 'Ya has realizado el test vocacional el ' . $existente['fecha_realizado'] . '. Solo se permite realizarlo una sola vez.'
            ]);
            exit();
        }

        // Leer datos JSON o POST
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if (!$data) {
            $data = $_POST;
        }

        $mbti_tipo = trim($data['mbti_tipo'] ?? '');
        $mbti_nombre = trim($data['mbti_nombre'] ?? '');
        $descripcion = trim($data['descripcion'] ?? '');
        $carreras_sugeridas = trim($data['carreras_sugeridas'] ?? '');
        $respuestas_json = isset($data['respuestas_json']) 
            ? (is_string($data['respuestas_json']) ? $data['respuestas_json'] : json_encode($data['respuestas_json']))
            : null;

        if (empty($mbti_tipo)) {
            echo json_encode(['success' => false, 'error' => 'No se recibió el resultado del tipo MBTI.']);
            exit();
        }

        try {
            $stmt = $pdo->prepare("
                INSERT INTO test_resultados (CI_usu, mbti_tipo, mbti_nombre, descripcion, carreras_sugeridas, respuestas_json, fecha_realizado)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$ci_usu, $mbti_tipo, $mbti_nombre, $descripcion, $carreras_sugeridas, $respuestas_json]);

            echo json_encode([
                'success' => true,
                'message' => '¡Test vocacional guardado exitosamente en tu cuenta!'
            ]);
            exit();
        } catch (Exception $e) {
            error_log('[SISVO TestController::guardar] ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'No se pudo guardar tu resultado en este momento. Intenta nuevamente.']);
            exit();
        }
    }
}
