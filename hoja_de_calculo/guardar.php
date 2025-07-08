<?php
session_start();

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cotizacion = $_POST['cotizacion'];
    $no_item = $_POST['no_item'];
    $id_cliente = $_POST['id_cliente'];
    $verificacion_f011_cotizacion = $_POST['verificacion_f011_cotizacion'];
    $fecha_verificacion = $_POST['fecha_verificacion'];
    $descripcion_item_ensayo = $_POST['descripcion_item_ensayo'];
    $ensayo_a_realizar = $_POST['ensayo_a_realizar'];
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'];
    $cantidad_ensayos = $_POST['cantidad_ensayos'];
    $id_lab = $_POST['id_lab'];
    $fecha_recepcion_item = $_POST['fecha_recepcion_item'];
    $fecha_entrega_resultados = $_POST['fecha_entrega_resultados'];
    $no_item_2 = $_POST['no_item_2'];
    $laboratorio_ingresa_items = $_POST['laboratorio_ingresa_items'];
    $fecha_entrega_items_analista = $_POST['fecha_entrega_items_analista'];
    $hora_entrega_items = $_POST['hora_entrega_items'];
    $nombre_analista_recibe_items = $_POST['nombre_analista_recibe_items'];
    $fecha_ejecucion_ensayo = $_POST['fecha_ejecucion_ensayo'];
    $fecha_entrega_items_ensayo = $_POST['fecha_entrega_items_ensayo'];
    $observaciones_laboratorio = $_POST['observaciones_laboratorio'];
    $observaciones_cliente = $_POST['observaciones_cliente'];

    $success = true;
    $error_message = "";

    for ($i = 0; $i < count($no_item); $i++) {
        $sql = "INSERT INTO hoja_de_ruta (cotizacion, no_item, no_item_2, id_cliente, verificacion_f011_cotizacion, fecha_verificacion, descripcion_item_ensayo, ensayo_a_realizar, metodo_de_ensayo, cantidad_ensayos, id_lab, fecha_recepcion_item, fecha_entrega_resultados, laboratorio_ingresa_items, fecha_entrega_items_analista, hora_entrega_items, nombre_analista_recibe_items, fecha_ejecucion_ensayo, fecha_entrega_items_ensayo, observaciones_laboratorio, observaciones_cliente ) 
            VALUES ( '$cotizacion', '{$no_item[$i]}', '{$no_item_2[$i]}', '{$id_cliente[$i]}', '{$verificacion_f011_cotizacion[$i]}', '{$fecha_verificacion[$i]}', '{$descripcion_item_ensayo[$i]}', '{$ensayo_a_realizar[$i]}', '{$metodo_de_ensayo[$i]}', '{$cantidad_ensayos[$i]}', '{$id_lab[$i]}', '{$fecha_recepcion_item[$i]}', '{$fecha_entrega_resultados[$i]}', '{$laboratorio_ingresa_items[$i]}', '{$fecha_entrega_items_analista[$i]}', '{$hora_entrega_items[$i]}', '{$nombre_analista_recibe_items[$i]}', '{$fecha_ejecucion_ensayo[$i]}', '{$fecha_entrega_items_ensayo[$i]}', '$observaciones_laboratorio', '$observaciones_cliente')";
        
        if ($conn->query($sql) !== TRUE) {
            $success = false;
            $error_message = "Error: " . $conn->error;
            break;
        }
    }

    // Respuesta para AJAX
    if ($success) {
        echo "success";
    } else {
        echo "error: " . $error_message;
    }
}

$conn->close();
?>