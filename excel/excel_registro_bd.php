<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Conexión a la BD
$conn = new mysqli("localhost", "root", "", "sena");
if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

$sql = "SELECT * FROM ensayo_cotizacion";
$result = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Encabezados
$headers = ['Tipo Cliente', 'Beneficiario', 'ID Lab', 'Cotización', 'NIT', 'Nombre de la empresa', 
'Nombre del cliente', 'Cargo', 'Telefono', 'Direccion', 'Ciudad', 'E-mail', 'ID cliente', 'Descripcion del item del ensayo',
'Ensayo a realizar', 'Metodo de ensayo', 'Acreditado', 'Criterio de aceptacion del item', 'Inspeccion realizada por', 
'Los items cumplen las condiciones de aceptacion', 'Observaciones del laboratorio', 'Observación del Cliente', 
'Laboratorio Asociado', 'Fecha de recepcion de item', 'Fecha pactada de entrega de resultados por parte del analista', 
'Fecha de entrega item al analista', 'Fecha de ejecucion del ensayo', 'No. Prefactura', 'Referencia de pago', 
'Valor contratado', 'Pago realizado', 'Fecha de pago', 'Fecha pactada de entrega de informe cliente', 'Fecha de emision de informe',
'Fecha de entrega del informe al cliente', 'Fecha de Recepcion de la Solicitud', 'Fecha de Cotizacion', 'Fecha de aprobacion de la cotizacion', 
'Aprobacion por parte del cliente', 'Fecha de recepcion / fecha de emision del ensayo', 'Fecha de envio de encuesta de satisfaccion', 
'Fecha de Diligenciamiento', 'NO. Factura electronica Siff Nacion'];
$sheet->fromArray($headers, NULL, 'A1');

// Datos
$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $lineData = [ $row['tipo_cliente'], $row['beneficiario'], $row['id_lab'], $row['cotizacion'], $row['nit'], $row['nombre_empresa'], 
    $row['nombre_cliente'], $row['cargo'], $row['telefono'], $row['direccion'], $row['ciudad'], $row['email'], $row['id_cliente'], 
    $row['descripcion_item_ensayo'], $row['ensayo_a_realizar'], $row['metodo_de_ensayo'], $row['acreditado'], $row['criterio_aceptacion_item'], 
    $row['inspeccion_realizada_por'], $row['items_cumplen_condiciones'], $row['observaciones_laboratorio'], $row['observaciones_cliente'], 
    $row['laboratorio_asociado'], $row['fecha_recepcion_item'], $row['fecha_entrega_resultados'], $row['fecha_entrega_item_analista'], 
    $row['fecha_ejecucion_ensayo'], $row['no_prefactura'], $row['referencia_pago'], $row['valor_contratado'], $row['pago_realizado'], $row['fecha_pago'], 
    $row['fecha_pactada_de_entrega_de_informe_cliente'], $row['fecha_emision_informe'], $row['fecha_entrega_informe_cliente'], $row['fecha_recepcion_solicitud'], 
    $row['fecha_cotizacion'], $row['fecha_aprobacion_cotizacion'], $row['aprobacion_cliente'], $row['fecha_recepcion_emision'], $row['envio_encuesta_satisfaccion'], 
    $row['fecha_diligenciamiento'], $row['factura_electronica']];
    
    $sheet->fromArray($lineData, NULL, 'A' . $rowNum);
    $rowNum++;
}

// Descargar archivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="ensayos_' . date('Y-m-d') . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
