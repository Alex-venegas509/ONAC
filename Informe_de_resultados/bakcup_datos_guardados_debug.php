<?php
session_start();

// Verificar sesión
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit();
}

// Conexión a la base de datos
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("La conexión a la base de datos falló: " . $conn->connect_error);
}
// Verificar tabla antes de procesar imágenes
verificarTablaImagenes($conn);

// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar que se haya enviado información mediante POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Acceso no válido. Debe enviar datos desde el formulario.";
    header("Location: index.php");
    exit();
}
// para debugging quitar en produccion.
echo "<h3>🔍 DEBUG FINAL</h3>";
echo "<h4>ARCHIVOS ETT RECIBIDOS:</h4>";
foreach ($_FILES as $name => $file) {
    if (strpos($name, 'ETT_imagen_') === 0) {
        $status = ($file['error'] === 0 && $file['size'] > 0) ? '✅' : '❌';
        echo "$status $name: {$file['name']} ({$file['size']} bytes, error: {$file['error']})<br>";
    }
}

echo "<h4>OBSERVACIONES RDE RECIBIDAS:</h4>";
if (isset($_POST['RDEobservacionesimg']) && is_array($_POST['RDEobservacionesimg'])) {
    foreach ($_POST['RDEobservacionesimg'] as $i => $obs) {
        $status = !empty(trim($obs)) ? '✅' : '❌';
        echo "$status Fila $i: \"$obs\"<br>";
    }
} else {
    echo "❌ No se recibieron observaciones RDE<br>";
}
echo "<hr>";
// Función para optimizar imágenes (estaba en tu código original pero faltaba aquí)
function optimizarImagen($filepath, $mimeType, $quality = 85) {
    try {
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($filepath);
                if ($image) {
                    imagejpeg($image, $filepath, $quality);
                    imagedestroy($image);
                }
                break;
                
            case 'image/png':
                $image = imagecreatefrompng($filepath);
                if ($image) {
                    imagepng($image, $filepath, 6);
                    imagedestroy($image);
                }
                break;
        }
    } catch (Exception $e) {
        error_log('Error optimizando imagen: ' . $e->getMessage());
    }
}

// Función faltante para asociar imágenes normales (de tu código original)
function asociarImagenesConEnsayo($conn, $id_informe, $ensayoId) {
    try {
        // Actualizar el campo id_ensayo en las imágenes que coincidan con el id_informe
        $stmt = $conn->prepare("UPDATE imagenes SET id_ensayo = ? WHERE id_informe = ? AND id_ensayo IS NULL");
        $stmt->bind_param("is", $ensayoId, $id_informe);
        
        if ($stmt->execute()) {
            $filasAfectadas = $stmt->affected_rows;
            echo "✓ $filasAfectadas imágenes normales asociadas al ensayo ID: $ensayoId<br>";
            return $filasAfectadas;
        } else {
            echo "❌ Error asociando imágenes normales: " . $stmt->error . "<br>";
            return 0;
        }
    } catch (Exception $e) {
        echo "❌ Error en asociarImagenesConEnsayo: " . $e->getMessage() . "<br>";
        return 0;
    }
}

// DEBUGGING: Función para mostrar datos enviados
function debugearDatosEnviados() {
    echo "<h3>🔍 DEBUG - DATOS ENVIADOS</h3>";
    
    echo "<h4>FILES POR TIPO DE ENSAYO:</h4>";
    $ensayos = ['ETT', 'EDD', 'EAQ', 'STEM', 'STED'];
    
    foreach ($ensayos as $ensayo) {
        echo "<strong>$ensayo:</strong><br>";
        $contador = 0;
        foreach ($_FILES as $name => $file) {
            if (strpos($name, $ensayo . '_imagen_') === 0) {
                $status = ($file['error'] === 0 && $file['size'] > 0) ? '✅' : '❌';
                echo "&nbsp;&nbsp;$status $name: {$file['name']} ({$file['size']} bytes, error: {$file['error']})<br>";
                $contador++;
            }
        }
        if ($contador === 0) {
            echo "&nbsp;&nbsp;❌ No se encontraron archivos<br>";
        }
        echo "<br>";
    }
    
    echo "<h4>CAMPOS ID LAB POR ENSAYO:</h4>";
    $camposIdLab = [
        'ETT' => 'RDEidlab',
        'EDD' => 'REDEidlab', 
        'EAQ' => 'EAQidlab',
        'STEM' => 'REEMidlab',
        'STED' => 'REDidlab'
    ];
    
    foreach ($camposIdLab as $ensayo => $campo) {
        $valores = $_POST[$campo] ?? [];
        if (is_array($valores)) {
            $valoresNoVacios = array_filter($valores, function($val) {
                return !empty(trim($val));
            });
            $count = count($valoresNoVacios);
            $status = $count > 0 ? '✅' : '❌';
            echo "$status $ensayo ($campo): $count valores - [" . implode(', ', $valoresNoVacios) . "]<br>";
        } else {
            echo "❌ $ensayo ($campo): No es array<br>";
        }
    }
    echo "<hr>";
}

// DEBUGGING: Llamar al inicio
debugearDatosEnviados();

// ============================================================================
// FUNCIÓN CORREGIDA PARA PROCESAR IMÁGENES
// ============================================================================
function procesarImagenesResultadosTablaNueva($conn, $cotizacion) {
    $imagenesGuardadas = [];
    $uploadBaseDir = '../informe_de_resultados/uploads/ensayos/';
    
    // Mapeo de grupos a carpetas
    $ensayoFolders = [
        'ETT' => 'traccion',
        'EDD' => 'dureza', 
        'EAQ' => 'quimico',
        'STEM' => 'metalografico',
        'STED' => 'densidad'
    ];
    
    // Mapeo de tipos de ensayo a campos de ID Lab
    $camposIdLab = [
        'ETT' => 'RDEidlab',      // ETT usa RDE
        'EDD' => 'REDEidlab',     // EDD usa REDE
        'EAQ' => 'EAQidlab',      // EAQ usa EAQ
        'STEM' => 'REEMidlab',    // STEM usa REEM
        'STED' => 'REDidlab'      // STED usa RED
    ];
    
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    
    echo "<h4>PROCESANDO IMÁGENES DE RESULTADOS - COTIZACIÓN: $cotizacion</h4>";
    
    // Buscar archivos con patrón [TIPO]_imagen_[index] 
    foreach ($_FILES as $fileName => $file) {
        // Buscar archivos que sigan el patrón: ETT_imagen_0, EDD_imagen_1, etc.
        if (preg_match('/^(ETT|EDD|EAQ|STEM|STED)_imagen_(\d+)$/', $fileName, $matches)) {
            
            $grupoEnsayo = $matches[1]; // ETT, EDD, etc.
            $filaIndex = intval($matches[2]); // 0, 1, 2, etc.
            
            echo "<strong>Verificando $fileName (Grupo: $grupoEnsayo, Fila: $filaIndex):</strong><br>";
            
            // SKIP archivos vacíos
            if ($file['error'] === UPLOAD_ERR_NO_FILE || $file['error'] === 4) {
                echo "⚠️ Archivo no enviado (input vacío) - saltando<br><br>";
                continue;
            }
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                echo "❌ Error en upload (código: " . $file['error'] . ")<br><br>";
                continue;
            }
            
            if (empty($file['name']) || $file['size'] === 0) {
                echo "❌ Archivo vacío - saltando<br><br>";
                continue;
            }
            
            try {
                // Obtener el campo correcto de ID Lab según el tipo de ensayo
                $campoIdLab = $camposIdLab[$grupoEnsayo];
                $idsLab = $_POST[$campoIdLab] ?? [];
                
                echo "- Campo ID Lab: $campoIdLab<br>";
                
                // Obtener el ID Lab correspondiente a esta fila
                $idLab = isset($idsLab[$filaIndex]) ? trim($idsLab[$filaIndex]) : '';
                
                if (empty($idLab)) {
                    echo "❌ No se encontró ID Lab para la fila $filaIndex en campo $campoIdLab<br><br>";
                    continue;
                }
                
                echo "- ID Lab: $idLab<br>";
                echo "- Grupo: $grupoEnsayo<br>";
                echo "- Fila: $filaIndex<br>";
                echo "- Archivo: {$file['name']} ({$file['size']} bytes)<br>";
                
                // Validar tipo
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                
                echo "- MIME type: $mimeType<br>";
                
                if (!in_array($mimeType, $allowedTypes)) {
                    throw new Exception("Tipo de archivo no permitido para $fileName");
                }
                
                if ($file['size'] > $maxFileSize) {
                    throw new Exception("Archivo muy grande para $fileName");
                }
                
                // Crear directorio específico del ensayo
                $targetDir = $uploadBaseDir . $ensayoFolders[$grupoEnsayo] . '/';
                if (!file_exists($targetDir)) {
                    echo "- Creando directorio: $targetDir<br>";
                    mkdir($targetDir, 0755, true);
                }
                
                // Generar nombre: COTIZACION_IDLAB_GRUPO_TIMESTAMP.extension
                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $timestamp = time();
                $newFileName = $cotizacion . '_' . $idLab . '_' . $grupoEnsayo . '_' . $timestamp . '.' . $extension;
                $targetPath = $targetDir . $newFileName;
                
                echo "- Ruta destino: $targetPath<br>";
                
                // Mover archivo
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    echo "✅ Archivo movido exitosamente<br>";
                    
                    optimizarImagen($targetPath, $mimeType);
                    
                    // ============================================================================
                    // SOLUCIÓN PARA ORDEN DINÁMICO - VARIAS OPCIONES
                    // ============================================================================
                    echo "- Intentando guardar en BD...<br>";
                    
                    // Preparar datos para inserción
                    $tamaño = intval($file['size']);
                    $activo = 1;
                    
                    // ✅ OPCIÓN 1: ORDEN ROTATIVO (1, 2, 3, 1, 2, 3, ...)
                    $orden = (($filaIndex % 3) + 1); // 0->1, 1->2, 2->3, 3->1, 4->2, 5->3, etc.
                    echo "- Orden calculado (rotativo): $orden (filaIndex: $filaIndex)<br>";
                    
                    // ✅ OPCIÓN 2: CALCULAR PRÓXIMO ORDEN DISPONIBLE PARA ESTE ID_INFORME
                    /*
                    $orden = calcularProximoOrden($conn, $idLab);
                    echo "- Orden calculado (próximo disponible): $orden<br>";
                    */
                    
                    // ✅ OPCIÓN 3: USAR VALOR FIJO (más simple)
                    /*
                    $orden = 1; // Siempre usar 1
                    echo "- Orden fijo: $orden<br>";
                    */
                    
                    // Query para inserción
                    $sql = "INSERT INTO imagenes (id_informe, cotizacion, tipo_ensayo, ruta_imagen, nombre_original, orden, tamaño, tipo_mime, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $stmt = $conn->prepare($sql);
                    if (!$stmt) {
                        throw new Exception("Error preparando consulta BD: " . $conn->error);
                    }
                    
                    // Bind parameters
                    $stmt->bind_param("sssssiisi", $idLab, $cotizacion, $grupoEnsayo, $targetPath, $file['name'], $orden, $tamaño, $mimeType, $activo);
                    
                    echo "- Datos a insertar:<br>";
                    echo "&nbsp;&nbsp;id_informe: '$idLab'<br>";
                    echo "&nbsp;&nbsp;cotizacion: '$cotizacion'<br>";
                    echo "&nbsp;&nbsp;tipo_ensayo: '$grupoEnsayo'<br>";
                    echo "&nbsp;&nbsp;ruta_imagen: '$targetPath'<br>";
                    echo "&nbsp;&nbsp;nombre_original: '{$file['name']}'<br>";
                    echo "&nbsp;&nbsp;orden: $orden<br>";
                    echo "&nbsp;&nbsp;tamaño: $tamaño<br>";
                    echo "&nbsp;&nbsp;tipo_mime: '$mimeType'<br>";
                    echo "&nbsp;&nbsp;activo: $activo<br>";
                    
                    if ($stmt->execute()) {
                        $imageId = $conn->insert_id;
                        $imagenesGuardadas[$fileName] = [
                            'id' => $imageId,
                            'ruta' => $targetPath,
                            'nombre' => $newFileName,
                            'id_lab' => $idLab,
                            'grupo' => $grupoEnsayo,
                            'fila' => $filaIndex
                        ];
                        echo "✅ Guardado en BD exitosamente con ID: $imageId<br>";
                    } else {
                        echo "❌ Error ejecutando consulta BD: " . $stmt->error . "<br>";
                        echo "❌ Errno: " . $stmt->errno . "<br>";
                        
                        // Eliminar archivo si no se pudo guardar en BD
                        if (file_exists($targetPath)) {
                            unlink($targetPath);
                            echo "🗑️ Archivo eliminado debido a error en BD<br>";
                        }
                    }
                    
                    $stmt->close();
                    
                } else {
                    echo "❌ Error moviendo archivo<br>";
                }
                
            } catch (Exception $e) {
                echo "❌ Error procesando $fileName: " . $e->getMessage() . "<br>";
            }
            
            echo "<br>";
        }
    }
    
    echo "<strong>RESUMEN IMÁGENES RESULTADOS:</strong> " . count($imagenesGuardadas) . " imágenes procesadas<br>";
    foreach ($imagenesGuardadas as $key => $data) {
        echo "- $key: ID {$data['id']} - {$data['id_lab']} - {$data['grupo']} - {$data['nombre']}<br>";
    }
    echo "<hr>";
    
    return $imagenesGuardadas;
}


// ============================================================================
// FUNCIÓN PARA VERIFICAR TABLA IMAGENES
// ============================================================================
function verificarTablaImagenes($conn) {
    echo "<h4>🔍 VERIFICANDO TABLA IMAGENES:</h4>";
    
    // Verificar si la tabla existe
    $result = $conn->query("SHOW TABLES LIKE 'imagenes'");
    if ($result->num_rows === 0) {
        echo "❌ La tabla 'imagenes' NO EXISTE<br>";
        
        // Buscar tablas similares
        $result = $conn->query("SHOW TABLES");
        echo "📋 Tablas disponibles:<br>";
        while ($row = $result->fetch_array()) {
            $tableName = $row[0];
            if (stripos($tableName, 'imagen') !== false) {
                echo "&nbsp;&nbsp;🎯 $tableName (¿Es esta la tabla correcta?)<br>";
            } else {
                echo "&nbsp;&nbsp;- $tableName<br>";
            }
        }
        return false;
    }
    
    echo "✅ Tabla 'imagenes' existe<br>";
    
    // Verificar estructura
    $result = $conn->query("DESCRIBE imagenes");
    echo "📋 Estructura de la tabla:<br>";
    while ($row = $result->fetch_assoc()) {
        echo "&nbsp;&nbsp;- {$row['Field']}: {$row['Type']} - {$row['Null']} - {$row['Default']}<br>";
    }
    
    // Contar registros
    $result = $conn->query("SELECT COUNT(*) as total FROM imagenes");
    $row = $result->fetch_assoc();
    echo "📊 Registros actuales: {$row['total']}<br>";
    
    echo "<hr>";
    return true;
}


// ============================================================================
// FUNCIÓN PARA ASOCIAR IMÁGENES CON ENSAYO (ACTUALIZADA)
// ============================================================================
function asociarImagenesResultadosConEnsayo($conn, $cotizacion, $ensayoId) {
    try {
        // Actualizar el campo id_ensayo en las imágenes que coincidan con la cotización
        $stmt = $conn->prepare("UPDATE imagenes SET id_ensayo = ? WHERE cotizacion = ? AND id_ensayo IS NULL");
        $stmt->bind_param("is", $ensayoId, $cotizacion);
        
        if ($stmt->execute()) {
            $filasAfectadas = $stmt->affected_rows;
            echo "✓ $filasAfectadas imágenes de resultados asociadas al ensayo ID: $ensayoId<br>";
            return $filasAfectadas;
        } else {
            echo "❌ Error asociando imágenes de resultados: " . $stmt->error . "<br>";
            return 0;
        }
    } catch (Exception $e) {
        echo "❌ Error en asociarImagenesResultadosConEnsayo: " . $e->getMessage() . "<br>";
        return 0;
    }
}


// ============================================================================
// OBTENER DATOS DEL FORMULARIO
// ============================================================================

// Obtener id_informe del formulario
$id_informe = $_POST['id_informe'] ?? null;
$cotizacion = $_POST['cotizacion'] ?? 'temp_' . time();

// Si no hay id_informe, generarlo
if (empty($id_informe)) {
    $id_informe = $cotizacion; // Usar cotización como id_informe por defecto
}

// PROCESAR IMÁGENES AL INICIO con id_informe
$imagenesResultados = procesarImagenesResultadosTablaNueva($conn, $cotizacion);

// Procesar observaciones de laboratorio (arrays)
function procesarObservacionesArray($campo_post) {
    if (isset($_POST[$campo_post]) && is_array($_POST[$campo_post])) {
        return implode("\n", array_filter($_POST[$campo_post], function($val) {
            return !empty(trim($val));
        }));
    }
    return $_POST[$campo_post] ?? '';
}

$observaciones_procesadas = [
    'STEDobservaciones_laboratorio' => procesarObservacionesArray('STEDobservaciones_laboratorio'),
    'ETTobservaciones_laboratorio' => procesarObservacionesArray('ETTobservaciones_laboratorio'),
    'EDDobservaciones_laboratorio' => procesarObservacionesArray('EDDobservaciones_laboratorio'),
    'EAQobservaciones_laboratorio' => procesarObservacionesArray('EAQobservaciones_laboratorio'),
    'REMEMFHobservaciones_laboratorio' => procesarObservacionesArray('REMEMFHobservaciones_laboratorio')
];

// Datos fijos del formulario (AGREGANDO id_informe)
$datos_fijos = [
    'id_informe' => $id_informe, // IMPORTANTE: Agregar id_informe
    'cotizacion' => $cotizacion,
    'nombre_empresa' => $_POST['nombre_empresa'] ?? '',
    'nit' => $_POST['nit'] ?? '',
    'nombre_cliente' => $_POST['nombre_cliente'] ?? '',
    'direccion' => $_POST['direccion'] ?? '',
    'ciudad' => $_POST['ciudad'] ?? '',
    'telefono' => $_POST['telefono'] ?? '',
    'email' => $_POST['email'] ?? '',
    'ETTfecha_ejecucion_ensayo' => $_POST['ETTfecha_ejecucion_ensayo'] ?? null,
    'ETTfecha_recepcion' => $_POST['ETTfecha_recepcion'] ?? null,
    'ETTfecha_emision' => $_POST['ETTfecha_emision'] ?? null,
    'ETTciudad' => $_POST['ETTciudad'] ?? '',
    'tipo_ensayo_traccion_tension' => $_POST['tipo_ensayo_traccion_tension'] ?? '',
    'ETTanalista' => $_POST['ETTanalista'] ?? '',
    'ETTequipo_utilizado' => $_POST['ETTequipo_utilizado'] ?? '',
    'ETTmetdoprepacionensa' => $_POST['ETTmetdoprepacionensa'] ?? '',
    'ETTlugrejecu' => $_POST['ETTlugrejecu'] ?? '',
    'ETTobservaciones_laboratorio' => $observaciones_procesadas['ETTobservaciones_laboratorio'],
    'ETTobservaciones_cliente' => $_POST['ETTobservaciones_cliente'] ?? '',
    'tipo_ensayo_dureza_HRBW' => $_POST['tipo_ensayo_dureza_HRBW'] ?? '',
    'EDDfecha_recepcion' => $_POST['EDDfecha_recepcion'] ?? null,
    'EDDfecha_emision' => $_POST['EDDfecha_emision'] ?? null,
    'EDDfecha_ejecucion' => $_POST['EDDfecha_ejecucion'] ?? null,
    'EDDciudad' => $_POST['EDDciudad'] ?? '',
    'EDDanalis' => $_POST['EDDanalis'] ?? '',
    'EDDequipo_utilizado' => $_POST['EDDequipo_utilizado'] ?? '',
    'EDDmtdopreprcionesyo' => $_POST['EDDmtdopreprcionesyo'] ?? '',
    'EDDlgarejecu' => $_POST['EDDlgarejecu'] ?? '',
    'EDDobservaciones_laboratorio' => $observaciones_procesadas['EDDobservaciones_laboratorio'],
    'EDDobservaciones_cliente' => $_POST['EDDobservaciones_cliente'] ?? '',
    'tipo_ensayo_analisis_quimico' => $_POST['tipo_ensayo_analisis_quimico'] ?? '',
    'EAQfecha_ejecucion_ensayo' => $_POST['EAQfecha_ejecucion_ensayo'] ?? null,
    'EAQfecha_recepcion' => $_POST['EAQfecha_recepcion'] ?? null,
    'EAQfecha_emision' => $_POST['EAQfecha_emision'] ?? null,
    'EAQciudad' => $_POST['EAQciudad'] ?? '',
    'EAQanalista' => $_POST['EAQanalista'] ?? '',
    'EAQequipo_utilizado' => $_POST['EAQequipo_utilizado'] ?? '',
    'EAQmtdoprparcion' => $_POST['EAQmtdoprparcion'] ?? '',
    'EAQlugrejecu' => $_POST['EAQlugrejecu'] ?? '',
    'EAQobservaciones_laboratorio' => $observaciones_procesadas['EAQobservaciones_laboratorio'],
    'EAQobservaciones_cliente' => $_POST['EAQobservaciones_cliente'] ?? '',
    'REMEMFHobservaciones_laboratorio' => $observaciones_procesadas['REMEMFHobservaciones_laboratorio'],
    'REMEMFHobservaciones_cliente' => $_POST['REMEMFHobservaciones_cliente'] ?? '',
    'tipo_ensayo_metalografico' => $_POST['tipo_ensayo_metalografico'] ?? '',
    'STEMfecha_ejecucion_ensayo' => $_POST['STEMfecha_ejecucion_ensayo'] ?? null,
    'STEMfecha_recepcion' => $_POST['STEMfecha_recepcion'] ?? null,
    'STEMfecha_emision' => $_POST['STEMfecha_emision'] ?? null,
    'STEManalista' => $_POST['STEManalista'] ?? '',
    'STEMequipo_utilizado' => $_POST['STEMequipo_utilizado'] ?? '',
    'STEMmtodopreparacionensa' => $_POST['STEMmtodopreparacionensa'] ?? '',
    'STEMlugrejecu' => $_POST['STEMlugrejecu'] ?? '',
    'STEDciudad' => $_POST['STEDciudad'] ?? '',
    'tipo_ensayo_densidad' => $_POST['tipo_ensayo_densidad'] ?? '',
    'STEDfecha_ejecucion_ensayo' => $_POST['STEDfecha_ejecucion_ensayo'] ?? null,
    'STEDfecha_recepcion' => $_POST['STEDfecha_recepcion'] ?? null,
    'STEDfecha_emision' => $_POST['STEDfecha_emision'] ?? null,
    'STEDanalista' => $_POST['STEDanalista'] ?? '',
    'STEDequipo_utiizado' => $_POST['STEDequipo_utiizado'] ?? '',
    'STEDmetdoprepacionensa' => $_POST['STEDmetdoprepacionensa'] ?? '',
    'STEDlugrejecu' => $_POST['STEDlugrejecu'] ?? '',
    'STEDobservaciones_laboratorio' => $observaciones_procesadas['STEDobservaciones_laboratorio'],
    'STEDobservaciones_cliente' => $_POST['STEDobservaciones_cliente'] ?? '',
    'fk_ensayo_coti_id' => $_POST['fk_ensayo_coti_id'] ?? null,
    'fk_clientes_id' => $_POST['fk_clientes_id'] ?? null,
    'observaciones_generales' => $_POST['observaciones_generales'] ?? '',
    'nombre_autoriza' => $_POST['nombre_autoriza'] ?? 'MAURO ENRIQUE HERNÁNDEZ CASTILLO',
    'cargo_autoriza' => $_POST['cargo_autoriza'] ?? 'COORDINADOR TÉCNICO LABORATORIOS',
     // Campos adicionales de autorización - preservar formato exacto
    'version' => isset($_POST['version']) && $_POST['version'] !== '' ? $_POST['version'] : null,
    'vigencia' => !empty($_POST['vigencia']) ? $_POST['vigencia'] : null
];

// Función para normalizar arrays de datos dinámicos
function normalizarDatosCampo($campo) {
    if (!isset($_POST[$campo])) {
        return [];
    }
    
    if (!is_array($_POST[$campo])) {
        return [$_POST[$campo]];
    }
    
    return $_POST[$campo];
}

// Datos dinámicos organizados por grupos (mantener tu estructura actual)
$datos_dinamicos = [
    'EAQ' => [
        'idlab' => normalizarDatosCampo('EAQidlab'),
        'idclient' => normalizarDatosCampo('EAQidclient'),
        'dscrpconidensyo' => normalizarDatosCampo('EAQdscrpconidensyo'),
        'pramtro_mddo' => normalizarDatosCampo('EAQpramtro_mddo'),
        'rsltds_obtnds' => normalizarDatosCampo('EAQrsltds_obtnds'),
        'unidades' => normalizarDatosCampo('EAQunidades'),
        'incrtdmbrexpnauexspdd' => normalizarDatosCampo('EAQincrtdmbrexpnauexspdd'),
        'mtdo_ensyo' => normalizarDatosCampo('EAQmtdo_ensyo'),
        'acrdtdo' => normalizarDatosCampo('EAQacrdtdo'),
        'observacionesimg' => normalizarDatosCampo('EAQobservacionesimg')
    ],
    'REEM' => [
        'idlab' => normalizarDatosCampo('REEMidlab'),
        'idclient' => normalizarDatosCampo('REEMidclient'),
        'dscrpcinensyo' => normalizarDatosCampo('REEMdscrpcinensyo'),
        'prmtromdido' => normalizarDatosCampo('REEMprmtromdido'),
        'unidadades' => normalizarDatosCampo('REEMunidadades'),
        'rsultdsobtnds' => normalizarDatosCampo('REEMrsultdsobtnds'),
        'incrtdmbrexpnauexspdd' => normalizarDatosCampo('REEMincrtdmbrexpnauexspdd'),
        'mtdoensyo' => normalizarDatosCampo('REEMmtdoensyo'),
        'acredi' => normalizarDatosCampo('REEMacredi'),
        'observacionesimg' => normalizarDatosCampo('REEMobservacionesimg')
    ],
    'RED' => [
        'idlab' => normalizarDatosCampo('REDidlab'),
        'idclient' => normalizarDatosCampo('REDidclient'),
        'descrip' => normalizarDatosCampo('REDdescrip'),
        'pramtromddo' => normalizarDatosCampo('REDpramtromddo'),
        'unidades' => normalizarDatosCampo('REDunidades'),
        'rsltdsobtndos' => normalizarDatosCampo('REDrsltdsobtndos'),
        'incertid' => normalizarDatosCampo('REDincertid'),
        'mtdoensyo' => normalizarDatosCampo('REDmtdoensyo'),
        'acredit' => normalizarDatosCampo('REDacredit'),
        'observacionesimg' => normalizarDatosCampo('REDobservacionesimg')
    ],
    'DIE' => [
        'idlab' => normalizarDatosCampo('DIEidlab'),
        'idclient' => normalizarDatosCampo('DIEidclient'),
        'desitensayo' => normalizarDatosCampo('DIEdesitensayo'),
        'pramtromdio' => normalizarDatosCampo('DIEpramtromdio'),
        'unidades' => normalizarDatosCampo('DIEunidades'),
        'rotnidos' => normalizarDatosCampo('DIErotnidos')
    ],
    'RDE' => [
        'idlab' => normalizarDatosCampo('RDEidlab'),
        'idclient' => normalizarDatosCampo('RDEidclient'),
        'dscrpitmensyo' => normalizarDatosCampo('RDEdscrpitmensyo'),
        'prmtromdido' => normalizarDatosCampo('RDEprmtromdido'),
        'unidades' => normalizarDatosCampo('RDEunidades'),
        'rsultdsobtnds' => normalizarDatosCampo('RDErsultdsobtnds'),
        'incrtdmbrexpnddauexp' => normalizarDatosCampo('RDEincrtdmbrexpnddauexp'),
        'mtdoensyo' => normalizarDatosCampo('RDEmtdoensyo'),
        'acredit' => normalizarDatosCampo('RDEacredit'),
        'observacionesimg' => normalizarDatosCampo('RDEobservacionesimg')
    ],
    'REDE' => [
        'idlab' => normalizarDatosCampo('REDEidlab'),
        'idclient' => normalizarDatosCampo('REDEidclient'),
        'dscrpitmensyo' => normalizarDatosCampo('REDEdscrpitmensyo'),
        'prmtromdido' => normalizarDatosCampo('REDEprmtromdido'),
        'unidad' => normalizarDatosCampo('REDEunidad'),
        'rsultdsobtnds' => normalizarDatosCampo('REDErsultdsobtnds'),
        'inctdmbrexpnddauexp' => normalizarDatosCampo('REDEinctdmbrexpnddauexp'),
        'mtdoesyo' => normalizarDatosCampo('REDEmtdoesyo'),
        'acredit' => normalizarDatosCampo('REDEacredit'),
        'observacionesimg' => normalizarDatosCampo('REDEobservacionesimg')
    ]
];

// ============================================================================
// LÓGICA PRINCIPAL DE GUARDADO (MANTENER TU LÓGICA ACTUAL)
// ============================================================================
try {
    $conn->autocommit(FALSE); // Iniciar transacción
    
    // Verificar y crear columnas si no existen
    $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'nombre_autoriza'");
    if ($check_columns->num_rows == 0) {
        $conn->query("ALTER TABLE f055 ADD COLUMN nombre_autoriza VARCHAR(255) DEFAULT 'MAURO ENRIQUE HERNÁNDEZ CASTILLO'");
    }
    
    $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'cargo_autoriza'");
    if ($check_columns->num_rows == 0) {
        $conn->query("ALTER TABLE f055 ADD COLUMN cargo_autoriza VARCHAR(255) DEFAULT 'COORDINADOR TÉCNICO LABORATORIOS'");
    }
    
    $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'observaciones_template'");
    if ($check_columns->num_rows == 0) {
        $conn->query("ALTER TABLE f055 ADD COLUMN observaciones_template TEXT DEFAULT NULL");
    }

// AGREGAR ESTE CÓDIGO ANTES DEL BUCLE DE INSERCIÓN PARA DIAGNOSTICAR

echo "<h3>🔍 DIAGNÓSTICO DETALLADO DE DATOS DINÁMICOS</h3>";

$hay_datos_dinamicos = false;
$max_length = 0;
$detalles_grupos = [];

foreach ($datos_dinamicos as $grupo => $campos) {
    echo "<h4>📋 GRUPO: $grupo</h4>";
    $max_grupo = 0;
    
    foreach ($campos as $campo => $valores) {
        $valores_no_vacios = array_filter($valores, function($valor) {
            return !empty(trim($valor));
        });
        
        $longitud = count($valores_no_vacios);
        $status = $longitud > 0 ? '✅' : '❌';
        
        echo "$status Campo '$campo': $longitud valores - [" . implode(', ', array_slice($valores_no_vacios, 0, 3)) . ($longitud > 3 ? '...' : '') . "]<br>";
        
        if ($longitud > 0) {
            $hay_datos_dinamicos = true;
            if ($longitud > $max_grupo) {
                $max_grupo = $longitud;
            }
            if ($longitud > $max_length) {
                $max_length = $longitud;
            }
        }
    }
    
    $detalles_grupos[$grupo] = $max_grupo;
    echo "<strong>📊 Max length para $grupo: $max_grupo</strong><br><br>";
}

if (!$hay_datos_dinamicos) {
    $max_length = 1;
}

echo "<h4>📈 RESUMEN FINAL:</h4>";
echo "Hay datos dinámicos: " . ($hay_datos_dinamicos ? 'SÍ' : 'NO') . "<br>";
echo "Max length calculado: <strong>$max_length</strong><br>";
echo "Filas que se insertarán: <strong>$max_length</strong><br>";

echo "<h4>🎯 DETALLES POR GRUPO:</h4>";
foreach ($detalles_grupos as $grupo => $max) {
    echo "$grupo: $max fila(s)<br>";
}

echo "<hr>";

// CONTINUAR CON EL CÓDIGO ORIGINAL...

    // Verificar si hay datos dinámicos
    $hay_datos_dinamicos = false;
    $max_length = 0;
    
    foreach ($datos_dinamicos as $grupo => $campos) {
        foreach ($campos as $campo => $valores) {
            $valores_no_vacios = array_filter($valores, function($valor) {
                return !empty(trim($valor));
            });
            
            $longitud = count($valores_no_vacios);
            if ($longitud > 0) {
                $hay_datos_dinamicos = true;
                if ($longitud > $max_length) {
                    $max_length = $longitud;
                }
            }
        }
    }
    
    if (!$hay_datos_dinamicos) {
        $max_length = 1;
    }
    
    $inserciones_exitosas = 0;
    $ultimo_id = null;
    
    // Obtener template actual
    $template_actual = '';
    try {
        $stmt_template = $conn->prepare("SELECT observaciones_template FROM f055 WHERE observaciones_template IS NOT NULL AND observaciones_template != '' ORDER BY id DESC LIMIT 1");
        $stmt_template->execute();
        $result_template = $stmt_template->get_result();
        if ($row_template = $result_template->fetch_assoc()) {
            $template_actual = $row_template['observaciones_template'];
        }
    } catch(Exception $e) {
        error_log("Error al obtener template: " . $e->getMessage());
    }
    
    for ($i = 0; $i < $max_length; $i++) {
        $fila_datos = $datos_fijos;
        
        if (!empty($template_actual)) {
            $fila_datos['observaciones_template'] = $template_actual;
        }
        
        if ($hay_datos_dinamicos) {
            foreach ($datos_dinamicos as $grupo => $campos) {
                foreach ($campos as $campo => $valores) {
                    $campo_nombre = $grupo . $campo;
                    $fila_datos[$campo_nombre] = isset($valores[$i]) ? $valores[$i] : '';
                }
            }
        }
        
        // Construir consulta de inserción
        $columnas = implode(", ", array_map(function($col) { return "`$col`"; }, array_keys($fila_datos)));
        $placeholders = implode(", ", array_fill(0, count($fila_datos), "?"));
        $sql = "INSERT INTO f055 ($columnas) VALUES ($placeholders)";
        
        $values = array_values($fila_datos);
        $types = '';
        
        foreach ($values as $value) {
            if (is_null($value)) {
                $types .= 's';
            } elseif (is_numeric($value) && strpos($value, '.') !== false) {
                $types .= 'd';
            } elseif (is_numeric($value)) {
                $types .= 'i';
            } else {
                $types .= 's';
            }
        }
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error al preparar la consulta de inserción: " . $conn->error);
        }
        
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            $inserciones_exitosas++;
            $ultimo_id = $conn->insert_id;
            echo "✓ Registro insertado con ID: $ultimo_id<br>";
        } else {
            throw new Exception("Error al insertar fila $i: " . $stmt->error);
        }
    }
    
    if ($inserciones_exitosas > 0) {
        // Asociar imágenes normales
       $imagenesAsociadas = asociarImagenesConEnsayo($conn, $id_informe, $ultimo_id);
        
        // AGREGAR: Asociar imágenes de resultados
        $imagenesResultadosAsociadas = asociarImagenesResultadosConEnsayo($conn, $cotizacion, $ultimo_id);
    
        $conn->commit();
           
        $mensaje = "Nueva cotización guardada correctamente. $inserciones_exitosas fila(s) insertada(s).";
    if ($imagenesAsociadas > 0) {
        $mensaje .= " $imagenesAsociadas imagen(es) de ensayo asociada(s).";
    }
    if ($imagenesResultadosAsociadas > 0) {
        $mensaje .= " $imagenesResultadosAsociadas imagen(es) de resultados asociada(s).";
    }
        
        $_SESSION['mensaje'] = $mensaje;
        $_SESSION['registro_id'] = $ultimo_id;
        
        echo "<h3>✅ ÉXITO</h3>";
        echo "<p>$mensaje</p>";
        echo "<p><strong>ID Informe generado:</strong> $id_informe</p>";
        echo "<p>Redirigiendo en 3 segundos...</p>";
        echo "<script>setTimeout(() => { window.location.href = 'index.php?id=$ultimo_id&guardado=1'; }, 80000);</script>";
        
    } else {
        throw new Exception("No se pudo insertar ningún registro");
    }
    
} catch (Exception $e) {
    $conn->rollback();
    error_log("Error en datos_guardados.php: " . $e->getMessage());
    $_SESSION['error'] = "Error al procesar los datos: " . $e->getMessage();
    
    echo "<h3>❌ ERROR</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Redirigiendo en 5 segundos...</p>";
    echo "<script>setTimeout(() => { window.location.href = 'index.php'; }, 500000);</script>";
}

$conn->close();
?>