<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_FILES['archivo'])) {
    $archivo = $_FILES['archivo']['tmp_name'];
    $spreadsheet = IOFactory::load($archivo);
    $hoja = $spreadsheet->getActiveSheet();
    $datos = [];

    foreach ($hoja->getRowIterator(2) as $fila) { // Asumimos que la fila 1 es encabezado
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

    // Devuelve los datos en JSON
    echo json_encode($datos);
}

