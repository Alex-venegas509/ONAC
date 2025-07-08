<?php
$servername = "localhost";
$username = "root"; // Cambia esto por tu usuario de MySQL
$password = ""; // Cambia esto por tu contraseña de MySQL
$dbname = "sena"; // Cambia esto si tu base de datos tiene un nombre diferente

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode(["message" => "Error de conexión: " . $conn->connect_error]));
}

// Obtener los datos de la solicitud
$data = json_decode(file_get_contents("php://input"), true);

$espacioCentral1 = $data['espacio_central_1'];
$espacioDerecha1 = $data['espacio_derecha_1'];
$espacioDerecha2 = $data['espacio_derecha_2'];
$espacioDerecha3 = $data['espacio_derecha_3'];
$espacioDerecha4 = $data['espacio_derecha_4'];

// Actualizar datos en la base de datos (suponiendo que id = 1 para el único encabezado)
$sql = "UPDATE encabezado SET espacio_central_1=?, espacio_derecha_1=?, espacio_derecha_2=?, espacio_derecha_3=?, espacio_derecha_4=? WHERE id=1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $espacioCentral1, $espacioDerecha1, $espacioDerecha2, $espacioDerecha3, $espacioDerecha4);

if ($stmt->execute()) {
    echo json_encode(["message" => "Los cambios han sido guardados."]);
} else {
    echo json_encode(["message" => "Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>