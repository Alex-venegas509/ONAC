<?php
// ============================================================================
// CONFIGURACIÓN CORREGIDA PARA TU ESTRUCTURA
// ============================================================================

// Base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sena');

// Paths base
define('ROOT_PATH', dirname(__FILE__));

// RUTAS CORREGIDAS SEGÚN TU ESTRUCTURA:
define('TCPDF_PATH', ROOT_PATH . '/tcpdf/');

// IMÁGENES - Ruta corregida a tu estructura real
define('IMAGES_PATH', dirname(ROOT_PATH) . '/informe_de_resultados/uploads/');

// Directorios del sistema
define('LOGS_PATH', ROOT_PATH . '/logs/');
define('CACHE_PATH', ROOT_PATH . '/cache/');
define('BACKUPS_PATH', ROOT_PATH . '/backups/');

// Configuración
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600);
define('LOG_ENABLED', true);
define('DEBUG_MODE', false); // Cambiar a false para evitar warnings

// Configuración para Windows
ini_set('memory_limit', '256M');
ini_set('max_execution_time', 300);

// SUPRIMIR WARNINGS DE TCPDF (PHP 8+)
error_reporting(E_ERROR | E_PARSE);

// Función para verificar paths
function verificarPaths() {
    echo "<h3>Verificación de Paths:</h3>";
    echo "<p>ROOT_PATH: " . ROOT_PATH . "</p>";
    echo "<p>TCPDF existe: " . (file_exists(TCPDF_PATH . 'tcpdf.php') ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p>TCPDF_PATH: " . TCPDF_PATH . "</p>";
    echo "<p>IMAGES_PATH: " . IMAGES_PATH . "</p>";
    echo "<p>Directorio imágenes existe: " . (is_dir(IMAGES_PATH) ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p>LOGS_PATH: " . LOGS_PATH . "</p>";
    echo "<p>Directorio logs existe: " . (is_dir(LOGS_PATH) ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p>Directorio cache existe: " . (is_dir(CACHE_PATH) ? '✅ SÍ' : '❌ NO') . "</p>";
}

// Si accedes directamente a config.php, muestra verificación
if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    verificarPaths();
}
?>