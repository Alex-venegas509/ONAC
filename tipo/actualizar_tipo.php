<?php
session_start();
if (empty($_SESSION["id"])) {
    exit("Acceso denegado");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['tipo']) || !is_array($_POST['tipo'])) {
        exit("No se recibieron datos válidos.");
    }

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "sena";

    $conn = new mysqli($servername, $username, $password, $database);
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    foreach ($_POST['tipo'] as $id => $nuevoTipo) {
        $id = intval($id);
        $nuevoTipo = $conn->real_escape_string($nuevoTipo); 
        $sql = "UPDATE usuarios SET tipo = '$nuevoTipo' WHERE id = $id";
        $conn->query($sql);
    }

    $conn->close();
    echo "Actualización completada correctamente";
}
?>