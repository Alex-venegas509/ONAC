
<?php

require_once('tcpdf/tcpdf.php'); // Incluye la librería TCPDF
require_once("encabezado.php");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar la solicitud de descarga de PDF
if (isset($_GET['download_pdf'])) {
    $codigo = $_GET['codigo'];
    $sql = "SELECT * FROM info_general_e WHERE codigo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $codigo);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Crear nuevo documento PDF
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Informacion General del Equipo', 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 12);

    $pdf->Cell(0, 10, 'Nombre del Equipo: ' . $row['nombre'], 0, 1);
    $pdf->Cell(0, 10, 'Codigo Interno: ' . $row['codigo'], 0, 1);
    $pdf->Cell(0, 10, 'Ubicacion: ' . $row['ubicacion'], 0, 1);
    // Agrega el resto de la información aquí

    // Salida del PDF
    $pdf->Output('informacion_equipo.pdf', 'D');
    exit;
}

?>

<br><br>

<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta SQL para obtener los datos
$sql = "SELECT * FROM info_general_e";
$result = $conn->query($sql);


$searchName = '';

// Procesar el formulario de búsqueda
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchName = $_POST['nombre'];
}

// Consulta SQL para obtener los datos
$sql = "SELECT * FROM info_general_e";
if ($searchName) {
    $sql .= " WHERE nombre LIKE ?";
}
$stmt = $conn->prepare($sql);
if ($searchName) {
    $searchNameParam = "%$searchName%";
    $stmt->bind_param('s', $searchNameParam);
}
$stmt->execute();
$result = $stmt->get_result();

$searchName = '';
$searchcodigo = '';
$searchubicacion = '';

// Procesar el formulario de búsqueda
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchName = $_POST['nombre'] ?? '';
    $searchcodigo = $_POST['codigo'] ?? '';
    $searchubicacion = $_POST['ubicacion'] ?? '';
}

//llamar campos de la tabla etiquetas_campo_c
$sql_select = "SELECT campo, etiqueta FROM etiquetas_campo_e";
$result = $conn->query($sql_select);
$etiquetas = [];
while ($row = $result->fetch_assoc()) {
    $etiquetas[$row['campo']] = $row['etiqueta'];
}
// Consulta SQL base
$sql = "SELECT * FROM info_general_e WHERE 1=1";

// Añadir filtros según se hayan introducido valores en los campos de búsqueda
$params = [];
$types = '';

if ($searchName) {
    $sql .= " AND nombre LIKE ?";
    $params[] = "%$searchName%";
    $types .= 's';
}

if ($searchcodigo) {
    $sql .= " AND codigo LIKE ?";
    $params[] = "%$searchcodigo%";
    $types .= 's';
}

if ($searchubicacion) {
    $sql .= " AND ubicacion = ?";
    $params[] = "$searchubicacion";
    $types .= 's';
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Obtener las ubicaciones disponibles
$sql_ubicaciones = "SELECT DISTINCT ubicacion FROM info_general_e";
$result_ubicaciones = $conn->query($sql_ubicaciones);


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista de Equipos</title>
    <link rel="stylesheet" href="css/vistaEquipos.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .info-container {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }
        .info-content {
            display: flex;
            justify-content: space-between;
        }
        .info-table {
            flex: 1;
        }
        .info-image {
            flex: 1;
            text-align: center;
        }
        .info-image img {
            max-width: 100%;
            height: auto;
        }
        .vertical-table {
            width: 98%;
            border-collapse: collapse;
        }
        .vertical-table th {
            border: 1px solid #ddd;
            padding: 4px; /* Ajusta el padding según lo necesites */
            height: auto; /* Elimina la altura fija para un mejor ajuste */
            text-align: left;
            width: 25%; /* Asigna el 20% del ancho */
        }

        .vertical-table td {
            border: 1px solid #ddd;
            padding: 4px; /* Ajusta el padding según lo necesites */
            height: auto; /* Elimina la altura fija para un mejor ajuste */
            text-align: left;
            width: 75%; /* Asigna el 80% del ancho */
        }
        .vertical-table th {
            background-color: #f2f2f2;
        }

 form {
    margin: 20px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #f9f9f9;
    display: flex;
    align-items: center;

    gap: 10px;
}

form label {
    font-size: 16px;
    font-weight: bold;
    margin-right: 10px;
}

form input[type="text"] {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    width: 200px;
    box-sizing: border-box; /* Incluye el padding en el ancho total */
}

form button {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

form button:hover {
    background-color: #0056b3;
}

form button:active {
    background-color: #004080;
}

form input[type="text"]:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.floating-buttons {
    display: inline-block;
    background-color: #007832;
    color: white;
    padding: 7px 15px;
    text-align: center;
    text-decoration: none;
    border-radius: 5px;
    border: none;
    cursor: pointer;
}

a.regresar-boton2 {
    display: inline-block;
    padding: 9px 30px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: #fff;
    background-color: green;
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
}

a.n-button {
    display: inline-block;
    padding: 9px 20px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: black;
    background-color: rgb(130, 255, 130);
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
    float: right;
    margin-right: 11px; 
}

a.m-button {
    display: inline-block;
    padding: 9px 30px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: black;
    background-color: #86fa6f;
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
    margin-left: 25px;
}

a.m1-button {
    display: inline-block;
    padding: 9px 30px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: black;
    background-color: #86fa6f;
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
    
}

a.e-button {
    display: inline-block;
    padding: 9px 30px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: black;
    background-color: #ff4b4b;
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
}

form select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    width: 220px; /* Ajusta el ancho según tus necesidades */
    box-sizing: border-box;
    background-color: #fff;
    -webkit-appearance: none; /* Elimina el estilo predeterminado de los navegadores en macOS y iOS */
    -moz-appearance: none; /* Elimina el estilo predeterminado de los navegadores en Firefox */
    appearance: none; /* Elimina el estilo predeterminado de los navegadores */
    cursor: pointer;
}

form select:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

form select option {
    padding: 8px;
}
.carousel-control-prev,
.carousel-control-next {
    width: 5%;
    height: 100%;
    top: 0;
    bottom: 0;
    background-color: rgba(243, 239, 239, 0);
    z-index: 2; /* Asegúrate de que estén por encima del contenido */
}
.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: white;
}


.carousel-control-prev,
.carousel-control-next {
    position: absolute;
    top: 50%;
    width: 3%;
    height: 100%;
    background-color: rgba(243, 239, 239, 0);
    transform: translateY(-50%);
    z-index: 10; /* Asegura que los botones estén encima del contenido del carrusel */
}

.mi-boton {
    background-color: #D4EA97;
    border: none; 
    color: black; 
    padding: 15px 32px; 
    text-align: center; 
    text-decoration: none; 
    display: inline-block; 
    font-size: 16px; 
    margin: 4px 2px; 
    cursor: pointer; 
    border-radius: 4px; 
    transition: background-color 0.3s; 
}

.mi-boton:hover {
    background-color: #45a049; 
}

.mi-boton:active {
    background-color: #3e8e41; 
}
    </style>
</head>
<body>
    <?php if ($result->num_rows > 0): ?>
        <!-- Formulario de búsqueda -->
        <form method="POST" action="">
            <label for="nombre">Buscar Computador:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Placa nominal" value="<?php echo htmlspecialchars($searchName); ?>">
            
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo" placeholder="Código interno" value="<?php echo htmlspecialchars($searchcodigo); ?>">
            
            <label for="ubicacion">Ubicación:</label>
            <select id="ubicacion" name="ubicacion">
                <option value="">Seleccionar ubicación</option>
                <?php while ($row_ubicacion = $result_ubicaciones->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($row_ubicacion['ubicacion']); ?>" <?php if ($searchubicacion == $row_ubicacion['ubicacion']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row_ubicacion['ubicacion']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <button type="submit">Buscar</button>
            <a href="./index.php" class="floating-buttons">Regresar</a>
            <a href="index.php" class="regresar-boton2">Panel</a>
        </form>

        <!-- Formulario para generar PDF -->
        <form action="generate_pdf_e.php" method="post">
            <label for="codigo">Codigo del equipo:</label>
            <input type="text" id="codigo" name="codigo" placeholder="Codigo del equipo" required>
            <button type="submit">Generar PDF</button>
        </form>

        <!-- Carrusel -->
        <div id="registroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
            <?php $first = true; ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="carousel-item <?php if ($first) { echo 'active'; $first = false; } ?>">
                        <div class="info-container">
                            <div class="info-content">
                                <div class="info-table">
                                    <div class="if-parrafo">
                                        <h3>1. Información general</h3>
                            </div>
                                    <table class="vertical-table">
                                        <tbody>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['nombre']); ?></th>
                                                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['codigo']); ?></th>
                                                <td><?php echo htmlspecialchars($row['codigo']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['ubicacion']); ?></th>
                                                <td><?php echo htmlspecialchars($row['ubicacion']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['fabricante']); ?></th>
                                                <td><?php echo htmlspecialchars($row['fabricante']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['web_fabricante']); ?></th>
                                                <td><?php echo htmlspecialchars($row['web_fabricante']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['proveedor']); ?></th>
                                                <td><?php echo htmlspecialchars($row['proveedor']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['tel_proveedor']); ?></th>
                                                <td><?php echo htmlspecialchars($row['tel_proveedor']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['email_proveedor']); ?></th>
                                                <td><?php echo htmlspecialchars($row['email_proveedor']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['software_version']); ?></th>
                                                <td><?php echo htmlspecialchars($row['software_version']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['version_manual']); ?></th>
                                                <td><?php echo htmlspecialchars($row['version_manual']); ?></td>
                                            </tr>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['version_firmware']); ?></th>
                                                <td><?php echo htmlspecialchars($row['version_firmware']); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="info-image">
                                    <?php if ($row['imagen']): ?>
                                        <img src="<?php echo htmlspecialchars($row['imagen']); ?>" alt="Imagen">
                                    <?php else: ?>
                                        No disponible
                                    <?php endif; ?>
                                </div>
                                    </div>
                                <br>
                                <div class="if-parrafo">
                                    <h3>2. Características</h3>
                                </div>
                                <table class="vertical-table">
                                    <tbody>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['capacidad']); ?></th>
                                            <td><?php echo htmlspecialchars($row['capacidad']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['modelo']); ?></th>
                                            <td><?php echo htmlspecialchars($row['modelo']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['serie']); ?></th>
                                            <td><?php echo htmlspecialchars($row['serie']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['unidad']); ?></th>
                                            <td><?php echo htmlspecialchars($row['unidad']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['rango']); ?></th>
                                            <td><?php echo htmlspecialchars($row['rango']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['precision']); ?></th>
                                            <td><?php echo htmlspecialchars($row['precision_']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['resolucion']); ?></th>
                                            <td><?php echo htmlspecialchars($row['resolucion']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['patrones']); ?></th>
                                            <td><?php echo htmlspecialchars($row['patrones']); ?></td>
                                        </tr>
                                        <tr>
                                            <th><?php echo htmlspecialchars($etiquetas['materiales']); ?></th>
                                            <td><?php echo htmlspecialchars($row['materiales']); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="info-table">
                                    <div class="if-p">
                                        <h3>3. Puntos de calibración</h3>
                                    </div>
                                    <table class="vertical-table">
                                        <tbody>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['punto_calibre']); ?></th>
                                            </tr>
                            
                                                <td><?php echo htmlspecialchars($row['punto_calibre']); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>  
                                    <br><br>
                                    <div class="if-p">
                                        <h3>4. Criterios de aceptación de los certificados de calibración</h3>
                                    </div>
                                    <table class="vertical-table"> 
                                        <tbody>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['cer_calibracion']); ?></th>
                                            </tr>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['cer_calibracion']); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br><br>
                                    <div class="if-p">
                                        <h3>5. Criterios de aceptación de las comprobaciones intermedias</h3>
                                    </div>
                                    <table class="vertical-table"> 
                                        <tbody>
                                            <tr>
                                                <th><?php echo htmlspecialchars($etiquetas['com_intermedias']); ?></th>
                                            </tr>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['com_intermedias']); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br><br>
                                    <div class="if-p">
                                        <h3>6. Actividades</h3>
                                    </div>
                                    <?php
                                    $id = $row['codigo'];
                                    $sql_actividades = "SELECT * FROM actividades_e WHERE codigo = '$id'";
                                    $result_actividades = $conn->query($sql_actividades);
                                    ?>
                                    <table class="vertical-table">
                                        <thead>
                                            <tr>
                                                <th>Código</th>
                                                <th>Actividad</th>
                                                <th>Fecha</th>
                                                <th>Realizada por</th>
                                                <th>Informe</th>
                                                <th>Punto Cal.</th>
                                                <th>Error</th>
                                                <th>Incertidumbre</th>
                                                <th>Evaluación</th>
                                                <th>Observación</th>
                                                <th>Autorización</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($result_actividades->num_rows > 0): ?>
                                                <?php while ($actividad = $result_actividades->fetch_assoc()): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($actividad['codigo']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['actividad']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['fecha']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['realizada_por']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['informe']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['punto_cal']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['error_o']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['incertidumbre']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['evaluacion']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['observacion']); ?></td>
                                                        <td><?php echo htmlspecialchars($actividad['autorizacion']); ?></td>
                                                        <td>
                                                            <a href="modificar_Act_e.php?id=<?php echo htmlspecialchars($actividad['id']); ?>" class="m1-button">Modificar</a><br><br>
                                                            <a href="eliminar_Act_e.php?id=<?php echo htmlspecialchars($actividad['id']); ?>" class="e-button">Eliminar</a>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="12">No se encontraron actividades.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                    <div>
                                        <a href="modificarEquipo.php?id=<?php echo $row['id']?>" class="m-button">Modificar</a>
                                        <a href="eliminarEquipo.php?id=<?php echo $row['id']?>" class="e-button">Eliminar</a>    
                                        <a href="nuevaActividad_e.php?codigo=<?php echo htmlspecialchars($row['codigo']); ?>" class="n-button">Añadir nueva actividad</a>                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    <?php  endwhile; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#registroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#registroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        <?php else: ?>
            <p>No se encontraron registros.</p>
        <?php endif; ?>

        <?php $conn->close(); ?>
    </body>
    </html>