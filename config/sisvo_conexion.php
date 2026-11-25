<?php
// CONFIG/sisvo_conexion.php

$host = 'localhost';
$dbname = 'sisvo'; // Nombre exacto de tu base de datos en el SQL
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log('[SISVO DB] ' . $e->getMessage());
    http_response_code(503);
    die('El servicio no está disponible en este momento. Por favor, intenta nuevamente más tarde.');
}