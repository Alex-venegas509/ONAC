<?php
session_start();
if (empty($_SESSION["id"])) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Sesión expirada. Por favor, inicia sesión nuevamente.'
    ]);
    exit;
}

// Establecer el header JSON al inicio
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error de conexión a la base de datos: ' . $conn->connect_error
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_principal = intval($_POST['id_principal']);
    $cotizacion = $_POST['cotizacion'];

    try {
        $conn->autocommit(FALSE); // Iniciar transacción
        
        // ============= OBTENER EL id_informe DEL REGISTRO PRINCIPAL =============
        $sql_informe = "SELECT id_informe FROM f055 WHERE id = ?";
        $stmt_informe = $conn->prepare($sql_informe);
        $stmt_informe->bind_param("i", $id_principal);
        $stmt_informe->execute();
        $result_informe = $stmt_informe->get_result();
        $row_informe = $result_informe->fetch_assoc();
        $id_informe = $row_informe['id_informe'];
        
        // ============= ACTUALIZAR DATOS BÁSICOS DEL CLIENTE =============
        // Estos se actualizan en TODAS las filas de la cotización
        $campos_basicos = [
            'nit' => $_POST['nit'] ?? '',
            'nombre_empresa' => $_POST['nombre_empresa'] ?? '',
            'nombre_cliente' => $_POST['nombre_cliente'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'ciudad' => $_POST['ciudad'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];
        
        if (!empty(array_filter($campos_basicos))) {
            $sql_basico = "UPDATE f055 SET ";
            $campos_sql = [];
            $valores_basicos = [];
            $tipos_basicos = "";
            
            foreach ($campos_basicos as $campo => $valor) {
                $campos_sql[] = "$campo = ?";
                $valores_basicos[] = $valor;
                $tipos_basicos .= "s";
            }
            
            $sql_basico .= implode(", ", $campos_sql) . " WHERE cotizacion = ?";
            $valores_basicos[] = $cotizacion;
            $tipos_basicos .= "s";
            
            $stmt_basico = $conn->prepare($sql_basico);
            $stmt_basico->bind_param($tipos_basicos, ...$valores_basicos);
            
            if (!$stmt_basico->execute()) {
                throw new Exception("Error al actualizar datos básicos: " . $stmt_basico->error);
            }
        }
        
        // ============= FUNCIÓN PARA ACTUALIZAR DATOS FIJOS DEL ENSAYO =============
        function actualizarDatosFijos($conn, $cotizacion, $id_informe, $campos_fijos) {
            if (empty($campos_fijos)) return true;
            
            $sql = "UPDATE f055 SET ";
            $campos_sql = [];
            $valores = [];
            $tipos = "";
            
            foreach ($campos_fijos as $campo => $valor) {
                $campos_sql[] = "$campo = ?";
                $valores[] = $valor ?? '';
                $tipos .= "s";
            }
            
            $sql .= implode(", ", $campos_sql) . " WHERE cotizacion = ? AND id_informe = ?";
            $valores[] = $cotizacion;
            $valores[] = $id_informe;
            $tipos .= "ss";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($tipos, ...$valores);
            return $stmt->execute();
        }
        
        // ============= FUNCIÓN PARA ACTUALIZAR DATOS DINÁMICOS =============
        function actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $arrays_datos, $prefijo) {
            // Obtener todas las filas del ensayo ordenadas por ID
            $sql_filas = "SELECT id FROM f055 WHERE cotizacion = ? AND id_informe = ? ORDER BY id ASC";
            $stmt_filas = $conn->prepare($sql_filas);
            $stmt_filas->bind_param("ss", $cotizacion, $id_informe);
            $stmt_filas->execute();
            $result_filas = $stmt_filas->get_result();
            $filas_ids = [];
            while ($row = $result_filas->fetch_assoc()) {
                $filas_ids[] = $row['id'];
            }
            
            // Determinar cuántos elementos hay en el array más largo
            $max_elementos = 0;
            foreach ($arrays_datos as $array_data) {
                if (is_array($array_data)) {
                    $max_elementos = max($max_elementos, count($array_data));
                }
            }
            
            // Actualizar cada fila con sus datos específicos
            for ($i = 0; $i < $max_elementos; $i++) {
                if (isset($filas_ids[$i])) {
                    $id_fila = $filas_ids[$i];
                    
                    $campos_sql = [];
                    $valores = [];
                    $tipos = "";
                    
                    foreach ($arrays_datos as $campo_base => $array_data) {
                        if (is_array($array_data) && isset($array_data[$i])) {
                            $campos_sql[] = "$prefijo$campo_base = ?";
                            $valores[] = $array_data[$i];
                            $tipos .= "s";
                        }
                    }
                    
                    if (!empty($campos_sql)) {
                        $sql_update = "UPDATE f055 SET " . implode(", ", $campos_sql) . " WHERE id = ?";
                        $valores[] = $id_fila;
                        $tipos .= "i";
                        
                        $stmt_update = $conn->prepare($sql_update);
                        $stmt_update->bind_param($tipos, ...$valores);
                        
                        if (!$stmt_update->execute()) {
                            throw new Exception("Error al actualizar datos dinámicos fila $id_fila");
                        }
                    }
                }
            }
            
            return true;
        }
        
        // ============= ENSAYO ETT (TRACCIÓN/TENSIÓN) =============
        if (isset($_POST['ETTfecha_recepcion']) || isset($_POST['ETTanalista'])) {
            // Datos fijos del ensayo ETT
            $campos_fijos_ett = [
                'ETTfecha_recepcion' => $_POST['ETTfecha_recepcion'] ?? null,
                'ETTfecha_emision' => $_POST['ETTfecha_emision'] ?? null,
                'ETTfecha_ejecucion_ensayo' => $_POST['ETTfecha_ejecucion_ensayo'] ?? null,
                'ETTciudad' => $_POST['ETTciudad'] ?? '',
                'ETTanalista' => $_POST['ETTanalista'] ?? '',
                'ETTequipo_utilizado' => $_POST['ETTequipo_utilizado'] ?? '',
                'ETTmetdoprepacionensa' => $_POST['ETTmetdoprepacionensa'] ?? '',
                'ETTlugrejecu' => $_POST['ETTlugrejecu'] ?? '',
                'ETTobservaciones_laboratorio' => $_POST['ETTobservaciones_laboratorio'] ?? '',
                'ETTobservaciones_cliente' => $_POST['ETTobservaciones_cliente'] ?? ''
            ];
            
            if (!actualizarDatosFijos($conn, $cotizacion, $id_informe, $campos_fijos_ett)) {
                throw new Exception("Error al actualizar datos fijos ETT");
            }
            
            // Datos dinámicos DIE
            if (isset($_POST['DIEidlab']) && is_array($_POST['DIEidlab'])) {
                $datos_die = [
                    'idlab' => $_POST['DIEidlab'],
                    'idclient' => $_POST['DIEidclient'] ?? [],
                    'desitensayo' => $_POST['DIEdesitensayo'] ?? [],
                    'pramtromdio' => $_POST['DIEpramtromdio'] ?? [],
                    'unidades' => $_POST['DIEunidades'] ?? [],
                    'rotnidos' => $_POST['DIErotnidos'] ?? []
                ];
                
                if (!actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $datos_die, 'DIE')) {
                    throw new Exception("Error al actualizar datos dinámicos DIE");
                }
            }
            
            // Datos dinámicos RDE
            if (isset($_POST['RDEidlab']) && is_array($_POST['RDEidlab'])) {
                $datos_rde = [
                    'idlab' => $_POST['RDEidlab'],
                    'idclient' => $_POST['RDEidclient'] ?? [],
                    'dscrpitmensyo' => $_POST['RDEdscrpitmensyo'] ?? [],
                    'prmtromdido' => $_POST['RDEprmtromdido'] ?? [],
                    'unidades' => $_POST['RDEunidades'] ?? [],
                    'rsultdsobtnds' => $_POST['RDErsultdsobtnds'] ?? [],
                    'incrtdmbrexpnddauexp' => $_POST['RDEincrtdmbrexpnddauexp'] ?? [],
                    'mtdoensyo' => $_POST['RDEmtdoensyo'] ?? [],
                    'acredit' => $_POST['RDEacredit'] ?? []
                ];
                
                if (!actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $datos_rde, 'RDE')) {
                    throw new Exception("Error al actualizar datos dinámicos RDE");
                }
            }
        }
        
        // ============= ENSAYO EDD (DUREZA) =============
        if (isset($_POST['EDDfecha_recepcion']) || isset($_POST['EDDanalis'])) {
            // Datos fijos del ensayo EDD
            $campos_fijos_edd = [
                'EDDfecha_recepcion' => $_POST['EDDfecha_recepcion'] ?? null,
                'EDDfecha_emision' => $_POST['EDDfecha_emision'] ?? null,
                'EDDfecha_ejecucion' => $_POST['EDDfecha_ejecucion'] ?? null,
                'EDDciudad' => $_POST['EDDciudad'] ?? '',
                'EDDanalis' => $_POST['EDDanalis'] ?? '',
                'EDDequipo_utilizado' => $_POST['EDDequipo_utilizado'] ?? '',
                'EDDmtdopreprcionesyo' => $_POST['EDDmtdopreprcionesyo'] ?? '',
                'EDDlgarejecu' => $_POST['EDDlgarejecu'] ?? '',
                'EDDobservaciones_laboratorio' => $_POST['EDDobservaciones_laboratorio'] ?? '',
                'EDDobservaciones_cliente' => $_POST['EDDobservaciones_cliente'] ?? ''
            ];
            
            if (!actualizarDatosFijos($conn, $cotizacion, $id_informe, $campos_fijos_edd)) {
                throw new Exception("Error al actualizar datos fijos EDD");
            }
            
            // Datos dinámicos REDE
            if (isset($_POST['REDEidlab']) && is_array($_POST['REDEidlab'])) {
                $datos_rede = [
                    'idlab' => $_POST['REDEidlab'],
                    'idclient' => $_POST['REDEidclient'] ?? [],
                    'dscrpitmensyo' => $_POST['REDEdscrpitmensyo'] ?? [],
                    'prmtromdido' => $_POST['REDEprmtromdido'] ?? [],
                    'unidad' => $_POST['REDEunidad'] ?? [],
                    'rsultdsobtnds' => $_POST['REDErsultdsobtnds'] ?? [],
                    'inctdmbrexpnddauexp' => $_POST['REDEinctdmbrexpnddauexp'] ?? [],
                    'mtdoesyo' => $_POST['REDEmtdoesyo'] ?? [],
                    'acredit' => $_POST['REDEacredit'] ?? []
                ];
                
                if (!actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $datos_rede, 'REDE')) {
                    throw new Exception("Error al actualizar datos dinámicos REDE");
                }
            }
        }
        
        // ============= ENSAYO EAQ (ANÁLISIS QUÍMICO) =============
        if (isset($_POST['EAQfecha_recepcion']) || isset($_POST['EAQanalista'])) {
            // Datos fijos del ensayo EAQ
            $campos_fijos_eaq = [
                'EAQfecha_recepcion' => $_POST['EAQfecha_recepcion'] ?? null,
                'EAQfecha_emision' => $_POST['EAQfecha_emision'] ?? null,
                'EAQfecha_ejecucion_ensayo' => $_POST['EAQfecha_ejecucion_ensayo'] ?? null,
                'EAQciudad' => $_POST['EAQciudad'] ?? '',
                'EAQanalista' => $_POST['EAQanalista'] ?? '',
                'EAQequipo_utilizado' => $_POST['EAQequipo_utilizado'] ?? '',
                'EAQmtdoprparcion' => $_POST['EAQmtdoprparcion'] ?? '',
                'EAQlugrejecu' => $_POST['EAQlugrejecu'] ?? '',
                'EAQobservaciones_laboratorio' => $_POST['EAQobservaciones_laboratorio'] ?? '',
                'EAQobservaciones_cliente' => $_POST['EAQobservaciones_cliente'] ?? ''
            ];
            
            if (!actualizarDatosFijos($conn, $cotizacion, $id_informe, $campos_fijos_eaq)) {
                throw new Exception("Error al actualizar datos fijos EAQ");
            }
            
            // Datos dinámicos EAQ - Caso especial por ser 9 parámetros horizontales
            if (isset($_POST['EAQpramtro_mddo']) && is_array($_POST['EAQpramtro_mddo'])) {
                // Obtener todas las filas EAQ del ensayo
                $sql_filas_eaq = "SELECT id FROM f055 WHERE cotizacion = ? AND id_informe = ? ORDER BY id ASC";
                $stmt_filas_eaq = $conn->prepare($sql_filas_eaq);
                $stmt_filas_eaq->bind_param("ss", $cotizacion, $id_informe);
                $stmt_filas_eaq->execute();
                $result_filas_eaq = $stmt_filas_eaq->get_result();
                $filas_eaq_ids = [];
                while ($row = $result_filas_eaq->fetch_assoc()) {
                    $filas_eaq_ids[] = $row['id'];
                }
                
                // Actualizar datos básicos EAQ (iguales en todas las filas)
                if (isset($_POST['EAQidlab']) && is_array($_POST['EAQidlab'])) {
                    $datos_basicos_eaq = [
                        'EAQidlab' => $_POST['EAQidlab'][0] ?? '',
                        'EAQidclient' => $_POST['EAQidclient'][0] ?? '',
                        'EAQdscrpconidensyo' => $_POST['EAQdscrpconidensyo'][0] ?? ''
                    ];
                    
                    if (!actualizarDatosFijos($conn, $cotizacion, $id_informe, $datos_basicos_eaq)) {
                        throw new Exception("Error al actualizar datos básicos EAQ");
                    }
                }
                
                // Actualizar los 9 parámetros específicos
                $arrays_eaq = [
                    'pramtro_mddo' => $_POST['EAQpramtro_mddo'] ?? [],
                    'rsltds_obtnds' => $_POST['EAQrsltds_obtnds'] ?? [],
                    'unidades' => $_POST['EAQunidades'] ?? [],
                    'incrtdmbrexpnauexspdd' => $_POST['EAQincrtdmbrexpnauexspdd'] ?? [],
                    'mtdo_ensyo' => $_POST['EAQmtdo_ensyo'] ?? [],
                    'acrdtdo' => $_POST['EAQacrdtdo'] ?? []
                ];
                
                if (!actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $arrays_eaq, 'EAQ')) {
                    throw new Exception("Error al actualizar parámetros EAQ");
                }
            }
        }
        
        // ============= ENSAYO STEM (METALOGRÁFICO) =============
        if (isset($_POST['STEMfecha_recepcion']) || isset($_POST['STEManalista'])) {
            // Datos fijos del ensayo STEM
            $campos_fijos_stem = [
                'STEMfecha_recepcion' => $_POST['STEMfecha_recepcion'] ?? null,
                'STEMfecha_emision' => $_POST['STEMfecha_emision'] ?? null,
                'STEMfecha_ejecucion_ensayo' => $_POST['STEMfecha_ejecucion_ensayo'] ?? null,
                'STEMciudad' => $_POST['STEMciudad'] ?? '',
                'STEManalista' => $_POST['STEManalista'] ?? '',
                'STEMequipo_utilizado' => $_POST['STEMequipo_utilizado'] ?? '',
                'STEMmtodopreparacionensa' => $_POST['STEMmtodopreparacionensa'] ?? '',
                'STEMlugrejecu' => $_POST['STEMlugrejecu'] ?? '',
                'REMEMFHobservaciones_laboratorio' => $_POST['REMEMFHobservaciones_laboratorio'] ?? '',
                'REMEMFHobservaciones_cliente' => $_POST['REMEMFHobservaciones_cliente'] ?? ''
            ];
            
            if (!actualizarDatosFijos($conn, $cotizacion, $id_informe, $campos_fijos_stem)) {
                throw new Exception("Error al actualizar datos fijos STEM");
            }
            
            // Datos dinámicos REEM
            if (isset($_POST['REEMidlab']) && is_array($_POST['REEMidlab'])) {
                $datos_reem = [
                    'idlab' => $_POST['REEMidlab'],
                    'idclient' => $_POST['REEMidclient'] ?? [],
                    'dscrpcinensyo' => $_POST['REEMdscrpcinensyo'] ?? [],
                    'prmtromdido' => $_POST['REEMprmtromdido'] ?? [],
                    'unidadades' => $_POST['REEMunidadades'] ?? [],
                    'rsultdsobtnds' => $_POST['REEMrsultdsobtnds'] ?? [],
                    'incrtdmbrexpnauexspdd' => $_POST['REEMincrtdmbrexpnauexspdd'] ?? [],
                    'mtdoensyo' => $_POST['REEMmtdoensyo'] ?? [],
                    'acredi' => $_POST['REEMacredi'] ?? []
                ];
                
                if (!actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $datos_reem, 'REEM')) {
                    throw new Exception("Error al actualizar datos dinámicos REEM");
                }
            }
        }
        
        // ============= ENSAYO STED (DENSIDAD) =============
        if (isset($_POST['STEDfecha_recepcion']) || isset($_POST['STEDanalista'])) {
            // Datos fijos del ensayo STED
            $campos_fijos_sted = [
                'STEDfecha_recepcion' => $_POST['STEDfecha_recepcion'] ?? null,
                'STEDfecha_emision' => $_POST['STEDfecha_emision'] ?? null,
                'STEDfecha_ejecucion_ensayo' => $_POST['STEDfecha_ejecucion_ensayo'] ?? null,
                'STEDciudad' => $_POST['STEDciudad'] ?? '',
                'STEDanalista' => $_POST['STEDanalista'] ?? '',
                'STEDequipo_utiizado' => $_POST['STEDequipo_utiizado'] ?? '',
                'STEDmetdoprepacionensa' => $_POST['STEDmetdoprepacionensa'] ?? '',
                'STEDlugrejecu' => $_POST['STEDlugrejecu'] ?? '',
                'STEDobservaciones_laboratorio' => $_POST['STEDobservaciones_laboratorio'] ?? '',
                'STEDobservaciones_cliente' => $_POST['STEDobservaciones_cliente'] ?? ''
            ];
            
            if (!actualizarDatosFijos($conn, $cotizacion, $id_informe, $campos_fijos_sted)) {
                throw new Exception("Error al actualizar datos fijos STED");
            }
            
            // Datos dinámicos RED
            if (isset($_POST['REDidlab']) && is_array($_POST['REDidlab'])) {
                $datos_red = [
                    'idlab' => $_POST['REDidlab'],
                    'idclient' => $_POST['REDidclient'] ?? [],
                    'descrip' => $_POST['REDdescrip'] ?? [],
                    'pramtromddo' => $_POST['REDpramtromddo'] ?? [],
                    'unidades' => $_POST['REDunidades'] ?? [],
                    'rsltdsobtndos' => $_POST['REDrsltdsobtndos'] ?? [],
                    'incertid' => $_POST['REDincertid'] ?? [],
                    'mtdoensyo' => $_POST['REDmtdoensyo'] ?? [],
                    'acredit' => $_POST['REDacredit'] ?? []
                ];
                
                if (!actualizarDatosDinamicos($conn, $cotizacion, $id_informe, $datos_red, 'RED')) {
                    throw new Exception("Error al actualizar datos dinámicos RED");
                }
            }
        }
        
        // Confirmar la transacción
        $conn->commit();
        $conn->autocommit(TRUE);
        
        // Respuesta de éxito en formato JSON
        echo json_encode([
            'status' => 'success',
            'message' => 'Cotización actualizada exitosamente.'
        ]);
        
    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $conn->rollback();
        $conn->autocommit(TRUE);
        
        // Respuesta de error en formato JSON
        echo json_encode([
            'status' => 'error',
            'message' => 'Error al actualizar la cotización: ' . $e->getMessage()
        ]);
        
        error_log("Error en guardar_edicion.php: " . $e->getMessage());
    }
    
} else {
    // Método no válido
    echo json_encode([
        'status' => 'error',
        'message' => 'Método de solicitud no válido.'
    ]);
}

$conn->close();
exit;
?>