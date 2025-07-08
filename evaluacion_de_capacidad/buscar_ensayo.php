<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idLab = $_POST['id_lab'] ?? '';

    $conn = new mysqli("localhost", "root", "", "sena");

    if ($conn->connect_error) {
        echo json_encode(['error' => 'Conexión fallida']);
        exit();
    }

    $stmt = $conn->prepare("SELECT ensayo_a_realizar FROM ensayo_cotizacion WHERE id_lab = ?");
    $stmt->bind_param("s", $idLab);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode(['ensayo_a_realizar' => $row['ensayo_a_realizar']]);
    } else {
        // ✅ Devuelve un objeto vacío para evitar el error en JS
        echo json_encode(['ensayo_a_realizar' => 'No encontrado']);
    }

    $stmt->close();
    $conn->close();
}
?>
