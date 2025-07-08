<?php
// Configurar conexión a la base de datos
$host = 'localhost'; // Cambia estos valores por los correspondientes a tu servidor
$dbname = 'sena';
$user = 'root';
$pass = '';

$conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

// Función para obtener los datos según el ID Lab
function obtenerDatosEnsayo($idLab) {
    global $conn;
    $stmt = $conn->prepare("SELECT metodo_ensayo, acreditado FROM ensayo_cotizacion WHERE id_lab = :id_lab");
    $stmt->bindParam(':id_lab', $idLab);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Verificar si se envió una solicitud AJAX
if (isset($_POST['id_lab'])) {
    $idLab = $_POST['id_lab'];
    $datos = obtenerDatosEnsayo($idLab);
    echo json_encode($datos);
    exit;
}
?>
