<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Consultar el registro principal
    $sql = "SELECT * FROM f055 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cotizacion = $row['cotizacion'];
        
        // Consultar TODAS las filas de esa cotización para datos dinámicos
        $sql_all = "SELECT * FROM f055 WHERE cotizacion = ? ORDER BY id ASC";
        $stmt_all = $conn->prepare($sql_all);
        $stmt_all->bind_param("s", $cotizacion);
        $stmt_all->execute();
        $result_all = $stmt_all->get_result();
        $all_rows = $result_all->fetch_all(MYSQLI_ASSOC);
        
    } else {
        echo "Registro no encontrado.";
        exit;
    }

    $stmt->close();
} else {
    echo "ID de registro no especificado.";
    exit;
}

// Función para verificar si un ensayo tiene datos
function tieneEnsayo($rows, $prefijo) {
    foreach ($rows as $row) {
        foreach ($row as $campo => $valor) {
            if (strpos($campo, $prefijo) === 0 && !empty($valor)) {
                return true;
            }
        }
    }
    return false;
}

// Función para obtener datos dinámicos agrupados
function obtenerDatosDinamicos($rows, $prefijos) {
    $datos = [];
    foreach ($prefijos as $prefijo) {
        $datos[$prefijo] = [];
        foreach ($rows as $index => $row) {
            foreach ($row as $campo => $valor) {
                if (strpos($campo, $prefijo) === 0 && !empty($valor)) {
                    $campo_limpio = str_replace($prefijo, '', $campo);
                    $datos[$prefijo][$campo_limpio][$index] = $valor;
                }
            }
        }
    }
    return $datos;
}

// Detectar qué ensayos tienen datos
$ensayos = [
    'ETT' => ['nombre' => 'Ensayo de Tracción/Tensión', 'activo' => tieneEnsayo($all_rows, 'ETT')],
    'EDD' => ['nombre' => 'Ensayo de Dureza', 'activo' => tieneEnsayo($all_rows, 'EDD')],
    'EAQ' => ['nombre' => 'Ensayo de Análisis Químico', 'activo' => tieneEnsayo($all_rows, 'EAQ')],
    'STEM' => ['nombre' => 'Ensayo Metalográfico', 'activo' => tieneEnsayo($all_rows, 'STEM') || tieneEnsayo($all_rows, 'REEM')],
    'STED' => ['nombre' => 'Ensayo de Densidad', 'activo' => tieneEnsayo($all_rows, 'STED') || tieneEnsayo($all_rows, 'RED')]
];

// Obtener datos dinámicos para cada ensayo
$datos_dinamicos = obtenerDatosDinamicos($all_rows, ['EAQ', 'REEM', 'RED', 'DIE', 'RDE', 'REDE']);

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cotización - <?php echo htmlspecialchars($row['cotizacion']); ?></title>
    <link rel="stylesheet" href="..\View\styles\css\registros_informe_resultados_editar.css">
    <style>
        body {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        
        .seccion {
            border: 1px solid #ddd;
            margin: 20px 0;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .seccion-header {
            background-color: #f5f5f5;
            padding: 15px;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .seccion-header:hover {
            background-color: #e9e9e9;
        }
        
        .seccion-content {
            padding: 20px;
            display: none;
        }
        
        .seccion-content.active {
            display: block;
        }
        
        .toggle-icon {
            transition: transform 0.3s;
        }
        
        .toggle-icon.rotated {
            transform: rotate(90deg);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .ensayo-badge {
            background-color: #007bff;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
        }
        
        /* Tabla dinámica ancha para análisis químico */
        .dynamic-table-container-wide {
            width: 100%;
            overflow-x: auto;
            margin: 15px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            position: relative;
        }
        
        .dynamic-table-wide {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
            font-size: 13px;
            position: relative;
        }
        
        .dynamic-table-wide th, .dynamic-table-wide td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }
        
        .dynamic-table-wide th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .dynamic-table-wide .row-label {
            background-color: #f1f3f4;
            font-weight: bold;
            text-align: left;
            padding-left: 12px;
            white-space: nowrap;
            min-width: 200px;
        }
        
        .dynamic-table-wide input {
            width: 100%;
            border: none;
            padding: 6px;
            text-align: center;
            font-size: 12px;
            min-width: 100px;
        }
        
        .dynamic-table-wide select {
            width: 100%;
            border: none;
            padding: 4px;
            font-size: 12px;
        }
        
        .dynamic-table-wide input:focus, .dynamic-table-wide select:focus {
            outline: 2px solid #007bff;
            background-color: #fff;
        }
        
        /* Tabla dinámica regular para otros ensayos */
        .dynamic-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        .dynamic-table th, .dynamic-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        
        .dynamic-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .dynamic-table input {
            width: 100%;
            border: none;
            padding: 5px;
            text-align: center;
        }
        
        .btn-group {
            margin: 10px 0;
            text-align: center;
        }
        
        .btn-add, .btn-remove {
            margin: 5px;
            padding: 5px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn-add {
            background-color: #28a745;
            color: white;
        }
        
        .btn-remove {
            background-color: #dc3545;
            color: white;
        }
        
        /* Filas con colores alternos para mejor visualización */
        .parameter-row { background-color: #fff; }
        .results-row { background-color: #fff; }
        .units-row { background-color: #fff; }
        .uncertainty-row { background-color: #fff; }
        .method-row { background-color: #fff; }
        .accreditation-row { background-color: #fff; }
        
        /* Responsive */
        @media (max-width: 1200px) {
            body {
                max-width: 100%;
                padding: 10px;
            }
            
            .dynamic-table-wide {
                min-width: 1000px;
            }
        }
    </style>
</head>
<body>
    <h1>Editar Cotización: <?php echo htmlspecialchars($row['cotizacion']); ?></h1>
    
    <form method="POST" action="actualizar_edicion.php">
        <input type="hidden" name="id_principal" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="cotizacion" value="<?php echo htmlspecialchars($row['cotizacion']); ?>">
        
        <!-- DATOS BÁSICOS DEL CLIENTE - SIEMPRE VISIBLE -->
        <div class="seccion">
            <div class="seccion-header" onclick="toggleSeccion(this)">
                <span>📋 DATOS DEL CLIENTE</span>
                <span class="toggle-icon">▶</span>
            </div>
            <div class="seccion-content active">
                <div class="form-row">
                    <div class="form-group">
                        <label for="cotizacion_display">No. de Cotización:</label>
                        <input type="text" id="cotizacion_display" value="<?php echo htmlspecialchars($row['cotizacion']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nit">NIT:</label>
                        <input type="text" id="nit" name="nit" value="<?php echo htmlspecialchars($row['nit']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre_empresa">Nombre de la Empresa:</label>
                        <input type="text" id="nombre_empresa" name="nombre_empresa" value="<?php echo htmlspecialchars($row['nombre_empresa']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nombre_cliente">Nombre del Contacto:</label>
                        <input type="text" id="nombre_cliente" name="nombre_cliente" value="<?php echo htmlspecialchars($row['nombre_cliente']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="direccion">Dirección:</label>
                        <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($row['direccion']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="ciudad">Ciudad:</label>
                        <input type="text" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($row['ciudad']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($row['telefono']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($ensayos['ETT']['activo']): ?>
        <!-- ENSAYO DE TRACCIÓN/TENSIÓN -->
        <div class="seccion">
            <div class="seccion-header" onclick="toggleSeccion(this)">
                <span>🔧 <?php echo $ensayos['ETT']['nombre']; ?> <span class="ensayo-badge">ETT</span></span>
                <span class="toggle-icon">▶</span>
            </div>
            <div class="seccion-content">
                <!-- Datos básicos del ensayo -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="ETTfecha_recepcion">Fecha de Recepción:</label>
                        <input type="date" id="ETTfecha_recepcion" name="ETTfecha_recepcion" value="<?php echo htmlspecialchars($row['ETTfecha_recepcion']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="ETTfecha_emision">Fecha de Emisión:</label>
                        <input type="date" id="ETTfecha_emision" name="ETTfecha_emision" value="<?php echo htmlspecialchars($row['ETTfecha_emision']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="ETTfecha_ejecucion_ensayo">Fecha de Ejecución:</label>
                        <input type="date" id="ETTfecha_ejecucion_ensayo" name="ETTfecha_ejecucion_ensayo" value="<?php echo htmlspecialchars($row['ETTfecha_ejecucion_ensayo']); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="ETTciudad">Ciudad:</label>
                        <input type="text" id="ETTciudad" name="ETTciudad" value="<?php echo htmlspecialchars($row['ETTciudad']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="ETTanalista">Analista:</label>
                        <input type="text" id="ETTanalista" name="ETTanalista" value="<?php echo htmlspecialchars($row['ETTanalista']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="ETTequipo_utilizado">Equipo Utilizado:</label>
                    <input type="text" id="ETTequipo_utilizado" name="ETTequipo_utilizado" value="<?php echo htmlspecialchars($row['ETTequipo_utilizado']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="ETTmetdoprepacionensa">Método de Preparación:</label>
                    <textarea id="ETTmetdoprepacionensa" name="ETTmetdoprepacionensa" rows="3"><?php echo htmlspecialchars($row['ETTmetdoprepacionensa']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="ETTlugrejecu">Lugar de Ejecución:</label>
                    <input type="text" id="ETTlugrejecu" name="ETTlugrejecu" value="<?php echo htmlspecialchars($row['ETTlugrejecu']); ?>">
                </div>
                
                <h4>Datos del Ítem de Ensayo</h4>
                <div class="dynamic-table-container-wide">
                    <table class="dynamic-table-wide">
                        <thead>
                            <tr>
                                <th style="min-width: 100px;">ID Lab</th>
                                <th style="min-width: 100px;">ID Cliente</th>
                                <th style="min-width: 150px;">Descripción del ítem</th>
                                <th style="min-width: 120px;">Parámetro medido</th>
                                <th style="min-width: 100px;">Unidades</th>
                                <th style="min-width: 120px;">Resultados obtenidos</th>
                            </tr>
                        </thead>
                        <tbody id="die-tbody">
                            <?php 
                            $max_die = max(1, count($datos_dinamicos['DIE']['idlab'] ?? []));
                            for($i = 0; $i < $max_die; $i++): 
                            ?>
                            <tr>
                                <td><input type="text" name="DIEidlab[]" value="<?php echo htmlspecialchars($datos_dinamicos['DIE']['idlab'][$i] ?? ''); ?>" placeholder="ID Lab"></td>
                                <td><input type="text" name="DIEidclient[]" value="<?php echo htmlspecialchars($datos_dinamicos['DIE']['idclient'][$i] ?? ''); ?>" placeholder="ID Cliente"></td>
                                <td><input type="text" name="DIEdesitensayo[]" value="<?php echo htmlspecialchars($datos_dinamicos['DIE']['desitensayo'][$i] ?? ''); ?>" placeholder="Descripción del ítem"></td>
                                <td><input type="text" name="DIEpramtromdio[]" value="<?php echo htmlspecialchars($datos_dinamicos['DIE']['pramtromdio'][$i] ?? ''); ?>" placeholder="Parámetro medido"></td>
                                <td><input type="text" name="DIEunidades[]" value="<?php echo htmlspecialchars($datos_dinamicos['DIE']['unidades'][$i] ?? ''); ?>" placeholder="Unidades"></td>
                                <td><input type="text" name="DIErotnidos[]" value="<?php echo htmlspecialchars($datos_dinamicos['DIE']['rotnidos'][$i] ?? ''); ?>" placeholder="Resultados obtenidos"></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <div class="btn-group">
                        <button type="button" class="btn-add" onclick="agregarFilaDIE()">Añadir Fila</button>
                        <button type="button" class="btn-remove" onclick="eliminarFilaDIE()">Eliminar Fila</button>
                    </div>
                </div>
                
                <h4>Resultado del Ensayo</h4>
                <div class="dynamic-table-container-wide">
                    <table class="dynamic-table-wide">
                        <thead>
                            <tr>
                                <th style="min-width: 100px;">ID Lab</th>
                                <th style="min-width: 100px;">ID Cliente</th>
                                <th style="min-width: 150px;">Descripción del ítem</th>
                                <th style="min-width: 120px;">Parámetro medido</th>
                                <th style="min-width: 100px;">Unidades</th>
                                <th style="min-width: 120px;">Resultados obtenidos</th>
                                <th style="min-width: 140px;">Incertidumbre</th>
                                <th style="min-width: 120px;">Método de ensayo</th>
                                <th style="min-width: 100px;">Acreditado</th>
                            </tr>
                        </thead>
                        <tbody id="rde-tbody">
                            <?php 
                            $max_rde = max(1, count($datos_dinamicos['RDE']['idlab'] ?? []));
                            for($i = 0; $i < $max_rde; $i++): 
                            ?>
                            <tr>
                                <td><input type="text" name="RDEidlab[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['idlab'][$i] ?? ''); ?>" placeholder="ID Lab"></td>
                                <td><input type="text" name="RDEidclient[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['idclient'][$i] ?? ''); ?>" placeholder="ID Cliente"></td>
                                <td><input type="text" name="RDEdscrpitmensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['dscrpitmensyo'][$i] ?? ''); ?>" placeholder="Descripción del ítem"></td>
                                <td><input type="text" name="RDEprmtromdido[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['prmtromdido'][$i] ?? ''); ?>" placeholder="Parámetro medido"></td>
                                <td><input type="text" name="RDEunidades[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['unidades'][$i] ?? ''); ?>" placeholder="Unidades"></td>
                                <td><input type="text" name="RDErsultdsobtnds[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['rsultdsobtnds'][$i] ?? ''); ?>" placeholder="Resultados obtenidos"></td>
                                <td><input type="text" name="RDEincrtdmbrexpnddauexp[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['incrtdmbrexpnddauexp'][$i] ?? ''); ?>" placeholder="Incertidumbre"></td>
                                <td><input type="text" name="RDEmtdoensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['mtdoensyo'][$i] ?? ''); ?>" placeholder="Método de ensayo"></td>
                                <td><input type="text" name="RDEacredit[]" value="<?php echo htmlspecialchars($datos_dinamicos['RDE']['acredit'][$i] ?? ''); ?>" placeholder="Si/No"></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <div class="btn-group">
                        <button type="button" class="btn-add" onclick="agregarFilaRDE()">Añadir Fila</button>
                        <button type="button" class="btn-remove" onclick="eliminarFilaRDE()">Eliminar Fila</button>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="ETTobservaciones_laboratorio">Observaciones Laboratorio:</label>
                        <textarea id="ETTobservaciones_laboratorio" name="ETTobservaciones_laboratorio" rows="3"><?php echo htmlspecialchars($row['ETTobservaciones_laboratorio']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="ETTobservaciones_cliente">Observaciones Cliente:</label>
                        <textarea id="ETTobservaciones_cliente" name="ETTobservaciones_cliente" rows="3"><?php echo htmlspecialchars($row['ETTobservaciones_cliente']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($ensayos['EDD']['activo']): ?>
        <!-- ENSAYO DE DUREZA -->
        <div class="seccion">
            <div class="seccion-header" onclick="toggleSeccion(this)">
                <span>🔨 <?php echo $ensayos['EDD']['nombre']; ?> <span class="ensayo-badge">EDD</span></span>
                <span class="toggle-icon">▶</span>
            </div>
            <div class="seccion-content">
                <!-- Datos básicos del ensayo de dureza -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="EDDfecha_recepcion">Fecha de Recepción:</label>
                        <input type="date" id="EDDfecha_recepcion" name="EDDfecha_recepcion" value="<?php echo htmlspecialchars($row['EDDfecha_recepcion']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EDDfecha_emision">Fecha de Emisión:</label>
                        <input type="date" id="EDDfecha_emision" name="EDDfecha_emision" value="<?php echo htmlspecialchars($row['EDDfecha_emision']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EDDfecha_ejecucion">Fecha de Ejecución:</label>
                        <input type="date" id="EDDfecha_ejecucion" name="EDDfecha_ejecucion" value="<?php echo htmlspecialchars($row['EDDfecha_ejecucion']); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="EDDciudad">Ciudad:</label>
                        <input type="text" id="EDDciudad" name="EDDciudad" value="<?php echo htmlspecialchars($row['EDDciudad']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EDDanalis">Analista:</label>
                        <input type="text" id="EDDanalis" name="EDDanalis" value="<?php echo htmlspecialchars($row['EDDanalis']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="EDDequipo_utilizado">Equipo Utilizado:</label>
                    <input type="text" id="EDDequipo_utilizado" name="EDDequipo_utilizado" value="<?php echo htmlspecialchars($row['EDDequipo_utilizado']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="EDDmtdopreprcionesyo">Método de Preparación:</label>
                    <textarea id="EDDmtdopreprcionesyo" name="EDDmtdopreprcionesyo" rows="3"><?php echo htmlspecialchars($row['EDDmtdopreprcionesyo']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="EDDlgarejecu">Lugar de Ejecución:</label>
                    <input type="text" id="EDDlgarejecu" name="EDDlgarejecu" value="<?php echo htmlspecialchars($row['EDDlgarejecu']); ?>">
                </div>
                
                <h4>Resultados del Ensayo de Dureza</h4>
                <div class="dynamic-table-container-wide">
                    <table class="dynamic-table-wide">
                        <thead>
                            <tr>
                                <th style="min-width: 100px;">ID Lab</th>
                                <th style="min-width: 100px;">ID Cliente</th>
                                <th style="min-width: 150px;">Descripción del ítem</th>
                                <th style="min-width: 120px;">Parámetro medido</th>
                                <th style="min-width: 100px;">Unidades</th>
                                <th style="min-width: 120px;">Resultados obtenidos</th>
                                <th style="min-width: 140px;">Incertidumbre</th>
                                <th style="min-width: 120px;">Método de ensayo</th>
                                <th style="min-width: 100px;">Acreditado</th>
                            </tr>
                        </thead>
                        <tbody id="rede-tbody">
                            <?php 
                            $max_rede = max(1, count($datos_dinamicos['REDE']['idlab'] ?? []));
                            for($i = 0; $i < $max_rede; $i++): 
                            ?>
                            <tr>
                                <td><input type="text" name="REDEidlab[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['idlab'][$i] ?? ''); ?>" placeholder="ID Lab"></td>
                                <td><input type="text" name="REDEidclient[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['idclient'][$i] ?? ''); ?>" placeholder="ID Cliente"></td>
                                <td><input type="text" name="REDEdscrpitmensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['dscrpitmensyo'][$i] ?? ''); ?>" placeholder="Descripción del ítem"></td>
                                <td><input type="text" name="REDEprmtromdido[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['prmtromdido'][$i] ?? ''); ?>" placeholder="Parámetro medido"></td>
                                <td><input type="text" name="REDEunidad[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['unidad'][$i] ?? ''); ?>" placeholder="Unidades"></td>
                                <td><input type="text" name="REDErsultdsobtnds[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['rsultdsobtnds'][$i] ?? ''); ?>" placeholder="Resultados obtenidos"></td>
                                <td><input type="text" name="REDEinctdmbrexpnddauexp[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['inctdmbrexpnddauexp'][$i] ?? ''); ?>" placeholder="Incertidumbre"></td>
                                <td><input type="text" name="REDEmtdoesyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['mtdoesyo'][$i] ?? ''); ?>" placeholder="Método de ensayo"></td>
                                <td><input type="text" name="REDEacredit[]" value="<?php echo htmlspecialchars($datos_dinamicos['REDE']['acredit'][$i] ?? ''); ?>" placeholder="Si/No"></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <div class="btn-group">
                        <button type="button" class="btn-add" onclick="agregarFilaREDE()">Añadir Fila</button>
                        <button type="button" class="btn-remove" onclick="eliminarFilaREDE()">Eliminar Fila</button>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="EDDobservaciones_laboratorio">Observaciones Laboratorio:</label>
                        <textarea id="EDDobservaciones_laboratorio" name="EDDobservaciones_laboratorio" rows="3"><?php echo htmlspecialchars($row['EDDobservaciones_laboratorio']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="EDDobservaciones_cliente">Observaciones Cliente:</label>
                        <textarea id="EDDobservaciones_cliente" name="EDDobservaciones_cliente" rows="3"><?php echo htmlspecialchars($row['EDDobservaciones_cliente']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($ensayos['EAQ']['activo']): ?>
        <!-- ENSAYO DE ANÁLISIS QUÍMICO -->
        <div class="seccion">
            <div class="seccion-header" onclick="toggleSeccion(this)">
                <span>🧪 <?php echo $ensayos['EAQ']['nombre']; ?> <span class="ensayo-badge">EAQ</span></span>
                <span class="toggle-icon">▶</span>
            </div>
            <div class="seccion-content">
                <!-- Datos básicos del ensayo -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="EAQfecha_recepcion">Fecha de Recepción:</label>
                        <input type="date" id="EAQfecha_recepcion" name="EAQfecha_recepcion" value="<?php echo htmlspecialchars($row['EAQfecha_recepcion']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EAQfecha_emision">Fecha de Emisión:</label>
                        <input type="date" id="EAQfecha_emision" name="EAQfecha_emision" value="<?php echo htmlspecialchars($row['EAQfecha_emision']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EAQfecha_ejecucion_ensayo">Fecha de Ejecución:</label>
                        <input type="date" id="EAQfecha_ejecucion_ensayo" name="EAQfecha_ejecucion_ensayo" value="<?php echo htmlspecialchars($row['EAQfecha_ejecucion_ensayo']); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="EAQciudad">Ciudad:</label>
                        <input type="text" id="EAQciudad" name="EAQciudad" value="<?php echo htmlspecialchars($row['EAQciudad']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EAQanalista">Analista:</label>
                        <input type="text" id="EAQanalista" name="EAQanalista" value="<?php echo htmlspecialchars($row['EAQanalista']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="EAQequipo_utilizado">Equipo Utilizado:</label>
                    <input type="text" id="EAQequipo_utilizado" name="EAQequipo_utilizado" value="<?php echo htmlspecialchars($row['EAQequipo_utilizado']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="EAQmtdoprparcion">Método de Preparación:</label>
                    <textarea id="EAQmtdoprparcion" name="EAQmtdoprparcion" rows="3"><?php echo htmlspecialchars($row['EAQmtdoprparcion']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="EAQlugrejecu">Lugar de Ejecución:</label>
                    <input type="text" id="EAQlugrejecu" name="EAQlugrejecu" value="<?php echo htmlspecialchars($row['EAQlugrejecu']); ?>">
                </div>

                <!-- Datos básicos del análisis químico (horizontal) -->
                <h4>Información del Ítem de Ensayo</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label for="EAQidlab">ID Lab:</label>
                        <input type="text" id="EAQidlab" name="EAQidlab[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['idlab'][0] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="EAQidclient">ID Cliente:</label>
                        <input type="text" id="EAQidclient" name="EAQidclient[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['idclient'][0] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="EAQdscrpconidensyo">Descripción del ítem de ensayo:</label>
                    <textarea id="EAQdscrpconidensyo" name="EAQdscrpconidensyo[]" rows="2"><?php echo htmlspecialchars($datos_dinamicos['EAQ']['dscrpconidensyo'][0] ?? ''); ?></textarea>
                </div>

                <!-- Tabla dinámica de resultados -->
                <h4>Resultados del Ensayo de Análisis Químico</h4>
                <div class="dynamic-table-container-wide" id="eaq-container">
                    <table class="dynamic-table-wide">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 200px;">Tipo de Dato</th>
                                <th colspan="9">Parámetros del Ensayo</th>
                            </tr>
                            <tr>
                                <?php for($i = 1; $i <= 9; $i++): ?>
                                    <th style="min-width: 120px;">Param. <?php echo $i; ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="parameter-row">
                                <td class="row-label"><strong>Parámetro medido</strong></td>
                                <?php for($i = 0; $i < 9; $i++): ?>
                                    <td><input type="text" name="EAQpramtro_mddo[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['pramtro_mddo'][$i] ?? ''); ?>" placeholder="Param. <?php echo $i+1; ?>"></td>
                                <?php endfor; ?>
                            </tr>
                            <tr class="results-row">
                                <td class="row-label"><strong>Resultados Obtenidos</strong></td>
                                <?php for($i = 0; $i < 9; $i++): ?>
                                    <td><input type="text" name="EAQrsltds_obtnds[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['rsltds_obtnds'][$i] ?? ''); ?>" placeholder="Resultado <?php echo $i+1; ?>"></td>
                                <?php endfor; ?>
                            </tr>
                            <tr class="units-row">
                                <td class="row-label"><strong>Unidades</strong></td>
                                <?php for($i = 0; $i < 9; $i++): ?>
                                    <td><input type="text" name="EAQunidades[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['unidades'][$i] ?? ''); ?>" placeholder="Unidad <?php echo $i+1; ?>"></td>
                                <?php endfor; ?>
                            </tr>
                            <tr class="uncertainty-row">
                                <td class="row-label"><strong>Incertidumbre expandida Uexp (k=2)</strong></td>
                                <?php for($i = 0; $i < 9; $i++): ?>
                                    <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['incrtdmbrexpnauexspdd'][$i] ?? ''); ?>" placeholder="Incert. <?php echo $i+1; ?>"></td>
                                <?php endfor; ?>
                            </tr>
                            <tr class="method-row">
                                <td class="row-label"><strong>Método de ensayo</strong></td>
                                <?php for($i = 0; $i < 9; $i++): ?>
                                    <td><input type="text" name="EAQmtdo_ensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['EAQ']['mtdo_ensyo'][$i] ?? ''); ?>" placeholder="Método <?php echo $i+1; ?>"></td>
                                <?php endfor; ?>
                            </tr>
                            <tr class="accreditation-row">
                                <td class="row-label"><strong>Acreditado</strong></td>
                                <?php for($i = 0; $i < 9; $i++): ?>
                                    <td>
                                        <select name="EAQacrdtdo[]" style="width: 100%;">
                                            <option value="">-</option>
                                            <option value="Si" <?php echo (($datos_dinamicos['EAQ']['acrdtdo'][$i] ?? '') == 'Si') ? 'selected' : ''; ?>>Sí</option>
                                            <option value="No" <?php echo (($datos_dinamicos['EAQ']['acrdtdo'][$i] ?? '') == 'No') ? 'selected' : ''; ?>>No</option>
                                        </select>
                                    </td>
                                <?php endfor; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="EAQobservaciones_laboratorio">Observaciones Laboratorio:</label>
                        <textarea id="EAQobservaciones_laboratorio" name="EAQobservaciones_laboratorio" rows="3"><?php echo htmlspecialchars($row['EAQobservaciones_laboratorio']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="EAQobservaciones_cliente">Observaciones Cliente:</label>
                        <textarea id="EAQobservaciones_cliente" name="EAQobservaciones_cliente" rows="3"><?php echo htmlspecialchars($row['EAQobservaciones_cliente']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($ensayos['STEM']['activo']): ?>
        <!-- ENSAYO METALOGRÁFICO -->
        <div class="seccion">
            <div class="seccion-header" onclick="toggleSeccion(this)">
                <span>🔬 <?php echo $ensayos['STEM']['nombre']; ?> <span class="ensayo-badge">STEM</span></span>
                <span class="toggle-icon">▶</span>
            </div>
            <div class="seccion-content">
                <!-- Datos básicos del ensayo metalográfico -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="STEMfecha_recepcion">Fecha de Recepción:</label>
                        <input type="date" id="STEMfecha_recepcion" name="STEMfecha_recepcion" value="<?php echo htmlspecialchars($row['STEMfecha_recepcion']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="STEMfecha_emision">Fecha de Emisión:</label>
                        <input type="date" id="STEMfecha_emision" name="STEMfecha_emision" value="<?php echo htmlspecialchars($row['STEMfecha_emision']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="STEMfecha_ejecucion_ensayo">Fecha de Ejecución:</label>
                        <input type="date" id="STEMfecha_ejecucion_ensayo" name="STEMfecha_ejecucion_ensayo" value="<?php echo htmlspecialchars($row['STEMfecha_ejecucion_ensayo']); ?>">
                    </div>
                </div>
                
                <!-- Tabla dinámica REEM -->
                <h4>Resultados del Ensayo Metalográfico</h4>
                <div class="dynamic-table-container-wide">
                    <table class="dynamic-table-wide">
                        <thead>
                            <tr>
                                <th style="min-width: 100px;">ID Lab</th>
                                <th style="min-width: 100px;">ID Cliente</th>
                                <th style="min-width: 150px;">Descripción</th>
                                <th style="min-width: 120px;">Parámetro</th>
                                <th style="min-width: 100px;">Unidades</th>
                                <th style="min-width: 120px;">Resultados</th>
                                <th style="min-width: 140px;">Incertidumbre</th>
                                <th style="min-width: 120px;">Método</th>
                                <th style="min-width: 100px;">Acreditado</th>
                            </tr>
                        </thead>
                        <tbody id="reem-tbody">
                            <?php 
                            $max_reem = max(1, count($datos_dinamicos['REEM']['idlab'] ?? []));
                            for($i = 0; $i < $max_reem; $i++): 
                            ?>
                            <tr>
                                <td><input type="text" name="REEMidlab[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['idlab'][$i] ?? ''); ?>" placeholder="ID Lab"></td>
                                <td><input type="text" name="REEMidclient[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['idclient'][$i] ?? ''); ?>" placeholder="ID Cliente"></td>
                                <td><input type="text" name="REEMdscrpcinensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['dscrpcinensyo'][$i] ?? ''); ?>" placeholder="Descripción del ensayo"></td>
                                <td><input type="text" name="REEMprmtromdido[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['prmtromdido'][$i] ?? ''); ?>" placeholder="Parámetro medido"></td>
                                <td><input type="text" name="REEMunidadades[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['unidadades'][$i] ?? ''); ?>" placeholder="Unidades"></td>
                                <td><input type="text" name="REEMrsultdsobtnds[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['rsultdsobtnds'][$i] ?? ''); ?>" placeholder="Resultados obtenidos"></td>
                                <td><input type="text" name="REEMincrtdmbrexpnauexspdd[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['incrtdmbrexpnauexspdd'][$i] ?? ''); ?>" placeholder="Incertidumbre"></td>
                                <td><input type="text" name="REEMmtdoensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['mtdoensyo'][$i] ?? ''); ?>" placeholder="Método de ensayo"></td>
                                <td><input type="text" name="REEMacredi[]" value="<?php echo htmlspecialchars($datos_dinamicos['REEM']['acredi'][$i] ?? ''); ?>" placeholder="Si/No"></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <div class="btn-group">
                        <button type="button" class="btn-add" onclick="agregarFilaREEM()">Añadir Fila</button>
                        <button type="button" class="btn-remove" onclick="eliminarFilaREEM()">Eliminar Fila</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ($ensayos['STEM']['activo']): ?>
        <!-- ENSAYO METALOGRÁFICO -->
        <div class="seccion">
            <div class="seccion-header" onclick="toggleSeccion(this)">
                <span>🔬 <?php echo $ensayos['STED']['nombre']; ?> <span class="ensayo-badge">STEM</span></span>
                <span class="toggle-icon">▶</span>
            </div>
            <div class="seccion-content">
                <!-- Datos básicos del ensayo metalográfico -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="STEMfecha_recepcion">Fecha de Recepción:</label>
                        <input type="date" id="STEMfecha_recepcion" name="STEMfecha_recepcion" value="<?php echo htmlspecialchars($row['STEMfecha_recepcion']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="STEMfecha_emision">Fecha de Emisión:</label>
                        <input type="date" id="STEMfecha_emision" name="STEMfecha_emision" value="<?php echo htmlspecialchars($row['STEMfecha_emision']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="STEMfecha_ejecucion_ensayo">Fecha de Ejecución:</label>
                        <input type="date" id="STEMfecha_ejecucion_ensayo" name="STEMfecha_ejecucion_ensayo" value="<?php echo htmlspecialchars($row['STEMfecha_ejecucion_ensayo']); ?>">
                    </div>
                </div>
                
                <!-- Tabla dinámica REEM -->
                <h4>Resultados del Ensayo Metalográfico</h4>
                <div class="dynamic-table-container-wide">
                    <table class="dynamic-table-wide">
                        <thead>
                            <tr>
                                <th style="min-width: 100px;">ID Lab</th>
                                <th style="min-width: 100px;">ID Cliente</th>
                                <th style="min-width: 150px;">Descripción</th>
                                <th style="min-width: 120px;">Parámetro</th>
                                <th style="min-width: 100px;">Unidades</th>
                                <th style="min-width: 120px;">Resultados</th>
                                <th style="min-width: 140px;">Incertidumbre</th>
                                <th style="min-width: 120px;">Método</th>
                                <th style="min-width: 100px;">Acreditado</th>
                            </tr>
                        </thead>
                        <tbody id="red-tbody">
                            <?php 
                            $max_reem = max(1, count($datos_dinamicos['RED']['idlab'] ?? []));
                            for($i = 0; $i < $max_reem; $i++): 
                            ?>
                            <tr>
                                <td><input type="text" name="REDidlab[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['idlab'][$i] ?? ''); ?>" placeholder="ID Lab"></td>
                                <td><input type="text" name="REDidclient[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['idclient'][$i] ?? ''); ?>" placeholder="ID Cliente"></td>
                                <td><input type="text" name="REDdescrip[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['descrip'][$i] ?? ''); ?>" placeholder="Descripción del ensayo"></td>
                                <td><input type="text" name="REDpramtromddo[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['pramtromddo'][$i] ?? ''); ?>" placeholder="Parámetro medido"></td>
                                <td><input type="text" name="REDunidades[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['unidades'][$i] ?? ''); ?>" placeholder="Unidades"></td>
                                <td><input type="text" name="REDrsltdsobtndos[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['rsltdsobtndos'][$i] ?? ''); ?>" placeholder="Resultados obtenidos"></td>
                                <td><input type="text" name="REDincertid[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['incertid'][$i] ?? ''); ?>" placeholder="Incertidumbre"></td>
                                <td><input type="text" name="REDmtdoensyo[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['mtdoensyo'][$i] ?? ''); ?>" placeholder="Método de ensayo"></td>
                                <td><input type="text" name="REDacredit[]" value="<?php echo htmlspecialchars($datos_dinamicos['RED']['acredit'][$i] ?? ''); ?>" placeholder="Si/No"></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <div class="btn-group">
                        <button type="button" class="btn-add" onclick="agregarFilaRED()">Añadir Fila</button>
                        <button type="button" class="btn-remove" onclick="eliminarFilaRED()">Eliminar Fila</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Continuar con los otros ensayos siguiendo el mismo patrón... -->

        <div style="margin: 30px 0; text-align: center;">
            <button type="submit" style="background-color: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">Guardar Cambios</button>
            <button type="button" class="btn-back" onclick="window.history.back()" style="background-color: #6c757d; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-left: 10px;">Volver</button>
        </div>
    </form>

    <script>
        function toggleSeccion(header) {
            const content = header.nextElementSibling;
            const icon = header.querySelector('.toggle-icon');
            
            if (content.classList.contains('active')) {
                content.classList.remove('active');
                icon.classList.remove('rotated');
                icon.textContent = '▶';
            } else {
                content.classList.add('active');
                icon.classList.add('rotated');
                icon.textContent = '▼';
            }
        }
        
        function agregarFilaDIE() {
            const tbody = document.getElementById('die-tbody');
            const newRow = tbody.insertRow();
            const campos = [
                {name: 'DIEidlab[]', placeholder: 'ID Lab'},
                {name: 'DIEidclient[]', placeholder: 'ID Cliente'},
                {name: 'DIEdesitensayo[]', placeholder: 'Descripción del ítem'},
                {name: 'DIEpramtromdio[]', placeholder: 'Parámetro medido'},
                {name: 'DIEunidades[]', placeholder: 'Unidades'},
                {name: 'DIErotnidos[]', placeholder: 'Resultados obtenidos'}
            ];
            
            campos.forEach(campo => {
                const cell = newRow.insertCell();
                cell.innerHTML = `<input type="text" name="${campo.name}" value="" placeholder="${campo.placeholder}">`;
            });
        }
        
        function eliminarFilaDIE() {
            const tbody = document.getElementById('die-tbody');
            if (tbody.rows.length > 1) {
                tbody.deleteRow(tbody.rows.length - 1);
            }
        }
        
        function agregarFilaRDE() {
            const tbody = document.getElementById('rde-tbody');
            const newRow = tbody.insertRow();
            const campos = [
                {name: 'RDEidlab[]', placeholder: 'ID Lab'},
                {name: 'RDEidclient[]', placeholder: 'ID Cliente'},
                {name: 'RDEdscrpitmensyo[]', placeholder: 'Descripción del ítem'},
                {name: 'RDEprmtromdido[]', placeholder: 'Parámetro medido'},
                {name: 'RDEunidades[]', placeholder: 'Unidades'},
                {name: 'RDErsultdsobtnds[]', placeholder: 'Resultados obtenidos'},
                {name: 'RDEincrtdmbrexpnddauexp[]', placeholder: 'Incertidumbre'},
                {name: 'RDEmtdoensyo[]', placeholder: 'Método de ensayo'}
            ];
            
            campos.forEach(campo => {
                const cell = newRow.insertCell();
                cell.innerHTML = `<input type="text" name="${campo.name}" value="" placeholder="${campo.placeholder}">`;
            });
            
            // Celda para input de acreditado
            const acreditadoCell = newRow.insertCell();
            acreditadoCell.innerHTML = `<input type="text" name="RDEacredit[]" value="" placeholder="Si/No">`;
        }
        
        function agregarFilaREDE() {
            const tbody = document.getElementById('rede-tbody');
            const newRow = tbody.insertRow();
            const campos = [
                {name: 'REDEidlab[]', placeholder: 'ID Lab'},
                {name: 'REDEidclient[]', placeholder: 'ID Cliente'},
                {name: 'REDEdscrpitmensyo[]', placeholder: 'Descripción del ítem'},
                {name: 'REDEprmtromdido[]', placeholder: 'Parámetro medido'},
                {name: 'REDEunidad[]', placeholder: 'Unidades'},
                {name: 'REDErsultdsobtnds[]', placeholder: 'Resultados obtenidos'},
                {name: 'REDEinctdmbrexpnddauexp[]', placeholder: 'Incertidumbre'},
                {name: 'REDEmtdoesyo[]', placeholder: 'Método de ensayo'}
            ];
            
            campos.forEach(campo => {
                const cell = newRow.insertCell();
                cell.innerHTML = `<input type="text" name="${campo.name}" value="" placeholder="${campo.placeholder}">`;
            });
            
            // Celda para input de acreditado
            const acreditadoCell = newRow.insertCell();
            acreditadoCell.innerHTML = `<input type="text" name="REDEacredit[]" value="" placeholder="Si/No">`;
        }
        
        function eliminarFilaREDE() {
            const tbody = document.getElementById('rede-tbody');
            if (tbody.rows.length > 1) {
                tbody.deleteRow(tbody.rows.length - 1);
            }
        }
        
        
        function agregarFilaREEM() {
            const tbody = document.getElementById('reem-tbody');
            const newRow = tbody.insertRow();
            const campos = [
                {name: 'REEMidlab[]', placeholder: 'ID Lab'},
                {name: 'REEMidclient[]', placeholder: 'ID Cliente'},
                {name: 'REEMdscrpcinensyo[]', placeholder: 'Descripción del ensayo'},
                {name: 'REEMprmtromdido[]', placeholder: 'Parámetro medido'},
                {name: 'REEMunidadades[]', placeholder: 'Unidades'},
                {name: 'REEMrsultdsobtnds[]', placeholder: 'Resultados obtenidos'},
                {name: 'REEMincrtdmbrexpnauexspdd[]', placeholder: 'Incertidumbre'},
                {name: 'REEMmtdoensyo[]', placeholder: 'Método de ensayo'}
            ];
            
            campos.forEach(campo => {
                const cell = newRow.insertCell();
                cell.innerHTML = `<input type="text" name="${campo.name}" value="" placeholder="${campo.placeholder}">`;
            });
            
            // Celda para input de acreditado (no select)
            const acreditadoCell = newRow.insertCell();
            acreditadoCell.innerHTML = `<input type="text" name="REEMacredi[]" value="" placeholder="Si/No">`;
        }
        
        function eliminarFilaREEM() {
            const tbody = document.getElementById('reem-tbody');
            if (tbody.rows.length > 1) {
                tbody.deleteRow(tbody.rows.length - 1);
            }
        }
        
        
        function agregarFilaRED() {
            const tbody = document.getElementById('red-tbody');
            const newRow = tbody.insertRow();
            const campos = [
                {name: 'REDidlab[]', placeholder: 'ID Lab'},
                {name: 'REDidclient[]', placeholder: 'ID Cliente'},
                {name: 'REDdescrip[]', placeholder: 'Descripción del ensayo'},
                {name: 'REDpramtromddo[]', placeholder: 'Parámetro medido'},
                {name: 'REDunidades[]', placeholder: 'Unidades'},
                {name: 'REDrsltdsobtndos[]', placeholder: 'Resultados obtenidos'},
                {name: 'REDincertid[]', placeholder: 'Incertidumbre'},
                {name: 'REDmtdoensyo[]', placeholder: 'Método de ensayo'}
            ];
            
            campos.forEach(campo => {
                const cell = newRow.insertCell();
                cell.innerHTML = `<input type="text" name="${campo.name}" value="" placeholder="${campo.placeholder}">`;
            });
            
            // Celda para input de acreditado (no select)
            const acreditadoCell = newRow.insertCell();
            acreditadoCell.innerHTML = `<input type="text" name="REDacredit[]" value="" placeholder="Si/No">`;
        }
        
        function eliminarFilaRED() {
            const tbody = document.getElementById('red-tbody');
            if (tbody.rows.length > 1) {
                tbody.deleteRow(tbody.rows.length - 1);
            }
        }
        // Abrir la primera sección por defecto
        document.addEventListener('DOMContentLoaded', function() {
            const firstHeader = document.querySelector('.seccion-header');
            if (firstHeader) {
                toggleSeccion(firstHeader);
            }
        });
    </script>
</body>
</html>