<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_lab = $_POST['id_lab'];
    
    $sql = "SELECT id_cliente, descripcion_item_ensayo, metodo_de_ensayo, acreditado, observaciones_laboratorio
            FROM ensayo_cotizacion 
            WHERE id_lab = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_lab);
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
