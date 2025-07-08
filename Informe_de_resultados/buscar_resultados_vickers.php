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

$response = [];

if (isset($_POST['id_lab'])) {
    $id_lab = $_POST['id_lab'];

    // Consultar en la tabla "RESULTADO DEL ENSAYO: ASTM E92"
    $sql1 = "SELECT id_cliente, descripcion_item_ensayo, metodo_de_ensayo, acreditado FROM `RESULTADO DEL ENSAYO: ASTM E92` WHERE id_lab = ?";
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1) {
        $stmt1->bind_param("s", $id_lab);
        $stmt1->execute();
        $stmt1->bind_result($id_cliente, $descripcion_item_ensayo, $metodo_de_ensayo, $acreditado);
        $stmt1->fetch();

        $response['id_cliente'] = $id_cliente;
        $response['descripcion_item_ensayo'] = $descripcion_item_ensayo;
        $response['metodo_de_ensayo'] = $metodo_de_ensayo;
        $response['acreditado'] = $acreditado;

        $stmt1->close();
    }

    // Consultar en la tabla "observaciones cliente"
    $sql2 = "SELECT observaciones_cliente FROM `ensayo_cotizacion` WHERE id_lab = ?";
    $stmt2 = $conn->prepare($sql2);
    if ($stmt2) {
        $stmt2->bind_param("s", $id_lab);
        $stmt2->execute();
        $stmt2->bind_result($observaciones_cliente);
        $stmt2->fetch();

        $response['observaciones_cliente'] = $observaciones_cliente;

        $stmt2->close();
    }
}

$conn->close();

// Devolver la respuesta en formato JSON
echo json_encode($response);
?>
