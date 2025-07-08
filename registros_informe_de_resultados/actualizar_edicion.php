<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Habilitar reporte de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método no permitido");
}

$id_principal = intval($_POST['id_principal']);
$cotizacion = $_POST['cotizacion'];

if (empty($id_principal) || empty($cotizacion)) {
    die("Datos requeridos faltantes");
}

try {
    $conn->autocommit(FALSE); // Iniciar transacción
    
    // 1. OBTENER DATOS ACTUALES DE LA BASE DE DATOS
    $stmt_select = $conn->prepare("SELECT * FROM f055 WHERE cotizacion = ? ORDER BY id");
    $stmt_select->bind_param("s", $cotizacion);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $registros_actuales = $result->fetch_all(MYSQLI_ASSOC);
    
    if (empty($registros_actuales)) {
        throw new Exception("No se encontraron registros para la cotización: $cotizacion");
    }
    
    echo "✓ Se encontraron " . count($registros_actuales) . " registros existentes<br>";
    
    // 2. FUNCIÓN PARA NORMALIZAR ARRAYS DE DATOS DINÁMICOS
    function normalizarDatosCampo($campo) {
        if (!isset($_POST[$campo])) {
            return [];
        }
        
        if (!is_array($_POST[$campo])) {
            return [$_POST[$campo]];
        }
        
        return $_POST[$campo];
    }
    
    // 3. PREPARAR DATOS NUEVOS
    $datos_fijos = [
        'nombre_empresa' => $_POST['nombre_empresa'] ?? '',
        'nit' => $_POST['nit'] ?? '',
        'nombre_cliente' => $_POST['nombre_cliente'] ?? '',
        'direccion' => $_POST['direccion'] ?? '',
        'ciudad' => $_POST['ciudad'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
        'email' => $_POST['email'] ?? '',
        // Ensayo EAQ
        'EAQfecha_ejecucion_ensayo' => $_POST['EAQfecha_ejecucion_ensayo'] ?? null,
        'EAQfecha_recepcion' => $_POST['EAQfecha_recepcion'] ?? null,
        'EAQfecha_emision' => $_POST['EAQfecha_emision'] ?? null,
        'EAQciudad' => $_POST['EAQciudad'] ?? '',
        'EAQanalista' => $_POST['EAQanalista'] ?? '',
        'EAQequipo_utilizado' => $_POST['EAQequipo_utilizado'] ?? '',
        'EAQmtdoprparcion' => $_POST['EAQmtdoprparcion'] ?? '',
        'EAQlugrejecu' => $_POST['EAQlugrejecu'] ?? '',
        'EAQobservaciones_laboratorio' => $_POST['EAQobservaciones_laboratorio'] ?? '',
        'EAQobservaciones_cliente' => $_POST['EAQobservaciones_cliente'] ?? '',
        // Ensayo STEM
        'STEMfecha_ejecucion_ensayo' => $_POST['STEMfecha_ejecucion_ensayo'] ?? null,
        'STEMfecha_recepcion' => $_POST['STEMfecha_recepcion'] ?? null,
        'STEMfecha_emision' => $_POST['STEMfecha_emision'] ?? null,
        'STEManalista' => $_POST['STEManalista'] ?? '',
        'STEMequipo_utilizado' => $_POST['STEMequipo_utilizado'] ?? '',
        'STEMmtodopreparacionensa' => $_POST['STEMmtodopreparacionensa'] ?? '',
        'STEMlugrejecu' => $_POST['STEMlugrejecu'] ?? '',
        'REMEMFHobservaciones_laboratorio' => $_POST['REMEMFHobservaciones_laboratorio'] ?? '',
        'REMEMFHobservaciones_cliente' => $_POST['REMEMFHobservaciones_cliente'] ?? '',
        // Otros campos
        'observaciones_generales' => $_POST['observaciones_generales'] ?? '',
        'nombre_autoriza' => $_POST['nombre_autoriza'] ?? 'MAURO ENRIQUE HERNÁNDEZ CASTILLO',
        'cargo_autoriza' => $_POST['cargo_autoriza'] ?? 'COORDINADOR TÉCNICO LABORATORIOS'
    ];
    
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
            'acrdtdo' => normalizarDatosCampo('EAQacrdtdo')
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
            'acredi' => normalizarDatosCampo('REEMacredi')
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
            'acredit' => normalizarDatosCampo('REDacredit')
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
            'acredit' => normalizarDatosCampo('RDEacredit')
        ],
        'REDE' => [
            'idlab' => normalizarDatosCampo('REDEidlab'),
            'idclient' => normalizarDatosCampo('REDEidclient'),
            'dscrpitmensyo' => normalizarDatosCampo('REDEdscrpitmensyo'),
            'prmtromdido' => normalizarDatosCampo('REDEprmtromdido'),
            'unidad' => normalizarDatosCampo('REDEunidad'),
            'rsultदsobtnds' => normalizarDatosCampo('REDErsultdsobtnds'),
            'inctdmbrexpnddauexp' => normalizarDatosCampo('REDEinctdmbrexpnddauexp'),
            'mtdoesyo' => normalizarDatosCampo('REDEmtdoesyo'),
            'acredit' => normalizarDatosCampo('REDEacredit')
        ]
    ];
    
    // 4. FUNCIÓN PARA COMPARAR Y ACTUALIZAR SOLO LOS CAMPOS MODIFICADOS
    function actualizarRegistroSiNecesario($conn, $registro_actual, $datos_nuevos, $indice_fila) {
        $campos_modificados = [];
        $valores_modificados = [];
        $tipos_modificados = '';
        
        // Comparar cada campo
        foreach ($datos_nuevos as $campo => $valor_nuevo) {
            $valor_actual = $registro_actual[$campo] ?? '';
            
            // Normalizar valores para comparación
            $valor_actual_norm = ($valor_actual === null) ? '' : (string)$valor_actual;
            $valor_nuevo_norm = ($valor_nuevo === null) ? '' : (string)$valor_nuevo;
            
            if ($valor_actual_norm !== $valor_nuevo_norm) {
                $campos_modificados[] = "`$campo` = ?";
                $valores_modificados[] = $valor_nuevo;
                
                if (is_null($valor_nuevo)) {
                    $tipos_modificados .= 's';
                } elseif (is_numeric($valor_nuevo) && strpos($valor_nuevo, '.') !== false) {
                    $tipos_modificados .= 'd';
                } elseif (is_numeric($valor_nuevo)) {
                    $tipos_modificados .= 'i';
                } else {
                    $tipos_modificados .= 's';
                }
            }
        }
        
        // Si hay campos modificados, actualizar
        if (!empty($campos_modificados)) {
            $sql = "UPDATE f055 SET " . implode(", ", $campos_modificados) . " WHERE id = ?";
            $valores_modificados[] = $registro_actual['id'];
            $tipos_modificados .= 'i';
            
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error al preparar consulta de actualización: " . $conn->error);
            }
            
            $stmt->bind_param($tipos_modificados, ...$valores_modificados);
            
            if ($stmt->execute()) {
                echo "✓ Registro ID {$registro_actual['id']} actualizado (" . count($campos_modificados) . " campos modificados)<br>";
                return true;
            } else {
                throw new Exception("Error al actualizar registro ID {$registro_actual['id']}: " . $stmt->error);
            }
        } else {
            echo "• Registro ID {$registro_actual['id']} sin cambios<br>";
            return false;
        }
    }
    
    // 5. DETERMINAR CUÁNTAS FILAS NECESITAMOS PROCESAR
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
    
    $registros_necesarios = max($max_length, count($registros_actuales));
    echo "✓ Se procesarán $registros_necesarios filas<br>";
    
    // 6. PROCESAR CADA REGISTRO
    $registros_actualizados = 0;
    $registros_insertados = 0;
    
    for ($i = 0; $i < $registros_necesarios; $i++) {
        $fila_datos = $datos_fijos;
        
        // Agregar datos dinámicos para esta fila
        if ($hay_datos_dinamicos) {
            foreach ($datos_dinamicos as $grupo => $campos) {
                foreach ($campos as $campo => $valores) {
                    $campo_nombre = $grupo . $campo;
                    $fila_datos[$campo_nombre] = isset($valores[$i]) ? $valores[$i] : '';
                }
            }
        }
        
        // Si existe un registro en esta posición, actualizarlo
        if (isset($registros_actuales[$i])) {
            if (actualizarRegistroSiNecesario($conn, $registros_actuales[$i], $fila_datos, $i)) {
                $registros_actualizados++;
            }
        } else {
            // Si no existe, insertar nuevo registro
            $fila_datos['cotizacion'] = $cotizacion;
            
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
                throw new Exception("Error al preparar consulta de inserción: " . $conn->error);
            }
            
            if (!empty($values)) {
                $stmt->bind_param($types, ...$values);
            }
            
            if ($stmt->execute()) {
                $registros_insertados++;
                echo "✓ Nuevo registro insertado con ID: " . $conn->insert_id . "<br>";
            } else {
                throw new Exception("Error al insertar nuevo registro: " . $stmt->error);
            }
        }
    }
    
    // por el momento lo comento por que no se a aclarado si se necesita actualizar imagenes o no
    // 7. ACTUALIZAR REFERENCIAS DE IMÁGENES SI ES NECESARIO
    // if ($registros_insertados > 0 && $id_principal) {
    //     $stmt_img = $conn->prepare("UPDATE imagenes SET id_ensayo = ? WHERE cotizacion = ? AND id_ensayo IS NULL");
    //     $stmt_img->bind_param("is", $id_principal, $cotizacion);
    //     $stmt_img->execute();
        
    //     $imagenes_actualizadas = $stmt_img->affected_rows;
    //     if ($imagenes_actualizadas > 0) {
    //         echo "✓ $imagenes_actualizadas imágenes vinculadas<br>";
    //     }
    // }
    
    $conn->commit();
    
    $mensaje_exito = "Cotización actualizada correctamente.";
    if ($registros_actualizados > 0) {
        $mensaje_exito .= " $registros_actualizados registro(s) modificado(s).";
    }
    if ($registros_insertados > 0) {
        $mensaje_exito .= " $registros_insertados registro(s) nuevo(s).";
    }
    if ($registros_actualizados == 0 && $registros_insertados == 0) {
        $mensaje_exito .= " No se detectaron cambios.";
    }
    
    $_SESSION['mensaje'] = $mensaje_exito;
    
    echo "<h3>✅ ÉXITO</h3>";
    echo "<p>$mensaje_exito</p>";
    echo "<p>Redirigiendo en 3 segundos...</p>";
    echo "<script>setTimeout(() => { window.location.href = 'index.php?cotizacion=" . urlencode($cotizacion) . "&actualizado=1'; }, 3000);</script>";
    
} catch (Exception $e) {
    $conn->rollback();
    error_log("Error en actualizar_edicion.php: " . $e->getMessage());
    $_SESSION['error'] = "Error al actualizar los datos: " . $e->getMessage();
    
    echo "<h3>❌ ERROR</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Redirigiendo en 5 segundos...</p>";
    echo "<script>setTimeout(() => { window.location.href = 'editar.php?id=$id_principal'; }, 7000);</script>";
}

$conn->close();
?>  // este es el archivo de actualizar_edicion.php