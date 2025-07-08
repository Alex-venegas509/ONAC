<?php
// Datos de conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Inicializar variables
$id_cliente = $descripcion_item_ensayo = $metodo_de_ensayo = $acreditado = "";

// Verificar si el ID Lab ha sido ingresado
if (isset($_POST['id_lab'])) {
    $id_lab = $_POST['id_lab'];

    // Consulta SQL para obtener los datos según el ID Lab
    $sql = "SELECT id_cliente, descripcion_item_ensayo, metodo_de_ensayo, acreditado, observaciones_laboratorio  FROM ensayo_cotizacion WHERE id_lab = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_lab);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si se encuentran resultados, llenar las variables
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode([]);
    }
    $stmt->close();
} else {
    echo json_encode([]);
}

// Cerrar la conexión
$conn->close();
?>
