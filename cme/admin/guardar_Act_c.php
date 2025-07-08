<?php
session_start();
?>
<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}


$nombres = $_POST['nombre'];
$actividades = $_POST['actividad'];
$fechas = $_POST['fecha'];
$realizadas_por = $_POST['realizada_por'];
$informes = $_POST['informe'];
$puntos_cal = $_POST['punto_cal'];
$errores_o = $_POST['error_o'];
$incertidumbres = $_POST['incertidumbre'];
$evaluaciones = $_POST['evaluacion'];
$observaciones = $_POST['observacion'];
$autorizaciones = $_POST['autorizacion'];


$sql = "INSERT INTO actividades_c (nombre, actividad, fecha, realizada_por, informe, punto_cal, error_o, incertidumbre, evaluacion, observacion, autorizacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}


$insert_success = true;

// Insertar cada registro
foreach ($nombres as $key => $nombre) {
    $actividad = $actividades[$key];
    $fecha = $fechas[$key];
    $realizada_por = $realizadas_por[$key];
    $informe = $informes[$key];
    $punto_cal = $puntos_cal[$key];
    $error_o = $errores_o[$key];
    $incertidumbre = $incertidumbres[$key];
    $evaluacion = $evaluaciones[$key];
    $observacion = $observaciones[$key];
    $autorizacion = $autorizaciones[$key];

    $stmt->bind_param("sssssssssss", $nombre, $actividad, $fecha, $realizada_por, $informe, $punto_cal, $error_o, $incertidumbre, $evaluacion, $observacion, $autorizacion);

    if (!$stmt->execute()) {
        // Si alguna inserción falla, se marca la variable como false
        $insert_success = false;
        // Mostramos el mensaje de error para esa fila en particular
        echo "Error al insertar datos: " . $stmt->error . "<br>";
    }
}

// Cerrar la declaración y la conexión
$stmt->close();
$conn->close();

// Mensaje personalizado y redirección con JavaScript
if ($insert_success) {
    echo '<script>
            alert("¡Datos guardados exitosamente! Redirigiendo...");
            window.location.href = "nuevoComputo.php"; 
          </script>';
} else {
    echo '<script>
            alert("Ocurrió un error al guardar los datos. Por favor, intenta nuevamente.");
            window.location.href = "nuevoComputo.php"; 
          </script>';
}
?>