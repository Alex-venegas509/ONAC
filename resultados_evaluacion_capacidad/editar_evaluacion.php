<?php
// Conectar a la base de datos (suponiendo MySQL)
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

// Obtener el ID del registro a editar
$id = $_GET['id'];

// Obtener los datos actuales del registro
$sql = "SELECT * FROM evaluacion_capacidad WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
} else {
  echo "Registro no encontrado.";
  exit();
}

// Procesar el formulario si se envió
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
  // Recibir y limpiar los datos del formulario
  $fechaIngreso = $_POST['fecha-ingreso'];
  $equipos = $_POST['Equipos'];
  $metodoEnsayo = $_POST['metodo-de-ensayo'];
  $personal = $_POST['Personal'];
  $condicionesAmbientales = $_POST['Condiciones-ambientales'];
  $materialesRequeridos = $_POST['Materiales-requeridos'];
  $idLab = $_POST['ID-Lab'];
  $ensayo = $_POST['Ensayo'];
  $numero_ensayos = $_POST['Numero-de-ensayos'];
  $tiempo_ejecucion = $_POST['la-ejecucion-del-item(horas)'];
  $ensayos_pendientes = $_POST['pendientes-por-ejecucion'];
  $fecha_entrega_analista = $_POST['entrega-de-resultados-analista'];
  $fecha_entrega_cliente = $_POST['entrega-de-resultados-cliente'];
  $estado = $_POST['Estado'];
  
  // Preparar la consulta SQL para la actualización
  $sql = "UPDATE evaluacion_capacidad SET
            fecha_ingreso = '$fechaIngreso', equipos = '$equipos', metodo_ensayo = '$metodoEnsayo', personal = '$personal', condiciones_ambientales = '$condicionesAmbientales',
            materiales_requeridos = '$materialesRequeridos', id_lab = '$idLab', ensayo = '$ensayo', numero_ensayos = '$numero_ensayos', tiempo_ejecucion = '$tiempo_ejecucion',
            ensayos_pendientes = '$ensayos_pendientes', fecha_entrega_analista = '$fecha_entrega_analista', fecha_entrega_cliente = '$fecha_entrega_cliente', estado = '$estado'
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
    <link rel="stylesheet" href="..\View\styles\css\resultados_evaluacion_editar_evaluacion.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro</title>
</head>
<body>

<div class="container">
    <h3>Editar Registro</h3>
    <form method="POST">
        <label for="fecha-ingreso">Fecha de ingreso:</label>
        <input type="date" id="fecha-ingreso" name="fecha-ingreso" value="<?php echo $row['fecha_ingreso']; ?>" required>

        <label for="Equipos">Equipos:</label>
        <input type="text" id="Equipos" name="Equipos" value="<?php echo $row['equipos']; ?>" required>

        <label for="metodo-de-ensayo">Método de ensayo:</label>
        <input type="text" id="metodo-de-ensayo" name="metodo-de-ensayo" value="<?php echo $row['metodo_ensayo']; ?>" required>

        <label for="Personal">Personal:</label>
        <input type="text" id="Personal" name="Personal" value="<?php echo $row['personal']; ?>" required>

        <label for="Condiciones-ambientales">Condiciones ambientales:</label>
        <input type="text" id="Condiciones-ambientales" name="Condiciones-ambientales" value="<?php echo $row['condiciones_ambientales']; ?>" required>

        <label for="Materiales-requeridos">Materiales requeridos:</label>
        <input type="text" id="Materiales-requeridos" name="Materiales-requeridos" value="<?php echo $row['materiales_requeridos']; ?>" required>

        <label for="ID-Lab">ID Lab:</label>
        <input type="text" id="ID-Lab" name="ID-Lab" value="<?php echo $row['id_lab']; ?>" required>

        <label for="Ensayo">Ensayo:</label>
        <input type="text" id="Ensayo" name="Ensayo" value="<?php echo $row['ensayo']; ?>" required>

        <label for="Numero-de-ensayos">Número de ensayos:</label>
        <input type="text" id="Numero-de-ensayos" name="Numero-de-ensayos" value="<?php echo $row['numero_ensayos']; ?>" required>

        <label for="la-ejecucion-del-item(horas)">Tiempo requerido (horas):</label>
        <input type="text" id="la-ejecucion-del-item(horas)" name="la-ejecucion-del-item(horas)" value="<?php echo $row['tiempo_ejecucion']; ?>" required>

        <label for="pendientes-por-ejecucion">Ensayos pendientes:</label>
        <input type="text" id="pendientes-por-ejecucion" name="pendientes-por-ejecucion" value="<?php echo $row['ensayos_pendientes']; ?>" required>

        <label for="entrega-de-resultados-analista">Fecha entrega - analista:</label>
        <input type="date" id="entrega-de-resultados-analista" name="entrega-de-resultados-analista" value="<?php echo $row['fecha_entrega_analista']; ?>" required>

        <label for="entrega-de-resultados-cliente">Fecha entrega - cliente:</label>
        <input type="date" id="entrega-de-resultados-cliente" name="entrega-de-resultados-cliente" value="<?php echo $row['fecha_entrega_cliente']; ?>" required>

        <label for="Estado">Estado:</label>
        <input type="text" id="Estado" name="Estado" value="<?php echo $row['estado']; ?>" required>

        <div class="button-container">
            <button type="submit">Guardar Cambios</button>
            <a href="../admin/index.php" class="button back-btn">Volver</a>
        </div>
    </form>
</div>

</body>
</html>
