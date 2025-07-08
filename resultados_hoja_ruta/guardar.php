<?php
session_start();

// Verificar si el usuario está logueado
if (empty($_SESSION["id"])) {
    echo "error_session";
    exit;
}

// Verificar que se recibieron datos POST
if (!$_POST || !isset($_POST['action']) || $_POST['action'] !== 'update') {
    echo "error_data";
    exit;
}

// Conectar a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo "error_connection";
    exit;
}

try {
    // Obtener y validar datos
    $id = $_POST['id'] ?? '';
    $cotizacion = $_POST['cotizacion'] ?? '';
    $no_item = $_POST['no_item'] ?? '';
    $id_cliente = $_POST['id_cliente'] ?? '';
    $verificacion_f011_cotizacion = $_POST['verificacion_f011_cotizacion'] ?? '';
    $fecha_verificacion = $_POST['fecha_verificacion'] ?? null;
    $descripcion_item_ensayo = $_POST['descripcion_item_ensayo'] ?? '';
    $ensayo_a_realizar = $_POST['ensayo_a_realizar'] ?? '';
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'] ?? '';
    $cantidad_ensayos = $_POST['cantidad_ensayos'] ?? 0;
    $id_lab = $_POST['id_lab'] ?? '';
    $fecha_recepcion_item = $_POST['fecha_recepcion_item'] ?? null;
    $fecha_entrega_resultados = $_POST['fecha_entrega_resultados'] ?? null;
    $no_item_2 = $_POST['no_item_2'] ?? '';
    $laboratorio_ingresa_items = $_POST['laboratorio_ingresa_items'] ?? '';
    $fecha_entrega_items_analista = $_POST['fecha_entrega_items_analista'] ?? null;
    $hora_entrega_items = $_POST['hora_entrega_items'] ?? null;
    $nombre_analista_recibe_items = $_POST['nombre_analista_recibe_items'] ?? '';
    $fecha_ejecucion_ensayo = $_POST['fecha_ejecucion_ensayo'] ?? null;
    $fecha_entrega_items_ensayo = $_POST['fecha_entrega_items_ensayo'] ?? null;
    $observaciones_laboratorio = $_POST['observaciones_laboratorio'] ?? '';
    $observaciones_cliente = $_POST['observaciones_cliente'] ?? '';
    
    // Validar que el ID no esté vacío
    if (empty($id)) {
        echo "error_id";
        exit;
    }
    
    // Convertir fechas vacías a NULL
    $fecha_verificacion = empty($fecha_verificacion) ? null : $fecha_verificacion;
    $fecha_recepcion_item = empty($fecha_recepcion_item) ? null : $fecha_recepcion_item;
    $fecha_entrega_resultados = empty($fecha_entrega_resultados) ? null : $fecha_entrega_resultados;
    $fecha_entrega_items_analista = empty($fecha_entrega_items_analista) ? null : $fecha_entrega_items_analista;
    $hora_entrega_items = empty($hora_entrega_items) ? null : $hora_entrega_items;
    $fecha_ejecucion_ensayo = empty($fecha_ejecucion_ensayo) ? null : $fecha_ejecucion_ensayo;
    $fecha_entrega_items_ensayo = empty($fecha_entrega_items_ensayo) ? null : $fecha_entrega_items_ensayo;
    
    // Preparar la consulta SQL
    $sql_update = "UPDATE hoja_de_ruta SET 
        cotizacion = ?, 
        no_item = ?, 
        id_cliente = ?, 
        verificacion_f011_cotizacion = ?, 
        fecha_verificacion = ?, 
        descripcion_item_ensayo = ?, 
        ensayo_a_realizar = ?, 
        metodo_de_ensayo = ?, 
        cantidad_ensayos = ?, 
        id_lab = ?, 
        fecha_recepcion_item = ?, 
        fecha_entrega_resultados = ?, 
        no_item_2 = ?, 
        laboratorio_ingresa_items = ?, 
        fecha_entrega_items_analista = ?, 
        hora_entrega_items = ?, 
        nombre_analista_recibe_items = ?, 
        fecha_ejecucion_ensayo = ?, 
        fecha_entrega_items_ensayo = ?, 
        observaciones_laboratorio = ?, 
        observaciones_cliente = ? 
        WHERE id = ?";
    
    $stmt = $conn->prepare($sql_update);
    
    if (!$stmt) {
        echo "error_prepare";
        exit;
    }
    
    // Vincular parámetros
    $stmt->bind_param("sssssssssssssssssssssi", 
        $cotizacion, $no_item, $id_cliente, $verificacion_f011_cotizacion, 
        $fecha_verificacion, $descripcion_item_ensayo, $ensayo_a_realizar, 
        $metodo_de_ensayo, $cantidad_ensayos, $id_lab, $fecha_recepcion_item, 
        $fecha_entrega_resultados, $no_item_2, $laboratorio_ingresa_items, 
        $fecha_entrega_items_analista, $hora_entrega_items, $nombre_analista_recibe_items, 
        $fecha_ejecucion_ensayo, $fecha_entrega_items_ensayo, $observaciones_laboratorio, 
        $observaciones_cliente, $id);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "success";
        } else {
            echo "no_changes";
        }
    } else {
        echo "error_execute";
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo "error_exception";
} finally {
    $conn->close();
}
?>