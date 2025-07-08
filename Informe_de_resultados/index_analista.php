<?php session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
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

// Obtener registro_id solo para cargar datos del formulario (NO para observaciones)
$registro_id = null;
$datos_registro = [];

// Prioridad: GET > POST > SESSION
if (isset($_GET['id']) && !empty($_GET['id']) && is_numeric($_GET['id'])) {
    $registro_id = intval($_GET['id']);
    $_SESSION['registro_id'] = $registro_id;
} elseif (isset($_POST['registro_id']) && !empty($_POST['registro_id']) && is_numeric($_POST['registro_id'])) {
    $registro_id = intval($_POST['registro_id']);
    $_SESSION['registro_id'] = $registro_id;
} elseif (isset($_SESSION['registro_id']) && !empty($_SESSION['registro_id'])) {
    $registro_id = intval($_SESSION['registro_id']);
}

// Cargar datos del registro SOLO para llenar campos del formulario (NO observaciones)
if ($registro_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM f055 WHERE id = ?");
        $stmt->bind_param("i", $registro_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $datos_registro = $row;
        }
    } catch(Exception $e) {
        $error = "Error al cargar datos: " . $e->getMessage();
    }
}

// SIEMPRE obtener el template más reciente para las observaciones
$observaciones_template = '';
try {
    $stmt = $conn->prepare("SELECT observaciones_template FROM f055 WHERE observaciones_template IS NOT NULL AND observaciones_template != '' ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $observaciones_template = $row['observaciones_template'];
    }
} catch(Exception $e) {
    error_log("Error al cargar template: " . $e->getMessage());
}

// Si no hay template, usar observaciones por defecto
if (empty($observaciones_template)) {
    $observaciones_template = "1. No se aplica muestreo, el ítem de ensayo es suministrado por el cliente a los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS.\n\n2. Este informe emitido por los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS, contiene los resultados únicamente de los ítems sometidos a ensayo.\n\n3. Información adicional se puede consultar en los registros de los laboratorios del SENA - REGIONAL DISTRITO CAPITAL - CENTRO DE MATERIALES Y ENSAYOS.";
}

// Procesar formulario de actualización (simplificado)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    
    // Procesar datos del formulario principal
    if ($_POST['accion'] === 'guardar_registro') {
        // Redirigir a datos_guardados.php para procesar
        header("Location: datos_guardados.php");
        exit();
    }
}

// Función para obtener valor del campo (de la BD o POST) - NO para observaciones
function obtenerValor($campo, $datos_registro = [], $default = '') {
    if (isset($_POST[$campo])) {
        return $_POST[$campo];
    }
    return $datos_registro[$campo] ?? $default;
}
// Datos del cliente (ejemplo de valores por defecto)
$datos_cliente = [
    'id_informe' => '',
    'cotizacion' => '',
    'nombre_empresa' => '',
    'nit' => '',
    'nombre_cliente' => '',
    'direccion' => '',
    'ciudad' => '',
    'telefono' => '',
    'email' => ''
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informe de Resultados</title>
    <link rel="stylesheet" href="..\View\styles\css\f055_index.css?v=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div id="modal">
        <div id="modal-content">
            <h2>Seleccione una opción</h2>
            <button class="btn btn-primary" id="btn-acreditado">Acreditado</button>
            <button class="btn btn-primary" id="btn-no-acreditado">No acreditado</button>
            <a class='btn-editar' href='../registros_informe_de_resultados/index_analista.php?id=" . $row["id"] . "'>registros</a>
            <a class="back-btn" href="../cliente/index.php" id="btn-volver">Volver</a>
        </div>
    </div>
    <br>
    <header>
        <div class="left">
            <h2>CENTRO DE MATERIALES Y ENSAYOS</h2>
            <h2>REGIONAL DISTRITO CAPITAL</h2>
        </div>
        <div class="center">
            <h1>Informe De Resultados</h1>
        </div>
            <div class="right">
                <img id="onac" src="../img/onac.png" alt="Imagen 1"> <!-- Imagen ONAC que será controlada -->
                <img src="../img/sena.png" alt="Imagen 2">
            </div>
        </div>
    </header>
  <!-- Debug Info -->
    <div class="debug-info" style="background: #f8f9fa; padding: 10px; margin: 10px; border-radius: 5px;">
        <strong>Debug Info:</strong><br>
        Registro ID: <?php echo $registro_id ? $registro_id : 'NO DEFINIDO'; ?><br>
        Session Usuario: <?php echo $_SESSION["id"] ?? 'NO DEFINIDO'; ?><br>
        Observaciones cargadas: <?php echo !empty($observaciones_guardadas) ? 'SÍ (' . strlen($observaciones_guardadas) . ' chars)' : 'NO'; ?>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert-error" style="background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border-radius: 5px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert-success" style="background: #d4edda; color: #155724; padding: 15px; margin: 10px; border-radius: 5px;">
            <?php 
            echo htmlspecialchars($_SESSION['mensaje']); 
            unset($_SESSION['mensaje']);
            ?>
        </div>
    <?php endif; ?>
<form action="datos_guardados.php" method="POST" id="form" enctype="multipart/form-data">
    <div class="search-container">
        <input type="text" id="id_lab" placeholder="ID Informe">
    </div>
        <table>
            <tr>
                <th colspan="4" class="header">DATOS DEL CLIENTE</th>
            </tr>
            <tr>
                <th class="row-label">No. Cotización</th>
                <td colspan="3"><input type="text" id="cotizacion" name="cotizacion" required ></td>
            </tr>
            <tr>
                <th class="row-label">Nombre de la empresa / cliente</th>
                <td><input type="text" id="nombre_empresa" name="nombre_empresa"required ></td>
                <th class="row-label">NIT</th>
                <td><input type="text" id="nit" name="nit"required ></td>
            </tr>
            <tr>
                <th class="row-label">Nombre del contacto</th>
                <td colspan="3"><input type="text" id="nombre_cliente" name="nombre_cliente" required></td>
            </tr>
            <tr>
                <th class="row-label">Dirección</th>
                <td><input type="text" id="direccion" name="direccion" required></td>
                <th class="row-label">Ciudad</th>
                <td><input type="text" id="ciudad" name="ciudad" required ></td>
            </tr>
            <tr>
                <th class="row-label">Teléfono</th>
                <td><input type="text" id="telefono" name="telefono" required></td>
                <th class="row-label">E-mail</th>
                <td><input type="text" id="email" name="email" required></td>
            </tr>
        </table>
        <table class="informe">
            <thead>
                <th colspan="4">
                    <select name="tipo_ensayo_traccion_tension" id= "ensayo_titulo" class="ensayo-titulo" onchange="actualizarCampos()">
                        <option value="ENSAYO : TRACCIÓN / TENSIÓN">ENSAYO : TRACCIÓN / TENSIÓN</option>
                        <option value="ENSAYO DE COMPRESIÓN">ENSAYO DE COMPRESIÓN</option>
                        <option value="TRACCIÓN / TENSIÓN EN POLÍMEROS">TRACCIÓN / TENSIÓN EN POLÍMEROS</option>
                        <option value="FLEXIÓN EN POLÍMEROS">FLEXIÓN EN POLÍMEROS</option>
                        <option value="ENSAYO DE DOBLEZ">ENSAYO DE DOBLEZ</option>
                        <option value="ENSAYO DE SANIDAD">ENSAYO DE SANIDAD</option>
                        <option value="ENSAYO DE FLEXIÓN">ENSAYO DE FLEXIÓN</option>
                    </select>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Fecha de recepción ítem ensayo:</td>
                    <td><input type="date" class="fecha_recepcion_item" name="ETTfecha_recepcion"></td>
                       <th class="row-label">Fecha Ejecucion Ensayo</th>
                    <td colspan="3"><input type="date" id="fechaEjecucionEnsayo" name="ETTfecha_ejecucion_ensayo"></td>
                </tr>
                <tr>
                    <td>Fecha emisión del informe:</td>
                    <td><input type="date" id="fechaEmision" name="ETTfecha_emision"></td>
                    <td>Ciudad de emisión el informe:</td>
                    <td><input type="text" id="ciudadEmision" name="ETTciudad"></td>
                </tr>
                <tr>
                    <td>Analista:</td>
                    <td colspan="3">
                        <select name="ETTanalista" id="analista">
                            <option value="">Seleccione un analista</option>
                            <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                            <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                            <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                            <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                            <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Equipo utilizado:</td>
                    <td colspan="3"><input type="text" id="equipo_utilizado" name="ETTequipo_utilizado"></td>
                </tr>
                <tr>
                    <td>Método de preparación del ítem de ensayo:</td>
                    <td colspan="3"><input type="text" id="metodo_preparacion" name="ETTmetdoprepacionensa"></td>
                </tr>
                <tr>
                    <td>Lugar de ejecución del ensayo:</td>
                    <td colspan="3"><input type="text" id="lugar_ejecucion" name="ETTlugrejecu"></td>
                </tr>
            </tbody>
        </table>



        <table class="informe" id="datos-item-ensayo">
            <thead>
                <tr>
                    <th colspan="6">DATOS ÍTEM(S) DE ENSAYO</th>
                </tr>
                <tr>
                    <th class="id-lab">ID Lab</th>
                    <th class="id-cliente">ID Cliente</th>
                    <th class="descripcion-item">Descripción del ítem de ensayo</th>
                    <th class="parametro-medido">Parámetro medido</th>
                    <th class="unidades">Unidades</th>
                    <th class="resultados-obtenidos">Resultados obtenidos</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="DIEidlab[]" oninput="buscarResultados(this)"></td>
                    <td><input type="text" name="DIEidclient[]"></td>
                    <td><input type="text" name="DIEdesitensayo[]"></td>
                    <td><input type="text" name="DIEpramtromdio[]"></td>
                    <td><input type="text" name="DIEunidades[]"></td>
                    <td><input type="text" name="DIErotnidos[]"></td>
                </tr>
            </tbody>
        </table>

        <table class="informe" id="resultado-ensayo">
            <thead>
                <tr>
                    <th colspan="9">RESULTADO DEL ENSAYO</th>
                </tr>
                <tr>
                    <th class="id-lab">ID Lab</th>
                    <th class="id-cliente">ID Cliente</th>
                    <th class="descripcion-item">Descripción del ítem de ensayo</th>
                    <th class="parametro-medido">Parámetro medido</th>
                    <th class="unidades">Unidades</th>
                    <th class="resultados-obtenidos">Resultados obtenidos</th>
                    <th class="incertidumbre">Incertidumbre expandida Uexp 95% (k = 2)</th>
                    <th class="metodo-ensayo">Método de ensayo</th>
                    <th class="acreditado">Acreditado</th>
                </tr>
            </thead>
            <tbody>
            <tr>
                <td><input type="text" name="RDEidlab[]" oninput="llamarDatosResultadoDensidad(this)"></td>
                <td><input type="text" name="RDEidclient[]"></td>
                <td><input type="text" name="RDEdscrpitmensyo[]"></td>
                <td>
                    <select id="ensayo-a-realizar" name="RDEprmtromdido[]" style="width: 450px;" onchange="actualizarParametros(this)">
                        <option value="">Seleccione un ensayo o parámetro de medida</option>
                    </select>
                </td>
                <td><input type="text" name="RDEunidades[]" class="parametro-medida"></td>
                <td><input type="text" name="RDErsultdsobtnds[]"></td>
                <td><input type="text" class="resultados-obtenidos" name="RDEincrtdmbrexpnddauexp[]" ></td>
                <td><input type="text" class="incertidumbre" name="RDEmtdoensyo[]" onchange="validarAcreditacion(this)"></td>
                <td><input type="text" name="RDEacredit[]"></td>
            </tr>
            </tbody>
        </table>
    

        <div class="table-controls">
            <div class="control-group">
                <button class="button" type="button" onclick="agregarFila('datos-item-ensayo')">AGREGAR ITEM(S)</button>
                <button class="button" type="button" onclick="eliminarFila('datos-item-ensayo')">ELIMINAR ITEM(S)</button>
            </div>
            <div class="control-group">
                <button class="button" type="button" onclick="agregarFila('resultado-ensayo', true)">AGREGAR RESULTADO</button>
                <button class="button" type="button" onclick="eliminarFila('resultado-ensayo')">ELIMINAR RESULTADO</button>
            </div>
        </div>

        <table>
            <tr>
                <th>OBSERVACIONES LABORATORIO</th>
            </tr>
            <tr>
                <td class="note"><textarea id="observacionesLaboratorio" name="ETTobservaciones_laboratorio[]" placeholder="Incertidumbre expandida Uexp NR: No reporta"></textarea></td>
            </tr>
            <tr>
                <td><textarea  id="obserNa" name="ETTobservaciones_laboratorio[]"></textarea></td>
            </tr>
        </table>
        <table>
            <tr>
                <th>OBSERVACIONES CLIENTE</th>
            </tr>
            <tr>
                <td><textarea  id="obserclient" name="ETTobservaciones_cliente" placeholder="Escriba aquí sus observaciones..."></textarea></td>
            </tr>
        </table>
<div class="upload-section">
        <!-- Columna de imágenes -->
        <div class="column image-section">
            <h3 class="h3title">🔬 Imágenes del Ensayo Metalográfico (Máximo 3)</h3>
            <div class="image-upload-container" data-ensayo="ETT">
                <!-- Área de imágenes -->
                <div class="image-slots">
                    <div class="image-slot" data-slot="1">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="2">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="3">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                </div>
                
                <!-- Input file oculto - ESTO FALTABA EN TU CÓDIGO -->
                <input type="file" class="hidden" accept="image/*">
                
                <!-- Campos hidden corregidos -->
                <input type="hidden" name="ETT_imagen_1" id="ETT_imagen_1">
                <input type="hidden" name="ETT_imagen_2" id="ETT_imagen_2">
                <input type="hidden" name="ETT_imagen_3" id="ETT_imagen_3">
            </div>
        </div>

        <!-- Columna de observaciones -->
        <div class="column obs-section">
            <h2 class="h2obs">Observaciones</h2>
            <div class="observaciones-area">
                <textarea class="obs-textarea" name="ETT_observacionesimg" rows="6" placeholder="Escribe aquí tus observaciones..."></textarea>
            </div>
        </div>
    </div>
</div>
    </div>
        <table> 
            <thead>
                <tr>
                    <th colspan="4" class="header">
                        <select name="tipo_ensayo_dureza_HRBW" id="tipo_ensayo" style="width: 100%;">
                            <option value="ENSAYO DE DUREZA HRC / HRB">ENSAYO DE DUREZA HRC / HRB</option>
                            <option value="ENSAYO DE DUREZA HRBW">ENSAYO DE DUREZA HRBW</option>
                            <option value="ENSAYO DE DUREZA HRC">ENSAYO DE DUREZA HRC</option>
                            <option value="ENSAYO DE DUREZA VICKERS">ENSAYO DE DUREZA VICKERS</option>
                            <option value="ENSAYO DE DUREZA SHORE DE POLÍMEROS">ENSAYO DE DUREZA SHORE DE POLÍMEROS</option>
                        </select>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Fecha de recepción ítem ensayo:</td>
                    <td><input type="date" class="fecha_recepcion_item" name="EDDfecha_recepcion"></td>
                    <th class="row-label">Fecha Ejecucion Ensayo</th>
                    <td colspan="3"><input type="date" id="fecha_ejecucion_ensayo" name="EDDfecha_ejecucion"></td>
                </tr>
                <tr>
                    <td>Fecha emisión del informe:</td>
                    <td><input type="date" name="EDDfecha_emision"></td>
                    <td>Ciudad de emisión del informe:</td>
                    <td><input type="text" name="EDDciudad"></td>
                </tr>
                <tr>
                    <td>Analista:</td>
                    <td colspan="3">
                        <select name="EDDanalis">
                            <option value="">Seleccione un analista</option>
                            <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                            <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                            <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                            <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                            <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Equipo utilizado:</td>
                    <td colspan="3"><input type="text" name="EDDequipo_utilizado" id="EDDequipo_utilizado" style="width: 100%;"></td>
                </tr>
                <tr>
                    <td>Método de preparación del ítem de ensayo:</td>
                    <td colspan="3"><input type="text" name="EDDmtdopreprcionesyo" id="EDDmetodo_preparacion" style="width: 100%;"></td>
                </tr>
                <tr>
                    <td>Lugar de ejecución del ensayo:</td>
                    <td colspan="3"><input type="text" name="EDDlgarejecu" id="EDDlugar_ejecucion" style="width: 100%;"></td>
                </tr>
            </tbody>
        </table>

        <div class="table-container">
            <table class="result-table">
                <thead>
                    <tr>
                        <th colspan="9" class="result-header">RESULTADO DEL ENSAYO</th>
                    </tr>
                    <tr>
                        <th>ID Lab</th>
                        <th>ID Cliente</th>
                        <th>Descripción del Ítem de ensayo</th>
                        <th>Parámetro medido</th>
                        <th>Unidades</th>
                        <th>Resultados obtenidos</th>
                        <th>Incertidumbre expandida Uexp 95% (k = 2)</th>
                        <th>Método de ensayo</th>
                        <th>Acreditado</th>
                    </tr>
                </thead>
                <tbody id="result-body">
                    <tr>
                        <td><input type="text" name="REDEidlab[]" id="idLab"></td>
                        <td><input type="text" name="REDEidclient[]" id="idCliente"></td>
                        <td><input type="text" name="REDEdscrpitmensyo[]" id="descripcionItem"></td>
                        <td><input type="text" name="REDEprmtromdido[]" id="parametroMedido"></td>
                        <td><input type="text" name="REDEunidad[]" id="unidades"></td>
                        <td><input type="text" name="REDErsultdsobtnds[]" id="resultados"></td>
                        <td><input type="text" name="REDEinctdmbrexpnddauexp[]" id="incertidumbre"></td>
                        <td><input type="text" name="REDEmtdoesyo[]" id="metodoEnsayo"></td>
                        <td><input type="text" name="REDEacredit[]" id="acreditado"></td>
                    </tr>
                </tbody>
            </table>
            <div class="button-container" style="margin-top: 10px;">
                <button type="button" id="addRow">Añadir</button>
                <button type="button" id="deleteRow">Eliminar</button>
            </div>
        </div>
        <table>
            <tr>
                <th>OBSERVACIONES LABORATORIO</th>
            </tr>
            <tr>
                <td class="note"><textarea name ="EDDobservaciones_laboratorio[]" id="EDDobservaciones_laboratorio" ></textarea></td>
          </tr>
            <tr>
                <td><textarea  id="obserNa" name="EDDobservaciones_laboratorio[]"></textarea></td>
            </tr>
        </table>

        <table>
            <tr>
                <th>OBSERVACIONES CLIENTE</th>
            </tr>
            <tr>
                <td><textarea name="EDDobservaciones_cliente" id="observaciones_cliente" placeholder="Escriba aquí sus observaciones..."></textarea></td>
            </tr>
        </table> 
<div class="upload-section">
        <!-- Columna de imágenes -->
        <div class="column image-section">
            <h3 class="h3title">🔬 Imágenes del Ensayo Metalográfico (Máximo 3)</h3>
            <div class="image-upload-container" data-ensayo="EDD">
                <!-- Área de imágenes -->
                <div class="image-slots">
                    <div class="image-slot" data-slot="1">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="2">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="3">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                </div>
                
                 <!-- Input selector (sin name) -->
            <input type="file" class="hidden" accept="image/*">
            
            <!-- Inputs reales del formulario -->
            <input type="file" name="EDD_imagen_1" class="hidden" accept="image/*">
            <input type="file" name="EDD_imagen_2" class="hidden" accept="image/*">
            <input type="file" name="EDD_imagen_3" class="hidden" accept="image/*">
            </div>
        </div>

        <!-- Columna de observaciones -->
        <div class="column obs-section">
            <h2 class="h2obs">Observaciones</h2>
            <div class="observaciones-area">
                <textarea class="obs-textarea" name="EDD_observacionesimg" rows="6" placeholder="Escribe aquí tus observaciones..."></textarea>
            </div>
        </div>
    </div>
</div>
        <br>
        <table>
            <tr>
                <th colspan="4">
                    <select name="tipo_ensayo_analisis_quimico" id="tipo_analisis" style="width: 100%;">
                        <option value="">Seleccione un análisis químico</option>
                        <option value="ANÁLISIS QUÍMICO POR ESPECTROMETRIA DE EMISIÓN ÓPTICA">ANÁLISIS QUÍMICO POR ESPECTROMETRIA DE EMISIÓN ÓPTICA</option>
                        <option value="ANÁLISIS QUÍMICO POR FLUORESCENCIA DE RAYOS X">ANÁLISIS QUÍMICO POR FLUORESCENCIA DE RAYOS X</option>
                        <option value="ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS">ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS</option>
                    </select>
                </th>
            </tr>
            <tr>
                <td>Fecha de recepción ítem ensayo:</td>
                <td><input type="date" class="fecha_recepcion_item" name="EAQfecha_recepcion"></td>
                <td>Fecha ejecución del ensayo:</td>
                <td><input type="date" name="EAQfecha_ejecucion_ensayo"></td>
            </tr>
            <tr>
                <td>Fecha emisión del informe:</td>
                <td><input type="date" name="EAQfecha_emision"></td>
                <td>Ciudad de emisión del informe:</td>
                <td><input type="text" name="EAQciudad"></td>
            </tr>
            <tr>
                <td>Analista:</td>
                <td colspan="3">
                    <select name="EAQanalista" id="analista_quimico" style="width: 100%;">
                        <option value="">Seleccione un analista</option>
                        <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                        <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                        <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                        <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                        <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Equipo utilizado:</td>
                <td colspan="3"><input type="text" name="EAQequipo_utilizado" id="equipo_utilizado_quimico" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Método de preparación del ítem de ensayo:</td>
                <td colspan="3"><input type="text" name="EAQmtdoprparcion" id="metodo_preparacion_quimico" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Lugar de ejecución del ensayo:</td>
                <td colspan="3"><input type="text" name="EAQlugrejecu" id="lugar_ejecucion_quimico" style="width: 100%;"></td>
            </tr>
        </table>
         <div class='dynamic-table' id="tablas-container">
            <table>
                <tr>
                    <th>ID Lab</th>
                    <td colspan='2'><input type='text' name='EAQidlab[]' oninput='buscarDatos(this)'></td>
                    <th>ID Cliente</th>
                    <td colspan='2'><input type='text' name='EAQidclient[]'></td>
                    <th>Descripción del ítem de ensayo</th>
                    <td colspan='2'><input type='text' name='EAQdscrpconidensyo[]'></td>
                </tr>
                <tr class='parameter'>
                    <td>Parámetro medido</td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                </tr>
                <tr>
                    <td>Resultados Obtenidos</td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                </tr>
                <tr>
                    <td>Unidades</td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                </tr>
                <tr>
                    <td>Incertidumbre expandida Uexp (k=2)</td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                </tr>
                <tr>
                    <td>Método de ensayo</td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                </tr>
                <tr>
                    <td>Acreditado</td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                </tr>
            </table>
            <button type="button" class="btn-descargar"onclick="descargarExcel()">Descargar Excel</button>
            <button type="button" class="btn-subir"onclick="subirExcel()">Subir Excel</button>
            <input type="file" id="archivoExcel" name="archivo" style="display:none" onchange="enviarArchivo(this)">
            <button type="button" onclick="agregarTabla()">Añadir</button>
        </div>
        <table>
        <tr>
            <th>OBSERVACIONES LABORATORIO</th>
        </tr>
        <tr>
            <td class="note"><textarea name="EAQobservaciones_laboratorio[]" id="EAQobservaciones_laboratorio" ></textarea></td>
        </tr>
        <tr>
            <td><textarea id="observaciones_na" name="EAQobservaciones_laboratorio[]" placeholder="#N/A"></textarea></td>
        </tr>
    </table>
    <table>
        <tr>
            <th>OBSERVACIONES CLIENTE</th>
        </tr>
        <tr>
            <td><textarea name="EAQobservaciones_cliente" id="observaciones_cliente" placeholder="Escriba aquí sus observaciones..."></textarea></td>
        </tr>
    </table>
   <div class="upload-section">
        <!-- Columna de imágenes -->
        <div class="column image-section">
            <h3 class="h3title">🔬 Imágenes del Ensayo Metalográfico (Máximo 3)</h3>
            <div class="image-upload-container" data-ensayo="EAQ">
                <!-- Área de imágenes -->
                <div class="image-slots">
                    <div class="image-slot" data-slot="1">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="2">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="3">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                </div>
                
                <!-- Input selector (sin name) -->
            <input type="file" class="hidden" accept="image/*">
            
            <!-- Inputs reales del formulario -->
            <input type="file" name="EAQ_imagen_1" class="hidden" accept="image/*">
            <input type="file" name="EAQ_imagen_2" class="hidden" accept="image/*">
            <input type="file" name="EAQ_imagen_3" class="hidden" accept="image/*">
            </div>
        </div>

        <!-- Columna de observaciones -->
        <div class="column obs-section">
            <h2 class="h2obs">Observaciones</h2>
            <div class="observaciones-area">
                <textarea class="obs-textarea" name="EAQ_observacionesimg" rows="6" placeholder="Escribe aquí tus observaciones..."></textarea>
            </div>
        </div>
    </div>
</div>
    <?php
    function generarTabla($eliminar = true) {
        $eliminarButton = $eliminar ? "<button class='delete-button' type='button' onclick='eliminarTabla(this)'>Eliminar</button>" : "";
        return "
        <div class='dynamic-table'>
            <table>
                <tr>
                    <th>ID Lab</th>
                    <td colspan='2'><input type='text' name='EAQidlab[]' oninput='buscarDatos(this)'></td>
                    <th>ID Cliente</th>
                    <td colspan='2'><input type='text' name='EAQidclient[]'></td>
                    <th>Descripción del ítem de ensayo</th>
                    <td colspan='2'><input type='text' name='EAQdscrpconidensyo[]'></td>
                </tr>
                <tr class='parameter'>
                    <td>Parámetro medido</td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                    <td><input type='text' name='EAQpramtro_mddo[]'></td>
                </tr>
                <tr>
                    <td>Resultados Obtenidos</td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                    <td><input type='text' name='EAQrsltds_obtnds[]'></td>
                </tr>
                <tr>
                    <td>Unidades</td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                    <td><input type='text' name='EAQunidades[]'></td>
                </tr>
                <tr>
                    <td>Incertidumbre expandida Uexp (k=2)</td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                    <td><input type='text' name='EAQincrtdmbrexpnauexspdd[]'></td>
                </tr>
                <tr>
                    <td>Método de ensayo</td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                    <td><input type='text' name='EAQmtdo_ensyo[]'></td>
                </tr>
                <tr>
                    <td>Acreditado</td>
                    <td><input type'text'  name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                    <td><input type='text' name='EAQacrdtdo[]'></td>
                </tr>
            </table>
            $eliminarButton
        </div>
        ";
    }
    ?>

    <br>
    <table class="informe">
        <thead>
            <tr>
                <th colspan="4">
                    <select name="tipo_ensayo_metalografico" id="tipo_ensayo_metalografico" style="width: 100%;">
                        <option value="">Seleccione un tipo de ensayo metalográfico</option>
                        <option value="ENSAYO METALOGRÁFICO - EVALUACIÓN MICROESTRUCTURAL">ENSAYO METALOGRÁFICO - EVALUACIÓN MICROESTRUCTURAL</option>
                        <option value="ENSAYO METALOGRÁFICO - EVALUACIÓN DE MICROESTRUCTURA DE GRAFITO">ENSAYO METALOGRÁFICO - EVALUACIÓN DE MICROESTRUCTURA DE GRAFITO</option>
                        <option value="ENSAYO METALOGRÁFICO - TAMAÑO DE GRANO">ENSAYO METALOGRÁFICO - TAMAÑO DE GRANO</option>
                        <option value="ENSAYO METALOGRÁFICO - IDENTIFICACIÓN DE FASES Y MICROCONSTITUYENTES">ENSAYO METALOGRÁFICO - IDENTIFICACIÓN DE FASES Y MICROCONSTITUYENTES</option>
                        <option value="ENSAYO METALOGRÁFICO - ESPESOR DE CAPA DECARBURADA">ENSAYO METALOGRÁFICO - ESPESOR DE CAPA DECARBURADA</option>
                        <option value="ENSAYO MACROATAQUE">ENSAYO MACROATAQUE</option>
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Fecha de recepción ítem ensayo:</td>
                <td><input type="date" class="fecha_recepcion_item" name="STEMfecha_recepcion"></td>
                <td>Fecha ejecución del ensayo:</td>
                <td class="highlight"><input type="date" name="STEMfecha_ejecucion_ensayo"></td>
            </tr>
            <tr>
                <td>Fecha emisión del informe:</td>
                <td><input type="date" name="STEMfecha_emision"></td>
                <td>Ciudad de emisión del informe:</td>
                <td><input type="text" name="STEDciudad"></td>
            </tr>
            <tr>
                <td>Analista:</td>
                <td colspan="3">
                    <select name="STEManalista" id="analista_metalografico" style="width: 100%;">
                        <option value="">Seleccione un analista</option>
                        <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                        <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                        <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                        <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                        <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Equipo utilizado:</td>
                <td colspan="3"><input type="text" name="STEMequipo_utilizado" id="equipo_utilizado_metalografico" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Método de preparación del ítem de ensayo:</td>
                <td colspan="3"><input type="text" name="STEMmtodopreparacionensa" id="metodo_preparacion_metalografico" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Lugar de ejecución del ensayo:</td>
                <td colspan="3"><input type="text" name="STEMlugrejecu" id="lugar_ejecucion_metalografico" style="width: 100%;"></td>
            </tr>
        </tbody>
    </table>

    <div class="microestructural-table-container">
        <table class="microestructural-table" id="tabla-resultado-microestructural">
            <thead>
                <tr>
                    <th colspan="9">RESULTADO DE ENSAYO</th>
                </tr>
                <tr>
                    <th>ID Lab</th>
                    <th>ID Cliente</th>
                    <th>Descripción del ítem de ensayo</th>
                    <th>Parámetro medido</th>
                    <th>Unidades</th>
                    <th>Resultados obtenidos</th>
                    <th>Incertidumbre expandida Uexp (k=2)</th>
                    <th>Método de ensayo</th>
                    <th>Acreditado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="REEMidlab[]" style="width: 100%;" oninput="llamarDatosResultadoMicroestructural(this)"></td>
                    <td><input type="text" name="REEMidclient[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMdscrpcinensyo[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMprmtromdido[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMunidadades[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMrsultdsobtnds[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMincrtdmbrexpnauexspdd[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMmtdoensyo[]" style="width: 100%;"></td>
                    <td><input type="text" name="REEMacredi[]" style="width: 100%;"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="microestructural-controls">
        <button type="button" onclick="agregarFilaMicroestructural()">Añadir</button>
        <button type="button" onclick="eliminarFilaMicroestructural()">Eliminar</button>
    </div>
    <table>
        <tr>
            <th>OBSERVACIONES LABORATORIO</th>
        </tr>
        <tr>
            <td class="note"><textarea name="REMEMFHobservaciones_laboratorio[]" id="REMEMFobservaciones_laboratorio" ></textarea></td>
        </tr>
        <tr>
            <td><textarea name="REMEMFHobservaciones_laboratorio[]" id="observaciones_na" ></textarea></td>
        </tr>
    </table>
    <table>
        <tr>
            <th>OBSERVACIONES CLIENTE</th>
        </tr>
        <tr>
            <td><textarea name="REMEMFHobservaciones_cliente" id="observaciones_cliente" ></textarea></td>
        </tr>
    </table>
   <div class="upload-section">
        <!-- Columna de imágenes -->
        <div class="column image-section">
            <h3 class="h3title">🔬 Imágenes del Ensayo Metalográfico (Máximo 3)</h3>
            <div class="image-upload-container" data-ensayo="STEM">
                <!-- Área de imágenes -->
                <div class="image-slots">
                    <div class="image-slot" data-slot="1">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="2">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="3">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                </div>
                
             <!-- Input selector (sin name) -->
            <input type="file" class="hidden" accept="image/*">
            
            <!-- Inputs reales del formulario -->
            <input type="file" name="STEM_imagen_1" class="hidden" accept="image/*">
            <input type="file" name="STEM_imagen_2" class="hidden" accept="image/*">
            <input type="file" name="STEM_imagen_3" class="hidden" accept="image/*">
            </div>
        </div>

        <!-- Columna de observaciones -->
        <div class="column obs-section">
            <h2 class="h2obs">Observaciones</h2>
            <div class="observaciones-area">
                <textarea class="obs-textarea" name="STEM_observaciones" rows="6" placeholder="Escribe aquí tus observaciones..."></textarea>
            </div>
        </div>
    </div>
</div>


    <table class="informe">
        <thead>
            <tr>
                <th colspan="4">
                    <select name="tipo_ensayo_densidad" id="tipo_ensayo_densidad" style="width: 100%;">
                        <option value="">Seleccione un tipo de ensayo de densidad</option>
                        <option value="METODO1">ENSAYO DE DENSIDAD </option>
                        <option value="Indice De Fluidez"> Indice De Fluidez </option>
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Fecha de recepción ítem ensayo:</td>
                <td><input type="date" class="fecha_recepcion_item" name="STEDfecha_recepcion"></td>
                <td>Fecha ejecución del ensayo:</td>
                <td class="highlight"><input type="date" name="STEDfecha_ejecucion_ensayo"></td>
            </tr>
            <tr>
                <td>Fecha emisión del informe:</td>
                <td><input type="date" name="STEDfecha_emision"></td>
                <td>Ciudad de emisión del informe:</td>
                <td><input type="text" name="STEDciudad"></td>
            </tr>
            <tr>
                <td>Analista:</td>
                <td colspan="3">
                    <select name="STEDanalista" id="analista_densidad" style="width: 100%;">
                        <option value="">Seleccione un analista</option>
                        <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                        <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                        <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                        <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                        <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Equipo utilizado:</td>
                <td colspan="3"><input type="text" name="STEDequipo_utiizado" id="equipo_utilizado_densidad" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Método de preparación del ítem de ensayo:</td>
                <td colspan="3"><input type="text" name="STEDmetdoprepacionensa" id="metodo_preparacion_densidad" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Lugar de ejecución del ensayo:</td>
                <td colspan="3"><input type="text" name="STEDlugrejecu" id="lugar_ejecucion_densidad" style="width: 100%;"></td>
            </tr>
        </tbody>
    </table>
    
    <div class="densidad-table-container">
        <table class="densidad-table" id="tabla-resultado-densidad">
            <thead>
                <tr>
                    <th colspan="10">RESULTADO DE ENSAYO</th>
                </tr>
                <tr>
                    <th>ID Lab</th>
                    <th>ID Cliente</th>
                    <th>Descripción del ítem de ensayo</th>
                    <th>Parámetro medido</th>
                    <th>Unidades</th>
                    <th>Resultados obtenidos</th>
                    <th>Incertidumbre expandida Uexp (k=2)</th>
                    <th>Método de ensayo</th>
                    <th>Acreditado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="REDidlab[]" style="width: 100%;" oninput="llamarDatosBuscarEnsayoDensidad(this)"></td>
                    <td><input type="text" name="REDidclient[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDdescrip[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDpramtromddo[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDunidades[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDrsltdsobtndos[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDincertid[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDmtdoensyo[]" style="width: 100%;"></td>
                    <td><input type="text" name="REDacredit[]" style="width: 100%;"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="densidad-controls">
        <button type="button" onclick="agregarFilaDensidad()">Agregar</button>
        <button type="button" onclick="eliminarFilaDensidad()">Eliminar</button>
    </div>

    <table>
        <tr>
            <th>OBSERVACIONES LABORATORIO</th>
        </tr>
        <tr>
            <td class="note"><textarea  name="STEDobservaciones_laboratorio[]" id="STEDobservaciones_laboratorio" placeholder="Incertidumbre expandida Uexp NR: No reporta"></textarea></td>
        </tr>
        <tr>
            <td><textarea name="STEDobservaciones_laboratorio[]" id="observaciones_na" placeholder="#N/A"></textarea></td>
        </tr>
    </table>

    <table>
        <tr>
            <th>OBSERVACIONES CLIENTE</th>
        </tr>
        <tr>
            <td><textarea name="STEDobservaciones_cliente"id="observaciones_cliente" placeholder="Escriba aquí sus observaciones..."></textarea></td>
        </tr>
    </table>
    
  <div class="upload-section">
        <!-- Columna de imágenes -->
        <div class="column image-section">
            <h3 class="h3title">🔬 Imágenes del Ensayo Metalográfico (Máximo 3)</h3>
            <div class="image-upload-container" data-ensayo="STED">
                <!-- Área de imágenes -->
                <div class="image-slots">
                    <div class="image-slot" data-slot="1">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="2">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                    <div class="image-slot" data-slot="3">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            Arrastrar imagen aquí<br>o hacer clic para seleccionar
                        </div>
                    </div>
                </div>
                
                 <!-- Input selector (sin name) -->
            <input type="file" class="hidden" accept="image/*">
            
            <!-- Inputs reales del formulario -->
            <input type="file" name="STED_imagen_1" class="hidden" accept="image/*">
            <input type="file" name="STED_imagen_2" class="hidden" accept="image/*">
            <input type="file" name="STED_imagen_3" class="hidden" accept="image/*">
            </div>
        </div>

        <!-- Columna de observaciones -->
        <div class="column obs-section">
            <h2 class="h2obs">Observaciones</h2>
            <div class="observaciones-area">
                <textarea class="obs-textarea" name="STED_observaciones" rows="6" placeholder="Escribe aquí tus observaciones..."></textarea>
            </div>
        </div>
    </div>
</div>
    
<!-- OBSERVACIONES GENERALES - SIEMPRE TEMPLATE ACTUAL -->
<div class="observaciones-section" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
    <div class="observations-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>Observaciones Generales</h2>
        <div>
            <a href="editar_observaciones.php" 
               class="btn-edit-template" 
               style="background: #28a745; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">
                Editar Template Global
            </a>
        </div>
    </div>
    
    <!-- Un solo textarea editable que SIEMPRE inicia con el template actual -->
    <div class="observaciones-editor-section">
        <textarea 
            name="observaciones_generales" 
            id="observaciones_editor"
            style="width: 100%; min-height: 250px; padding: 15px; border: 2px solid #ced4da; border-radius: 5px; font-family: inherit; font-size: 14px; line-height: 1.5; resize: vertical; box-sizing: border-box;"
            placeholder="Observaciones basadas en el template global. Puede editarlas para esta cotización específica..."
        ><?php 
        // SIEMPRE mostrar el template actual (nunca observaciones_generales guardadas)
        echo htmlspecialchars($observaciones_template);
        ?></textarea>
        
        <div style="margin-top: 10px; font-size: 12px; color: #666;">
            <strong>Nota:</strong> Estas observaciones se basan en el template global actual. Las modificaciones que haga se guardarán específicamente para esta cotización.
        </div>
    </div>
</div>

 <!-- AUTORIZACIÓN EDITABLE -->
        <div class="autorizacion-section" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
            <div class="autorizacion-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h2>Autorización del Informe</h2>
                <div>
                        <a href="editar_autorizacion.php" 
                           class="btn-edit-auth" 
                           style="background: #28a745; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">
                            Editar
                        </a>
                </div>
            </div>
            
            <div class="autorizacion-display" >
                <h2 class="emis">AUTORIZA EMISIÓN DEL INFORME</h2>
                <h3>
                    <?php echo htmlspecialchars(obtenerValor('nombre_autoriza', $datos_registro, 'MAURO ENRIQUE HERNÁNDEZ CASTILLO')); ?>
                </h3>
                <h3>
                    <?php echo htmlspecialchars(obtenerValor('cargo_autoriza', $datos_registro, 'COORDINADOR TÉCNICO LABORATORIOS')); ?>
                </h3>
                <p>CENTRO DE MATERIALES Y ENSAYOS</p>
                <p>REGIONAL DISTRITO CAPITAL.</p>
                <p>SENA</p>
                <p>Avenida 30 No. 17B-25 Sur.</p>
                <p>596 00 50 Ext. 14924.</p>
                <p>Bogotá D.C., Colombia</p>
                <p>NIT 899 999034-1</p>
            </div>
            
    <!-- Campos ocultos para enviar autorización al guardar -->
    <input type="hidden" name="nombre_autoriza" 
           value="<?php echo htmlspecialchars(obtenerValor('nombre_autoriza', $datos_registro, 'MAURO ENRIQUE HERNÁNDEZ CASTILLO')); ?>">
    <input type="hidden" name="cargo_autoriza" 
           value="<?php echo htmlspecialchars(obtenerValor('cargo_autoriza', $datos_registro, 'COORDINADOR TÉCNICO LABORATORIOS')); ?>">
</div>

<hr>
<h2 style="text-align: center;">Final Del Informe</h2>

<!-- BOTÓN CORREGIDO: Siempre "Guardar" (crear nuevo registro) -->
<button type="submit" class="btn" name="accion" value="guardar_registro">
    Guardar Nueva Cotización
</button>

<hr>
<a class="back-btn" href="../cliente/index.php" >Volver</a>

<script>
// VARIABLES GLOBALES PARA TEMPLATE
const templateObservaciones = <?php echo json_encode($observaciones_template ?? ''); ?>;

function autoResize() {
    const textarea = document.getElementById('observaciones_editor');
    if (textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = Math.max(250, textarea.scrollHeight) + 'px';
    }
}

// Auto-resize al escribir
document.getElementById('observaciones_editor').addEventListener('input', autoResize);

// Auto-resize al cargar
window.addEventListener('load', autoResize);

// Actualizar automáticamente cuando se vuelve del editor de template
window.addEventListener('focus', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('updated_template') === '1') {
        // Si se actualizó el template global, recargar para mostrar el nuevo template
        location.reload();
    }
});

// Confirmar antes de salir si hay cambios sin guardar
let formChanged = false;
let originalObservaciones = document.getElementById('observaciones_editor').value;

document.getElementById('form').addEventListener('change', function(e) {
    formChanged = true;
});

document.getElementById('observaciones_editor').addEventListener('input', function() {
    formChanged = this.value !== originalObservaciones;
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '¿Estás seguro de que quieres salir? Los cambios no guardados se perderán.';
    }
});

// Resetear flag al enviar formulario
document.getElementById('form').addEventListener('submit', function() {
    formChanged = false;
    originalObservaciones = document.getElementById('observaciones_editor').value;
    
});
</script>
     <script src="../js/f055/index.js"> </script>
</form>
</body>
</html>



