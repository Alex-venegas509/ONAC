<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_POST['nit'])) {
    $nit = $_POST['nit'];

    // Consulta para buscar datos del cliente basado en el NIT
    $sql = "SELECT * FROM clientes WHERE nit = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nit);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "No se encontraron datos"]);
    }

    $stmt->close();
}

$conn->close();
?>
