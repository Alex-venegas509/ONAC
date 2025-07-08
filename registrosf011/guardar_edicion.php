<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $no_cotizacion = $_POST['no_cotizacion'];
    $fecha_cotizacion = $_POST['fecha_cotizacion'];
    $nombre_empresa = $_POST['nombre_empresa'];
    $nombre_cliente = $_POST['nombre_cliente'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $nit = $_POST['nit'];
    $ciudad = $_POST['ciudad'];
    $email = $_POST['email'];
    $observaciones_cliente = $_POST['observaciones_cliente'];
    $observaciones_laboratorio = $_POST['observaciones_laboratorio'];
    $respuesta = $_POST['respuesta'];
    $id_lab = $_POST['id_lab'];
    $id_cliente = $_POST['id_cliente'];
    $descripcion_item_ensayo = $_POST['descripcion_item_ensayo'];
    $ensayo_a_realizar = $_POST['ensayo_a_realizar'];
    $acreditado = $_POST['acreditado'];
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'];
    $cantidad_ensayos = $_POST['cantidad_ensayos'];
    $valor_unitario = $_POST['valor_unitario'];
    $valor_total = $_POST['valor_total'];

    $sql = "UPDATE f011 SET no_cotizacion=?, fecha_cotizacion=?, nombre_empresa=?, nombre_cliente=?, direccion=?, telefono=?, nit=?, ciudad=?, email=?, observaciones_cliente=?, observaciones_laboratorio=?, respuesta=?, id_lab=?, id_cliente=?, descripcion_item_ensayo=?, ensayo_a_realizar=?, acreditado=?, metodo_de_ensayo=?, cantidad_ensayos=?, valor_unitario=?, valor_total=? WHERE id=?";
    $stmt = $conn->prepare($sql);

   $stmt->bind_param("ssssssssssssssssssiiii", $no_cotizacion, $fecha_cotizacion, $nombre_empresa, $nombre_cliente, $direccion, $telefono, $nit, $ciudad, $email, $observaciones_cliente, $observaciones_laboratorio, $respuesta, $id_lab, $id_cliente, $descripcion_item_ensayo, $ensayo_a_realizar, $acreditado, $metodo_de_ensayo, $cantidad_ensayos, $valor_unitario, $valor_total, $id);

     if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Registro actualizado exitosamente."]);
    } else {
        error_log("Error actualizando registro: " . $stmt->error); // Para los logs del servidor
        echo json_encode(["status" => "error", "message" => "Error al actualizar el registro: " . $stmt->error]);
    }

    $stmt->close();
}

$conn->close();
exit;
?>
