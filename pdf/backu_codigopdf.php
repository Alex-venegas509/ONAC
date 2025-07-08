<?php
// ============================================================================
// GENERADOR DE PDF COMPLETO OPTIMIZADO - Sistema SENA
// Archivo: generar_pdf_completo_optimizado.php
// Versión: 3.0
// Fecha: 2025
// ============================================================================
// ============================================================================
// CORRECCIÓN PARA EVITAR ERRORES DE HEADERS Y IMAGENES YA SE POCISIONAN BIEN FALTA LO DE EAQ
// Y ARREGLAR PEQUEÑAS COSAS QUE DIGA ADRIANA QUE FALTA Y YA QUEDARIA.
// ============================================================================


// SUPRIMIR TODOS LOS WARNINGS Y DEPRECATED
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 0);

// INICIAR BUFFER DE SALIDA
ob_start();

// INCLUIR ARCHIVOS
require_once('tcpdf/tcpdf.php');
require_once('config.php');

// LIMPIAR CUALQUIER OUTPUT PREVIO
ob_clean();

// CONFIGURAR HEADERS PARA PDF
header('Content-Type: application/pdf');
header('Cache-Control: no-cache, must-revalidate');

// INICIAR SESIÓN SIN VERIFICACIÓN TEMPORAL (para testing)
session_start();
// Comentar temporalmente para testing:
/*
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit();
}
*/

// RESTO DE TU CÓDIGO CONTINÚA AQUÍ...
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    logError("Conexión fallida: " . $conn->connect_error);
    die("Conexión fallida: " . $conn->connect_error);
}

// Configurar charset
$conn->set_charset("utf8");

// Obtener cotización desde GET
$cotizacion = $_GET['cotizacion'] ?? '';
$debug_mode = isset($_GET['debug']) ? (int)$_GET['debug'] : 0;

// Debug completo - detener ejecución y mostrar información detallada
if ($debug_mode >= 2) {
    // Obtener datos para debug
    $datos_debug = obtenerDatosPorCotizacion($conn, $cotizacion);
    $ensayos_debug = detectarEnsayosActivos($datos_debug);
    
    mostrarDebugCompleto($conn, $cotizacion, $datos_debug, $ensayos_debug);
    exit(); // Detener aquí para mostrar solo el debug
}

if (empty($cotizacion)) {
    logError("Cotización requerida");
    die("Cotización requerida");
}

// ============================================================================
// CONFIGURACIÓN GLOBAL OPTIMIZADA
// ============================================================================
class PDFConfigOptimized {
    // Tamaño de página (280 × 396 mm)
    const PAGE_WIDTH = 280;
    const PAGE_HEIGHT = 396;
    
    // Márgenes ajustados al original
    const MARGIN_LEFT = 15;
    const MARGIN_RIGHT = 15;
    const MARGIN_TOP = 60;
    const MARGIN_BOTTOM = 25;
    
    // Fuentes
    const FONT_FAMILY = 'calibri';
    const FONT_SIZE = 14;
    const FONT_SIZE_SMALL = 8;
    const FONT_SIZE_LARGE = 14;
    const FONT_SIZE_HEADER = 12;
    
    // Área útil de trabajo
    const WORK_WIDTH = 250; // 280 - 15 - 15
    
    // Altura y espaciado
    const MIN_ROW_HEIGHT = 6;
    const LINE_HEIGHT_FACTOR = 0.42;
    const PADDING_CELL = 2;
    
    // Colores
    const COLOR_HEADER_BG = [220, 220, 220];
    const COLOR_ALT_ROW_BG = [240, 240, 240];
    const COLOR_WHITE_BG = [255, 255, 255];
    const COLOR_BORDER = [0, 0, 0];
    
    // Anchos de columnas optimizados
    const TABLE_COL_WIDTHS = [
        'client_data' => [80, 170],
        'ett_items' => [25, 35, 85, 35, 25, 45],
        'ett_results' => [25, 25, 30, 25, 25, 35, 30, 35, 20],
        'edd_results' => [25, 25, 30, 25, 25, 35, 30, 35, 20],
        'eaq_elements' => [70, 22, 22, 22, 22, 22, 22, 22, 22],
        'eaq_additional' => [70, 35, 35, 35, 35, 35],
        'metalographic' => [25, 25, 30, 25, 25, 35, 30, 35, 20],
        'density' => [25, 25, 30, 25, 25, 35, 30, 35, 20]
    ];
    
    // Cache y logging
    const CACHE_ENABLED = true;
    const CACHE_DURATION = 3600; // 1 hora
    const LOG_ENABLED = true;
}

// ============================================================================
// SISTEMA DE LOGGING Y CACHE
// ============================================================================

/**
 * Función de logging mejorada
 */
function logError($message, $level = 'ERROR') {
    if (!PDFConfigOptimized::LOG_ENABLED) return;
    
    if (!is_dir('logs')) {
        mkdir('logs', 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$level] $message" . PHP_EOL;
    
    file_put_contents('logs/pdf_generator.log', $log_message, FILE_APPEND | LOCK_EX);
}

/**
 * Sistema de cache simple
 */
class SimpleCache {
    private static $cache_dir = 'cache/';
    
    public static function get($key) {
        if (!PDFConfigOptimized::CACHE_ENABLED) return null;
        
        $file = self::$cache_dir . md5($key) . '.cache';
        
        if (!file_exists($file)) return null;
        
        $data = unserialize(file_get_contents($file));
        
        if ($data['expires'] < time()) {
            unlink($file);
            return null;
        }
        
        return $data['content'];
    }
    
    public static function set($key, $content, $duration = null) {
        if (!PDFConfigOptimized::CACHE_ENABLED) return;
        
        if (!is_dir(self::$cache_dir)) {
            mkdir(self::$cache_dir, 0755, true);
        }
        
        $duration = $duration ?? PDFConfigOptimized::CACHE_DURATION;
        $file = self::$cache_dir . md5($key) . '.cache';
        
        $data = [
            'content' => $content,
            'expires' => time() + $duration
        ];
        
        file_put_contents($file, serialize($data), LOCK_EX);
    }
    
    public static function clear($pattern = null) {
        if (!is_dir(self::$cache_dir)) return;
        
        $files = glob(self::$cache_dir . '*.cache');
        foreach ($files as $file) {
            if ($pattern === null || strpos($file, $pattern) !== false) {
                unlink($file);
            }
        }
    }
}

// ============================================================================
// FUNCIONES AUXILIARES PARA IMÁGENES Y OBSERVACIONES INTEGRADAS
// ============================================================================

/**
 * Buscar imagen específica para un ID Lab y tipo de ensayo
 */
function buscarImagenParaIdLab($conn, $cotizacion, $tipo_ensayo, $id_lab) {
    if (empty($id_lab) || empty($cotizacion) || empty($tipo_ensayo)) {
        return null;
    }
    
    logError("🔍 BÚSQUEDA CORREGIDA: Cotización=$cotizacion, Tipo=$tipo_ensayo, ID_Lab=$id_lab", 'INFO');
    
    // ✅ BÚSQUEDA EXACTA: cotización + tipo_ensayo + id_informe = id_lab
    $sql = "SELECT * FROM imagenes 
            WHERE cotizacion = ? 
            AND tipo_ensayo = ? 
            AND id_informe = ?
            AND activo = 1 
            ORDER BY orden ASC 
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $cotizacion, $tipo_ensayo, $id_lab);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Verificar que la imagen existe físicamente
        if (file_exists($row['ruta_imagen']) && is_readable($row['ruta_imagen'])) {
            logError("✅ IMAGEN EXACTA encontrada para ID Lab $id_lab: {$row['ruta_imagen']}", 'INFO');
            return $row;
        } else {
            logError("❌ Imagen en BD pero archivo no existe: {$row['ruta_imagen']}", 'WARNING');
        }
    }
    
    logError("❌ NO se encontró imagen para ID Lab: $id_lab, Tipo: $tipo_ensayo", 'INFO');
    return null;
}



/**
 * Buscar imagen específica para un ID Lab y tipo de ensayo (CORREGIDA)
 */
function buscarImagenParaIdLabENsayo($conn, $cotizacion, $tipo_ensayo, $id_lab) {
    if (empty($id_lab) || empty($cotizacion) || empty($tipo_ensayo)) {
        return null;
    }
    
    // Limpiar el tipo de ensayo para que coincida con la BD
    $tipo_ensayo_map = [
        'ETT' => 'ETT',
        'EDD' => 'EDD', 
        'EAQ' => 'EAQ',
        'STEM' => 'STEM',
        'STED' => 'STED'
    ];
    
    $tipo_bd = $tipo_ensayo_map[$tipo_ensayo] ?? $tipo_ensayo;
    
    // Estrategia 1: Buscar por cotización, tipo de ensayo y que el id_informe coincida con el id_lab
    $sql = "SELECT * FROM imagenes 
            WHERE cotizacion = ? 
            AND tipo_ensayo = ? 
            AND id_informe = ?
            AND activo = 1 
            ORDER BY orden ASC 
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $cotizacion, $tipo_bd, $id_lab);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Verificar que la imagen existe físicamente
        $ruta_completa = __DIR__ . '/' . $row['ruta_imagen'];
        if (file_exists($ruta_completa) && is_readable($ruta_completa)) {
            logError("Imagen encontrada para ID Lab $id_lab: {$row['ruta_imagen']}", 'INFO');
            return $row;
        } else {
            logError("Imagen en BD pero archivo no existe: $ruta_completa", 'WARNING');
        }
    }
    
    // Estrategia 2: Buscar solo por cotización y tipo (fallback)
    $sql = "SELECT * FROM imagenes 
            WHERE cotizacion = ? 
            AND tipo_ensayo = ? 
            AND activo = 1 
            ORDER BY orden ASC 
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $cotizacion, $tipo_bd);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $ruta_completa = __DIR__ . '/' . $row['ruta_imagen'];
        if (file_exists($ruta_completa) && is_readable($ruta_completa)) {
            logError("Imagen fallback encontrada para tipo $tipo_ensayo: {$row['ruta_imagen']}", 'INFO');
            return $row;
        }
    }
    
    logError("No se encontró imagen para ID Lab: $id_lab, Tipo: $tipo_ensayo, Cotización: $cotizacion", 'WARNING');
    return null;
}

/**
 * Obtener observaciones para un registro específico por ID Lab y tipo de ensayo
 */
function obtenerObservacionesPorIdLab($datos, $tipo_ensayo, $id_lab) {
    foreach ($datos as $row) {
        $id_campo = '';
        $obs_campo = '';
        
        switch ($tipo_ensayo) {
            case 'ETT':
                $id_campo = $row['RDEidlab'] ?? '';
                $obs_campo = $row['RDEobservacionesimg'] ?? '';
                break;
            case 'EDD':
                $id_campo = $row['REDEidlab'] ?? '';
                $obs_campo = $row['REDEobservacionesimg'] ?? '';
                break;
            case 'EAQ':
                $id_campo = $row['EAQidlab'] ?? '';
                $obs_campo = $row['EAQobservacionesimg'] ?? '';
                break;
            case 'STEM':
                $id_campo = $row['REEMidlab'] ?? '';
                $obs_campo = $row['REEMobservacionesimg'] ?? '';
                break;
            case 'STED':
                $id_campo = $row['REDidlab'] ?? '';
                $obs_campo = $row['REDobservacionesimg'] ?? '';
                break;
        }
        
        if ($id_campo === $id_lab && !empty(trim($obs_campo))) {
            return trim($obs_campo);
        }
    }
    
    return '';
}
function mostrarDebugCompleto($conn, $cotizacion, $datos, $ensayos_activos) {
    echo "<!DOCTYPE html><html><head><title>🔍 DEBUG - Generador PDF</title>";
    echo "<style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .debug-section { margin: 20px 0; padding: 20px; border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .debug-ok { border-left: 5px solid #4CAF50; }
        .debug-warning { border-left: 5px solid #FF9800; }
        .debug-error { border-left: 5px solid #F44336; }
        .debug-info { border-left: 5px solid #2196F3; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .path { font-family: 'Courier New', monospace; font-size: 12px; background: #f8f9fa; padding: 2px 4px; border-radius: 3px; }
        .status-ok { color: #4CAF50; font-weight: bold; }
        .status-error { color: #F44336; font-weight: bold; }
        .status-warning { color: #FF9800; font-weight: bold; }
    </style></head><body>";
    
    echo "<h1>🔍 DEBUG COMPLETO - Generador PDF</h1>";
    echo "<p style='background: #e3f2fd; padding: 10px; border-radius: 5px;'><strong>Cotización:</strong> $cotizacion | <strong>Timestamp:</strong> " . date('Y-m-d H:i:s') . "</p>";
    
    // 1. Información básica
    echo "<div class='debug-section debug-info'>";
    echo "<h2>📊 Información Básica del Sistema</h2>";
    echo "<table>";
    echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
    echo "<tr><td>Total registros en f055</td><td>" . count($datos) . "</td></tr>";
    echo "<tr><td>Ensayos detectados</td><td>" . implode(', ', array_keys($ensayos_activos)) . "</td></tr>";
    echo "<tr><td>Directorio de trabajo</td><td><span class='path'>" . getcwd() . "</span></td></tr>";
    echo "<tr><td>Directorio del script</td><td><span class='path'>" . __DIR__ . "</span></td></tr>";
    echo "</table>";
    echo "</div>";
    
    // 2. Verificación de imágenes por tipo
    echo "<div class='debug-section debug-info'>";
    echo "<h2>🖼️ Verificación de Imágenes por Tipo de Ensayo</h2>";
    
    $tipos_ensayo = ['ETT', 'EDD', 'EAQ', 'STEM', 'STED'];
    
    foreach ($tipos_ensayo as $tipo) {
        echo "<h3>📋 Ensayo: $tipo</h3>";
        
        $sql = "SELECT * FROM imagenes WHERE cotizacion = ? AND tipo_ensayo = ? AND activo = 1 ORDER BY orden";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $cotizacion, $tipo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Ruta</th><th>ID Informe</th><th>Archivo</th><th>Estado</th></tr>";
            
            while ($row = $result->fetch_assoc()) {
                $existe = file_exists($row['ruta_imagen']);
                $legible = is_readable($row['ruta_imagen']);
                
                if ($existe && $legible) {
                    $estado = "<span class='status-ok'>✅ VÁLIDA</span>";
                } else if ($existe && !$legible) {
                    $estado = "<span class='status-warning'>⚠️ SIN PERMISOS</span>";
                } else {
                    $estado = "<span class='status-error'>❌ NO EXISTE</span>";
                }
                
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td><span class='path'>{$row['ruta_imagen']}</span></td>";
                echo "<td>{$row['id_informe']}</td>";
                echo "<td>{$row['nombre_original']}</td>";
                echo "<td>$estado</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: #757575; font-style: italic;'>No hay imágenes registradas para este tipo de ensayo</p>";
        }
    }
    echo "</div>";
    
    // 3. Análisis de ID Labs en los datos
    echo "<div class='debug-section debug-info'>";
    echo "<h2>🔬 Análisis de ID Labs en los Datos</h2>";
    
    echo "<table>";
    echo "<tr><th>Fila</th><th>DIE ID (ETT-Items)</th><th>RDE ID (ETT-Resultados)</th><th>REDE ID (EDD)</th><th>EAQ ID</th><th>REEM ID (STEM)</th><th>RED ID (STED)</th></tr>";
    
    foreach ($datos as $i => $row) {
        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>" . ($row['DIEidlab'] ?? '<em>-</em>') . "</td>";
        echo "<td>" . ($row['RDEidlab'] ?? '<em>-</em>') . "</td>";
        echo "<td>" . ($row['REDEidlab'] ?? '<em>-</em>') . "</td>";
        echo "<td>" . ($row['EAQidlab'] ?? '<em>-</em>') . "</td>";
        echo "<td>" . ($row['REEMidlab'] ?? '<em>-</em>') . "</td>";
        echo "<td>" . ($row['REDidlab'] ?? '<em>-</em>') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    
    // 4. Test de búsqueda de imágenes
    echo "<div class='debug-section debug-info'>";
    echo "<h2>🔍 Test de Búsqueda de Imágenes por ID Lab</h2>";
    
    foreach ($tipos_ensayo as $tipo) {
        echo "<h4>🧪 Probando búsqueda para $tipo:</h4>";
        
        // Obtener IDs de este tipo
        $ids_a_probar = [];
        foreach ($datos as $row) {
            switch ($tipo) {
                case 'ETT':
                    if (!empty($row['RDEidlab'])) $ids_a_probar[] = $row['RDEidlab'];
                    break;
                case 'EDD':
                    if (!empty($row['REDEidlab'])) $ids_a_probar[] = $row['REDEidlab'];
                    break;
                case 'EAQ':
                    if (!empty($row['EAQidlab'])) $ids_a_probar[] = $row['EAQidlab'];
                    break;
                case 'STEM':
                    if (!empty($row['REEMidlab'])) $ids_a_probar[] = $row['REEMidlab'];
                    break;
                case 'STED':
                    if (!empty($row['REDidlab'])) $ids_a_probar[] = $row['REDidlab'];
                    break;
            }
        }
        
        $ids_a_probar = array_unique($ids_a_probar);
        
        if (empty($ids_a_probar)) {
            echo "<p style='color: #757575;'>No hay IDs para probar en este tipo de ensayo</p>";
            continue;
        }
        
        foreach ($ids_a_probar as $id_lab) {
            $imagen = buscarImagenParaIdLab($conn, $cotizacion, $tipo, $id_lab);
            
            if ($imagen) {
                echo "<p style='color: #4CAF50;'>✅ ID Lab <strong>'$id_lab'</strong>: Imagen encontrada - <span class='path'>{$imagen['ruta_imagen']}</span></p>";
            } else {
                echo "<p style='color: #F44336;'>❌ ID Lab <strong>'$id_lab'</strong>: No se encontró imagen válida</p>";
            }
        }
    }
    echo "</div>";
    
    // 5. Resumen y recomendaciones
    echo "<div class='debug-section debug-ok'>";
    echo "<h2>📋 Resumen y Recomendaciones</h2>";
    
    // Contar imágenes válidas
    $imagenes_validas = 0;
    $imagenes_total = 0;
    
    foreach ($tipos_ensayo as $tipo) {
        $sql = "SELECT COUNT(*) as total FROM imagenes WHERE cotizacion = ? AND tipo_ensayo = ? AND activo = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $cotizacion, $tipo);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $imagenes_total += $row['total'];
        
        // Contar válidas
        $sql = "SELECT ruta_imagen FROM imagenes WHERE cotizacion = ? AND tipo_ensayo = ? AND activo = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $cotizacion, $tipo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($img_row = $result->fetch_assoc()) {
            if (file_exists($img_row['ruta_imagen']) && is_readable($img_row['ruta_imagen'])) {
                $imagenes_validas++;
            }
        }
    }
    
    echo "<table>";
    echo "<tr><th>Métrica</th><th>Valor</th><th>Estado</th></tr>";
    echo "<tr><td>Imágenes en BD</td><td>$imagenes_total</td><td>" . ($imagenes_total > 0 ? "<span class='status-ok'>✅</span>" : "<span class='status-warning'>⚠️</span>") . "</td></tr>";
    echo "<tr><td>Imágenes válidas</td><td>$imagenes_validas</td><td>" . ($imagenes_validas > 0 ? "<span class='status-ok'>✅</span>" : "<span class='status-error'>❌</span>") . "</td></tr>";
    echo "<tr><td>Datos en f055</td><td>" . count($datos) . "</td><td>" . (count($datos) > 0 ? "<span class='status-ok'>✅</span>" : "<span class='status-error'>❌</span>") . "</td></tr>";
    echo "</table>";
    
    if ($imagenes_validas > 0 && count($datos) > 0) {
        echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
        echo "<h3 style='color: #2e7d32; margin-top: 0;'>🎉 ¡Sistema listo para generar PDF!</h3>";
        echo "<p>✅ Hay imágenes válidas</p>";
        echo "<p>✅ Hay datos en la base</p>";
        echo "<p>✅ Las funciones están funcionando</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
        echo "<h3 style='color: #c62828; margin-top: 0;'>⚠️ Problemas detectados</h3>";
        if ($imagenes_validas === 0) echo "<p>❌ No hay imágenes válidas</p>";
        if (count($datos) === 0) echo "<p>❌ No hay datos en f055</p>";
        echo "</div>";
    }
    echo "</div>";
    
    echo "<div style='text-align: center; margin: 30px 0;'>";
    echo "<a href='generar_pdf_completo_optimizado.php?cotizacion=$cotizacion' style='background: #4CAF50; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 0 10px; display: inline-block;'>📄 Generar PDF Normal</a>";
    echo "<a href='generar_pdf_completo_optimizado.php?cotizacion=$cotizacion&debug=1' style='background: #FF9800; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 0 10px; display: inline-block;'>🔍 Debug Ligero</a>";
    echo "</div>";
    
    echo "</body></html>";
}
function verificarBusquedaImagenes($conn, $cotizacion) {
    echo "<h2>🔍 VERIFICACIÓN DE BÚSQUEDA DE IMÁGENES</h2>";
    
    // Datos de ejemplo de tu BD
    $busquedas_prueba = [
        ['tipo' => 'ETT', 'id_lab' => 'CME-25-001-2'],
        ['tipo' => 'EDD', 'id_lab' => 'CME-25-001-3'], 
        ['tipo' => 'ETT', 'id_lab' => 'CME-25-026-I-6'],
        ['tipo' => 'EDD', 'id_lab' => 'CME-25-001-4']
    ];
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'><th>Tipo</th><th>ID Lab</th><th>Resultado</th><th>Estado</th></tr>";
    
    foreach ($busquedas_prueba as $busqueda) {
        $imagen = buscarImagenParaIdLabCorregida($conn, $cotizacion, $busqueda['tipo'], $busqueda['id_lab']);
        
        if ($imagen) {
            $resultado = "Imagen encontrada: {$imagen['nombre_original']}";
            $estado = '✅ ENCONTRADA';
            $color = 'lightgreen';
        } else {
            $resultado = 'No se encontró imagen';
            $estado = '❌ NO ENCONTRADA';
            $color = 'lightcoral';
        }
        
        echo "<tr style='background: $color;'>";
        echo "<td>{$busqueda['tipo']}</td>";
        echo "<td>{$busqueda['id_lab']}</td>";
        echo "<td>$resultado</td>";
        echo "<td><strong>$estado</strong></td>";
        echo "</tr>";
    }
    echo "</table>";
}

/**
 * Agregar fila con imagen y observaciones SOLO SI HAY CONTENIDO (CORREGIDA)
 */
function agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, $tipo_ensayo, $id_lab, $datos_completos, $ancho_total) {
    if (empty($id_lab)) {
        logError("🚫 ID Lab vacío - no procesar", 'INFO');
        return;
    }
    
    // Buscar imagen para este ID Lab específico
    $imagen = buscarImagenParaIdLab($conn, $cotizacion, $tipo_ensayo, $id_lab);
    
    // Obtener observaciones para este ID Lab específico
    $observaciones = obtenerObservacionesPorIdLab($datos_completos, $tipo_ensayo, $id_lab);
    
    // SOLO continuar si hay imagen O observaciones
    if (!$imagen && empty($observaciones)) {
        logError("🚫 No hay imagen ni observaciones para ID Lab: $id_lab, Tipo: $tipo_ensayo", 'INFO');
        return;
    }
    
    logError("📝 Agregando fila imagen+observaciones para ID Lab: $id_lab", 'INFO');
    
    // Calcular dimensiones (50/50 como solicitaste)
    $ancho_imagen = $ancho_total * 0.5; // 50% para imagen
    $ancho_observaciones = $ancho_total * 0.5; // 50% para observaciones
    $altura_fila = 60; // Altura fija para la fila de imagen+observaciones
    
    // Verificar espacio en página
    if ($pdf->GetY() + $altura_fila > $pdf->getPageHeight() - PDFConfigOptimized::MARGIN_BOTTOM) {
        $pdf->AddPage();
    }
    
    $x_inicial = $pdf->GetX();
    $y_inicial = $pdf->GetY();
    
    // ======= CELDA DE IMAGEN (IZQUIERDA - 50%) =======
    $pdf->SetXY($x_inicial, $y_inicial);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
    $pdf->SetLineWidth(0.2);
    
    // Dibujar celda para imagen
    $pdf->Rect($x_inicial, $y_inicial, $ancho_imagen, $altura_fila, 'D');
    
    if ($imagen) {
        try {
            $ruta_imagen = $imagen['ruta_imagen'];
            
            // Obtener dimensiones de la imagen
            $info = @getimagesize($ruta_imagen);
            if ($info !== false) {
                // Calcular dimensiones manteniendo proporción
                $img_width = $info[0];
                $img_height = $info[1];
                
                // Área disponible para imagen (con margen interno)
                $area_disponible_w = $ancho_imagen - 4;
                $area_disponible_h = $altura_fila - 4;
                
                // Calcular escala
                $escala_w = $area_disponible_w / $img_width;
                $escala_h = $area_disponible_h / $img_height;
                $escala = min($escala_w, $escala_h);
                
                $nueva_w = $img_width * $escala;
                $nueva_h = $img_height * $escala;
                
                // Centrar imagen en la celda
                $pos_x = $x_inicial + ($ancho_imagen - $nueva_w) / 2;
                $pos_y = $y_inicial + ($altura_fila - $nueva_h) / 2;
                
                // Insertar imagen
                $pdf->Image(
                    $ruta_imagen, 
                    $pos_x, 
                    $pos_y, 
                    $nueva_w, 
                    $nueva_h, 
                    '', 
                    '', 
                    '', 
                    false, 
                    300, 
                    '', 
                    false, 
                    false, 
                    1, 
                    false, 
                    false, 
                    false
                );
                
                logError("✅ Imagen insertada exitosamente: {$imagen['nombre_original']}", 'INFO');
            } else {
                throw new Exception("No se pudieron obtener las dimensiones de la imagen");
            }
        } catch (Exception $e) {
            logError("❌ Error al insertar imagen para ID Lab $id_lab: " . $e->getMessage(), 'ERROR');
            
            // Mostrar texto de error en lugar de imagen
            $pdf->SetXY($x_inicial + 2, $y_inicial + ($altura_fila / 2) - 5);
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
            $pdf->SetTextColor(200, 0, 0);
            $pdf->Cell($ancho_imagen - 4, 10, 'Error al cargar imagen', 0, 0, 'C');
            $pdf->SetTextColor(0, 0, 0);
        }
    } else {
        // No hay imagen - mostrar mensaje solo si hay observaciones
        if (!empty($observaciones)) {
            $pdf->SetXY($x_inicial + 2, $y_inicial + ($altura_fila / 2) - 5);
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
            $pdf->SetTextColor(150, 150, 150);
            $pdf->Cell($ancho_imagen - 4, 10, 'Sin imagen disponible', 0, 0, 'C');
            $pdf->SetTextColor(0, 0, 0);
        }
    }
    
    // ======= CELDA DE OBSERVACIONES (DERECHA - 50%) =======
    $pdf->SetXY($x_inicial + $ancho_imagen, $y_inicial);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_ALT_ROW_BG);
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    
    // Preparar texto de observaciones
    $texto_observaciones = trim($observaciones);
    if (empty($texto_observaciones)) {
        $texto_observaciones = 'Sin observaciones disponibles';
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
        $pdf->SetTextColor(150, 150, 150);
    }
    
    // Dibujar celda de observaciones con texto
    $pdf->MultiCell(
        $ancho_observaciones, 
        $altura_fila, 
        $texto_observaciones, 
        1, 
        'L', 
        true, 
        1, 
        '', 
        '', 
        true, 
        0, 
        false, 
        true, 
        $altura_fila, 
        'M'
    );
    
    // Resetear color de texto
    $pdf->SetTextColor(0, 0, 0);
    
    // Posicionarse para la siguiente sección
    $pdf->SetXY($x_inicial, $y_inicial + $altura_fila);
    $pdf->Ln(2); // Pequeño espacio entre secciones
    
    logError("✅ Fila imagen+observaciones completada para ID Lab: $id_lab", 'INFO');
}

/**
 * Valida y limpia datos para evitar campos vacíos
 */
function validarDatos($datos) {
    $resultado = [];
    
    foreach ($datos as $key => $valor) {
        $valor_limpio = trim($valor ?? '');
        
        // Valores considerados vacíos
        $valores_vacios = ['', '0000-00-00', '00:00:00', 'NULL', 'null', '0.00', '0'];
        
        if (!in_array($valor_limpio, $valores_vacios)) {
            $resultado[$key] = $valor_limpio;
        }
    }
    
    return $resultado;
}

/**
 * Calcula la altura necesaria para un texto en una celda
 */
function calcularAlturaTextoMejorada($pdf, $texto, $ancho) {
    if (empty($texto)) return PDFConfigOptimized::MIN_ROW_HEIGHT;
    
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    $lines = $pdf->getNumLines($texto, $ancho - PDFConfigOptimized::PADDING_CELL);
    $altura_calculada = $lines * PDFConfigOptimized::FONT_SIZE * PDFConfigOptimized::LINE_HEIGHT_FACTOR + PDFConfigOptimized::PADDING_CELL;
    
    return max($altura_calculada, PDFConfigOptimized::MIN_ROW_HEIGHT);
}

/**
 * Crea una fila de tabla optimizada con altura dinámica
 */
function crearFilaTablaOptimizada($pdf, $datos, $anchos, $es_encabezado = false, $fondo_gris = false) {
    if (empty($datos)) return;
    
    // Calcular altura máxima necesaria
    $altura_maxima = PDFConfigOptimized::MIN_ROW_HEIGHT;
    
    for ($i = 0; $i < count($datos) && $i < count($anchos); $i++) {
        if (isset($datos[$i]) && $anchos[$i] > 0) {
            $altura_calc = calcularAlturaTextoMejorada($pdf, $datos[$i], $anchos[$i]);
            $altura_maxima = max($altura_maxima, $altura_calc);
        }
    }
    
    // Verificar si necesitamos salto de página
    if ($pdf->GetY() + $altura_maxima > $pdf->getPageHeight() - PDFConfigOptimized::MARGIN_BOTTOM) {
        $pdf->AddPage();
    }
    
    $x_inicial = $pdf->GetX();
    $y_inicial = $pdf->GetY();
    
    // Configurar estilos
    if ($es_encabezado) {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->SetLineWidth(0.3);
    } else {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
        if ($fondo_gris) {
            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_ALT_ROW_BG);
        } else {
            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
        }
        $pdf->SetLineWidth(0.2);
    }
    
    $pdf->SetDrawColor(...PDFConfigOptimized::COLOR_BORDER);
    
    // Dibujar celdas
    for ($i = 0; $i < count($datos) && $i < count($anchos); $i++) {
        if (isset($datos[$i]) && $anchos[$i] > 0) {
            $x_posicion = $x_inicial + array_sum(array_slice($anchos, 0, $i));
            $pdf->SetXY($x_posicion, $y_inicial);
            
            // Determinar alineación
            $texto = $datos[$i];
            $alineacion = (strlen($texto) > 50) ? 'L' : 'C';
            
            $pdf->MultiCell(
                $anchos[$i], 
                $altura_maxima, 
                $texto, 
                1, 
                $alineacion, 
                true, 
                0, 
                '', 
                '', 
                true, 
                0, 
                false, 
                true, 
                $altura_maxima, 
                'M'
            );
        }
    }
    
    // Posicionarse para la siguiente fila
    $pdf->SetXY($x_inicial, $y_inicial + $altura_maxima);
    $pdf->SetLineWidth(0.2);
}

/**
 * Crear sección de datos optimizada
 */
function crearSeccionDatosOptimizada($pdf, $titulo, $campos, $anchos_seccion = null) {
    if ($anchos_seccion === null) {
        $anchos_seccion = PDFConfigOptimized::TABLE_COL_WIDTHS['client_data'];
    }
    
    // Filtrar campos vacíos
    $campos_validos = [];
    foreach ($campos as $campo) {
        if (count($campo) >= 2 && !empty(trim($campo[1]))) {
            $campos_validos[] = $campo;
        }
    }
    
    if (empty($campos_validos)) return;
    
    // Título de la sección
    if (!empty($titulo)) {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->SetLineWidth(0.3);
        $pdf->SetDrawColor(...PDFConfigOptimized::COLOR_BORDER);
        $pdf->Cell(array_sum($anchos_seccion), 8, $titulo, 1, 1, 'C', true);
        $pdf->Ln(1);
    }
    
    // Campos de datos
    $pdf->SetLineWidth(0.2);
    foreach ($campos_validos as $index => $campo) {
        // Calcular altura necesaria
        $altura_etiqueta = calcularAlturaTextoMejorada($pdf, $campo[0], $anchos_seccion[0]);
        $altura_valor = calcularAlturaTextoMejorada($pdf, $campo[1], $anchos_seccion[1]);
        $altura_maxima = max($altura_etiqueta, $altura_valor);
        
        $x_inicial = $pdf->GetX();
        $y_inicial = $pdf->GetY();
        
        // Celda de etiqueta (fondo gris)
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_ALT_ROW_BG);
        $pdf->MultiCell($anchos_seccion[0], $altura_maxima, $campo[0], 1, 'L', true, 0, '', '', true, 0, false, true, $altura_maxima, 'M');
        
        // Celda de valor (fondo blanco)
        $pdf->SetXY($x_inicial + $anchos_seccion[0], $y_inicial);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
        $pdf->MultiCell($anchos_seccion[1], $altura_maxima, $campo[1], 1, 'L', true, 1, '', '', true, 0, false, true, $altura_maxima, 'M');
    }
    
    $pdf->Ln(3);
}

// ============================================================================
// CLASE PDF PERSONALIZADA OPTIMIZADA
// ============================================================================
class InformePDFOptimizado extends TCPDF {
    private $datos_cliente = [];
    private $cotizacion = '';
    private $es_acreditado = false;
    
    public function __construct() {
        parent::__construct('P', 'mm', [PDFConfigOptimized::PAGE_WIDTH, PDFConfigOptimized::PAGE_HEIGHT]);
        $this->SetMargins(PDFConfigOptimized::MARGIN_LEFT, PDFConfigOptimized::MARGIN_TOP, PDFConfigOptimized::MARGIN_RIGHT);
        $this->SetHeaderMargin(5);
        $this->SetFooterMargin(PDFConfigOptimized::MARGIN_BOTTOM);
        $this->SetAutoPageBreak(TRUE, 30);
        
        // Configuración de fuente por defecto
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    }
    
    public function setDatosCliente($datos) {
        $this->datos_cliente = $datos;
    }
    
    public function setCotizacion($cotizacion) {
        $this->cotizacion = $cotizacion;
    }
    
    public function setEsAcreditado($acreditado) {
        $this->es_acreditado = $acreditado;
    }
    
    public function Header() {
        $this->SetTextColor(0, 0, 0);
        
        // Sección izquierda - Información del centro
        $this->SetXY(PDFConfigOptimized::MARGIN_LEFT, 15);
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
        $this->Cell(0, 4, 'CENTRO DE MATERIALES Y ENSAYOS', 0, 1, 'L');
        $this->SetX(PDFConfigOptimized::MARGIN_LEFT);
        $this->Cell(0, 4, 'REGIONAL DISTRITO CAPITAL', 0, 1, 'L');
        
        // Título central
        $this->SetXY(70, 18);
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_LARGE);
        $this->Cell(140, 6, 'INFORME DE RESULTADOS', 0, 1, 'C');
        
        // Logos lado derecho
        $logo_x = 210;
        if ($this->es_acreditado && file_exists('../img/onac.png')) {
            $this->Image('../img/onac.png', $logo_x, 15, 15, 15);
            $logo_x += 20;
        }
        
        if (file_exists('../img/sena.png')) {
            $this->Image('../img/sena.png', $logo_x, 15, 15, 15);
        }
        
        // Recuadro ID Informe
        $primer_dato = $this->datos_cliente[0] ?? [];
        $id_informe = $primer_dato['id_informe'] ?? '';
        
        if (!empty($id_informe)) {
            $this->SetXY(PDFConfigOptimized::MARGIN_LEFT, 35);
            $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
            $this->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
            $this->Cell(40, 5, 'ID Informe', 1, 0, 'C', true);
            $this->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
            $this->Cell(60, 5, $id_informe, 1, 1, 'C', true);
        }
        
        $this->Ln(3);
    }
    
    public function Footer() {
        $this->SetY(-20);
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
        
        // Primera línea
        $this->Cell(0, 3, 'Código: F-055', 0, 1, 'L');
        
        // Segunda línea
        $this->Cell(90, 3, 'Versión: 011', 0, 0, 'L');
        $this->Cell(0, 3, 'Página '.$this->getAliasNumPage().' de '.$this->getAliasNbPages(), 0, 1, 'R');
        
        // Tercera línea
        $this->Cell(0, 3, 'Documento controlado, prohibida su reproducción parcial o total sin autorización', 0, 0, 'C');
        $this->Cell(0, 3, 'Inicio de Vigencia: 2025-02-17', 0, 1, 'R');
    }
}

// ============================================================================
// FUNCIONES DE CONSULTA OPTIMIZADAS CON CACHE
// ============================================================================

/**
 * Verificar si es acreditado con cache
 */
function esAcreditado($conn, $cotizacion) {
    $cache_key = "acreditado_$cotizacion";
    $cached = SimpleCache::get($cache_key);
    
    if ($cached !== null) {
        return $cached;
    }
    
    $sql = "SELECT ec.acreditado 
            FROM ensayo_cotizacion ec 
            INNER JOIN f055 f ON (ec.cotizacion = f.cotizacion)
            WHERE f.cotizacion = ? AND ec.acreditado = 'Si'
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cotizacion);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $es_acreditado = $result->num_rows > 0;
    SimpleCache::set($cache_key, $es_acreditado);
    
    return $es_acreditado;
}

/**
 * Obtener datos por cotización con cache
 */
function obtenerDatosPorCotizacion($conn, $cotizacion) {
    $cache_key = "datos_$cotizacion";
    $cached = SimpleCache::get($cache_key);
    
    if ($cached !== null) {
        logError("Datos obtenidos del cache para cotización: $cotizacion", 'INFO');
        return $cached;
    }
    
    $sql = "SELECT * FROM f055 WHERE cotizacion = ? ORDER BY id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cotizacion);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $datos = [];
    while ($row = $result->fetch_assoc()) {
        $datos[] = validarDatos($row);
    }
    
    if (!empty($datos)) {
        SimpleCache::set($cache_key, $datos);
        logError("Datos almacenados en cache para cotización: $cotizacion", 'INFO');
    }
    
    return $datos;
}

/**
 * Detectar ensayos activos mejorado
 */
function detectarEnsayosActivos($datos) {
    $ensayos = [];
    
    foreach ($datos as $row) {
        // ETT (Tracción/Tensión)
        if (!empty($row['ETTanalista']) || !empty($row['DIEidlab']) || !empty($row['RDEidlab'])) {
            $ensayos['ETT'] = true;
        }
        
        // EDD (Dureza)
        if (!empty($row['EDDanalis']) || !empty($row['REDEidlab'])) {
            $ensayos['EDD'] = true;
        }
        
        // EAQ (Análisis Químico)
        if (!empty($row['EAQanalista']) || !empty($row['EAQpramtro_mddo'])) {
            $ensayos['EAQ'] = true;
        }
        
        // STEM (Metalográfico)
        if (!empty($row['STEManalista']) || !empty($row['REEMidlab'])) {
            $ensayos['STEM'] = true;
        }
        
        // STED (Densidad)
        if (!empty($row['STEDanalista']) || !empty($row['REDidlab'])) {
            $ensayos['STED'] = true;
        }
    }
    
    logError("Ensayos detectados: " . implode(', ', array_keys($ensayos)), 'INFO');
    return $ensayos;
}

/**
 * Obtener imágenes por cotización (manteniendo la ruta original)
 */
function obtenerImagenesPorCotizacion($conn, $cotizacion, $tipo_ensayo) {
    $cache_key = "imagenes_{$cotizacion}_{$tipo_ensayo}";
    $cached = SimpleCache::get($cache_key);
    
    if ($cached !== null) {
        return $cached;
    }
    
    // Consulta directa por cotización y tipo
    $sql = "SELECT * FROM imagenes 
            WHERE cotizacion = ? 
            AND tipo_ensayo = ? 
            AND activo = 1 
            ORDER BY orden ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $cotizacion, $tipo_ensayo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $imagenes = [];
    while ($row = $result->fetch_assoc()) {
        // Verificar que la imagen existe físicamente
        if (file_exists($row['ruta_imagen']) && is_readable($row['ruta_imagen'])) {
            $imagenes[] = $row;
            logError("✅ Imagen válida encontrada: {$row['ruta_imagen']}", 'INFO');
        } else {
            logError("❌ Imagen en BD pero archivo no existe: {$row['ruta_imagen']}", 'WARNING');
        }
    }
    
    SimpleCache::set($cache_key, $imagenes);
    logError("Encontradas " . count($imagenes) . " imágenes válidas para $tipo_ensayo en cotización $cotizacion", 'INFO');
    
    return $imagenes;
}

// ============================================================================
// FUNCIONES DE GENERACIÓN DE CONTENIDO COMPLETAS
// ============================================================================

/**
 * Generar datos del cliente optimizado
 */
function generarDatosClienteOptimizado($pdf, $datos) {
    if (empty($datos)) return;
    
    $cliente = $datos[0];
    
    $campos_cliente = [
        ['No. Cotización', $cliente['cotizacion'] ?? ''],
        ['Nombre de la empresa / cliente', $cliente['nombre_empresa'] ?? ''],
        ['NIT', $cliente['nit'] ?? ''],
        ['Nombre del contacto', $cliente['nombre_cliente'] ?? ''],
        ['Dirección', $cliente['direccion'] ?? ''],
        ['Teléfono', $cliente['telefono'] ?? ''],
        ['Ciudad', $cliente['ciudad'] ?? ''],
        ['E-mail', $cliente['email'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, 'DATOS DEL CLIENTE', $campos_cliente);
}

/**
 * Generar ensayo ETT completo optimizado
 */
function generarEnsayoETTConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // Datos básicos del ensayo (sin cambios)
    $datos_basicos = [
        ['Fecha de recepción ítem ensayo:', $primer_registro['ETTfecha_recepcion'] ?? ''],
        ['Fecha ejecución del ensayo:', $primer_registro['ETTfecha_ejecucion_ensayo'] ?? ''],
        ['Fecha emisión del informe:', $primer_registro['ETTfecha_emision'] ?? ''],
        ['Ciudad de emisión el informe:', $primer_registro['ETTciudad'] ?? ''],
        ['Analista:', $primer_registro['ETTanalista'] ?? ''],
        ['Equipo utilizado:', $primer_registro['ETTequipo_utilizado'] ?? ''],
        ['Método de preparación del ítem de ensayo:', $primer_registro['ETTmetdoprepacionensa'] ?? ''],
        ['Lugar de ejecución del ensayo:', $primer_registro['ETTlugrejecu'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, 'ENSAYO: TRACCIÓN / TENSIÓN', $datos_basicos);
    
    // === SECCIÓN DE DATOS ÍTEM(S) DE ENSAYO (SIN IMÁGENES) ===
    $datos_items = [];
    foreach ($datos as $row) {
        if (!empty($row['DIEidlab']) || !empty($row['DIEidclient']) || !empty($row['DIEdesitensayo']) || 
            !empty($row['DIEpramtromdio']) || !empty($row['DIEunidades']) || !empty($row['DIErotnidos'])) {
            $datos_items[] = $row;
        }
    }
    
    if (!empty($datos_items)) {
        // MANTENER anchos originales
        $anchos_die = PDFConfigOptimized::TABLE_COL_WIDTHS['ett_items'];
        
        // Encabezado de tabla
        $encabezados_die = [
            'ID Lab',
            'ID Cliente(*)',
            'Descripción del ítem de ensayo(*)',
            'Parámetro medido',
            'Unidades',
            'Resultados obtenidos'
        ];
        
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->Cell(array_sum($anchos_die), 6, 'DATOS ÍTEM(S) DE ENSAYO', 1, 1, 'C', true);
        crearFilaTablaOptimizada($pdf, $encabezados_die, $anchos_die, true);
        
        // SOLO filas de datos (SIN imágenes ni observaciones)
        foreach ($datos_items as $index => $item) {
            $fila_datos = [
                $item['DIEidlab'] ?? '',
                $item['DIEidclient'] ?? '',
                $item['DIEdesitensayo'] ?? '',
                $item['DIEpramtromdio'] ?? '',
                $item['DIEunidades'] ?? '',
                $item['DIErotnidos'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_die, false, $index % 2 == 1);
        }
        
        $pdf->Ln(2);
    }
    
    // === SECCIÓN DE RESULTADO DEL ENSAYO (CON IMÁGENES) ===
    $datos_resultados = [];
    foreach ($datos as $row) {
        if (!empty($row['RDEidlab']) || !empty($row['RDEidclient']) || !empty($row['RDEdscrpitmensyo']) || 
            !empty($row['RDEprmtromdido']) || !empty($row['RDEunidades']) || !empty($row['RDErsultdsobtnds']) ||
            !empty($row['RDEincrtdmbrexpnddauexp']) || !empty($row['RDEmtdoensyo']) || !empty($row['RDEacredit'])) {
            $datos_resultados[] = $row;
        }
    }
    
    if (!empty($datos_resultados)) {
        // MANTENER anchos originales
        $anchos_rde = PDFConfigOptimized::TABLE_COL_WIDTHS['ett_results'];
        $ancho_total = array_sum($anchos_rde);
        
        // Encabezado de tabla
        $encabezados_rde = [
            'ID Lab',
            'ID Cliente(*)',
            'Descripción del ítem de ensayo(*)',
            'Parámetro medido',
            'Unidades',
            'Resultados obtenidos',
            'Incertidumbre expandida Uexp 95% (k = 2)',
            'Método de ensayo',
            'Acreditado'
        ];
        
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->Cell($ancho_total, 6, 'RESULTADO DEL ENSAYO', 1, 1, 'C', true);
        crearFilaTablaOptimizada($pdf, $encabezados_rde, $anchos_rde, true);
        
        // Procesar cada fila de resultados + imagen + observaciones
        foreach ($datos_resultados as $index => $resultado) {
            // 1. Fila de datos
            $fila_datos = [
                $resultado['RDEidlab'] ?? '',
                $resultado['RDEidclient'] ?? '',
                $resultado['RDEdscrpitmensyo'] ?? '',
                $resultado['RDEprmtromdido'] ?? '',
                $resultado['RDEunidades'] ?? '',
                $resultado['RDErsultdsobtnds'] ?? '',
                $resultado['RDEincrtdmbrexpnddauexp'] ?? '',
                $resultado['RDEmtdoensyo'] ?? '',
                $resultado['RDEacredit'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_rde, false, $index % 2 == 1);
            
            // 2. Fila de imagen + observaciones (SOLO si hay contenido)
            $id_lab_resultado = $resultado['RDEidlab'] ?? '';
            if (!empty($id_lab_resultado)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'ETT', $id_lab_resultado, $datos, $ancho_total);
            }
        }
    }
    
    // Observaciones generales del ensayo (sin cambios)
    agregarObservaciones($pdf, $primer_registro, 'ETT');
}


/**
 * Generar ensayo EDD completo optimizado
 */
function generarEnsayoEDDConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // Datos básicos del ensayo
    $datos_basicos = [
        ['Fecha de recepción ítem ensayo:', $primer_registro['EDDfecha_recepcion'] ?? ''],
        ['Fecha ejecución del ensayo:', $primer_registro['EDDfecha_ejecucion'] ?? ''],
        ['Fecha emisión del informe:', $primer_registro['EDDfecha_emision'] ?? ''],
        ['Ciudad de emisión el informe:', $primer_registro['EDDciudad'] ?? ''],
        ['Analista:', $primer_registro['EDDanalis'] ?? ''],
        ['Equipo utilizado:', $primer_registro['EDDequipo_utilizado'] ?? ''],
        ['Método de preparación del ítem de ensayo:', $primer_registro['EDDmtdopreprcionesyo'] ?? ''],
        ['Lugar de ejecución del ensayo:', $primer_registro['EDDlgarejecu'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, 'ENSAYO DE DUREZA HRC / HRB', $datos_basicos);
    
    // Datos de resultados con imágenes
    $datos_resultados = [];
    foreach ($datos as $row) {
        if (!empty($row['REDEidlab']) || !empty($row['REDEidclient']) || !empty($row['REDEdscrpitmensyo']) || 
            !empty($row['REDEprmtromdido']) || !empty($row['REDEunidad']) || !empty($row['REDErsultdsobtnds']) ||
            !empty($row['REDEinctdmbrexpnddauexp']) || !empty($row['REDEmtdoesyo']) || !empty($row['REDEacredit'])) {
            $datos_resultados[] = $row;
        }
    }
    
    if (!empty($datos_resultados)) {
        $anchos_rede = PDFConfigOptimized::TABLE_COL_WIDTHS['edd_results'];
        $ancho_total = array_sum($anchos_rede);
        
        // Encabezado
        $encabezados = [
            'ID Lab',
            'ID Cliente(*)',
            'Descripción del ítem de ensayo(*)',
            'Parámetro medido',
            'Unidades',
            'Resultados obtenidos',
            'Incertidumbre expandida Uexp (k = 2)',
            'Método de ensayo',
            'Acreditado'
        ];
        
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->Cell($ancho_total, 6, 'RESULTADO DEL ENSAYO', 1, 1, 'C', true);
        crearFilaTablaOptimizada($pdf, $encabezados, $anchos_rede, true);
        
        // Procesar cada fila
        foreach ($datos_resultados as $index => $resultado) {
            // 1. Fila de datos
            $fila_datos = [
                $resultado['REDEidlab'] ?? '',
                $resultado['REDEidclient'] ?? '',
                $resultado['REDEdscrpitmensyo'] ?? '',
                $resultado['REDEprmtromdido'] ?? '',
                $resultado['REDEunidad'] ?? '',
                $resultado['REDErsultdsobtnds'] ?? '',
                $resultado['REDEinctdmbrexpnddauexp'] ?? '',
                $resultado['REDEmtdoesyo'] ?? '',
                $resultado['REDEacredit'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_rede, false, $index % 2 == 1);
            
            // 2. Imagen + observaciones
            $id_lab = $resultado['REDEidlab'] ?? '';
            
            if (!empty($id_lab)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'EDD', $id_lab, $datos, $ancho_total);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'EDD');
}
/**
 * Generar ensayo EAQ completo optimizado
 */
function generarEnsayoEAQConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // Datos básicos (sin cambios)
    $datos_basicos = [
        ['Fecha de recepción ítem ensayo:', $primer_registro['EAQfecha_recepcion'] ?? ''],
        ['Fecha ejecución del ensayo:', $primer_registro['EAQfecha_ejecucion_ensayo'] ?? ''],
        ['Fecha emisión del informe:', $primer_registro['EAQfecha_emision'] ?? ''],
        ['Analista:', $primer_registro['EAQanalista'] ?? ''],
        ['Equipo utilizado:', $primer_registro['EAQequipo_utilizado'] ?? ''],
        ['Método de preparación del ítem de ensayo:', $primer_registro['EAQmtdoprparcion'] ?? ''],
        ['Lugar de ejecución del ensayo:', $primer_registro['EAQlugrejecu'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, 'RESULTADOS DE ENSAYO: ANÁLISIS QUÍMICO', $datos_basicos);
    
    // Información del ítem
    $campos_item = [
        ['ID Lab', $primer_registro['EAQidlab'] ?? ''],
        ['ID Cliente(*)', $primer_registro['EAQidclient'] ?? ''],
        ['Descripción del ítem de ensayo(*)', $primer_registro['EAQdscrpconidensyo'] ?? ''],
        ['MATERIAL:', 'Acero Baja Aleación']
    ];
    
    crearSeccionDatosOptimizada($pdf, '', $campos_item, [50, 200]);
    
    // Recopilar parámetros EAQ de todas las filas
    $parametros_eaq = [];
    foreach ($datos as $row) {
        if (!empty($row['EAQpramtro_mddo']) || !empty($row['EAQrsltds_obtnds'])) {
            $parametros_eaq[] = [
                'row_data' => $row, // Mantener toda la fila para obtener ID Lab
                'parametro' => trim($row['EAQpramtro_mddo'] ?? ''),
                'resultado' => $row['EAQrsltds_obtnds'] ?? '',
                'unidades' => $row['EAQunidades'] ?? '',
                'incertidumbre' => $row['EAQincrtdmbrexpnauexspdd'] ?? '',
                'metodo' => $row['EAQmtdo_ensyo'] ?? '',
                'acreditado' => $row['EAQacrdtdo'] ?? ''
            ];
        }
    }
    
    if (!empty($parametros_eaq)) {
        // Generar tabla de parámetros (manteniendo lógica original)
        $parametros_nombres = array_column($parametros_eaq, 'parametro');
        $parametros_nombres = array_filter($parametros_nombres);
        
        if (!empty($parametros_nombres)) {
            // Primera tabla (máximo 8 parámetros)
            $parametros_tabla1 = array_slice($parametros_nombres, 0, 8);
            
            if (!empty($parametros_tabla1)) {
                $anchos_tabla1 = PDFConfigOptimized::TABLE_COL_WIDTHS['eaq_elements'];
                $ancho_total = array_sum($anchos_tabla1);
                
                // Encabezados
                $encabezados1 = array_merge(['Parámetro medido'], $parametros_tabla1);
                crearFilaTablaOptimizada($pdf, $encabezados1, $anchos_tabla1, true);
                
                // Filas de datos
                $tipos_fila = [
                    'Resultados Obtenidos' => 'resultado',
                    'Unidades' => 'unidades', 
                    'Incertidumbre expandida Uexp (k=2)' => 'incertidumbre',
                    'Método de ensayo' => 'metodo',
                    'Acreditado' => 'acreditado'
                ];
                
                foreach ($tipos_fila as $nombre_fila => $campo_interno) {
                    $fila_datos = [$nombre_fila];
                    
                    foreach ($parametros_tabla1 as $parametro_nombre) {
                        $valor = '';
                        foreach ($parametros_eaq as $param_data) {
                            if ($param_data['parametro'] === $parametro_nombre) {
                                $valor = $param_data[$campo_interno] ?? '';
                                break;
                            }
                        }
                        $fila_datos[] = $valor;
                    }
                    
                    $es_fila_resultados = $nombre_fila === 'Resultados Obtenidos';
                    crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_tabla1, false, $es_fila_resultados);
                }
                
                // DESPUÉS DE LA TABLA: agregar imagen + observaciones para EAQ
                // Para EAQ, usar el primer ID Lab válido
                $id_lab_eaq = '';
                $observaciones_eaq = '';
                
                foreach ($parametros_eaq as $param) {
                    $row = $param['row_data'];
                    if (!empty($row['EAQidlab'])) {
                        $id_lab_eaq = $row['EAQidlab'];
                        $observaciones_eaq = $row['EAQobservacionesimg'] ?? '';
                        break;
                    }
                }
                
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'EAQ', $id_lab_eaq, $observaciones_eaq, $ancho_total);
            }
            
            // Segunda tabla si hay más parámetros (similar lógica)
            if (count($parametros_nombres) > 8) {
                $parametros_tabla2 = array_slice($parametros_nombres, 8, 5);
                
                if (!empty($parametros_tabla2)) {
                    $pdf->Ln(3);
                    $anchos_tabla2 = PDFConfigOptimized::TABLE_COL_WIDTHS['eaq_additional'];
                    $ancho_total = array_sum($anchos_tabla2);
                    
                    // Repetir proceso para segunda tabla...
                    $encabezados2 = array_merge(['Parámetro medido'], $parametros_tabla2);
                    crearFilaTablaOptimizada($pdf, $encabezados2, $anchos_tabla2, true);
                    
                    foreach ($tipos_fila as $nombre_fila => $campo_interno) {
                        $fila_datos = [$nombre_fila];
                        
                        foreach ($parametros_tabla2 as $parametro_nombre) {
                            $valor = '';
                            foreach ($parametros_eaq as $param_data) {
                                if ($param_data['parametro'] === $parametro_nombre) {
                                    $valor = $param_data[$campo_interno] ?? '';
                                    break;
                                }
                            }
                            $fila_datos[] = $valor;
                        }
                        
                        $es_fila_resultados = $nombre_fila === 'Resultados Obtenidos';
                        crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_tabla2, false, $es_fila_resultados);
                    }
                    
                    // Imagen + observaciones para segunda tabla también
                    agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'EAQ', $id_lab_eaq, $observaciones_eaq, $ancho_total);
                }
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'EAQ');
}


/**
 * Generar ensayo STEM completo optimizado
 */
function generarEnsayoSTEMConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // Datos básicos
    $datos_basicos = [
        ['Fecha de recepción ítem ensayo:', $primer_registro['STEMfecha_recepcion'] ?? ''],
        ['Fecha ejecución del ensayo:', $primer_registro['STEMfecha_ejecucion_ensayo'] ?? ''],
        ['Fecha emisión del informe:', $primer_registro['STEMfecha_emision'] ?? ''],
        ['Ciudad de emisión el informe:', $primer_registro['STEMciudad'] ?? ''],
        ['Analista:', $primer_registro['STEManalista'] ?? ''],
        ['Equipo utilizado:', $primer_registro['STEMequipo_utilizado'] ?? ''],
        ['Método de preparación del ítem de ensayo:', $primer_registro['STEMmtdopreparacionensa'] ?? ''],
        ['Lugar de ejecución del ensayo:', $primer_registro['STEMlugrejecu'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, 'ENSAYO METALOGRÁFICO - EVALUACIÓN MICROESTRUCTURAL', $datos_basicos);
    
    // Datos de resultados con imágenes
    $datos_resultados = [];
    foreach ($datos as $row) {
        if (!empty($row['REEMidlab']) || !empty($row['REEMidclient']) || !empty($row['REEMdscrpcinensyo']) || 
            !empty($row['REEMprmtromdido']) || !empty($row['REEMunidadades']) || !empty($row['REEMrsultdsobtnds']) ||
            !empty($row['REEMincrtdmbrexpnauexspdd']) || !empty($row['REEMmtdoensyo']) || !empty($row['REEMacredi'])) {
            $datos_resultados[] = $row;
        }
    }
    
    if (!empty($datos_resultados)) {
        $anchos_reem = PDFConfigOptimized::TABLE_COL_WIDTHS['metalographic'];
        $ancho_total = array_sum($anchos_reem);
        
        // Encabezado
        $encabezados = [
            'ID Lab',
            'ID Cliente(*)',
            'Descripción del ítem de ensayo(*)',
            'Parámetro medido',
            'Unidades',
            'Resultados obtenidos',
            'Incertidumbre expandida Uexp (k = 2)',
            'Método de ensayo',
            'Acreditado'
        ];
        
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->Cell($ancho_total, 6, 'RESULTADO DE ENSAYO', 1, 1, 'C', true);
        crearFilaTablaOptimizada($pdf, $encabezados, $anchos_reem, true);
        
        // Procesar cada fila
        foreach ($datos_resultados as $index => $resultado) {
            // 1. Fila de datos
            $fila_datos = [
                $resultado['REEMidlab'] ?? '',
                $resultado['REEMidclient'] ?? '',
                $resultado['REEMdscrpcinensyo'] ?? '',
                $resultado['REEMprmtromdido'] ?? '',
                $resultado['REEMunidadades'] ?? '',
                $resultado['REEMrsultdsobtnds'] ?? '',
                $resultado['REEMincrtdmbrexpnauexspdd'] ?? '',
                $resultado['REEMmtdoensyo'] ?? '',
                $resultado['REEMacredi'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_reem, false, $index % 2 == 1);
            
            // 2. Imagen + observaciones
            $id_labstem = $resultado['REEMidlab'] ?? '';
            
            
            if (!empty($id_labstem)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'STEM', $id_labstem, $datos, $ancho_total);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'STEM');
}


/**
 * Generar ensayo STED completo optimizado
 */
function generarEnsayoSTEDConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // Datos básicos
    $datos_basicos = [
        ['Fecha de recepción ítem ensayo:', $primer_registro['STEDfecha_recepcion'] ?? ''],
        ['Fecha ejecución del ensayo:', $primer_registro['STEDfecha_ejecucion_ensayo'] ?? ''],
        ['Fecha emisión del informe:', $primer_registro['STEDfecha_emision'] ?? ''],
        ['Ciudad de emisión el informe:', $primer_registro['STEDciudad'] ?? ''],
        ['Analista:', $primer_registro['STEDanalista'] ?? ''],
        ['Equipo utilizado:', $primer_registro['STEDequipo_utiizado'] ?? ''],
        ['Método de preparación del ítem de ensayo:', $primer_registro['STEDmetdoprepacionensa'] ?? ''],
        ['Lugar de ejecución del ensayo:', $primer_registro['STEDlugrejecu'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, 'ENSAYO DE DENSIDAD', $datos_basicos);
    
    // Datos de resultados con imágenes
    $datos_resultados = [];
    foreach ($datos as $row) {
        if (!empty($row['REDidlab']) || !empty($row['REDidclient']) || !empty($row['REDdescrip']) || 
            !empty($row['REDpramtromddo']) || !empty($row['REDunidades']) || !empty($row['REDrsltdsobtndos']) ||
            !empty($row['REDincertid']) || !empty($row['REDmtdoensyo']) || !empty($row['REDacredit'])) {
            $datos_resultados[] = $row;
        }
    }
    
    if (!empty($datos_resultados)) {
        $anchos_red = PDFConfigOptimized::TABLE_COL_WIDTHS['density'];
        $ancho_total = array_sum($anchos_red);
        
        // Encabezado
        $encabezados = [
            'ID Lab',
            'ID Cliente(*)',
            'Descripción del ítem de ensayo(*)',
            'Parámetro medido',
            'Unidades',
            'Resultados obtenidos',
            'Incertidumbre expandida',
            'Método de ensayo',
            'Acreditado'
        ];
        
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->Cell($ancho_total, 6, 'RESULTADO DEL ENSAYO', 1, 1, 'C', true);
        crearFilaTablaOptimizada($pdf, $encabezados, $anchos_red, true);
        
        // Procesar cada fila
        foreach ($datos_resultados as $index => $resultado) {
            // 1. Fila de datos
            $fila_datos = [
                $resultado['REDidlab'] ?? '',
                $resultado['REDidclient'] ?? '',
                $resultado['REDdescrip'] ?? '',
                $resultado['REDpramtromddo'] ?? '',
                $resultado['REDunidades'] ?? '',
                $resultado['REDrsltdsobtndos'] ?? '',
                $resultado['REDincertid'] ?? '',
                $resultado['REDmtdoensyo'] ?? '',
                $resultado['REDacredit'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_red, false, $index % 2 == 1);
            
            // 2. Imagen + observaciones
            $id_labSTED = $resultado['REDidlab'] ?? '';

            if (!empty($id_labSTED)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'STED', $id_labSTED, $datos, $ancho_total);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'STED');
}

/**
 * Función auxiliar para agregar observaciones optimizada
 */
function agregarObservaciones($pdf, $registro, $tipo_ensayo) {
    $observaciones_lab = $registro["{$tipo_ensayo}observaciones_laboratorio"] ?? '';
    $observaciones_cliente = $registro["{$tipo_ensayo}observaciones_cliente"] ?? '';
    
    if (!empty($observaciones_lab)) {
        $pdf->Ln(3);
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->SetLineWidth(0.3);
        $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 6, 'OBSERVACIONES LABORATORIO', 1, 1, 'C', true);
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
        $pdf->SetLineWidth(0.2);
        $pdf->MultiCell(PDFConfigOptimized::WORK_WIDTH, 4, $observaciones_lab, 1, 'L', true);
    }
    
    if (!empty($observaciones_cliente)) {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->SetLineWidth(0.3);
        $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 6, 'OBSERVACIONES CLIENTE', 1, 1, 'C', true);
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
        $pdf->SetLineWidth(0.2);
        $pdf->MultiCell(PDFConfigOptimized::WORK_WIDTH, 4, $observaciones_cliente, 1, 'L', true);
    }
}



/**
 * Generar observaciones generales optimizado
 */
function generarObservacionesGeneralesOptimizado($pdf, $datos) {
    $primer_registro = $datos[0];
    
    $pdf->AddPage();
    
    // OBSERVACIONES GENERALES
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
    $pdf->SetLineWidth(0.3);
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 8, 'OBSERVACIONES GENERALES', 1, 1, 'C', true);
    
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
    $pdf->SetLineWidth(0.2);
    
    $observaciones_template = $primer_registro['observaciones_generales'] ?? '';
    
    if (empty($observaciones_template)) {
        $observaciones_template = "1. No se aplica muestreo, el ítem de ensayo es suministrado por el cliente a los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS. Los resultados se aplican al ítem como se recibió de parte del cliente.\n\n" .
        "2. Los datos identificados con asterisco (*) son suministrados por el cliente y el laboratorio no se responsabiliza por su veracidad. Los resultados presentados en este informe de resultados corresponden únicamente a las muestras recibidas y analizadas bajo las condiciones establecidas, no implica juicio o evaluación de conformidad sobre partes o lotes. Cualquier interpretación o uso de estos resultados es responsabilidad exclusiva del cliente.\n\n" .
        "3. Información adicional se puede consultar en los registros de los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS.\n\n" .
        "4. Los ítems de ensayo se mantendrán bajo custodia de los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS, durante el tiempo requerido para la realización de los ensayos, una vez finalizados los mismos, éstos son entregados al cliente junto con el informe de resultados, en caso de no ser retirados los ítems, el cliente tendrá un plazo de 30 días, después del tiempo mencionado el laboratorio procederá a la disposición de los mismos.\n\n" .
        "5. Una vez emitido el informe de resultado original en físico y se envíe por correo electrónico, el cliente cuenta con 12 meses para el retiro del mismo.\n\n" .
        "6. La información que el cliente le ha suministrado a los laboratorios, junto con la generada en los ensayos de sus ítems y este informe, se mantiene en absoluta confidencialidad por parte de los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS.\n\n" .
        "7. Los resultados consignados en este informe son propiedad del cliente, por ningún motivo los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS, los suministra o comunica a terceros a menos que el cliente autorice por escrito.\n\n" .
        "8. Este informe de resultados no se puede reproducir parcialmente o en su totalidad, sin la aprobación escrita de los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS. El laboratorio se exime de responsabilidad cuando el cliente proporcione información que pueda afectar la validez de los resultados.\n\n" .
        "9. Este informe es válido solo con la firma autorizada para emisión de informes, como personal autorizado por el SENA - REGIONAL DISTRITO CAPITAL - DEL CENTRO MATERIALES Y ENSAYOS.\n\n" .
        "10. Es responsabilidad del cliente revisar el contenido de este informe y realizar las respectivas observaciones y/o solicitar aclaraciones a los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS cuando existan, antes de dar continuidad a trámites que implique el uso de este documento.\n\n" .
        "11. El Centro de Materiales y Ensayos de la Regional Distrito Capital del SENA no autoriza a sus clientes, bajo ninguna circunstancia, para que hagan uso de su símbolo, ni del símbolo de acreditación de ONAC y/o referencia a la condición de acreditado en sus publicaciones, publicidad, ni en documentos de tipo comercial o transaccional.\n\n" .
        "12. Cualquier queja o sugerencia de mejora, puede dirigirse al E-mail: laboratoriocme@sena.edu.co\n\n" .
        "13. El laboratorio no proporciona declaraciones de conformidad con referencia a una especificación o norma, ni expresa opiniones e interpretaciones mediante diálogos y/o por escrito, sobre los resultados emitidos en este informe.\n\n" .
        "14. La incertidumbre de medición reportada, es la incertidumbre de medición expandida, obtenida del producto entre la incertidumbre de medida combinada y el factor de cobertura (K=2), con una probabilidad de confianza del 95%.";
    }
    
    $pdf->MultiCell(PDFConfigOptimized::WORK_WIDTH, 4, $observaciones_template, 1, 'L', true);
    
    $pdf->Ln(10);
    
    // AUTORIZACIÓN
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
    $pdf->SetLineWidth(0.3);
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 8, 'AUTORIZA EMISIÓN DEL INFORME', 1, 1, 'C', true);
    
    $pdf->Ln(15);
    
    // Datos de autorización - Centrados
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
    $nombre_autoriza = $primer_registro['nombre_autoriza'] ?? 'MAURO ENRIQUE HERNÁNDEZ CASTILLO';
    $cargo_autoriza = $primer_registro['cargo_autoriza'] ?? 'COORDINADOR TÉCNICO LABORATORIOS';
    
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, $nombre_autoriza, 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, $cargo_autoriza, 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, 'CENTRO DE MATERIALES Y ENSAYOS', 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, 'REGIONAL DISTRITO CAPITAL.', 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, 'SENA', 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, 'Avenida 30 No. 17B-25 Sur.', 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, '596 00 50 Ext. 14924.', 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, 'Bogotá D.C., Colombia', 0, 1, 'C');
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 5, 'NIT 899 999034-1', 0, 1, 'C');
    
    $pdf->Ln(8);
    
    // FINAL DEL INFORME
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
    $pdf->SetLineWidth(0.3);
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 8, 'FINAL DEL INFORME', 1, 1, 'C', true);
}

// ============================================================================
// FUNCIÓN PRINCIPAL OPTIMIZADA CON MANEJO DE ERRORES
// ============================================================================

try {
    $inicio_tiempo = microtime(true);
    logError("Iniciando generación de PDF para cotización: $cotizacion", 'INFO');
    
    // Obtener y validar datos
    $datos = obtenerDatosPorCotizacion($conn, $cotizacion);
    
    if (empty($datos)) {
        throw new Exception("No se encontraron datos para la cotización: $cotizacion");
    }
    
    $acreditado = esAcreditado($conn, $cotizacion);
    $ensayos_activos = detectarEnsayosActivos($datos);
    function debugDatos($datos, $cotizacion) {
    echo "<h3>DEBUG: Datos para cotización $cotizacion</h3>";
    echo "<p>Total de registros: " . count($datos) . "</p>";
    
    // Mostrar campos únicos por tipo de ensayo
    $tipos_ensayo = ['ETT', 'EDD', 'EAQ', 'STEM', 'STED'];
    
    foreach ($tipos_ensayo as $tipo) {
        echo "<h4>Ensayo $tipo:</h4>";
        $contador = 0;
        foreach ($datos as $i => $row) {
            $campo_clave = '';
            switch ($tipo) {
                case 'ETT':
                    $campo_clave = $row['DIEidlab'] ?? $row['RDEidlab'] ?? '';
                    break;
                case 'EDD':
                    $campo_clave = $row['REDEidlab'] ?? '';
                    break;
                case 'EAQ':
                    $campo_clave = $row['EAQidlab'] ?? '';
                    break;
                case 'STEM':
                    $campo_clave = $row['REEMidlab'] ?? '';
                    break;
                case 'STED':
                    $campo_clave = $row['REDidlab'] ?? '';
                    break;
            }
            
            if (!empty($campo_clave)) {
                echo "<p>Fila $i: $campo_clave</p>";
                $contador++;
            }
        }
        echo "<p>Total filas con datos $tipo: $contador</p>";
    }
}
    
    // Debug mode
    if ($debug_mode > 0) {
        echo "<h2>DEBUG MODE - Cotización: $cotizacion</h2>";
        echo "<h4>Total de registros encontrados: " . count($datos) . "</h4>";
        echo "<h4>Es acreditado: " . ($acreditado ? 'SÍ' : 'NO') . "</h4>";
        echo "<h4>Ensayos detectados:</h4><ul>";
        foreach ($ensayos_activos as $tipo => $activo) {
            echo "<li>$tipo: " . ($activo ? 'SÍ' : 'NO') . "</li>";
        }
        echo "</ul>";
        
        if ($debug_mode > 1) {
            echo "<h4>Primeros 3 registros de la BD:</h4>";
            for ($i = 0; $i < min(3, count($datos)); $i++) {
                echo "<h5>Registro " . ($i + 1) . ":</h5>";
                echo "<pre>";
                print_r(array_slice($datos[$i], 0, 10, true));
                echo "</pre>";
            }
            
            echo "<h4>Imágenes por tipo de ensayo:</h4><ul>";
            $tipos_ensayo = ['ETT', 'EDD', 'EAQ', 'STEM', 'STED'];
            foreach ($tipos_ensayo as $tipo) {
                $imagenes = obtenerImagenesPorCotizacion($conn, $cotizacion, $tipo);
                echo "<li>$tipo: " . count($imagenes) . " imágenes";
                if (!empty($imagenes)) {
                    echo "<ul>";
                    foreach ($imagenes as $img) {
                        echo "<li>" . $img['nombre_original'] . " (" . $img['ruta_imagen'] . ")</li>";
                    }
                    echo "</ul>";
                }
                echo "</li>";
            }
            echo "</ul>";
        }
        exit();
    }
    
    // Crear PDF optimizado
    $pdf = new InformePDFOptimizado();
    $pdf->setCotizacion($cotizacion);
    $pdf->setDatosCliente($datos);
    $pdf->setEsAcreditado($acreditado);
    
    // Metadata del PDF
    $pdf->SetCreator('Sistema SENA Optimizado v3.0');
    $pdf->SetAuthor('Centro de Materiales y Ensayos');
    $pdf->SetTitle('Informe de Resultados - ' . $cotizacion);
    $pdf->SetSubject('Informe de Ensayos Técnicos');
    $pdf->SetKeywords('SENA, Ensayos, Materiales, CME');
    
    $pdf->AddPage();
    
    // Generar contenido
    if (!empty($ensayos_activos)) {
        // Datos del cliente
        generarDatosClienteOptimizado($pdf, $datos);
        
        // Ensayos activos
        foreach ($ensayos_activos as $tipo_ensayo => $activo) {
            if ($activo) {
                logError("Generando ensayo $tipo_ensayo", 'INFO');
                
                switch ($tipo_ensayo) {
                    case 'ETT':
                        generarEnsayoETTConImagenes($pdf, $datos, $conn, $cotizacion);
                        break;
                    case 'EDD':
                        $pdf->AddPage();
                        generarEnsayoEDDConImagenes($pdf, $datos, $conn, $cotizacion);
                        break;
                    case 'EAQ':
                        $pdf->AddPage();
                        generarEnsayoEAQConImagenes($pdf, $datos, $conn, $cotizacion);
                        break;
                    case 'STEM':
                        $pdf->AddPage();
                        generarEnsayoSTEMConImagenes($pdf, $datos, $conn, $cotizacion);
                        break;
                    case 'STED':
                        $pdf->AddPage();
                        generarEnsayoSTEDConImagenes($pdf, $datos, $conn, $cotizacion);
                        break;
                }
            }
        }
        
        // Observaciones generales y firma
        generarObservacionesGeneralesOptimizado($pdf, $datos);
        
    } else {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_LARGE);
        $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 20, 'NO SE ENCONTRARON ENSAYOS PARA ESTA COTIZACIÓN', 0, 1, 'C');
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE_HEADER);
        $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 10, 'Cotización: ' . $cotizacion, 0, 1, 'C');
    }
    // Limpiar completamente el buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Iniciar nuevo buffer limpio
ob_start();

// AHORA SÍ GENERAR EL PDF
try {
    $nombreArchivo = 'Informe_' . $cotizacion . '_' . date('Y-m-d_H-i-s') . '.pdf';
    
    // Limpiar una vez más antes de la salida
    ob_clean();
    
    // Generar PDF
    $pdf->Output($nombreArchivo, 'I');
    
} catch (Exception $e) {
    // Si hay error, limpiar buffer y mostrar mensaje
    ob_clean();
    echo "Error generando PDF: " . $e->getMessage();
}

// Cerrar conexión
if (isset($conn)) {
    $conn->close();
}
    // Tiempo de generación
    $tiempo_total = microtime(true) - $inicio_tiempo;
    logError("PDF generado exitosamente en " . round($tiempo_total, 2) . " segundos", 'INFO');
    
    // Salida del PDF
    $nombreArchivo = 'Informe_' . $cotizacion . '_' . date('Y-m-d_H-i-s') . '.pdf';
    $pdf->Output($nombreArchivo, 'I');
    
} catch (Exception $e) {
    $error_message = "Error al generar PDF para cotización $cotizacion: " . $e->getMessage();
    logError($error_message, 'ERROR');
    
    // Mostrar error amigable al usuario
    die("
    <div style='font-family: Arial; padding: 20px; border: 1px solid #ff0000; background: #ffe6e6; margin: 20px;'>
        <h2 style='color: #cc0000;'>Error en la Generación del PDF</h2>
        <p><strong>Cotización:</strong> $cotizacion</p>
        <p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
        <p><em>Este error ha sido registrado para revisión técnica.</em></p>
        <p><a href='javascript:history.back()'>← Volver</a></p>
    </div>
    ");
    
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

// ============================================================================
// FUNCIONES DE MANTENIMIENTO
// ============================================================================

/**
 * Limpiar cache antiguo (ejecutar periódicamente)
 */
function limpiarCacheAntiguo() {
    if (!is_dir('cache/')) return;
    
    $archivos = glob('cache/*.cache');
    $eliminados = 0;
    
    foreach ($archivos as $archivo) {
        if (filemtime($archivo) < time() - PDFConfigOptimized::CACHE_DURATION) {
            unlink($archivo);
            $eliminados++;
        }
    }
    
    logError("Cache limpiado: $eliminados archivos eliminados", 'INFO');
}

/**
 * Optimizar base de datos (ejecutar semanalmente)
 */
function optimizarBaseDatos($conn) {
    try {
        $tablas = ['f055', 'imagenes', 'ensayo_cotizacion'];
        
        foreach ($tablas as $tabla) {
            $conn->query("OPTIMIZE TABLE $tabla");
        }
        
        logError("Base de datos optimizada exitosamente", 'INFO');
        
    } catch (Exception $e) {
        logError("Error optimizando base de datos: " . $e->getMessage(), 'ERROR');
    }
}

// Si se ejecuta con parámetro de mantenimiento
if (isset($_GET['mantenimiento'])) {
    switch ($_GET['mantenimiento']) {
        case 'limpiar_cache':
            limpiarCacheAntiguo();
            echo "Cache limpiado exitosamente";
            break;
        case 'optimizar_db':
            optimizarBaseDatos($conn);
            echo "Base de datos optimizada exitosamente";
            break;
        case 'clear_all_cache':
            SimpleCache::clear();
            echo "Todo el cache ha sido eliminado";
            break;
        default:
            echo "Parámetros válidos: limpiar_cache, optimizar_db, clear_all_cache";
    }
    exit();
}

?>