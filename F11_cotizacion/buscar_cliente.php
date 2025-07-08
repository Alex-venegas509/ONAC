<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_POST['cotizacion'])) {
    $cotizacion = $_POST['cotizacion'];

   
    $sql_cliente = "SELECT * FROM ensayo_cotizacion WHERE cotizacion = ?";
    $stmt_cliente = $conn->prepare($sql_cliente);
    $stmt_cliente->bind_param("s", $cotizacion);
    $stmt_cliente->execute();
    $result_cliente = $stmt_cliente->get_result();

    $cliente = [];
    if ($row_cliente = $result_cliente->fetch_assoc()) {
        $cliente = $row_cliente;
    }

    $sql_items = "SELECT * FROM ensayo_cotizacion WHERE cotizacion = ?";
    $stmt_items = $conn->prepare($sql_items);
    $stmt_items->bind_param("s", $cotizacion);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();

    $items = [];
    while ($row_items = $result_items->fetch_assoc()) {
        $items[] = $row_items;
    }

    $data = [
        "cliente" => $cliente,
        "items" => $items
    ];

    echo json_encode($data);

    $stmt_cliente->close();
    $stmt_items->close();
}

$conn->close();
?>
