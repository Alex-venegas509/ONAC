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

// TEMPORAL - para debug
error_log("=== DATOS POST RECIBIDOS ===");
error_log("bloque_RDEidlab: " . print_r($_POST['bloque_RDEidlab'] ?? 'NO EXISTE', true));
error_log("_FILES BLOQ: " . print_r(array_filter($_FILES, function($key) {
    return strpos($key, 'BLOQ_') === 0;
}, ARRAY_FILTER_USE_KEY), true));
// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar que se haya enviado información mediante POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Acceso no válido. Debe enviar datos desde el formulario.";
    header("Location: index.php");
    exit();
}

// Función para optimizar imágenes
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

// Función para asociar imágenes normales
function asociarImagenesConEnsayo($conn, $id_informe, $ensayoId) {
    try {
        $stmt = $conn->prepare("UPDATE imagenes SET id_ensayo = ? WHERE id_informe = ? AND id_ensayo IS NULL");
        $stmt->bind_param("is", $ensayoId, $id_informe);
        
        if ($stmt->execute()) {
            return $stmt->affected_rows;
        } else {
            error_log("Error asociando imágenes normales: " . $stmt->error);
            return 0;
        }
    } catch (Exception $e) {
        error_log("Error en asociarImagenesConEnsayo: " . $e->getMessage());
        return 0;
    }
}

// Función para procesar imágenes de resultados
function procesarImagenesResultadosTablaNueva($conn, $cotizacion) {
    $imagenesGuardadas = [];
    $uploadBaseDir = '../informe_de_resultados/uploads/ensayos/';
    
    // Mapeo de grupos a carpetas
    $ensayoFolders = [
        'ETT' => 'traccion',
        'BLOQ' => 'bloque_traccion',
        'EDD' => 'dureza', 
        'EAQ' => 'quimico',
        'STEM' => 'metalografico',
        'STED' => 'densidad'
    ];
    
    // Mapeo de tipos de ensayo a campos de ID Lab
    $camposIdLab = [
        'ETT' => 'RDEidlab',
        'BLOQ' => 'bloque_RDEidlab',
        'EDD' => 'REDEidlab',
        'EAQ' => 'EAQidlab',
        'STEM' => 'REEMidlab',
        'STED' => 'REDidlab'
    ];
    
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    
    // Buscar archivos con patrón [TIPO]_imagen_[index] 
    foreach ($_FILES as $fileName => $file) {
        if (preg_match('/^(ETT|BLOQ|EDD|EAQ|STEM|STED)_imagen_(\d+)$/', $fileName, $matches)) {
            
            $grupoEnsayo = $matches[1];
            $filaIndex = intval($matches[2]);
            
            error_log("=== PROCESANDO IMAGEN ===");
            error_log("Archivo: $fileName");
            error_log("Grupo: $grupoEnsayo");
            error_log("Índice original: $filaIndex");
            
            // CORRECCIÓN: Ajustar índice para BLOQ que empieza en 1
            $arrayIndex = $filaIndex;
            if ($grupoEnsayo === 'BLOQ') {
                // Si BLOQ empieza en 1, ajustar para array que empieza en 0
                $arrayIndex = $filaIndex - 1;
                error_log("BLOQ - Índice ajustado de $filaIndex a $arrayIndex");
            }
            
            // SKIP archivos vacíos
            if ($file['error'] === UPLOAD_ERR_NO_FILE || $file['error'] === 4) {
                error_log("Archivo vacío, skipping");
                continue;
            }
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                error_log("Error en archivo: " . $file['error']);
                continue;
            }
            
            if (empty($file['name']) || $file['size'] === 0) {
                error_log("Archivo sin nombre o tamaño 0");
                continue;
            }
            
            try {
                // Obtener el campo correcto de ID Lab según el tipo de ensayo
                $campoIdLab = $camposIdLab[$grupoEnsayo];
                $idsLab = $_POST[$campoIdLab] ?? [];
                
                error_log("Campo ID Lab: $campoIdLab");
                error_log("IDs Lab disponibles: " . print_r($idsLab, true));
                error_log("Buscando en índice: $arrayIndex");
                
                // Obtener el ID Lab correspondiente - USAR EL ÍNDICE AJUSTADO
                $idLab = isset($idsLab[$arrayIndex]) ? trim($idsLab[$arrayIndex]) : '';
                
                error_log("ID Lab encontrado: '$idLab'");
                
                if (empty($idLab)) {
                    error_log("❌ ID Lab vacío para $fileName (índice $arrayIndex)");
                    // Intentar con índice original por si acaso
                    $idLabOriginal = isset($idsLab[$filaIndex]) ? trim($idsLab[$filaIndex]) : '';
                    error_log("Intentando con índice original $filaIndex: '$idLabOriginal'");
                    if (!empty($idLabOriginal)) {
                        $idLab = $idLabOriginal;
                        error_log("✅ Usando ID Lab con índice original: '$idLab'");
                    } else {
                        continue;
                    }
                }
                
                // Validar tipo
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                
                if (!in_array($mimeType, $allowedTypes)) {
                    throw new Exception("Tipo de archivo no permitido para $fileName");
                }
                
                if ($file['size'] > $maxFileSize) {
                    throw new Exception("Archivo muy grande para $fileName");
                }
                
                // Crear directorio específico del ensayo
                $targetDir = $uploadBaseDir . $ensayoFolders[$grupoEnsayo] . '/';
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0755, true);
                    error_log("Directorio creado: $targetDir");
                }
                
                // Generar nombre: COTIZACION_IDLAB_GRUPO_TIMESTAMP.extension
                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $timestamp = time();
                $newFileName = $cotizacion . '_' . $idLab . '_' . $grupoEnsayo . '_' . $timestamp . '.' . $extension;
                $targetPath = $targetDir . $newFileName;
                
                error_log("Ruta destino: $targetPath");
                
                // Mover archivo
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    error_log("✅ Archivo movido correctamente");
                    optimizarImagen($targetPath, $mimeType);
                    
                    // Preparar datos para inserción
                    $tamaño = intval($file['size']);
                    $activo = 1;
                    
                    // Orden rotativo (1, 2, 3, 1, 2, 3, ...)
                    $orden = (($filaIndex % 3) + 1);
                    
                    error_log("Insertando en BD - idLab: $idLab, cotizacion: $cotizacion, tipo: $grupoEnsayo");
                    
                    // Query para inserción
                    $sql = "INSERT INTO imagenes (id_informe, cotizacion, tipo_ensayo, ruta_imagen, nombre_original, orden, tamaño, tipo_mime, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $stmt = $conn->prepare($sql);
                    if (!$stmt) {
                        throw new Exception("Error preparando consulta BD: " . $conn->error);
                    }
                    
                    $stmt->bind_param("sssssiisi", $idLab, $cotizacion, $grupoEnsayo, $targetPath, $file['name'], $orden, $tamaño, $mimeType, $activo);
                    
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
                        
                        error_log("✅ Imagen guardada en BD - ID: $imageId");
                    } else {
                        error_log("❌ Error insertando en BD: " . $stmt->error);
                        // Eliminar archivo si no se pudo guardar en BD
                        if (file_exists($targetPath)) {
                            unlink($targetPath);
                        }
                    }
                    
                    $stmt->close();
                } else {
                    error_log("❌ Error moviendo archivo desde temp");
                }
                
            } catch (Exception $e) {
                error_log("❌ Excepción procesando $fileName: " . $e->getMessage());
            }
        }
    }
    
    error_log("=== FIN PROCESAMIENTO IMÁGENES ===");
    return $imagenesGuardadas;
}
// Función para verificar tabla imágenes
function verificarTablaImagenes($conn) {
    // Verificar si la tabla existe
    $result = $conn->query("SHOW TABLES LIKE 'imagenes'");
    if ($result->num_rows === 0) {
        return false;
    }
    return true;
}

// Función para asociar imágenes de resultados con ensayo
function asociarImagenesResultadosConEnsayo($conn, $cotizacion, $ensayoId) {
    try {
        $stmt = $conn->prepare("UPDATE imagenes SET id_ensayo = ? WHERE cotizacion = ? AND id_ensayo IS NULL");
        $stmt->bind_param("is", $ensayoId, $cotizacion);
        
        if ($stmt->execute()) {
            return $stmt->affected_rows;
        } else {
            error_log("Error asociando imágenes de resultados: " . $stmt->error);
            return 0;
        }
    } catch (Exception $e) {
        error_log("Error en asociarImagenesResultadosConEnsayo: " . $e->getMessage());
        return 0;
    }
}

// Obtener datos del formulario
$id_informe = $_POST['id_informe'] ?? null;
$cotizacion = $_POST['cotizacion'] ?? 'temp_' . time();

// Si no hay id_informe, generarlo
if (empty($id_informe)) {
    $id_informe = $cotizacion;
}

// Procesar imágenes al inicio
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

// Datos fijos del formulario
$datos_fijos = [
    'id_informe' => $id_informe,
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

// Datos dinámicos organizados por grupos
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
    ],
    // NUEVOS GRUPOS PARA LOS CAMPOS CON PREFIJO "bloque_"
    'bloque_DIE' => [
        'idlab' => normalizarDatosCampo('bloque_DIEidlab'),
        'idclient' => normalizarDatosCampo('bloque_DIEidclient'),
        'desitensayo' => normalizarDatosCampo('bloque_DIEdesitensayo'),
        'pramtromdio' => normalizarDatosCampo('bloque_DIEpramtromdio'),
        'unidades' => normalizarDatosCampo('bloque_DIEunidades'),
        'rotnidos' => normalizarDatosCampo('bloque_DIErotnidos')
    ],
    'bloque_RDE' => [
        'idlab' => normalizarDatosCampo('bloque_RDEidlab'),  // ← Este debe coincidir con el mapeo
        'idclient' => normalizarDatosCampo('bloque_RDEidclient'),
        'dscrpitmensyo' => normalizarDatosCampo('bloque_RDEdscrpitmensyo'),
        'prmtromdido' => normalizarDatosCampo('bloque_RDEprmtromdido'),
        'unidades' => normalizarDatosCampo('bloque_RDEunidades'),
        'rsultdsobtnds' => normalizarDatosCampo('bloque_RDErsultdsobtnds'),
        'incrtdmbrexpnddauexp' => normalizarDatosCampo('bloque_RDEincrtdmbrexpnddauexp'),
        'mtdoensyo' => normalizarDatosCampo('bloque_RDEmtdoensyo'),
        'acredit' => normalizarDatosCampo('bloque_RDEacredit'),
        'observacionesimg' => normalizarDatosCampo('bloque_RDEobservacionesimg')
    ]
];


// Lógica principal de guardado
try {
    $conn->autocommit(FALSE);
    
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
        } else {
            throw new Exception("Error al insertar fila $i: " . $stmt->error);
        }
    }
    
    if ($inserciones_exitosas > 0) {
        // Asociar imágenes normales
        $imagenesAsociadas = asociarImagenesConEnsayo($conn, $id_informe, $ultimo_id);
        
        // Asociar imágenes de resultados
        $imagenesResultadosAsociadas = asociarImagenesResultadosConEnsayo($conn, $cotizacion, $ultimo_id);
    
        $conn->commit();
           
        $mensaje = "Nueva cotización guardada correctamente. $inserciones_exitosas fila(s) insertada(s).";
        if ($imagenesAsociadas > 0) {
            $mensaje .= " $imagenesAsociadas imagen(es) de ensayo asociada(s).";
        }
        if ($imagenesResultadosAsociadas > 0) {
            $mensaje .= " $imagenesResultadosAsociadas imagen(es) de resultados asociada(s).";
        }
        else {
            $mensaje .= " No se asociaron imágenes de resultados.";
        }
        
        $_SESSION['mensaje'] = $mensaje;
        $_SESSION['registro_id'] = $ultimo_id;
        
        header("Location: index.php?id=$ultimo_id&guardado=1");
        exit();
        
    } else {
        throw new Exception("No se pudo insertar ningún registro");
    }
    
} catch (Exception $e) {
    $conn->rollback();
    error_log("Error en datos_guardados.php: " . $e->getMessage());
    $_SESSION['error'] = "Error al procesar los datos: " . $e->getMessage();
    
    header("Location: index.php");
    exit();
}

$conn->close();
?>