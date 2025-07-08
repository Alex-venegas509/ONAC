<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ensayo'])) {
    $ensayo = $conn->real_escape_string($_POST['ensayo']);

  
    $sqlTiempo = "SELECT tiempo_requerido_horas FROM tipo_ensayos WHERE ensayo_a_realizar = ?";
    $stmt = $conn->prepare($sqlTiempo);
    $stmt->bind_param('s', $ensayo);
    $stmt->execute();
    $result = $stmt->get_result();

  
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $response = [
            'tiempo_requerido_horas' => $data['tiempo_requerido_horas']
        ];
    } else {
        $response = [
            'tiempo_requerido_horas' => 'No encontrado'
        ];
    }

 
    echo json_encode($response);

    $stmt->close();
} else {
    echo json_encode(['error' => 'Ensayo no proporcionado']);
}

$conn->close();
?>
