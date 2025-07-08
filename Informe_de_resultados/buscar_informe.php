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

if (isset($_POST['cotizacion'])) {
    $cotizacion = $_POST['cotizacion'];

    $sql = "SELECT cotizacion, cotizacion, nombre_empresa, nit, nombre_cliente, direccion, ciudad, telefono, email, observaciones_cliente, fecha_ejecucion_ensayo, fecha_recepcion_item FROM ensayo_cotizacion WHERE cotizacion = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cotizacion);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $datos_cliente = $result->fetch_assoc();
        echo json_encode($datos_cliente);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode(['error' => 'No se proporcionó No. de Cotización']);
}

$conn->close();
?>
