<?php
// buscar_resultados_item(s).php

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener el ID lab desde la solicitud AJAX
$id_lab = $_POST['id_lab'];

// Consultar los datos de la tabla 'ensayo_cotizacion'
$sql = "SELECT id_cliente, descripcion_item_ensayo, Metodo_de_ensayo, acreditado 
        FROM ensayo_cotizacion 
        WHERE id_lab = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_lab);
$stmt->execute();
$result = $stmt->get_result();

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Devolver los datos en formato JSON
echo json_encode($data);

$stmt->close();
$conn->close();
?>
