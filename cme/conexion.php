<?php

// Conexión a la base de datos
try {
    $db = new mysqli('localhost', 'root', '', 'cme');
    $db->set_charset("utf8mb4"); // Establecer el conjunto de caracteres a utf8mb4 para soportar emojis y caracteres especiales

    // Verificar si hay errores de conexión
    if ($db->connect_error) {
        throw new Exception('Conexión fallida: ' . $db->connect_error);
    }
} catch (Exception $e) {
    die('Error en la conexión: ' . $e->getMessage());
}
?>