<?php
session_start();
?>
<?php

require_once("../encabezado/encabezado.php");

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Eliminar registro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $id = $_POST['id'];

    // Consulta SQL para eliminar el registro
    $delete_sql = "DELETE FROM actividades WHERE id = $id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Registro eliminado correctamente');</script>";
    } else {
        echo "<script>alert('Error al eliminar el registro: " . $conn->error . "');</script>";
    }
}

// Actualizar registro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    // Recuperar datos del formulario
    $id = $_POST['id'];
    $codigo = $_POST['codigo'];
    $actividad = $_POST['actividad'];
    $fecha = $_POST['fecha'];
    $realizada_por = $_POST['realizada_por'];
    $informe = $_POST['informe'];
    $punto_calibracion = $_POST['punto_calibracion'];
    $error_obtenido = $_POST['error_obtenido'];
    $incertidumbre = $_POST['incertidumbre'];
    $evaluacion_criterios = $_POST['evaluacion_criterios'];
    $observaciones = $_POST['observaciones'];
    $nombre_autoriza = $_POST['nombre_autoriza'];

    // Consulta SQL para actualizar el registro
    $update_sql = "UPDATE actividades SET 
                    codigo = '$codigo', 
                    actividad = '$actividad', 
                    fecha = '$fecha', 
                    realizada_por = '$realizada_por', 
                    informe = '$informe', 
                    punto_calibracion = '$punto_calibracion', 
                    error_obtenido = '$error_obtenido', 
                    incertidumbre = '$incertidumbre', 
                    evaluacion_criterios = '$evaluacion_criterios', 
                    observaciones = '$observaciones', 
                    nombre_autoriza = '$nombre_autoriza'
                    WHERE id = $id";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Registro actualizado correctamente');</script>";
    } else {
        echo "<script>alert('Error al actualizar el registro: " . $conn->error . "');</script>";
    }
}

// Consulta SQL para obtener los registros
$sql = "SELECT id, codigo, actividad, fecha, realizada_por, informe, punto_calibracion, error_obtenido, incertidumbre, evaluacion_criterios, observaciones, nombre_autoriza FROM actividades";
$result = $conn->query($sql);

// Cerrar la conexión
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista de Actividades</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px 15px;
            text-align: left;
            border: 1px solid #ddd;
            background-color: #fff;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-records {
            text-align: center;
            padding: 15px;
            color: #f44336;
            font-weight: bold;
        }

        .button-container {
            text-align: center;
            margin-top: 20px;
        }

        .back-button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }

        .back-button:hover {
            background-color: #0056b3;
        }

        .action-buttons {
            text-align: center;
        }

        .edit-button, .delete-button {
            background-color: #ffc107;
            color: white;
            padding: 5px 10px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-button:hover {
            background-color: #e0a800;
        }

        .delete-button {
            background-color: #dc3545;
        }

        .delete-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <h2>Actividades del equipo:</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Actividad</th>
                <th>Fecha</th>
                <th>Realizada Por</th>
                <th>Informe</th>
                <th>Punto Calibración</th>
                <th>Error Obtenido</th>
                <th>Incertidumbre</th>
                <th>Evaluación Criterios</th>
                <th>Observaciones</th>
                <th>Nombre Autoriza</th>
                <th>Acciones</th> <!-- Columna de acciones -->
            </tr>
        </thead>
        <tbody>
            <?php
            // Verificar si la consulta devuelve resultados
            if ($result->num_rows > 0) {
                while ($actividad = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<form method='POST' action=''>";
                    echo "<td>" . htmlspecialchars($actividad['id']) . "</td>";
                    echo "<td><input type='text' name='codigo' value='" . htmlspecialchars($actividad['codigo']) . "'></td>";
                    echo "<td><input type='text' name='actividad' value='" . htmlspecialchars($actividad['actividad']) . "'></td>";
                    echo "<td><input type='text' name='fecha' value='" . htmlspecialchars($actividad['fecha']) . "'></td>";
                    echo "<td><input type='text' name='realizada_por' value='" . htmlspecialchars($actividad['realizada_por']) . "'></td>";
                    echo "<td><input type='text' name='informe' value='" . htmlspecialchars($actividad['informe']) . "'></td>";
                    echo "<td><input type='text' name='punto_calibracion' value='" . htmlspecialchars($actividad['punto_calibracion']) . "'></td>";
                    echo "<td><input type='text' name='error_obtenido' value='" . htmlspecialchars($actividad['error_obtenido']) . "'></td>";
                    echo "<td><input type='text' name='incertidumbre' value='" . htmlspecialchars($actividad['incertidumbre']) . "'></td>";
                    echo "<td><input type='text' name='evaluacion_criterios' value='" . htmlspecialchars($actividad['evaluacion_criterios']) . "'></td>";
                    echo "<td><input type='text' name='observaciones' value='" . htmlspecialchars($actividad['observaciones']) . "'></td>";
                    echo "<td><input type='text' name='nombre_autoriza' value='" . htmlspecialchars($actividad['nombre_autoriza']) . "'></td>";
                    echo "<td>";
                    echo "<input type='hidden' name='id' value='" . $actividad['id'] . "'>";
                    echo "<button type='submit' name='update' class='edit-button'>Guardar Cambios</button>";
                    echo "<button type='submit' name='delete' class='delete-button' onclick='return confirm(\"¿Estás seguro de que deseas eliminar este registro?\")'>Eliminar</button>";
                    echo "</td>";
                    echo "</form>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='13' class='no-records'>No se encontraron registros.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="button-container">
        <a href="../admin2/registrarComputador.php" class="back-button">Regresar</a>
    </div>

</body>
</html>
