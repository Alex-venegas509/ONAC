<?php
require_once('tcpdf/tcpdf.php'); // Asegúrate de tener la librería TCPDF incluida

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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Crear una nueva instancia de TCPDF
    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

    // Configurar el documento
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Tu Nombre');
    $pdf->SetTitle('Descargar PDF');
    $pdf->SetSubject('Asunto del PDF');

    // Establecer márgenes
    $pdf->SetMargins(15, 15, 15);

    // Añadir una página
    $pdf->AddPage();

    // Obtener el código del equipo desde el formulario
    $codigo = $_POST['codigo'];
    $sql = "SELECT * FROM info_general_e WHERE codigo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $codigo); // Cambiar a 's' para que coincida con el tipo de campo (string)
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Obtener los datos del encabezado
    $sql = "SELECT * FROM encabezado WHERE id=1";
    $result = $conn->query($sql);
    $encabezado = $result->fetch_assoc();

    // Crear el objeto TCPDF
    $pdf = new TCPDF('L', 'mm', 'A4'); // 'L' para orientación horizontal
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('CME');
    $pdf->SetTitle('Descargar PDF');

    // Establecer márgenes
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);

    // Agregar una página
    $pdf->AddPage();

    // Establecer fuente
    $pdf->SetFont('helvetica', '', 12);

    // Establecer fondo gris claro para el encabezado
    $pdf->SetFillColor(240, 240, 240); // Gris claro
    $pdf->Rect(0, 0, 297, 50, 'F'); // Rectángulo gris claro en la parte superior (ancho de la página, altura 40)

    // Logo SENA (esto asume que tienes el logo en el directorio correcto)
    $pdf->Image('../img/Sena.png', 15, 10, 30); // Ajusta la ubicación y tamaño según lo necesites

    // Configuración para el espacio_central_1
    $pdf->SetXY(70, 15); // Mover a la izquierda cambiando el valor de X
    $pdf->SetFont('helvetica', 'B', 16); // Fuente en negrita
    $pdf->Cell(0, 10, $encabezado['espacio_central_1'], 0, 1, 'L'); // Texto a la izquierda

    // Espacio debajo del texto anterior
    $pdf->Ln(10); // Deja un espacio vertical de 10 unidades, ajusta según necesites

    // Configuración para el nuevo texto debajo
    $pdf->SetFont('helvetica', '', 12); // Fuente normal para el texto debajo
    $pdf->SetX(70); // Coloca el cursor nuevamente a la izquierda para el texto centrado

    // Aquí creamos el texto centrado
    $pdf->Cell(140, 2, 'Hoja de vida de Equipos', 0, 2, 'C');

    // Usamos MultiCell para permitir el salto de línea automáticamente y asegurarnos que no se desborden
    // Ajustamos el ancho de la MultiCell para que encaje dentro del campo gris

    // Definir una posición Y inicial para los textos a la derecha (en lugar de depender de GetY())
    $y_position = 10; // Inicia la posición Y en la parte superior

    $pdf->SetXY(235, $y_position); // Primera celda
    $pdf->MultiCell(60, 10, $encabezado['espacio_derecha_1'], 0, 'L', 0, 1); // Primer texto
    $y_position = $pdf->GetY(); // Actualizamos la posición Y después de imprimir el texto

    $pdf->SetXY(235, $y_position); // Segunda celda
    $pdf->MultiCell(60, 10, $encabezado['espacio_derecha_2'], 0, 'L', 0, 1); // Segundo texto
    $y_position = $pdf->GetY(); // Actualizamos la posición Y después de imprimir el texto

    $pdf->SetXY(235, $y_position); // Tercera celda
    $pdf->MultiCell(60, 10, $encabezado['espacio_derecha_3'], 0, 'L', 0, 1); // Tercer texto
    $y_position = $pdf->GetY(); // Actualizamos la posición Y después de imprimir el texto

    $pdf->SetXY(235, $y_position); // Cuarta celda
    $pdf->MultiCell(60, 10, $encabezado['espacio_derecha_4'], 0, 'L', 0, 4); // Cuarto texto


    if ($row) {
        // Título del documento
        $pdf->SetFont('helvetica', '', 12);

        // Contenido del PDF
        $html = '
        <style>
            .if-parrafo h3 {
                display: block;
                width: 20%;
                background-color: rgb(4, 216, 4);
                color: rgb(15, 2, 2);
                padding: 10px;
                margin: 0;
            }

            .if-p h3 {
                display: block;
                width: 10%;
                background-color: rgb(4, 216, 4);
                color: rgb(15, 2, 2);
                padding: 10px;
                margin: 0;
            }
            .info-table {
                width: 80%;
                border-collapse: collapse;
                margin-bottom: 2px;
            }

            .info-table th,  {
                border: 1px solid #ddd;
                padding: 1px;
                text-align: left;
            }
                .info-table td {
                border: 1px solid #ddd;
                padding: 3px;
                text-align: left;
            }

            .info-tables th, .info-tables td {
                border: none;
                padding: 3px;
                text-align: left;
            }

            .info-table th {
                background-color: #f2f2f2;
                font-weight: bold;
            }

            .info-table tr:nth-child(even) {
                background-color: #f9f9f9;
            }

            .info-table tr:hover {
                background-color: #f1f1f1;
            }

            .image-cell {
                text-align: right;
                padding: 10px;
                vertical-align: middle;
            }

           .image-cell img {
    height: 30px; /* Cambia 30px por el valor que desees para la altura */
    width: auto;   /* El ancho se ajustará automáticamente para mantener la proporción */
    border: 1px solid #ddd;
    border-radius: 3px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}


            .text-cell {
                padding: 10px;
                vertical-align: middle;
            }

            .text-cell h3 {
                margin: 0;
                padding: 10px;
                background-color: rgb(4, 216, 4);
                color: rgb(15, 2, 2);
                border-radius: 5px;
                text-align: center;
            }
        </style>
            <div class="if-p">
                <h3>1. Información general</h3>
            </div>
            <br>
        <table class="info-tables">
 <tr>
 

                <td class="text-cell">

                    <table class="info-table">

                        <tr><th>Nombre del Equipo</th><td>' . htmlspecialchars($row['nombre']) . '</td></tr>
                        <tr><th>Código Interno</th><td>' . htmlspecialchars($row['codigo']) . '</td></tr>
                        <tr><th>Ubicación</th><td>' . htmlspecialchars($row['ubicacion']) . '</td></tr>
                        <tr><th>Fabricante</th><td>' . htmlspecialchars($row['fabricante']) . '</td></tr>
                        <tr><th>Web Fabricante</th><td>' . htmlspecialchars($row['web_fabricante']) . '</td></tr>
                        <tr><th>Proveedor</th><td>' . htmlspecialchars($row['proveedor']) . '</td></tr>
                        <tr><th>Teléfono Proveedor</th><td>' . htmlspecialchars($row['tel_proveedor']) . '</td></tr>
                        <tr><th>E-mail Proveedor</th><td>' . htmlspecialchars($row['email_proveedor']) . '</td></tr>
                        <tr><th>Software</th><td>' . htmlspecialchars($row['software_version']) . '</td></tr>
                        <tr><th>Versión Manual</th><td>' . htmlspecialchars($row['version_manual']) . '</td></tr>
                        <tr><th>Versión Firmware</th><td>' . htmlspecialchars($row['version_firmware']) . '</td></tr>
                    </table>
                </td>
                            
               <td class="image-cell">';
        if (!empty($row['imagen'])) {
            $html .= '<img src="' . htmlspecialchars($row['imagen']) . '" alt="Imagen">';
        }
        $html .= '</td>

            </tr>
 
        </table>
         <div class="info-table">
            <div class="if-parrafo">
                <h3>2. Características</h3>
            </div>
            <div class="info-container">
                <div class="info-content">
                    <div class="info-table">
                        <table class="vertical-table">
                            <tr><th>Capacidad del Equipo o Instrumento</th><td>' . htmlspecialchars($row['capacidad']) . '</td></tr>
                            <tr><th>Modelo</th><td>' . htmlspecialchars($row['modelo']) . '</td></tr>
                            <tr><th>Serie</th><td>' . htmlspecialchars($row['serie']) . '</td></tr>
                            <tr><th>Unidad de Reporte</th><td>' . htmlspecialchars($row['unidad']) . '</td></tr>
                            <tr><th>Rango del Uso</th><td>' . htmlspecialchars($row['rango']) . '</td></tr>
                            <tr><th>Precisión</th><td>' . htmlspecialchars($row['precision_']) . '</td></tr>
                            <tr><th>Resolución</th><td>' . htmlspecialchars($row['resolucion']) . '</td></tr>
                            <tr><th>Patrones a Utilizar para Comparaciones Intermedias</th><td>' . htmlspecialchars($row['patrones']) . '</td></tr>
                            <tr><th>Materiales a Utilizar para Estandarización</th><td>' . htmlspecialchars($row['materiales']) . '</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
          <div class="info-table">
            <div class="if-parrafo">
                <h3>3. Puntos de calibración</h3>
            </div>
            <div class="info-container">
                <div class="info-content">
                    <div class="info-table">
                        <table class="vertical-table">
                            <tr><th>Puntos de Calibración</th></tr>
                            <tr><td>' . htmlspecialchars($row['punto_calibre']) . '</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="info-table">
            <div class="if-parrafo">
                <h3>4. Criterios de aceptación de los certificados de calibración</h3>
            </div>
            <div class="info-container">
                <div class="info-content">
                    <div class="info-table">
                        <table class="vertical-table">
                            <tr><th>Criterios de Aceptación de los Certificados de Calibración</th></tr>
                             <tr><td>' . htmlspecialchars($row['cer_calibracion']) . '</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-table">
            <div class="if-parrafo">
                <h3>5. Criterios de aceptación de las comprobaciones intermedias</h3>
            </div>
            <div class="info-container">
                <div class="info-content">
                    <div class="info-table">
                        <table class="vertical-table">
                            <tr><th>Criterios de Aceptación de las Comprobaciones Intermedias</th><td>' . htmlspecialchars($row['com_intermedias']) . '</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
         <div class="info-table">
            <div class="if-parrafo">
                <h3>6. Actividades</h3>
            </div>
            <div class="info-container">';

            // Consultar todas las actividades relacionadas con el equipo por nombre
            $codigo = $row['codigo'];
            $sql_actividades = "SELECT * FROM actividades_e WHERE codigo = ?";
            $stmt_actividades = $conn->prepare($sql_actividades);
            
            if ($stmt_actividades === false) {
                die("Error en la preparación de la consulta de actividades: " . $conn->error);
            }
    
            $stmt_actividades->bind_param('s', $codigo); // Asegúrate de que 'nombre' es el campo que relaciona ambas tablas
            $stmt_actividades->execute();
            $result_actividades = $stmt_actividades->get_result();
    
            $html .= '<table class="info-table">
                        <tr>
                            <th>Actividad</th>
                            <th>Fecha</th>
                            <th>Realizada Por</th>
                            <th>Informe</th>
                            <th>Punto Cal</th>
                            <th>Error</th>
                            <th>Incertidumbre</th>
                            <th>Evaluación</th>
                            <th>Observación</th>
                            <th>Autorización</th>
                        </tr>';
    
            if ($result_actividades->num_rows > 0) {
                while ($actividad = $result_actividades->fetch_assoc()) {
                    $html .= '<tr>
                                <td>' . htmlspecialchars($actividad['actividad']) . '</td>
                                <td>' . htmlspecialchars($actividad['fecha']) . '</td>
                                <td>' . htmlspecialchars($actividad['realizada_por']) . '</td>
                                <td>' . htmlspecialchars($actividad['informe']) . '</td>
                                <td>' . htmlspecialchars($actividad['punto_cal']) . '</td>
                                <td>' . htmlspecialchars($actividad['error_o']) . '</td>
                                <td>' . htmlspecialchars($actividad['incertidumbre']) . '</td>
                                <td>' . htmlspecialchars($actividad['evaluacion']) . '</td>
                                <td>' . htmlspecialchars($actividad['observacion']) . '</td>
                                <td>' . htmlspecialchars($actividad['autorizacion']) . '</td>
                              </tr>';
                }
            } else {
                $html .= '<tr><td colspan="10">No se encontraron actividades para este equipo.</td></tr>';
            }
    
            $html .= '</table></div></div>';
    
            // Escribir el HTML en el PDF
            $pdf->writeHTML($html, true, false, true, false, '');
    
            // Salida del PDF
            $pdf->Output('informacion_general.pdf', 'I');
        } else {
            echo "No se encontraron datos para el equipo solicitado.";
        }
    
        $stmt->close();
        $stmt_actividades->close();
        $conn->close();
    }
    ?>