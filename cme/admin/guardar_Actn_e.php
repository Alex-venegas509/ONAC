<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}


$codigos = $_POST['codigo'];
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


$sql = "INSERT INTO actividades_e (codigo, actividad, fecha, realizada_por, informe, punto_cal, error_o, incertidumbre, evaluacion, observacion, autorizacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}


$insert_success = true;

// Insercion de cada registro
foreach ($codigos as $key => $codigo) {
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

    $stmt->bind_param("sssssssssss", $codigo, $actividad, $fecha, $realizada_por, $informe, $punto_cal, $error_o, $incertidumbre, $evaluacion, $observacion, $autorizacion);

    if (!$stmt->execute()) {
        // en caso de alguna falla, se marca la variable como false
        $insert_success = false;
        // mensaje de error para esa fila en particular
        echo "Error al insertar datos: " . $stmt->error . "<br>";
    }
}


// Cierre de la declaración y la conexión
$stmt->close();
$conn->close();

// Mensaje
if ($insert_success) {
    echo '<script>
            var codigo = ' . json_encode($codigo) . ';
            alert("¡Actividades agregadas exitosamente!");
            window.location.href = "vistaEquipos.php?codigo=" + encodeURIComponent(codigo);
          </script>';
    }
 else {
    echo '<script>
            alert("Ocurrió un error al guardar los datos. Por favor, intenta nuevamente.");
            window.location.href = "vistaEquipos.php"; 
          </script>';
}
?>