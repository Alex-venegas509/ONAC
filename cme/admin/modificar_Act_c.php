<?php
session_start();
?>
<?php
include ("../encabezado/encabezado.php");
$host = 'localhost';
$usuario = 'root';  
$password = '';     
$database = 'sena'; 

// Crear una conexión a la base de datos
$db = new mysqli($host, $usuario, $password, $database);

// Comprobar la conexión
if ($db->connect_error) {
    die("Conexión fallida: " . $db->connect_error);
}

if (isset($_GET['id'])) {
    // Obtener el código de la actividad a editar
    $id_Act_seleccionada = $_GET['id'];

    // Obtener los detalles de la actividad seleccionada 
    $sql_detalle_Act = "SELECT * FROM actividades_c WHERE id = ?";
    $stmt_detalle_Act = mysqli_prepare($db, $sql_detalle_Act);
    mysqli_stmt_bind_param($stmt_detalle_Act, 'i', $id_Act_seleccionada);
    mysqli_stmt_execute($stmt_detalle_Act);
    $resultado_detalle_Act = mysqli_stmt_get_result($stmt_detalle_Act);
    $detalle_Act = mysqli_fetch_assoc($resultado_detalle_Act);
}

if (isset($_POST['actualizar'])){
$id = $_POST['id']; // Este campo se obtiene automáticamente
$nombre = $_POST['nombre'];
$actividad = $_POST['actividad'];
$fecha = $_POST['fecha'];
$realizada_por = $_POST['realizada_por'];
$informe = $_POST['informe'];
$punto_cal = $_POST['punto_cal'];
$error_o = $_POST['error_o'];
$incertidumbre = $_POST['incertidumbre'];
$evaluacion = $_POST['evaluacion'];
$observacion = $_POST['observacion'];
$autorizacion = $_POST['autorizacion'];


$sql_actualizar_act = "UPDATE actividades_c SET nombre = ?, actividad = ?, fecha = ?, realizada_por = ?, informe = ?, punto_cal = ?, error_o = ?, incertidumbre = ?, evaluacion = ?, observacion = ?, autorizacion = ? WHERE id = ?";
$stmt_actualizar_act = mysqli_prepare($db, $sql_actualizar_act);
mysqli_stmt_bind_param($stmt_actualizar_act, 'sssssssssssi', $nombre, $actividad, $fecha, $realizada_por, $informe, $punto_cal, $error_o, $incertidumbre, $evaluacion, $observacion, $autorizacion, $id);
$resultado_actualizar_act = mysqli_stmt_execute($stmt_actualizar_act);

if($resultado_actualizar_act){
    echo "
    <script>
      alert('La actividad del Equipo de computo ha sido actualizada correctamente')
      window.location.href = 'vistaComputadores.php '
    </script>";
}else{
    echo "
    <script>
      alert('Error al intentar actualizar la actividad del equipo de computo". $stmt_actualizar_equipo->error ."';)
      window.location.href = 'vistaComputadores.php '
    </script>";

$stmt_actualizar_act->close();
$db->close();

}
}
?>

<style>
    .vertical-table {
            width: 100%;
            border-collapse: collapse;
        }
        .vertical-table th, .vertical-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .vertical-table th {
            background-color: #f2f2f2;
        }

        form {
    margin: 20px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #f9f9f9;
    display: flex;
    align-items: center;

    gap: 10px;
}

form label {
    font-size: 16px;
    font-weight: bold;
    margin-right: 10px;
}

form input[type="text"] {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    width: 200px;
    box-sizing: border-box; /* Incluye el padding en el ancho total */    
}

input.m-button {
    display: inline-block;
    padding: 9px 30px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: black;
    background-color: #86fa6f;
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
    margin-left: 10px;
}

.floating-buttons {
            position: fixed; /* Fija el botón en la pantalla */
            bottom: 20px; /* Ajusta la distancia desde la parte inferior */
            right: 20px; /* Ajusta la distancia desde la parte derecha */
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 9px; /* Esquinas redondeadas */
            background-color: #39A900; 
            color: black;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.6); /* Sombra para darle un efecto flotante */
            transition: background-color 0.3s; /* Transición suave para el color de fondo */
        }

        .floating-buttons:hover {
            background-color: #007832; /* Color de fondo en hover */
        }

        .floating-buttons:focus {
            outline: none; /* Eliminar el borde por defecto en el foco */
        }



</style>
<div class="main-content">
 <div class="if-p">
    <h2>Modificar Actividades</h2>
 </div><br><br>
<div class="formulario">
<?php if (isset($detalle_Act)) : ?>
 <table class="vertical-table">
<form action ="modificar_Act_c.php" method="POST" enctype="multipart/form-data">
<P> *(C: Cumple NC: No Cumple)</P>   
    <tbody>
        <tr>
            <th>ID (no modifique el "ID" de la actividad):</th>
            <td><input type="text" name="id" required value="<?php echo htmlspecialchars($detalle_Act['id']); ?>" readonly></td>
        </tr>
        <tr>
            <th>Nombre del Equipo (No modifique el nombre del equipo):</th>
            <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_Act['nombre']); ?> " readonly></td>
        </tr>
        <tr>
            <th>Actividad realizada:</th>
            <td><input type="text" name="actividad" required value="<?php echo htmlspecialchars($detalle_Act['actividad']); ?>"></td>
        </tr>
        <tr>
            <th>Fecha:</th>
            <td><input type="text" name="fecha" required value="<?php echo htmlspecialchars($detalle_Act['fecha']); ?>"></td>
        </tr>
        <tr>
            <th>Actividad realizada por:</th>
            <td><input type="text" name="realizada_por" required value="<?php echo htmlspecialchars($detalle_Act['realizada_por']); ?>"></td>
        </tr>
        <tr>
            <th>Informe No.:</th>
            <td><input type="text" name="informe" required value="<?php echo htmlspecialchars($detalle_Act['informe']); ?>"></td>
        </tr>
        <tr>
            <th>punto de calibre:</th>
            <td><input type="text" name="punto_cal" required value="<?php echo htmlspecialchars($detalle_Act['punto_cal']); ?>"></td>
        </tr>
        <tr>
            <th>Error obtenido (en caso de calibracion o verificacion intermdeia):</th>
            <td><input type="text" name="error_o" required value="<?php echo htmlspecialchars($detalle_Act['error_o']); ?>"></td>
        </tr>
        <tr>
            <th>Incertidumbre presentada (en caso de calibracion)</th>
            <td><input type="text" name="incertidumbre" required value="<?php echo htmlspecialchars($detalle_Act['incertidumbre']); ?>"></td>
        </tr>
        <tr>
            <th>Evaluación (Criterios de aceptacion (C/NC)):</th>
            <td><input type="text" name="evaluacion" required value="<?php echo htmlspecialchars($detalle_Act['evaluacion']); ?>"></td>
        </tr>
        <tr>
            <th>Observaciones: (cambios, actualizaciones de partes o software):</th>
            <td><input type="text" name="observacion" required value="<?php echo htmlspecialchars($detalle_Act['observacion']); ?>"></td>
        </tr>
        <tr>
            <th>Nombre y fecha de quien autoriza:</th>
            <td><input type="text" name="autorizacion" required value="<?php echo htmlspecialchars($detalle_Act['autorizacion']); ?>"></td>
        </tr>
    </tbody>
 </table><br>
  <input type="submit" name="actualizar" class="m-button" value="Actualizar Actividad">           
</form>
</div>
</div>
<a href="./vistaComputadores.php">
        <button class="floating-buttons">Regresar</button>
</a>




 <?php else : ?>
    <p>Selecciona un equipo para editar</p>
<?php endif; ?>