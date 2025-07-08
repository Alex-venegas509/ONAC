<?php
// Conexión a la base de datos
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

// Verificar si se ha proporcionado el 'id_lab'
if (isset($_GET['id_lab'])) {
    $id_lab = trim($_GET['id_lab']);  // Elimina espacios en blanco adicionales

    // Asegurarse de que el 'id_lab' no esté vacío
    if (!empty($id_lab)) {
        // Consulta SQL para obtener los datos
        $sql = "SELECT id_cliente, descripcion_item_ensayo, metodo_de_ensayo, acreditado, observaciones_laboratorio FROM ensayo_cotizacion WHERE id_lab = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id_lab);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Devolver los datos en formato JSON
            $data = $result->fetch_assoc();
            echo json_encode($data);
        } else {
            // Devolver un mensaje de error si no se encuentran datos
            echo json_encode(['error' => 'No se encontraron datos para el ID Lab proporcionado.']);
        }

        $stmt->close();
    } else {
        echo json_encode(['error' => 'El ID Lab está vacío.']);
    }
} else {
    echo json_encode(['error' => 'No se ha proporcionado un ID Lab.']);
}

$conn->close();
?>
