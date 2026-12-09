<?php
// Script para verificar publicaciones por caducar y enviar recordatorios por Gmail.
// Puede ejecutarse desde consola: C:\xampp\php\php.exe CONFIG\notificar_caducidad.php

require_once __DIR__ . '/sisvo_conexion.php';
require_once __DIR__ . '/../APP/HELPERS/notificador.php';

global $pdo;
$enviados = verificarYNotificarPorCaducar($pdo, 3);
echo "Notificaciones de caducidad enviadas: {$enviados}\n";
