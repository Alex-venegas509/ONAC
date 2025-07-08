<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Ejemplo de encabezados
$sheet->setCellValue('A1', 'Parámetro medido');
$sheet->setCellValue('B1', 'Resultados Obtenidos');
$sheet->setCellValue('C1', 'Unidades');
$sheet->setCellValue('D1', 'Incertidumbre expandida Uexp (k=2)');

$writer = new Xlsx($spreadsheet);

// Encabezados para descargar el archivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="datos_exportados.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
?>