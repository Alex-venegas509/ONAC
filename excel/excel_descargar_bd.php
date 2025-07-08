<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Ejemplo de encabezados
$sheet->setCellValue('A1', 'Tipo de cliente');
$sheet->setCellValue('B1', 'Beneficiario');
$sheet->setCellValue('C1', 'ID Lab');
$sheet->setCellValue('D1', 'Cotización');
$sheet->setCellValue('E1', 'NIT');
$sheet->setCellValue('F1', 'Nombre de la empresa');
$sheet->setCellValue('G1', 'Nombre del cliente');
$sheet->setCellValue('H1', 'Cargo');
$sheet->setCellValue('I1', 'Teléfono');
$sheet->setCellValue('J1', 'Dirección');
$sheet->setCellValue('K1', 'Ciudad');
$sheet->setCellValue('L1', 'E-mail');
$sheet->setCellValue('M1', 'ID cliente');
$sheet->setCellValue('N1', 'Descripción del item del ensayo');
$sheet->setCellValue('O1', 'Ensayo a realizar');
$sheet->setCellValue('P1', 'Método de ensayo');
$sheet->setCellValue('Q1', 'Acreditado');
$sheet->setCellValue('R1', 'Criterio de aceptación del ítem');
$sheet->setCellValue('S1', 'Inspección realizada por');
$sheet->setCellValue('T1', 'Los ítems cumplen las condiciones de aceptación');
$sheet->setCellValue('U1', 'Observaciones del laboratorio');
$sheet->setCellValue('V1', 'Observación del Cliente');
$sheet->setCellValue('W1', 'Laboratorio Asociado');
$sheet->setCellValue('X1', 'Fecha de recepción de ítem');
$sheet->setCellValue('Y1', 'Fecha pactada de entrega de resultados por parte del analista');
$sheet->setCellValue('Z1', 'Fecha de entrega ítem al analista');
$sheet->setCellValue('AA1', 'Fecha de ejecución del ensayo');
$sheet->setCellValue('AB1', 'No. Prefactura');
$sheet->setCellValue('AC1', 'Referencia de pago');
$sheet->setCellValue('AD1', 'Valor contratado');
$sheet->setCellValue('AE1', 'Pago realizado');

$writer = new Xlsx($spreadsheet);

// Ocultar columnas que no quieres que el usuario vea
$columnasOcultas = ['E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'O', 'P', 'Q', 'R', 'W', 'AD'];
foreach ($columnasOcultas as $col) {
    $sheet->getColumnDimension($col)->setVisible(false);
}

// Encabezados para descargar el archivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="datos_exportados.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
?>
