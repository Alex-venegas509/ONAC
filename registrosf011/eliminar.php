<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Eliminar el registro de la base de datos
    $sql = "DELETE FROM f011 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "Registro eliminado exitosamente.";
    } else {
        echo "Error al eliminar el registro: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "ID de registro no especificado.";
}

$conn->close();

// Redirigir de nuevo a la lista de cotizaciones
header("Location: index.php");
exit;
?>
