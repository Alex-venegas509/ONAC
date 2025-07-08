<?php
// Conectar a la base de datos (suponiendo MySQL)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
  die("Conexión fallida: " . $conn->connect_error);
}

// Obtener el ID del registro a editar
$id = $_GET['id'];

// Obtener los datos actuales del registro
$sql = "SELECT * FROM hoja_de_ruta WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
} else {
  echo "Registro no encontrado.";
  exit();
}

// Procesar el formulario si se envió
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
  
  // Preparar la consulta SQL para la actualización
  $sql = "UPDATE hoja_de_ruta SET
            cotizacion = '$cotizacion', no_item = '$no_item', id_cliente = '$id_cliente', verificacion_f011_cotizacion = '$verificacion_f011_cotizacion', descripcion_item_ensayo = '$descripcion_item_ensayo',
            ensayo_a_realizar = '$ensayo_a_realizar', metodo_de_ensayo = '$metodo_de_ensayo', cantidad_ensayos = '$cantidad_ensayos', id_lab = '$id_lab', fecha_recepcion_item = '$fecha_recepcion_item',
            fecha_entrega_resultados = '$fecha_entrega_resultados', no_item_2 = '$no_item_2', laboratorio_ingresa_items = '$laboratorio_ingresa_items', fecha_entrega_items_analista = '$fecha_entrega_items_analista',
            fecha_entrega_items_analista = '$fecha_entrega_items_analista', hora_entrega_items = '$hora_entrega_items', nombre_analista_recibe_items = '$nombre_analista_recibe_items',
            fecha_ejecucion_ensayo = '$fecha_ejecucion_ensayo', fecha_entrega_items_ensayo = '$fecha_entrega_items_ensayo', observaciones_laboratorio = '$observaciones_laboratorio', observaciones_cliente = '$observaciones_cliente'
          WHERE id = $id";

  if ($conn->query($sql) === TRUE) {
    echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #a0f54b;'>!Datos Actualizados Correctamente!</p>";
  } else {
    echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #dc2323;'>!Error Al Actualizar Los Datos!" . $sql . "<br>" . $conn->error . "</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="..\View\styles\css\resultados_hoja_ruta_editar.css?v=<?= $version ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro</title>
</head>
<body>

<div class="container">
    <h3>Editar Registro</h3>
    <form method="POST">
        <label for="cotizacion">Cotizacion:</label>
        <input type="text" id="cotizacion" name="cotizacion" value="<?php echo $row['cotizacion']; ?>" required>

        <label for="no_item">No. ítem:</label>
        <input type="text" id="no_item" name="no_item" value="<?php echo $row['no_item']; ?>" required>

        <label for="id_cliente">Id cliente:</label>
        <input type="text" id="id_cliente" name="id_cliente" value="<?php echo $row['id_cliente']; ?>" required>

        <label for="verificacion_f011_cotizacion">Verificacion f011 cotizacion:</label>
        <input type="text" id="verificacion_f011_cotizacion" name="verificacion_f011_cotizacion" value="<?php echo $row['verificacion_f011_cotizacion']; ?>" required>

        <label for="fecha_verificacion">Fecha verificacion:</label>
        <input type="date" id="fecha_verificacion" name="fecha_verificacion" value="<?php echo $row['fecha_verificacion']; ?>" required>

        <label for="descripcion_item_ensayo">Descripcion item ensayo:</label>
        <input type="text" id="descripcion_item_ensayo" name="descripcion_item_ensayo" value="<?php echo $row['descripcion_item_ensayo']; ?>" required>

        <label for="ensayo_a_realizar">Ensayo a realizar:</label>
        <input type="text" id="ensayo_a_realizar" name="ensayo_a_realizar" value="<?php echo $row['ensayo_a_realizar']; ?>" required>

        <label for="metodo_de_ensayo">Metodo de ensayo:</label>
        <input type="text" id="metodo_de_ensayo" name="metodo_de_ensayo" value="<?php echo $row['metodo_de_ensayo']; ?>" required>

        <label for="cantidad_ensayos">Cantidad ensayos:</label>
        <input type="text" id="cantidad_ensayos" name="cantidad_ensayos" value="<?php echo $row['cantidad_ensayos']; ?>" required>

        <label for="id_lab">Id lab:</label>
        <input type="text" id="id_lab" name="id_lab" value="<?php echo $row['id_lab']; ?>" required>

        <label for="fecha_recepcion_item">Fecha recepcion item:</label>
        <input type="date" id="fecha_recepcion_item" name="fecha_recepcion_item" value="<?php echo $row['fecha_recepcion_item']; ?>" required>

        <label for="fecha_entrega_resultados">Fecha entrega resultados:</label>
        <input type="date" id="fecha_entrega_resultados" name="fecha_entrega_resultados" value="<?php echo $row['fecha_entrega_resultados']; ?>" required>

        <label for="no_item_2">No. item 2:</label>
        <input type="text" id="no_item_2" name="no_item_2" value="<?php echo $row['no_item_2']; ?>" required>

        <label for="laboratorio_ingresa_items">Laboratorio ingresa items:</label>
        <input type="text" id="laboratorio_ingresa_items" name="laboratorio_ingresa_items" value="<?php echo $row['laboratorio_ingresa_items']; ?>" required>

        <label for="fecha_entrega_items_analista">Fecha entrega items analista:</label>
        <input type="date" id="fecha_entrega_items_analista" name="fecha_entrega_items_analista" value="<?php echo $row['fecha_entrega_items_analista']; ?>" required>

        <label for="hora_entrega_items">Hora entrega items:</label>
        <input type="time" id="hora_entrega_items" name="hora_entrega_items" value="<?php echo $row['hora_entrega_items']; ?>" required>

        <label for="nombre_analista_recibe_items">Nombre analista recibe items:</label>
        <input type="text" id="nombre_analista_recibe_items" name="nombre_analista_recibe_items" value="<?php echo $row['nombre_analista_recibe_items']; ?>" required>

        <label for="fecha_ejecucion_ensayo">Fecha ejecucion ensayo:</label>
        <input type="date" id="fecha_ejecucion_ensayo" name="fecha_ejecucion_ensayo" value="<?php echo $row['fecha_ejecucion_ensayo']; ?>" required>

        <label for="fecha_entrega_items_ensayo">Fecha entrega items ensayo:</label>
        <input type="date" id="fecha_entrega_items_ensayo" name="fecha_entrega_items_ensayo" value="<?php echo $row['fecha_entrega_items_ensayo']; ?>" required>

        <label for="observaciones_laboratorio">Observaciones laboratorio:</label>
        <input type="text" id="observaciones_laboratorio" name="observaciones_laboratorio" value="<?php echo $row['observaciones_laboratorio']; ?>" required>

        <label for="observaciones_cliente">observaciones cliente:</label>
        <input type="text" id="observaciones_cliente" name="observaciones_cliente" value="<?php echo $row['observaciones_cliente']; ?>" required>

        <div class="button-container">
            <button type="submit">Guardar Cambios</button>
            <a href="../admin/index.php" class="button back-btn">Volver</a>
        </div>
    </form>
</div>

</body>
</html>
