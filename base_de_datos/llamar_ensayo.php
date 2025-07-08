<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ensayo = $_POST['ensayo'];

    $sql = "SELECT valor_unitario, metodo_de_ensayo, acreditado, laboratorio, parametros FROM tipo_ensayos WHERE ensayo_a_realizar = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ensayo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "No se encontraron datos para el ensayo seleccionado."]);
    }

    $stmt->close();
    $conn->close();
}
?>
