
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
    // Obtener el id de la actividad
    $id_act_seleccionada = $_GET['id'];

    // Obtener los detalles de la actividaD seleccionad 
    $sql_detalle_act = "SELECT * FROM actividades_c WHERE id = ?";
    $stmt_detalle_act = mysqli_prepare($db, $sql_detalle_act);
    mysqli_stmt_bind_param($stmt_detalle_act, 'i', $id_act_seleccionada);
    mysqli_stmt_execute($stmt_detalle_act);
    $resultado_detalle_act = mysqli_stmt_get_result($stmt_detalle_act);
    $detalle_act = mysqli_fetch_assoc($resultado_detalle_act);
}

if (isset($_GET['eliminar'])) {
    $id_act_eliminar = $_GET['eliminar'];

    // Eliminar la actividad de la base de datos
    $sql_eliminar_act = "DELETE FROM actividades_c WHERE id = ?";
    $stmt_eliminar_act = mysqli_prepare($db, $sql_eliminar_act);
    mysqli_stmt_bind_param($stmt_eliminar_act, 'i', $id_act_eliminar);
    $resultado_eliminar_act = mysqli_stmt_execute($stmt_eliminar_act);

    if ($resultado_eliminar_act) {
        echo "
        <script>
            alert('La actividad del equipo se ha eliminado correctamente');
            window.location.href = 'vistaComputadores.php';
        </script>";
        exit();
    } else {
        echo "
        <script>
            alert('Error al eliminar la actividad del equipo');
            window.location.href = 'vistaComputadores.php';
        </script>";
        exit();
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">
<link rel="stylesheet" href="css/vistaEquipos.css">
<style>
    .info-container {
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }
    .info-content {
        display: flex;
        justify-content: space-between;
    }
    .info-table {
        flex: 1;
    }
    .info-image {
        flex: 1;
        text-align: center;
    }
    .info-image img {
        max-width: 100%;
        height: auto;
    }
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

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="section_content section_content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="overview-wrap">
                        <h2 class="title-1">Eliminar Actividad</h2>
                    </div>
                </div>
            </div>
            <br>
            <?php if (isset($detalle_act)) : ?>
                <div class="formulario">
                    <div class="if-parrafo">
                        <h3>Detalles de la actividad</h3>
                    </div>
                    <form action="" method="GET">
                        <table class="vertical-table">
                            <tbody>
                                <tr>
                                    <th>Nombre:</th>
                                    <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_act['nombre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Actividad:</th>
                                    <td><input type="text" name="actividad" required value="<?php echo htmlspecialchars($detalle_act['actividad']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Fecha:</th>
                                    <td><input type="text" name="fecha" required value="<?php echo htmlspecialchars($detalle_act['fecha']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Realizada por:</th>
                                    <td><input type="text" name="realizada_por" required value="<?php echo htmlspecialchars($detalle_act['realizada_por']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Informe:</th>
                                    <td><input type="text" name="informe" required value="<?php echo htmlspecialchars($detalle_act['informe']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Punto de calibracion:</th>
                                    <td><input type="text" name="punto_cal" required value="<?php echo htmlspecialchars($detalle_act['punto_cal']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Error obtenido:</th>
                                    <td><input type="text" name="error_o" required value="<?php echo htmlspecialchars($detalle_act['error_o']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Incertidumbre:</th>
                                    <td><input type="text" name="incertidumbre" required value="<?php echo htmlspecialchars($detalle_act['incertidumbre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Evaluación:</th>
                                    <td><input type="text" name="evaluacion" required value="<?php echo htmlspecialchars($detalle_act['evaluacion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Observacion:</th>
                                    <td><input type="text" name="observacion" required value="<?php echo htmlspecialchars($detalle_act['observacion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Autorización:</th>
                                    <td><input type="text" name="autorizacion" required value="<?php echo htmlspecialchars($detalle_act['autorizacion']); ?>" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                        <br>
                        <form action="" method="GET" onsubmit="return confirm('¿Estás seguro que deseas eliminar esta actividad?');">
                            <input type="hidden" name="eliminar" value="<?php echo htmlspecialchars($detalle_act['id']); ?>">
                            <button type="submit" class="btn btn-danger">Eliminar actividad</button>
                        </form>
                    </form>
                </div>
<a href="./vistaComputadores.php">
        <button class="floating-buttons">Regresar</button>
</a>




            <?php else : ?>
                <p>Selecciona una actividad para eliminar.</p>
            <?php endif; ?>
        </div>
    </div>
</div>