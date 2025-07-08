<?php
require_once('../tcpdf/tcpdf.php'); 

$servername = "localhost";
$username = "root";
$password = "";
$database = "sena";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT * FROM clientes";
$result = $conn->query($sql);

$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('SENA');
$pdf->SetTitle('Lista de Clientes');
$pdf->SetSubject('Lista de Clientes');
$pdf->SetKeywords('PDF, Lista, Clientes, SENA');

$pdf->AddPage();

$html = '
<style>
    h1 {
        text-align: center;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th {
        background-color: #007bff;
        color: #fff;
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
        font-size: 12px;
    }
    td {
        padding: 10px;
        border-bottom: 1px solid #dee2e6;
        font-size: 10px;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    .center {
        text-align: center;
    }
</style>
<h1>SENA - Lista de Clientes</h1>
<table cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th class="center">NIT</th>
            <th>Nombre de la Empresa</th>
            <th>Nombre del Cliente</th>
            <th>Cargo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Email</th>
            <th>Clave de Pago PSE</th>
            <th>Fecha de Ingreso</th>
            <th>Actividad Económica</th>
        </tr>
    </thead>
    <tbody>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>
            <td class="center">' . $row["nit"] . '</td>
            <td>' . $row["nombre_empresa"] . '</td>
            <td>' . $row["nombre_cliente"] . '</td>
            <td>' . $row["cargo"] . '</td>
            <td>' . $row["telefono"] . '</td>
            <td>' . $row["direccion"] . '</td>
            <td>' . $row["ciudad"] . '</td>
            <td>' . $row["email"] . '</td>
            <td class="center">' . $row["clave_pago_pse"] . '</td>
            <td class="center">' . $row["fecha_ingreso"] . '</td>
            <td>' . $row["actividad_economica"] . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="11" class="center">No hay clientes registrados.</td></tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');

$pdfFileName = 'lista_clientes_' . date('Y-m-d') . '.pdf';

$pdf->Output($pdfFileName, 'D');

$conn->close();
?>
