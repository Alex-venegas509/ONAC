<?php
// Conexión a la base de datos
$host = 'localhost';
$dbname = 'sena';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Conexión fallida: ' . $e->getMessage();
    exit();
}

// Obtener el ID Lab desde la solicitud POST
$id_lab = $_POST['id_lab'];

// Preparar y ejecutar la consulta
$stmt = $pdo->prepare("SELECT id_cliente, descripcion_item_ensayo, parametro_medido, unidades, resultados_obtenidos, incertidumbre, Metodo_de_ensayo, acreditado FROM ensayo_cotizacion WHERE id_lab = :id_lab");
$stmt->bindParam(':id_lab', $id_lab, PDO::PARAM_STR);
$stmt->execute();

// Obtener los resultados
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Devolver los resultados en formato JSON
echo json_encode($data);
