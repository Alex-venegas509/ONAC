<?php
/**
 * DIAGNÓSTICO DEL FORMULARIO DE IMÁGENES
 * Ejecutar esto para entender cómo se guardan las imágenes
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";  
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
$cotizacion = 'CME-25-001';

echo "<h1>🔍 Diagnóstico de Asociación de Imágenes</h1>";
echo "<p><strong>Cotización:</strong> $cotizacion</p>";

// 1. VER DATOS ACTUALES EN IMAGENES
echo "<h2>1. 📊 Imágenes en Base de Datos:</h2>";
$sql = "SELECT id, cotizacion, tipo_ensayo, ruta_imagen, nombre_original, id_informe, orden 
        FROM imagenes 
        WHERE cotizacion = ? 
        ORDER BY tipo_ensayo, id_informe, orden";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $cotizacion);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th>ID</th><th>Tipo</th><th>ID Informe</th><th>Nombre Archivo</th><th>Orden</th><th>Ruta</th>";
    echo "</tr>";
    
    $imagenes_por_tipo = [];
    
    while($row = $result->fetch_assoc()) {
        $imagenes_por_tipo[$row['tipo_ensayo']][] = $row;
        
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td><strong>{$row['tipo_ensayo']}</strong></td>";
        echo "<td>{$row['id_informe']}</td>";
        echo "<td>{$row['nombre_original']}</td>";
        echo "<td>{$row['orden']}</td>";
        echo "<td style='font-size: 10px;'>{$row['ruta_imagen']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Resumen por tipo
    echo "<h3>📈 Resumen por tipo:</h3>";
    foreach ($imagenes_por_tipo as $tipo => $imgs) {
        echo "<p><strong>$tipo:</strong> " . count($imgs) . " imagen(es)</p>";
        foreach ($imgs as $img) {
            echo "<p style='margin-left: 20px; font-size: 12px;'>→ ID Informe: {$img['id_informe']} | {$img['nombre_original']}</p>";
        }
    }
}

// 2. VER DATOS EN F055 PARA ENTENDER ID LABS
echo "<h2>2. 🧪 ID Labs en F055:</h2>";
$sql = "SELECT id, 
        DIEidlab, RDEidlab, REDEidlab, EAQidlab, REEMidlab, REDidlab,
        RDEobservacionesimg, REDEobservacionesimg, EAQobservacionesimg, REEMobservacionesimg, REDobservacionesimg
        FROM f055 
        WHERE cotizacion = ? 
        ORDER BY id";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $cotizacion);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th>Fila</th><th>DIE</th><th>RDE</th><th>REDE</th><th>EAQ</th><th>REEM</th><th>RED</th><th>Obs ETT</th><th>Obs EDD</th>";
    echo "</tr>";
    
    $filas_con_datos = [];
    
    while($row = $result->fetch_assoc()) {
        // Determinar qué tipos de ensayo tienen datos en esta fila
        $tipos_en_fila = [];
        if (!empty($row['RDEidlab'])) $tipos_en_fila[] = 'ETT';
        if (!empty($row['REDEidlab'])) $tipos_en_fila[] = 'EDD';
        if (!empty($row['EAQidlab'])) $tipos_en_fila[] = 'EAQ';
        if (!empty($row['REEMidlab'])) $tipos_en_fila[] = 'STEM';
        if (!empty($row['REDidlab'])) $tipos_en_fila[] = 'STED';
        
        if (!empty($tipos_en_fila)) {
            $filas_con_datos[] = [
                'fila' => $row['id'],
                'tipos' => $tipos_en_fila,
                'ids' => [
                    'ETT' => $row['RDEidlab'],
                    'EDD' => $row['REDEidlab'], 
                    'EAQ' => $row['EAQidlab'],
                    'STEM' => $row['REEMidlab'],
                    'STED' => $row['REDidlab']
                ],
                'observaciones' => [
                    'ETT' => $row['RDEobservacionesimg'],
                    'EDD' => $row['REDEobservacionesimg']
                ]
            ];
        }
        
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>" . ($row['DIEidlab'] ?: '-') . "</td>";
        echo "<td>" . ($row['RDEidlab'] ?: '-') . "</td>";
        echo "<td>" . ($row['REDEidlab'] ?: '-') . "</td>";
        echo "<td>" . ($row['EAQidlab'] ?: '-') . "</td>";
        echo "<td>" . ($row['REEMidlab'] ?: '-') . "</td>";
        echo "<td>" . ($row['REDidlab'] ?: '-') . "</td>";
        echo "<td style='font-size: 10px;'>" . (substr($row['RDEobservacionesimg'] ?: '', 0, 20)) . "</td>";
        echo "<td style='font-size: 10px;'>" . (substr($row['REDEobservacionesimg'] ?: '', 0, 20)) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// 3. ANÁLISIS DE ASOCIACIÓN
echo "<h2>3. 🔄 Análisis de Asociación Actual:</h2>";

if (!empty($filas_con_datos)) {
    foreach ($filas_con_datos as $fila_data) {
        echo "<h4>Fila {$fila_data['fila']}:</h4>";
        
        foreach ($fila_data['tipos'] as $tipo) {
            $id_lab = $fila_data['ids'][$tipo];
            if (!empty($id_lab)) {
                echo "<p><strong>$tipo - ID Lab: $id_lab</strong></p>";
                
                // Buscar imágenes para este tipo e ID
                $sql_img = "SELECT id, ruta_imagen, nombre_original 
                           FROM imagenes 
                           WHERE cotizacion = ? AND tipo_ensayo = ? AND id_informe = ?";
                $stmt_img = $conn->prepare($sql_img);
                $stmt_img->bind_param("sss", $cotizacion, $tipo, $id_lab);
                $stmt_img->execute();
                $result_img = $stmt_img->get_result();
                
                if ($result_img->num_rows > 0) {
                    while ($img = $result_img->fetch_assoc()) {
                        $existe = file_exists($img['ruta_imagen']) ? '✅' : '❌';
                        echo "<p style='margin-left: 20px; color: " . ($existe == '✅' ? 'green' : 'red') . ";'>
                              $existe Imagen: {$img['nombre_original']}</p>";
                    }
                } else {
                    echo "<p style='margin-left: 20px; color: orange;'>⚠️ No hay imagen específica para este ID Lab</p>";
                    
                    // Buscar imagen genérica del tipo
                    $sql_generic = "SELECT id, ruta_imagen, nombre_original 
                                   FROM imagenes 
                                   WHERE cotizacion = ? AND tipo_ensayo = ? 
                                   ORDER BY orden LIMIT 1";
                    $stmt_generic = $conn->prepare($sql_generic);
                    $stmt_generic->bind_param("ss", $cotizacion, $tipo);
                    $stmt_generic->execute();
                    $result_generic = $stmt_generic->get_result();
                    
                    if ($result_generic->num_rows > 0) {
                        $img_generic = $result_generic->fetch_assoc();
                        echo "<p style='margin-left: 40px; color: blue;'>🔄 Usaría imagen genérica: {$img_generic['nombre_original']}</p>";
                    }
                }
            }
        }
        echo "<hr>";
    }
}

// 4. RECOMENDACIONES
echo "<h2>4. 💡 Problema Identificado:</h2>";

echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
echo "<h3>🔍 Lo que está pasando:</h3>";
echo "<ol>";
echo "<li><strong>Imagen duplicada:</strong> La función se llama varias veces para el mismo tipo de ensayo</li>";
echo "<li><strong>Imagen incorrecta:</strong> La búsqueda no encuentra la imagen específica para cada ID Lab</li>";
echo "</ol>";

echo "<h3>📋 Información que necesito de tu formulario:</h3>";
echo "<ol>";
echo "<li><strong>¿Cómo asocias cada imagen con un ID Lab específico?</strong></li>";
echo "<li><strong>¿El campo 'id_informe' en la tabla imagenes corresponde al ID Lab?</strong></li>";
echo "<li><strong>¿Puedes mostrarme el código PHP donde guardas las imágenes?</strong></li>";
echo "<li><strong>¿Cada fila de resultado debería tener su propia imagen única?</strong></li>";
echo "</ol>";
echo "</div>";

$conn->close();

echo "<style>
table { border-collapse: collapse; width: 100%; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
</style>";
?>