<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Conexión a la BD
$conn = new mysqli("localhost", "root", "", "sena");
if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

$sql = "SELECT * FROM clientes";
$result = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Encabezados
$headers = ['Nit', 'Nombre de empresa', 'Nombre del cliente', 'Cargo', 'Telefono', 'Direccion', 
'Ciudad', 'Email', 'Clave pago pse', 'Fecha de ingreso', 'Actividad economica'];
$sheet->fromArray($headers, NULL, 'A1');

// Datos
$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $lineData = [ $row['nit'], $row['nombre_empresa'], $row['nombre_cliente'], $row['cargo'], $row['telefono'],
    $row['direccion'], $row['ciudad'], $row['email'], $row['clave_pago_pse'], $row['fecha_ingreso'], $row['actividad_economica']];
    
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
