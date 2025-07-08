<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_POST['ensayo-a-realizar'])) {
    $ensayo = $_POST['ensayo-a-realizar'];
    $sql = "SELECT descripcion_item_ensayo AS descripcion, metodo_de_ensayo AS metodo, acreditado FROM tipo_ensayos WHERE ensayo_a_realizar = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ensayo);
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
