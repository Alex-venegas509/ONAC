<?php
session_start();

header('Content-Type: application/json');

// Validar que llegaron los datos
if (!isset($_POST['version'], $_POST['vigencia'])) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

$version = trim($_POST['version']);
$vigencia = trim($_POST['vigencia']);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Conexión fallida']);
    exit;
}

// Obtener la última fila (puedes cambiar esto por cotización específica si quieres)
$sql = "SELECT id FROM ensayo_cotizacion ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $fila = $result->fetch_assoc();
    $id = $fila['id'];

    $update_sql = "UPDATE ensayo_cotizacion 
                   SET version = ?, vigencia = ? 
                   WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssi", $version, $vigencia, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'No se encontró registro para actualizar']);
}

$conn->close();
?>