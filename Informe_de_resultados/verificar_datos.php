<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "sena";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consultar tabla
$sql = "SELECT COUNT(*) as total FROM f055";
$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    echo "Total de registros en f055: " . $row['total'];
} else {
    echo "Error al consultar: " . $conn->error;
}

$conn->close();
?>