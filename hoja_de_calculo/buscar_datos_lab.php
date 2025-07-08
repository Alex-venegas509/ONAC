<?php
session_start();

// Verificar sesión
if (empty($_SESSION["id"])) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(["error" => "Sesión expirada"]);
    } else {
        header("location:login.php");
    }
    exit();
}

header('Content-Type: application/json');

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['error' => 'La conexión a la base de datos falló: ' . $conn->connect_error]);
    exit();
}

if (isset($_POST['id_lab']) && !empty($_POST['id_lab'])) {
    $id_lab = trim($_POST['id_lab']);
    
    $sql = "SELECT cotizacion, id_cliente, descripcion_item_ensayo, ensayo_a_realizar, 
                   metodo_de_ensayo, fecha_recepcion_item, fecha_entrega_resultados,
                   observaciones_laboratorio, observaciones_cliente
            FROM ensayo_cotizacion 
            WHERE id_lab = ?";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $id_lab);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode($row);
        } else {
            echo json_encode(['message' => 'No se encontraron datos para el ID LAB proporcionado']);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['error' => 'Error en la preparación de la consulta: ' . $conn->error]);
    }
    
    $conn->close();
} else {
    echo json_encode(['error' => 'El parámetro id_lab es requerido y no puede estar vacío']);
}
?>