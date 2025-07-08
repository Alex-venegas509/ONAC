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
        
        public function Header() {
            try {
                $this->SetTextColor(0, 0, 0);
                
                // Posición Y inicial para alinear todo
                $y_inicial = 15;
                
                // ENCABEZADO IZQUIERDO
                $this->SetXY(10, $y_inicial);
                $this->SetFont('helvetica', 'B', 10);
                $this->Cell(0, 4, 'CENTRO DE MATERIALES Y ENSAYOS', 0, 1, 'L');
                $this->SetX(10);
                $this->Cell(0, 4, 'REGIONAL DISTRITO CAPITAL', 0, 1, 'L');
                
                // TÍTULO PRINCIPAL CENTRADO
                $this->SetXY(80, $y_inicial + 2);
                $this->SetFont('helvetica', 'B', 14);
                $this->Cell(120, 6, 'COTIZACIÓN', 0, 1, 'C');
                
                // LOGOS (ajustados para tamaño vertical)
                $logo_x = 220;
                $logo_y = 12;
                $logo_ancho = 20;
                $logo_alto = 20;
                $logo_onacx = 200;
                $logo_onacy = 12;
                $logo_onac_ancho = 40;
                $logo_onac_alto = 16;
                
                if ($this->es_acreditado) {
                    // Logo ONAC
                    $rutas_onac = ['../img/onac.png', 'img/onac.png', './img/onac.png'];
                    
                    foreach ($rutas_onac as $ruta) {
                        if (file_exists($ruta)) {
                            try {
                                $this->Image($ruta, $logo_onacx, $logo_onacy, $logo_onac_ancho, $logo_onac_alto);
                                break;
                            } catch (Exception $e) {
                                // Continúa con la siguiente ruta
                            }
                        }
                    }
                } else {
                    // Logo SENA
                    $rutas_sena = ['../img/sena.png', 'img/sena.png', './img/sena.png'];
                    
                    foreach ($rutas_sena as $ruta) {
                        if (file_exists($ruta)) {
                            try {
                                $this->Image($ruta, $logo_x, $logo_y, $logo_ancho, $logo_alto);
                                break;
                            } catch (Exception $e) {
                                // Continúa con la siguiente ruta
                            }
                        }
                    }
                }
                
            } catch (Exception $e) {
                // En caso de error, continúa sin el header
            }
        }
        
        public function Footer() {
            $this->SetY(-15);
            $this->SetFont('helvetica', 'I', 8);
            $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
        }
    }

    // CAMBIO PRINCIPAL: Orientación vertical y tamaño personalizado
    $pdf = new MYPDF('P', PDF_UNIT, array(280, 396), true, 'UTF-8', false);
    
    // Configurar si es acreditado
    $pdf->setEsAcreditado($es_acreditado);

    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Centro de Materiales y Ensayos');
    $pdf->SetTitle('Cotización ' . $no_cotizacion);
    $pdf->SetSubject('Cotización');
    $pdf->SetKeywords('TCPDF, PDF, Cotización');

    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetMargins(10, 30, 10); // Márgenes ajustados para formato vertical
    $pdf->SetHeaderMargin(5);
    $pdf->SetFooterMargin(10);
    $pdf->setPrintHeader(true);

    $pdf->AddPage();

    // Tabla con No. de Cotización a la izquierda y Fecha de Cotización a la derecha
    $tbl_cotizacion = '
    <table cellpadding="2" width="100%">
        <tr>
            <td style="width: 50%; text-align: left; font-size: 9px;">
                <strong>No. de Cotización:</strong> ' . htmlspecialchars($row['no_cotizacion']) . '
            </td>
            <td style="width: 50%; text-align: right; font-size: 9px;">
                <strong>Fecha de Cotización:</strong> ' . htmlspecialchars($row['fecha_cotizacion']) . '
            </td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_cotizacion, true, false, false, false, '');

    // Espacio antes del título principal
    $pdf->Ln(3);

    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'DATOS DEL CLIENTE', 1, 1, 'C', 1);

    // Tabla de datos del cliente
    $pdf->SetFont('helvetica', '', 8);
    $tbl_cliente = '
    <table cellpadding="2" width="100%">
        <tr>
            <td colspan="2" style="font-size: 8px;"><strong>Nombre de la empresa / cliente:</strong> ' . htmlspecialchars($row['nombre_empresa']) . '</td>
        </tr>
        <tr>
            <td style="width: 50%; font-size: 8px;"><strong>Nombre del contacto:</strong> ' . htmlspecialchars($row['nombre_cliente']) . '</td>
            <td style="width: 50%; font-size: 8px;"><strong>NIT:</strong> ' . htmlspecialchars($row['nit']) . '</td>
        </tr>
        <tr>
            <td style="width: 50%; font-size: 8px;"><strong>Dirección:</strong> ' . htmlspecialchars($row['direccion']) . '</td>
            <td style="width: 50%; font-size: 8px;"><strong>Ciudad:</strong> ' . htmlspecialchars($row['ciudad']) . '</td>
        </tr>
        <tr>
            <td style="width: 50%; font-size: 8px;"><strong>Teléfono:</strong> ' . htmlspecialchars($row['telefono']) . '</td>
            <td style="width: 50%; font-size: 8px;"><strong>E-mail:</strong> ' . htmlspecialchars($row['email']) . '</td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_cliente, true, false, false, false, '');

    $pdf->Ln(3);

    // Título principal "DESCRIPCIÓN ÍTEM(S) DE ENSAYO"
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'DESCRIPCIÓN ÍTEM(S) DE ENSAYO', 1, 1, 'C', 1);

    // Tabla de ítems - TODOS los ítems, no solo los acreditados
    $pdf->SetFont('helvetica', '', 7);
    $tbl_items = '
    <table border="1" cellpadding="1" width="100%">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="width: 8%; font-size: 7px;"><strong>ID lab</strong></th>
                <th style="width: 8%; font-size: 7px;"><strong>ID cliente</strong></th>
                <th style="width: 15%; font-size: 7px;"><strong>Descripción del ítem</strong></th>
                <th style="width: 16%; font-size: 7px;"><strong>Ensayo a realizar</strong></th>
                <th style="width: 8%; font-size: 7px;"><strong>Acreditado</strong></th>
                <th style="width: 10%; font-size: 7px;"><strong>Método De Ensayo</strong></th>
                <th style="width: 10%; font-size: 7px;"><strong>Cantidad de Ensayos</strong></th>
                <th style="width: 12%; font-size: 7px;"><strong>Valor unitario</strong></th>
                <th style="width: 13%; font-size: 7px;"><strong>Valor total</strong></th>
            </tr>
        </thead>
        <tbody>';
    
    // Iterar a través de TODOS los ítems
    foreach ($items as $item) {
        $tbl_items .= '
            <tr>
                <td style="width: 8%; font-size: 7px;">' . htmlspecialchars($item['id_lab']) . '</td>
                <td style="width: 8%; font-size: 7px;">' . htmlspecialchars($item['id_cliente']) . '</td>
                <td style="width: 15%; font-size: 7px;">' . htmlspecialchars($item['descripcion_item_ensayo']) . '</td>
                <td style="width: 16%; font-size: 7px;">' . htmlspecialchars($item['ensayo_a_realizar']) . '</td>
                <td style="width: 8%; font-size: 7px;">' . htmlspecialchars($item['acreditado']) . '</td>
                <td style="width: 10%; font-size: 7px;">' . htmlspecialchars($item['metodo_de_ensayo']) . '</td>
                <td style="width: 10%; font-size: 7px;">' . htmlspecialchars($item['cantidad_ensayos'] ?? '') . '</td>
                <td style="width: 12%; font-size: 7px;">' . htmlspecialchars($item['valor_unitario'] ?? '') . '</td>
                <td style="width: 13%; font-size: 7px;">' . htmlspecialchars($item['valor_total'] ?? '') . '</td>
            </tr>';
    }
    
    $tbl_items .= '
        </tbody>
    </table>';
    
    $pdf->writeHTML($tbl_items, true, false, false, false, '');

    // Suma total
    $pdf->Ln(3);
    $tbl_suma = '
    <table cellpadding="2" width="100%">
        <tr>
            <td style="width: 80%; text-align: right; font-size: 9px;"><strong>SUMA TOTAL:</strong></td>
            <td style="width: 20%; text-align: right; border: 1px solid; font-size: 9px;"><strong>$' . number_format($row['suma_total'], 2) . '</strong></td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_suma, true, false, false, false, '');

    $pdf->Ln(5);
    
    // Duplicar No. de Cotización y Fecha
    $tbl_cotizacion2 = '
    <table cellpadding="2" width="100%">
        <tr>
            <td style="width: 50%; text-align: left; border: 1px solid; padding: 3px; font-size: 9px;">
                <strong>No. de Cotización:</strong> ' . htmlspecialchars($row['no_cotizacion']) . '
            </td>
            <td style="width: 50%; text-align: right; font-size: 9px;">
                <strong>Fecha de Cotización:</strong> ' . htmlspecialchars($row['fecha_cotizacion']) . '
            </td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_cotizacion2, true, false, false, false, '');

    $pdf->Ln(3);

    // Resto del contenido (condiciones comerciales, observaciones, etc.)
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'CONDICIONES COMERCIALES', 1, 1, 'C', 1);

    $pdf->Ln(3);
    $pdf->SetFont('helvetica', '', 8);
    
    $condiciones = "1. Para conocer el alcance de los ensayos acreditados por parte del ONAC, lo invitamos a consultar el siguiente PDF en: https://onac.org.co/certificados/17-LAB-008.pdf

2. Oferta válida 30 días a partir de la fecha de emisión de la cotización.

3. Esta cotización incluye solo los ensayos descritos en ella; cualquier ensayo adicional o reproceso tendrá su respectivo costo.

4. Para ser recepcionados los ítems de ensayo, deben cumplir con lo exigido en la oferta del laboratorio que se encuentra publicado en el blog: http://materialesyensayosena.blogspot.com.co/p/servicios-tecnologicos.html

5. Los ítems de ensayo deben ser preparados, transportados y suministrados por el cliente.

6. Si se requiere cortar, empastillar o preparar el ítem de ensayo, por estar fuera de las condiciones especificadas en el blog, el cliente debe asumir el costo adicional por cada una de estas operaciones.

7. Si en el momento de la inspección del ítem a ensayar se encuentra que este no es apto para el ensayo a ejecutar, se solicitará al cliente reemplazar y/o ajustar el mismo bajo las condiciones requeridas.

8. Al momento de recibir en el laboratorio el ítem a ser ensayado, se corroborarán sus características para la aplicación del método descrito en la presente cotización. De no ser apto o surgen cambios de la presente cotización, esta se anula y se genera una nueva cotización.

9. Horario de recepción de ítems para ensayo: Lunes a viernes de 8:00 am a 12:00 pm.

10. Si esta cotización es aprobada por el cliente, por favor firmar en la parte inferior del campo denominado APROBACIÓN DE LA COTIZACIÓN POR PARTE DEL CLIENTE y devolverla personalmente o por correo electrónico a laboratoriocme@sena.edu.co

11. La fecha prevista para entrega de informe de resultados es establecida según la capacidad de los laboratorios del Centro. Cuando exista modificación de la fecha acordada inicialmente, se informará de manera anticipada el cambio de fecha requerida para la entrega del mismo.

12. Una vez se cumpla con las condiciones dimensionales y técnicas del ítem de ensayo y se evidencie el pago del servicio contratado, se procederá a programar según disponibilidad del laboratorio la ejecución del ensayo correspondiente.

13. Una vez emitido el informe de resultados y recibido digitalmente por el cliente, este cuenta con 12 meses para el retiro físico del mismo.

14. El Centro de Materiales y Ensayos de la Regional Distrito Capital del SENA no autoriza a sus clientes, bajo ninguna circunstancia, para que hagan uso de su símbolo, ni del símbolo de acreditación de ONAC y/o referencia a la condición de acreditado en sus publicaciones, publicidad, en documentos de tipo comercial o transaccional.

15. Cualquier PQRS, puede dirigirse al correo electrónico: laboratoriocme@sena.edu.co

16. Solamente se suministrará información confidencial de un cliente, cuando sea autorizada por las disposiciones contractuales o requerida por la ley, y se notificará al cliente sobre la información entregada, salvo que la autoridad lo prohíba.

17. La información acerca del cliente, será confidencial entre el cliente y el laboratorio y por ningún motivo esta información será suministrada por el laboratorio a terceros. Cuando la información sea obtenida de fuentes diferentes al cliente, debe ser confidencial entre el cliente y el laboratorio.

18. El laboratorio no proporciona declaraciones de conformidad con una especificación o norma, ni expresa opiniones e interpretaciones ni mediante diálogos y/o por escrito, sobre los resultados emitidos en este informe.

19. Considerando las disposiciones establecidas por la Ley 1581 de 2012 sobre el Régimen General de Protección de Datos, el Cliente Titular de esta cotización, autoriza el tratamiento de sus datos personales con derecho a conocer, actualizar o rectificar sus datos y el laboratorio puede informarle sobre eventos organizados por esta Entidad, sobre los servicios que prestamos, las publicaciones que elaboramos y para solicitarle que evalúe la calidad de nuestros servicios.

20. Concluida la ejecución del ensayo, el cliente tendrá un plazo de 30 días para el retiro de los ítems; después del tiempo mencionado el laboratorio procederá a la disposición de los mismos.";

    $pdf->MultiCell(0, 4, $condiciones, 0, 'L');

    $pdf->Ln(3);

    // OBSERVACIONES DEL CLIENTE
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'OBSERVACIONES DEL CLIENTE', 1, 1, 'C', 1);

    $pdf->Ln(3);
    $pdf->SetFont('helvetica', '', 8);
    $pdf->MultiCell(0, 8, $row['observaciones_cliente'] ?? '', 0, 'L');

    // OBSERVACIONES DEL LABORATORIO
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'OBSERVACIONES DEL LABORATORIO', 1, 1, 'C', 1);
        
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', '', 8);
    $pdf->MultiCell(0, 8, $row['observaciones_laboratorio'] ?? '', 0, 'L');
    
    $pdf->Ln(3);
    $pdf->MultiCell(0, 8, "Cordialmente\n\nAdriana Herrera\nAsistente Laboratorio\n\nAvenida 30 No. 17B-25 Sur Bogotá D.C\n\nCorreo: laboratoriocme@sena.edu.co", 0, 'L');
    
    $pdf->Ln(3);
    
    // AUTORIZACIÓN DE DISPOSICIÓN DE ÍTEMS
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'AUTORIZACIÓN DE DISPOSICIÓN DE ITEMS', 1, 1, 'C', 1);
    
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', '', 8);
    
    $respuesta_texto = '';
    if (isset($row['respuesta'])) {
        $respuesta_texto = ($row['respuesta'] == 'si') ? ' ☑ Sí  ☐ No' : ' ☐ Sí  ☑ No';
    } else {
        $respuesta_texto = ' ☐ Sí  ☐ No';
    }
    
    $pdf->MultiCell(0, 8, "¿Autoriza la eliminación de ítem(s) ensayado(s), antes de los 30 días descritos en la condición 20?\n" . $respuesta_texto, 0, 'L');

    $pdf->Ln(3);

    // APROBACIÓN DE LA COTIZACIÓN
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(0, 8, 'APROBACIÓN DE LA COTIZACIÓN POR PARTE DEL CLIENTE', 1, 1, 'C', 1);
    
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', '', 8);
    $pdf->MultiCell(0, 8, "Si usted está de acuerdo con la presente cotización, por favor deje constancia de su aprobación diligenciando los datos y firma de quien la aprueba, generando con esto el contrato entre las partes. Posteriormente envíela al correo laboratoriocme@sena.edu.co o entréguela personalmente a la asistente de los laboratorios del CENTRO DE MATERIALES Y ENSAYOS:", 0, 'L');
    
    $pdf->Ln(5);
    
    // Campos de firma
    $tbl_firma = '
    <table cellpadding="8" width="100%">
        <tr>
            <td style="width: 50%; border-bottom: 1px solid black; font-size: 8px;">
                <strong>FIRMA:</strong><br><br><br>
            </td>
            <td style="width: 50%; border-bottom: 1px solid black; font-size: 8px;">
                <strong>NOMBRE:</strong><br><br><br>
            </td>
        </tr>
        <tr>
            <td style="width: 50%; border-bottom: 1px solid black; font-size: 8px;">
                <strong>CARGO:</strong><br><br><br>
            </td>
            <td style="width: 50%; border-bottom: 1px solid black; font-size: 8px;">
                <strong>FECHA:</strong><br><br><br>
            </td>
        </tr>
    </table>';
    $pdf->writeHTML($tbl_firma, true, false, false, false, '');
    
    // Salida del PDF
    ob_end_clean();
    $filename = 'cotizacion_' . $no_cotizacion . '.pdf';
    $pdf->Output($filename, 'D');

} catch (PDOException $e) {
    ob_end_clean();
    echo "Error de conexión: " . $e->getMessage();
}
?>