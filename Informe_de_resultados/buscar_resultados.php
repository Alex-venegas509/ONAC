<?php
if (isset($_GET['id_lab'])) {
    $id_lab = $_GET['id_lab'];

    // Configuración de la base de datos
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "sena";

    // Crear conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar conexión
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'error' => 'Conexión fallida: ' . $conn->connect_error]));
    }

    // Consulta SQL
    $sql = "SELECT id_cliente, descripcion_item_ensayo FROM ensayo_cotizacion WHERE id_lab = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id_lab);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo json_encode([
                'success' => true,
                'id_cliente' => $row['id_cliente'],
                'descripcion_item_ensayo' => $row['descripcion_item_ensayo']
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'No se encontraron resultados']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Error en la preparación de la consulta']);
    }

    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'ID Lab no proporcionado']);
}
?>
