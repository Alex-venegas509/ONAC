<?php

require_once('./tcpdf/tcpdf.php');

// Evitar cualquier tipo de salida antes de generar el PDF
error_reporting(E_ERROR | E_PARSE);
ob_start();

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT * FROM evaluacion_capacidad";
$result = $conn->query($sql);

class MYPDF extends TCPDF {
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

$pdf = new MYPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Tu Nombre');
$pdf->SetTitle('Reporte de Evaluación de Capacidad');
$pdf->SetSubject('Reporte de Evaluación de Capacidad');
$pdf->SetKeywords('TCPDF, PDF, Evaluación, Capacidad');

$pdf->SetFont('helvetica', '', 10);
$pdf->SetMargins(15, 27, 15);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(10);
$pdf->setPrintHeader(false);

$pdf->AddPage();

$htmlHeader = <<<EOD
<table width="100%" border="1" cellpadding="5">
    <tr>
        <td width="25%" style="text-align:center;">
            <img src="../img/sena.png" width="80" height="80" />
        </td>
        <td width="50%" style="text-align:center;">
            <strong style="font-size: 14px; font-family: system-ui;">CENTRO DE MATERIALES Y ENSAYOS REGIONAL DISTRITO CAPITAL</strong><br>
            <span style="font-size: 10px; font-family: system-ui;">Evaluación Capacidad de los Laboratorios</span>
        </td>
        <td width="25%" style="text-align:right;">
            <div style="font-size: 9px; color: Red;  font-family: system-ui;">
                <div>Código:F-006</div>
                <div>Versión:006</div>
                <div>Inicio de Vigencia:2024-01-29</div>
            </div>
        </td>
    </tr>
</table>
EOD;

$pdf->writeHTML($htmlHeader, true, false, false, false, '');

$html = <<<EOD
<style>
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table, th, td {
        border: 1px solid #000;
    }
    th {
        padding: 8px;
        text-align: left;
        font-family: system-ui;
        background-color: #d3d3d3;
        color: #333;
    }
    td {
        padding: 8px;
        text-align: left;
        font-family: system-ui;
    }
    .bloque {
        margin-bottom: 15px;
    }
    tr.separacion {
        height: 10px;
    }
</style>
<h1>Reporte de Evaluación de Capacidad</h1>
EOD;

if ($result->num_rows > 0) {
    $html .= '<table>';
    $html .= '<tr>
                <th>Fecha de Ingreso</th>
                <th>Equipos</th>
                <th>Método de Ensayo</th>
                <th>Personal</th>
                <th>Condiciones Ambientales</th>
                <th>Materiales Requeridos</th>
                <th>ID Lab</th>
                <th>Ensayos</th>
                <th>Número de Ensayos</th>
                <th>Tiempo Requerido (horas)</th>
                <th>Ensayos Pendientes</th>
                <th>Fecha Entrega - Analista</th>
                <th>Fecha Entrega - Cliente</th>
              </tr>';
    
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>';
        $html .= '<td>' . $row['fecha_ingreso'] . '</td>';
        $html .= '<td>' . ($row['equipos'] ? 'Sí' : 'No') . '</td>';
        $html .= '<td>' . ($row['metodo_ensayo'] ? 'Sí' : 'No') . '</td>';
        $html .= '<td>' . ($row['personal'] ? 'Sí' : 'No') . '</td>';
        $html .= '<td>' . ($row['condiciones_ambientales'] ? 'Sí' : 'No') . '</td>';
        $html .= '<td>' . $row['materiales_requeridos'] . '</td>';
        $html .= '<td>' . $row['id_lab'] . '</td>';
        $html .= '<td>' . $row['ensayo'] . '</td>';
        $html .= '<td>' . $row['numero_ensayos'] . '</td>';
        $html .= '<td>' . $row['tiempo_ejecucion'] . '</td>';
        $html .= '<td>' . $row['ensayos_pendientes'] . '</td>';
        $html .= '<td>' . $row['fecha_entrega_analista'] . '</td>';
        $html .= '<td>' . $row['fecha_entrega_cliente'] . '</td>';
        $html .= '</tr>';
        $html .= '<tr class="separacion"></tr>';
    }
    $html .= '</table>';
} else {
    $html .= '<p style="text-align: center;">No hay datos disponibles</p>';
}

// Bloque final con el estado del informe y la ID
$html .= <<<EOD
<br><br>
<table width="100%" border="1" cellpadding="5" style="background-color: #f9f9f9;">
    <tr>
        <th style="background-color: #d3d3d3; text-align:left; font-family: system-ui; font-size: 10px;">Estado del Informe</th>
        <td style="font-family: system-ui; font-size: 10px; color: Red;">Informe Generado Correctamente</td>
    </tr>
    <tr>
        <th style="background-color: #d3d3d3; text-align:left; font-family: system-ui; font-size: 10px;">ID del Informe</th>
        <td style="font-family: system-ui; font-size: 10px;">2024-01-29</td>
    </tr>
</table>
EOD;

$pdf->writeHTML($html, true, false, true, false, '');

ob_end_clean();

$filename = 'reporte_evaluacion_capacidad.pdf';
$pdf->Output($filename, 'D');
$conn->close();
?>
