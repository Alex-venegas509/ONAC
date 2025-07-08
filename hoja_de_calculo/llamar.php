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

if (isset($_POST["action"]) && $_POST["action"] == "id_lab") {
    $id_lab = $_POST["id_lab"];

    $sql = "SELECT id_cliente, descripcion_item_ensayo, ensayo_a_realizar, metodo_de_ensayo, cotizacion, id_lab 
            FROM ensayo_cotizacion
            WHERE id_lab = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_lab);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST["action"])) {
    $no_cotizacion = $_POST["no-cotizacion"];
    $no_item_2 = $_POST["NO_ITEM_2"];
    $laboratorio_ingresa_items = $_POST["al-que-ingresa-items"];
    $fecha_entrega_items_analista = $_POST["entrega-Items-al-analista"];
    $hora_entrega_items = $_POST["Hora-entrega-item(s)"];
    $nombre_analista_recibe_items = $_POST["recibe-item(s)-para-ensayo"];
    $firma_analista_recibe_items = $_POST["Firma-del-analista-quien-recibe"];
    $fecha_ejecucion_ensayo = $_POST["Fecha-de-ejecucion-del-ensayo"];
    $fecha_entrega_items_ensayo = $_POST["Fecha-de-entrega-item(s)"];
    $firma_recibe_items_ensayo = $_POST["Firma-quien-recibe-Item(s)-ensayados"];
    $observaciones = $_POST["observaciones"];

 
    if (isset($_POST["NO_ITEM"])) {
        foreach ($_POST["NO_ITEM"] as $index => $no_item) {
            $id_cliente = $_POST["id_cliente"][$index];
            $verificacion_f011_cotizacion = $_POST["F011-cotizacion"][$index];
            $fecha_verificacion = $_POST["fecha_verificacion"][$index];
            $descripcion_items_del_ensayo = $_POST["descripcion_item_ensayo"][$index];
            $ensayo_a_realizar = $_POST["ensayo_a_realizar"][$index];
            $metodo_ensayo = $_POST["metodo_de_ensayo"][$index];
            $cantidad_ensayos = $_POST["cantidad_ensayos2"][$index];
            $id_lab = $_POST["id_lab"][$index];
            $fecha_recepcion_item_ensayo = $_POST["recepcion_Item_de_ensayo"][$index];
            $fecha_entrega_resultados = $_POST["resultados_por_el_analista"][$index];

            $sql = "INSERT INTO hoja_de_ruta (
                        no_item, no_cotizacion, no_item_2, id_cliente, verificacion_f011_cotizacion, fecha_verificacion, descripcion_items_del_ensayo,
                        ensayo_a_realizar, metodo_ensayo, cantidad_ensayos, id_lab, fecha_recepcion_item_ensayo,
                        fecha_entrega_resultados, laboratorio_ingresa_items, fecha_entrega_items_analista, hora_entrega_items,
                        nombre_analista_recibe_items, firma_analista_recibe_items, fecha_ejecucion_ensayo,
                        fecha_entrega_items_ensayo, firma_recibe_items_ensayo, observaciones
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                    )";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssssssssssssssss",
                $no_item, $no_cotizacion, $no_item_2, $id_cliente, $verificacion_f011_cotizacion, $fecha_verificacion, $descripcion_items_del_ensayo,
                $ensayo_a_realizar, $metodo_ensayo, $cantidad_ensayos, $id_lab, $fecha_recepcion_item_ensayo,
                $fecha_entrega_resultados, $laboratorio_ingresa_items, $fecha_entrega_items_analista, $hora_entrega_items,
                $nombre_analista_recibe_items, $firma_analista_recibe_items, $fecha_ejecucion_ensayo,
                $fecha_entrega_items_ensayo, $firma_recibe_items_ensayo, $observaciones
            );

            if (!$stmt->execute()) {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $stmt->close();
        }
    } else {
        $sql = "INSERT INTO hoja_de_ruta (
                    no_item, no_cotizacion, no_item_2, id_cliente, verificacion_f011_cotizacion, fecha_verificacion, descripcion_items_del_ensayo,
                    ensayo_a_realizar, metodo_ensayo, cantidad_ensayos, id_lab, fecha_recepcion_item_ensayo,
                    fecha_entrega_resultados, laboratorio_ingresa_items, fecha_entrega_items_analista, hora_entrega_items,
                    nombre_analista_recibe_items, firma_analista_recibe_items, fecha_ejecucion_ensayo,
                    fecha_entrega_items_ensayo, firma_recibe_items_ensayo, observaciones
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssssssssssssss",
            $no_item, $no_cotizacion, $no_item_2, $id_cliente, $verificacion_f011_cotizacion, $fecha_verificacion, $descripcion_items_del_ensayo,
            $ensayo_a_realizar, $metodo_ensayo, $cantidad_ensayos, $id_lab, $fecha_recepcion_item_ensayo,
            $fecha_entrega_resultados, $laboratorio_ingresa_items, $fecha_entrega_items_analista, $hora_entrega_items,
            $nombre_analista_recibe_items, $firma_analista_recibe_items, $fecha_ejecucion_ensayo,
            $fecha_entrega_items_ensayo, $firma_recibe_items_ensayo, $observaciones
        );

        if ($stmt->execute()) {
            echo "<div class='notification'>Datos guardados exitosamente</div>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>
