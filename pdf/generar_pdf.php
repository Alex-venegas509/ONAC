<?php
// ============================================================================
// GENERADOR DE PDF COMPLETO - TODOS LOS ENSAYOS CON FTIR ESPECIAL CORREGIDO
// ============================================================================

// SUPRIMIR TODOS LOS WARNINGS Y DEPRECATED
error_reporting(0);
ini_set('display_errors', 0);

// LIMPIAR OUTPUT BUFFER AL INICIO
while (ob_get_level()) {
    ob_end_clean();
}

// INCLUIR ARCHIVOS
require_once('tcpdf/tcpdf.php');
require_once('config.php');

// INICIAR SESIÓN SIN VERIFICACIÓN TEMPORAL (para testing)
session_start();

// CONEXIÓN A BASE DE DATOS
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Obtener cotización desde GET
$cotizacion = $_GET['cotizacion'] ?? '';
$debug_mode = isset($_GET['debug']) ? (int)$_GET['debug'] : 0;
$download = isset($_GET['download']) && $_GET['download'] == '1';

if (empty($cotizacion)) {
    die("Cotización requerida");
}

// ============================================================================
// CONFIGURACIÓN GLOBAL
// ============================================================================
class PDFConfigOptimized {
    const PAGE_WIDTH = 280;
    const PAGE_HEIGHT = 396;
    const MARGIN_LEFT = 15;
    const MARGIN_RIGHT = 15;
    const MARGIN_TOP = 60;
    const MARGIN_BOTTOM = 25;
    const FONT_FAMILY = 'calibri';
    const FONT_SIZE = 12;
    const FONT_SIZE_SMALL = 8;
    const FONT_SIZE_LARGE = 5;
    const FONT_SIZE_HEADER = 14;
    const WORK_WIDTH = 250;
    const MIN_ROW_HEIGHT = 6;
    const LINE_HEIGHT_FACTOR = 0.42;
    const PADDING_CELL = 2;
    const COLOR_HEADER_BG = [220, 220, 220];
    const COLOR_ALT_ROW_BG = [240, 240, 240];
    const COLOR_WHITE_BG = [255, 255, 255];
    const COLOR_BORDER = [0, 0, 0];
    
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
}

// ============================================================================
// FUNCIONES DE LOGGING MEJORADAS
// ============================================================================
function logError($message, $level = 'ERROR') {
    if (!is_dir('logs')) {
        @mkdir('logs', 0755, true);
    }
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$level] $message" . PHP_EOL;
    @file_put_contents('logs/pdf_generator.log', $log_message, FILE_APPEND | LOCK_EX);
    
    // IMPORTANTE: Solo mostrar en pantalla si es modo debug Y no se están enviando headers
    if (!headers_sent() && isset($_GET['debug']) && $_GET['debug'] > 0 && !isset($_GET['download'])) {
        $color = '';
        switch($level) {
            case 'ERROR': $color = 'red'; break;
            case 'WARNING': $color = 'orange'; break;
            case 'INFO': $color = 'blue'; break;
            default: $color = 'black';
        }
        echo "<p style='color: $color; font-family: monospace; margin: 2px 0;'>[$level] $message</p>";
    }
}

// ============================================================================
// FUNCIONES DE BÚSQUEDA DE IMÁGENES CORREGIDAS
// ============================================================================

// ============================================================================
// FUNCIÓN TEMPORAL DE DEBUG PARA INSPECCIONAR DATOS
// ============================================================================
function debugearDatosObservaciones($datos, $cotizacion) {
    logError("🔍 ===== DEBUG COMPLETO OBSERVACIONES PARA COTIZACIÓN: $cotizacion =====", 'INFO');
    
    $tipos_ensayo = ['ETT', 'BLOQ', 'EDD', 'EAQ', 'STEM', 'STED'];
    $campos_por_tipo = [
        'ETT' => ['id' => 'RDEidlab', 'obs' => 'RDEobservacionesimg'],
        'BLOQ' => ['id' => 'bloque_RDEidlab', 'obs' => 'bloque_RDEobservacionesimg'],
        'EDD' => ['id' => 'REDEidlab', 'obs' => 'REDEobservacionesimg'],
        'EAQ' => ['id' => 'EAQidlab', 'obs' => 'EAQobservacionesimg'],
        'STEM' => ['id' => 'REEMidlab', 'obs' => 'REEMobservacionesimg'],
        'STED' => ['id' => 'REDidlab', 'obs' => 'REDobservacionesimg']
    ];
    
    foreach ($tipos_ensayo as $tipo) {
        $campo_id = $campos_por_tipo[$tipo]['id'];
        $campo_obs = $campos_por_tipo[$tipo]['obs'];
        
        logError("📋 ===== ENSAYO $tipo =====", 'INFO');
        
        $ids_encontrados = [];
        $observaciones_encontradas = [];
        
        foreach ($datos as $index => $row) {
            $id_valor = trim($row[$campo_id] ?? '');
            $obs_valor = trim($row[$campo_obs] ?? '');
            
            if (!empty($id_valor)) {
                $ids_encontrados[] = $id_valor;
            }
            
            if (!empty($obs_valor)) {
                $observaciones_encontradas[] = "ID: '$id_valor' -> Obs: '$obs_valor'";
            }
            
            if (!empty($id_valor) || !empty($obs_valor)) {
                logError("   Fila $index: $campo_id='$id_valor', $campo_obs='$obs_valor'", 'INFO');
            }
        }
        
        logError("📊 $tipo - IDs únicos: [" . implode(', ', array_unique($ids_encontrados)) . "]", 'INFO');
        logError("📝 $tipo - Total observaciones: " . count($observaciones_encontradas), 'INFO');
        foreach ($observaciones_encontradas as $obs_info) {
            logError("   $obs_info", 'INFO');
        }
        logError("", 'INFO'); // Línea en blanco
    }
    
    logError("🔍 ===== FIN DEBUG OBSERVACIONES =====", 'INFO');
}

function buscarImagenParaIdLab($conn, $cotizacion, $tipo_ensayo, $id_lab, $indice = 0) {
    if (empty($id_lab) || empty($cotizacion) || empty($tipo_ensayo)) {
        return null;
    }
    
    $sql = "SELECT * FROM imagenes 
            WHERE cotizacion = ? 
            AND tipo_ensayo = ? 
            AND id_informe = ?
            AND activo = 1 
            ORDER BY orden ASC 
            LIMIT 1 OFFSET ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $cotizacion, $tipo_ensayo, $id_lab, $indice);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (file_exists($row['ruta_imagen']) && is_readable($row['ruta_imagen'])) {
            logError("✅ Imagen encontrada para ID Lab $id_lab: {$row['ruta_imagen']}", 'INFO');
            return $row;
        }
    }
    
    // Fallback: buscar cualquier imagen del tipo
    $sql = "SELECT * FROM imagenes 
            WHERE cotizacion = ? 
            AND tipo_ensayo = ? 
            AND activo = 1 
            ORDER BY orden ASC 
            LIMIT 1 OFFSET ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $cotizacion, $tipo_ensayo, $indice);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (file_exists($row['ruta_imagen']) && is_readable($row['ruta_imagen'])) {
            logError("✅ Imagen fallback encontrada para tipo $tipo_ensayo: {$row['ruta_imagen']}", 'INFO');
            return $row;
        }
    }
    
    return null;
}

// ============================================================================
// FUNCIÓN CORREGIDA PARA OBTENER MÚLTIPLES OBSERVACIONES (MEJORADA CON DEBUG)
// ============================================================================
// ============================================================================
// FUNCIÓN CORREGIDA PARA OBTENER OBSERVACIONES MÚLTIPLES
// ============================================================================

function obtenerObservacionesPorIdLab($datos, $tipo_ensayo, $id_lab, $indice = 0) {
    if (empty($id_lab) || empty($datos)) {
        logError("❌ obtenerObservacionesPorIdLabCorregida: ID Lab vacío o datos vacíos", 'WARNING');
        return '';
    }
    
    $observaciones_encontradas = [];
    
    logError("🔍 Buscando observaciones para $tipo_ensayo - ID Lab '$id_lab', índice solicitado: $indice", 'INFO');
    
    foreach ($datos as $row_index => $row) {
        $id_campo = '';
        $obs_campo = '';
        
        switch ($tipo_ensayo) {
            case 'ETT':
                $id_campo = trim($row['RDEidlab'] ?? '');
                $obs_campo = trim($row['RDEobservacionesimg'] ?? '');
                break;
            case 'BLOQ':
                $id_campo = trim($row['bloque_RDEidlab'] ?? '');
                $obs_campo = trim($row['bloque_RDEobservacionesimg'] ?? '');
                break;
            case 'EDD':
                $id_campo = trim($row['REDEidlab'] ?? '');
                $obs_campo = trim($row['REDEobservacionesimg'] ?? '');
                break;
            case 'EAQ':
                $id_campo = trim($row['EAQidlab'] ?? '');
                $obs_campo = trim($row['EAQobservacionesimg'] ?? '');
                break;
            case 'STEM':
                $id_campo = trim($row['REEMidlab'] ?? '');
                $obs_campo = trim($row['REEMobservacionesimg'] ?? '');
                break;
            case 'STED':
                $id_campo = trim($row['REDidlab'] ?? '');
                $obs_campo = trim($row['REDobservacionesimg'] ?? '');
                break;
        }
        
        // Si el ID coincide Y hay observación, agregarla
        if ($id_campo === $id_lab && !empty($obs_campo)) {
            $observaciones_encontradas[] = $obs_campo;
            logError("✅ Encontrada observación #" . count($observaciones_encontradas) . " para '$id_lab': '$obs_campo'", 'INFO');
        }
    }
    
    logError("📊 Total observaciones encontradas para '$id_lab': " . count($observaciones_encontradas), 'INFO');
    
    // Verificar si el índice solicitado existe
    if (isset($observaciones_encontradas[$indice])) {
        logError("✅ Retornando observación índice $indice: '{$observaciones_encontradas[$indice]}'", 'INFO');
        return $observaciones_encontradas[$indice];
    } else {
        logError("❌ No existe observación en índice $indice para '$id_lab' (disponibles: 0-" . (count($observaciones_encontradas)-1) . ")", 'WARNING');
        
        // Si el índice solicitado no existe, pero hay observaciones disponibles, devolver la primera
        if (!empty($observaciones_encontradas)) {
            logError("🔄 Usando primera observación disponible como fallback", 'INFO');
            return $observaciones_encontradas[0];
        }
        
        return '';
    }
}

// ============================================================================
// FUNCIÓN ALTERNATIVA PARA OBTENER TODAS LAS OBSERVACIONES DE UN ID LAB
// ============================================================================
function obtenerTodasObservacionesPorIdLab($datos, $tipo_ensayo, $id_lab) {
    if (empty($id_lab) || empty($datos)) {
        return [];
    }
    
    $todas_observaciones = [];
    
    foreach ($datos as $row) {
        $id_campo = '';
        $obs_campo = '';
        
        switch ($tipo_ensayo) {
            case 'ETT':
                $id_campo = trim($row['RDEidlab'] ?? '');
                $obs_campo = trim($row['RDEobservacionesimg'] ?? '');
                break;
            case 'BLOQ':
                $id_campo = trim($row['bloque_RDEidlab'] ?? '');
                $obs_campo = trim($row['bloque_RDEobservacionesimg'] ?? '');
                break;
            case 'EDD':
                $id_campo = trim($row['REDEidlab'] ?? '');
                $obs_campo = trim($row['REDEobservacionesimg'] ?? '');
                break;
            case 'EAQ':
                $id_campo = trim($row['EAQidlab'] ?? '');
                $obs_campo = trim($row['EAQobservacionesimg'] ?? '');
                break;
            case 'STEM':
                $id_campo = trim($row['REEMidlab'] ?? '');
                $obs_campo = trim($row['REEMobservacionesimg'] ?? '');
                break;
            case 'STED':
                $id_campo = trim($row['REDidlab'] ?? '');
                $obs_campo = trim($row['REDobservacionesimg'] ?? '');
                break;
        }
        
        if ($id_campo === $id_lab && !empty($obs_campo)) {
            $todas_observaciones[] = $obs_campo;
        }
    }
    
    return $todas_observaciones;
}

// ============================================================================
// FUNCIÓN PARA AGREGAR IMAGEN + OBSERVACIONES NORMAL (CORREGIDA CON MEJOR DEBUG)
// ============================================================================
function agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, $tipo_ensayo, $id_lab, $datos_completos, $ancho_total, $indice_fila = 0) {
    if (empty($id_lab)) {
        logError("❌ agregarFilaImagenObservaciones: ID Lab vacío para $tipo_ensayo", 'WARNING');
        return;
    }
    
    logError("🔍 Procesando imagen+observaciones para $tipo_ensayo - ID Lab: '$id_lab', Índice: $indice_fila", 'INFO');
    
    // Buscar imagen
    $imagen = buscarImagenParaIdLab($conn, $cotizacion, $tipo_ensayo, $id_lab, $indice_fila);
    
    // Obtener observaciones CON DEBUG
    $observaciones = obtenerObservacionesPorIdLab($datos_completos, $tipo_ensayo, $id_lab, $indice_fila);
    
    // NUEVA: También intentar obtener TODAS las observaciones para debugging
    $todas_obs = obtenerTodasObservacionesPorIdLab($datos_completos, $tipo_ensayo, $id_lab);
    logError("📋 Todas las observaciones encontradas para ID '$id_lab': [" . implode(', ', $todas_obs) . "]", 'INFO');
    
    // Determinar si continuar
    $hay_imagen = ($imagen !== null);
    $hay_observaciones = !empty($observaciones);
    
    logError("📊 Resultado búsqueda - Imagen: " . ($hay_imagen ? 'SÍ' : 'NO') . ", Observaciones: " . ($hay_observaciones ? 'SÍ' : 'NO'), 'INFO');
    
    // Solo continuar si hay imagen O observaciones
    if (!$hay_imagen && !$hay_observaciones) {
        logError("⚠️ Sin imagen ni observaciones para ID Lab '$id_lab', saltando...", 'WARNING');
        return;
    }
    
    $ancho_imagen = $ancho_total * 0.5;
    $ancho_observaciones = $ancho_total * 0.5;
    $altura_fila = 60;
    
    // Verificar espacio
    if ($pdf->GetY() + $altura_fila > $pdf->getPageHeight() - PDFConfigOptimized::MARGIN_BOTTOM) {
        $pdf->AddPage();
    }
    
    $x_inicial = $pdf->GetX();
    $y_inicial = $pdf->GetY();
    
    // CELDA DE IMAGEN
    $pdf->SetXY($x_inicial, $y_inicial);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
    $pdf->Rect($x_inicial, $y_inicial, $ancho_imagen, $altura_fila, 'D');
    
    if ($imagen) {
        try {
            $ruta_imagen = $imagen['ruta_imagen'];
            $info = @getimagesize($ruta_imagen);
            
            if ($info !== false) {
                $img_width = $info[0];
                $img_height = $info[1];
                
                $area_w = $ancho_imagen - 4;
                $area_h = $altura_fila - 4;
                
                $escala_w = $area_w / $img_width;
                $escala_h = $area_h / $img_height;
                $escala = min($escala_w, $escala_h);
                
                $nueva_w = $img_width * $escala;
                $nueva_h = $img_height * $escala;
                
                $pos_x = $x_inicial + ($ancho_imagen - $nueva_w) / 2;
                $pos_y = $y_inicial + ($altura_fila - $nueva_h) / 2;
                
                $pdf->Image($ruta_imagen, $pos_x, $pos_y, $nueva_w, $nueva_h);
                logError("✅ Imagen insertada: {$imagen['nombre_original']}", 'INFO');
            }
        } catch (Exception $e) {
            logError("❌ Error insertando imagen: " . $e->getMessage(), 'ERROR');
            
            $pdf->SetXY($x_inicial + 2, $y_inicial + 25);
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
            $pdf->SetTextColor(200, 0, 0);
            $pdf->Cell($ancho_imagen - 4, 10, 'Error al cargar imagen', 0, 0, 'C');
            $pdf->SetTextColor(0, 0, 0);
        }
    } else {
        $pdf->SetXY($x_inicial + 2, $y_inicial + 25);
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
        $pdf->SetTextColor(150, 150, 150);
        $pdf->Cell($ancho_imagen - 4, 10, 'Sin imagen disponible', 0, 0, 'C');
        $pdf->SetTextColor(0, 0, 0);
    }
    
    // CELDA DE OBSERVACIONES (MEJORADA)
    $pdf->SetXY($x_inicial + $ancho_imagen, $y_inicial);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_ALT_ROW_BG);
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    
    $texto_observaciones = trim($observaciones);
    if (empty($texto_observaciones)) {
        // NUEVA: Si no hay observaciones específicas, mostrar un mensaje diferente basado en si hay observaciones en general
        if (count($todas_obs) > 0) {
            $texto_observaciones = "Observación no disponible para este índice (hay " . count($todas_obs) . " observaciones totales)";
        } else {
            $texto_observaciones = 'Sin observaciones disponibles';
        }
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
        $pdf->SetTextColor(150, 150, 150);
    } else {
        logError("📝 Mostrando observación: '$texto_observaciones'", 'INFO');
    }
    
    $pdf->MultiCell($ancho_observaciones, $altura_fila, $texto_observaciones, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    
    // Posicionarse para siguiente elemento
    $pdf->SetXY($x_inicial, $y_inicial + $altura_fila);
    $pdf->Ln(2);
}

// ============================================================================
// FUNCIONES AUXILIARES
// ============================================================================
function validarDatos($datos) {
    $resultado = [];
    foreach ($datos as $key => $valor) {
        $valor_limpio = trim($valor ?? '');
        $valores_vacios = ['', '0000-00-00', '00:00:00', 'NULL', 'null', '0.00', '0'];
        
        // ESPECIAL: No eliminar observaciones que puedan contener "0" como texto válido
        $es_campo_observaciones = (stripos($key, 'observaciones') !== false);
        
        if ($es_campo_observaciones) {
            // Para campos de observaciones, solo eliminar si está completamente vacío
            if (!empty($valor_limpio) && $valor_limpio !== 'NULL' && $valor_limpio !== 'null') {
                $resultado[$key] = $valor_limpio;
            }
        } else {
            // Para otros campos, usar la lógica original
            if (!in_array($valor_limpio, $valores_vacios)) {
                $resultado[$key] = $valor_limpio;
            }
        }
    }
    return $resultado;
}

function calcularAlturaTextoMejorada($pdf, $texto, $ancho) {
    if (empty($texto)) return PDFConfigOptimized::MIN_ROW_HEIGHT;
    
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    $lines = $pdf->getNumLines($texto, $ancho - PDFConfigOptimized::PADDING_CELL);
    $altura_calculada = $lines * PDFConfigOptimized::FONT_SIZE * PDFConfigOptimized::LINE_HEIGHT_FACTOR + PDFConfigOptimized::PADDING_CELL;
    
    return max($altura_calculada, PDFConfigOptimized::MIN_ROW_HEIGHT);
}

function crearFilaTablaOptimizada($pdf, $datos, $anchos, $es_encabezado = false, $fondo_gris = false) {
    if (empty($datos)) return;
    
    $altura_maxima = PDFConfigOptimized::MIN_ROW_HEIGHT;
    
    for ($i = 0; $i < count($datos) && $i < count($anchos); $i++) {
        if (isset($datos[$i]) && $anchos[$i] > 0) {
            $altura_calc = calcularAlturaTextoMejorada($pdf, $datos[$i], $anchos[$i]);
            $altura_maxima = max($altura_maxima, $altura_calc);
        }
    }
    
    if ($pdf->GetY() + $altura_maxima > $pdf->getPageHeight() - PDFConfigOptimized::MARGIN_BOTTOM) {
        $pdf->AddPage();
    }
    
    $x_inicial = $pdf->GetX();
    $y_inicial = $pdf->GetY();
    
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
    
    for ($i = 0; $i < count($datos) && $i < count($anchos); $i++) {
        if (isset($datos[$i]) && $anchos[$i] > 0) {
            $x_posicion = $x_inicial + array_sum(array_slice($anchos, 0, $i));
            $pdf->SetXY($x_posicion, $y_inicial);
            
            $texto = $datos[$i];
            $alineacion = (strlen($texto) > 50) ? 'L' : 'C';
            
            $pdf->MultiCell($anchos[$i], $altura_maxima, $texto, 1, $alineacion, true, 0, '', '', true, 0, false, true, $altura_maxima, 'M');
        }
    }
    
    $pdf->SetXY($x_inicial, $y_inicial + $altura_maxima);
    $pdf->SetLineWidth(0.2);
}

function crearSeccionDatosOptimizada($pdf, $titulo, $campos, $anchos_seccion = null) {
    if ($anchos_seccion === null) {
        $anchos_seccion = PDFConfigOptimized::TABLE_COL_WIDTHS['client_data'];
    }
    
    $campos_validos = [];
    foreach ($campos as $campo) {
        if (count($campo) >= 2 && !empty(trim($campo[1]))) {
            $campos_validos[] = $campo;
        }
    }
    
    if (empty($campos_validos)) return;
    
    if (!empty($titulo)) {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
        $pdf->SetLineWidth(0.3);
        $pdf->SetDrawColor(...PDFConfigOptimized::COLOR_BORDER);
        $pdf->Cell(array_sum($anchos_seccion), 8, $titulo, 1, 1, 'C', true);
        $pdf->Ln(1);
    }
    
    $pdf->SetLineWidth(0.2);
    foreach ($campos_validos as $campo) {
        $altura_etiqueta = calcularAlturaTextoMejorada($pdf, $campo[0], $anchos_seccion[0]);
        $altura_valor = calcularAlturaTextoMejorada($pdf, $campo[1], $anchos_seccion[1]);
        $altura_maxima = max($altura_etiqueta, $altura_valor);
        
        $x_inicial = $pdf->GetX();
        $y_inicial = $pdf->GetY();
        
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_ALT_ROW_BG);
        $pdf->MultiCell($anchos_seccion[0], $altura_maxima, $campo[0], 1, 'L', true, 0, '', '', true, 0, false, true, $altura_maxima, 'M');
        
        $pdf->SetXY($x_inicial + $anchos_seccion[0], $y_inicial);
        $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
        $pdf->MultiCell($anchos_seccion[1], $altura_maxima, $campo[1], 1, 'L', true, 1, '', '', true, 0, false, true, $altura_maxima, 'M');
    }
    
    $pdf->Ln(3);
}
// funcion para agrupar los datos por idlab en ensayo traccion tension al generarlo y guardarlo por bloques
function agruparDatosPorIdLab($datos) {
    $agrupados = [];
    
    foreach ($datos as $row) {
        // Buscar datos del ítem
        if (!empty($row['bloque_DIEidlab'])) {
            $id_lab = $row['bloque_DIEidlab'];
            if (!isset($agrupados[$id_lab])) {
                $agrupados[$id_lab] = ['item' => null, 'resultado' => null];
            }
            $agrupados[$id_lab]['item'] = $row;
        }
        
        // Buscar datos del resultado
        if (!empty($row['bloque_RDEidlab'])) {
            $id_lab = $row['bloque_RDEidlab'];
            if (!isset($agrupados[$id_lab])) {
                $agrupados[$id_lab] = ['item' => null, 'resultado' => null];
            }
            $agrupados[$id_lab]['resultado'] = $row;
        }
    }
    
    return $agrupados;
}

// ============================================================================
// CLASE PDF PERSONALIZADA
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

// ============================================================================
// PASO 2: FUNCIÓN Header() SIMPLIFICADA (PARA TESTING)
// ============================================================================
// Reemplaza temporalmente toda la función Header() con esta versión simple:
public function Header() {
    try {
        $this->SetTextColor(0, 0, 0);
        
        // ============================================================================
        // TÍTULOS ALINEADOS CORRECTAMENTE
        // ============================================================================
        
        // Posición Y inicial para alinear todo
        $y_inicial = 20;
        
        // ENCABEZADO IZQUIERDO (mismo nivel que título principal)
        $this->SetXY(PDFConfigOptimized::MARGIN_LEFT, $y_inicial);
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
        $this->Cell(0, 4, 'CENTRO DE MATERIALES Y ENSAYOS', 0, 1, 'L');
        $this->SetX(PDFConfigOptimized::MARGIN_LEFT);
        $this->Cell(0, 4, 'REGIONAL DISTRITO CAPITAL', 0, 1, 'L');
        
        // TÍTULO PRINCIPAL CENTRADO (más grande)
        $this->SetXY(70, $y_inicial);  // ← Misma Y que el encabezado izquierdo
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', 16);  // ← AUMENTADO de 14 a 16
        $this->Cell(140, 6, 'INFORME DE RESULTADOS', 0, 1, 'C');
        
        // LOGGING BÁSICO
        logError("✅ Header alineado generado correctamente", 'INFO');
        
        // ============================================================================
        // LOGOS (sin cambios)
        // ============================================================================
        $logo_x = 235;
        $logo_y = 15;
        $logo_ancho = 25;  // Ajustar si necesitas
        $logo_alto = 25;   // Ajustar si necesitas
        $logo_onacx = 214;  // Posición X del logo ONAC
        $logo_onacy = 15;   // Posición Y del logo ONAC
        $logo_onac_ancho = 50; // Ancho del logo ONAC
        $logo_onac_alto = 20;  // Alto del logo ONAC
        
        logError("🔍 Es acreditado: " . ($this->es_acreditado ? 'SÍ' : 'NO'), 'INFO');
        
        if ($this->es_acreditado) {
            // Logo ONAC
            $rutas_onac = ['../img/onac.png', 'img/onac.png', './img/onac.png'];
            $logo_insertado = false;
            
            foreach ($rutas_onac as $ruta) {
                if (file_exists($ruta)) {
                    try {
                        $this->Image($ruta, $logo_onacx, $logo_onacy, $logo_onac_ancho, $logo_onac_alto);
                        logError("✅ Logo ONAC insertado", 'INFO');
                        $logo_insertado = true;
                        break;
                    } catch (Exception $e) {
                        logError("❌ Error insertando ONAC: " . $e->getMessage(), 'ERROR');
                    }
                }
            }
        } else {
            // Logo SENA
            $rutas_sena = ['../img/sena.png', 'img/sena.png', './img/sena.png'];
            $logo_insertado = false;
            
            foreach ($rutas_sena as $ruta) {
                if (file_exists($ruta)) {
                    try {
                        $this->Image($ruta, $logo_x, $logo_y, $logo_ancho, $logo_alto);
                        logError("✅ Logo SENA insertado", 'INFO');
                        $logo_insertado = true;
                        break;
                    } catch (Exception $e) {
                        logError("❌ Error insertando SENA: " . $e->getMessage(), 'ERROR');
                    }
                }
            }
        }
        
        // ============================================================================
        // ID INFORME (configurable)
        // ============================================================================
        $primer_dato = $this->datos_cliente[0] ?? [];
        $id_informe = $primer_dato['id_informe'] ?? '';
        
        if (!empty($id_informe)) {
            try {
                // CONFIGURACIÓN DE POSICIÓN ID INFORME (puedes ajustar)
                $id_x = PDFConfigOptimized::MARGIN_LEFT;  // X = 15 (puedes cambiar)
                $id_y = 50;                               // Y = 50 (puedes cambiar)
                
                $ancho_etiqueta = 40;  // Ancho de "ID Informe"
                $ancho_valor = 60;     // Ancho del valor
                $altura = 5;           // Altura de las celdas
                
                $this->SetXY($id_x, $id_y);
                $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
                $this->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
                
                $this->Cell($ancho_etiqueta, $altura, 'ID Informe', 1, 0, 'C', true);
                $this->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
                $this->Cell($ancho_valor, $altura, $id_informe, 1, 1, 'C', true);
                
                logError("✅ ID Informe insertado: '$id_informe' en posición ($id_x, $id_y)", 'INFO');
                
            } catch (Exception $e) {
                logError("❌ Error insertando ID Informe: " . $e->getMessage(), 'ERROR');
            }
        }
        
        $this->Ln(3);
        
    } catch (Exception $e) {
        logError("❌ ERROR CRÍTICO en Header(): " . $e->getMessage(), 'ERROR');
        
        // Header mínimo de emergencia
        $this->SetXY(PDFConfigOptimized::MARGIN_LEFT, 15);
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', 12);
        $this->Cell(0, 10, 'INFORME DE RESULTADOS', 0, 1, 'C');
    }
}

public function Footer() {
    try {
        // Posicionarse a 20mm del final de la página
        $this->SetY(-20);
        
        // Configurar fuente para el footer
        $this->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
        $this->SetTextColor(0, 0, 0);
        
        // OBTENER DATOS DEL ÚLTIMO REGISTRO
        $version_bd = '011';
        $vigencia_bd = '2025-02-17';
        
        if (!empty($this->datos_cliente)) {
            $ultimo_registro = end($this->datos_cliente);
            
            if (!empty(trim($ultimo_registro['version'] ?? ''))) {
                $version_bd = trim($ultimo_registro['version']);
            }
            
            if (!empty(trim($ultimo_registro['vigencia'] ?? ''))) {
                $vigencia_bd = trim($ultimo_registro['vigencia']);
            }
        }
        
        // ============================================================================
        // LAYOUT CORREGIDO - EXACTAMENTE COMO LO SOLICITAS
        // ============================================================================
        
        // LÍNEA 1: Código (izquierda) y Página (derecha)
        $y_linea1 = $this->GetY();  // Guardar posición Y actual
        
        $this->SetXY(PDFConfigOptimized::MARGIN_LEFT, $y_linea1);  // Posicionar código
        $this->Cell(120, 3, 'Código: F-055', 0, 0, 'L');
        
        $this->SetXY(PDFConfigOptimized::MARGIN_RIGHT, $y_linea1);  // Posicionar página (ajustar X para mover izq/der)
        $this->Cell(247, 0, 'Página '.$this->getAliasNumPage().' de '.$this->getAliasNbPages(), 0, 1, 'R');
        
        // LÍNEA 2: Versión (izquierda), Documento (centro), Vigencia (derecha)
        $y_linea2 = $this->GetY();  // Nueva posición Y
        
        // Versión (izquierda)
        $this->SetXY(PDFConfigOptimized::MARGIN_LEFT, $y_linea2);
        $this->Cell(50, 3, "Versión: $version_bd", 0, 0, 'L');
        
        // Documento controlado (centro)
        $this->SetXY(60, $y_linea2);  // Posición X centro (ajustar para mover)
        $this->Cell(130, 3, 'Documento controlado, prohibida su reproducción parcial o total sin autorización', 0, 0, 'C');
        
        // Vigencia (derecha)
        $this->SetXY(190, $y_linea2);  // Posición X derecha (ajustar para mover)
        $this->Cell(0, 3, "Inicio de Vigencia: $vigencia_bd", 0, 1, 'R');
        
    } catch (Exception $e) {
        logError("❌ Error en Footer(): " . $e->getMessage(), 'ERROR');
    }
}
}

function debugCamposFooter($datos) {
    if (empty($datos)) {
        logError("❌ No hay datos para debuggear footer", 'WARNING');
        return;
    }
    
    $primer_dato = $datos[0];
    
    logError("🔍 ===== DEBUG CAMPOS FOOTER =====", 'INFO');
    logError("📊 Buscando campos de versión y vigencia...", 'INFO');
    
    // Buscar campos que contengan "version" o "vigencia"
    $campos_version = [];
    $campos_vigencia = [];
    
    foreach ($primer_dato as $campo => $valor) {
        $campo_lower = strtolower($campo);
        
        // Buscar campos relacionados con versión
        if (stripos($campo_lower, 'version') !== false || 
            stripos($campo_lower, 'ver') !== false) {
            $campos_version[$campo] = $valor;
        }
        
        // Buscar campos relacionados con vigencia
        if (stripos($campo_lower, 'vigencia') !== false || 
            stripos($campo_lower, 'vig') !== false ||
            stripos($campo_lower, 'inicio') !== false) {
            $campos_vigencia[$campo] = $valor;
        }
    }
    
    logError("📋 Campos de VERSIÓN encontrados:", 'INFO');
    if (empty($campos_version)) {
        logError("   ❌ No se encontraron campos de versión", 'WARNING');
    } else {
        foreach ($campos_version as $campo => $valor) {
            logError("   ✅ $campo: '$valor'", 'INFO');
        }
    }
    
    logError("📋 Campos de VIGENCIA encontrados:", 'INFO');
    if (empty($campos_vigencia)) {
        logError("   ❌ No se encontraron campos de vigencia", 'WARNING');
    } else {
        foreach ($campos_vigencia as $campo => $valor) {
            logError("   ✅ $campo: '$valor'", 'INFO');
        }
    }
    
    // Mostrar TODOS los campos disponibles
    logError("📋 TODOS los campos disponibles (primeros 20):", 'INFO');
    $count = 0;
    foreach ($primer_dato as $campo => $valor) {
        if ($count >= 20) break;
        logError("   $campo: '$valor'", 'INFO');
        $count++;
    }
    
    logError("🔍 ===== FIN DEBUG CAMPOS FOOTER =====", 'INFO');
}
function debugVersionVigenciaEspecifico($datos, $cotizacion) {
    logError("🔍 ===== DEBUG ESPECÍFICO VERSION Y VIGENCIA =====", 'INFO');
    logError("📋 Cotización: '$cotizacion'", 'INFO');
    logError("📊 Total registros recuperados: " . count($datos), 'INFO');
    
    if (empty($datos)) {
        logError("❌ No hay datos para analizar", 'ERROR');
        return;
    }
    
    // Analizar CADA registro
    foreach ($datos as $index => $registro) {
        logError("📋 ===== REGISTRO $index =====", 'INFO');
        
        // Verificar campos específicos
        $version = $registro['version'] ?? null;
        $vigencia = $registro['vigencia'] ?? null;
        
        logError("   📊 version: " . ($version !== null ? "'$version'" : "NULL/NO_EXISTE"), 'INFO');
        logError("   📊 vigencia: " . ($vigencia !== null ? "'$vigencia'" : "NULL/NO_EXISTE"), 'INFO');
        
        // Verificar si los campos están vacíos
        if ($version !== null) {
            $version_limpio = trim($version);
            logError("   📊 version (limpio): '" . $version_limpio . "' (longitud: " . strlen($version_limpio) . ")", 'INFO');
        }
        
        if ($vigencia !== null) {
            $vigencia_limpio = trim($vigencia);
            logError("   📊 vigencia (limpio): '" . $vigencia_limpio . "' (longitud: " . strlen($vigencia_limpio) . ")", 'INFO');
        }
        
        // Mostrar algunos otros campos para contexto
        $campos_contexto = ['id', 'cotizacion', 'nombre_empresa'];
        foreach ($campos_contexto as $campo) {
            $valor = $registro[$campo] ?? 'NO_EXISTE';
            logError("   📋 $campo: '$valor'", 'INFO');
        }
        
        logError("", 'INFO'); // Línea en blanco
    }
    
    // Verificar si al menos UN registro tiene los campos
    $registros_con_version = 0;
    $registros_con_vigencia = 0;
    
    foreach ($datos as $registro) {
        if (isset($registro['version']) && !empty(trim($registro['version']))) {
            $registros_con_version++;
        }
        if (isset($registro['vigencia']) && !empty(trim($registro['vigencia']))) {
            $registros_con_vigencia++;
        }
    }
    
    logError("📊 RESUMEN:", 'INFO');
    logError("   Registros con VERSION válida: $registros_con_version/" . count($datos), 'INFO');
    logError("   Registros con VIGENCIA válida: $registros_con_vigencia/" . count($datos), 'INFO');
    
    logError("🔍 ===== FIN DEBUG ESPECÍFICO =====", 'INFO');
}

// ============================================================================
// CONSULTA ESPECÍFICA PARA VERIFICAR CAMPOS EN BD
// ============================================================================

function verificarCamposEnBD($conn, $cotizacion) {
    logError("🔍 ===== VERIFICACIÓN DIRECTA EN BD =====", 'INFO');
    
    // Consulta específica para version y vigencia
    $sql = "SELECT id, cotizacion, version, vigencia FROM f055 WHERE cotizacion = ? LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cotizacion);
    $stmt->execute();
    $result = $stmt->get_result();
    
    logError("📋 Consulta directa: SELECT id, cotizacion, version, vigencia FROM f055 WHERE cotizacion = '$cotizacion'", 'INFO');
    
    if ($result->num_rows == 0) {
        logError("❌ No se encontraron registros en BD", 'ERROR');
        return;
    }
    
    $count = 0;
    while ($row = $result->fetch_assoc()) {
        $count++;
        logError("📊 Registro BD $count:", 'INFO');
        logError("   ID: {$row['id']}", 'INFO');
        logError("   Cotización: '{$row['cotizacion']}'", 'INFO');
        logError("   Version: '" . ($row['version'] ?? 'NULL') . "'", 'INFO');
        logError("   Vigencia: '" . ($row['vigencia'] ?? 'NULL') . "'", 'INFO');
    }
    
    logError("🔍 ===== FIN VERIFICACIÓN BD =====", 'INFO');
}

// ============================================================================
// PASO 3: FUNCIÓN DE DEBUGGING MEJORADA
// ============================================================================
function debugAcreditacionCompleto($conn, $cotizacion) {
    try {
        logError("🔍 ===== DEBUG ACREDITACIÓN COMPLETO =====", 'INFO');
        
        // 1. Verificar conexión BD
        if (!$conn || $conn->connect_error) {
            logError("❌ Error de conexión BD: " . ($conn->connect_error ?? 'Conexión nula'), 'ERROR');
            return;
        }
        
        // 2. Verificar cotización
        logError("📋 Cotización a verificar: '$cotizacion'", 'INFO');
        
        // 3. Consulta detallada ensayo_cotizacion
        $sql1 = "SELECT * FROM ensayo_cotizacion WHERE cotizacion = ?";
        $stmt1 = $conn->prepare($sql1);
        
        if (!$stmt1) {
            logError("❌ Error preparando consulta ensayo_cotizacion: " . $conn->error, 'ERROR');
            return;
        }
        
        $stmt1->bind_param("s", $cotizacion);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        
        logError("📊 Registros en ensayo_cotizacion: " . $result1->num_rows, 'INFO');
        while ($row = $result1->fetch_assoc()) {
            logError("   Cotización: '{$row['cotizacion']}', Acreditado: '{$row['acreditado']}'", 'INFO');
        }
        
        // 4. Verificar función esAcreditado
        $es_acreditado = esAcreditado($conn, $cotizacion);
        logError("✅ Resultado esAcreditado(): " . ($es_acreditado ? 'SÍ' : 'NO'), 'INFO');
        
        // 5. Verificar archivos de imagen
        $directorios_img = ['./', '../', './img/', '../img/'];
        $archivos_img = ['onac.png', 'sena.png'];
        
        logError("🖼️ Verificando archivos de imagen:", 'INFO');
        foreach ($directorios_img as $dir) {
            foreach ($archivos_img as $archivo) {
                $ruta_completa = $dir . $archivo;
                $existe = file_exists($ruta_completa);
                $legible = $existe ? is_readable($ruta_completa) : false;
                logError("   $ruta_completa - Existe: " . ($existe ? 'SÍ' : 'NO') . 
                        ", Legible: " . ($legible ? 'SÍ' : 'NO'), 'INFO');
            }
        }
        
        logError("🔍 ===== FIN DEBUG ACREDITACIÓN =====", 'INFO');
        
    } catch (Exception $e) {
        logError("❌ ERROR en debugAcreditacionCompleto: " . $e->getMessage(), 'ERROR');
    }
}
function debugAcreditacionEspecifico($conn, $cotizacion) {
    logError("🔍 ===== DEBUG ACREDITACIÓN ESPECÍFICO =====", 'INFO');
    
    // 1. Verificar ensayo_cotizacion directamente
    $sql1 = "SELECT * FROM ensayo_cotizacion WHERE cotizacion = ? OR cotizacion LIKE ?";
    $cotizacion_like = $cotizacion . '%';
    
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("ss", $cotizacion, $cotizacion_like);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    
    logError("📋 Registros en ensayo_cotizacion para '$cotizacion':", 'INFO');
    $count = 0;
    while ($row = $result1->fetch_assoc()) {
        $count++;
        logError("   [$count] Cotización: '{$row['cotizacion']}', Acreditado: '{$row['acreditado']}'", 'INFO');
        logError("       ID: {$row['id']}, Ensayo: '{$row['ensayo_a_realizar']}'", 'INFO');
    }
    
    if ($count === 0) {
        logError("   ❌ NO se encontraron registros para '$cotizacion'", 'WARNING');
    }
    
    // 2. Verificar f055
    $sql2 = "SELECT cotizacion FROM f055 WHERE cotizacion = ? LIMIT 1";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("s", $cotizacion);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    
    logError("📋 Cotización '$cotizacion' existe en f055: " . ($result2->num_rows > 0 ? 'SÍ' : 'NO'), 'INFO');
    
    // 3. Probar consulta original (la que está fallando)
    $sql_original = "SELECT ec.acreditado 
                     FROM ensayo_cotizacion ec 
                     INNER JOIN f055 f ON (ec.cotizacion = f.cotizacion)
                     WHERE f.cotizacion = ? AND ec.acreditado = 'Si'
                     LIMIT 1";
    
    $stmt_orig = $conn->prepare($sql_original);
    $stmt_orig->bind_param("s", $cotizacion);
    $stmt_orig->execute();
    $result_orig = $stmt_orig->get_result();
    
    logError("📋 Consulta original (con JOIN) encuentra: " . ($result_orig->num_rows > 0 ? 'SÍ' : 'NO'), 'INFO');
    
    // 4. Verificar cotizaciones similares
    $sql3 = "SELECT DISTINCT cotizacion FROM ensayo_cotizacion WHERE cotizacion LIKE ?";
    $stmt3 = $conn->prepare($sql3);
    $cotizacion_pattern = '%' . $cotizacion . '%';
    $stmt3->bind_param("s", $cotizacion_pattern);
    $stmt3->execute();
    $result3 = $stmt3->get_result();
    
    logError("📋 Cotizaciones similares encontradas:", 'INFO');
    while ($row = $result3->fetch_assoc()) {
        logError("   - {$row['cotizacion']}", 'INFO');
    }
    
    logError("🔍 ===== FIN DEBUG ACREDITACIÓN ESPECÍFICO =====", 'INFO');
}

// ============================================================================
// FUNCIONES DE CONSULTA
// ============================================================================
// ============================================================================
function esAcreditado($conn, $cotizacion) {
    // DEBUGGING: Verificar directamente en ensayo_cotizacion
    logError("🔍 Verificando acreditación para: '$cotizacion'", 'INFO');
    
    // Consulta SIMPLIFICADA - solo ensayo_cotizacion
    $sql = "SELECT ec.acreditado, ec.cotizacion 
            FROM ensayo_cotizacion ec 
            WHERE ec.cotizacion = ? OR ec.cotizacion LIKE ?";
    
    $cotizacion_like = $cotizacion . '%'; // Para buscar CME-25-020%
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $cotizacion, $cotizacion_like);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $acreditado = false;
    while ($row = $result->fetch_assoc()) {
        logError("   Registro encontrado - Cotización: '{$row['cotizacion']}', Acreditado: '{$row['acreditado']}'", 'INFO');
        
        // Verificar si es "Si" (insensible a mayúsculas)
        if (strtolower(trim($row['acreditado'])) === 'si') {
            $acreditado = true;
            logError("   ✅ MATCH: Acreditado = 'Si' encontrado", 'INFO');
        }
    }
    
    logError("   📊 Resultado final esAcreditado(): " . ($acreditado ? 'SÍ' : 'NO'), 'INFO');
    
    return $acreditado;
}

function obtenerDatosPorCotizacion($conn, $cotizacion) {
    $sql = "SELECT * FROM f055 WHERE cotizacion = ? ORDER BY id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cotizacion);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $datos = [];
    $fila_count = 0;
    while ($row = $result->fetch_assoc()) {
        $datos_validados = validarDatos($row);
        $datos[] = $datos_validados;
        
        // Log de las primeras 3 filas para debugging
        if ($fila_count < 3) {
            logError("📊 Fila $fila_count DB - RDEidlab: '{$row['RDEidlab']}', RDEobservacionesimg: '{$row['RDEobservacionesimg']}'", 'INFO');
            logError("📊 Fila $fila_count DB - EAQidlab: '{$row['EAQidlab']}', EAQobservacionesimg: '{$row['EAQobservacionesimg']}'", 'INFO');
        }
        $fila_count++;
    }
    
    logError("📊 Total filas recuperadas de BD: $fila_count para cotización: $cotizacion", 'INFO');
    
    return $datos;
}

function detectarEnsayosActivos($datos) {
    $ensayos = [];
    
    foreach ($datos as $row) {
        if (!empty($row['ETTanalista']) || !empty($row['DIEidlab']) || !empty($row['RDEidlab'])) {
            $ensayos['ETT'] = true;
        }
       if (!empty($row['ETTanalista']) || !empty($row['bloque_DIEidlab']) || !empty($row['bloque_RDEidlab'])) {
            $ensayos['BLOQ'] = true;
        }
        if (!empty($row['EDDanalis']) || !empty($row['REDEidlab'])) {
            $ensayos['EDD'] = true;
        }
        if (!empty($row['EAQanalista']) || !empty($row['EAQpramtro_mddo'])) {
            $ensayos['EAQ'] = true;
        }
        if (!empty($row['STEManalista']) || !empty($row['REEMidlab'])) {
            $ensayos['STEM'] = true;
        }
        if (!empty($row['STEDanalista']) || !empty($row['REDidlab'])) {
            $ensayos['STED'] = true;
        }
    }
    
    return $ensayos;
}

// ============================================================================
// FUNCIONES DE GENERACIÓN DE CONTENIDO
// ============================================================================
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

// ============================================================================
// ENSAYO ETT - TRACCIÓN/TENSIÓN
// ============================================================================
function generarEnsayoETTConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // USAR EL TIPO DE ENSAYO DE LA BD
    $tipo_ensayo_bd = $primer_registro['tipo_ensayo_traccion_tension'] ?? 'TRACCIÓN / TENSIÓN';
    $titulo_ensayo = "ENSAYO: " . $tipo_ensayo_bd;
    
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
    
    crearSeccionDatosOptimizada($pdf, $titulo_ensayo, $datos_basicos);
    
    // Datos ítems de ensayo
    $datos_items = [];
    foreach ($datos as $row) {
        if (!empty($row['DIEidlab']) || !empty($row['DIEidclient']) || !empty($row['DIEdesitensayo']) || 
            !empty($row['DIEpramtromdio']) || !empty($row['DIEunidades']) || !empty($row['DIErotnidos'])) {
            $datos_items[] = $row;
        }
    }
    
    if (!empty($datos_items)) {
        $anchos_die = PDFConfigOptimized::TABLE_COL_WIDTHS['ett_items'];
        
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
        
        foreach ($datos_items as $index => $item) {
            $fila_datos = [
                $item['DIEidlab'] ?? '',
                $item['DIEidclient'] ?? '',
                $item['DIEdesitensayo'] ?? '',
                $item['DIEpramtromdio'] ?? '',
                $item['DIEunidades'] ?? '',
                $item['DIErotnidos'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_die, false, false);
        }
        
        $pdf->Ln(2);
    }
    
    // Resultados del ensayo con imágenes
    $datos_resultados = [];
    foreach ($datos as $row) {
        if (!empty($row['RDEidlab']) || !empty($row['RDEidclient']) || !empty($row['RDEdscrpitmensyo']) || 
            !empty($row['RDEprmtromdido']) || !empty($row['RDEunidades']) || !empty($row['RDErsultdsobtnds']) ||
            !empty($row['RDEincrtdmbrexpnddauexp']) || !empty($row['RDEmtdoensyo']) || !empty($row['RDEacredit'])) {
            $datos_resultados[] = $row;
        }
    }
    
    if (!empty($datos_resultados)) {
        $anchos_rde = PDFConfigOptimized::TABLE_COL_WIDTHS['ett_results'];
        $ancho_total = array_sum($anchos_rde);
        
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
        
        foreach ($datos_resultados as $index => $resultado) {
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
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_rde, false, false);
            
            // Agregar imagen + observaciones
            $id_lab_resultado = $resultado['RDEidlab'] ?? '';
            if (!empty($id_lab_resultado)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'ETT', $id_lab_resultado, $datos, $ancho_total, $index);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'ETT');
}
// funcion para generar ensayo ett pero con bloque
function generarEnsayoBLOQConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // USAR EL TIPO DE ENSAYO DE LA BD
    $tipo_ensayo_bd = $primer_registro['tipo_ensayo_traccion_tension'] ?? 'TRACCIÓN / TENSIÓN';
    $titulo_ensayo = "ENSAYO: " . $tipo_ensayo_bd;
    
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
    
    crearSeccionDatosOptimizada($pdf, $titulo_ensayo, $datos_basicos);
    
    // Obtener datos agrupados por ID Lab
    $datos_agrupados = agruparDatosPorIdLab($datos);
    
    // Definir anchos de columnas
    $anchos_die = PDFConfigOptimized::TABLE_COL_WIDTHS['ett_items'];
    $anchos_rde = PDFConfigOptimized::TABLE_COL_WIDTHS['ett_results'];
    $ancho_total_rde = array_sum($anchos_rde);
    
    // Encabezados
    $encabezados_die = [
        'ID Lab',
        'ID Cliente(*)',
        'Descripción del ítem de ensayo(*)',
        'Parámetro medido',
        'Unidades',
        'Resultados obtenidos'
    ];
    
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
    
    // Iterar por cada grupo (ítem + resultado)
    foreach ($datos_agrupados as $id_lab => $grupo) {
        // 1. MOSTRAR DATOS DEL ÍTEM
        if (!empty($grupo['item'])) {
            $item = $grupo['item'];
            
            // Título de la sección ítem
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
            $pdf->Cell(array_sum($anchos_die), 6, "ÍTEM DE ENSAYO", 1, 1, 'C', true);
            
            // Encabezados del ítem
            crearFilaTablaOptimizada($pdf, $encabezados_die, $anchos_die, true);
            
            // Datos del ítem
            $fila_item = [
                $item['bloque_DIEidlab'] ?? '',
                $item['bloque_DIEidclient'] ?? '',
                $item['bloque_DIEdesitensayo'] ?? '',
                $item['bloque_DIEpramtromdio'] ?? '',
                $item['bloque_DIEunidades'] ?? '',
                $item['bloque_DIErotnidos'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_item, $anchos_die, false, false);
            $pdf->Ln(3);
        }
        
        // 2. MOSTRAR RESULTADO DEL ÍTEM
        if (!empty($grupo['resultado'])) {
            $resultado = $grupo['resultado'];
            
            // Título de la sección resultado
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
            $pdf->Cell($ancho_total_rde, 6, "RESULTADO DEL ENSAYO", 1, 1, 'C', true);
            
            // Encabezados del resultado
            crearFilaTablaOptimizada($pdf, $encabezados_rde, $anchos_rde, true);
            
            // Datos del resultado
            $fila_resultado = [
                $resultado['bloque_RDEidlab'] ?? '',
                $resultado['bloque_RDEidclient'] ?? '',
                $resultado['bloque_RDEdscrpitmensyo'] ?? '',
                $resultado['bloque_RDEprmtromdido'] ?? '',
                $resultado['bloque_RDEunidades'] ?? '',
                $resultado['bloque_RDErsultdsobtnds'] ?? '',
                $resultado['bloque_RDEincrtdmbrexpnddauexp'] ?? '',
                $resultado['bloque_RDEmtdoensyo'] ?? '',
                $resultado['bloque_RDEacredit'] ?? ''
            ];
            
            crearFilaTablaOptimizada($pdf, $fila_resultado, $anchos_rde, false, false);
            
            // 3. AGREGAR IMAGEN Y OBSERVACIONES
            agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'BLOQ', $id_lab, $datos, $ancho_total_rde, 0);
            
            // Separador entre bloques
            $pdf->Ln(5);
        }
    }
    
    // Observaciones finales
    agregarObservaciones($pdf, $primer_registro, 'ETT');
}
// ============================================================================
// ENSAYO EDD - DUREZA
// ============================================================================
function generarEnsayoEDDConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // USAR EL TIPO DE ENSAYO DE LA BD
    $tipo_ensayo_bd = $primer_registro['tipo_ensayo_dureza_HRBW'] ?? 'DUREZA HRC / HRB';
    $titulo_ensayo = "ENSAYO: " . $tipo_ensayo_bd;
    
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
    
    crearSeccionDatosOptimizada($pdf, $titulo_ensayo, $datos_basicos);
    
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
        
        foreach ($datos_resultados as $index => $resultado) {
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
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_rede, false, false);
            
            $id_lab = $resultado['REDEidlab'] ?? '';
            if (!empty($id_lab)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'EDD', $id_lab, $datos, $ancho_total, $index);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'EDD');
}

// ============================================================================
// ENSAYO EAQ - ANÁLISIS QUÍMICO (CON LÓGICA ESPECIAL PARA FTIR COMPLETAMENTE CORREGIDA)
// ============================================================================
function generarEnsayoEAQConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // USAR EL TIPO DE ENSAYO DE LA BD
    $tipo_ensayo_bd = $primer_registro['tipo_ensayo_analisis_quimico'] ?? 'ANÁLISIS QUÍMICO';
    $titulo_ensayo = "RESULTADOS DE ENSAYO: " . $tipo_ensayo_bd;
    
    $datos_basicos = [
        ['Fecha de recepción ítem ensayo:', $primer_registro['EAQfecha_recepcion'] ?? ''],
        ['Fecha ejecución del ensayo:', $primer_registro['EAQfecha_ejecucion_ensayo'] ?? ''],
        ['Fecha emisión del informe:', $primer_registro['EAQfecha_emision'] ?? ''],
        ['Ciudad de emisión el informe:', $primer_registro['EAQciudad'] ?? ''],
        ['Analista:', $primer_registro['EAQanalista'] ?? ''],
        ['Equipo utilizado:', $primer_registro['EAQequipo_utilizado'] ?? ''],
        ['Método de preparación del ítem de ensayo:', $primer_registro['EAQmtdoprparcion'] ?? ''],
        ['Lugar de ejecución del ensayo:', $primer_registro['EAQlugrejecu'] ?? '']
    ];
    
    crearSeccionDatosOptimizada($pdf, $titulo_ensayo, $datos_basicos);
    
    // ============================================================================
    // DETECCIÓN FTIR MEJORADA
    // ============================================================================
    $es_ftir = (stripos($tipo_ensayo_bd, 'FTIR') !== false || 
                stripos($tipo_ensayo_bd, 'INFRARROJO') !== false ||
                stripos($tipo_ensayo_bd, 'ESPECTROFOTOMETRÍA') !== false ||
                $tipo_ensayo_bd === 'ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS');
    
    logError("🔬 DETECCIÓN FTIR: Tipo ensayo = '$tipo_ensayo_bd'", 'INFO');
    logError("🔬 DETECCIÓN FTIR: Es FTIR = " . ($es_ftir ? 'SÍ' : 'NO'), 'INFO');
    
    // ============================================================================
    // LÓGICA BIFURCADA: FTIR vs NORMAL
    // ============================================================================
    if ($es_ftir) {
        // ================================================================
        // LÓGICA FTIR: 4 campos + imagen por cada ID Lab
        // ================================================================
        logError("🎯 GENERANDO FORMATO FTIR ESPECIAL", 'INFO');
        
        // Buscar TODOS los ID Labs con datos EAQ
        $ids_labs_eaq = [];
        foreach ($datos as $row) {
            $id_lab = trim($row['EAQidlab'] ?? '');
            if (!empty($id_lab) && !in_array($id_lab, $ids_labs_eaq)) {
                $ids_labs_eaq[] = $id_lab;
            }
        }
        
        logError("🔍 FTIR: IDs Labs encontrados: [" . implode(', ', $ids_labs_eaq) . "]", 'INFO');
        
        if (!empty($ids_labs_eaq)) {
            foreach ($ids_labs_eaq as $index_id => $id_lab_eaq) {
                logError("🎯 FTIR: Procesando ID Lab $id_lab_eaq (índice $index_id)", 'INFO');
                
                // Buscar datos específicos para este ID Lab
                $datos_id_lab = [];
                foreach ($datos as $row) {
                    if (trim($row['EAQidlab'] ?? '') === $id_lab_eaq) {
                        $datos_id_lab[] = $row;
                    }
                }
                
                if (!empty($datos_id_lab)) {
                    $primer_dato = $datos_id_lab[0];
                    
                    // ============================================================================
                    // BUSCAR TODAS LAS IMÁGENES REALES PARA ESTE ID LAB
                    // ============================================================================
                    $sql_imagenes = "SELECT * FROM imagenes 
                                    WHERE cotizacion = ? 
                                    AND tipo_ensayo = 'EAQ' 
                                    AND id_informe = ?
                                    AND activo = 1 
                                    ORDER BY orden ASC";
                    
                    $stmt_img = $conn->prepare($sql_imagenes);
                    $stmt_img->bind_param("ss", $cotizacion, $id_lab_eaq);
                    $stmt_img->execute();
                    $result_img = $stmt_img->get_result();
                    
                    $imagenes_reales = [];
                    while ($img_row = $result_img->fetch_assoc()) {
                        if (file_exists($img_row['ruta_imagen']) && is_readable($img_row['ruta_imagen'])) {
                            $imagenes_reales[] = $img_row;
                        }
                    }
                    
                    logError("🖼️ FTIR: Encontradas " . count($imagenes_reales) . " imágenes reales para ID Lab $id_lab_eaq", 'INFO');
                    
                    // ============================================================================
                    // PROCESAR CADA IMAGEN REAL CON SUS 4 CAMPOS + OBSERVACIÓN (UNA POR PÁGINA)
                    // ============================================================================
                    if (!empty($imagenes_reales)) {
                        foreach ($imagenes_reales as $index_img => $imagen_data) {
                            logError("🖼️ FTIR: Procesando imagen real $index_img para ID Lab $id_lab_eaq: {$imagen_data['nombre_original']}", 'INFO');
                            
                            // NUEVA PÁGINA PARA CADA IMAGEN FTIR (excepto la primera)
                            if ($index_id > 0 || $index_img > 0) {
                                $pdf->AddPage();
                                logError("📄 FTIR: Nueva página creada para imagen $index_img", 'INFO');
                            }
                            
                            // ================================================================
                            // LOS 4 CAMPOS FTIR PARA CADA IMAGEN (CORREGIDO)
                            // ================================================================
                            $ancho_total = PDFConfigOptimized::WORK_WIDTH; // 250
                            $ancho_id_lab = 70;        
                            $ancho_id_cliente = 85;    
                            $ancho_descripcion = 95;   
                            $altura_fila = 8;
                            
                            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
                            
                            // PRIMERA FILA: Los 3 campos en UNA línea horizontal
                            $x_inicial = $pdf->GetX();
                            $y_inicial = $pdf->GetY();
                            
                            // 1. ID Lab: Valor
                            $texto_id_lab = 'ID Lab: ' . ($primer_dato['EAQidlab'] ?? '');
                            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
                            $pdf->MultiCell($ancho_id_lab, $altura_fila, $texto_id_lab, 1, 'L', true, 0, '', '', true, 0, false, true, $altura_fila, 'M');
                            
                            // 2. ID Cliente: Valor
                            $texto_id_cliente = 'ID Cliente(*): ' . ($primer_dato['EAQidclient'] ?? '');
                            $pdf->MultiCell($ancho_id_cliente, $altura_fila, $texto_id_cliente, 1, 'L', true, 0, '', '', true, 0, false, true, $altura_fila, 'M');
                            
                            // 3. Descripción: Valor
                            $texto_descripcion = 'Descripción(*): ' . ($primer_dato['EAQdscrpconidensyo'] ?? '');
                            $pdf->MultiCell($ancho_descripcion, $altura_fila, $texto_descripcion, 1, 'L', true, 1, '', '', true, 0, false, true, $altura_fila, 'M');
                            
                            // SEGUNDA FILA: Parámetro medido (ancho completo)
                            $texto_parametro = 'Parámetro medido: ' . ($primer_dato['EAQpramtro_mddo'] ?? '');
                            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_ALT_ROW_BG);
                            $pdf->MultiCell($ancho_total, $altura_fila, $texto_parametro, 1, 'L', true, 1, '', '', true, 0, false, true, $altura_fila, 'M');
                            
                            $pdf->Ln(5);
                            
                            logError("📋 FTIR: Mostrando 4 campos para imagen $index_img de ID Lab: $id_lab_eaq", 'INFO');
                            
                            // ================================================================
                            // IMAGEN FTIR GRANDE (AJUSTADA PARA OCUPAR MÁS ESPACIO)
                            // ================================================================
                            $altura_imagen_ftir = 180; // Aumentado de 120 a 180 para ocupar más espacio
                            
                            // Verificar espacio
                            if ($pdf->GetY() + $altura_imagen_ftir > $pdf->getPageHeight() - PDFConfigOptimized::MARGIN_BOTTOM) {
                                $pdf->AddPage();
                            }
                            
                            $x_inicial = $pdf->GetX();
                            $y_inicial = $pdf->GetY();
                            
                            // Crear celda para imagen FTIR
                            $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
                            $pdf->Rect($x_inicial, $y_inicial, $ancho_total, $altura_imagen_ftir, 'D');
                            
                            try {
                                $ruta_imagen = $imagen_data['ruta_imagen'];
                                $info = @getimagesize($ruta_imagen);
                                
                                if ($info !== false) {
                                    $img_width = $info[0];
                                    $img_height = $info[1];
                                    
                                    // Área disponible (con márgenes reducidos para aprovechar más espacio)
                                    $area_w = $ancho_total - 6; // Reducido de 8 a 4
                                    $area_h = $altura_imagen_ftir - 6; // Reducido de 8 a 4
                                    
                                    // Calcular escala manteniendo proporción
                                    $escala_w = $area_w / $img_width;
                                    $escala_h = $area_h / $img_height;
                                    $escala = min($escala_w, $escala_h);
                                    
                                    $nueva_w = $img_width * $escala;
                                    $nueva_h = $img_height * $escala;
                                    
                                    // Centrar imagen
                                    $pos_x = $x_inicial + ($ancho_total - $nueva_w) / 2;
                                    $pos_y = $y_inicial + ($altura_imagen_ftir - $nueva_h) / 2;
                                    
                                    $pdf->Image($ruta_imagen, $pos_x, $pos_y, $nueva_w, $nueva_h);
                                    logError("✅ FTIR: Imagen $index_img insertada: {$imagen_data['nombre_original']}", 'INFO');
                                }
                            } catch (Exception $e) {
                                logError("❌ FTIR: Error insertando imagen $index_img: " . $e->getMessage(), 'ERROR');
                                $pdf->SetXY($x_inicial + 4, $y_inicial + 55);
                                $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE);
                                $pdf->SetTextColor(200, 0, 0);
                                $pdf->Cell($ancho_total - 8, 10, 'Error al cargar espectro FTIR', 0, 0, 'C');
                                $pdf->SetTextColor(0, 0, 0);
                            }
                            
                            // Posicionarse después de la imagen
                            $pdf->SetXY($x_inicial, $y_inicial + $altura_imagen_ftir);
                            $pdf->Ln(5);
                            
                            // ================================================================
                            // OBSERVACIÓN ESPECÍFICA PARA ESTA IMAGEN
                            // ================================================================
                            $observaciones_ftir = obtenerObservacionesPorIdLab($datos, 'EAQ', $id_lab_eaq, $index_img);
                            logError("📝 FTIR: Buscando observaciones para ID Lab '$id_lab_eaq', imagen índice $index_img", 'INFO');
                            
                            if (!empty($observaciones_ftir)) {
                                $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE);
                                $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
                                $pdf->Cell($ancho_total, 6, 'OBSERVACIONES IMAGEN FTIR', 1, 1, 'C', true);
                                
                                $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
                                $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
                                $pdf->MultiCell($ancho_total, 6, $observaciones_ftir, 1, 'L', true);
                                $pdf->Ln(5);
                                logError("✅ FTIR: Observaciones imagen $index_img mostradas: '$observaciones_ftir'", 'INFO');
                            } else {
                                logError("⚠️ FTIR: No hay observaciones para imagen $index_img de ID Lab $id_lab_eaq", 'WARNING');
                                $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE_SMALL);
                                $pdf->SetTextColor(150, 150, 150);
                                $pdf->Cell($ancho_total, 6, 'Sin observaciones para esta imagen', 0, 1, 'C');
                                $pdf->SetTextColor(0, 0, 0);
                                $pdf->Ln(3);
                            }
                        }
                    } else {
                        logError("❌ FTIR: No se encontraron imágenes para ID Lab $id_lab_eaq", 'WARNING');
                        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE);
                        $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 10, 'No se encontraron imágenes FTIR para este ID Lab', 0, 1, 'C');
                        $pdf->Ln(5);
                    }
                    
                    logError("📊 FTIR: Procesamiento completado para ID Lab $id_lab_eaq", 'INFO');
                }
            }
        } else {
            logError("❌ FTIR: No se encontraron ID Labs con datos EAQ", 'WARNING');
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE);
            $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 10, 'No se encontraron datos FTIR para mostrar', 0, 1, 'C');
            $pdf->Ln(5);
        }
        
    } else {
        // ================================================================
        // LÓGICA NORMAL (NO FTIR): Información del ítem + Tablas dinámicas
        // ================================================================
        logError("📊 GENERANDO FORMATO NORMAL (NO FTIR)", 'INFO');
        
        // Información del ítem (solo para NO FTIR)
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
            $parametro_limpio = trim($row['EAQpramtro_mddo'] ?? '');
            if (!empty($parametro_limpio) || !empty($row['EAQrsltds_obtnds'])) {
                $parametros_eaq[] = [
                    'row_data' => $row,
                    'parametro' => $parametro_limpio,
                    'resultado' => $row['EAQrsltds_obtnds'] ?? '',
                    'unidades' => $row['EAQunidades'] ?? '',
                    'incertidumbre' => $row['EAQincrtdmbrexpnauexspdd'] ?? '',
                    'metodo' => $row['EAQmtdo_ensyo'] ?? '',
                    'acreditado' => $row['EAQacrdtdo'] ?? ''
                ];
            }
        }
        
        if (!empty($parametros_eaq)) {
            $parametros_nombres = array_column($parametros_eaq, 'parametro');
            $parametros_nombres = array_filter($parametros_nombres); // Eliminar valores vacíos
            $parametros_nombres = array_unique($parametros_nombres); // Eliminar duplicados
            $parametros_nombres = array_values($parametros_nombres); // Reindexar
            
            logError("📊 Parámetros encontrados: [" . implode(', ', $parametros_nombres) . "]", 'INFO');
            
            if (!empty($parametros_nombres)) {
                // ================================================================
                // PRIMERA TABLA (máximo 8 parámetros)
                // ================================================================
                $parametros_tabla1 = array_slice($parametros_nombres, 0, 8);
                
                if (!empty($parametros_tabla1)) {
                    $anchos_tabla1 = PDFConfigOptimized::TABLE_COL_WIDTHS['eaq_elements'];
                    $ancho_total = array_sum($anchos_tabla1);
                    
                    // Encabezados dinámicos
                    $encabezados1 = array_merge(['Parámetro medido'], $parametros_tabla1);
                    
                    // Ajustar anchos si hay menos de 8 parámetros
                    $num_parametros = count($parametros_tabla1);
                    if ($num_parametros < 8) {
                        $anchos_tabla1 = array_slice($anchos_tabla1, 0, $num_parametros + 1); // +1 por la primera columna
                        $ancho_total = array_sum($anchos_tabla1);
                    }
                    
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
                        
                        crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_tabla1, false, false);
                    }
                    
                    // Imagen + observaciones después de la primera tabla
                    $id_lab_eaq = '';
                    foreach ($parametros_eaq as $param) {
                        $row = $param['row_data'];
                        if (!empty($row['EAQidlab'])) {
                            $id_lab_eaq = $row['EAQidlab'];
                            break;
                        }
                    }
                    
                    if (!empty($id_lab_eaq)) {
                        agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'EAQ', $id_lab_eaq, $datos, $ancho_total);
                    }
                }
                
                // ================================================================
                // SEGUNDA TABLA si hay más de 8 parámetros
                // ================================================================
                if (count($parametros_nombres) > 8) {
                    // Calcular cuántos parámetros van en la segunda tabla (máximo 5)
                    $parametros_restantes = count($parametros_nombres) - 8;
                    $parametros_tabla2_count = min($parametros_restantes, 5);
                    $parametros_tabla2 = array_slice($parametros_nombres, 8, $parametros_tabla2_count);
                    
                    if (!empty($parametros_tabla2)) {
                        $pdf->Ln(3);
                        
                        $anchos_tabla2 = PDFConfigOptimized::TABLE_COL_WIDTHS['eaq_additional'];
                        
                        // Ajustar anchos si hay menos de 5 parámetros en la segunda tabla
                        $num_parametros_tabla2 = count($parametros_tabla2);
                        if ($num_parametros_tabla2 < 5) {
                            $anchos_tabla2 = array_slice($anchos_tabla2, 0, $num_parametros_tabla2 + 1); // +1 por la primera columna
                        }
                        
                        $ancho_total = array_sum($anchos_tabla2);
                        
                        // Encabezados segunda tabla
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
                            
                            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_tabla2, false, false);
                        }
                        
                        // Imagen para segunda tabla también
                        if (!empty($id_lab_eaq)) {
                            agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'EAQ', $id_lab_eaq, $datos, $ancho_total);
                        }
                    }
                }
                
                // ================================================================
                // TERCERA TABLA si hay más de 13 parámetros (8+5)
                // ================================================================
                if (count($parametros_nombres) > 13) {
                    logError("⚠️ ADVERTENCIA: Se encontraron " . count($parametros_nombres) . " parámetros. Solo se procesarán los primeros 13.", 'WARNING');
                    // Nota: Si necesitas más tablas, puedes continuar el patrón aquí
                }
            }
        } else {
            logError("❌ NO FTIR: No se encontraron parámetros EAQ válidos", 'WARNING');
            $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'I', PDFConfigOptimized::FONT_SIZE);
            $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 10, 'No se encontraron parámetros para mostrar en el análisis químico', 0, 1, 'C');
            $pdf->Ln(5);
        }
    }
    
    // ============================================================================
    // OBSERVACIONES LABORATORIO Y CLIENTE (SIEMPRE AL FINAL, FTIR Y NO FTIR)
    // ============================================================================
    agregarObservaciones($pdf, $primer_registro, 'EAQ');
}

// ============================================================================
// ENSAYO STEM - METALOGRÁFICO
// ============================================================================
function generarEnsayoSTEMConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // USAR EL TIPO DE ENSAYO DE LA BD
    $tipo_ensayo_bd = $primer_registro['tipo_ensayo_metalografico'] ?? 'METALOGRÁFICO - EVALUACIÓN MICROESTRUCTURAL';
    $titulo_ensayo = "ENSAYO: " . $tipo_ensayo_bd;
    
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
    
    crearSeccionDatosOptimizada($pdf, $titulo_ensayo, $datos_basicos);
    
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
        
        foreach ($datos_resultados as $index => $resultado) {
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
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_reem, false, false);
            
            $id_labstem = $resultado['REEMidlab'] ?? '';
            if (!empty($id_labstem)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'STEM', $id_labstem, $datos, $ancho_total, $index);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'STEM');
}

// ============================================================================
// ENSAYO STED - DENSIDAD
// ============================================================================
function generarEnsayoSTEDConImagenes($pdf, $datos, $conn, $cotizacion) {
    $primer_registro = $datos[0];
    
    // USAR EL TIPO DE ENSAYO DE LA BD
    $tipo_ensayo_bd = $primer_registro['tipo_ensayo_densidad'] ?? 'DENSIDAD';
    $titulo_ensayo = "ENSAYO: " . $tipo_ensayo_bd;
    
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
    
    crearSeccionDatosOptimizada($pdf, $titulo_ensayo, $datos_basicos);
    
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
        
        foreach ($datos_resultados as $index => $resultado) {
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
            
            crearFilaTablaOptimizada($pdf, $fila_datos, $anchos_red, false, false);
            
            $id_labSTED = $resultado['REDidlab'] ?? '';
            if (!empty($id_labSTED)) {
                agregarFilaImagenObservaciones($pdf, $conn, $cotizacion, 'STED', $id_labSTED, $datos, $ancho_total, $index);
            }
        }
    }
    
    agregarObservaciones($pdf, $primer_registro, 'STED');
}

function generarObservacionesGeneralesOptimizado($pdf, $datos) {
    $primer_registro = $datos[0];
    
    $pdf->AddPage();
    
    // Observaciones generales (sin cambios)
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 8, 'OBSERVACIONES GENERALES', 1, 1, 'C', true);
    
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
    
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_WHITE_BG);
    $pdf->MultiCell(PDFConfigOptimized::WORK_WIDTH, 4, $observaciones_template, 1, 'L', true);
    
    $pdf->Ln(10);
    
    // ============================================================================
    // AUTORIZA EMISIÓN CORREGIDA (ALINEADA A LA IZQUIERDA + LÍNEA DE FIRMA)
    // ============================================================================
    
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
    $pdf->SetFillColor(...PDFConfigOptimized::COLOR_HEADER_BG);
    $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 8, 'AUTORIZA EMISIÓN DEL INFORME', 1, 1, 'C', true);
    
    $pdf->Ln(5);
    
    $nombre_autoriza = 'MAURO ENRIQUE HERNÁNDEZ CASTILLO';
    $cargo_autoriza = 'COORDINADOR TÉCNICO LABORATORIOS';

    // Buscar en el último registro (igual que version/vigencia)
    if (!empty($datos)) {
        $ultimo_registro = end($datos);
        
        logError("🔍 Autoriza - Buscando datos en último registro...", 'INFO');
        
        // Buscar nombre_autoriza
        if (isset($ultimo_registro['nombre_autoriza']) && !empty(trim($ultimo_registro['nombre_autoriza']))) {
            $nombre_autoriza = trim($ultimo_registro['nombre_autoriza']);
            logError("✅ Autoriza - Nombre encontrado: '$nombre_autoriza'", 'INFO');
        } else {
            logError("⚠️ Autoriza - Nombre no encontrado, usando por defecto", 'WARNING');
        }
        
        // Buscar cargo_autoriza
        if (isset($ultimo_registro['cargo_autoriza']) && !empty(trim($ultimo_registro['cargo_autoriza']))) {
            $cargo_autoriza = trim($ultimo_registro['cargo_autoriza']);
            logError("✅ Autoriza - Cargo encontrado: '$cargo_autoriza'", 'INFO');
        } else {
            logError("⚠️ Autoriza - Cargo no encontrado, usando por defecto", 'WARNING');
        }
        
        // Si no están en el último, buscar en todos (fallback)
        if ($nombre_autoriza === 'MAURO ENRIQUE HERNÁNDEZ CASTILLO' || $cargo_autoriza === 'COORDINADOR TÉCNICO LABORATORIOS') {
            logError("🔍 Autoriza - Buscando en TODOS los registros...", 'INFO');
            
            foreach ($datos as $index => $registro) {
                // Buscar nombre si aún no lo tenemos
                if ($nombre_autoriza === 'MAURO ENRIQUE HERNÁNDEZ CASTILLO' && 
                    isset($registro['nombre_autoriza']) && !empty(trim($registro['nombre_autoriza']))) {
                    $nombre_autoriza = trim($registro['nombre_autoriza']);
                    logError("✅ Autoriza - Nombre encontrado en registro $index: '$nombre_autoriza'", 'INFO');
                }
                
                // Buscar cargo si aún no lo tenemos
                if ($cargo_autoriza === 'COORDINADOR TÉCNICO LABORATORIOS' && 
                    isset($registro['cargo_autoriza']) && !empty(trim($registro['cargo_autoriza']))) {
                    $cargo_autoriza = trim($registro['cargo_autoriza']);
                    logError("✅ Autoriza - Cargo encontrado en registro $index: '$cargo_autoriza'", 'INFO');
                }
                
                // Si ya encontramos ambos, salir del bucle
                if ($nombre_autoriza !== 'MAURO ENRIQUE HERNÁNDEZ CASTILLO' && 
                    $cargo_autoriza !== 'COORDINADOR TÉCNICO LABORATORIOS') {
                    break;
                }
            }
        }
    }

    logError("📄 Autoriza - Valores finales: Nombre='$nombre_autoriza', Cargo='$cargo_autoriza'", 'INFO');
    
    // ============================================================================
    // GENERAR SECCIÓN CON DATOS DINÁMICOS
    // ============================================================================
    
     // Texto pequeño "Firma" (arriba)
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE_SMALL);
    $pdf->Cell(0, 4, 'Firma', 0, 1, 'L');
    
    // SEPARACIÓN ENTRE EL TEXTO "Firma" Y LA LÍNEA
    $pdf->Ln(12); // Espacio entre el texto "Firma" y la línea
    
    // Línea para firma (ahora separada del texto)
    $pdf->Line(PDFConfigOptimized::MARGIN_LEFT, $pdf->GetY(), PDFConfigOptimized::MARGIN_LEFT + 80, $pdf->GetY());
    $pdf->Ln(5); // Espacio después de la línea
    
    // Datos alineados a la izquierda (resto del código igual)
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, '', PDFConfigOptimized::FONT_SIZE);
    
    $pdf->Cell(0, 5, $nombre_autoriza, 0, 1, 'L');           
    $pdf->Cell(0, 5, $cargo_autoriza, 0, 1, 'L');            
    $pdf->Cell(0, 5, 'CENTRO DE MATERIALES Y ENSAYOS', 0, 1, 'L');
    $pdf->Cell(0, 5, 'REGIONAL DISTRITO CAPITAL.', 0, 1, 'L');
    $pdf->Cell(0, 5, 'SENA', 0, 1, 'L');
    $pdf->Cell(0, 5, 'Avenida 30 No. 17B-25 Sur.', 0, 1, 'L');
    $pdf->Cell(0, 5, '596 00 50 Ext. 14924.', 0, 1, 'L');
    $pdf->Cell(0, 5, 'Bogotá D.C., Colombia', 0, 1, 'L');
    $pdf->Cell(0, 5, 'NIT 899 999034-1', 0, 1, 'L');
    
    $pdf->Ln(8);
    
    // FINAL DEL INFORME (sin cambios)
    $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_HEADER);
    $pdf->Cell(0, 8, 'FINAL DEL INFORME', 0, 1, 'C');
}

// ============================================================================
// FUNCIÓN PRINCIPAL
// ============================================================================
try {
    $datos = obtenerDatosPorCotizacion($conn, $cotizacion);
    debugCamposFooter($datos);
    debugVersionVigenciaEspecifico($datos, $cotizacion);  // ← NUEVA
    verificarCamposEnBD($conn, $cotizacion);              // ← NUEVA
    
    if (empty($datos)) {
        throw new Exception("No se encontraron datos para la cotización: $cotizacion");
    }
    
    $acreditado = esAcreditado($conn, $cotizacion);
    debugAcreditacionEspecifico($conn, $cotizacion);
    debugAcreditacionCompleto($conn, $cotizacion);
    $ensayos_activos = detectarEnsayosActivos($datos);
    
    if ($debug_mode > 0) {
        echo "<h2>DEBUG MODE - Cotización: $cotizacion</h2>";
        echo "<h4>Total de registros: " . count($datos) . "</h4>";
        echo "<h4>Es acreditado: " . ($acreditado ? 'SÍ' : 'NO') . "</h4>";
        echo "<h4>Ensayos detectados:</h4><ul>";
        foreach ($ensayos_activos as $tipo => $activo) {
            echo "<li>$tipo: " . ($activo ? 'SÍ' : 'NO') . "</li>";
        }
        echo "</ul>";
        
        // Mostrar tipos de ensayo de la BD
        $primer_registro = $datos[0];
        echo "<h4>Tipos de ensayo desde BD:</h4><ul>";
        echo "<li>ETT: " . ($primer_registro['tipo_ensayo_traccion_tension'] ?? 'No definido') . "</li>";
        echo "<li>EDD: " . ($primer_registro['tipo_ensayo_dureza_HRBW'] ?? 'No definido') . "</li>";
        echo "<li>EAQ: " . ($primer_registro['tipo_ensayo_analisis_quimico'] ?? 'No definido') . "</li>";
        echo "<li>STEM: " . ($primer_registro['tipo_ensayo_metalografico'] ?? 'No definido') . "</li>";
        echo "<li>STED: " . ($primer_registro['tipo_ensayo_densidad'] ?? 'No definido') . "</li>";
        echo "</ul>";
        
        // NUEVA: Debug FTIR DETALLADO
        $tipo_quimico = $primer_registro['tipo_ensayo_analisis_quimico'] ?? '';
        $es_ftir_debug = (stripos($tipo_quimico, 'FTIR') !== false || 
                         stripos($tipo_quimico, 'INFRARROJO') !== false ||
                         stripos($tipo_quimico, 'ESPECTROFOTOMETRÍA') !== false ||
                         $tipo_quimico === 'ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS');
        echo "<h4>🔬 Debug FTIR DETALLADO:</h4>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr style='background: #ddd; font-weight: bold;'>";
        echo "<th>Campo</th><th>Valor</th><th>Resultado</th>";
        echo "</tr>";
        echo "<tr><td>tipo_ensayo_analisis_quimico</td><td>'$tipo_quimico'</td><td>Campo leído de BD</td></tr>";
        echo "<tr><td>stripos FTIR</td><td>" . (stripos($tipo_quimico, 'FTIR') !== false ? 'TRUE' : 'FALSE') . "</td><td>Busca 'FTIR'</td></tr>";
        echo "<tr><td>stripos INFRARROJO</td><td>" . (stripos($tipo_quimico, 'INFRARROJO') !== false ? 'TRUE' : 'FALSE') . "</td><td>Busca 'INFRARROJO'</td></tr>";
        echo "<tr><td>stripos ESPECTROFOTOMETRÍA</td><td>" . (stripos($tipo_quimico, 'ESPECTROFOTOMETRÍA') !== false ? 'TRUE' : 'FALSE') . "</td><td>Busca 'ESPECTROFOTOMETRÍA'</td></tr>";
        echo "<tr style='background: " . ($es_ftir_debug ? '#90EE90' : '#FFB6C1') . "; font-weight: bold;'>";
        echo "<td>RESULTADO FINAL</td><td>" . ($es_ftir_debug ? 'ES FTIR' : 'NO ES FTIR') . "</td><td>Determina formato</td></tr>";
        echo "</table>";
        
        // Debug de parámetros EAQ
        echo "<h4>📊 Debug Parámetros EAQ:</h4>";
        $parametros_debug = [];
        foreach ($datos as $index => $row) {
            if (!empty($row['EAQpramtro_mddo']) || !empty($row['EAQrsltds_obtnds'])) {
                $parametros_debug[] = [
                    'fila' => $index,
                    'id_lab' => $row['EAQidlab'] ?? '',
                    'parametro' => $row['EAQpramtro_mddo'] ?? '',
                    'resultado' => $row['EAQrsltds_obtnds'] ?? '',
                    'observaciones' => $row['EAQobservacionesimg'] ?? ''
                ];
            }
        }
        
        if (!empty($parametros_debug)) {
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr style='background: #ddd; font-weight: bold;'>";
            echo "<th>Fila</th><th>ID Lab</th><th>Parámetro</th><th>Resultado</th><th>Observaciones</th>";
            echo "</tr>";
            foreach ($parametros_debug as $param) {
                echo "<tr>";
                echo "<td>{$param['fila']}</td>";
                echo "<td>{$param['id_lab']}</td>";
                echo "<td>{$param['parametro']}</td>";
                echo "<td>{$param['resultado']}</td>";
                echo "<td>{$param['observaciones']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>❌ No se encontraron parámetros EAQ en los datos</p>";
        }
        
        // Debug de imágenes EAQ/FTIR
        echo "<h4>🖼️ Debug Imágenes EAQ:</h4>";
        $sql_debug = "SELECT * FROM imagenes WHERE cotizacion = ? AND tipo_ensayo = 'EAQ' AND activo = 1 ORDER BY orden ASC";
        $stmt_debug = $conn->prepare($sql_debug);
        $stmt_debug->bind_param("s", $cotizacion);
        $stmt_debug->execute();
        $result_debug = $stmt_debug->get_result();
        
        if ($result_debug->num_rows > 0) {
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr style='background: #ddd; font-weight: bold;'>";
            echo "<th>ID</th><th>ID Informe</th><th>Nombre Original</th><th>Ruta</th><th>Existe</th>";
            echo "</tr>";
            while ($img_row = $result_debug->fetch_assoc()) {
                $existe = file_exists($img_row['ruta_imagen']) ? 'SÍ' : 'NO';
                $color = $existe === 'SÍ' ? '#90EE90' : '#FFB6C1';
                echo "<tr style='background: $color;'>";
                echo "<td>{$img_row['id']}</td>";
                echo "<td>{$img_row['id_informe']}</td>";
                echo "<td>{$img_row['nombre_original']}</td>";
                echo "<td>{$img_row['ruta_imagen']}</td>";
                echo "<td>$existe</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>❌ No se encontraron imágenes EAQ en la tabla imagenes</p>";
        }
        
        // NUEVA: Debug completo de observaciones
        debugearDatosObservaciones($datos, $cotizacion);
        
        echo "<h4>Revisar archivo de log para detalles completos: logs/pdf_generator.log</h4>";
        
        // NUEVA: Mostrar muestra de datos en pantalla también
        echo "<h4>Muestra de datos de observaciones (primeras 3 filas):</h4>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr style='background: #ddd; font-weight: bold;'>";
        echo "<th>Fila</th><th>RDEidlab</th><th>RDEobservacionesimg</th><th>EAQidlab</th><th>EAQobservacionesimg</th>";
        echo "</tr>";
        
        for ($i = 0; $i < min(3, count($datos)); $i++) {
            $row = $datos[$i];
            echo "<tr>";
            echo "<td>$i</td>";
            echo "<td>" . ($row['RDEidlab'] ?? '(vacío)') . "</td>";
            echo "<td>" . ($row['RDEobservacionesimg'] ?? '(vacío)') . "</td>";
            echo "<td>" . ($row['EAQidlab'] ?? '(vacío)') . "</td>";
            echo "<td>" . ($row['EAQobservacionesimg'] ?? '(vacío)') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        exit();
    }
    
    $pdf = new InformePDFOptimizado();
    $pdf->setCotizacion($cotizacion);
    $pdf->setDatosCliente($datos);
    $pdf->setEsAcreditado($acreditado);
    
    $pdf->SetCreator('Sistema SENA Completo');
    $pdf->SetAuthor('Centro de Materiales y Ensayos');
    $pdf->SetTitle('Informe de Resultados - ' . $cotizacion);
    
    $pdf->AddPage();
    
    if (!empty($ensayos_activos)) {
        generarDatosClienteOptimizado($pdf, $datos);
        
        foreach ($ensayos_activos as $tipo_ensayo => $activo) {
            if ($activo) {
                logError("Generando ensayo $tipo_ensayo", 'INFO');
                
                switch ($tipo_ensayo) {
                    case 'ETT':
                        generarEnsayoETTConImagenes($pdf, $datos, $conn, $cotizacion);
                        break;
                    case 'BLOQ':
                        generarEnsayoBLOQConImagenes($pdf, $datos, $conn, $cotizacion);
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
        
        generarObservacionesGeneralesOptimizado($pdf, $datos);
    } else {
        $pdf->SetFont(PDFConfigOptimized::FONT_FAMILY, 'B', PDFConfigOptimized::FONT_SIZE_LARGE);
        $pdf->Cell(PDFConfigOptimized::WORK_WIDTH, 20, 'NO SE ENCONTRARON ENSAYOS PARA ESTA COTIZACIÓN', 0, 1, 'C');
    }
    
    $nombreArchivo = 'Informe_' . $cotizacion . '_' . date('Y-m-d_H-i-s') . '.pdf';
    
    // ============================================================================
    // LÓGICA CORREGIDA PARA DESCARGA VS VISUALIZACIÓN (SIMPLIFICADA)
    // ============================================================================
    if ($download) {
        // DESCARGA DIRECTA - Sin manipulación del buffer
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $pdf->Output($nombreArchivo, 'D'); // 'D' = Download (descarga directa)
        
    } else {
        // VISUALIZACIÓN EN EL NAVEGADOR
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nombreArchivo . '"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        
        $pdf->Output($nombreArchivo, 'I'); // 'I' = Inline (ver en navegador)
    }
    
    // Cerrar conexión y terminar script limpiamente
    $conn->close();
    exit(); // Asegurar que no hay salida adicional
    
} catch (Exception $e) {
    // Limpiar output buffer si hay error
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    logError("Error generando PDF: " . $e->getMessage(), 'ERROR');
    
    // Error handler
    header('Content-Type: text/html; charset=utf-8');
    die("
    <div style='font-family: Arial; padding: 20px; border: 1px solid #ff0000; background: #ffe6e6; margin: 20px;'>
        <h2 style='color: #cc0000;'>Error en la Generación del PDF</h2>
        <p><strong>Cotización:</strong> $cotizacion</p>
        <p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
        <p><a href='javascript:history.back()'>← Volver</a></p>
    </div>
    ");
}
$conn->close();
// FIN DEL ARCHIVO - Sin espacios en blanco después del ?>
?>