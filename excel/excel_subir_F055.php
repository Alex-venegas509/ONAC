<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_FILES['archivo'])) {
    http_response_code(400);
    echo json_encode(["error" => "No se recibió el archivo."]);
    exit;
}

$archivo = $_FILES['archivo']['tmp_name'];

if (!file_exists($archivo)) {
    http_response_code(400);
    echo json_encode(["error" => "El archivo no se ha subido correctamente."]);
    exit;
}

try {
    $spreadsheet = IOFactory::load($archivo);
    $hoja = $spreadsheet->getActiveSheet();
    $datos = [];

    foreach ($hoja->getRowIterator(2) as $fila) {
        $celda = [];
        foreach ($fila->getCellIterator() as $cell) {
            if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                $celda[] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cell->getValue())->format('Y-m-d');
            } else {
                $celda[] = $cell->getFormattedValue();
            }
        }
        $datos[] = $celda;
    }

    echo json_encode($datos);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al procesar el archivo: " . $e->getMessage()]);
}