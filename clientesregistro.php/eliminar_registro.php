<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$database = "sena";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo "Conexión fallida";
    exit;
}

// Verificamos que haya un ID recibido por POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $nit = $conn->real_escape_string($_POST["id"]);

    $sql = "DELETE FROM clientes WHERE nit = '$nit'";

    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    http_response_code(400);
    echo "Solicitud inválida";
}

$conn->close();
?>
