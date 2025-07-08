<?php
ob_start(); // Inicia el buffer de salida
require_once('./tcpdf/tcpdf.php');

// Verifica si el número de cotización está presente
if (!isset($_GET['no_cotizacion'])) {
    die('Número de cotización no especificado');
}

$no_cotizacion = $_GET['no_cotizacion'];

// Conexión a la base de datos
require '../seguridad/db_config.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener TODOS los ítems de la cotización
    $stmt = $conn->prepare("SELECT * FROM f011 WHERE no_cotizacion = :no_cotizacion ORDER BY id ASC");
    $stmt->bindParam(':no_cotizacion', $no_cotizacion);
    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($items)) {
        die('No hay registros disponibles para esta cotización.');
    }

    // Tomamos el primer registro para obtener los datos generales
    $row = $items[0];
    
    // Determinar si la cotización es acreditada
    // Verificamos si al menos un item es acreditado
    $es_acreditado = false;
    foreach ($items as $item) {
        if (trim(strtolower($item['acreditado'])) === 'si') {
            $es_acreditado = true;
            break;
        }
    }

    class MYPDF extends TCPDF {
        private $es_acreditado = false;
        
        public function setEsAcreditado($acreditado) {
            $this->es_acreditado = $acreditado;
        }
        
        public function Footer() {
            $this->SetY(-15);
            $this->SetFont('calibri', 'I', 12);
            $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
        }
    }

    // Tamaño 280 × 396 mm en orientación vertical
    $pdf = new MYPDF('P', PDF_UNIT, array(280, 396), true, 'UTF-8', false);
    
    // Configurar si es acreditado
    $pdf->setEsAcreditado($es_acreditado);

    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Centro de Materiales y Ensayos');
    $pdf->SetTitle('Cotización ' . $no_cotizacion);
    $pdf->SetSubject('Cotización');
    $pdf->SetKeywords('TCPDF, PDF, Cotización');

    $pdf->SetFont('calibri', '', 12);
    $pdf->SetMargins(15, 27, 15);
    $pdf->SetHeaderMargin(5);
    $pdf->SetFooterMargin(10);
    $pdf->setPrintHeader(false);

    $pdf->AddPage();

    // Header HTML usando la estructura del código viejo
    $logo_html_onac = '';
    $logo_html_sena = '';
    
    if ($es_acreditado) {
        $logo_html_onac = '<img src="../img/onac.png" width="140" height="60" />';
    } else {
        $logo_html_sena = '<img src="../img/sena.png" width="60" height="60" />';
    }

    $htmlHeader = <<<EOD
<table width="100%" cellpadding="5">
    <tr>
        <td width="33%" style="text-align:left;">
            <strong style="font-size: 12px; font-family: system-ui;">CENTRO DE MATERIALES Y ENSAYOS</strong><br>
            <strong style="font-size: 12px; font-family: system-ui;">REGIONAL DISTRITO CAPITAL</strong>
        </td>
        <td width="34%" style="text-align:center;">
            <strong style="font-size: 12px; font-family: system-ui;">COTIZACIÓN</strong>
        </td>
        <td width="33%" style="text-align:right;">
            $logo_html_onac$logo_html_sena<br>
        </td>
    </tr>
</table>
EOD;
    $pdf->writeHTML($htmlHeader, true, false, false, false, '');

    // Añadir un espacio adicional después del encabezado
    $pdf->Ln(7);
    
    // Tabla con No. de Cotización a la izquierda y Fecha de Cotización a la derecha en la misma línea
    $tbl_cotizacion = '
    <table cellpadding="3" width="100%">
        <tr>
            <td style="width: 50%; text-align: left;">
                <strong>No. de Cotización:</strong> ' . htmlspecialchars($row['no_cotizacion']) . '
            </td>
            <td style="width: 50%; text-align: right;">
                <strong>Fecha de Cotización:</strong> ' . htmlspecialchars($row['fecha_cotizacion']) . '
            </td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_cotizacion, true, false, false, false, '');

    // Espacio antes del título principal
    $pdf->Ln(5);

    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'DATOS DEL CLIENTE', 1, 1, 'C', 1); // 1: aplicar borde, 1: aplicar relleno

    // Tabla de datos del cliente
    $pdf->SetFont('calibri', '', 10);
    $tbl_cliente = '
    <table cellpadding="3" width="100%">
        <tr>
            <td colspan="2"><strong>Nombre de la empresa / cliente:</strong> ' . htmlspecialchars($row['nombre_empresa']) . '</td>
        </tr>
        <tr>
            <td style="width: 50%;"><strong>Nombre del contacto:</strong> ' . htmlspecialchars($row['nombre_cliente']) . '</td>
            <td style="width: 50%;"><strong>NIT:</strong> ' . htmlspecialchars($row['nit']) . '</td>
        </tr>
        <tr>
            <td style="width: 50%;"><strong>Dirección:</strong> ' . htmlspecialchars($row['direccion']) . '</td>
            <td style="width: 50%;"><strong>Ciudad:</strong> ' . htmlspecialchars($row['ciudad']) . '</td>
        </tr>
        <tr>
            <td style="width: 50%;"><strong>Teléfono:</strong> ' . htmlspecialchars($row['telefono']) . '</td>
            <td style="width: 50%;"><strong>E-mail:</strong> ' . htmlspecialchars($row['email']) . '</td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_cliente, true, false, false, false, '');

    // Ajustar el espacio después de la tabla si es necesario
    $pdf->Ln(5);

    // Título principal "DESCRIPCIÓN ÍTEM(S) DE ENSAYO" con fondo gris y borde
    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'DESCRIPCIÓN ÍTEM(S) DE ENSAYO', 1, 1, 'C', 1); // 1: aplicar borde, 1: aplicar relleno

    // Tabla de ítems - TODOS los ítems (manteniendo la lógica actual)
    $pdf->SetFont('calibri', '', 10);
    $tbl_items = '
    <table border="1" cellpadding="3" width="100%">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="width: 8%;"><strong>ID lab</strong></th>
                <th style="width: 8%;"><strong>ID cliente</strong></th>
                <th style="width: 16%;"><strong>Descripción del ítem</strong></th>
                <th style="width: 18%;"><strong>Ensayo a realizar</strong></th>
                <th style="width: 8%;"><strong>Acreditado</strong></th>
                <th style="width: 10%;"><strong>Método De Ensayo</strong></th>
                <th style="width: 12%;"><strong>Cantidad de Ensayos</strong></th>
                <th style="width: 10%;"><strong>Valor unitario</strong></th>
                <th style="width: 10%;"><strong>Valor total</strong></th>
            </tr>
        </thead>
        <tbody>';
    
    // Iterar a través de TODOS los ítems
    foreach ($items as $item) {
        $tbl_items .= '
            <tr>
                <td style="width: 8%;">' . htmlspecialchars($item['id_lab']) . '</td>
                <td style="width: 8%;">' . htmlspecialchars($item['id_cliente']) . '</td>
                <td style="width: 16%;">' . htmlspecialchars($item['descripcion_item_ensayo']) . '</td>
                <td style="width: 18%;">' . htmlspecialchars($item['ensayo_a_realizar']) . '</td>
                <td style="width: 8%;">' . htmlspecialchars($item['acreditado']) . '</td>
                <td style="width: 10%;">' . htmlspecialchars($item['metodo_de_ensayo']) . '</td>
                <td style="width: 12%;">' . htmlspecialchars(isset($item['cantidad_ensayos']) ? $item['cantidad_ensayos'] : ($item['cantidad_ensayo'] ?? '')) . '</td>
                <td style="width: 10%;">' . htmlspecialchars($item['valor_unitario'] ?? '') . '</td>
                <td style="width: 10%;">' . htmlspecialchars($item['valor_total'] ?? '') . '</td>
            </tr>';
    }
    
    $tbl_items .= '
        </tbody>
    </table>';
    
    $pdf->writeHTML($tbl_items, true, false, false, false, '');

    // Añadir un espacio adicional después de la tabla
    $pdf->Ln(10);
    
    // DUPLICACIÓN: El resto del código con la duplicación del No. de Cotización (como en el código viejo)
    $tbl_cotizacion_duplicado = '
    <table cellpadding="3" width="100%">
        <tr>
            <td style="width: 50%; text-align: left;">
                <span style="border: 1px solid; padding: 2px;"><strong>No. de Cotización:</strong></span> ' . htmlspecialchars($row['no_cotizacion']) . '
            </td>
            <td style="width: 50%; text-align: right;">
                <strong>Fecha de Cotización:</strong> ' . htmlspecialchars($row['fecha_cotizacion']) . '
            </td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_cotizacion_duplicado, true, false, false, false, '');

    // Espacio antes del título principal
    $pdf->Ln(5);

    // Título principal "CONDICIONES COMERCIALES" con fondo gris y borde
    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'CONDICIONES COMERCIALES', 1, 1, 'C', 1); // 1: aplicar borde, 1: aplicar relleno

    $pdf->Ln(5);

    $pdf->SetFont('calibri', 'B', 12);
    $pdf->SetFont('calibri', '', 10);
    // Usar condiciones comerciales de la base de datos
    $condiciones_comerciales = isset($row['condiciones_comerciales']) ? $row['condiciones_comerciales'] : "1. Para conocer el alcance de los ensayos acreditados por parte del ONAC, lo invitamos a consultar el siguiente PDF en: https://onac.org.co/certificados/17-LAB-008.pdf\n\n2. Oferta válida 30 días a partir de la fecha de emisión de la cotización.\n\n3. Esta cotización incluye solo los ensayos descritos en ella; cualquier ensayo adicional o reproceso tendrá su respectivo costo.\n\n4. Para ser recepcionados los ítems de ensayo, deben cumplir con lo exigido en la oferta del laboratorio que se encuentra publicado en el blog: http://materialesyensayosena.blogspot.com.co/p/servicios-tecnologicos.html\n\n5. Los ítems de ensayo deben ser preparados, transportados y suministrados por el cliente.\n\n6. Si se requiere cortar, empastillar o preparar el ítem de ensayo, por estar fuera de las condiciones especificadas en el blog, el cliente debe asumir el costo adicional por cada una de estas operaciones.\n\n7. Si en el momento de la inspección del ítem a ensayar se encuentra que este no es apto para el ensayo a ejecutar, se solicitará al cliente reemplazar y/o ajustar el mismo bajo las condiciones requeridas.\n\n8. Al momento de recibir en el laboratorio el ítem a ser ensayado, se corroborarán sus características para la aplicación del método descrito en la presente cotización. De no ser apto o surgen cambios de la presente cotización, esta se anula y se genera una nueva cotización.\n\n9. Horario de recepción de ítems para ensayo: Lunes a viernes de 8:00 am a 12:00 pm.\n\n10. Si esta cotización es aprobada por el cliente, por favor firmar en la parte inferior del campo denominado APROBACIÓN DE LA COTIZACIÓN POR PARTE DEL CLIENTE y devolverla personalmente o por correo electrónico a laboratoriocme@sena.edu.co\n\n11. La fecha prevista para entrega de informe de resultados es establecida según la capacidad de los laboratorios del Centro. Cuando exista modificación de la fecha acordada inicialmente, se informará de manera anticipada el cambio de fecha requerida para la entrega del mismo.\n\n12. Una vez se cumpla con las condiciones dimensionales y técnicas del ítem de ensayo y se evidencie el pago del servicio contratado, se procederá a programar según disponibilidad del laboratorio la ejecución del ensayo correspondiente.\n\n13. Una vez emitido el informe de resultados y recibido digitalmente por el cliente, este cuenta con 12 meses para el retiro físico del mismo.\n\n14. El Centro de Materiales y Ensayos de la Regional Distrito Capital del SENA no autoriza a sus clientes, bajo ninguna circunstancia, para que hagan uso de su símbolo, ni del símbolo de acreditación de ONAC y/o referencia a la condición de acreditado en sus publicaciones, publicidad, en documentos de tipo comercial o transaccional.\n\n15. Cualquier PQRS, puede dirigirse al correo electrónico: laboratoriocme@sena.edu.co\n\n16. Solamente se suministrará información confidencial de un cliente, cuando sea autorizada por las disposiciones contractuales o requerida por la ley, y se notificará al cliente sobre la información entregada, salvo que la autoridad lo prohíba.\n\n17. La información acerca del cliente, será confidencial entre el cliente y el laboratorio y por ningún motivo esta información será suministrada por el laboratorio a terceros. Cuando la información sea obtenida de fuentes diferentes al cliente, debe ser confidencial entre el cliente y el laboratorio.\n\n18. El laboratorio no proporciona declaraciones de conformidad con una especificación o norma, ni expresa opiniones e interpretaciones ni mediante diálogos y/o por escrito, sobre los resultados emitidos en este informe.\n\n19. Considerando las disposiciones establecidas por la Ley 1581 de 2012 sobre el Régimen General de Protección de Datos, el Cliente Titular de esta cotización, autoriza el tratamiento de sus datos personales con derecho a conocer, actualizar o rectificar sus datos y el laboratorio puede informarle sobre eventos organizados por esta Entidad, sobre los servicios que prestamos, las publicaciones que elaboramos y para solicitarle que evalúe la calidad de nuestros servicios.\n\n20. Concluida la ejecución del ensayo, el cliente tendrá un plazo de 30 días para el retiro de los ítems; después del tiempo mencionado el laboratorio procederá a la disposición de los mismos.";
    $pdf->MultiCell(0, 10, $condiciones_comerciales, 0, 'L');

    $pdf->Ln(5);

    // Título "OBSERVACIONES DEL CLIENTE" con fondo gris y borde
    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'OBSERVACIONES DEL CLIENTE', 1, 1, 'C', 1); // 1: aplicar borde, 1: aplicar relleno

    $pdf->Ln(5);
    $pdf->SetFont('calibri', 'B', 12);
    $pdf->SetFont('calibri', '', 10);
    $pdf->MultiCell(0, 10, "" . ($row['observaciones_cliente'] ?? ''), 0, 'L');
    
    $pdf->Ln(5);
    $pdf->SetFont('calibri', '', 10);
    $pdf->MultiCell(0, 10, "<strong>Fecha prevista de entrega de resultados:</strong> _______________", 0, 'L');
    
    $pdf->Ln(5);
    $pdf->SetFont('calibri', '', 10);
    $pdf->MultiCell(0, 10, "Cordialmente\n\n" . ($row['nombre_autoriza'] ?? 'Adriana Herrera') . "\n" . ($row['cargo_autoriza'] ?? 'Asistente Laboratorio') . "\n\nAvenida 30 No. 17B-25 Sur Bogotá D.C\n\ncorreo: laboratoriocme@sena.edu.co", 0, 'L');
   
    $pdf->Ln(5);
    // Título "OBSERVACIONES DEL LABORATORIO" con fondo gris y borde
    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'OBSERVACIONES DEL LABORATORIO', 1, 1, 'C', 1); // 1: aplicar borde, 1: aplicar relleno
        
    $pdf->Ln(5);
    $pdf->SetFont('calibri', 'B', 12);
    $pdf->SetFont('calibri', '', 10);
    $pdf->MultiCell(0, 10, "" . ($row['observaciones_laboratorio'] ?? ''), 0, 'L');
    
    $pdf->Ln(5);
    
    // AUTORIZACIÓN DE DISPOSICIÓN DE ÍTEMS con estructura de tabla
    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'AUTORIZACIÓN DE DISPOSICIÓN DE ÍTEMS', 1, 1, 'C', 1); // 1: aplicar borde, 1: aplicar relleno
    
    $pdf->Ln(5);

    // Crear tabla para autorización de disposición
    $tbl_autorizacion = '
    <table border="1" cellpadding="3" width="100%">
        <tr>
            <td style="width: 70%; text-align: center;"><strong>¿Autoriza la eliminación de ítem(s) ensayado(s), antes de los 30 días descritos en la condición 20?</strong></td>
            <td style="width: 15%; text-align: center;"><strong>SI</strong></td>
            <td style="width: 15%; text-align: center;"><strong>NO</strong></td>
        </tr>
    </table>';
    
    $pdf->writeHTML($tbl_autorizacion, true, false, false, false, '');

    $pdf->Ln(5);

    // APROBACIÓN DE LA COTIZACIÓN POR PARTE DEL CLIENTE
    $pdf->SetFont('calibri', 'B', 14);
    $pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro
    $pdf->Cell(0, 10, 'APROBACIÓN DE LA COTIZACIÓN POR PARTE DEL CLIENTE', 1, 1, 'C', 1);
    
    $pdf->Ln(5);
    
    $pdf->SetFont('calibri', '', 10);
    $pdf->MultiCell(0, 10, "Si usted está de acuerdo con la presente cotización, por favor deje constancia de su aprobación diligenciando los datos y firma de quien la aprueba, generando con esto el contrato entre las partes. Posteriormente envíela al correo laboratoriocme@sena.edu.co o entréguela personalmente a la asistente de los laboratorios del CENTRO DE MATERIALES Y ENSAYOS:", 0, 'L');
    
    $pdf->Ln(5);
    
    $pdf->SetFont('calibri', '', 10);
    $pdf->MultiCell(0, 10, "FIRMA:\n\nNOMBRE:\n\nCARGO:\n\nFECHA:", 0, 'L');
    
    // Salida del PDF
    ob_end_clean(); // Limpiar buffer de salida antes de la generación del PDF
    $filename = 'cotizacion_' . $no_cotizacion . '.pdf';
    $pdf->Output($filename, 'D');

} catch (PDOException $e) {
    ob_end_clean(); // Limpiar buffer en caso de error
    echo "Conexión fallida: " . $e->getMessage();
}
?>