<?php
session_start();
header('Content-Type: application/json');

// Mostrar errores para depurar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Buscar si ya existe una fila tipo encabezado
$sql = "SELECT id FROM evaluacion_capacidad WHERE tipo = 'encabezado' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Ya existe: actualizarla
    $fila = $result->fetch_assoc();
    $id = $fila['id'];

    $update_sql = "UPDATE evaluacion_capacidad SET version = ?, vigencia = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssi", $version, $vigencia, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
    }

    $stmt->close();
} else {
    // No existe: crear la fila
    $insert_sql = "INSERT INTO evaluacion_capacidad (version, vigencia, tipo) VALUES (?, ?, 'encabezado')";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ss", $version, $vigencia);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Insertado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al insertar']);
    }

    $stmt->close();
}

$conn->close();
?>