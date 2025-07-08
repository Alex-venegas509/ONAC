<?php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idLab = $_POST['idLab'];

    // Prevenir inyección SQL
    $idLab = $conn->real_escape_string($idLab);

    // Consulta SQL
    $sql = "SELECT id_cliente, descripcion_item_ensayo FROM ensayo_cotizacion WHERE id_lab = '$idLab'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Convertir los resultados a un array asociativo
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode(null);
    }
}

$conn->close();
?>
